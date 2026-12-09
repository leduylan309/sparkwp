#!/usr/bin/env python3
"""Capture WordPress admin screenshots for Spark CMS Guide."""

from pathlib import Path
from playwright.sync_api import sync_playwright

BASE = "http://localhost:8080"
USER = "admin"
PASS = "SparkGuide2026!"
OUT = Path(__file__).resolve().parents[1] / "assets/cms-guide/shots"
RAW = Path(__file__).resolve().parents[1] / "assets/cms-guide/raw"
OUT.mkdir(parents=True, exist_ok=True)
RAW.mkdir(parents=True, exist_ok=True)

# (filename, path after login, optional wait selector, optional click selectors)
SHOTS = [
    ("overview-menu.png", "/wp-admin/index.php", "#adminmenu", None),
    ("posts-01-add-new.png", "/wp-admin/edit.php", "#adminmenu", None),
    ("posts-02-title.png", "/wp-admin/post-new.php", ".editor-styles-wrapper, .edit-post-visual-editor, .wp-block-post-title", None),
    ("posts-03-body.png", "/wp-admin/post-new.php", ".editor-styles-wrapper, .edit-post-visual-editor", None),
    ("posts-04-categories.png", "/wp-admin/post-new.php", ".interface-complementary-area, .editor-sidebar", None),
    ("posts-05-featured.png", "/wp-admin/post-new.php", ".interface-complementary-area, .editor-sidebar", None),
    ("posts-06-excerpt.png", "/wp-admin/post-new.php", ".interface-complementary-area, .editor-sidebar", None),
    ("posts-07-author.png", "/wp-admin/post-new.php", ".interface-complementary-area, .editor-sidebar", None),
    ("posts-08-preview.png", "/wp-admin/post-new.php", ".editor-header, .edit-post-header", None),
    ("posts-09-publish.png", "/wp-admin/post-new.php", ".editor-header, .edit-post-header", None),
    ("posts-10-media.png", "/wp-admin/media-new.php", "#wpbody-content", None),
    ("pages-01-add-new.png", "/wp-admin/edit.php?post_type=page", "#adminmenu", None),
    ("pages-02-patterns.png", "/wp-admin/post-new.php?post_type=page", ".editor-styles-wrapper, .edit-post-visual-editor", None),
    ("pages-03-replace.png", "/wp-admin/post-new.php?post_type=page", ".editor-styles-wrapper, .edit-post-visual-editor", None),
    ("pages-04-hero-form.png", "/wp-admin/post-new.php?post_type=page", ".editor-styles-wrapper, .edit-post-visual-editor", None),
    ("pages-05-cta.png", "/wp-admin/post-new.php?post_type=page", ".editor-styles-wrapper, .edit-post-visual-editor", None),
    ("pages-06-solid.png", "/wp-admin/post-new.php?post_type=page", ".editor-styles-wrapper, .edit-post-visual-editor", None),
    ("pages-07-publish.png", "/wp-admin/post-new.php?post_type=page", ".editor-header, .edit-post-header", None),
    ("programs-01-add.png", "/wp-admin/edit.php?post_type=spark_program", "#adminmenu", None),
    ("programs-02-starter.png", "/wp-admin/post-new.php?post_type=spark_program", ".editor-styles-wrapper, .edit-post-visual-editor", None),
    ("programs-03-tabs.png", "/wp-admin/post-new.php?post_type=spark_program", ".editor-styles-wrapper, .edit-post-visual-editor", None),
    ("programs-04-publish.png", "/wp-admin/post-new.php?post_type=spark_program", ".editor-header, .edit-post-header", None),
    ("prizes-01-edit.png", "/wp-admin/edit.php?post_type=spark_prize", "#adminmenu", None),
    ("prizes-02-groups.png", "/wp-admin/post-new.php?post_type=spark_prize", "#poststuff, .block-editor", None),
    ("prizes-03-store.png", "/spark-store/", "body", None),
    ("resources-01-add.png", "/wp-admin/edit.php?post_type=spark_resource", "#adminmenu", None),
    ("resources-02-fields.png", "/wp-admin/post-new.php?post_type=spark_resource", "#poststuff, .block-editor", None),
    ("resources-03-library.png", "/resource-library/", "body", None),
    ("leads-01-list.png", "/wp-admin/edit.php?post_type=spark_lead", "#adminmenu", None),
    ("leads-02-detail.png", "/wp-admin/edit.php?post_type=spark_lead", "#the-list", None),
    ("leads-03-mail-status.png", "/wp-admin/edit.php?post_type=spark_lead", "#the-list", None),
    ("email-01-settings.png", "/wp-admin/options-general.php?page=sparkvn-email", ".wrap", None),
    ("email-02-toggle.png", "/wp-admin/options-general.php?page=sparkvn-email", ".wrap", None),
    ("email-03-smtp.png", "/wp-admin/options-general.php?page=sparkvn-email", ".wrap", None),
    ("email-04-test.png", "/wp-admin/options-general.php?page=sparkvn-email", ".wrap", None),
    ("email-05-flow.png", "/wp-admin/edit.php?post_type=spark_lead", "#adminmenu", None),
]


