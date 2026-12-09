#!/usr/bin/env python3
"""
Recapture guide screenshots and bake numbered callouts into the PNGs.

Positions are measured in the same viewport as the screenshot (pixel-accurate).
CSS overlay hotspots are cleared for baked shots so numbers are not double-drawn.
"""

from __future__ import annotations

import json
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont
from playwright.sync_api import sync_playwright

BASE = "http://localhost:8080"
USER = "admin"
PASS = "SparkGuide2026!"
ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "assets/cms-guide/shots"
RAW = ROOT / "assets/cms-guide/raw"
HOT = ROOT / "assets/cms-guide/hotspots.json"
OUT.mkdir(parents=True, exist_ok=True)
RAW.mkdir(parents=True, exist_ok=True)

VW, VH = 1440, 900


def login(page):
    page.goto(f"{BASE}/wp-login.php", wait_until="domcontentloaded", timeout=60000)
    page.fill("#user_login", USER)
    page.fill("#user_pass", PASS)
    page.click("#wp-submit")
    page.wait_for_url("**/wp-admin/**", timeout=60000)
    page.wait_for_timeout(800)


def dismiss(page):
    for _ in range(4):
        page.keyboard.press("Escape")
        page.wait_for_timeout(100)
    page.evaluate(
        """() => document.querySelectorAll('.commands-command-menu__overlay,.components-modal__screen-overlay').forEach(e=>e.remove())"""
    )


def blank_page(page):
    page.goto(f"{BASE}/wp-admin/post-new.php?post_type=page", wait_until="domcontentloaded", timeout=90000)
    page.wait_for_timeout(1600)
    dismiss(page)


def blank_post(page):
    page.goto(f"{BASE}/wp-admin/post-new.php", wait_until="domcontentloaded", timeout=90000)
    page.wait_for_timeout(1600)
    dismiss(page)


def insert_pattern(page, name: str) -> bool:
    return bool(
        page.evaluate(
            """async (name) => {
        const sleep = (ms) => new Promise(r => setTimeout(r, ms));
        let patterns = wp.data.select('core').getBlockPatterns();
        for (let i = 0; i < 50 && (!patterns || !patterns.length); i++) {
          await sleep(200);
          patterns = wp.data.select('core').getBlockPatterns();
        }
        const p = (patterns || []).find(x => x.name === name);
        if (!p) return false;
        wp.data.dispatch('core/block-editor').resetBlocks(wp.blocks.parse(p.content));
        return true;
    }""",
            name,
        )
    )


def insert_block(page, name: str, attrs=None):
    page.evaluate(
        """({name, attrs}) => {
        const b = wp.blocks.createBlock(name, attrs || {});
        wp.data.dispatch('core/block-editor').resetBlocks([b]);
        wp.data.dispatch('core/block-editor').selectBlock(b.clientId);
        return true;
    }""",
        {"name": name, "attrs": attrs or {}},
    )
    page.wait_for_timeout(500)


def open_settings_block(page):
    page.evaluate(
        """() => {
      try {
        const { dispatch, select } = wp.data;
        if (select('core/edit-post') && !select('core/edit-post').isEditorSidebarOpened()) {
          dispatch('core/edit-post').openGeneralSidebar('edit-post/block');
        }
      } catch (e) {}
    }"""
    )
    page.wait_for_timeout(300)
    try:
        btn = page.locator("button[aria-label='Settings']").first
        if btn.count() and btn.get_attribute("aria-pressed") != "true":
            btn.click(timeout=2000)
            page.wait_for_timeout(300)
    except Exception:
        pass
    for sel in ["button:has-text('Block')", "button[data-tab-id='edit-post/block']"]:
        try:
            t = page.locator(sel).first
            if t.count() and t.is_visible():
                t.click(timeout=1500)
                page.wait_for_timeout(250)
                break
        except Exception:
            pass


def open_settings_document(page, tab_text="Post"):
    page.evaluate(
        """() => {
      try {
        const { dispatch, select } = wp.data;
        if (select('core/edit-post') && !select('core/edit-post').isEditorSidebarOpened()) {
          dispatch('core/edit-post').openGeneralSidebar('edit-post/document');
        }
      } catch (e) {}
    }"""
    )
    page.wait_for_timeout(300)
    try:
        btn = page.locator("button[aria-label='Settings']").first
        if btn.count() and btn.get_attribute("aria-pressed") != "true":
            btn.click(timeout=2000)
    except Exception:
        pass
    for sel in [f"button:has-text('{tab_text}')", f"button[aria-label='{tab_text}']"]:
        try:
            t = page.locator(sel).first
            if t.count() and t.is_visible():
                t.click(timeout=1500)
                page.wait_for_timeout(250)
                break
        except Exception:
            pass


