#!/usr/bin/env python3
"""Capture + bake CMS Guide screenshots for Menus and Languages (Polylang)."""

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
LEG = ROOT / "assets/cms-guide/legends.json"
OUT.mkdir(parents=True, exist_ok=True)
RAW.mkdir(parents=True, exist_ok=True)
VW, VH = 1440, 900


def login(page):
    page.goto(f"{BASE}/wp-login.php", wait_until="domcontentloaded", timeout=60000)
    page.fill("#user_login", USER)
    page.fill("#user_pass", PASS)
    page.click("#wp-submit")
    page.wait_for_timeout(2500)
    if "wp-admin" not in page.url:
        raise RuntimeError(f"Login failed: {page.url}")


def dismiss(page):
    for _ in range(4):
        page.keyboard.press("Escape")
        page.wait_for_timeout(60)
    page.evaluate(
        """() => document.querySelectorAll('.commands-command-menu__overlay,.components-modal__screen-overlay').forEach(e=>e.remove())"""
    )


def measure(page, selector: str):
    root = page.locator(selector)
    for i in range(min(root.count(), 12)):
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
        box = loc.bounding_box(timeout=2000)
        if not box:
            continue
        cx = box["x"] + box["width"] / 2
        cy = box["y"] + box["height"] / 2
        if cx < -20 or cy < -20 or cx > VW + 20 or cy > VH + 20:
            continue
        return (cx, cy)
    return None


def measure_first(page, selectors):
    for sel in selectors:
        pt = measure(page, sel)
        if pt:
            return pt
    return None


def bake(path: Path, marks: list[dict]):
    img = Image.open(path).convert("RGBA")
    draw = ImageDraw.Draw(img)
    try:
        font = ImageFont.truetype("/System/Library/Fonts/Supplemental/Arial Bold.ttf", 18)
    except Exception:
        font = ImageFont.load_default()
    r = 16
    for m in marks:
        x, y = int(m["x"]), int(m["y"])
        x = max(r + 2, min(img.width - r - 2, x))
        y = max(r + 2, min(img.height - r - 2, y))
        draw.ellipse((x - r - 2, y - r - 2, x + r + 2, y + r + 2), fill=(175, 134, 58, 255))
        draw.ellipse((x - r, y - r, x + r, y + r), fill=(93, 28, 97, 255))
        text = str(m["n"])
        try:
            bbox = draw.textbbox((0, 0), text, font=font)
            tw, th = bbox[2] - bbox[0], bbox[3] - bbox[1]
        except Exception:
            tw, th = 10, 14
        draw.text((x - tw / 2, y - th / 2 - 1), text, fill=(255, 255, 255, 255), font=font)
    img.convert("RGB").save(path, "PNG")


def capture(page, name: str, marks_spec: list[dict]):
    raw_path = RAW / name
    out_path = OUT / name
    page.screenshot(path=str(raw_path), full_page=False)
    Image.open(raw_path).save(out_path)
    marks = []
    legend = []
    for spec in marks_spec:
        pt = measure_first(page, spec.get("sels", []))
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


