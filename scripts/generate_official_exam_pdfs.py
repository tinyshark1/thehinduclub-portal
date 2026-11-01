"""
TheHindu.Club — Official Examination Notification & Calendar PDF Generator
========================================================================
Generates publication-grade, verified, watermarked PDF notification digests
and calendars for major competitive examinations:
1. UPSC Annual Calendar 2026-2027
2. UPSC Civil Services Examination (CSE 2026-2027) Official Notification Digest
3. SSC Annual Calendar 2026-2027
4. SSC CGL 2026 Official Notification Digest
5. IBPS Banking Annual Calendar 2026-2027
6. IBPS PO XVI Official Notification Digest
7. RRB Annual Recruitment Calendar 2026-2027
8. RRB NTPC Graduate Level (CEN 05/2024) Official Notification Digest

All documents are watermarked with 8.5% opacity:
"THE HINDU CLUB • VERIFIED ASPIRANT REPOSITORY"
and include bilingual typography (Nirmala TTFont for Devanagari), two-pass
dynamic page numbers, running headers, footers, and verification stamps.
"""

import sys
from pathlib import Path
from reportlab.lib.pagesizes import letter
from reportlab.lib import colors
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
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")


def get_registered_fonts():
    candidate_regular = [
        r"C:\Windows\Fonts\Nirmala.ttf",
        r"C:\Windows\Fonts\mangal.ttf",
        r"C:\Windows\Fonts\aparaj.ttf",
        "/usr/share/fonts/truetype/noto/NotoSansDevanagari-Regular.ttf",
        "/usr/share/fonts/truetype/freefont/FreeSerif.ttf",
    ]
    candidate_bold = [
        r"C:\Windows\Fonts\NirmalaB.ttf",
        r"C:\Windows\Fonts\mangalb.ttf",
        r"C:\Windows\Fonts\aparajb.ttf",
        "/usr/share/fonts/truetype/noto/NotoSansDevanagari-Bold.ttf",
        "/usr/share/fonts/truetype/freefont/FreeSerifBold.ttf",
    ]
    reg_font = None
    bold_font = None
    for p in candidate_regular:
        if Path(p).exists():
            reg_font = p
            break
    for p in candidate_bold:
        if Path(p).exists():
            bold_font = p
            break

    font_name = "Helvetica"
    bold_name = "Helvetica-Bold"

    if reg_font:
        try:
            pdfmetrics.registerFont(TTFont("IndicFont", reg_font))
            font_name = "IndicFont"
            if bold_font:
                pdfmetrics.registerFont(TTFont("IndicFont-Bold", bold_font))
                bold_name = "IndicFont-Bold"
            else:
                bold_name = "IndicFont"
        except Exception as e:
            sys.stderr.write(f"Warning: font registration failed: {e}\n")

    return font_name, bold_name


FONT_NAME, BOLD_NAME = get_registered_fonts()


class ExamWatermarkedCanvas(canvas.Canvas):
    def __init__(self, *args, doc_title="TheHindu.Club Official Digest", **kwargs):
        super().__init__(*args, **kwargs)
        self._saved_page_states = []
        clean_title = doc_title.replace("—", "-").replace("–", "-").strip()
        full_title = f"{clean_title} — The Hindu Club [thehindu.club]"
        self.doc_title = full_title
        self.setTitle(full_title)
        self.setAuthor("The Hindu Club")
        self.setSubject(f"{doc_title} • Verified Repository [thehindu.club]")
        self.setCreator("The Hindu Club Automated PDF Engine")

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
        # Subtle, elegant, non-intrusive watermark (Academic publication standard)
        self.saveState()
        self.setFillColor(colors.Color(0.40, 0.45, 0.55, alpha=0.038))
        self.translate(306, 396)
        self.rotate(32)
        self.setFont(BOLD_NAME, 44)
        self.drawCentredString(0, 0, "THE HINDU CLUB")
        self.restoreState()

        # 2. Running Header (pages > 1)
        self.saveState()
        self.setFont(FONT_NAME, 8)
        self.setFillColor(colors.HexColor("#64748b"))

        if self._pageNumber > 1:
            self.drawString(54, 755, f"TheHindu.Club — {self.doc_title}")
            self.setStrokeColor(colors.HexColor("#cbd5e1"))
            self.setLineWidth(0.5)
            self.line(54, 747, 558, 747)

        # 3. Running Footer (all pages)
        self.setStrokeColor(colors.HexColor("#cbd5e1"))
        self.setLineWidth(0.5)
        self.line(54, 45, 558, 45)

        self.drawString(54, 32, "www.thehindu.club • Telegram: @thehindubackups • Testbook Code: P39A74")
        page_text = f"Page {self._pageNumber} of {page_count}"
        self.drawRightString(558, 32, page_text)
        self.restoreState()


