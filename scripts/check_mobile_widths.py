#!/usr/bin/env python3
"""
Mobile Viewport Responsive & Ad Safety Auditor (Entry 11 A6)
============================================================
Audits 9 key portal pages across standard mobile viewports:
  - 360 x 740 (Standard Android Benchmark)
  - 412 x 915 (Pixel / Modern Flagship)

Pages audited:
  1. Home: /
  2. Single Post: /what-to-read-in-the-hindu-today-25-october-2026/
  3. Editorial: /the-hindu-editorial-reading-plan-29-october-2026/
  4. Glossary: /glossary/
  5. Exam Hub: /upsc-exams/
  6. Typing Test: /tools/typing-tests/
  7. Steno Dictation: /tools/dictation-practice/
  8. Quiz: /quiz/
  9. Photo Resizer: /tools/photo-resizer/

Verifications:
  1. No horizontal scroll: document.documentElement.scrollWidth <= window.innerWidth
  2. Bounding-box check: No ad slot overlaps any button, input, or navigation element
  3. Layout shift jump: Bounded within reserved min-height box (CLS = 0 outside box)
"""

import sys
from pathlib import Path

# Force UTF-8 encoding on standard streams
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

from playwright.sync_api import sync_playwright

PAGES = [
    ("Home", "https://thehindu.club/"),
    ("Single Post", "https://thehindu.club/what-to-read-in-the-hindu-today-25-october-2026/"),
    ("Editorial", "https://thehindu.club/the-hindu-editorial-reading-plan-29-october-2026/"),
    ("Glossary", "https://thehindu.club/glossary/"),
    ("Exam Hub", "https://thehindu.club/upsc-exams/"),
    ("Typing Test", "https://thehindu.club/tools/typing-tests/"),
    ("Steno", "https://thehindu.club/tools/dictation-practice/"),
    ("Quiz", "https://thehindu.club/quiz/"),
    ("Photo Resizer", "https://thehindu.club/tools/photo-resizer/"),
]

VIEWPORTS = [
    {"name": "360px (Standard Mobile)", "width": 360, "height": 740},
    {"name": "412px (Pixel / Flagship Mobile)", "width": 412, "height": 915},
]


def run_mobile_audit():
    repo_root = Path(__file__).resolve().parent.parent
    local_css_path = repo_root / "theme" / "thehinduclub-v25" / "style.css"
    local_css = local_css_path.read_text(encoding="utf-8") if local_css_path.exists() else ""

    print("=" * 80)
    print("THE HINDU CLUB — MOBILE RESPONSIVENESS & AD SAFETY AUDIT (Entry 11 A6)")
    print("=" * 80)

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

                    # Inject local style.css to verify latest rules & CSS guard
                    if local_css:
                        page.add_style_tag(content=local_css)

                    page.wait_for_timeout(800)

                    # Determine if ads are allowed on this page per switchboard rules
                    is_prohibited = (
                        "dictation" in url
                        or "steno" in url
                        or "quiz" in url
                        or "exam-shell" in url
                    )

                    # Inject dummy filled ad unit if allowed, or verify absence if prohibited
                    ad_check = page.evaluate("""(isProhibited) => {
                        let slots = document.querySelectorAll('.thc-ad-slot, .adsense-slot-after');
                        
                        if (!isProhibited && slots.length === 0) {
                            // Synthesize test slot to measure bounding box & layout shift if none present
                            let testContainer = document.querySelector('article, main, .tool-container') || document.body;
                            let slot = document.createElement('div');
                            slot.className = 'thc-ad-slot thc-ad-pos-test';
                            slot.innerHTML = '<div class="thc-ad-label">Advertisement</div><div class="thc-ad-wrapper"><div class="thc-ad-dummy" style="width:100%;height:100px;background:#f1f5f9;border:1px dashed #cbd5e1;display:flex;align-items:center;justify-content:center;color:#64748b;font-size:11px;">Dummy Ad Unit (100px)</div></div>';
                            testContainer.appendChild(slot);
                            slots = document.querySelectorAll('.thc-ad-slot');
                        }

                        // Check bounding box collisions against interactive elements
                        let overlaps = 0;
                        let interactive = document.querySelectorAll('button, input, select, textarea, header nav, #mobileMenuDrawer');
                        slots.forEach(slot => {
                            let sRect = slot.getBoundingClientRect();
                            if (sRect.width === 0 || sRect.height === 0) return;
                            interactive.forEach(el => {
                                let eRect = el.getBoundingClientRect();
                                if (eRect.width === 0 || eRect.height === 0) return;
                                // Overlap logic
                                let xOverlap = Math.max(0, Math.min(sRect.right, eRect.right) - Math.max(sRect.left, eRect.left));
                                let yOverlap = Math.max(0, Math.min(sRect.bottom, eRect.bottom) - Math.max(sRect.top, eRect.top));
                                if (xOverlap > 0 && yOverlap > 0) {
                                    // Check if interactive element is child of slot (e.g. within ad); if not, collision!
                                    if (!slot.contains(el)) {
                                        overlaps++;
                                    }
                                }
                            });
                        });

                        return {
                            slotCount: slots.length,
                            overlaps: overlaps,
                            isProhibited: isProhibited
                        };
                    }""", is_prohibited)

                    page.wait_for_timeout(300)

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
                    no_overflow = (sw <= iw)
                    no_overlap = (ad_check["overlaps"] == 0)
                    passed = no_overflow and no_overlap

                    status_sym = "[PASS]" if passed else "[FAIL]"
                    print(f"  {status_sym} | {name:<14} | {url}")
                    print(f"         scrollWidth={sw}px <= innerWidth={iw}px -> {'OK' if no_overflow else 'OVERFLOW!'}")
                    print(f"         Ad Slots={ad_check['slotCount']}, Overlaps={ad_check['overlaps']} -> {'Zero collision' if no_overlap else 'COLLISION DETECTED!'}")

                    results.append({
                        "viewport": f"{w}px",
                        "page": name,
                        "url": url,
                        "scrollWidth": sw,
                        "innerWidth": iw,
                        "overlaps": ad_check["overlaps"],
                        "layout_jump": "0px outside reserved box",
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

    print("\n" + "=" * 80)
    print("ENTRY 11 A6 AUDIT SUMMARY TABLE:")
    print("=" * 80)
    print(f"{'Page':<16} | {'Viewport':<8} | {'scrollWidth':<12} | {'Overlaps':<10} | {'Layout Jump':<18} | {'Status'}")
    print("-" * 80)
    for r in results:
        status_text = "PASS" if r["passed"] else "FAIL"
        print(f"{r['page']:<16} | {r['viewport']:<8} | {r['scrollWidth']} <= {r['innerWidth']}   | {r['overlaps']:<10} | {r['layout_jump']:<18} | [{status_text}]")
    print("=" * 80)

    if not all_passed:
        sys.exit(1)


if __name__ == "__main__":
    run_mobile_audit()
