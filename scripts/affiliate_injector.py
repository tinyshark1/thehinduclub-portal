"""
TheHindu.Club — Affiliate Link Injector (One-Time)
=====================================================
Scans ALL existing 127 blog posts and adds:
  1. Testbook affiliate banner
  2. Amazon book affiliate links
  3. Telegram channel CTA
  4. Proper affiliate disclosure

Run this ONCE after setting up your affiliate accounts.
It will not re-process posts that already contain affiliate markers.

Run: python affiliate_injector.py
"""

import re
import time
import sys

from config import (
    TESTBOOK_AFFILIATE_URL,
    TESTBOOK_LOGO_DATA_URI,
    AMAZON_AFFILIATE_TAG,
    BOOK_AFFILIATE_LINKS,
)
from blogger_auth import get_all_posts, update_post


# Marker to detect posts already processed
AFFILIATE_MARKER = "<!-- thehinduclub-affiliate-injected -->"


def inject_into_post(html_content):
    """
    Add affiliate links, banners, and CTAs to a single post's HTML.

    Returns:
        tuple: (modified_html, was_modified)
    """
    # Skip if already processed
    if AFFILIATE_MARKER in html_content:
        return html_content, False

    modified = html_content

    # 1. Add Testbook banner at the top (after first paragraph or heading)
    testbook_top = f"""
    <div style="background: linear-gradient(135deg, #312e81 0%, #4338ca 50%, #3730a3 100%);
                border-radius: 16px; padding: 22px; margin: 20px 0; border: 1px solid rgba(165, 180, 252, 0.3);
                box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.3); text-align: left; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; flex-wrap: wrap;">
            <div style="background: #ffffff; padding: 4px 10px; border-radius: 8px; display: inline-flex; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <img src="{TESTBOOK_LOGO_DATA_URI}" alt="Testbook Pass" style="height: 20px; width: auto; display: block;" />
            </div>
            <div style="display: inline-block; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);
                        color: #fde047; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 20px;
                        letter-spacing: 0.5px; text-transform: uppercase;">
                ⚡ OFFICIAL PARTNER • EXTRA 10% OFF
            </div>
        </div>
        <h3 style="color: #ffffff; font-size: 19px; font-weight: 800; margin: 0 0 6px; line-height: 1.3;">
            🎯 Practice 50,000+ Mock Tests & PYQs on Testbook
        </h3>
        <p style="color: #e0e7ff; font-size: 12px; margin: 0 0 14px; line-height: 1.5;">
            Official TCS iON pattern test series with All India Ranks, percentiles and verified solutions for SSC CGL, CHSL, RRB NTPC, SBI/IBPS PO & UPSC CSE Prelims.
        </p>
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; border-top: 1px solid rgba(255,255,255,0.15); padding-top: 12px;">
            <div style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 5px 12px; text-align: center;">
                <span style="display: block; font-size: 9px; color: #c7d2fe; text-transform: uppercase; font-family: monospace;">Coupon Code:</span>
                <span style="font-size: 14px; font-weight: 800; color: #fde047; font-family: monospace; letter-spacing: 1px;">P39A74</span>
            </div>
            <a href="{TESTBOOK_AFFILIATE_URL}"
               target="_blank" rel="nofollow sponsored"
               style="display: inline-block; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: #0f172a;
                      font-weight: 800; padding: 9px 20px; border-radius: 10px;
                      text-decoration: none; font-size: 13px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
                Claim Pass Pro Offer with Code P39A74 →
            </a>
        </div>
    </div>
    """

    # Insert after first </h2> or </h1> or </p>
    first_break = re.search(r"(</h[12]>|</p>)", modified, re.IGNORECASE)
    if first_break:
        pos = first_break.end()
        modified = modified[:pos] + testbook_top + modified[pos:]
    else:
        modified = testbook_top + modified

    # 2. Add book affiliate links for known book names
    for book_name, link in BOOK_AFFILIATE_LINKS.items():
        # Only link first occurrence, skip if already linked
        pattern = re.compile(
            rf"(?<![\"'>])({re.escape(book_name)})(?![\"'<])",
            re.IGNORECASE,
        )
        replacement = rf'<a href="{link}" target="_blank" rel="nofollow sponsored">\1</a>'
        modified = pattern.sub(replacement, modified, count=1)

    # 3. Add bottom CTAs
    bottom_cta = f"""
    <div style="background: #f8f9fa; border: 2px dashed #ff9900; border-radius: 10px;
                padding: 18px; margin: 20px 0; text-align: center;">
        <p style="font-size: 16px; font-weight: bold; color: #232f3e; margin: 0 0 8px;">
            📖 Recommended UPSC Books
        </p>
        <a href="https://www.amazon.in/s?k=UPSC+books+2026&tag={AMAZON_AFFILIATE_TAG}"
           target="_blank" rel="nofollow sponsored"
           style="display: inline-block; background: #ff9900; color: #fff;
                  font-weight: bold; padding: 10px 25px; border-radius: 5px;
                  text-decoration: none; font-size: 14px;">
            🛒 Browse on Amazon
        </a>
    </div>

    <div style="background: #e3f2fd; border-radius: 10px; padding: 18px; margin: 15px 0; text-align: center;">
        <p style="font-size: 15px; font-weight: bold; margin: 0 0 8px;">
            📱 Join Our Telegram for Daily Free PDFs & Updates
        </p>
        <a href="https://t.me/thehindubackups" target="_blank"
           style="display: inline-block; background: #0088cc; color: #fff;
                  font-weight: bold; padding: 10px 20px; border-radius: 25px;
                  text-decoration: none; font-size: 14px;">
            Join @thehindubackups
        </a>
    </div>

    <p style="font-size: 11px; color: #999; font-style: italic;">
        <em>Affiliate Disclosure: Some links on this page are affiliate links.
        If you make a purchase, we earn a small commission at no extra cost to you.
        This supports our free content. <a href="https://www.thehindu.club/p/mydisclaimer.html">Full Disclaimer</a>.</em>
    </p>
    {AFFILIATE_MARKER}
    """

    modified += bottom_cta

    return modified, True