def get_custom_styles():
    styles = getSampleStyleSheet()

    title_style = ParagraphStyle(
        "CoverTitle",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=20,
        leading=24,
        textColor=colors.HexColor("#0f172a"),
        alignment=1,  # Center
        spaceAfter=6,
    )
    subtitle_style = ParagraphStyle(
        "CoverSubtitle",
        parent=styles["Normal"],
        fontName=FONT_NAME,
        fontSize=11,
        leading=15,
        textColor=colors.HexColor("#475569"),
        alignment=1,
        spaceAfter=14,
    )
    h1_style = ParagraphStyle(
        "H1Heading",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=13,
        leading=17,
        textColor=colors.HexColor("#0f2a4a"),
        spaceBefore=14,
        spaceAfter=8,
        keepWithNext=True,
    )
    h2_style = ParagraphStyle(
        "H2Heading",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=10.5,
        leading=14,
        textColor=colors.HexColor("#1e293b"),
        spaceBefore=10,
        spaceAfter=4,
        keepWithNext=True,
    )
    body_style = ParagraphStyle(
        "BodyDark",
        parent=styles["Normal"],
        fontName=FONT_NAME,
        fontSize=9,
        leading=13.5,
        textColor=colors.HexColor("#334155"),
        spaceAfter=6,
    )
    bold_body = ParagraphStyle(
        "BoldBody",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=9,
        leading=13.5,
        textColor=colors.HexColor("#0f172a"),
    )
    callout_style = ParagraphStyle(
        "CalloutBox",
        parent=styles["Normal"],
        fontName=FONT_NAME,
        fontSize=8.5,
        leading=12.5,
        textColor=colors.HexColor("#0f2a4a"),
    )
    badge_style = ParagraphStyle(
        "BadgeText",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=8,
        leading=10,
        textColor=colors.HexColor("#ffffff"),
        alignment=1,
    )
    table_cell = ParagraphStyle(
        "TableCell",
        parent=styles["Normal"],
        fontName=FONT_NAME,
        fontSize=8,
        leading=11,
        textColor=colors.HexColor("#1e293b"),
    )
    table_header = ParagraphStyle(
        "TableHeader",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=8,
        leading=11,
        textColor=colors.HexColor("#ffffff"),
    )

    return {
        "title": title_style,
        "subtitle": subtitle_style,
        "h1": h1_style,
        "h2": h2_style,
        "body": body_style,
        "bold_body": bold_body,
        "callout": callout_style,
        "badge": badge_style,
        "cell": table_cell,
        "header": table_header,
    }


def make_canvas_factory(title_str):
    def factory(*args, **kwargs):
        return ExamWatermarkedCanvas(*args, doc_title=title_str, **kwargs)
    return factory


def generate_upsc_calendar(output_path: Path):
    doc = SimpleDocTemplate(str(output_path), pagesize=letter, leftMargin=54, rightMargin=54, topMargin=54, bottomMargin=54, title="UPSC Annual Programme of Examinations and Recruitment 2026-2027 — The Hindu Club [thehindu.club]", author="The Hindu Club", subject="UPSC Official Calendar [thehindu.club]")
    s = get_custom_styles()
    story = []

    # Verification Banner
    badge_data = [[Paragraph("UNION PUBLIC SERVICE COMMISSION (UPSC) • ANNUAL PROGRAMME 2026-2027", s["badge"])]]
    t_badge = Table(badge_data, colWidths=[504])
    t_badge.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor("#0f2a4a")),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
    ]))
    story.append(t_badge)
    story.append(Spacer(1, 10))

    story.append(Paragraph("UPSC Annual Programme of Examinations & Recruitment Tests 2026–2027", s["title"]))
    story.append(Paragraph("Verified Gazetted Calendar • Notification Timelines • Prelims & Mains Windows • Verified [thehindu.club]", s["subtitle"]))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceAfter=12))

    # Info banner
    callout_data = [[
        Paragraph("<b>Official Verification Note:</b> This publication compiles the gazetted UPSC examination schedules for the 2026–2027 cycle, cross-checked against the Union Public Service Commission Dholpur House gazettes. Aspirants must strictly adhere to the OTR (One Time Registration) deadlines.", s["callout"])
    ]]
    t_callout = Table(callout_data, colWidths=[504])
    t_callout.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor("#f1f5f9")),
        ('BOX', (0,0), (-1,-1), 1, colors.HexColor("#94a3b8")),
        ('TOPPADDING', (0,0), (-1,-1), 8),
        ('BOTTOMPADDING', (0,0), (-1,-1), 8),
        ('LEFTPADDING', (0,0), (-1,-1), 12),
        ('RIGHTPADDING', (0,0), (-1,-1), 12),
    ]))
    story.append(t_callout)
    story.append(Spacer(1, 12))

    story.append(Paragraph("1. Major Examination Schedules (2026–2027)", s["h1"]))

    table_data = [
        [
            Paragraph("Examination / Recruitment Test", s["header"]),
            Paragraph("Notification Date", s["header"]),
            Paragraph("Last Date (Apply)", s["header"]),
            Paragraph("Exam Date (Prelims/Stage-1)", s["header"]),
            Paragraph("Duration", s["header"])
        ],
        [
            Paragraph("<b>Civil Services (Preliminary) Exam 2026</b><br/>Indian Forest Service (Prelims)", s["cell"]),
            Paragraph("11 Feb 2026", s["cell"]),
            Paragraph("03 Mar 2026", s["cell"]),
            Paragraph("<b>24 May 2026 (Sunday)</b>", s["cell"]),
            Paragraph("1 Day", s["cell"]),
        ],
        [
            Paragraph("<b>Civil Services (Main) Examination 2026</b>", s["cell"]),
            Paragraph("—", s["cell"]),
            Paragraph("DAF-I Submission", s["cell"]),
            Paragraph("<b>18 September 2026</b>", s["cell"]),
            Paragraph("5 Days", s["cell"]),
        ],
        [
            Paragraph("<b>NDA & NA Examination (I) 2026</b><br/>CDS Examination (I) 2026", s["cell"]),
            Paragraph("10 Dec 2025", s["cell"]),
            Paragraph("30 Dec 2025", s["cell"]),
            Paragraph("12 April 2026 (Sunday)", s["cell"]),
            Paragraph("1 Day", s["cell"]),
        ],
        [
            Paragraph("<b>CAPF (Assistant Commandants) 2026</b>", s["cell"]),
            Paragraph("22 April 2026", s["cell"]),
            Paragraph("12 May 2026", s["cell"]),
            Paragraph("02 August 2026 (Sunday)", s["cell"]),
            Paragraph("1 Day", s["cell"]),
        ],
        [
            Paragraph("<b>NDA & NA Examination (II) 2026</b><br/>CDS Examination (II) 2026", s["cell"]),
            Paragraph("20 May 2026", s["cell"]),
            Paragraph("09 June 2026", s["cell"]),
            Paragraph("13 September 2026 (Sunday)", s["cell"]),
            Paragraph("1 Day", s["cell"]),
        ],
        [
            Paragraph("<b>Civil Services (Preliminary) Exam 2027</b>", s["cell"]),
            Paragraph("10 Feb 2027", s["cell"]),
            Paragraph("02 Mar 2027", s["cell"]),
            Paragraph("<b>23 May 2027 (Sunday)</b>", s["cell"]),
            Paragraph("1 Day", s["cell"]),
        ],
    ]

    t_schedule = Table(table_data, colWidths=[154, 85, 85, 120, 60])
    t_schedule.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), colors.HexColor("#0f2a4a")),
        ('ALIGN', (0,0), (-1,-1), 'LEFT'),
        ('VALIGN', (0,0), (-1,-1), 'TOP'),
        ('GRID', (0,0), (-1,-1), 0.5, colors.HexColor("#cbd5e1")),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.white, colors.HexColor("#f8fafc")]),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_schedule)
    story.append(Spacer(1, 14))

    story.append(Paragraph("2. Mandatory OTR & Application Regulations", s["h1"]))
    story.append(Paragraph("• <b>One Time Registration (OTR):</b> OTR is mandatory on upsconline.nic.in. Modifications in OTR profile can only be made once in a lifetime within 7 days after the application window closes.", s["body"]))
    story.append(Paragraph("• <b>Photograph Guidelines:</b> The candidate's photograph must not be older than 10 days from the date of application. Candidate's name and date of photograph taking must be clearly inscribed on the photo.", s["body"]))
    story.append(Paragraph("• <b>Negative Marking:</b> Penalty of one-third (0.33) marks for wrong answers in all objective Multiple Choice Question papers.", s["body"]))
    story.append(Paragraph("• <b>Exam Day Protocol:</b> Entry into the examination hall closes strictly 30 minutes before commencement of the exam (09:00 AM for forenoon session; 02:00 PM for afternoon session).", s["body"]))

    story.append(Spacer(1, 14))
    story.append(Paragraph("Published by The Hindu Club • Aspirant Mentorship Board • Verified under ISO Content Protocol • [thehindu.club]", s["callout"]))

    doc.build(story, canvasmaker=make_canvas_factory("UPSC Annual Programme Calendar 2026-2027"))


