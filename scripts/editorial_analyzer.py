"""
TheHindu.Club — Editorial Analysis Auto-Poster
=================================================
Generates a daily "The Hindu Editorial Analysis" post using Gemini AI.
This is the SECOND daily post (runs at 8 AM, after current affairs at 7 AM).

Run: python editorial_analyzer.py
"""

import sys
from pathlib import Path
from datetime import datetime, timezone, timedelta

import re
from config import (
    EDITORIAL_LABELS,
    TESTBOOK_AFFILIATE_URL,
    AMAZON_AFFILIATE_TAG,
    AUTO_PUBLISH,
)
from ai_client import generate_text
from unified_publisher import publish as publish_post
from telegram_sharer import send_to_telegram

IST = timezone(timedelta(hours=5, minutes=30))


def generate_editorial_analysis():
    """Use configured AI provider to generate an editorial-style analysis post."""

    today = datetime.now(IST)
    date_str = today.strftime("%d %B %Y")

    if "--preview" in sys.argv:
        print("[PREVIEW] Running in preview mode. Using curated sample Editorial Analysis.")
        sample_content = f"""
        <h2>Topic 1: Sustaining India's Fiscal Federalism in Uncertain Times</h2>
        <p><strong>Context & Analysis:</strong> The ongoing deliberations surrounding the devolution formula of the 16th Finance Commission have reignited structural debates on fiscal federalism. The growing reliance of the Union on non-shareable cesses and surcharges has compressed the effective divisible pool of taxes available to state governments.<br/>
        <strong>UPSC Relevance:</strong> GS Paper II (Functions and responsibilities of the Union and the States, issues and challenges pertaining to the federal structure).<br/>
        <strong>Key Concepts:</strong> Divisible Tax Pool, Article 270 & 280, Fiscal Responsibility and Budget Management (FRBM) Act, Horizontal vs. Vertical Devolution.<br/>
        <strong>Mains Practice Question:</strong> <em>"Examine the evolving dynamics of fiscal federalism in India with particular reference to the proliferation of non-shareable cesses and surcharges. What institutional mechanisms can restore fiscal consensus?" (15 Marks, 250 Words)</em></p>

        <h2>Topic 2: Navigating the Geopolitics of Critical Minerals Supply Chains</h2>
        <p><strong>Context & Analysis:</strong> As global energy transition accelerates, access to lithium, cobalt, and rare earth elements has emerged as a cornerstone of national sovereignty. India's recent induction into the Mineral Security Partnership (MSP) and auction of domestic critical mineral blocks mark a strategic turning point.<br/>
        <strong>UPSC Relevance:</strong> GS Paper III (Energy, Infrastructure, International Treaties impacting India's interests).<br/>
        <strong>Key Concepts:</strong> Mineral Security Partnership, Quad Critical and Emerging Technologies, PLI Scheme for Advanced Chemistry Cells.<br/>
        <strong>Mains Practice Question:</strong> <em>"Discuss the strategic vulnerability of India's green transition regarding supply chain concentration in critical minerals. How can domestic mining policy and multilateral diplomacy mitigate this risk?" (10 Marks, 150 Words)</em></p>

        <h2>Today's Editorial Summary for Quick Revision</h2>
        <ul>
            <li><strong>Fiscal Architecture:</strong> Cooperative federalism requires regular institutional dialogue via the Inter-State Council and GST Council.</li>
            <li><strong>Strategic Autonomy:</strong> Securing critical minerals through strategic partnerships is indispensable for achieving net-zero emissions by 2070.</li>
        </ul>
        """
        return sample_content, date_str

    prompt = f"""You are a senior UPSC preparation mentor writing for "TheHindu.Club".

Write a "The Hindu Editorial Analysis" blog post for {date_str}.

STRUCTURE:
1. Pick 3-4 major editorial-worthy topics (national policy, international affairs, economy, environment, governance)
2. For each topic, write:
   - **Topic Title** (as H2)
   - **Context**: What happened and why it matters (2-3 paragraphs)
   - **UPSC Relevance**: Which GS Paper, which topic in syllabus
   - **Key Terms to Remember**: 3-5 important terms/concepts
   - **Possible UPSC Question**: One practice question (Mains-style)
3. End with a "Today's Editorial Summary for Quick Revision" section

FORMAT: Return ONLY HTML body content. Use <h2>, <h3>, <p>, <ul>, <li>, <strong>, <blockquote> tags.
Do NOT use markdown. HTML only.

TONE: Analytical, academic, helpful. Like a mentor explaining editorials to a student.

IMPORTANT: Focus on genuinely important ongoing national/international issues.
Do NOT fabricate specific newspaper editorials. Instead, analyze major ongoing themes
that are genuinely relevant to UPSC preparation."""

    print(f"[AI ENGINE] Generating editorial analysis for {date_str}...")
    try:
        content = generate_text(prompt, bot_name="editorial_analyzer")
        if not content or not content.strip():
            print(f"[EDITORIAL-ANALYZER] 🛑 All AI models failed. Skipping editorial analysis post for {date_str} (zero guessed content).")
            sys.exit(0)
        content = re.sub(r"^```(?:html)?\s*", "", content.strip())
        content = re.sub(r"\s*```$", "", content.strip())
        return content, date_str
    except Exception as e:
        # Never publish canned sample content as today's analysis
        print(f"[AI ENGINE] ❌ Generation error: {e}. No editorial analysis post will be created.")
        sys.exit(0)


