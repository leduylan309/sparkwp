#!/usr/bin/env python3
"""Capture Patterns & blocks CMS Guide screenshots + calibrated hotspots."""

from __future__ import annotations

import json
from pathlib import Path
from playwright.sync_api import sync_playwright

BASE = "http://localhost:8080"
USER = "admin"
PASS = "SparkGuide2026!"
ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "assets/cms-guide/shots"
OUT.mkdir(parents=True, exist_ok=True)
HOTSPOTS_PATH = ROOT / "assets/cms-guide/hotspots.json"

VIEW = {"width": 1440, "height": 900}


def login(page):
    page.goto(f"{BASE}/wp-login.php", wait_until="domcontentloaded", timeout=60000)
    page.fill("#user_login", USER)
    page.fill("#user_pass", PASS)
    page.click("#wp-submit")
    page.wait_for_url("**/wp-admin/**", timeout=60000)
    page.wait_for_timeout(1000)


def dismiss(page):
    for _ in range(4):
        page.keyboard.press("Escape")
        page.wait_for_timeout(150)
    page.evaluate(
        """() => {
        document.querySelectorAll('.commands-command-menu__overlay, .components-modal__screen-overlay')
          .forEach(el => el.remove());
    }"""
    )


def pct_box(page, selector: str):
    """Return {top,left} percent of element center via Playwright locator."""
    try:
        loc = page.locator(selector).first
        if not loc.count():
            return None
        box = loc.bounding_box(timeout=2000)
        if not box or box["width"] < 2 or box["height"] < 2:
            return None
        vw, vh = VIEW["width"], VIEW["height"]
        return {
            "top": f"{((box['y'] + box['height'] / 2) / vh * 100):.1f}%",
            "left": f"{((box['x'] + box['width'] / 2) / vw * 100):.1f}%",
        }
    except Exception:
        return None


def shot(page, name: str, dots: list[dict]):
    path = OUT / name
    page.screenshot(path=str(path), full_page=False)
    resolved = []
    for d in dots:
        item = {"n": d["n"], "label": d["label"], "top": d.get("top", "10%"), "left": d.get("left", "10%")}
        sel = d.get("sel")
        if sel:
            # allow comma-separated fallbacks
            box = None
            for part in [s.strip() for s in sel.split(",")]:
                box = pct_box(page, part)
                if box:
                    break
            if box:
                item["top"] = box["top"]
                item["left"] = box["left"]
        resolved.append(item)
    print(f"OK {name} dots={len(resolved)}")
    return resolved


def open_blank_page(page):
    page.goto(f"{BASE}/wp-admin/post-new.php?post_type=page", wait_until="domcontentloaded", timeout=90000)
    page.wait_for_timeout(2000)
    dismiss(page)
    page.wait_for_timeout(400)


def open_inserter_patterns(page):
    dismiss(page)
    page.locator("button[aria-label='Block Inserter']").first.click(timeout=8000)
    page.wait_for_timeout(600)
    # Patterns tab
    for sel in ["button:has-text('Patterns')", "[role='tab']:has-text('Patterns')"]:
        loc = page.locator(sel).first
        if loc.count():
            try:
                loc.click(timeout=2000)
                page.wait_for_timeout(700)
                break
            except Exception:
                pass


def click_pattern_category(page, label: str):
    # Category buttons/links in pattern explorer
    candidates = [
        f"button:has-text('{label}')",
        f"[role='button']:has-text('{label}')",
        f"a:has-text('{label}')",
        f"div:has-text('{label}')",
    ]
    for sel in candidates:
        loc = page.locator(sel).first
        try:
            if loc.count() and loc.is_visible():
                loc.click(timeout=2500)
                page.wait_for_timeout(900)
                return True
        except Exception:
            continue
    # fallback: evaluate click by text
    ok = page.evaluate(
        """(label) => {
        const nodes = Array.from(document.querySelectorAll('button,a,[role="button"],div'));
        const el = nodes.find(n => (n.textContent||'').trim() === label || (n.textContent||'').includes(label));
        if (el) { el.click(); return true; }
        return false;
    }""",
        label,
    )
    page.wait_for_timeout(900)
    return bool(ok)