def ensure_polylang_languages(page):
    """Finish wizard / ensure EN + VI exist."""
    page.goto(f"{BASE}/wp-admin/admin.php?page=mlang", wait_until="domcontentloaded", timeout=60000)
    page.wait_for_timeout(800)
    url = page.url
    print("polylang landing:", url)

    if "mlang_wizard" in url or page.locator("text=Setup wizard").count():
        # Step through wizard as far as possible
        for step in range(8):
            print("wizard step", step, page.url)
            # Prefer adding English / Vietnamese if UI shows language search
            try:
                search = page.locator("input[type='search'], input.pll-select-language, #lang_list")
                if search.count() and search.first.is_visible():
                    search.first.fill("English")
                    page.wait_for_timeout(400)
                    page.keyboard.press("Enter")
                    page.wait_for_timeout(400)
            except Exception:
                pass
            # Click common continue buttons
            clicked = False
            for sel in [
                "button:has-text('Continue')",
                "button:has-text('Next')",
                "input[value='Continue']",
                "button:has-text('Skip')",
                "a:has-text('Continue')",
                "button:has-text('Finish')",
                "button:has-text('Go to Pages')",
                "button:has-text('Return to Dashboard')",
            ]:
                try:
                    btn = page.locator(sel).first
                    if btn.count() and btn.is_visible():
                        btn.click(timeout=2000)
                        page.wait_for_timeout(1200)
                        clicked = True
                        break
                except Exception:
                    continue
            if "page=mlang" in page.url and "wizard" not in page.url:
                break
            if not clicked:
                break

    # Ensure languages via Languages screen form if empty
    page.goto(f"{BASE}/wp-admin/admin.php?page=mlang", wait_until="domcontentloaded")
    page.wait_for_timeout(800)
    body = page.locator("#wpbody-content").inner_text()
    print("languages body sample:", body[:300].replace("\n", " / "))

    def add_lang(name: str, locale: str, slug: str):
        page.goto(f"{BASE}/wp-admin/admin.php?page=mlang", wait_until="domcontentloaded")
        page.wait_for_timeout(600)
        if page.locator(f"td:has-text('{name}'), td:has-text('{slug}')").count():
            print(f"lang exists: {name}")
            return
        # Classic Polylang add form
        try:
            if page.locator("#lang_list").count():
                page.select_option("#lang_list", label=name)
            elif page.locator("select[name='lang_list']").count():
                page.select_option("select[name='lang_list']", label=name)
            else:
                # fill fields manually if present
                if page.locator("#lang_name").count():
                    page.fill("#lang_name", name)
                if page.locator("#lang_locale").count():
                    page.fill("#lang_locale", locale)
                if page.locator("#lang_slug").count():
                    page.fill("#lang_slug", slug)
            page.wait_for_timeout(300)
            for sel in ["#submit", "input#submit", "input[value='Add new language']", "button:has-text('Add')"]:
                try:
                    b = page.locator(sel).first
                    if b.count() and b.is_visible():
                        b.click(timeout=2000)
                        page.wait_for_timeout(1500)
                        print(f"added lang {name}")
                        return
                except Exception:
                    continue
        except Exception as e:
            print("add_lang error", name, e)

    if "English" not in body and "en" not in body.lower():
        add_lang("English", "en_US", "en")
    if "Vietnamese" not in body and "vi" not in body.lower():
        add_lang("Vietnamese", "vi", "vi")


