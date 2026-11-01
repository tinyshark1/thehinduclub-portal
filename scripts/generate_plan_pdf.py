"""
TheHindu.Club — Comprehensive Executive Masterplan PDF Generator
==================================================================
Compiles the complete, end-to-end strategic masterplan, market intelligence,
technical architecture, product suite, brand identity, and financial roadmap
into a publication-grade multi-page PDF document.

Usage:
  python generate_plan_pdf.py
"""

import sys
from pathlib import Path

from reportlab.lib.pagesizes import letter
from reportlab.lib import colors
from reportlab.lib.units import inch
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.platypus import (
    SimpleDocTemplate,
    Paragraph,
    Spacer,
    Table,
    TableStyle,
    HRFlowable,
    KeepTogether,
    PageBreak,
)
from reportlab.pdfgen import canvas

# Ensure UTF-8 output on Windows
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")


class NumberedCanvas(canvas.Canvas):
    """Two-pass canvas to dynamically compute and print total page count."""

    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)
        self._saved_page_states = []

    def showPage(self):
        self._saved_page_states.append(dict(self.__dict__))
        self._startPage()

    def save(self):
        num_pages = len(self._saved_page_states)
        for state in self._saved_page_states:
            self.__dict__.update(state)
            self.draw_page_decorations(num_pages)
            super().showPage()
        super().save()

    def draw_page_decorations(self, page_count):
        self.saveState()
        self.setFont("Helvetica", 8)
        self.setFillColor(colors.HexColor("#64748b"))

        # Header (pages > 1)
        if self._pageNumber > 1:
            self.drawString(54, 755, "TheHindu.Club — Strategic Blueprint & Operational Masterplan")
            self.setStrokeColor(colors.HexColor("#cbd5e1"))
            self.setLineWidth(0.5)
            self.line(54, 747, 558, 747)

        # Footer (all pages)
        self.setStrokeColor(colors.HexColor("#cbd5e1"))
        self.setLineWidth(0.5)
        self.line(54, 45, 558, 45)

        self.drawString(54, 32, "Confidential • TheHindu.Club Executive Masterplan")
        page_text = f"Page {self._pageNumber} of {page_count}"
        self.drawRightString(558, 32, page_text)
        self.restoreState()