def insert_pattern(page, pattern_name: str):
    """Insert pattern via wp.data (reliable)."""
    ok = page.evaluate(
        """async (name) => {
        const sleep = (ms) => new Promise(r => setTimeout(r, ms));
        // wait for patterns
        let patterns = wp.data.select('core').getBlockPatterns();
        for (let i=0; i<40 && (!patterns || !patterns.length); i++) {
          await sleep(250);
          patterns = wp.data.select('core').getBlockPatterns();
        }
        const p = (patterns||[]).find(x => x.name === name);
        if (!p) return {ok:false, reason:'not found', count:(patterns||[]).length};
        const blocks = wp.blocks.parse(p.content);
        wp.data.dispatch('core/block-editor').resetBlocks(blocks);
        await sleep(300);
        return {ok:true, blocks: blocks.length};
    }""",
        pattern_name,
    )
    page.wait_for_timeout(800)
    dismiss(page)
    print("insert_pattern", pattern_name, ok)
    return ok


def insert_block(page, block_name: str, attrs=None):
    attrs = attrs or {}
    ok = page.evaluate(
        """({name, attrs}) => {
        const block = wp.blocks.createBlock(name, attrs||{});
        wp.data.dispatch('core/block-editor').resetBlocks([block]);
        wp.data.dispatch('core/block-editor').selectBlock(block.clientId);
        return true;
    }""",
        {"name": block_name, "attrs": attrs},
    )
    page.wait_for_timeout(700)
    dismiss(page)
    # open settings sidebar
    try:
        page.locator("button[aria-label='Settings']").first.click(timeout=2000)
        page.wait_for_timeout(400)
    except Exception:
        pass
    print("insert_block", block_name, ok)
    return ok


def open_list_view(page):
    for sel in [
        "button[aria-label='Document Overview']",
        "button[aria-label='List View']",
        "button[aria-pressed][aria-label*='List']",
    ]:
        try:
            btn = page.locator(sel).first
            if btn.count() and btn.is_visible():
                btn.click(timeout=2000)
                page.wait_for_timeout(500)
                return
        except Exception:
            continue