def editor_frame(page):
    for sel in [
        'iframe[name="editor-canvas"]',
        "iframe.editor-canvas__iframe",
        "iframe.edit-site-visual-editor__editor-canvas",
    ]:
        if page.locator(sel).count():
            return page.frame_locator(sel), page.locator(sel).first
    # sometimes no iframe (older)
    return None, None


def measure(page, selector: str, frame=None, iframe_el=None):
    """Return (x,y) center in main viewport pixels.

    Playwright locator.bounding_box() is already relative to the main frame
    viewport (including elements inside the editor canvas iframe) — do NOT
    add the iframe offset again. Prefer the first *visible* match with a
    viewport-sane box (skip hidden duplicates / off-screen menu clones).
    """
    try:
        root = frame.locator(selector) if frame is not None else page.locator(selector)
        count = root.count()
        if count == 0:
            return None
        for i in range(min(count, 12)):
            loc = root.nth(i)
            try:
                if not loc.is_visible():
                    continue
            except Exception:
                continue
            try:
                loc.scroll_into_view_if_needed(timeout=1500)
            except Exception:
                pass
            try:
                if not loc.is_visible():
                    continue
            except Exception:
                continue
            box = loc.bounding_box(timeout=2000)
            if not box:
                continue
            cx = box["x"] + box["width"] / 2
            cy = box["y"] + box["height"] / 2
            if cx < -20 or cy < -20 or cx > VW + 20 or cy > VH + 20:
                continue
            return (cx, cy)
        return None
    except Exception:
        return None


def measure_first(page, selectors, frame=None, iframe_el=None):
    """Try canvas iframe first (when provided), then parent page UI."""
    if frame is not None and iframe_el is not None:
        for sel in selectors:
            pt = measure(page, sel, frame, iframe_el)
            if pt:
                return pt
    for sel in selectors:
        pt = measure(page, sel, None, None)
        if pt:
            return pt
    return None


def bake(path: Path, marks: list[dict]):
    """Draw numbered circles onto PNG. marks: {n,x,y,label}."""
    img = Image.open(path).convert("RGBA")
    draw = ImageDraw.Draw(img)
    try:
        font = ImageFont.truetype("/System/Library/Fonts/Supplemental/Arial Bold.ttf", 18)
    except Exception:
        font = ImageFont.load_default()
    r = 16
    for m in marks:
        x, y = int(m["x"]), int(m["y"])
        # keep inside image
        x = max(r + 2, min(img.width - r - 2, x))
        y = max(r + 2, min(img.height - r - 2, y))
        # gold ring + purple fill
        draw.ellipse((x - r - 2, y - r - 2, x + r + 2, y + r + 2), fill=(175, 134, 58, 255))
        draw.ellipse((x - r, y - r, x + r, y + r), fill=(93, 28, 97, 255))
        text = str(m["n"])
        # center text roughly
        try:
            bbox = draw.textbbox((0, 0), text, font=font)
            tw, th = bbox[2] - bbox[0], bbox[3] - bbox[1]
        except Exception:
            tw, th = 10, 14
        draw.text((x - tw / 2, y - th / 2 - 1), text, fill=(255, 255, 255, 255), font=font)
    img.convert("RGB").save(path, "PNG")


def capture(page, name: str, marks_spec: list[dict], frame=None, iframe_el=None):
    """
    marks_spec items: {n, label, sels: [css...], fallback: (x_pct,y_pct), where: 'page'|'canvas'|'auto'}
    where=page forces parent UI; where=canvas forces iframe only; default auto tries both.
    """
    raw_path = RAW / name
    out_path = OUT / name
    page.screenshot(path=str(raw_path), full_page=False)
    # copy raw then bake
    Image.open(raw_path).save(out_path)

    marks = []
    legend = []
    for spec in marks_spec:
        where = spec.get("where", "auto")
        sels = spec.get("sels", [])
        if where == "page":
            pt = measure_first(page, sels, None, None)
        elif where == "canvas":
            pt = None
            if frame is not None and iframe_el is not None:
                for sel in sels:
                    pt = measure(page, sel, frame, iframe_el)
                    if pt:
                        break
        else:
            pt = measure_first(page, sels, frame, iframe_el)
        if not pt:
            fx, fy = spec.get("fallback", (50, 50))
            pt = (VW * fx / 100.0, VH * fy / 100.0)
            print(f"  fallback {name} #{spec['n']} -> {fx}%,{fy}%")
        else:
            print(f"  hit {name} #{spec['n']} @ ({pt[0]:.0f},{pt[1]:.0f})")
        marks.append({"n": spec["n"], "x": pt[0], "y": pt[1], "label": spec["label"]})
        legend.append(
            {
                "n": spec["n"],
                "label": spec["label"],
                "top": f"{(pt[1] / VH * 100):.1f}%",
                "left": f"{(pt[0] / VW * 100):.1f}%",
            }
        )
    bake(out_path, marks)
    print(f"OK {name}")
    return legend


