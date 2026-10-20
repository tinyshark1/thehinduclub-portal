"""
TheHindu.Club — Government Job Notification Auto-Poster
=========================================================
Generates government job notification posts using Gemini AI,
covering SSC, Railways, Banking, State PSC, and Defence exams.

Run: python job_notification_poster.py
     python job_notification_poster.py --preview
     (Posts are always saved as drafts for editor review.)
"""

import re
import sys
from pathlib import Path
from datetime import datetime, timezone, timedelta

from config import (
    NOTIFICATION_LABELS,
    TESTBOOK_AFFILIATE_URL,
    TESTBOOK_LOGO_DATA_URI,
    AMAZON_AFFILIATE_TAG,
)
from ai_client import generate_text
from unified_publisher import publish as publish_post
from telegram_sharer import send_to_telegram

IST = timezone(timedelta(hours=5, minutes=30))


def generate_job_notifications():
    """Use configured AI provider to generate today's government job notifications digest."""

    today = datetime.now(IST)
    date_str = today.strftime("%d %B %Y")

    if "--preview" in sys.argv:
        print("[PREVIEW] Running in preview mode. Using curated sample job vacancies.")
        sample_content = f"""
        <h2>Quick Summary Table — Active Government Job Vacancies</h2>
        <table border="1" cellpadding="8" style="border-collapse:collapse;width:100%;font-size:14px;margin-bottom:20px;">
            <tr style="background:#f1f5f9;"><th>Organization</th><th>Post Name</th><th>Vacancies</th><th>Last Date</th><th>Eligibility</th></tr>
            <tr><td>SSC</td><td>CGL 2026 (Tier 1)</td><td>14,500+</td><td>Upcoming</td><td>Graduate (18-32 Yrs)</td></tr>
            <tr><td>State Bank of India</td><td>SBI PO 2026</td><td>2,000</td><td>30 Oct 2026</td><td>Graduate (21-30 Yrs)</td></tr>
            <tr><td>Railway RRB</td><td>NTPC Graduate Level</td><td>8,113</td><td>25 Oct 2026</td><td>Degree (18-33 Yrs)</td></tr>
            <tr><td>UPSC</td><td>CDS II / NDA II</td><td>450+</td><td>Active</td><td>12th / Degree</td></tr>
        </table>

        <h2>1. SSC CGL Examination 2026 (Combined Graduate Level)</h2>
        <p><strong>Total Vacancies:</strong> 14,500+ (Tentative)<br/>
        <strong>Eligibility:</strong> Bachelor's Degree in any discipline. Age limit: 18 to 32 years (Category relaxation applicable).<br/>
        <strong>Important Dates:</strong> Online application window active soon. Tier-1 Computer Based Examination scheduled for December 2026.<br/>
        <strong>Application Fee:</strong> ₹100 (Exempted for Women, SC, ST, PwBD, ESM).<br/>
        <strong>How to Apply:</strong> Register on official One-Time Registration (OTR) portal at ssc.gov.in and submit application.</p>

        <h2>2. SBI Probationary Officers (PO) Recruitment 2026</h2>
        <p><strong>Total Vacancies:</strong> 2,000 Posts across India.<br/>
        <strong>Eligibility:</strong> Graduation in any discipline from a recognized University. Age: 21 to 30 years.<br/>
        <strong>Selection Process:</strong> Prelims Exam, Mains Exam, Psychometric Test, Group Exercise & Interview.<br/>
        <strong>Salary & Perks:</strong> Basic pay of ₹41,960 with attractive allowances (HRA, CCA, Medical).<br/>
        <strong>Official Apply Link:</strong> Visit sbi.co.in/careers.</p>

        <h2>3. Railway Recruitment Board (RRB NTPC) 2026</h2>
        <p><strong>Total Vacancies:</strong> 8,113 Posts (Station Master, Goods Train Manager, Senior Clerk).<br/>
        <strong>Age Limit:</strong> 18 to 33 years (plus 3 years COVID age relaxation for general category).<br/>
        <strong>Educational Qualification:</strong> University Degree from a recognized institution.</p>
        """
        return sample_content, date_str

    prompt = f"""You are an expert government job notification writer for "TheHindu.Club", a leading Indian competitive exam resource website.

Write a comprehensive "Latest Government Job Notifications" blog post for {date_str}.

REQUIREMENTS:
1. Cover 8-12 REAL and ONGOING government job vacancies across these categories:
   - SSC (CGL, CHSL, MTS, Stenographer, CPO)
   - Banking (IBPS PO/Clerk, SBI PO/Clerk, RBI)
   - Railways (RRB NTPC, Group D, ALP, JE)
   - State PSC (BPSC, UPPSC, MPPSC, RPSC, KPSC — pick 2-3 states)
   - Defence (NDA, CDS, AFCAT, Indian Navy, Indian Army)
   - Teaching (CTET, KVS, NVS, DSSSB)
   - Other Central (DRDO, ISRO, FCI, NTA)

2. For each notification, include:
   - Organization Name & Post Name (H2 heading)
   - Total vacancies (only if you are certain of the officially notified figure; otherwise write "See official notification")
   - Eligibility: Age limit, Educational qualification
   - Important dates: Application start, last date, exam date (only dates you are certain were officially notified; never guess or estimate a date — write "See official notification" instead)
   - Application fee (General/OBC and SC/ST/PwBD)
   - How to apply (brief steps)
   - The official commission website (e.g. https://ssc.gov.in) as a real link. Never use "#" or a made-up URL.

3. Add a "Quick Summary Table" at the top with all notifications in a compact HTML table
4. Add a "How to Stay Updated" section at the end encouraging Telegram subscription

FORMAT: Return ONLY HTML body content (no <html>, <head>, <body> tags).
Use <h2>, <h3>, <p>, <ul>, <li>, <strong>, <em>, <table>, <tr>, <th>, <td> tags.
Do NOT use markdown. HTML only.

IMPORTANT VERIFICATION RULES (4-LAYER ACCURACY):
- STRICT DATE VERIFICATION: Do NOT list exams whose application window has already closed as 'Active' or 'Apply Now'.
- If an exam's application deadline has passed (e.g. CGL 2026, CHSL 2026, RRB NTPC), explicitly label it 'APPLICATION CLOSED' and report the upcoming Exam Date / Result status.
- For upcoming exams announced in annual calendars (e.g. SBI PO 2026-27, CGL 2027), clearly state 'UPCOMING / ANNOUNCED IN OFFICIAL CALENDAR' with tentative notice date.
- Only mark as 'LIVE NOW' if the application window is genuinely active on the current date {date_str}.
- Clearly include direct official commission portal URLs (ssc.gov.in, ibps.in, upsc.gov.in, sbi.co.in, rrbapply.gov.in).
- Add [thehindu.club] branded notification reference tag.
- Write in authoritative, scannable format suitable for serious competitive exam aspirants."""

    print(f"[AI ENGINE] Generating job notifications for {date_str}...")

    try:
        content = generate_text(prompt)
        content = re.sub(r"^```(?:html)?\s*", "", content.strip())
        content = re.sub(r"\s*```$", "", content.strip())
        print(f"[AI ENGINE] ✅ Generated {len(content)} characters of job notification content.")
        return content, date_str
    except Exception as e:
        # Never publish canned or stale vacancies in place of real ones
        print(f"[AI ENGINE] ❌ Generation error: {e}. No job notification post will be created.")
        sys.exit(1)