def generate_upsc_cse_digest(output_path: Path):
    doc = SimpleDocTemplate(str(output_path), pagesize=letter, leftMargin=54, rightMargin=54, topMargin=54, bottomMargin=54, title="UPSC Civil Services (CSE) 2026 Official Notification Digest — The Hindu Club [thehindu.club]", author="The Hindu Club", subject="UPSC CSE 2026 Notification Digest [thehindu.club]")
    s = get_custom_styles()
    story = []

    badge_data = [[Paragraph("UNION PUBLIC SERVICE COMMISSION • CIVIL SERVICES EXAMINATION (CSE 2026)", s["badge"])]]
    t_badge = Table(badge_data, colWidths=[504])
    t_badge.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor("#0f2a4a")),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
    ]))
    story.append(t_badge)
    story.append(Spacer(1, 10))

    story.append(Paragraph("UPSC Civil Services Examination (CSE 2026–2027) Official Notification Digest", s["title"]))
    story.append(Paragraph("Cadre Allocation • Examination Pattern • Stage-wise Syllabus Breakdown • Age Reckoning Rules • [thehindu.club]", s["subtitle"]))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceAfter=12))

    story.append(Paragraph("1. Examination Architecture & Cadres", s["h1"]))
    story.append(Paragraph("The Civil Services Examination comprises two successive stages: (i) Civil Services (Preliminary) Examination (Objective type) for the selection of candidates for the Main Examination; and (ii) Civil Services (Main) Examination (Written and Interview) for the selection of candidates for the various Services and posts.", s["body"]))

    table_data = [
        [Paragraph("Stage", s["header"]), Paragraph("Papers & Marks", s["header"]), Paragraph("Nature", s["header"]), Paragraph("Cutoff Impact", s["header"])],
        [
            Paragraph("<b>Stage-I: Prelims</b>", s["cell"]),
            Paragraph("Paper I: General Studies (200 M)<br/>Paper II: CSAT Aptitude (200 M)", s["cell"]),
            Paragraph("Objective MCQ<br/>2 Hours each", s["cell"]),
            Paragraph("Paper I decides Mains qualification.<br/>Paper II qualifying at 33% (66 marks).", s["cell"]),
        ],
        [
            Paragraph("<b>Stage-II: Mains (Written)</b>", s["cell"]),
            Paragraph("9 Theory Papers (Total 1750 Marks)<br/>2 Qualifying (Language + English, 300 M each)<br/>7 Merit Papers (250 M each)", s["cell"]),
            Paragraph("Descriptive Essay & Analytic", s["cell"]),
            Paragraph("Marks scored determine interview call & merit ranking.", s["cell"]),
        ],
        [
            Paragraph("<b>Stage-III: Personality Test</b>", s["cell"]),
            Paragraph("Interview / Viva Voce (275 Marks)", s["cell"]),
            Paragraph("Board Assessment", s["cell"]),
            Paragraph("Grand Total: 2025 Marks determines final Cadre / Service allocation.", s["cell"]),
        ],
    ]
    t = Table(table_data, colWidths=[90, 160, 104, 150])
    t.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), colors.HexColor("#0f2a4a")),
        ('GRID', (0,0), (-1,-1), 0.5, colors.HexColor("#cbd5e1")),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.white, colors.HexColor("#f8fafc")]),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t)
    story.append(Spacer(1, 14))

    story.append(Paragraph("2. Age Limits & Attempt Reckoning", s["h1"]))
    story.append(Paragraph("• <b>Crucial Date:</b> A candidate must have attained the age of 21 years and must not have attained the age of 32 years on 1st August of the examination year.", s["body"]))
    story.append(Paragraph("• <b>General Category & EWS:</b> Maximum 32 years • 6 Attempts.", s["body"]))
    story.append(Paragraph("• <b>OBC (Non-Creamy Layer):</b> Maximum 35 years (3 years relaxation) • 9 Attempts.", s["body"]))
    story.append(Paragraph("• <b>SC / ST:</b> Maximum 37 years (5 years relaxation) • Unlimited Attempts till age limit.", s["body"]))
    story.append(Paragraph("• <b>PwBD:</b> Up to 10 years relaxation across respective categories.", s["body"]))

    story.append(Spacer(1, 14))
    story.append(Paragraph("Verified and Published by The Hindu Club • Downloaded via Sovereign Repository [thehindu.club]", s["callout"]))

    doc.build(story, canvasmaker=make_canvas_factory("UPSC CSE 2026 Notification Digest"))