def open_list_view(page):
    for sel in ["button[aria-label='Document Overview']", "button[aria-label='List View']"]:
        try:
            btn = page.locator(sel).first
            if btn.count() and btn.is_visible():
                btn.click(timeout=2000)
                page.wait_for_timeout(400)
                return
        except Exception:
            pass


def open_inserter(page, tab: str):
    dismiss(page)
    page.locator("button[aria-label='Block Inserter']").first.click(timeout=8000)
    page.wait_for_timeout(500)
    page.locator(f"button:has-text('{tab}')").first.click(timeout=3000)
    page.wait_for_timeout(700)


def click_cat(page, label: str):
    for sel in [f"button:has-text('{label}')", f"[role='button']:has-text('{label}')"]:
        try:
            loc = page.locator(sel).first
            if loc.count() and loc.is_visible():
                loc.click(timeout=2500)
                page.wait_for_timeout(800)
                return True
        except Exception:
            continue
    page.evaluate(
        """(label) => {
      const nodes = Array.from(document.querySelectorAll('button,a,[role="button"]'));
      const el = nodes.find(n => (n.textContent||'').includes(label));
      if (el) el.click();
    }""",
        label,
    )
    page.wait_for_timeout(800)


def main():
    legends: dict[str, list] = {}

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True, channel="chrome")
        page = browser.new_page(viewport={"width": VW, "height": VH})
        login(page)

        # ========== OVERVIEW ==========
        page.goto(f"{BASE}/wp-admin/index.php", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        try:
            page.locator("#adminmenu a:has-text('Spark Guide')").first.hover()
            page.wait_for_timeout(400)
        except Exception:
            pass
        legends["overview-menu.png"] = capture(
            page,
            "overview-menu.png",
            [
                {"n": 1, "label": "Spark Guide in left admin menu", "sels": ["#adminmenu a:has-text('Spark Guide')"], "fallback": (6, 58)},
                {"n": 2, "label": "Overview submenu", "sels": ["#adminmenu a:has-text('Overview')"], "fallback": (8, 61)},
            ],
        )
        legends["pb-00-rules.png"] = capture(
            page,
            "pb-00-rules.png",
            [
                {"n": 1, "label": "Spark Guide → Patterns & blocks", "sels": ["#adminmenu a:has-text('Patterns')", "#adminmenu a[href*='sparkvn-guide-patterns']", "#adminmenu a:has-text('Spark Guide')"], "fallback": (7, 62)},
            ],
        )

        # ========== POSTS ==========
        page.goto(f"{BASE}/wp-admin/edit.php", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        legends["posts-01-add-new.png"] = capture(
            page,
            "posts-01-add-new.png",
            [
                {"n": 1, "label": "Posts menu", "sels": ["#menu-posts > a", "#adminmenu a.menu-top:has-text('Posts')"], "fallback": (6, 22)},
                {"n": 2, "label": "Add New / Add Post", "sels": ["#menu-posts a:has-text('Add')", "a.page-title-action"], "fallback": (6, 26)},
            ],
        )

        blank_post(page)
        try:
            page.get_by_placeholder("Add title").fill("Sample guide post title", timeout=3000)
        except Exception:
            try:
                page.locator(".editor-post-title__input, h1[aria-label='Add title']").first.fill("Sample guide post title")
            except Exception:
                pass
        page.wait_for_timeout(400)
        fr, fel = editor_frame(page)
        legends["posts-02-title.png"] = capture(
            page,
            "posts-02-title.png",
            [
                {"n": 1, "label": "Title field", "sels": ["h1.wp-block-post-title", ".editor-post-title__input", "[aria-label='Add title']"], "fallback": (40, 28), "where": "canvas"},
                {"n": 2, "label": "Editor canvas", "sels": [".editor-visual-editor", ".edit-post-visual-editor", ".editor-canvas__iframe"], "fallback": (45, 45), "where": "page"},
            ],
            fr,
            fel,
        )
        legends["posts-03-body.png"] = capture(
            page,
            "posts-03-body.png",
            [
                {"n": 1, "label": "Block inserter (+)", "sels": ["button[aria-label='Block Inserter']"], "fallback": (4, 7), "where": "page"},
                {"n": 2, "label": "Content canvas", "sels": [".editor-visual-editor", ".edit-post-visual-editor"], "fallback": (48, 50), "where": "page"},
            ],
        )

        open_settings_document(page, "Post")
        page.wait_for_timeout(400)
        dismiss(page)
        # expand categories if collapsed
        try:
            page.locator(".interface-complementary-area button:has-text('Categories')").first.click(timeout=1500)
            page.wait_for_timeout(300)
        except Exception:
            try:
                page.locator("button:has-text('Categories')").first.click(timeout=1500)
                page.wait_for_timeout(300)
            except Exception:
                pass
        dismiss(page)
        legends["posts-04-categories.png"] = capture(
            page,
            "posts-04-categories.png",
            [
                {"n": 1, "label": "Document / Post tab", "sels": [".interface-complementary-area [role='tab']:has-text('Post')", ".edit-post-sidebar__panel-tabs button:has-text('Post')", "button[data-tab-id='edit-post/document']"], "fallback": (90, 14), "where": "page"},
                {"n": 2, "label": "Categories panel", "sels": [".interface-complementary-area button:has-text('Categories')", ".editor-post-taxonomies__hierarchical-terms-list", ".components-panel__body:has-text('Categories')"], "fallback": (90, 48), "where": "page"},
            ],
        )
        try:
            page.locator(".interface-complementary-area button:has-text('Featured image')").first.click(timeout=1500)
        except Exception:
            try:
                page.locator("button:has-text('Featured image')").first.click(timeout=1500)
            except Exception:
                pass
        legends["posts-05-featured.png"] = capture(
            page,
            "posts-05-featured.png",
            [{"n": 1, "label": "Featured image panel", "sels": [".interface-complementary-area button:has-text('Featured image')", ".editor-post-featured-image", ".components-panel__body:has-text('Featured image')"], "fallback": (90, 62), "where": "page"}],
        )
        try:
            page.locator(".interface-complementary-area button:has-text('Excerpt')").first.click(timeout=1500)
        except Exception:
            try:
                page.locator("button:has-text('Excerpt')").first.click(timeout=1500)
            except Exception:
                pass
        legends["posts-06-excerpt.png"] = capture(
            page,
            "posts-06-excerpt.png",
            [{"n": 1, "label": "Excerpt panel", "sels": [".interface-complementary-area button:has-text('Excerpt')", ".editor-post-excerpt", ".components-panel__body:has-text('Excerpt')"], "fallback": (90, 70), "where": "page"}],
        )
        try:
            page.locator(".interface-complementary-area button:has-text('Author')").first.click(timeout=1500)
        except Exception:
            try:
                page.locator("button:has-text('Author')").first.click(timeout=1500)
            except Exception:
                pass
        # Author lives in the document summary near the top — scroll it into view (do not scroll to bottom).
        dismiss(page)
        try:
            page.evaluate(
                """() => {
                const side = document.querySelector('.interface-complementary-area');
                if (side) side.scrollTop = 0;
            }"""
            )
            page.wait_for_timeout(200)
            page.locator(".editor-post-panel__row:has-text('Author')").first.scroll_into_view_if_needed(timeout=2000)
            page.wait_for_timeout(200)
        except Exception:
            pass
        dismiss(page)
        legends["posts-07-author.png"] = capture(
            page,
            "posts-07-author.png",
            [{"n": 1, "label": "Author panel", "sels": [".editor-post-panel__row:has-text('Author')", ".interface-complementary-area .editor-post-panel__row:has-text('Author')", "text=Author"], "fallback": (90, 55), "where": "page"}],
        )
        legends["posts-08-preview.png"] = capture(
            page,
            "posts-08-preview.png",
            [{"n": 1, "label": "Preview control", "sels": [".editor-preview-dropdown__toggle", "button[aria-label='View']", "button[aria-label*='Preview']", ".editor-header__center button:has-text('Preview')", "button:has-text('Preview')", ".editor-header button:has-text('View')"], "fallback": (78, 8), "where": "page"}],
        )
        legends["posts-09-publish.png"] = capture(
            page,
            "posts-09-publish.png",
            [
                {"n": 1, "label": "Publish button", "sels": [".editor-post-publish-button__button", "button.editor-post-publish-button", "button:has-text('Publish')"], "fallback": (92, 8), "where": "page"},
                {"n": 2, "label": "Settings / publish sidebar", "sels": [".interface-complementary-area", ".editor-sidebar"], "fallback": (90, 40), "where": "page"},
            ],
        )

        page.goto(f"{BASE}/wp-admin/media-new.php", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        legends["posts-10-media.png"] = capture(
            page,
            "posts-10-media.png",
            [
                {"n": 1, "label": "Media menu", "sels": ["#menu-media > a", "#adminmenu a:has-text('Media')"], "fallback": (6, 30)},
                {"n": 2, "label": "Upload area", "sels": ["#drag-drop-area", ".uploader-inline"], "fallback": (45, 40)},
            ],
        )

        # ========== PAGES ==========
        page.goto(f"{BASE}/wp-admin/edit.php?post_type=page", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        legends["pages-01-add-new.png"] = capture(
            page,
            "pages-01-add-new.png",
            [
                {"n": 1, "label": "Pages menu", "sels": ["#menu-pages > a"], "fallback": (6, 34)},
                {"n": 2, "label": "Add New / Add Page", "sels": ["#menu-pages a:has-text('Add')", "a.page-title-action"], "fallback": (6, 38)},
            ],
        )

        # ========== PATTERNS & BLOCKS ==========
        blank_page(page)
        open_inserter(page, "Blocks")
        legends["pb-01-inserter.png"] = capture(
            page,
            "pb-01-inserter.png",
            [
                {"n": 1, "label": "Blue + Block Inserter", "sels": ["button[aria-label='Block Inserter']"], "fallback": (4, 7)},
                {"n": 2, "label": "SPARK VN custom blocks list", "sels": ["button:has-text('Spark Hero')", "text=SPARK VN"], "fallback": (12, 42)},
            ],
        )

        blank_page(page)
        open_inserter(page, "Patterns")
        legends["pb-02-patterns-tab.png"] = capture(
            page,
            "pb-02-patterns-tab.png",
            [
                {"n": 1, "label": "Patterns tab", "sels": ["button:has-text('Patterns')"], "fallback": (8, 13)},
                {"n": 2, "label": "Spark category list", "sels": ["button:has-text('Spark pages')", "button:has-text('Spark layout')"], "fallback": (12, 40)},
            ],
        )

        for fname, label, fb2 in [
            ("pb-03-cat-pages.png", "Spark pages", (40, 48)),
            ("pb-04-cat-layout.png", "Spark layout", (40, 48)),
            ("pb-05-cat-cards.png", "Spark cards", (40, 48)),
            ("pb-06-cat-content.png", "Spark content", (40, 48)),
            ("pb-07-cat-cta.png", "Spark CTAs", (40, 48)),
            ("pb-08-cat-forms.png", "Spark forms", (40, 48)),
        ]:
            blank_page(page)
            open_inserter(page, "Patterns")
            click_cat(page, label)
            legends[fname] = capture(
                page,
                fname,
                [
                    {"n": 1, "label": f"{label} category", "sels": [f"button:has-text('{label}')"], "fallback": (12, 40)},
                    {"n": 2, "label": "Pattern cards/previews", "sels": [".block-editor-block-patterns-list__item", ".block-editor-block-pattern-explorer__preview"], "fallback": fb2},
                ],
            )

        # Split sample
        blank_page(page)
        insert_pattern(page, "sparkvn/split")
        page.wait_for_timeout(700)
        dismiss(page)
        fr, fel = editor_frame(page)
        legends["pb-09-sample-split.png"] = capture(
            page,
            "pb-09-sample-split.png",
            [
                {"n": 1, "label": "Inserted Split text column", "sels": ["h2", "h1", ".wp-block-heading"], "fallback": (38, 42)},
                {"n": 2, "label": "Image side (Replace later)", "sels": ["img"], "fallback": (72, 45)},
            ],
            fr,
            fel,
        )

        blank_page(page)
        insert_pattern(page, "sparkvn/faq")
        open_settings_block(page)
        fr, fel = editor_frame(page)
        legends["pb-10-sample-faq.png"] = capture(
            page,
            "pb-10-sample-faq.png",
            [
                {"n": 1, "label": "FAQ details list", "sels": ["details", ".wp-block-details"], "fallback": (48, 50), "where": "canvas"},
                {"n": 2, "label": "Block sidebar / styles", "sels": [".interface-complementary-area", ".editor-sidebar"], "fallback": (90, 45), "where": "page"},
            ],
            fr,
            fel,
        )

        blank_page(page)
        insert_pattern(page, "sparkvn/cta-band")
        fr, fel = editor_frame(page)
        legends["pb-11-sample-cta.png"] = capture(
            page,
            "pb-11-sample-cta.png",
            [
                {"n": 1, "label": "Purple CTA band", "sels": [".wp-block-group", "h2", "h1"], "fallback": (50, 50), "where": "canvas"},
                {"n": 2, "label": "CTA button to edit/link", "sels": [".wp-block-button__link", ".wp-block-button", "a"], "fallback": (48, 62), "where": "canvas"},
            ],
            fr,
            fel,
        )

        blank_page(page)
        insert_pattern(page, "sparkvn/split")
        page.wait_for_timeout(400)
        fr, fel = editor_frame(page)
        if fr:
            try:
                fr.locator("h2, h1").first.click(timeout=2000)
            except Exception:
                pass
        open_list_view(page)
        page.wait_for_timeout(500)
        legends["pb-12-edit-copy.png"] = capture(
            page,
            "pb-12-edit-copy.png",
            [
                {"n": 1, "label": "Selected heading/paragraph", "sels": ["h2", "h1", ".is-selected"], "fallback": (40, 40), "where": "canvas"},
                {"n": 2, "label": "List View", "sels": [".block-editor-list-view-leaf", ".block-editor-list-view-block-contents", ".block-editor-list-view-tree", ".editor-list-view-sidebar"], "fallback": (12, 36), "where": "page"},
            ],
            fr,
            fel,
        )

        blank_page(page)
        insert_pattern(page, "sparkvn/split")
        fr, fel = editor_frame(page)
        if fr:
            try:
                fr.locator("img, figure, .wp-block-image").first.click(timeout=3000)
            except Exception:
                pass
        page.wait_for_timeout(700)
        # Ensure block toolbar is visible (may render in popover)
        try:
            page.locator(".block-editor-block-toolbar, .components-popover .block-editor-block-toolbar").first.wait_for(state="visible", timeout=3000)
        except Exception:
            pass
        legends["pb-13-replace-image.png"] = capture(
            page,
            "pb-13-replace-image.png",
            [
                {"n": 1, "label": "Selected image", "sels": ["img", "figure", ".wp-block-image"], "fallback": (70, 45), "where": "canvas"},
                {"n": 2, "label": "Replace on block toolbar", "sels": [".block-editor-block-toolbar button:has-text('Replace')", ".components-popover button:has-text('Replace')", "button:has-text('Replace')", "button[aria-label*='Replace']", ".block-editor-block-toolbar button[aria-label*='Replace']"], "fallback": (55, 18), "where": "page"},
            ],
            fr,
            fel,
        )

        blank_page(page)
        insert_pattern(page, "sparkvn/split")
        fr, fel = editor_frame(page)
        if fr:
            try:
                fr.locator(".wp-block-columns").first.click(timeout=2000)
            except Exception:
                pass
        open_settings_block(page)
        for sel in [".interface-complementary-area button:has-text('Styles')", "button:has-text('Styles')", "button[aria-label='Styles']"]:
            try:
                t = page.locator(sel).first
                if t.count() and t.is_visible():
                    t.click(timeout=1500)
                    break
            except Exception:
                pass
        legends["pb-14-block-styles.png"] = capture(
            page,
            "pb-14-block-styles.png",
            [
                {"n": 1, "label": "Selected columns/group", "sels": [".wp-block-columns", ".is-selected"], "fallback": (48, 45), "where": "canvas"},
                {"n": 2, "label": "Styles / settings sidebar", "sels": [".interface-complementary-area", ".editor-sidebar"], "fallback": (90, 40), "where": "page"},
            ],
            fr,
            fel,
        )

        for name, block, attrs, l1, l2, fb1 in [
            ("pb-15-block-hero.png", "sparkvn/hero", {"variation": "page", "title": "Sample hero title", "eyebrow": "SPARK", "lead": "Lead text for the guide sample."}, "Hero on canvas", "Hero settings sidebar", (42, 38)),
            ("pb-16-block-form.png", "sparkvn/form", {"variation": "assessment", "heading": "Book a Free Assessment"}, "Form on canvas", "Form settings sidebar", (48, 48)),
            ("pb-18-block-card.png", "sparkvn/card", {"variation": "hub", "title": "Sample card", "excerpt": "Card excerpt for the CMS guide."}, "Card on canvas", "Card settings sidebar", (40, 45)),
            ("pb-19-block-query.png", "sparkvn/query-programs", {}, "Query programs on canvas", "Query settings", (48, 45)),
        ]:
            blank_page(page)
            insert_block(page, block, attrs)
            open_settings_block(page)
            page.wait_for_timeout(500)
            fr, fel = editor_frame(page)
            legends[name] = capture(
                page,
                name,
                [
                    {"n": 1, "label": l1, "sels": [".hero", "h1", "h2", "h3", ".form-card", "form", ".hub-card", ".prog-feature", ".is-root-container"], "fallback": fb1, "where": "canvas"},
                    {"n": 2, "label": l2, "sels": [".interface-complementary-area", ".editor-sidebar"], "fallback": (90, 48), "where": "page"},
                ],
                fr,
                fel,
            )

        blank_page(page)
        insert_pattern(page, "sparkvn/tabs-levels")
        page.wait_for_timeout(600)
        fr, fel = editor_frame(page)
        legends["pb-17-block-tabs.png"] = capture(
            page,
            "pb-17-block-tabs.png",
            [
                {"n": 1, "label": "Tab bar", "sels": [".tabs", "[role='tablist']", "button[role='tab']"], "fallback": (45, 35), "where": "canvas"},
                {"n": 2, "label": "Active panel content", "sels": [".tab-panel", ".wp-block-columns", "h2"], "fallback": (50, 55), "where": "canvas"},
            ],
            fr,
            fel,
        )

        blank_page(page)
        insert_pattern(page, "sparkvn/page-guide")
        open_list_view(page)
        page.wait_for_timeout(500)
        fr, fel = editor_frame(page)
        legends["pb-20-compose.png"] = capture(
            page,
            "pb-20-compose.png",
            [
                {"n": 1, "label": "List View sections", "sels": [".block-editor-list-view-leaf", ".block-editor-list-view-block-contents", ".block-editor-list-view-tree", ".editor-list-view-sidebar"], "fallback": (12, 40), "where": "page"},
                {"n": 2, "label": "Composed page canvas", "sels": ["h1", "h2", ".hero", ".is-root-container"], "fallback": (58, 48), "where": "canvas"},
            ],
            fr,
            fel,
        )

        # ========== PROGRAMS ==========
        page.goto(f"{BASE}/wp-admin/edit.php?post_type=spark_program", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        legends["programs-01-add.png"] = capture(
            page,
            "programs-01-add.png",
            [
                {"n": 1, "label": "Programs menu", "sels": ["#adminmenu a:has-text('Programs')"], "fallback": (6, 48)},
                {"n": 2, "label": "Add New", "sels": ["a.page-title-action", "#adminmenu a:has-text('Add')"], "fallback": (18, 12)},
            ],
        )
        page.goto(f"{BASE}/wp-admin/post-new.php?post_type=spark_program", wait_until="domcontentloaded", timeout=90000)
        page.wait_for_timeout(2000)
        dismiss(page)
        open_list_view(page)
        fr, fel = editor_frame(page)
        legends["programs-02-starter.png"] = capture(
            page,
            "programs-02-starter.png",
            [
                {"n": 1, "label": "Hero / summary area", "sels": [".hero", "h1", "h2"], "fallback": (50, 35), "where": "canvas"},
                {"n": 2, "label": "List View of blocks", "sels": [".block-editor-list-view-leaf", ".block-editor-list-view-block-contents", ".block-editor-list-view-tree"], "fallback": (12, 35), "where": "page"},
            ],
            fr,
            fel,
        )
        legends["programs-03-tabs.png"] = capture(
            page,
            "programs-03-tabs.png",
            [
                {"n": 1, "label": "Tabs block / tab bar", "sels": [".tabs", "[role='tablist']", "button[role='tab']"], "fallback": (48, 50)},
            ],
            fr,
            fel,
        )
        legends["programs-04-publish.png"] = capture(
            page,
            "programs-04-publish.png",
            [{"n": 1, "label": "Publish", "sels": ["button:has-text('Publish')"], "fallback": (92, 8)}],
        )

        # ========== PRIZES ==========
        page.goto(f"{BASE}/wp-admin/edit.php?post_type=spark_prize", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        legends["prizes-01-edit.png"] = capture(
            page,
            "prizes-01-edit.png",
            [
                {"n": 1, "label": "Prizes menu", "sels": ["#adminmenu a:has-text('Prizes')"], "fallback": (6, 52)},
                {"n": 2, "label": "Prize list / Add", "sels": ["a.page-title-action", "#the-list"], "fallback": (40, 30)},
            ],
        )
        page.goto(f"{BASE}/wp-admin/post-new.php?post_type=spark_prize", wait_until="domcontentloaded", timeout=90000)
        page.wait_for_timeout(1200)
        legends["prizes-02-groups.png"] = capture(
            page,
            "prizes-02-groups.png",
            [{"n": 1, "label": "Prize groups panel", "sels": ["#prize_groupdiv", "text=Prize groups", "#categorydiv"], "fallback": (85, 40)}],
        )
        page.goto(f"{BASE}/spark-store/", wait_until="domcontentloaded", timeout=60000)
        page.wait_for_timeout(1200)
        legends["prizes-03-store.png"] = capture(
            page,
            "prizes-03-store.png",
            [{"n": 1, "label": "Store front-end cards", "sels": [".prize", ".store-grid", "main"], "fallback": (50, 50)}],
        )

        # ========== RESOURCES ==========
        page.goto(f"{BASE}/wp-admin/edit.php?post_type=spark_resource", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        legends["resources-01-add.png"] = capture(
            page,
            "resources-01-add.png",
            [{"n": 1, "label": "Resources menu", "sels": ["#adminmenu a:has-text('Resources')"], "fallback": (6, 56)}],
        )
        page.goto(f"{BASE}/wp-admin/post-new.php?post_type=spark_resource", wait_until="domcontentloaded", timeout=90000)
        page.wait_for_timeout(1200)
        legends["resources-02-fields.png"] = capture(
            page,
            "resources-02-fields.png",
            [{"n": 1, "label": "Title / excerpt / featured", "sels": ["#title", "#postexcerpt", "#postimagediv", "#titlediv"], "fallback": (40, 35)}],
        )
        page.goto(f"{BASE}/resource-library/", wait_until="domcontentloaded", timeout=60000)
        page.wait_for_timeout(1200)
        legends["resources-03-library.png"] = capture(
            page,
            "resources-03-library.png",
            [{"n": 1, "label": "Library cards / form area", "sels": [".res-grid", ".res-card", ".form-card", "main"], "fallback": (50, 55)}],
        )

        # ========== LEADS ==========
        page.goto(f"{BASE}/wp-admin/edit.php?post_type=spark_lead", wait_until="domcontentloaded")
        page.wait_for_timeout(800)
        legends["leads-01-list.png"] = capture(
            page,
            "leads-01-list.png",
            [
                {"n": 1, "label": "Leads menu", "sels": ["#adminmenu a:has-text('Leads')"], "fallback": (6, 60)},
                {"n": 2, "label": "Lead rows", "sels": ["#the-list .row-title", "#the-list"], "fallback": (45, 35)},
            ],
        )
        first = page.locator("#the-list .row-title").first
        if first.count():
            href = first.get_attribute("href")
            page.goto(href if href.startswith("http") else f"{BASE}{href}", wait_until="domcontentloaded")
            page.wait_for_timeout(900)
            legends["leads-02-detail.png"] = capture(
                page,
                "leads-02-detail.png",
                [
                    {"n": 1, "label": "Lead title", "sels": ["#title", "h1.wp-heading-inline", "#titlediv"], "fallback": (40, 18)},
                    {"n": 2, "label": "Custom fields / meta", "sels": ["#postcustom", "#postbox-container-2", ".postbox"], "fallback": (40, 55)},
                ],
            )
            legends["leads-03-mail-status.png"] = capture(
                page,
                "leads-03-mail-status.png",
                [{"n": 1, "label": "spark_mail_status meta", "sels": ["input[value*='spark_mail']", "#postcustom", "text=spark_mail_status"], "fallback": (40, 65)}],
            )

        # ========== EMAIL ==========
        page.goto(f"{BASE}/wp-admin/options-general.php?page=sparkvn-email", wait_until="domcontentloaded")
        page.wait_for_timeout(800)
        page.evaluate("window.scrollTo(0, 0)")
        page.wait_for_timeout(200)
        legends["email-01-settings.png"] = capture(
            page,
            "email-01-settings.png",
            [
                {"n": 1, "label": "Settings → Spark Email", "sels": ["#adminmenu a:has-text('Spark Email')", "#menu-settings a:has-text('Spark Email')"], "fallback": (6, 97), "where": "page"},
                {"n": 2, "label": "Settings form", "sels": [".wrap form", ".wrap .form-table", ".wrap h1"], "fallback": (40, 30), "where": "page"},
            ],
        )
        legends["email-02-toggle.png"] = capture(
            page,
            "email-02-toggle.png",
            [{"n": 1, "label": "Send emails checkbox", "sels": [".form-table input[type=checkbox]", "input[name='sparkvn_mail_enabled']", "label:has-text('Send staff')"], "fallback": (30, 29), "where": "page"}],
        )
        # Fit SMTP host + To in one viewport
        page.evaluate("window.scrollTo(0, 350)")
        page.wait_for_timeout(300)
        legends["email-03-smtp.png"] = capture(
            page,
            "email-03-smtp.png",
            [
                {"n": 1, "label": "SMTP fields", "sels": ["input[name='sparkvn_smtp_host']"], "fallback": (40, 8), "where": "page"},
                {"n": 2, "label": "From / To / CC", "sels": ["input[name='sparkvn_mail_to']", "input[name='sparkvn_mail_from_email']"], "fallback": (40, 68), "where": "page"},
            ],
        )
        page.evaluate("window.scrollTo(0, document.body.scrollHeight)")
        page.wait_for_timeout(400)
        legends["email-04-test.png"] = capture(
            page,
            "email-04-test.png",
            [{"n": 1, "label": "Send test email button", "sels": ["input[value*='Send test']", "button:has-text('Send test')"], "fallback": (17, 90), "where": "page"}],
        )
        page.goto(f"{BASE}/wp-admin/edit.php?post_type=spark_lead", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        legends["email-05-flow.png"] = capture(
            page,
            "email-05-flow.png",
            [{"n": 1, "label": "Lead with mail status", "sels": ["#the-list", "#adminmenu a:has-text('Leads')"], "fallback": (45, 35)}],
        )

        browser.close()

    # Empty CSS overlays — numbers are baked into PNGs
    empty = {k: [] for k in legends.keys()}
    HOT.write_text(json.dumps(empty, indent=2))
    # Keep legend labels available for PHP? Currently PHP uses hotspot labels for figcaption.
    # Write a separate legends file for captions.
    (ROOT / "assets/cms-guide/legends.json").write_text(json.dumps(legends, indent=2))
    print(f"Baked {len(legends)} screenshots; cleared CSS hotspots; wrote legends.json")


if __name__ == "__main__":
    main()