def create_masterplan_pdf(output_path: Path):
    doc = SimpleDocTemplate(
        str(output_path),
        pagesize=letter,
        leftMargin=50,
        rightMargin=50,
        topMargin=52,
        bottomMargin=52,
    )

    styles = getSampleStyleSheet()

    # Typography tokens
    title_style = ParagraphStyle(
        "CoverTitle",
        parent=styles["Normal"],
        fontName="Helvetica-Bold",
        fontSize=22,
        leading=26,
        textColor=colors.HexColor("#0f172a"),
        spaceAfter=4,
    )

    subtitle_style = ParagraphStyle(
        "CoverSubtitle",
        parent=styles["Normal"],
        fontName="Helvetica-Bold",
        fontSize=11,
        leading=15,
        textColor=colors.HexColor("#0284c7"),
        spaceAfter=12,
    )

    h1_style = ParagraphStyle(
        "SectionHeading",
        parent=styles["Normal"],
        fontName="Helvetica-Bold",
        fontSize=13,
        leading=16,
        textColor=colors.HexColor("#0f172a"),
        spaceBefore=12,
        spaceAfter=6,
    )

    h2_style = ParagraphStyle(
        "SubSectionHeading",
        parent=styles["Normal"],
        fontName="Helvetica-Bold",
        fontSize=10,
        leading=13,
        textColor=colors.HexColor("#0369a1"),
        spaceBefore=7,
        spaceAfter=3,
    )

    body_style = ParagraphStyle(
        "BodyDark",
        parent=styles["Normal"],
        fontName="Helvetica",
        fontSize=8.5,
        leading=12,
        textColor=colors.HexColor("#334155"),
        spaceAfter=5,
    )

    bullet_style = ParagraphStyle(
        "BulletText",
        parent=body_style,
        leftIndent=12,
        firstLineIndent=-8,
        spaceAfter=3,
    )

    table_hdr = ParagraphStyle(
        "TableHdr",
        parent=styles["Normal"],
        fontName="Helvetica-Bold",
        fontSize=8,
        leading=10,
        textColor=colors.white,
    )

    table_cell = ParagraphStyle(
        "TableCell",
        parent=styles["Normal"],
        fontName="Helvetica",
        fontSize=7.5,
        leading=10,
        textColor=colors.HexColor("#1e293b"),
    )

    callout_style = ParagraphStyle(
        "CalloutStyle",
        parent=styles["Normal"],
        fontName="Helvetica",
        fontSize=8,
        leading=11.5,
        textColor=colors.HexColor("#0c4a6e"),
    )

    story = []

    # =========================================================================
    # HEADER BANNER (TOP OF COVER)
    # =========================================================================
    header_data = [
        [
            Paragraph(
                "<b>THE HINDU CLUB</b><br/>"
                "<font size='7.5' color='#e0f2fe'>ALL-IN-ONE EDUCATIONAL & CAREER ECOSYSTEM</font>",
                ParagraphStyle("HeadL", fontName="Helvetica-Bold", fontSize=12, textColor=colors.white, leading=15)
            ),
            Paragraph(
                "<b>OPERATIONAL MASTERPLAN & STRATEGY</b><br/>"
                "<font size='7.5' color='#e0f2fe'>DOMAIN: THEHINDU.CLUB • TARGET: 2026-2027</font>",
                ParagraphStyle("HeadR", fontName="Helvetica", fontSize=8.5, textColor=colors.white, alignment=2, leading=12)
            ),
        ]
    ]
    t_header = Table(header_data, colWidths=[312, 200])
    t_header.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#0f172a")),
        ("PADDING", (0, 0), (-1, -1), 10),
        ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
    ]))
    story.append(t_header)
    story.append(Spacer(1, 10))

    # Document Header
    story.append(Paragraph("Strategic Masterplan & Product Blueprint", title_style))
    story.append(Paragraph("Building India's #1 Automated Preparation Hub, Job Tracker & Utility Suite", subtitle_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceBefore=2, spaceAfter=8))

    # =========================================================================
    # SECTION 1: BRAND IDENTITY, VISION & MISSION
    # =========================================================================
    story.append(Paragraph("1. Brand Identity, Vision & Mission", h1_style))
    
    brand_box = [
        [
            Paragraph(
                "<b>👑 OFFICIAL BRAND SLOGAN:</b><br/>"
                "<font size='11' color='#0369a1'><b>\"Read Smart. Rank Higher.\"</b></font><br/>"
                "• <b>Universal Positioning:</b> <i>Democratizing Civil Services & Competitive Exam Intelligence</i><br/><br/>"
                "<b>👁️ VISION STATEMENT:</b><br/>"
                "To democratize elite Civil Services and competitive exam preparation across India — ensuring that every hardworking student in every small town has free access to the highest-caliber editorial intelligence, verified career notifications, and digital preparation tools.<br/><br/>"
                "<b>🎯 MISSION STATEMENT:</b><br/>"
                "To simplify and accelerate the aspirant's journey through three daily commitments: (1) 15-Minute Morning Synthesis of The Hindu editorials, (2) 100% Verified, zero-clickbait career notification radar, and (3) Free, private native utilities eliminating application form rejection.",
                callout_style
            )
        ]
    ]
    t_brand = Table(brand_box, colWidths=[512])
    t_brand.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#f0f9ff")),
        ("BOX", (0, 0), (-1, -1), 1, colors.HexColor("#0284c7")),
        ("PADDING", (0, 0), (-1, -1), 8),
    ]))
    story.append(t_brand)
    story.append(Spacer(1, 10))

    # =========================================================================
    # SECTION 2: COMPETITIVE INTELLIGENCE & MARKET OPPORTUNITY
    # =========================================================================
    story.append(Paragraph("2. Market Analysis: What Competitors Earn & Where We Win", h1_style))
    story.append(Paragraph(
        "India's government exam notification and preparation sector attracts over <b>40 million active candidates annually</b>. "
        "Top aggregators make immense fortunes purely through high pageviews and ad impressions, yet suffer from glaring weaknesses:",
        body_style
    ))

    competitor_data = [
        [
            Paragraph("Platform", table_hdr),
            Paragraph("Monthly Visits", table_hdr),
            Paragraph("Core Business Model", table_hdr),
            Paragraph("Estimated Revenue", table_hdr),
            Paragraph("Their Glaring Weakness (Our Edge)", table_hdr),
        ],
        [
            Paragraph("<b>SarkariResult</b>", table_cell),
            Paragraph("9M – 12M+", table_cell),
            Paragraph("Google AdSense, VDO.AI video ads", table_cell),
            Paragraph("<b>₹25L – ₹45L /mo</b>", table_cell),
            Paragraph("2005-era ugly UI, spammy popup ads, zero preparation value", table_cell),
        ],
        [
            Paragraph("<b>FreeJobAlert</b>", table_cell),
            Paragraph("3.5M – 10M+", table_cell),
            Paragraph("Ad banners, mobile app feeds", table_cell),
            Paragraph("<b>₹20L – ₹40L /mo</b>", table_cell),
            Paragraph("Cluttered layout, deceptive download links, no editorial study", table_cell),
        ],
        [
            Paragraph("<b>Jagran Josh</b>", table_cell),
            Paragraph("40M+ (portal)", table_cell),
            Paragraph("AdX, university lead gen, sponsored ads", table_cell),
            Paragraph("<b>₹1Cr – ₹2Cr /mo</b>", table_cell),
            Paragraph("Generic corporate media tone, lacks focused aspirant tools", table_cell),
        ],
        [
            Paragraph("<b>Testbook</b>", table_cell),
            Paragraph("25M – 35M", table_cell),
            Paragraph("Pass Pro subscription, SuperCoaching", table_cell),
            Paragraph("<b>₹136.7 Cr /yr</b>", table_cell),
            Paragraph("Expensive paywall for full tests; relies on affiliates for reach", table_cell),
        ],
        [
            Paragraph("<b>Adda247</b>", table_cell),
            Paragraph("15M – 25M", table_cell),
            Paragraph("Paid video courses, vernacular prep", table_cell),
            Paragraph("<b>₹243.4 Cr /yr</b>", table_cell),
            Paragraph("Aggressive sales calls, complex course catalog", table_cell),
        ],
    ]
    t_comp = Table(competitor_data, colWidths=[70, 75, 120, 95, 152])
    t_comp.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#0f172a")),
        ("ALIGN", (0, 0), (-1, -1), "LEFT"),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("GRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#cbd5e1")),
        ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, colors.HexColor("#f8fafc")]),
        ("PADDING", (0, 0), (-1, -1), 4),
    ]))
    story.append(t_comp)
    story.append(Spacer(1, 10))

    # =========================================================================
    # SECTION 3: THE 4-PILLAR PRODUCT ECOSYSTEM
    # =========================================================================
    story.append(Paragraph("3. The 4-Pillar Product Ecosystem for TheHindu.Club", h1_style))
    story.append(Paragraph(
        "Instead of acting as a generic scraper, TheHindu.Club functions as an integrated **Daily Habit & Career Utility Engine**:",
        body_style
    ))

    story.append(Paragraph("A. Pillar 1: The 15-Minute Morning Synthesis (6:30 AM – 7:30 AM)", h2_style))
    story.append(Paragraph(
        "• <b>Transformative Fair Use:</b> Compliant with Section 52 of the Indian Copyright Act (Fair Dealing for educational critique).<br/>"
        "• <b>Syllabus Linking:</b> Direct mapping to UPSC Civil Services General Studies Papers (GS-1, 2, 3, 4) and State PSCs.<br/>"
        "• <b>Mains Framework:</b> Context summary, key vocabulary with mnemonics, Mains answer blueprint, and Prelims practice MCQs.",
        bullet_style
    ))

    story.append(Paragraph("B. Pillar 2: Clean Career Notification Radar (11:00 AM IST)", h2_style))
    story.append(Paragraph(
        "• <b>Structured Job Posts:</b> Daily digest covering 8–12 active vacancies across SSC, Banking, Railways, State PSC, Defence.<br/>"
        "• <b>Zero Rumors:</b> Gazette-verified details with clear eligibility, application fee, last date, and direct official PDF links.",
        bullet_style
    ))

    story.append(Paragraph("C. Pillar 3: Interactive Aspirant Utility Suite (100% Free & Client-Side)", h2_style))
    story.append(Paragraph(
        "• <b>Photo & Signature Resizer:</b> Official presets for SSC CGL, UPSC, IBPS. Compresses to exact 20–50 KB in-browser.<br/>"
        "• <b>SSC Typing Simulator:</b> Real 15-minute DEST interface with live keystrokes, net WPM, accuracy, and official error penalty.<br/>"
        "• <b>Age Eligibility Calculator:</b> Exact cut-off checker with category relaxations (OBC +3y, SC/ST +5y, PwBD +10y).",
        bullet_style
    ))

    story.append(Paragraph("D. Pillar 4: Viral Monthly Revision Magazines (PDF)", h2_style))
    story.append(Paragraph(
        "• <b>High-Yield Magazine:</b> Formatted, printable monthly compilation PDF released via Telegram (@thehindubackups).<br/>"
        "• <b>Organic Backlink Machine:</b> Forwarded across thousands of student study groups, driving permanent organic traffic.",
        bullet_style
    ))

    story.append(PageBreak())  # Clean break to Page 2

    # =========================================================================
    # SECTION 4: TECHNICAL ARCHITECTURE & AUTOMATION
    # =========================================================================
    story.append(Paragraph("4. Technical Architecture: Zero-Downtime Hostinger & Cloud Cron", h1_style))
    story.append(Paragraph(
        "The entire platform is engineered to run automatically 365 days a year without requiring a local machine to be open.",
        body_style
    ))

    tech_table_data = [
        [
            Paragraph("Component", table_hdr),
            Paragraph("Technology Stack", table_hdr),
            Paragraph("Operational Advantage", table_hdr),
        ],
        [
            Paragraph("<b>Web Hosting</b>", table_cell),
            Paragraph("Hostinger LiteSpeed Web Server", table_cell),
            Paragraph("TTFB < 200ms; native LiteSpeed Cache handles 50,000+ daily visits easily", table_cell),
        ],
        [
            Paragraph("<b>CMS Platform</b>", table_cell),
            Paragraph("WordPress (GeneratePress / Astra)", table_cell),
            Paragraph("100/100 Core Web Vitals, clean URL structures, native Rank Math SEO sitemaps", table_cell),
        ],
        [
            Paragraph("<b>Cloud Automation</b>", table_cell),
            Paragraph("GitHub Actions (Cloud Cron)", table_cell),
            Paragraph("Free, 100% cloud uptime, automated daily triggers at 7:00, 8:00 & 11:00 AM IST", table_cell),
        ],
        [
            Paragraph("<b>Publishing API</b>", table_cell),
            Paragraph("WordPress REST API + App Passwords", table_cell),
            Paragraph("No Google Cloud OAuth2 token expiration; permanent rock-solid authentication", table_cell),
        ],
        [
            Paragraph("<b>Content Engine</b>", table_cell),
            Paragraph("Gemini 2.0 Flash (Google AI Studio)", table_cell),
            Paragraph("High-speed synthesis of current affairs, editorial frameworks, and MCQ generation", table_cell),
        ],
        [
            Paragraph("<b>Broadcast Hub</b>", table_cell),
            Paragraph("Telegram Bot API (@thehindubackups)", table_cell),
            Paragraph("Instant multi-channel notifications to 10,000+ community members upon publishing", table_cell),
        ],
    ]
    t_tech = Table(tech_table_data, colWidths=[100, 150, 262])
    t_tech.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#0369a1")),
        ("ALIGN", (0, 0), (-1, -1), "LEFT"),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("GRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#cbd5e1")),
        ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, colors.HexColor("#f8fafc")]),
        ("PADDING", (0, 0), (-1, -1), 4),
    ]))
    story.append(t_tech)
    story.append(Spacer(1, 10))

    # Daily Publishing Schedule Callout
    sched_data = [
        [
            Paragraph("<b>⏰ AUTOMATED DAILY CLOUD PUBLISHING SCHEDULE (GITHUB ACTIONS)</b>", ParagraphStyle("SchH", fontName="Helvetica-Bold", fontSize=8.5, textColor=colors.HexColor("#0f172a"))),
            Paragraph("<b>TARGET AUDIENCE & MONETIZATION</b>", ParagraphStyle("SchH2", fontName="Helvetica-Bold", fontSize=8.5, textColor=colors.HexColor("#0f172a"))),
        ],
        [
            Paragraph("• <b>7:00 AM IST:</b> Daily Current Affairs Digest (scripts/daily_poster.py)<br/>"
                      "• <b>8:00 AM IST:</b> The Hindu Editorial Analysis (scripts/editorial_analyzer.py)", body_style),
            Paragraph("• UPSC CSE & SSC CGL students (Amazon books + AdSense)<br/>"
                      "• Civil Services Mains candidates (Testbook + Telegram CTAs)<br/>"
                      "• All job seekers (Testbook Mocks + Free Application Tools)", body_style),
        ]
    ]
    t_sched = Table(sched_data, colWidths=[256, 256])
    t_sched.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#f8fafc")),
        ("BOX", (0, 0), (-1, -1), 1, colors.HexColor("#cbd5e1")),
        ("PADDING", (0, 0), (-1, -1), 6),
    ]))
    story.append(t_sched)
    story.append(Spacer(1, 10))

    # =========================================================================
    # SECTION 5: MONETIZATION BLUEPRINT & FINANCIAL ROADMAP
    # =========================================================================
    story.append(Paragraph("5. Monetization Strategy & 12-Month Revenue Forecast", h1_style))
    story.append(Paragraph(
        "TheHindu.Club leverages a diversified 4-tier monetization model designed to maximize revenue without annoying users with intrusive ads:",
        body_style
    ))

    rev_streams = [
        [
            Paragraph("Stream", table_hdr),
            Paragraph("Partner / Platform", table_hdr),
            Paragraph("Payout Structure", table_hdr),
            Paragraph("Target Monthly Yield", table_hdr),
        ],
        [
            Paragraph("<b>1. Display Ads</b>", table_cell),
            Paragraph("Google AdSense / AdX", table_cell),
            Paragraph("₹80 – ₹150 CPM (Clean placement = High CTR)", table_cell),
            Paragraph("₹15,000 – ₹1,20,000+", table_cell),
        ],
        [
            Paragraph("<b>2. Test Prep CPA</b>", table_cell),
            Paragraph("Testbook Pass Pro Affiliate", table_cell),
            Paragraph("₹50 – ₹150 per paid pass conversion", table_cell),
            Paragraph("₹20,000 – ₹80,000", table_cell),
        ],
        [
            Paragraph("<b>3. Book Commerce</b>", table_cell),
            Paragraph("Amazon Associates India", table_cell),
            Paragraph("8% – 10% commission on reference books", table_cell),
            Paragraph("₹5,000 – ₹25,000", table_cell),
        ],
        [
            Paragraph("<b>4. Telegram Blasts</b>", table_cell),
            Paragraph("Direct Coaching Sponsors", table_cell),
            Paragraph("₹2,000 – ₹8,000 per sponsored broadcast", table_cell),
            Paragraph("₹15,000 – ₹50,000", table_cell),
        ],
    ]
    t_rev = Table(rev_streams, colWidths=[90, 130, 160, 132])
    t_rev.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#065f46")),
        ("ALIGN", (0, 0), (-1, -1), "LEFT"),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("GRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#cbd5e1")),
        ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, colors.HexColor("#f8fafc")]),
        ("PADDING", (0, 0), (-1, -1), 4),
    ]))
    story.append(t_rev)
    story.append(Spacer(1, 10))

    # 12-Month Financial Projections Table
    growth_data = [
        [
            Paragraph("Milestone", table_hdr),
            Paragraph("Daily Visits", table_hdr),
            Paragraph("Telegram Community", table_hdr),
            Paragraph("Key Operational Activities", table_hdr),
            Paragraph("Monthly Net Revenue", table_hdr),
        ],
        [
            Paragraph("<b>Month 1</b>", table_cell),
            Paragraph("500 – 1,000", table_cell),
            Paragraph("1,000+ members", table_cell),
            Paragraph("WordPress migration, launch 3 tools, 127 legacy posts monetization", table_cell),
            Paragraph("₹3,000 – ₹8,000", table_cell),
        ],
        [
            Paragraph("<b>Month 3</b>", table_cell),
            Paragraph("3,000 – 5,000", table_cell),
            Paragraph("4,000+ members", table_cell),
            Paragraph("First monthly PDF viral distribution, AdSense approval, Rank Math SEO", table_cell),
            Paragraph("₹25,000 – ₹50,000", table_cell),
        ],
        [
            Paragraph("<b>Month 6</b>", table_cell),
            Paragraph("8,000 – 15,000", table_cell),
            Paragraph("10,000+ members", table_cell),
            Paragraph("High rankings for photo resizer & age calculator keywords, direct leads", table_cell),
            Paragraph("₹60,000 – ₹1,20,000", table_cell),
        ],
        [
            Paragraph("<b>Month 12</b>", table_cell),
            Paragraph("25,000 – 50,000+", table_cell),
            Paragraph("30,000+ members", table_cell),
            Paragraph("Full-scale authority portal, coaching sponsorships, automated revenue", table_cell),
            Paragraph("<b>₹1,50,000 – ₹3,00,000+</b>", table_cell),
        ],
    ]
    t_growth = Table(growth_data, colWidths=[62, 75, 95, 170, 110])
    t_growth.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#0f172a")),
        ("ALIGN", (0, 0), (-1, -1), "LEFT"),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("GRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#cbd5e1")),
        ("ROWBACKGROUNDS", (0, 1), (-1, -1), [colors.white, colors.HexColor("#f8fafc")]),
        ("PADDING", (0, 0), (-1, -1), 4),
    ]))
    story.append(t_growth)
    story.append(Spacer(1, 10))

    # =========================================================================
    # SECTION 6: ZERO-DOWNTIME MIGRATION CHECKLIST
    # =========================================================================
    story.append(Paragraph("6. Safe Zero-Downtime Migration Checklist (Blogger → Hostinger)", h1_style))
    story.append(Paragraph(
        "• <b>Phase 1 (Safe Sandbox):</b> Install WordPress on Hostinger under a staging/temporary domain. Install GeneratePress or Astra + LiteSpeed Cache.<br/>"
        "• <b>Phase 2 (Content Import):</b> Export 127 posts from Blogger (Settings → Back up content XML) and import into WordPress in 60 seconds.<br/>"
        "• <b>Phase 3 (301 Permanent Redirects):</b> Install Blogger to WordPress Redirection plugin so all old Google links pass 100% SEO rank.<br/>"
        "• <b>Phase 4 (Automation Connect):</b> Generate 24-character Application Password in WordPress and test with python scripts/test_setup.py.<br/>"
        "• <b>Phase 5 (DNS Switch):</b> Point domain DNS (A-Record) to Hostinger server IP. Live site transitions seamlessly with zero downtime.",
        bullet_style
    ))
    story.append(Spacer(1, 8))

    # Closing Executive Signoff Box
    closing_data = [
        [
            Paragraph(
                "<b>🚀 THEHINDU.CLUB — EXECUTION READY</b><br/>"
                "All 10 automation scripts, 4 interactive tools, Google Stitch design documents, and GitHub Actions workflows are 100% built and validated. "
                "The project is fully prepared for immediate deployment to Hostinger WordPress and automated monetization.",
                ParagraphStyle("CloseText", fontName="Helvetica", fontSize=8, leading=11.5, textColor=colors.white)
            )
        ]
    ]
    t_close = Table(closing_data, colWidths=[512])
    t_close.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#0369a1")),
        ("PADDING", (0, 0), (-1, -1), 8),
    ]))
    story.append(t_close)

    # Build document
    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"✅ Comprehensive Masterplan PDF created at: {output_path}")

    # Cloudflare R2 Uploader Integration (Standing Rule)
    try:
        from r2_uploader import upload_pdf_to_r2
    except ImportError:
        try:
            from scripts.r2_uploader import upload_pdf_to_r2
        except ImportError:
            upload_pdf_to_r2 = None
    if upload_pdf_to_r2:
        upload_pdf_to_r2(output_path, destination_key=f"pdfs/{Path(output_path).name}")


if __name__ == "__main__":
    out_file = Path(__file__).resolve().parent.parent / "TheHinduClub_Project_Masterplan.pdf"
    create_masterplan_pdf(out_file)
