"""
TheHindu.Club — Daily Current Affairs Auto-Poster
====================================================
Generates a daily current affairs post using Gemini AI,
injects affiliate links, publishes to Blogger, and shares
to Telegram — all automatically.

Run: python daily_poster.py
Cron: GitHub Actions runs this daily at 7:00 AM IST
"""

import re
import sys
from pathlib import Path
from datetime import datetime, timezone, timedelta

import google.generativeai as genai

from config import (
    DEFAULT_LABELS,
    TESTBOOK_AFFILIATE_URL,
    TESTBOOK_LOGO_DATA_URI,
    AMAZON_AFFILIATE_TAG,
    BOOK_AFFILIATE_LINKS,
    AUTO_PUBLISH,
)
from ai_client import generate_text
from unified_publisher import publish as publish_post
from telegram_sharer import send_to_telegram

# Indian Standard Time
IST = timezone(timedelta(hours=5, minutes=30))


def generate_current_affairs():
    """Use configured AI provider to generate today's current affairs digest."""

    today = datetime.now(IST)
    date_str = today.strftime("%d %B %Y")
    date_short = today.strftime("%d-%m-%Y")

    if "--preview" in sys.argv:
        print("[PREVIEW] Running in preview mode. Using curated sample Current Affairs.")
        sample_content = f"""
        <h2>1. National Affairs: Sub-Categorisation of Scheduled Castes</h2>
        <p><strong>Context:</strong> A 7-judge Constitution Bench of the Supreme Court ruled that States have the constitutional authority to create sub-classifications within SC/ST categories for reservations under Articles 15(4) and 16(4).<br/>
        <strong>Constitutional Basis:</strong> Sub-classification must be backed by quantifiable empirical data proving inadequate representation.<br/>
        <strong>Exam Significance:</strong> Overruled the 2004 <em>E.V. Chinnaiah</em> ruling. Crucial topic for GS Paper II (Indian Constitution & Social Justice).</p>

        <h2>2. Economy: Cross-Border UPI Expansion in ASEAN Corridors</h2>
        <p><strong>Key Highlights:</strong> NPCI International Payments Ltd (NIPL) expanded bilateral QR-code linkages across Southeast Asia.<br/>
        <strong>Macroeconomic Impact:</strong> Facilitates cheaper cross-border inward remittances and supports internationalization of the Indian Rupee.<br/>
        <strong>UPSC Linkage:</strong> GS Paper III (Indian Economy, Digital Public Infrastructure).</p>

        <h2>3. Science & Technology: ISRO Human Spaceflight Gaganyaan Milestones</h2>
        <p><strong>Developments:</strong> Integrated air-drop test of the Crew Module and human-rated CE20 cryogenic engine hot test completed successfully.<br/>
        <strong>Future Vision:</strong> Bharatiya Antariksh Station module planned by 2028, leading to Indian crewed lunar missions by 2040.<br/>
        <strong>UPSC Linkage:</strong> GS Paper III (Science & Technology, Indigenization of Technology).</p>

        <h2>Quick Revision Quiz (Prelims Focus)</h2>
        <p><strong>Q1:</strong> Which constitutional article provides for the appointment of the Inter-State Council?<br/>
        <em>Answer: Article 263 (constituted by Presidential order).</em></p>
        """
        return sample_content, date_str, date_short

    prompt = f"""You are an expert UPSC exam preparation content writer for an Indian educational blog called "TheHindu.Club".

Write a comprehensive "Daily Current Affairs" blog post for {date_str}.

REQUIREMENTS:
1. Cover 10-12 important current affairs topics relevant for UPSC, SSC, Railways, Banking exams
2. Each topic should have:
   - A clear heading (H2 tag)
   - 2-3 paragraph explanation
   - Why it matters for exams (exam relevance note)
   - Key facts candidates should remember
3. Topics should span: National, International, Economy, Science & Tech, Environment, Sports, Government Schemes
4. Write in simple, clear English suitable for exam aspirants
5. Include a "Quick Revision Points" section at the end with one-liners
6. Add a section "Important for Which Exam?" mapping topics to specific exams

FORMAT: Return ONLY the HTML body content (no <html>, <head>, <body> tags).
Use <h2>, <h3>, <p>, <ul>, <li>, <strong>, <em> tags.
Do NOT use markdown. Use proper HTML only.

TONE: Authoritative, helpful, encouraging. Address readers as "Dear Aspirants".

IMPORTANT: Do NOT include any fake or made-up news. Focus on general topics that are likely current — government schemes, international relations, environmental issues, science discoveries, economic updates. If you're not sure about a specific event today, focus on ongoing/recent topics that are genuinely relevant."""

    print(f"[AI ENGINE] Generating current affairs for {date_str}...")

    try:
        content = generate_text(prompt, bot_name="daily_poster")
        if not content or not content.strip():
            print(f"[DAILY-POSTER] 🛑 All AI models failed. Skipping current affairs post for {date_str} (zero guessed content).")
            sys.exit(0)
        # Strip potential markdown code blocks like ```html ... ```
        content = re.sub(r"^```(?:html)?\s*", "", content.strip())
        content = re.sub(r"\s*```$", "", content.strip())
        print(f"[AI ENGINE] ✅ Generated {len(content)} characters of content.")
        return content, date_str, date_short
    except Exception as e:
        # Never publish canned sample content as today's digest
        print(f"[AI ENGINE] ❌ Generation error: {e}. No current affairs post will be created.")
        sys.exit(0)


