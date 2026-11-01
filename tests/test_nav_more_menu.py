"""
Automated Playwright Test Suite for Desktop Navigation "More" Dropdown (Fix #47)

Verifies:
1. No gap between trigger button and panel (cursor moves safely across invisible bridge).
2. ~150ms graceful close delay on mouse leave.
3. Dropdown stays open on :focus-within.
4. Click-toggle on button with aria-expanded updates.
5. Escape key closes menu and returns focus to button.
6. Click outside closes the menu.
7. Responsive testing at 1024px, 1280px, and 1440px desktop viewports.
8. Keyboard-only navigation.
"""

import os
import sys
import time
import socket
import subprocess
import pytest

pytest.importorskip("playwright")
from playwright.sync_api import sync_playwright

SERVER_HOST = "127.0.0.1"
SERVER_PORT = 8899
SERVER_URL = f"http://{SERVER_HOST}:{SERVER_PORT}"


def wait_for_port(host, port, timeout=5.0):
    start = time.time()
    while time.time() - start < timeout:
        try:
            with socket.create_connection((host, port), timeout=0.5):
                return True
        except OSError:
            time.sleep(0.1)
    return False


@pytest.fixture(scope="module")
def php_server():
    root_dir = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    router_file = os.path.join(root_dir, "scratch", "server_router.php")
    
    proc = subprocess.Popen(
        ["php", "-S", f"{SERVER_HOST}:{SERVER_PORT}", router_file],
        cwd=root_dir,
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL
    )
    assert wait_for_port(SERVER_HOST, SERVER_PORT, timeout=6.0), "PHP server failed to start on port 8899"
    yield SERVER_URL
    proc.terminate()
    proc.wait()


@pytest.fixture(scope="module")
def playwright_instance():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        yield browser
        browser.close()


@pytest.mark.parametrize("width,height", [
    (1024, 768),
    (1280, 800),
    (1440, 900),
])
def test_nav_more_hover_move_and_click(php_server, playwright_instance, width, height, tmp_path_factory):
    """
    Test hover over 'More', moving cursor across the bridge into panel, and clicking an item.
    Also verifies aria-expanded and panel visibility.
    """
    proof_dir = os.path.join("scratch", "screenshots", "nav_more_menu")
    os.makedirs(proof_dir, exist_ok=True)

    context = playwright_instance.new_context(
        viewport={"width": width, "height": height},
        record_video_dir=proof_dir if width == 1280 else None,
        record_video_size={"width": 1280, "height": 800} if width == 1280 else None,
    )
    page = context.new_page()
    page.goto(f"{SERVER_URL}/", wait_until="domcontentloaded")

    # Assert desktopPrimaryNav is visible at this desktop viewport
    nav = page.locator("#desktopPrimaryNav")
    assert nav.is_visible(), f"desktopPrimaryNav must be visible at {width}px"

    more_btn = page.locator("#desktopMoreMenuBtn")
    more_panel = page.locator("#desktopMoreMenuPanel")
    container = page.locator("#desktopMoreMenuContainer")

    assert more_btn.is_visible()
    assert more_btn.get_attribute("aria-expanded") == "false"

    # Hover the More button
    more_btn.hover()
    page.wait_for_timeout(50)
    assert more_panel.is_visible(), "More dropdown panel should open on hover"

    # Move cursor smoothly from button down to the first menu item across the padding bridge
    btn_box = more_btn.bounding_box()
    assert btn_box is not None
    # Start at center of button
    start_x = btn_box["x"] + btn_box["width"] / 2
    start_y = btn_box["y"] + btn_box["height"] / 2

    # Step cursor down across the bridge in tiny 2px increments
    for y in range(int(start_y), int(start_y + 35), 2):
        page.mouse.move(start_x, y)
        page.wait_for_timeout(10)
        # Verify panel never closed during the transition
        assert more_panel.is_visible(), f"Panel closed unexpectedly at y={y} during mouse movement"

    # Now hover specifically on first item (Current Affairs) inside the panel
    first_item = more_panel.locator('a').first
    assert first_item.is_visible()
    first_item.hover()
    assert more_panel.is_visible()

    # Capture screenshot at this viewport
    screenshot_path = os.path.join(proof_dir, f"more_menu_{width}px_hover.png")
    page.screenshot(path=screenshot_path)

    # Click the item
    first_item.click()
    page.wait_for_timeout(200)

    # Verify navigation / target page
    assert "/current-affairs/" in page.url or page.url.endswith("/current-affairs/"), f"Unexpected url after click: {page.url}"

    context.close()