def main():
    hotspots: dict[str, list] = {}
    if HOTSPOTS_PATH.exists():
        try:
            hotspots = json.loads(HOTSPOTS_PATH.read_text())
        except Exception:
            hotspots = {}

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True, channel="chrome")
        page = browser.new_page(viewport=VIEW)
        login(page)

        # --- pb-00 rules: dashboard with guide menu ---
        page.goto(f"{BASE}/wp-admin/index.php", wait_until="domcontentloaded")
        page.wait_for_timeout(800)
        page.evaluate(
            """() => {
            const a=document.querySelector('#adminmenu a[href*=\"page=sparkvn-guide-patterns\"], #adminmenu a[href*=\"sparkvn-guide\"]');
            if(a){ const li=a.closest('.wp-has-submenu,li'); if(li){ li.classList.add('opensub'); li.style.outline='3px solid #AF863A'; }}
        }"""
        )
        # expand spark guide
        try:
            page.locator("#adminmenu a:has-text('Spark Guide')").first.hover()
            page.wait_for_timeout(400)
        except Exception:
            pass
        hotspots["pb-00-rules.png"] = shot(
            page,
            "pb-00-rules.png",
            [{"n": 1, "label": "Spark Guide in left menu", "sel": "#adminmenu a:has-text('Spark Guide')"}],
        )

        open_blank_page(page)

        # --- pb-01 inserter ---
        dismiss(page)
        page.locator("button[aria-label='Block Inserter']").first.click(timeout=8000)
        page.wait_for_timeout(700)
        hotspots["pb-01-inserter.png"] = shot(
            page,
            "pb-01-inserter.png",
            [
                {"n": 1, "label": "Blue + Block Inserter", "sel": "button[aria-label='Block Inserter']"},
                {"n": 2, "label": "Inserter panel", "sel": ".block-editor-inserter__menu, .block-editor-tabbed-sidebar, .editor-inserter-sidebar"},
            ],
        )

        # --- pb-02 patterns tab ---
        open_inserter_patterns(page)
        hotspots["pb-02-patterns-tab.png"] = shot(
            page,
            "pb-02-patterns-tab.png",
            [
                {"n": 1, "label": "Patterns tab", "sel": "button:has-text('Patterns')"},
                {"n": 2, "label": "Spark categories area", "sel": ".block-editor-inserter__panel-content, .block-editor-inserter__category-panel, .block-editor-tabbed-sidebar__tabpanel"},
            ],
        )

        # Category shots
        cats = [
            ("pb-03-cat-pages.png", "Spark pages"),
            ("pb-04-cat-layout.png", "Spark layout"),
            ("pb-05-cat-cards.png", "Spark cards"),
            ("pb-06-cat-content.png", "Spark content"),
            ("pb-07-cat-cta.png", "Spark CTAs"),
            ("pb-08-cat-forms.png", "Spark forms"),
        ]
        for fname, label in cats:
            open_blank_page(page)
            open_inserter_patterns(page)
            click_pattern_category(page, label)
            page.wait_for_timeout(600)
            hotspots[fname] = shot(
                page,
                fname,
                [
                    {"n": 1, "label": f"{label} category", "sel": f"button:has-text('{label}')"},
                    {"n": 2, "label": "Pattern cards/previews", "top": "48%", "left": "42%"},
                ],
            )

        # --- Samples via wp.data ---
        open_blank_page(page)
        insert_pattern(page, "sparkvn/split")
        hotspots["pb-09-sample-split.png"] = shot(
            page,
            "pb-09-sample-split.png",
            [
                {"n": 1, "label": "Inserted Split on canvas", "sel": ".editor-styles-wrapper .wp-block-columns, .editor-styles-wrapper .is-root-container"},
                {"n": 2, "label": "Image side", "sel": ".editor-styles-wrapper img"},
            ],
        )

        open_blank_page(page)
        insert_pattern(page, "sparkvn/faq")
        try:
            page.locator("button[aria-label='Settings']").first.click(timeout=2000)
        except Exception:
            pass
        page.wait_for_timeout(400)
        hotspots["pb-10-sample-faq.png"] = shot(
            page,
            "pb-10-sample-faq.png",
            [
                {"n": 1, "label": "FAQ details list", "sel": ".editor-styles-wrapper details, .editor-styles-wrapper .wp-block-details"},
                {"n": 2, "label": "Block sidebar", "sel": ".interface-complementary-area, .editor-sidebar"},
            ],
        )

        open_blank_page(page)
        insert_pattern(page, "sparkvn/cta-band")
        hotspots["pb-11-sample-cta.png"] = shot(
            page,
            "pb-11-sample-cta.png",
            [
                {"n": 1, "label": "Purple CTA band", "sel": ".editor-styles-wrapper .wp-block-group, .editor-styles-wrapper"},
                {"n": 2, "label": "CTA button", "sel": ".editor-styles-wrapper .wp-block-button, .editor-styles-wrapper a.wp-block-button__link"},
            ],
        )

        # Edit copy — select first heading
        open_blank_page(page)
        insert_pattern(page, "sparkvn/split")
        page.evaluate(
            """() => {
            const h = document.querySelector('.editor-styles-wrapper h2, .editor-styles-wrapper h1, .editor-styles-wrapper h3');
            if (h) h.click();
        }"""
        )
        page.wait_for_timeout(300)
        open_list_view(page)
        hotspots["pb-12-edit-copy.png"] = shot(
            page,
            "pb-12-edit-copy.png",
            [
                {"n": 1, "label": "Selected heading/paragraph", "sel": ".editor-styles-wrapper h2, .editor-styles-wrapper h1"},
                {"n": 2, "label": "List View", "sel": ".block-editor-list-view-tree, .editor-list-view-sidebar"},
            ],
        )

        # Replace image toolbar
        open_blank_page(page)
        insert_pattern(page, "sparkvn/split")
        page.evaluate(
            """() => {
            const img = document.querySelector('.editor-styles-wrapper img');
            if (img) img.click();
        }"""
        )
        page.wait_for_timeout(500)
        hotspots["pb-13-replace-image.png"] = shot(
            page,
            "pb-13-replace-image.png",
            [
                {"n": 1, "label": "Selected image", "sel": ".editor-styles-wrapper img"},
                {"n": 2, "label": "Replace control", "sel": "button:has-text('Replace'), .block-editor-block-toolbar button[aria-label*='Replace']"},
            ],
        )

        # Block styles — insert group via columns split pattern already; select group
        open_blank_page(page)
        insert_pattern(page, "sparkvn/split")
        page.evaluate(
            """() => {
            const col = document.querySelector('.editor-styles-wrapper .wp-block-columns');
            if (col) col.click();
        }"""
        )
        try:
            page.locator("button[aria-label='Settings']").first.click(timeout=2000)
        except Exception:
            pass
        page.wait_for_timeout(400)
        # try open styles tab
        for sel in ["button:has-text('Styles')", "button[aria-label='Styles']", "[data-tab-id*='styles']"]:
            try:
                t = page.locator(sel).first
                if t.count() and t.is_visible():
                    t.click(timeout=1500)
                    page.wait_for_timeout(400)
                    break
            except Exception:
                pass
        hotspots["pb-14-block-styles.png"] = shot(
            page,
            "pb-14-block-styles.png",
            [
                {"n": 1, "label": "Selected columns/group", "sel": ".editor-styles-wrapper .wp-block-columns"},
                {"n": 2, "label": "Styles / settings sidebar", "sel": ".interface-complementary-area, .editor-sidebar"},
            ],
        )

        # Custom blocks
        open_blank_page(page)
        insert_block(page, "sparkvn/hero", {"variation": "page", "title": "Sample hero title", "eyebrow": "SPARK", "lead": "Lead text for the guide sample."})
        hotspots["pb-15-block-hero.png"] = shot(
            page,
            "pb-15-block-hero.png",
            [
                {"n": 1, "label": "Hero on canvas", "sel": ".editor-styles-wrapper .hero, .editor-styles-wrapper [class*='hero']"},
                {"n": 2, "label": "Hero settings sidebar", "sel": ".interface-complementary-area, .editor-sidebar"},
            ],
        )

        open_blank_page(page)
        insert_block(page, "sparkvn/form", {"variation": "assessment", "heading": "Book a Free Assessment"})
        hotspots["pb-16-block-form.png"] = shot(
            page,
            "pb-16-block-form.png",
            [
                {"n": 1, "label": "Form on canvas", "sel": ".editor-styles-wrapper .form-card, .editor-styles-wrapper form"},
                {"n": 2, "label": "Form settings sidebar", "sel": ".interface-complementary-area, .editor-sidebar"},
            ],
        )

        open_blank_page(page)
        # tabs may need inner blocks — try pattern first
        r = insert_pattern(page, "sparkvn/tabs-levels")
        if not (isinstance(r, dict) and r.get("ok")):
            insert_block(page, "sparkvn/tabs", {"variation": "default"})
        hotspots["pb-17-block-tabs.png"] = shot(
            page,
            "pb-17-block-tabs.png",
            [
                {"n": 1, "label": "Tab bar", "sel": ".editor-styles-wrapper .tabs, .editor-styles-wrapper [class*='tab']"},
                {"n": 2, "label": "Panel content", "sel": ".editor-styles-wrapper .tab-panel, .editor-styles-wrapper .is-root-container"},
            ],
        )

        open_blank_page(page)
        insert_block(
            page,
            "sparkvn/card",
            {"variation": "hub", "title": "Sample card", "excerpt": "Card excerpt for the CMS guide."},
        )
        hotspots["pb-18-block-card.png"] = shot(
            page,
            "pb-18-block-card.png",
            [
                {"n": 1, "label": "Card on canvas", "sel": ".editor-styles-wrapper .hub-card, .editor-styles-wrapper .adv-card, .editor-styles-wrapper"},
                {"n": 2, "label": "Card settings sidebar", "sel": ".interface-complementary-area, .editor-sidebar"},
            ],
        )

        open_blank_page(page)
        insert_block(page, "sparkvn/query-programs", {})
        hotspots["pb-19-block-query.png"] = shot(
            page,
            "pb-19-block-query.png",
            [
                {"n": 1, "label": "Query programs on canvas", "sel": ".editor-styles-wrapper"},
                {"n": 2, "label": "Query settings", "sel": ".interface-complementary-area, .editor-sidebar"},
            ],
        )

        # Compose: page-guide starter + list view
        open_blank_page(page)
        insert_pattern(page, "sparkvn/page-guide")
        open_list_view(page)
        hotspots["pb-20-compose.png"] = shot(
            page,
            "pb-20-compose.png",
            [
                {"n": 1, "label": "List View sections", "sel": ".block-editor-list-view-tree, .editor-list-view-sidebar"},
                {"n": 2, "label": "Composed page canvas", "sel": ".editor-styles-wrapper .is-root-container"},
            ],
        )

        # Also refresh pages-01 if needed
        page.goto(f"{BASE}/wp-admin/edit.php?post_type=page", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        hotspots["pages-01-add-new.png"] = shot(
            page,
            "pages-01-add-new.png",
            [
                {"n": 1, "label": "Pages menu", "sel": "#adminmenu a.menu-top:has-text('Pages'), #menu-pages > a"},
                {"n": 2, "label": "Add New", "sel": "#menu-pages a:has-text('Add'), #adminmenu a:has-text('Add Page')"},
            ],
        )

        browser.close()

    HOTSPOTS_PATH.write_text(json.dumps(hotspots, indent=2))
    print(f"Wrote {HOTSPOTS_PATH} ({len(hotspots)} shots)")


if __name__ == "__main__":
    main()