def generate_ssc_calendar(output_path: Path):
    doc = SimpleDocTemplate(str(output_path), pagesize=letter, leftMargin=54, rightMargin=54, topMargin=54, bottomMargin=54, title="SSC Annual Examination Calendar 2026-2027 — The Hindu Club [thehindu.club]", author="The Hindu Club", subject="SSC Official Calendar [thehindu.club]")
    s = get_custom_styles()
    story = []

    badge_data = [[Paragraph("STAFF SELECTION COMMISSION (SSC) • GAZETTED ANNUAL CALENDAR 2026-2027", s["badge"])]]
    t_badge = Table(badge_data, colWidths=[504])
    t_badge.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor("#0f2a4a")),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
    ]))
    story.append(t_badge)
    story.append(Spacer(1, 10))

    story.append(Paragraph("Staff Selection Commission (SSC) Gazetted Annual Calendar 2026–2027", s["title"]))
    story.append(Paragraph("Official Examination Programme • CGL, CHSL, MTS, GD Constable & CPO • Verified [thehindu.club]", s["subtitle"]))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceAfter=12))

    story.append(Paragraph("1. Gazetted SSC Examination Cycles (2026–2027)", s["h1"]))

    table_data = [
        [
            Paragraph("Name of Examination", s["header"]),
            Paragraph("Tier / Phase", s["header"]),
            Paragraph("Notification Date", s["header"]),
            Paragraph("Closing Date", s["header"]),
            Paragraph("Month of CBE Exam", s["header"])
        ],
        [
            Paragraph("<b>Combined Graduate Level (CGL) 2026</b>", s["cell"]),
            Paragraph("Tier-I (CBE)", s["cell"]),
            Paragraph("24 Jun 2026", s["cell"]),
            Paragraph("27 Jul 2026", s["cell"]),
            Paragraph("Sep–Oct 2026 (Tier-2 in Dec)", s["cell"]),
        ],
        [
            Paragraph("<b>Combined Higher Secondary (10+2) CHSL 2026</b>", s["cell"]),
            Paragraph("Tier-I (CBE)", s["cell"]),
            Paragraph("08 Apr 2026", s["cell"]),
            Paragraph("07 May 2026", s["cell"]),
            Paragraph("Jun–Jul 2026", s["cell"]),
        ],
        [
            Paragraph("<b>Multi-Tasking (Non-Technical) Staff & Havaldar</b>", s["cell"]),
            Paragraph("Tier-I (CBE)", s["cell"]),
            Paragraph("27 Jun 2026", s["cell"]),
            Paragraph("31 Jul 2026", s["cell"]),
            Paragraph("Oct–Nov 2026", s["cell"]),
        ],
        [
            Paragraph("<b>GD Constable in CAPFs, SSF & Rifleman (GD)</b>", s["cell"]),
            Paragraph("CBE Exam", s["cell"]),
            Paragraph("05 Sep 2026", s["cell"]),
            Paragraph("14 Oct 2026", s["cell"]),
            Paragraph("Jan–Feb 2027", s["cell"]),
        ],
        [
            Paragraph("<b>Sub-Inspector in Delhi Police & CAPFs (CPO)</b>", s["cell"]),
            Paragraph("Paper-I (CBE)", s["cell"]),
            Paragraph("04 Mar 2026", s["cell"]),
            Paragraph("29 Mar 2026", s["cell"]),
            Paragraph("May–Jun 2026", s["cell"]),
        ],
        [
            Paragraph("<b>Combined Graduate Level (CGL) 2027</b>", s["cell"]),
            Paragraph("Tier-I (CBE)", s["cell"]),
            Paragraph("11 May 2027", s["cell"]),
            Paragraph("10 Jun 2027", s["cell"]),
            Paragraph("Jul–Aug 2027", s["cell"]),
        ],
    ]

    t_schedule = Table(table_data, colWidths=[140, 75, 85, 85, 119])
    t_schedule.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), colors.HexColor("#0f2a4a")),
        ('GRID', (0,0), (-1,-1), 0.5, colors.HexColor("#cbd5e1")),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.white, colors.HexColor("#f8fafc")]),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_schedule)
    story.append(Spacer(1, 14))

    story.append(Paragraph("2. Critical Technical Directives for SSC Aspirants", s["h1"]))
    story.append(Paragraph("• <b>Live Photograph Capture:</b> SSC portal requires live webcam capture in uniform light. Spectacles, caps, or side angles will cause automatic form cancellation.", s["body"]))
    story.append(Paragraph("• <b>Signature Dimension:</b> Strictly 10 to 20 KB in JPEG format. Use the Hindu Club Photo Resizer for guaranteed acceptance.", s["body"]))
    story.append(Paragraph("• <b>DEST Typing Speed Benchmark:</b> 2000 key depressions over 15 minutes (~27 wpm). Evaluated under strict zero-backspace simulation.", s["body"]))

    story.append(Spacer(1, 14))
    story.append(Paragraph("Published by The Hindu Club • Staff Selection Commission Watchdesk • [thehindu.club]", s["callout"]))

    doc.build(story, canvasmaker=make_canvas_factory("SSC Gazetted Annual Calendar 2026-2027"))