def build_notification_html(raw_content, date_str):
    """Wrap job notification content with branding, tools CTAs, and affiliates."""

    intro = f"""
    <div style="background: #fce4ec; border-left: 4px solid #e91e63; padding: 15px; margin: 0 0 25px;">
        <p style="font-size: 16px; margin: 0;">
            <strong>📋 Latest Government Job Notifications — {date_str}</strong><br/>
            Active & upcoming vacancies for SSC, Banking, Railways, State PSC, Defence & more.<br/>
            <em>AI-assisted summary reviewed by our editors. Always confirm vacancies, dates and fees on the official commission website before applying.</em>
        </p>
    </div>
    """

    tools_cta = """
    <div style="background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%);
                border-radius: 10px; padding: 20px; margin: 20px 0; text-align: center;">
        <p style="color: #fff; font-size: 16px; font-weight: bold; margin: 0 0 8px;">
            🧰 Free Application Tools — Resize Photos, Check Age Eligibility
        </p>
        <p style="color: rgba(255,255,255,0.9); font-size: 13px; margin: 0 0 12px;">
            Use our free tools to prepare your application — Photo Cropper (20-50 KB), Age Calculator & Typing Test
        </p>
        <a href="https://thehindu.club/tools/" target="_blank"
           style="display: inline-block; background: #fff; color: #00b09b;
                  font-weight: bold; padding: 10px 25px; border-radius: 25px;
                  text-decoration: none; font-size: 14px;">
            Open Free Tools →
        </a>
    </div>
    """

    testbook_banner = f"""
    <div style="background: linear-gradient(135deg, #312e81 0%, #4338ca 50%, #3730a3 100%);
                border-radius: 16px; padding: 22px; margin: 24px 0; border: 1px solid rgba(165, 180, 252, 0.3);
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

    books_cta = f"""
    <div style="background: #f8f9fa; border: 2px dashed #ff9900; border-radius: 10px;
                padding: 18px; margin: 20px 0; text-align: center;">
        <p style="font-size: 16px; font-weight: bold; color: #232f3e; margin: 0 0 8px;">
            📖 Best Books for Government Exams 2026
        </p>
        <a href="https://www.amazon.in/s?k=government+exam+books+2026&tag={AMAZON_AFFILIATE_TAG}"
           target="_blank" rel="nofollow sponsored"
           style="display: inline-block; background: #ff9900; color: #fff;
                  font-weight: bold; padding: 10px 25px; border-radius: 5px;
                  text-decoration: none; font-size: 14px;">
            🛒 Browse on Amazon
        </a>
    </div>
    """

    telegram_cta = """
    <div style="background: #e3f2fd; border-radius: 10px; padding: 20px; margin: 25px 0; text-align: center;">
        <p style="font-size: 16px; font-weight: bold; margin: 0 0 5px;">
            🔔 Never Miss a Government Job Notification
        </p>
        <p style="font-size: 13px; color: #555; margin: 0 0 12px;">
            Join our Telegram channel for instant alerts on new vacancies, admit cards & results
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
        <strong>Disclaimer:</strong> Job notifications are compiled from publicly available
        government sources for informational purposes. Always verify details on the official
        recruiting organization's website before applying. Some links on this page are affiliate
        links. <a href="https://www.thehindu.club/p/mydisclaimer.html">Full Disclaimer</a>.
    </p>
    """

    return intro + tools_cta + raw_content + testbook_banner + books_cta + telegram_cta + disclaimer


def run():
    """Main execution: generate → build → publish → share."""
    is_preview = "--preview" in sys.argv
    # Job posts carry dates and vacancy counts that aspirants act on, and the AI has no
    # official source feed yet. They are always saved as drafts for a human to check
    # against the commission websites before publishing.
    is_draft = True

    print("=" * 60)
    print("  TheHindu.Club — Government Job Notification Poster")
    if is_preview:
        print("  [MODE: LOCAL PREVIEW ONLY - No publishing]")
    elif is_draft:
        print("  [MODE: DRAFT - Saved as a draft for editor review]")
    print("=" * 60)

    # Step 1: Generate content
    raw_content, date_str = generate_job_notifications()

    # Step 2: Build full post HTML
    full_html = build_notification_html(raw_content, date_str)

    # Step 3: Create the title
    title = f"Latest Government Job Notifications: {date_str} | SSC, Banking, Railways, State PSC | TheHindu.Club"

    # Preview Mode
    if is_preview:
        preview_file = Path(__file__).resolve().parent.parent / "preview_job_notifications.html"
        preview_file.write_text(
            f"<!DOCTYPE html><html><head><meta charset='utf-8'><title>{title}</title></head>"
            f"<body style='max-width:800px;margin:20px auto;font-family:sans-serif;'>"
            f"<h1>{title}</h1>{full_html}</body></html>",
            encoding="utf-8",
        )
        print(f"\n✅ Preview generated!")
        print(f"   Saved to: {preview_file}")
        return {"preview_file": str(preview_file)}

    # Step 4: Publish to Blogger
    today = datetime.now(IST)
    labels = NOTIFICATION_LABELS + [
        today.strftime("%B %Y"),
        "Sarkari Naukri",
        "Latest Jobs",
        "Government Jobs",
    ]
    result = publish_post(title=title, content=full_html, labels=labels, is_draft=is_draft)

    # Step 5: Share to Telegram (only if not draft)
    post_url = result.get("url", "")
    if post_url and not is_draft:
        snippet = (
            f"Latest government job notifications covering SSC, Banking, Railways, "
            f"State PSC & Defence. Check eligibility, important dates & apply now!"
        )
        send_to_telegram(title=title, url=post_url, snippet=snippet)

    status_str = "Draft created" if is_draft else "Published live"
    print(f"\n✅ Job Notifications {status_str}!")
    print(f"   URL: {post_url}")
    return result


if __name__ == "__main__":
    run()
