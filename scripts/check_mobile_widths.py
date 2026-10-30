#!/usr/bin/env python3
"""
Mobile Viewport Responsive Auditor (Task 23)
=============================================
Audits:
  - Home: https://thehindu.club/
  - Tools: https://thehindu.club/tools/
  - One post: https://thehindu.club/what-to-read-in-the-hindu-today-25-october-2026/
  - Glossary: https://thehindu.club/glossary/

Viewports tested:
  - 360 x 740 (Small Android / standard benchmark)
  - 412 x 915 (Standard Pixel / modern Android flagship)

Verifies:
  document.documentElement.scrollWidth <= window.innerWidth
"""

import sys
from pathlib import Path

# Force UTF-8 encoding on standard streams
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

from playwright.sync_api import sync_playwright

PAGES = [
    ("Home", "https://thehindu.club/"),
    ("Tools Hub", "https://thehindu.club/tools/"),
    ("Single Post", "https://thehindu.club/what-to-read-in-the-hindu-today-25-october-2026/"),
    ("Glossary", "https://thehindu.club/glossary/"),
]

VIEWPORTS = [
    {"name": "360px (Standard Mobile)", "width": 360, "height": 740},
    {"name": "412px (Pixel / Flagship Mobile)", "width": 412, "height": 915},
]


def run_mobile_audit():
    repo_root = Path(__file__).resolve().parent.parent
    local_css_path = repo_root / "theme" / "thehinduclub" / "style.css"
    local_css = local_css_path.read_text(encoding="utf-8") if local_css_path.exists() else ""

    print("=" * 70)
    print("THE HINDU CLUB - MOBILE RESPONSIVENESS AUDIT (360px & 412px)")
    print("=" * 70)

    results = []
    all_passed = True

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)

        for vp in VIEWPORTS:
            w = vp["width"]
            h = vp["height"]
            print(f"\n--- Testing Viewport: {vp['name']} ({w}x{h}) ---")

            for name, url in PAGES:
                context = browser.new_context(
                    viewport={"width": w, "height": h},
                    user_agent="Mozilla/5.0 (Linux; Android 13; SM-G981B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Mobile Safari/537.36",
                )
                page = context.new_page()

                try:
                    resp = page.goto(url, wait_until="domcontentloaded", timeout=30000)
                    status_code = resp.status if resp else "N/A"

                    # Inject local style.css to verify latest fixes
                    if local_css:
                        page.add_style_tag(content=local_css)

                    page.wait_for_timeout(1000)

                    # Evaluate widths
                    dim = page.evaluate("""() => {
                        return {
                            scrollWidth: document.documentElement.scrollWidth,
                            innerWidth: window.innerWidth,
                            bodyScrollWidth: document.body ? document.body.scrollWidth : 0,
                        };
                    }""")

                    sw = dim["scrollWidth"]
                    iw = dim["innerWidth"]
                    passed = (sw <= iw)

                    status_sym = "[PASS]" if passed else "[FAIL]"
                    print(f"  {status_sym} | {name:<12} | {url}")
                    print(f"         scrollWidth={sw}px <= innerWidth={iw}px -> {'OK (no horizontal overflow)' if passed else 'OVERFLOW DETECTED!'}")

                    results.append({
                        "viewport": f"{w}px",
                        "page": name,
                        "url": url,
                        "scrollWidth": sw,
                        "innerWidth": iw,
                        "passed": passed,
                    })

                    if not passed:
                        all_passed = False

                except Exception as ex:
                    print(f"  [ERROR] Error loading {name} ({url}): {ex}")
                    all_passed = False
                finally:
                    context.close()

        browser.close()

    print("\n" + "=" * 70)
    print("AUDIT SUMMARY:")
    for r in results:
        status_text = "PASS" if r["passed"] else "FAIL"
        print(f"[{status_text}] {r['page']} ({r['viewport']}): scrollWidth ({r['scrollWidth']}px) <= innerWidth ({r['innerWidth']}px) -> Result: {r['scrollWidth'] <= r['innerWidth']}")
    print("=" * 70)

    if not all_passed:
        sys.exit(1)


if __name__ == "__main__":
    run_mobile_audit()