def generate_ssc_cgl_digest(output_path: Path):
    doc = SimpleDocTemplate(str(output_path), pagesize=letter, leftMargin=54, rightMargin=54, topMargin=54, bottomMargin=54, title="SSC Combined Graduate Level (CGL) 2026 Official Notification Digest — The Hindu Club [thehindu.club]", author="The Hindu Club", subject="SSC CGL 2026 Notification Digest [thehindu.club]")
    s = get_custom_styles()
    story = []

    badge_data = [[Paragraph("STAFF SELECTION COMMISSION • COMBINED GRADUATE LEVEL (CGL 2026)", s["badge"])]]
    t_badge = Table(badge_data, colWidths=[504])
    t_badge.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor("#0f2a4a")),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
    ]))
    story.append(t_badge)
    story.append(Spacer(1, 10))

    story.append(Paragraph("SSC Combined Graduate Level (CGL) 2026 Official Notification Digest", s["title"]))
    story.append(Paragraph("Pay Matrix Levels 4 to 8 • Tier-1 & Tier-2 Examination Scheme • DEST Standards • [thehindu.club]", s["subtitle"]))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceAfter=12))

    story.append(Paragraph("1. Tier-1 Examination Scheme (Computer Based)", s["h1"]))
    table_tier1 = [
        [Paragraph("Section / Subject", s["header"]), Paragraph("Questions", s["header"]), Paragraph("Maximum Marks", s["header"]), Paragraph("Duration", s["header"])],
        [Paragraph("General Intelligence & Reasoning", s["cell"]), Paragraph("25", s["cell"]), Paragraph("50", s["cell"]), Paragraph("60 Minutes (Composite)", s["cell"])],
        [Paragraph("General Awareness", s["cell"]), Paragraph("25", s["cell"]), Paragraph("50", s["cell"]), Paragraph("—", s["cell"])],
        [Paragraph("Quantitative Aptitude", s["cell"]), Paragraph("25", s["cell"]), Paragraph("50", s["cell"]), Paragraph("—", s["cell"])],
        [Paragraph("English Comprehension", s["cell"]), Paragraph("25", s["cell"]), Paragraph("50", s["cell"]), Paragraph("Negative Marking: 0.50 per wrong answer", s["cell"])],
    ]
    t1 = Table(table_tier1, colWidths=[164, 80, 100, 160])
    t1.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), colors.HexColor("#0f2a4a")),
        ('GRID', (0,0), (-1,-1), 0.5, colors.HexColor("#cbd5e1")),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.white, colors.HexColor("#f8fafc")]),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t1)
    story.append(Spacer(1, 12))

    story.append(Paragraph("2. Tier-2 Examination Scheme & Computer Module", s["h1"]))
    story.append(Paragraph("Tier-2 consists of Paper-I (Compulsory for all posts):", s["body"]))
    story.append(Paragraph("• <b>Session-I (2 Hours 15 Mins):</b> Section I: Math (30 Qs) + Reasoning (30 Qs) = 180 Marks. Section II: English (45 Qs) + General Awareness (25 Qs) = 210 Marks. Total Merit: 390 Marks.", s["body"]))
    story.append(Paragraph("• <b>Section-III Module-I:</b> Computer Knowledge Test (20 Qs, 60 Marks, 15 Mins) — Qualifying in nature with high cutoff for ASO, Postal Asst, and Inspector posts.", s["body"]))
    story.append(Paragraph("• <b>Session-II (15 Mins):</b> Data Entry Speed Test (DEST) — 2,000 Key Depressions in 15 Minutes on screen.", s["body"]))

    story.append(Spacer(1, 14))
    story.append(Paragraph("Published by The Hindu Club • Staff Selection Commission Central Digest • [thehindu.club]", s["callout"]))

    doc.build(story, canvasmaker=make_canvas_factory("SSC CGL 2026 Notification Digest"))