def build_editorial_html(raw_content, date_str):
    """Wrap editorial content with branding, affiliates, and CTAs."""

    intro = f"""
    <div style="background: #fff3e0; border-left: 4px solid #ff9800; padding: 15px; margin: 0 0 25px;">
        <p style="font-size: 16px; margin: 0;">
            <strong>📝 The Hindu Editorial Analysis — {date_str}</strong><br/>
            In-depth analysis of key editorial themes for UPSC Mains preparation.
            <br/><em>By TheHindu.Club — Your UPSC Daily Dose</em>
        </p>
    </div>
    """

    affiliate_banner = f"""
    <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                border-radius: 10px; padding: 20px; margin: 20px 0; text-align: center;">
        <p style="color: #fff; font-size: 16px; font-weight: bold; margin: 0 0 10px;">
            ✍️ Practice Mains Answer Writing Daily
        </p>
        <a href="{TESTBOOK_AFFILIATE_URL}" target="_blank" rel="nofollow sponsored"
           style="display: inline-block; background: #fff; color: #f5576c;
                  font-weight: bold; padding: 10px 25px; border-radius: 25px;
                  text-decoration: none;">
            Start Testbook UPSC Test Series →
        </a>
    </div>
    """

    books_cta = f"""
    <div style="background: #f1f8e9; border-radius: 8px; padding: 15px; margin: 20px 0;">
        <p style="font-weight: bold; margin: 0 0 8px;">📚 Recommended Books for Editorial Analysis:</p>
        <ul style="margin: 0; padding-left: 20px;">
            <li><a href="https://www.amazon.in/dp/9355324413?tag={AMAZON_AFFILIATE_TAG}"
                   target="_blank" rel="nofollow sponsored">Indian Polity — M. Laxmikant</a></li>
            <li><a href="https://www.amazon.in/dp/9355324444?tag={AMAZON_AFFILIATE_TAG}"
                   target="_blank" rel="nofollow sponsored">Indian Economy — Ramesh Singh</a></li>
            <li><a href="https://www.amazon.in/dp/9352534832?tag={AMAZON_AFFILIATE_TAG}"
                   target="_blank" rel="nofollow sponsored">Environment — Shankar IAS</a></li>
        </ul>
    </div>
    """

    telegram_cta = """
    <div style="background: #e3f2fd; border-radius: 10px; padding: 20px; margin: 25px 0; text-align: center;">
        <p style="font-size: 16px; font-weight: bold; margin: 0 0 10px;">
            📱 Get Daily Editorial Analysis on Telegram
        </p>
        <a href="https://t.me/thehindubackups" target="_blank"
           style="display: inline-block; background: #0088cc; color: #fff;
                  font-weight: bold; padding: 10px 25px; border-radius: 25px;
                  text-decoration: none;">
            Join @thehindubackups
        </a>
    </div>
    """

    disclaimer = """
    <hr/>
    <p style="font-size: 12px; color: #888; font-style: italic;">
        <strong>Disclaimer:</strong> This editorial analysis is curated for UPSC aspirants.
        Some links are affiliate links. For full disclaimer, visit our
        <a href="https://www.thehindu.club/disclaimer/">Disclaimer Page</a>.
    </p>
    """

    return intro + raw_content + affiliate_banner + books_cta + telegram_cta + disclaimer


def run():
    """Main execution."""
    is_preview = "--preview" in sys.argv
    # Go-live switch: draft by default (AUTO_PUBLISH=false), live when AUTO_PUBLISH=true
    is_draft = not AUTO_PUBLISH or ("--draft" in sys.argv)

    print("=" * 60)
    print("  TheHindu.Club — Editorial Analysis Auto-Poster")
    if is_preview:
        print("  [MODE: LOCAL PREVIEW ONLY - No publishing]")
    elif is_draft:
        print("  [MODE: DRAFT - Saving as draft for editorial review]")
    else:
        print("  [MODE: LIVE PUBLISH - AUTO_PUBLISH=true]")
    print("=" * 60)

    raw_content, date_str = generate_editorial_analysis()
    full_html = build_editorial_html(raw_content, date_str)

    title = f"The Hindu Editorial Analysis: {date_str} | Key Topics for UPSC Mains | TheHindu.Club"

    if is_preview:
        preview_file = Path(__file__).resolve().parent.parent / "preview_editorial.html"
        preview_file.write_text(f"<!DOCTYPE html><html><head><meta charset='utf-8'><title>{title}</title></head><body style='max-width:800px;margin:20px auto;font-family:sans-serif;'><h1>{title}</h1>{full_html}</body></html>", encoding="utf-8")
        print(f"\n✅ Preview successfully generated!")
        print(f"   Saved to: {preview_file}")
        return {"preview_file": str(preview_file)}

    labels = EDITORIAL_LABELS + [
        datetime.now(IST).strftime("%B %Y"),
        "The Hindu Analysis",
    ]

    result = publish_post(title=title, content=full_html, labels=labels, is_draft=is_draft)

    post_url = result.get("url", "")
    if post_url and not is_draft:
        send_to_telegram(
            title=title,
            url=post_url,
            snippet="Today's editorial analysis covering key themes for UPSC Mains. Includes practice questions and recommended books.",
        )

    status_str = "Draft created" if is_draft else "Published live"
    print(f"\n✅ Editorial Analysis {status_str}!\n   URL: {post_url}")
    return result


if __name__ == "__main__":
    run()
