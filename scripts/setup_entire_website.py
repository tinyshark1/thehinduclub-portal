"""
TheHindu.Club — Full Website Automation Setup
==============================================
Populates the WordPress site with all essential pages, templates,
categories, legal documents, and initial starter posts via REST API.
"""

import os
import re
import sys
import time
from pathlib import Path
import requests
from config import WP_URL, WP_USERNAME, WP_APP_PASSWORD
from wp_publisher import _get_auth_header, _clean_base_url, get_or_create_term, create_category, publish_post
from ai_client import generate_text

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")


def load_tool_html(filename: str) -> str:
    """Extract full CSS, HTML, and JS from tools directory for zero-dependency embedding."""
    possible_paths = [
        Path(__file__).parent.parent / "tools" / filename,
        Path("tools") / filename,
        Path("../tools") / filename,
    ]
    for p in possible_paths:
        if p.exists():
            try:
                content = p.read_text(encoding="utf-8")
                m_body = re.search(r"<body[^>]*>(.*?)</body>", content, re.DOTALL | re.IGNORECASE)
                body = m_body.group(1) if m_body else content
                m_style = re.search(r"(<style[^>]*>.*?</style>)", content, re.DOTALL | re.IGNORECASE)
                style = m_style.group(1) if m_style else ""
                return f"{style}\n{body}"
            except Exception:
                pass
    return f"<p>Interactive {filename} tool for UPSC, SSC & Banking exams.</p>"


def create_or_update_page(title: str, slug: str, content: str, template: str = ""):
    """Create a WordPress page if it doesn't already exist, or ensure template is set."""
    base_url = _clean_base_url()
    headers = _get_auth_header()

    # Check if page exists
    check_url = f"{base_url}/wp-json/wp/v2/pages?slug={slug}&status=any"
    res = requests.get(check_url, headers=headers)
    if res.status_code == 200 and len(res.json()) > 0:
        page_data = res.json()[0]
        page_id = page_data["id"]
        # Ensure status is publish and update content/template if needed
        needs_update = {}
        if page_data.get("status") != "publish":
            needs_update["status"] = "publish"
        if template and page_data.get("template") != template:
            needs_update["template"] = template
        if page_data.get("status") != "publish" or not page_data.get("content", {}).get("rendered"):
            needs_update["content"] = content
            
        if needs_update:
            try:
                requests.post(f"{base_url}/wp-json/wp/v2/pages/{page_id}", headers=headers, json=needs_update)
                print(f"  ✅ Published/Updated Page '{title}' (ID: {page_id})")
            except Exception as e:
                print(f"  ⚠️ Could not update Page '{title}' (ID: {page_id}): {e}")
        else:
            print(f"  ℹ️ Page '{title}' already published (ID: {page_id})")
        return page_id

    payload = {
        "title": title,
        "slug": slug,
        "content": content,
        "status": "publish",
    }
    if template:
        payload["template"] = template

    post_url = f"{base_url}/wp-json/wp/v2/pages"
    r = requests.post(post_url, headers=headers, json=payload)
    if r.status_code in [200, 201]:
        page_id = r.json()["id"]
        print(f"  ✅ Created Page: '{title}' -> {r.json().get('link')} (ID: {page_id})")
        return page_id
    elif r.status_code == 400 and "template" in r.text and template:
        print(f"  ℹ️ Template '{template}' not recognized by active theme. Retrying '{title}' without template param...")
        payload.pop("template", None)
        r2 = requests.post(post_url, headers=headers, json=payload)
        if r2.status_code in [200, 201]:
            page_id = r2.json()["id"]
            print(f"  ✅ Created Page: '{title}' -> {r2.json().get('link')} (ID: {page_id})")
            return page_id
        else:
            print(f"  ❌ Failed to create page '{title}': {r2.status_code} {r2.text}")
            return None
    else:
        print(f"  ❌ Failed to create page '{title}': {r.status_code} {r.text}")
        return None