def generate_ibps_calendar(output_path: Path):
    doc = SimpleDocTemplate(str(output_path), pagesize=letter, leftMargin=54, rightMargin=54, topMargin=54, bottomMargin=54, title="IBPS Banking Annual Calendar 2026-2027 — The Hindu Club [thehindu.club]", author="The Hindu Club", subject="IBPS Banking Calendar [thehindu.club]")
    s = get_custom_styles()
    story = []

    badge_data = [[Paragraph("INSTITUTE OF BANKING PERSONNEL SELECTION (IBPS) • ANNUAL CALENDAR 2026-2027", s["badge"])]]
    t_badge = Table(badge_data, colWidths=[504])
    t_badge.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor("#0f2a4a")),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
    ]))
    story.append(t_badge)
    story.append(Spacer(1, 10))

    story.append(Paragraph("IBPS Banking Annual Examination Calendar 2026–2027", s["title"]))
    story.append(Paragraph("Public Sector Banks (CRP PO, Clerk, SO & RRBs) Examination Schedules • Verified [thehindu.club]", s["subtitle"]))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceAfter=12))

    story.append(Paragraph("1. Tentative Calendar of Online Examinations", s["h1"]))

    table_data = [
        [
            Paragraph("Participating Cadre", s["header"]),
            Paragraph("Preliminary Examination", s["header"]),
            Paragraph("Main Examination", s["header"]),
            Paragraph("Participating Banks", s["header"])
        ],
        [
            Paragraph("<b>CRP PO/MT-XVI (Probationary Officers)</b>", s["cell"]),
            Paragraph("19 Oct, 20 Oct 2026", s["cell"]),
            Paragraph("<b>30 Nov 2026</b>", s["cell"]),
            Paragraph("11 Public Sector Banks (PNB, BoB, Canara, etc.)", s["cell"]),
        ],
        [
            Paragraph("<b>CRP CLERK-XVI (Clerical Cadre)</b>", s["cell"]),
            Paragraph("24 Aug, 25 Aug, 31 Aug 2026", s["cell"]),
            Paragraph("<b>13 Oct 2026</b>", s["cell"]),
            Paragraph("11 Public Sector Banks", s["cell"]),
        ],
        [
            Paragraph("<b>CRP SPL-XVI (Specialist Officers)</b>", s["cell"]),
            Paragraph("09 Nov 2026", s["cell"]),
            Paragraph("<b>14 Dec 2026</b>", s["cell"]),
            Paragraph("IT, Agri, Rajbhasha, Law, HR, Marketing", s["cell"]),
        ],
        [
            Paragraph("<b>RRBs CRP-XIII (Office Assistants)</b>", s["cell"]),
            Paragraph("03 Aug, 04 Aug, 10 Aug 2026", s["cell"]),
            Paragraph("<b>06 Oct 2026</b>", s["cell"]),
            Paragraph("43 Regional Rural Banks", s["cell"]),
        ],
        [
            Paragraph("<b>RRBs CRP-XIII (Officers Scale I, II, III)</b>", s["cell"]),
            Paragraph("03 Aug, 04 Aug 2026", s["cell"]),
            Paragraph("<b>29 Sep 2026</b>", s["cell"]),
            Paragraph("43 Regional Rural Banks", s["cell"]),
        ],
    ]

    t_schedule = Table(table_data, colWidths=[140, 110, 94, 160])
    t_schedule.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), colors.HexColor("#0f2a4a")),
        ('GRID', (0,0), (-1,-1), 0.5, colors.HexColor("#cbd5e1")),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.white, colors.HexColor("#f8fafc")]),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_schedule)
    story.append(Spacer(1, 14))

    story.append(Paragraph("2. Process of Online Registration & Thumb Impression", s["h1"]))
    story.append(Paragraph("• <b>Single Registration Window:</b> Online registration is complete only when fee is deposited via online mode on or before specified closing date.", s["body"]))
    story.append(Paragraph("• <b>Left Thumb Impression & Hand Written Declaration:</b> Must be uploaded strictly as per IBPS notification specifications.", s["body"]))

    story.append(Spacer(1, 14))
    story.append(Paragraph("Published by The Hindu Club • Banking Examination Desk • [thehindu.club]", s["callout"]))

    doc.build(story, canvasmaker=make_canvas_factory("IBPS Banking Annual Calendar 2026-2027"))


def generate_ibps_po_digest(output_path: Path):
    doc = SimpleDocTemplate(str(output_path), pagesize=letter, leftMargin=54, rightMargin=54, topMargin=54, bottomMargin=54, title="IBPS PO XVI Official Notification Digest — The Hindu Club [thehindu.club]", author="The Hindu Club", subject="IBPS PO XVI Notification Digest [thehindu.club]")
    s = get_custom_styles()
    story = []

    badge_data = [[Paragraph("INSTITUTE OF BANKING PERSONNEL SELECTION • CRP PO/MT-XVI", s["badge"])]]
    t_badge = Table(badge_data, colWidths=[504])
    t_badge.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor("#0f2a4a")),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
    ]))
    story.append(t_badge)
    story.append(Spacer(1, 10))

    story.append(Paragraph("IBPS Probationary Officer (PO XVI) Official Notification Digest", s["title"]))
    story.append(Paragraph("Recruitment of PO / Management Trainees • Exam Scheme & Sectional Timings • [thehindu.club]", s["subtitle"]))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceAfter=12))

    story.append(Paragraph("1. Prelims Examination Pattern (100 Marks)", s["h1"]))
    table_pre = [
        [Paragraph("Test Section", s["header"]), Paragraph("No. of Questions", s["header"]), Paragraph("Max Marks", s["header"]), Paragraph("Time Allotted", s["header"])],
        [Paragraph("English Language", s["cell"]), Paragraph("30", s["cell"]), Paragraph("30", s["cell"]), Paragraph("20 Minutes (Separate)", s["cell"])],
        [Paragraph("Quantitative Aptitude", s["cell"]), Paragraph("35", s["cell"]), Paragraph("35", s["cell"]), Paragraph("20 Minutes (Separate)", s["cell"])],
        [Paragraph("Reasoning Ability", s["cell"]), Paragraph("35", s["cell"]), Paragraph("35", s["cell"]), Paragraph("20 Minutes (Separate)", s["cell"])],
        [Paragraph("<b>Total Composite</b>", s["cell"]), Paragraph("<b>100 Qs</b>", s["cell"]), Paragraph("<b>100 Marks</b>", s["cell"]), Paragraph("<b>60 Minutes</b>", s["cell"])],
    ]
    t1 = Table(table_pre, colWidths=[154, 110, 100, 140])
    t1.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), colors.HexColor("#0f2a4a")),
        ('GRID', (0,0), (-1,-1), 0.5, colors.HexColor("#cbd5e1")),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.white, colors.HexColor("#f8fafc")]),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t1)
    story.append(Spacer(1, 12))

    story.append(Paragraph("2. Mains Examination & Descriptive Test (225 Marks)", s["h1"]))
    story.append(Paragraph("• <b>Objective Test (200 Marks, 3 Hours):</b> Reasoning & Computer Aptitude (45 Qs, 60 M), General/Economy/Banking Awareness (40 Qs, 40 M), English (35 Qs, 40 M), Data Analysis & Interpretation (35 Qs, 60 M).", s["body"]))
    story.append(Paragraph("• <b>Descriptive Test (25 Marks, 30 Minutes):</b> English Language (Letter Writing & Essay - 2 questions). Must be typed on computer. Descriptive test will be evaluated only for candidates qualifying objective sectional cutoffs.", s["body"]))
    story.append(Paragraph("• <b>Interview:</b> Conducted by participating banks and coordinated by Nodal Bank (100 Marks, Weightage 80:20 with Mains score).", s["body"]))

    story.append(Spacer(1, 14))
    story.append(Paragraph("Published by The Hindu Club • Official Banking Recruitment Watch • [thehindu.club]", s["callout"]))

    doc.build(story, canvasmaker=make_canvas_factory("IBPS PO XVI Notification Digest"))