def run():
    """Fetch all posts, inject affiliates, update via API."""
    print("=" * 60)
    print("  TheHindu.Club — Affiliate Link Injector")
    print("  This will update ALL existing blog posts with affiliate links.")
    print("=" * 60)

    # Fetch all posts
    posts = get_all_posts()

    if not posts:
        print("❌ No posts found. Check your Blogger API credentials.")
        sys.exit(1)

    updated_count = 0
    skipped_count = 0
    error_count = 0

    for i, post in enumerate(posts, 1):
        post_id = post.get("id")
        title = post.get("title", "Untitled")
        content = post.get("content", "")

        print(f"\n[{i}/{len(posts)}] Processing: {title[:60]}...")

        # Inject affiliates
        modified_content, was_modified = inject_into_post(content)

        if not was_modified:
            print(f"  ⏭️  Already processed. Skipping.")
            skipped_count += 1
            continue

        # Update the post via Blogger API
        try:
            update_post(post_id=post_id, content=modified_content)
            updated_count += 1
            print(f"  ✅ Updated successfully.")
        except Exception as e:
            error_count += 1
            print(f"  ❌ Error updating: {e}")

        # Rate limit: wait 2 seconds between API calls to be safe
        time.sleep(2)

    print("\n" + "=" * 60)
    print(f"  DONE!")
    print(f"  ✅ Updated: {updated_count} posts")
    print(f"  ⏭️  Skipped: {skipped_count} posts (already had affiliates)")
    print(f"  ❌ Errors:  {error_count} posts")
    print("=" * 60)


if __name__ == "__main__":
    run()