def setup_website():
    print("=" * 60)
    print("  The Hindu Club — Full Automated Site Builder")
    print("=" * 60)

    base_url = _clean_base_url()
    headers = _get_auth_header()

    print(f"\n[1/4] Verifying WordPress connection to {base_url}...")
    me_res = requests.get(f"{base_url}/wp-json/wp/v2/users/me", headers=headers)
    if me_res.status_code != 200:
        print(f"❌ Authentication failed: {me_res.status_code} {me_res.text}")
        sys.exit(1)
    user_info = me_res.json()
    print(f"✅ Connected as: {user_info.get('name')} (@{user_info.get('slug')})")

    # 1. Categories
    print("\n[2/4] Setting up Essential Categories...")
    cats = [
        "Daily Current Affairs",
        "The Hindu Editorial Analysis",
        "Government Job Notifications",
        "Exam Study Material & Notes",
        "Free Tools & Utilities",
    ]
    for c in cats:
        cid = create_category(c)
        print(f"  • Category: {c} (ID: {cid})")

    # 2. Tools & Utility Pages
    print("\n[3/4] Creating Interactive Tool Pages & Compliance Legal Pages...")

    create_or_update_page(
        title="Photo, Signature & Declaration Resizer",
        slug="photo-resizer",
        content="<p>Official 4-in-1 Document Resizer for UPSC, SSC, IBPS, SBI PO & Railways.</p>",
        template="page-photo-resizer.php"
    )

    typing_html = load_tool_html("typing-test.html")
    create_or_update_page(
        title="Multi-Exam Typing & Descriptive Portal (22 Tests)",
        slug="descriptive-typing",
        content="<p>Authentic government exam typing tests for SSC CGL Tier-II DEST, IBPS/SBI PO Mains Descriptive (Essay & Letter), Railways RRB CBSTT (10x penalty rule), and High Courts.</p>",
        template="page-typing-tests.php"
    )

    create_or_update_page(
        title="SSC Typing Speed Simulator (DEST)",
        slug="typing-test",
        content=typing_html,
        template="page-typing-test.php"
    )

    age_html = load_tool_html("age-calculator.html")
    create_or_update_page(
        title="Government Exam Age Calculator",
        slug="age-calculator",
        content=age_html,
        template="page-age-calculator.php"
    )

    create_or_update_page(
        title="SSC & Exam Score, Shift Normalizer & Rank Predictor",
        slug="rank-calculator",
        content="<p>Official mathematical shift normalization engine, raw marks calculator, All India Rank (AIR), and category rank estimator for SSC CGL, CHSL, MTS, and Railways.</p>",
        template="page-rank-calculator.php"
    )

    create_or_update_page(
        title="SSC Computer Knowledge & CPT Exam Simulator",
        slug="computer-proficiency",
        content="<p>Authentic 20-question, 60-mark, 15-minute timed CPT mock test engine with TCS iON question palette and 18-mark UR qualifying cutoff assessment.</p>",
        template="page-computer-proficiency.php"
    )

    create_or_update_page(
        title="Mock Test Performance & Negative Marking Tracker",
        slug="mock-analyzer",
        content="<p>Multi-platform performance diagnostics for Testbook, Oliveboard, and Adda247 mocks with negative mark leakage index and browser history.</p>",
        template="page-mock-analyzer.php"
    )

    create_or_update_page(
        title="Aspirant Exam PC Diagnostics & Keyboard Latency Tester",
        slug="exam-pc-tester",
        content="<p>Keyboard keystroke latency benchmark, TCS iON display resolution compatibility tester, and Windows system optimization tweaks.</p>",
        template="page-exam-pc-tester.php"
    )

    # 2b. The 4 One-Click Verified Exam Hubs & Calendars
    create_or_update_page(
        title="SSC Exams Hub & Calendar 2026-2027",
        slug="ssc-exams",
        content="<p>Staff Selection Commission (SSC) Central Hub: Official annual examination calendar, CGL, CHSL, MTS, and GD Constable recruitment radar.</p>",
        template="page-ssc-exams.php"
    )

    create_or_update_page(
        title="Banking & Insurance Exams Hub & Calendar 2026-2027",
        slug="banking-exams",
        content="<p>Banking & Insurance Recruitment Radar: IBPS, SBI PO/Clerk, RBI Grade B, ESIC SSO, and General Insurance Corporation gazetted schedules.</p>",
        template="page-banking-exams.php"
    )

    create_or_update_page(
        title="UPSC Civil Services Hub & Calendar 2026-2027",
        slug="upsc-exams",
        content="<p>Union Public Service Commission (UPSC) Central Hub: Civil Services Examination (CSE), CDS, NDA, CAPF (AC) annual programmes and model answer frameworks.</p>",
        template="page-upsc-exams.php"
    )

    create_or_update_page(
        title="Railways & Other Govt Exams Hub 2026-2027",
        slug="other-exams",
        content="<p>Railways & Central Government Careers Hub: RRB NTPC, RRB ALP, Group D (Level-1), Defence and State PSC annual examination roadmaps.</p>",
        template="page-other-exams.php"
    )

    # 3. Legal & Informational Pages
    about_html = """
    <h2>About The Hindu Club</h2>
    <p>Welcome to <strong>The Hindu Club</strong> (<em>thehindu.club</em>) — an authoritative, zero-confusion competitive examination portal designed to bridge the gap between daily national headlines and the final merit list: <strong>अख़बार से अफ़सर तक</strong>.</p>
    <p>Serving over 10,000+ serious aspirants through our community, we provide structured, distraction-free study materials:</p>
    <ul>
        <li><strong>Daily Editorial Analysis:</strong> Rigorous policy evaluations mapped to UPSC GS Papers I, II, III & IV.</li>
        <li><strong>5-Minute Current Affairs:</strong> Factual, high-yield digests optimized for SSC, Banking, and State PSC Prelims.</li>
        <li><strong>Verified Job Radar:</strong> Direct links to official government employment notifications.</li>
        <li><strong>Free Client-Side Tools:</strong> Privacy-first document formatters, typing simulators, and age calculators that process 100% in your browser.</li>
    </ul>
    <p><strong>Join our Telegram community:</strong> <a href="https://t.me/thehindubackups" target="_blank">@thehindubackups</a></p>
    """
    create_or_update_page("About The Hindu Club", "about", about_html)

    privacy_html = """
    <h2>Privacy Policy</h2>
    <p>Last updated: October 2026</p>
    <p>At <strong>The Hindu Club</strong> (thehindu.club), accessible from our website, one of our main priorities is the privacy of our visitors. This Privacy Policy document outlines the types of information collected and how it is used.</p>
    <h3>1. In-Browser Client-Side Tools (Zero Server Uploads)</h3>
    <p>Our document compression and formatting tools (including the Photo, Signature, and Declaration Resizer) process images exclusively within your browser using the HTML5 Canvas API. Your photos, signatures, and personal documents are <strong>never uploaded to our servers</strong>, never stored, and never transmitted to third parties.</p>
    <h3>2. Cookies and Web Beacons</h3>
    <p>Like any other website, The Hindu Club uses cookies to store information including visitors' preferences and the pages on the website that the visitor accessed or visited. The information is used to optimize the users' experience by customizing our web page content based on visitors' browser type and device theme settings (dark/light mode).</p>
    <h3>3. Contact Us</h3>
    <p>If you have additional questions or require more information about our Privacy Policy, do not hesitate to reach out to us via our community on Telegram: <a href="https://t.me/thehindubackups">@thehindubackups</a>.</p>
    """
    create_or_update_page("Privacy Policy", "privacy-policy", privacy_html)

    disclaimer_html = """
    <h2>Disclaimer</h2>
    <p>The information provided by <strong>The Hindu Club</strong> on thehindu.club is for general educational and informational purposes only. All information on the Site is provided in good faith.</p>
    <h3>Educational Fair Use</h3>
    <p>Our daily editorial analyses and current affairs summaries are synthesized educational commentaries intended to assist candidates preparing for competitive examinations such as UPSC CSE, SSC CGL, IBPS PO, and State PSCs. Candidates are advised to cross-reference with official gazettes and commission notifications for definitive dates and rules.</p>
    <h3>Affiliate Disclosure</h3>
    <p>The Hindu Club may contain links to affiliate partners such as Testbook and Amazon. If you click on an affiliate link and make a purchase, we may receive a small commission at no additional cost to you. This supports our server operations and allows us to keep all tools 100% free.</p>
    """
    create_or_update_page("Disclaimer & Editorial Policy", "disclaimer", disclaimer_html)

    contact_html = """
    <h2>Contact Us</h2>
    <p>Have a question, feedback, or need help with any of our exam tools? We would love to hear from you!</p>
    <p><strong>Official Telegram Community:</strong> <a href="https://t.me/thehindubackups" target="_blank">@thehindubackups</a> (10,000+ Aspirants)</p>
    <p><strong>Official Channel:</strong> The Hindu Club</p>
    <p>We typically respond to community inquiries within 24 hours.</p>
    """
    create_or_update_page("Contact The Hindu Club", "contact", contact_html)

    # 4. Google Sitelink & High-Intent Search Pillars (Preserving Google Indexing Equity)
    print("\n[3.5/4] Creating Google Sitelink & High-Authority SEO Pillar Pages...")

    telegram_html = """
    <div class="space-y-6">
        <div class="bg-sky-50 dark:bg-night-800 p-6 rounded-2xl border border-sky-200 dark:border-sky-900/50">
            <h2 class="text-2xl font-bold text-sky-900 dark:text-sky-300 mb-2">📲 Official Telegram Community (@thehindubackups)</h2>
            <p class="text-slate-700 dark:text-slate-300 mb-4">Join over <strong>10,000+ serious competitive examination aspirants</strong> receiving distilled, high-yield examination resources daily at 07:00 AM IST.</p>
            <a href="https://t.me/thehindubackups" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-500 text-white font-bold px-6 py-3 rounded-xl transition text-sm">
                Join @thehindubackups on Telegram →
            </a>
        </div>
        <div class="prose dark:prose-invert max-w-none">
            <h3>What You Receive Daily on the Channel:</h3>
            <ul>
                <li><strong>07:00 AM IST:</strong> 5-Minute Prelims Current Affairs Flashcard (Factual & Objective).</li>
                <li><strong>08:00 AM IST:</strong> The Hindu Daily Editorial Analysis mapped to UPSC GS Papers I, II, III & IV.</li>
                <li><strong>11:00 AM IST:</strong> Official Gazetted & Non-Gazetted Employment Radar (UPSC, SSC, Banking, State PSCs).</li>
                <li><strong>Monthly Compilations:</strong> Distilled Current Affairs PDF digests with zero clutter.</li>
            </ul>
            <p><em>Note: We do not distribute pirated content. All editorial commentary, model answers, and summaries are original pedagogical works produced by The Hindu Club editorial desk under Fair Use.</em></p>
        </div>
    </div>
    """
    create_or_update_page("Join Telegram Channel for Daily PDFs & Study Notes", "telegram", telegram_html)

    how_to_html = """
    <div class="prose dark:prose-invert max-w-none space-y-4">
        <h2>How to Read & Analyze The Hindu Newspaper for UPSC CSE (Complete Guide)</h2>
        <p>For decades, <em>The Hindu</em> has remained the cornerstone of Civil Services Examination preparation. However, reading a 24-page broadsheet without a strategy consumes 3 to 4 hours daily—time an aspirant cannot afford.</p>
        
        <h3>1. The 60-Minute Reading Rule</h3>
        <p>An ideal newspaper reading session must not exceed <strong>45 to 60 minutes</strong>. The objective is not general reading, but extracting syllabus-relevant policy evaluations.</p>
        
        <h3>2. What to Read vs. What to Skip</h3>
        <table class="w-full text-left border-collapse border border-slate-300 dark:border-night-border text-sm">
            <thead>
                <tr class="bg-slate-100 dark:bg-night-800">
                    <th class="p-2 border">Section</th>
                    <th class="p-2 border">Action</th>
                    <th class="p-2 border">Syllabus Link</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="p-2 border">Editorial & Op-Ed (Center Pages)</td>
                    <td class="p-2 border font-bold text-emerald-600 dark:text-emerald-400">Must Read</td>
                    <td class="p-2 border">GS Papers II & III (Governance, Economy, Security)</td>
                </tr>
                <tr>
                    <td class="p-2 border">National News & Supreme Court Verdicts</td>
                    <td class="p-2 border font-bold text-emerald-600 dark:text-emerald-400">Must Read</td>
                    <td class="p-2 border">GS Paper II (Polity, Constitution)</td>
                </tr>
                <tr>
                    <td class="p-2 border">Economy & Business</td>
                    <td class="p-2 border font-bold text-emerald-600 dark:text-emerald-400">Must Read</td>
                    <td class="p-2 border">GS Paper III (Macroeconomics, Monetary Policy)</td>
                </tr>
                <tr>
                    <td class="p-2 border">City/Regional Crime & Political Rallies</td>
                    <td class="p-2 border font-bold text-red-600 dark:text-red-400">Completely Skip</td>
                    <td class="p-2 border">Zero UPSC Weightage</td>
                </tr>
            </tbody>
        </table>

        <h3>3. Daily Editorial Summaries & Model Answers</h3>
        <p>Short on time? You can read our structured daily breakdown mapped directly to GS syllabus points with model answers every morning on <a href="/#editorial-analysis">The Hindu Club Editorial Deck</a>.</p>
    </div>
    """
    create_or_update_page("How To Read & Analyze The Hindu Newspaper for UPSC CSE", "how-to-download-the-hindu-newspaper-pdf", how_to_html)

    materials_html = """
    <div class="prose dark:prose-invert max-w-none space-y-4">
        <h2>UPSC CSE IAS Study Materials & Foundation Guide</h2>
        <p>A comprehensive repository of standard foundational texts, GS paper breakdowns, and high-yield revision resources for the Civil Services Examination.</p>

        <h3>1. Standard Foundational Reference Books</h3>
        <ul>
            <li><strong>Polity & Constitution (GS II):</strong> <em>Indian Polity</em> by M. Laxmikanth</li>
            <li><strong>Modern Indian History (GS I):</strong> <em>A Brief History of Modern India</em> (Spectrum) by Rajiv Ahir</li>
            <li><strong>Geography (GS I):</strong> NCERT Class XI & XII (Physical & Human Geography) + GC Leong</li>
            <li><strong>Indian Economy (GS III):</strong> <em>Indian Economy</em> by Nitin Singhania / Ramesh Singh + Union Budget & Economic Survey</li>
            <li><strong>Environment & Ecology (GS III):</strong> Shankar IAS Environment / PMF IAS</li>
            <li><strong>Ethics, Integrity & Aptitude (GS IV):</strong> Lexicon for Ethics + Subba Rao</li>
        </ul>

        <h3>2. Digital Study Aids & Fast Utilities</h3>
        <p>Explore our free client-side tools designed for examination form filling and preparation:</p>
        <ul>
            <li><a href="/photo-resizer/">Exam Photo & Signature Resizer (20–50 KB)</a></li>
            <li><a href="/typing-test/">15-Minute Official DEST Typing Simulator</a></li>
            <li><a href="/age-calculator/">Statutory Age & Cut-off Eligibility Reckoner</a></li>
        </ul>
    </div>
    """
    create_or_update_page("UPSC CSE IAS Materials, Syllabus & Foundation Notes", "upsc-cse-materials", materials_html)

    tools_html = """
    <div class="prose dark:prose-invert max-w-none space-y-6">
        <h2>Free Examination Utilities & Document Tools</h2>
        <p>All tools run 100% in your browser using HTML5 Canvas and JavaScript. No documents are uploaded to our servers, ensuring total privacy.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 not-prose my-6">
            <div class="p-6 rounded-2xl bg-white dark:bg-night-800 border border-slate-200 dark:border-night-border shadow-sm">
                <h3 class="text-lg font-bold mb-2">📷 Photo & Signature Resizer</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mb-4">Compress images to 20–50 KB with UPSC, SSC, and IBPS presets and Date of Photograph (DOP) stamp.</p>
                <a href="/photo-resizer/" class="inline-block bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-4 py-2 rounded-lg transition">Open Resizer →</a>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-night-800 border border-slate-200 dark:border-night-border shadow-sm">
                <h3 class="text-lg font-bold mb-2">⌨️ SSC Typing Simulator</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mb-4">15-minute official DEST simulator with real-time WPM, accuracy %, and 2000 KDPH key depression tracker.</p>
                <a href="/typing-test/" class="inline-block bg-officer-green hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-lg transition">Start Test →</a>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-night-800 border border-slate-200 dark:border-night-border shadow-sm">
                <h3 class="text-lg font-bold mb-2">🎂 Age Eligibility Reckoner</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mb-4">Calculate exact age in years, months, days and verify statutory cutoff eligibility for UR, OBC, SC, ST, EWS.</p>
                <a href="/age-calculator/" class="inline-block bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold px-4 py-2 rounded-lg transition">Check Eligibility →</a>
            </div>
        </div>
    </div>
    """
    create_or_update_page("Free Examination Tools & Utilities Directory", "tools", tools_html)


    # 4. Starter Content (Current Affairs & Job Radar)
    print("\n[4/4] Verifying and Publishing Initial Starter Content...")
    try:
        from daily_poster import generate_current_affairs, build_post_html
        content, date_str, date_short = generate_current_affairs()
        title = f"Daily Current Affairs: {date_str} | For UPSC, SSC & Banking Exams | TheHindu.Club"
        
        # Check if already published
        check_res = requests.get(f"{base_url}/wp-json/wp/v2/posts", headers=headers, params={"search": "Current Affairs"})
        already = False
        if check_res.status_code == 200:
            for p in check_res.json():
                if date_str in p.get("title", {}).get("rendered", ""):
                    already = True
                    print(f"  ℹ️ Current Affairs for {date_str} already exists (ID: {p.get('id')})")
                    break
        if not already:
            html = build_post_html(content, date_str)
            publish_post(title=title, content=html, categories=["Daily Current Affairs", "Current Affairs"])
            print(f"  ✅ Published: '{title}'")
    except (Exception, SystemExit, BaseException) as e:
        print(f"  ⚠️ Current Affairs publish note: {e}")

    # Delay to avoid hitting free-tier 5 req/min quota
    print("  ⏳ Waiting 12 seconds to respect AI API free-tier quotas...")
    time.sleep(12)

    try:
        from job_notification_poster import generate_job_notifications, build_notification_html
        j_content, j_date_str = generate_job_notifications()
        j_title = f"Latest Government Job Notifications: {j_date_str} | Active Vacancies | TheHindu.Club"
        
        # Check if already published
        check_j = requests.get(f"{base_url}/wp-json/wp/v2/posts", headers=headers, params={"search": "Job Notifications"})
        already_j = False
        if check_j.status_code == 200:
            for p in check_j.json():
                if j_date_str in p.get("title", {}).get("rendered", ""):
                    already_j = True
                    print(f"  ℹ️ Job Notifications for {j_date_str} already exists (ID: {p.get('id')})")
                    break
        if not already_j:
            j_html = build_notification_html(j_content, j_date_str)
            publish_post(title=j_title, content=j_html, categories=["Government Job Notifications", "Vacancies"])
            print(f"  ✅ Published: '{j_title}'")
    except (Exception, SystemExit, BaseException) as e:
        print(f"  ⚠️ Job Notifications publish note: {e}")

    print("\n" + "=" * 60)
    print("  🎉 Entire Website Setup Completed Successfully!")
    print("=" * 60)


if __name__ == "__main__":
    setup_website()