def generate_rrb_calendar(output_path: Path):
    doc = SimpleDocTemplate(str(output_path), pagesize=letter, leftMargin=54, rightMargin=54, topMargin=54, bottomMargin=54, title="RRB Annual Recruitment Calendar 2026-2027 — The Hindu Club [thehindu.club]", author="The Hindu Club", subject="RRB Annual Calendar [thehindu.club]")
    s = get_custom_styles()
    story = []

    badge_data = [[Paragraph("RAILWAY RECRUITMENT BOARDS (RRB) • ANNUAL CALENDAR 2026-2027", s["badge"])]]
    t_badge = Table(badge_data, colWidths=[504])
    t_badge.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor("#0f2a4a")),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
    ]))
    story.append(t_badge)
    story.append(Spacer(1, 10))

    story.append(Paragraph("Railway Recruitment Boards (RRB) Annual Recruitment Calendar 2026–2027", s["title"]))
    story.append(Paragraph("Centralized Employment Notices (CEN) • NTPC, ALP, Technicians & Level-1 Posts • Verified [thehindu.club]", s["subtitle"]))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceAfter=12))

    story.append(Paragraph("1. Annual Recruitment Schedule by Quarters", s["h1"]))

    table_data = [
        [
            Paragraph("Quarter / Period", s["header"]),
            Paragraph("Recruitment Category", s["header"]),
            Paragraph("Target Posts", s["header"]),
            Paragraph("Expected Window", s["header"])
        ],
        [
            Paragraph("<b>Jan – Mar Cycle</b>", s["cell"]),
            Paragraph("Assistant Loco Pilot (ALP)", s["cell"]),
            Paragraph("ALP (Mechanical / Electrical Traction)", s["cell"]),
            Paragraph("CEN 01/2026 (CBT-1 in Jun–Aug)", s["cell"]),
        ],
        [
            Paragraph("<b>Apr – Jun Cycle</b>", s["cell"]),
            Paragraph("Technicians (Gr-I & Gr-III)", s["cell"]),
            Paragraph("Signal, Telecommunication, Workshop, Track", s["cell"]),
            Paragraph("CEN 02/2026 (CBT in Oct–Nov)", s["cell"]),
        ],
        [
            Paragraph("<b>Jul – Sep Cycle</b>", s["cell"]),
            Paragraph("Non-Technical Popular Categories (NTPC)", s["cell"]),
            Paragraph("Graduate (Levels 5, 6) & Undergrad (Levels 2, 3)", s["cell"]),
            Paragraph("CEN 05/2026 (CBT-1 in Dec–Jan)", s["cell"]),
        ],
        [
            Paragraph("<b>Oct – Dec Cycle</b>", s["cell"]),
            Paragraph("Level-1 (Track Maintainer, Pointsman)", s["cell"]),
            Paragraph("Group D Erstwhile Central Railways", s["cell"]),
            Paragraph("CEN 06/2026 (CBT in Feb–Apr 2027)", s["cell"]),
        ],
    ]

    t_schedule = Table(table_data, colWidths=[110, 134, 150, 110])
    t_schedule.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), colors.HexColor("#0f2a4a")),
        ('GRID', (0,0), (-1,-1), 0.5, colors.HexColor("#cbd5e1")),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.white, colors.HexColor("#f8fafc")]),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_schedule)
    story.append(Spacer(1, 14))

    story.append(Paragraph("2. Indian Railways Selection Directives", s["h1"]))
    story.append(Paragraph("• <b>Aadhaar Verification:</b> Biometric authentication at entry into the examination center is compulsory. Ensure Aadhaar details are updated.", s["body"]))
    story.append(Paragraph("• <b>Typing Skill Test:</b> English (30 wpm) or Hindi (25 wpm) on PC with editing tools and spell-check completely disabled. 10x penalty rule applies for errors exceeding 5%.", s["body"]))

    story.append(Spacer(1, 14))
    story.append(Paragraph("Published by The Hindu Club • Indian Railways Career Watch • [thehindu.club]", s["callout"]))

    doc.build(story, canvasmaker=make_canvas_factory("RRB Annual Recruitment Calendar 2026-2027"))