def login(page):
    page.goto(f"{BASE}/wp-login.php", wait_until="domcontentloaded", timeout=60000)
    page.fill("#user_login", USER)
    page.fill("#user_pass", PASS)
    page.click("#wp-submit")
    page.wait_for_url("**/wp-admin/**", timeout=60000)
    page.wait_for_timeout(1500)
    page.wait_for_selector("#wpadminbar", timeout=60000)


def maybe_dismiss_editor_modals(page):
    # Close command palette / modals that obscure the canvas.
    try:
        page.keyboard.press("Escape")
        page.wait_for_timeout(200)
        page.keyboard.press("Escape")
    except Exception:
        pass
    for sel in [
        'button:has-text("Close")',
        'button:has-text("Skip")',
        'button[aria-label="Close"]',
        '.components-modal__header button',
    ]:
        try:
            loc = page.locator(sel).first
            if loc.count() and loc.is_visible():
                loc.click(timeout=1000)
        except Exception:
            pass


def open_settings_sidebar(page):
    maybe_dismiss_editor_modals(page)
    # Ensure document sidebar open
    for sel in [
        'button[aria-label="Settings"]',
        'button[aria-label="Settings"]:visible',
        'button:has-text("Settings")',
    ]:
        try:
            btn = page.locator(sel).first
            if btn.count():
                btn.click(timeout=2000)
                page.wait_for_timeout(500)
                break
        except Exception:
            continue
    # Prefer Post/Page tab over Block
    for sel in [
        'button[data-tab-id="edit-post/document"]',
        'button:has-text("Post")',
        'button:has-text("Page")',
        'button[aria-label="Post"]',
        'button[aria-label="Page"]',
    ]:
        try:
            tab = page.locator(sel).first
            if tab.count() and tab.is_visible():
                tab.click(timeout=1500)
                page.wait_for_timeout(400)
                break
        except Exception:
            continue


def capture(page, filename, path, wait_sel, clicks):
    url = path if path.startswith("http") else f"{BASE}{path}"
    page.goto(url, wait_until="domcontentloaded", timeout=90000)
    page.wait_for_timeout(1200)
    maybe_dismiss_editor_modals(page)
    if "/post-new.php" in path or "post_type=spark_program" in path and "post-new" in path:
        open_settings_sidebar(page)
    if wait_sel:
        for part in wait_sel.split(","):
            part = part.strip()
            try:
                page.wait_for_selector(part, timeout=8000)
                break
            except Exception:
                continue
    if clicks:
        for sel in clicks:
            try:
                page.locator(sel).first.click(timeout=2000)
                page.wait_for_timeout(400)
            except Exception:
                pass
    # Highlight Spark Guide menu if present
    page.evaluate(
        """() => {
      const a = document.querySelector('#adminmenu a[href*="sparkvn-guide"]');
      if (a) {
        const li = a.closest('li');
        if (li) li.style.outline = '3px solid #AF863A';
      }
    }"""
    )
    dest = OUT / filename
    raw = RAW / filename
    page.screenshot(path=str(raw), full_page=False)
    page.screenshot(path=str(dest), full_page=False)
    print(f"OK {filename}")


def main():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True, channel="chrome")
        context = browser.new_context(viewport={"width": 1440, "height": 900})
        page = context.new_page()
        login(page)
        # Open first lead for detail shots if any
        page.goto(f"{BASE}/wp-admin/edit.php?post_type=spark_lead", wait_until="domcontentloaded")
        page.wait_for_timeout(800)
        first = page.locator("#the-list .row-title").first
        lead_edit = None
        if first.count():
            lead_edit = first.get_attribute("href")

        for filename, path, wait_sel, clicks in SHOTS:
            try:
                if filename in ("leads-02-detail.png", "leads-03-mail-status.png") and lead_edit:
                    capture(page, filename, lead_edit.replace(BASE, "") if lead_edit.startswith(BASE) else lead_edit, "#poststuff, .wrap", None)
                else:
                    capture(page, filename, path, wait_sel, clicks)
            except Exception as e:
                print(f"FAIL {filename}: {e}")
        browser.close()


if __name__ == "__main__":
    main()