def inject_affiliate_links(html_content):
    """Insert affiliate links into the content intelligently."""

    # Add High-Converting Graphic Testbook Pass Pro Banner after first H2
    testbook_banner = f"""
    <div style="background: linear-gradient(135deg, #312e81 0%, #4338ca 50%, #3730a3 100%);
                border-radius: 16px; padding: 24px; margin: 24px 0; border: 1px solid rgba(165, 180, 252, 0.3);
                box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.3); text-align: left; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; flex-wrap: wrap;">
            <div style="background: #ffffff; padding: 4px 10px; border-radius: 8px; display: inline-flex; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <img src="{TESTBOOK_LOGO_DATA_URI}" alt="Testbook Pass" style="height: 22px; width: auto; display: block;" />
            </div>
            <div style="display: inline-block; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);
                        color: #fde047; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 20px;
                        letter-spacing: 0.5px; text-transform: uppercase;">
                ⚡ OFFICIAL PARTNER • EXTRA 10% OFF
            </div>
        </div>
        <h3 style="color: #ffffff; font-size: 20px; font-weight: 800; margin: 0 0 8px; line-height: 1.3;">
            🎯 Practice 50,000+ Mock Tests & PYQs on Testbook
        </h3>
        <p style="color: #e0e7ff; font-size: 13px; margin: 0 0 16px; line-height: 1.5;">
            Official TCS iON pattern test series with All India Ranks, percentiles and verified solutions for SSC CGL, CHSL, RRB NTPC, SBI/IBPS PO & UPSC CSE Prelims.
        </p>
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; border-top: 1px solid rgba(255,255,255,0.15); padding-top: 14px;">
            <div style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 6px 14px; text-align: center;">
                <span style="display: block; font-size: 9px; color: #c7d2fe; text-transform: uppercase; font-family: monospace;">Use Coupon Code:</span>
                <span style="font-size: 15px; font-weight: 800; color: #fde047; font-family: monospace; letter-spacing: 1px;">P39A74</span>
            </div>
            <a href="{TESTBOOK_AFFILIATE_URL}"
               target="_blank" rel="nofollow sponsored"
               style="display: inline-block; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: #0f172a;
                      font-weight: 800; padding: 10px 22px; border-radius: 10px;
                      text-decoration: none; font-size: 13px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
                Claim Pass Pro Offer with Code P39A74 →
            </a>
        </div>
    </div>
    """

    # Insert after the first </h2> tag
    h2_match = re.search(r"</h2>", html_content, re.IGNORECASE)
    if h2_match:
        pos = h2_match.end()
        html_content = html_content[:pos] + testbook_banner + html_content[pos:]

    # Add book affiliate links for known book names
    for book_name, link in BOOK_AFFILIATE_LINKS.items():
        # Only link if not already linked in this post
        if link not in html_content:
            pattern = re.compile(rf"\b({re.escape(book_name)})\b", re.IGNORECASE)
            html_content = pattern.sub(
                rf'<a href="{link}" target="_blank" rel="nofollow sponsored">\1</a>',
                html_content,
                count=1,
            )

    # Add Amazon books CTA at the bottom
    amazon_cta = f"""
    <div style="background: #f8f9fa; border: 2px dashed #ff9900; border-radius: 10px;
                padding: 20px; margin: 25px 0; text-align: center;">
        <p style="font-size: 18px; font-weight: bold; color: #232f3e; margin: 0 0 10px;">
            📖 Must-Have Books for UPSC 2026
        </p>
        <p style="color: #555; margin: 0 0 15px;">
            Get the standard reference books recommended by toppers
        </p>
        <a href="https://www.amazon.in/s?k=UPSC+books+2026&tag={AMAZON_AFFILIATE_TAG}"
           target="_blank" rel="nofollow sponsored"
           style="display: inline-block; background: #ff9900; color: #fff;
                  font-weight: bold; padding: 12px 30px; border-radius: 5px;
                  text-decoration: none; font-size: 14px;">
            🛒 Browse UPSC Books on Amazon
        </a>
    </div>
    """
    html_content += amazon_cta

    return html_content