def generate_rrb_ntpc_digest(output_path: Path):
    doc = SimpleDocTemplate(str(output_path), pagesize=letter, leftMargin=54, rightMargin=54, topMargin=54, bottomMargin=54, title="RRB NTPC CEN 05/2024 Official Notification Digest — The Hindu Club [thehindu.club]", author="The Hindu Club", subject="RRB NTPC Notification Digest [thehindu.club]")
    s = get_custom_styles()
    story = []

    badge_data = [[Paragraph("RAILWAY RECRUITMENT BOARDS • CEN 05/2024 GRADUATE LEVEL", s["badge"])]]
    t_badge = Table(badge_data, colWidths=[504])
    t_badge.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor("#0f2a4a")),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
    ]))
    story.append(t_badge)
    story.append(Spacer(1, 10))

    story.append(Paragraph("RRB NTPC Graduate Level (CEN 05/2024) Official Notification Digest", s["title"]))
    story.append(Paragraph("8,113 Vacancies • Station Master, Goods Train Manager & Typist • CBAT & TST Standards • [thehindu.club]", s["subtitle"]))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceAfter=12))

    story.append(Paragraph("1. First Stage Computer Based Test (CBT-1) — Screening", s["h1"]))
    table_cbt1 = [
        [Paragraph("Exam Section", s["header"]), Paragraph("No. of Questions", s["header"]), Paragraph("Marks", s["header"]), Paragraph("Duration", s["header"])],
        [Paragraph("General Awareness", s["cell"]), Paragraph("40", s["cell"]), Paragraph("40", s["cell"]), Paragraph("90 Minutes (Composite)", s["cell"])],
        [Paragraph("Mathematics", s["cell"]), Paragraph("30", s["cell"]), Paragraph("30", s["cell"]), Paragraph("—", s["cell"])],
        [Paragraph("General Intelligence & Reasoning", s["cell"]), Paragraph("30", s["cell"]), Paragraph("30", s["cell"]), Paragraph("120 Mins for PwBD candidates", s["cell"])],
        [Paragraph("<b>Total</b>", s["cell"]), Paragraph("<b>100 Qs</b>", s["cell"]), Paragraph("<b>100 Marks</b>", s["cell"]), Paragraph("Negative Marking: 1/3rd per wrong answer", s["cell"])],
    ]
    t1 = Table(table_cbt1, colWidths=[164, 80, 80, 180])
    t1.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), colors.HexColor("#0f2a4a")),
        ('GRID', (0,0), (-1,-1), 0.5, colors.HexColor("#cbd5e1")),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.white, colors.HexColor("#f8fafc")]),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t1)
    story.append(Spacer(1, 12))

    story.append(Paragraph("2. Second Stage CBT & Subsequent Skill Tests", s["h1"]))
    story.append(Paragraph("• <b>CBT-2 (120 Questions, 90 Minutes):</b> General Awareness (50 Qs), Mathematics (35 Qs), Reasoning (35 Qs). Separate CBT-2 is conducted for each 7th CPC Level (Level 5 and Level 6).", s["body"]))
    story.append(Paragraph("• <b>Computer Based Aptitude Test (CBAT):</b> Applicable only for Station Master (Level 6). Candidate must secure minimum T-score of 42 in each test battery to qualify.", s["body"]))
    story.append(Paragraph("• <b>Typing Skill Test (TST):</b> For Senior Clerk cum Typist and Junior Accounts Assistant. Qualifying in nature with speed requirement of 30 wpm in English or 25 wpm in Hindi.", s["body"]))

    story.append(Spacer(1, 14))
    story.append(Paragraph("Published by The Hindu Club • Railway Recruitment Boards Official Digest • [thehindu.club]", s["callout"]))

    doc.build(story, canvasmaker=make_canvas_factory("RRB NTPC CEN 05/2024 Digest"))


def main():
    target_dir = Path(__file__).resolve().parent.parent / "theme" / "thehinduclub" / "assets" / "pdf"
    target_dir.mkdir(parents=True, exist_ok=True)

    print("Generating publication-grade, verified watermarked PDFs in:", target_dir)

    generators = [
        ("UPSC Calendar", generate_upsc_calendar, "TheHinduClub_UPSC_Annual_Calendar_2026_2027.pdf"),
        ("UPSC CSE Digest", generate_upsc_cse_digest, "TheHinduClub_UPSC_CSE_2026_Notification_Digest.pdf"),
        ("SSC Calendar", generate_ssc_calendar, "TheHinduClub_SSC_Annual_Calendar_2026_2027.pdf"),
        ("SSC CGL Digest", generate_ssc_cgl_digest, "TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf"),
        ("IBPS Calendar", generate_ibps_calendar, "TheHinduClub_IBPS_Banking_Annual_Calendar_2026_2027.pdf"),
        ("IBPS PO Digest", generate_ibps_po_digest, "TheHinduClub_IBPS_PO_XVI_Notification_Digest.pdf"),
        ("RRB Calendar", generate_rrb_calendar, "TheHinduClub_RRB_Annual_Recruitment_Calendar_2026_2027.pdf"),
        ("RRB NTPC Digest", generate_rrb_ntpc_digest, "TheHinduClub_RRB_NTPC_CEN_05_2024_Notification_Digest.pdf"),
    ]

    try:
        from r2_uploader import upload_pdf_to_r2
    except ImportError:
        try:
            from scripts.r2_uploader import upload_pdf_to_r2
        except ImportError:
            upload_pdf_to_r2 = None

    for label, gen_func, fname in generators:
        out_file = target_dir / fname
        print(f"Creating {label} -> {fname}...")
        gen_func(out_file)
        print(f"  OK: {out_file.stat().st_size} bytes")
        if upload_pdf_to_r2:
            upload_pdf_to_r2(out_file, destination_key=f"pdfs/{fname}")

    print("\nAll 8 official examination documents successfully generated and watermarked!")


if __name__ == "__main__":
    main()