def main():
    legends = {}
    if LEG.exists():
        try:
            legends = json.loads(LEG.read_text())
        except Exception:
            legends = {}
    hotspots = {}
    if HOT.exists():
        try:
            hotspots = json.loads(HOT.read_text())
        except Exception:
            hotspots = {}

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True, channel="chrome")
        page = browser.new_page(viewport={"width": VW, "height": VH})
        login(page)

        # ---------- MENUS ----------
        page.goto(f"{BASE}/wp-admin/nav-menus.php", wait_until="domcontentloaded", timeout=60000)
        page.wait_for_timeout(900)
        # Hover Appearance to show Menus in some installs; also ensure submenu visible
        try:
            page.locator("#menu-appearance > a").first.hover()
            page.wait_for_timeout(400)
        except Exception:
            pass
        legends["menus-01-open.png"] = capture(
            page,
            "menus-01-open.png",
            [
                {"n": 1, "label": "Appearance → Menus", "sels": ["#menu-appearance a:has-text('Menus')", "#adminmenu a[href*='nav-menus.php']"], "fallback": (7, 55)},
                {"n": 2, "label": "Edit Menus screen", "sels": ["h1", ".nav-tab-active", "#menu-to-edit"], "fallback": (40, 22)},
            ],
        )

        # Expand first menu item if present
        try:
            page.locator("#menu-to-edit .menu-item-handle").first.click(timeout=2000)
            page.wait_for_timeout(300)
            page.locator("#menu-to-edit .item-edit").first.click(timeout=2000)
            page.wait_for_timeout(400)
        except Exception:
            pass
        legends["menus-02-structure.png"] = capture(
            page,
            "menus-02-structure.png",
            [
                {"n": 1, "label": "Menu item list (drag to reorder)", "sels": ["#menu-to-edit", ".menu-item-bar"], "fallback": (45, 45)},
                {"n": 2, "label": "Expand item → Navigation Label", "sels": ["input.edit-menu-item-title", ".field-title-attribute", ".menu-item-settings"], "fallback": (55, 40)},
            ],
        )

        # Open Pages panel
        try:
            page.locator("#add-post-type-page .accordion-section-title, #add-post-type-page h3, button:has-text('Pages')").first.click(timeout=2000)
            page.wait_for_timeout(400)
        except Exception:
            pass
        legends["menus-03-add.png"] = capture(
            page,
            "menus-03-add.png",
            [
                {"n": 1, "label": "Pages / Custom Links panels", "sels": ["#add-post-type-page", "#add-custom-links", ".categorydiv"], "fallback": (18, 40)},
                {"n": 2, "label": "Add to Menu", "sels": ["#add-post-type-page .submit-add-to-menu", "input[value='Add to Menu']", "button:has-text('Add to Menu')"], "fallback": (18, 55)},
            ],
        )

        page.goto(f"{BASE}/wp-admin/nav-menus.php?action=locations", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        legends["menus-04-locations.png"] = capture(
            page,
            "menus-04-locations.png",
            [
                {"n": 1, "label": "Manage Locations tab / Primary row", "sels": ["a.nav-tab-active:has-text('Manage Locations')", "a:has-text('Manage Locations')", "text=Primary"], "fallback": (30, 22)},
                {"n": 2, "label": "Primary display location", "sels": ["select[name*='menu_locations']", "#locations-menu-1", "tr:has-text('Primary') select"], "fallback": (45, 40)},
            ],
        )

        page.goto(f"{BASE}/wp-admin/nav-menus.php", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        legends["menus-05-save.png"] = capture(
            page,
            "menus-05-save.png",
            [
                {"n": 1, "label": "Save Menu button", "sels": ["#save_menu_header", "input[name='save_menu']", "input[value='Save Menu']", "button:has-text('Save Menu')"], "fallback": (78, 18)},
            ],
        )

        # ---------- LANGUAGES ----------
        # Plugin list
        page.goto(f"{BASE}/wp-admin/plugins.php", wait_until="domcontentloaded")
        page.wait_for_timeout(800)
        try:
            page.locator("tr:has-text('Polylang')").first.scroll_into_view_if_needed(timeout=2000)
        except Exception:
            pass
        legends["lang-01-plugin.png"] = capture(
            page,
            "lang-01-plugin.png",
            [
                {"n": 1, "label": "Plugins → Polylang", "sels": ["#menu-plugins > a", "#adminmenu a:has-text('Plugins')"], "fallback": (7, 48)},
                {"n": 2, "label": "Activate / active status", "sels": ["tr:has-text('Polylang') .activate a", "tr:has-text('Polylang') .deactivate a", "tr:has-text('Polylang') strong", "tr:has-text('Polylang')"], "fallback": (35, 42)},
            ],
        )

        ensure_polylang_languages(page)

        # Wizard or languages — capture current useful screen
        page.goto(f"{BASE}/wp-admin/admin.php?page=mlang_wizard", wait_until="domcontentloaded")
        page.wait_for_timeout(600)
        if "wizard" in page.url or page.locator("text=wizard").count():
            legends["lang-02-wizard.png"] = capture(
                page,
                "lang-02-wizard.png",
                [
                    {"n": 1, "label": "Add / select languages", "sels": ["select", ".pll-wizard", "#lang_list", "input[type='search']", ".form-table"], "fallback": (40, 35)},
                    {"n": 2, "label": "Continue / next step", "sels": ["button:has-text('Continue')", "button:has-text('Next')", "input[value='Continue']", "button:has-text('Finish')"], "fallback": (55, 80)},
                ],
            )
        else:
            page.goto(f"{BASE}/wp-admin/admin.php?page=mlang", wait_until="domcontentloaded")
            page.wait_for_timeout(600)
            legends["lang-02-wizard.png"] = capture(
                page,
                "lang-02-wizard.png",
                [
                    {"n": 1, "label": "Add / select languages", "sels": ["#lang_list", "#col-left", ".form-wrap"], "fallback": (20, 40)},
                    {"n": 2, "label": "Continue / next step", "sels": ["#submit", "input#submit", "input[value*='Add']"], "fallback": (20, 75)},
                ],
            )

        page.goto(f"{BASE}/wp-admin/admin.php?page=mlang", wait_until="domcontentloaded")
        page.wait_for_timeout(800)
        try:
            page.locator("#toplevel_page_mlang > a, #adminmenu a:has-text('Languages')").first.hover()
            page.wait_for_timeout(300)
        except Exception:
            pass
        legends["lang-03-list.png"] = capture(
            page,
            "lang-03-list.png",
            [
                {"n": 1, "label": "Languages admin menu", "sels": ["#toplevel_page_mlang > a", "#adminmenu a.menu-top:has-text('Languages')", "#adminmenu a:has-text('Languages')"], "fallback": (7, 50)},
                {"n": 2, "label": "Languages table", "sels": [".wp-list-table", "#col-right", "table.languages"], "fallback": (50, 40)},
            ],
        )

        # Translate metabox on a page
        page.goto(f"{BASE}/wp-admin/edit.php?post_type=page", wait_until="domcontentloaded")
        page.wait_for_timeout(700)
        first = page.locator("#the-list .row-title").first
        if first.count():
            href = first.get_attribute("href")
            page.goto(href if href.startswith("http") else f"{BASE}{href}", wait_until="domcontentloaded", timeout=90000)
            page.wait_for_timeout(1800)
            dismiss(page)
            # open document sidebar
            page.evaluate(
                """() => { try { const {dispatch,select}=wp.data; if(select('core/edit-post')&&!select('core/edit-post').isEditorSidebarOpened()){dispatch('core/edit-post').openGeneralSidebar('edit-post/document');}} catch(e){} }"""
            )
            page.wait_for_timeout(500)
        legends["lang-04-translate.png"] = capture(
            page,
            "lang-04-translate.png",
            [
                {"n": 1, "label": "Languages metabox / flags", "sels": ["#ml_box", "#pll_box", ".pll-translation-columns", "fieldset.pll-translation", ".components-panel__body:has-text('Languages')", "text=Languages"], "fallback": (88, 28)},
                {"n": 2, "label": "Add translation (+)", "sels": ["#ml_box a", "#pll_box a", ".pll-translation-columns a", "a[title*='Add']", "a[aria-label*='Add']"], "fallback": (90, 32)},
            ],
        )

        page.goto(f"{BASE}/wp-admin/nav-menus.php", wait_until="domcontentloaded")
        page.wait_for_timeout(800)
        legends["lang-05-menus.png"] = capture(
            page,
            "lang-05-menus.png",
            [
                {"n": 1, "label": "Menu language / translations", "sels": [".pll-menu-language", "#pll-menu-lang", "text=Language", ".menu-settings"], "fallback": (70, 22)},
                {"n": 2, "label": "Primary location for this language", "sels": ["input[name='menu-locations[menu-1]']", "label:has-text('Primary')", ".menu-settings"], "fallback": (40, 72)},
            ],
        )

        # Switcher: Languages → Settings
        page.goto(f"{BASE}/wp-admin/admin.php?page=mlang_settings", wait_until="domcontentloaded")
        page.wait_for_timeout(800)
        if "mlang_settings" not in page.url:
            page.goto(f"{BASE}/wp-admin/admin.php?page=mlang", wait_until="domcontentloaded")
            page.wait_for_timeout(500)
            try:
                page.locator("a:has-text('Settings')").first.click(timeout=2000)
                page.wait_for_timeout(800)
            except Exception:
                pass
        legends["lang-06-switcher.png"] = capture(
            page,
            "lang-06-switcher.png",
            [
                {"n": 1, "label": "Language switcher settings / menu item", "sels": ["text=Language switcher", "text=URL modifications", ".form-table", "#wpbody-content .wrap"], "fallback": (40, 40)},
            ],
        )

        browser.close()

    for k in list(legends.keys()):
        if k.startswith(("menus-", "lang-")):
            hotspots[k] = []
    # merge: keep other hotspots empty entries
    HOT.write_text(json.dumps(hotspots, indent=2))
    LEG.write_text(json.dumps(legends, indent=2))
    new = [k for k in legends if k.startswith(("menus-", "lang-"))]
    print(f"Baked {len(new)} menus/lang screenshots; updated legends.json + hotspots.json")


if __name__ == "__main__":
    main()