def test_nav_more_close_delay(php_server, playwright_instance):
    """
    Test ~150ms close delay: moving cursor away from the container should keep it open for <150ms.
    """
    context = playwright_instance.new_context(viewport={"width": 1280, "height": 800})
    page = context.new_page()
    page.goto(f"{SERVER_URL}/", wait_until="domcontentloaded")

    more_btn = page.locator("#desktopMoreMenuBtn")
    more_panel = page.locator("#desktopMoreMenuPanel")
    container = page.locator("#desktopMoreMenuContainer")

    # Hover button to open
    more_btn.hover()
    page.wait_for_timeout(50)
    assert more_panel.is_visible()

    # Move mouse away to unrelated area (e.g. far top-left 10, 10)
    page.mouse.move(10, 10)

    # Within 60ms (<150ms), panel should STILL be open due to close delay
    page.wait_for_timeout(60)
    assert more_panel.is_visible(), "Dropdown should remain open during 150ms grace delay"

    # After full delay (>200ms), panel should be hidden
    page.wait_for_timeout(180)
    assert not more_panel.is_visible(), "Dropdown should close after 150ms delay expires"
    assert more_btn.get_attribute("aria-expanded") == "false"

    context.close()


def test_nav_more_click_toggle_and_click_outside(php_server, playwright_instance):
    """
    Test click toggle:
    - Click button -> opens, aria-expanded="true"
    - Click button again -> closes, aria-expanded="false"
    - Click button -> opens
    - Click outside -> closes, aria-expanded="false"
    """
    context = playwright_instance.new_context(viewport={"width": 1280, "height": 800})
    page = context.new_page()
    page.goto(f"{SERVER_URL}/", wait_until="domcontentloaded")

    more_btn = page.locator("#desktopMoreMenuBtn")
    more_panel = page.locator("#desktopMoreMenuPanel")

    # Move mouse away so hover is not active
    page.mouse.move(50, 50)
    page.wait_for_timeout(200)

    # 1. Click button to toggle open
    more_btn.click()
    page.wait_for_timeout(50)
    assert more_panel.is_visible(), "Clicking button should open dropdown"
    assert more_btn.get_attribute("aria-expanded") == "true"

    # 2. Click button again to toggle close
    more_btn.click()
    page.wait_for_timeout(50)
    assert not more_panel.is_visible(), "Clicking button again should close dropdown"
    assert more_btn.get_attribute("aria-expanded") == "false"

    # 3. Click button to open, then click outside
    more_btn.click()
    page.wait_for_timeout(50)
    assert more_panel.is_visible()

    # Click on body outside the menu
    page.locator("body").click(position={"x": 10, "y": 10})
    page.wait_for_timeout(100)
    assert not more_panel.is_visible(), "Clicking outside should close dropdown"
    assert more_btn.get_attribute("aria-expanded") == "false"

    context.close()


def test_nav_more_keyboard_only(php_server, playwright_instance):
    """
    Test keyboard-only navigation:
    - Tab to More button
    - Dropdown opens / stays open on :focus-within
    - Tab through items
    - Press Escape -> dropdown closes, focus returns to More button
    """
    context = playwright_instance.new_context(viewport={"width": 1280, "height": 800})
    page = context.new_page()
    page.goto(f"{SERVER_URL}/", wait_until="domcontentloaded")

    more_btn = page.locator("#desktopMoreMenuBtn")
    more_panel = page.locator("#desktopMoreMenuPanel")

    # Ensure mouse is away
    page.mouse.move(10, 10)

    # Focus the More button directly via keyboard
    more_btn.focus()
    page.wait_for_timeout(50)

    # Press ArrowDown or Enter to open menu and navigate into items
    page.keyboard.press("ArrowDown")
    page.wait_for_timeout(50)

    # Panel opens on keyboard activation / focus-within
    assert more_panel.is_visible(), "Panel should be visible when activated via keyboard"
    assert more_btn.get_attribute("aria-expanded") == "true"

    # Verify focus is now inside the panel
    focused_in_panel = page.evaluate("document.getElementById('desktopMoreMenuPanel').contains(document.activeElement)")
    assert focused_in_panel, "Focus should move inside the More menu panel"

    # Tab to the next item inside panel
    page.keyboard.press("Tab")
    page.wait_for_timeout(50)
    assert more_panel.is_visible(), "Panel should stay open on :focus-within while tabbing inside menu items"

    # Press Escape to dismiss
    page.keyboard.press("Escape")
    page.wait_for_timeout(100)

    # Panel should now be closed
    assert not more_panel.is_visible(), "Pressing Escape should close the More dropdown"
    assert more_btn.get_attribute("aria-expanded") == "false"

    # Focus should return to more_btn
    active_id = page.evaluate("document.activeElement ? document.activeElement.id : null")
    assert active_id == "desktopMoreMenuBtn", f"Focus should return to desktopMoreMenuBtn, got: {active_id}"

    context.close()