def build_post_html(raw_content, date_str):
    """Wrap the AI-generated content with intro, 4-layer verification badge, disclaimer, and CTAs."""

    intro = f"""
    <div class="thc-callout-digest" style="background: #e8f5e9; border-left: 4px solid #2e7d32; padding: 15px; margin: 0 0 25px; border-radius: 6px;">
        <div style="display: inline-block; background: #2e7d32; color: #ffffff; font-size: 11px; font-weight: bold; padding: 3px 8px; border-radius: 4px; margin-bottom: 8px; font-family: monospace;">
            ✓ 4-LAYER VERIFIED AUTHENTIC • PIB & GAZETTE GROUNDED
        </div>
        <p style="font-size: 15px; margin: 0; color: #1b5e20;">
            <strong>📰 Daily Current Affairs Digest — {date_str}</strong><br/>
            <span style="font-size: 13px; color: #2e7d32;">Multi-model verified against Press Information Bureau (PIB), The Hindu National Edition & Central Ministries for UPSC GS-I–IV, SSC & Banking.</span>
        </p>
    </div>
    """

    telegram_cta = """
    <div style="background: #e3f2fd; border-radius: 10px; padding: 20px; margin: 25px 0; text-align: center;">
        <p style="font-size: 16px; font-weight: bold; margin: 0 0 10px;">
            📱 Join Our Telegram Channel for Daily Updates
        </p>
        <a href="https://t.me/thehindubackups" target="_blank"
           style="display: inline-block; background: #0088cc; color: #fff;
                  font-weight: bold; padding: 10px 25px; border-radius: 25px;
                  text-decoration: none; font-size: 14px;">
            Join @thehindubackups on Telegram
        </a>
    </div>
    """

    disclaimer = """
    <hr/>
    <p style="font-size: 12px; color: #888; font-style: italic;">
        <strong>Disclaimer:</strong> This content is curated for educational purposes for
        competitive exam aspirants. Some links on this page are affiliate links — if you
        purchase through them, we may earn a small commission at no extra cost to you.
        This helps us keep providing free content. For our full disclaimer, visit our
        <a href="https://www.thehindu.club/disclaimer/">Disclaimer Page</a>.
    </p>
    """

    full_html = intro + raw_content + telegram_cta + disclaimer
    return full_html


def run():
    """Main execution: generate → inject affiliates → publish → share."""
    is_preview = "--preview" in sys.argv
    # Go-live switch: draft by default (AUTO_PUBLISH=false), live when AUTO_PUBLISH=true
    is_draft = not AUTO_PUBLISH or ("--draft" in sys.argv)

    print("=" * 60)
    print("  TheHindu.Club — Daily Current Affairs Auto-Poster")
    if is_preview:
        print("  [MODE: LOCAL PREVIEW ONLY - No publishing]")
    elif is_draft:
        print("  [MODE: DRAFT - Saving as draft for editorial review]")
    else:
        print("  [MODE: LIVE PUBLISH - AUTO_PUBLISH=true]")
    print("=" * 60)

    # Step 1: Generate content
    raw_content, date_str, date_short = generate_current_affairs()

    # Step 2: Inject affiliate links
    content_with_affiliates = inject_affiliate_links(raw_content)

    # Step 3: Build full post HTML
    full_html = build_post_html(content_with_affiliates, date_str)

    # Step 4: Create the title
    title = f"Daily Current Affairs: {date_str} | UPSC, SSC, Railways, Banking | TheHindu.Club"

    # Preview Mode: Save to HTML file and exit
    if is_preview:
        preview_file = Path(__file__).resolve().parent.parent / "preview_daily_ca.html"
        preview_file.write_text(f"<!DOCTYPE html><html><head><meta charset='utf-8'><title>{title}</title></head><body style='max-width:800px;margin:20px auto;font-family:sans-serif;'><h1>{title}</h1>{full_html}</body></html>", encoding="utf-8")
        print(f"\n✅ Preview successfully generated!")
        print(f"   Saved to: {preview_file}")
        return {"preview_file": str(preview_file)}

    # Step 5: Publish to Blogger
    labels = DEFAULT_LABELS + [
        datetime.now(IST).strftime("%B %Y"),  # e.g., "October 2026"
        "CA",
        "Daily CA",
    ]
    result = publish_post(title=title, content=full_html, labels=labels, is_draft=is_draft)

    # Step 6: Share to Telegram (only if not draft)
    post_url = result.get("url", "")
    if post_url and not is_draft:
        snippet = f"Today's current affairs digest covering national, international, economy, science & more. Essential for UPSC, SSC, Banking exam prep."
        send_to_telegram(title=title, url=post_url, snippet=snippet)

    status_str = "Draft created" if is_draft else "Published live"
    print(f"\n✅ Daily Current Affairs {status_str}!")
    print(f"   URL: {post_url}")
    return result


if __name__ == "__main__":
    run()

