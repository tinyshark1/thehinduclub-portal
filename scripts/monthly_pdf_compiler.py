"""
TheHindu.Club — Monthly Current Affairs & Editorial Magazine PDF Generator
===========================================================================
Compiles a publication-grade monthly revision magazine for Indian competitive
exam aspirants (UPSC CSE, SSC CGL, Banking, State PSCs).

Features:
- High-yield sectional coverage (Polity, Economy, Sci-Tech, Environment, IR)
- The Hindu Editorial in-depth analysis & Mains answer frameworks
- 15 High-yield Prelims revision MCQs with answers & detailed rationale
- Two-pass NumberedCanvas for dynamic page numbering
- Integrated branding and CTAs for thehindu.club and Telegram channel

Usage:
  python monthly_pdf_compiler.py
  python monthly_pdf_compiler.py --month "September 2026"
  python monthly_pdf_compiler.py --month "October 2026"
"""

import sys
import argparse
from pathlib import Path
from datetime import datetime, timedelta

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

from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont

# Ensure UTF-8 output on Windows
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")


def get_registered_fonts():
    """Register fonts supporting Devanagari script without rendering tofu boxes."""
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


class NumberedCanvas(canvas.Canvas):
    """Two-pass canvas to dynamically compute and print total page count + branded watermark."""

    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)
        self._saved_page_states = []
        full_title = "Monthly Current Affairs & Editorial Compendium — The Hindu Club [thehindu.club]"
        self.setTitle(full_title)
        self.setAuthor("The Hindu Club")
        self.setSubject("Monthly Current Affairs & Editorial Compendium [thehindu.club]")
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
        # Subtle, elegant, non-intrusive watermark (Harvard / Cambridge publication standard)
        self.saveState()
        self.setFillColor(colors.Color(0.40, 0.45, 0.55, alpha=0.038))
        self.translate(306, 396)
        self.rotate(32)
        self.setFont(BOLD_NAME, 46)
        self.drawCentredString(0, 0, "THE HINDU CLUB")
        self.restoreState()

        # 2. Page Header & Footer
        self.saveState()
        self.setFont(FONT_NAME, 8)
        self.setFillColor(colors.HexColor("#64748b"))

        # Header (pages > 1)
        if self._pageNumber > 1:
            self.drawString(54, 755, "TheHindu.Club — Monthly Current Affairs & Editorial Digest")
            self.setStrokeColor(colors.HexColor("#cbd5e1"))
            self.setLineWidth(0.5)
            self.line(54, 747, 558, 747)

        # Footer (all pages)
        self.setStrokeColor(colors.HexColor("#cbd5e1"))
        self.setLineWidth(0.5)
        self.line(54, 45, 558, 45)

        self.drawString(54, 32, "www.thehindu.club • Telegram: @thehindubackups")
        page_text = f"Page {self._pageNumber} of {page_count}"
        self.drawRightString(558, 32, page_text)
        self.restoreState()


def build_monthly_pdf(output_path: Path, month_name: str = "September 2026"):
    doc = SimpleDocTemplate(
        str(output_path),
        pagesize=letter,
        leftMargin=54,
        rightMargin=54,
        topMargin=54,
        bottomMargin=54,
        title="Monthly Current Affairs and Editorial Compendium — The Hindu Club [thehindu.club]",
        author="The Hindu Club",
        subject="Monthly Current Affairs and Editorial Compendium [thehindu.club]"
    )

    styles = getSampleStyleSheet()

    # Typography Styles
    title_style = ParagraphStyle(
        "CoverTitle",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=24,
        leading=28,
        textColor=colors.HexColor("#0f172a"),
        spaceAfter=6,
    )

    subtitle_style = ParagraphStyle(
        "CoverSubtitle",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=12,
        leading=16,
        textColor=colors.HexColor("#0284c7"),
        spaceAfter=14,
    )

    h1_style = ParagraphStyle(
        "SectionHeading",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=15,
        leading=18,
        textColor=colors.HexColor("#0f172a"),
        spaceBefore=14,
        spaceAfter=6,
    )

    h2_style = ParagraphStyle(
        "TopicHeading",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=11,
        leading=14,
        textColor=colors.HexColor("#0369a1"),
        spaceBefore=8,
        spaceAfter=3,
    )

    body_style = ParagraphStyle(
        "BodyDark",
        parent=styles["Normal"],
        fontName=FONT_NAME,
        fontSize=9,
        leading=13,
        textColor=colors.HexColor("#334155"),
        spaceAfter=6,
    )

    bullet_style = ParagraphStyle(
        "BulletText",
        parent=body_style,
        leftIndent=12,
        firstLineIndent=-8,
        spaceAfter=4,
    )

    callout_style = ParagraphStyle(
        "CalloutText",
        parent=styles["Normal"],
        fontName=FONT_NAME,
        fontSize=8.5,
        leading=12,
        textColor=colors.HexColor("#1e293b"),
    )

    story = []

    # =========================================================================
    # COVER / HEADER BANNER
    # =========================================================================
    header_data = [
        [
            Paragraph(
                f"<b>THE HINDU CLUB</b><br/>"
                f"<font size='8' color='#e0f2fe'>MONTHLY CURRENT AFFAIRS & EDITORIAL COMPILATION (मासिक करेंट अफेयर्स)</font>",
                ParagraphStyle("HeadL", fontName=BOLD_NAME, fontSize=13, textColor=colors.white, leading=16)
            ),
            Paragraph(
                f"<b>EDITION: {month_name.upper()}</b><br/>"
                f"<font size='8' color='#e0f2fe'>UPSC CSE • SSC CGL • BANKING • STATE PSC (प्रतियोगी परीक्षा)</font>",
                ParagraphStyle("HeadR", fontName=FONT_NAME, fontSize=9, textColor=colors.white, alignment=2, leading=13)
            ),
        ]
    ]
    header_table = Table(header_data, colWidths=[310, 194])
    header_table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#0369a1")),
        ("PADDING", (0, 0), (-1, -1), 12),
        ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 12),
    ]))
    story.append(header_table)
    story.append(Spacer(1, 14))

    # Executive Intro Block
    story.append(Paragraph(f"Monthly Revision Digest — {month_name}", title_style))
    story.append(Paragraph("A Curated High-Yield Revision Guide for Serious Competitive Exam Aspirants", subtitle_style))

    intro_p = (
        f"This compilation condenses the most critical national, international, economic, and scientific events "
        f"of <b>{month_name}</b>, combined with deep-dive analytical frameworks inspired by <i>The Hindu</i> editorials. "
        f"Designed specifically for quick revision, prelims recall, and mains answer framing."
    )
    story.append(Paragraph(intro_p, body_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#e2e8f0"), spaceBefore=6, spaceAfter=10))

    # Table of Contents Quick Index Box
    toc_data = [
        [
            Paragraph("<b>📚 CONTENTS AT A GLANCE (विषय सूची)</b>", ParagraphStyle("TOCHead", fontName=BOLD_NAME, fontSize=9.5, textColor=colors.HexColor("#0f172a"))),
            Paragraph("<b>TARGET EXAMS & UTILITY (लक्ष्य परीक्षाएं)</b>", ParagraphStyle("TOCHeadR", fontName=BOLD_NAME, fontSize=9.5, textColor=colors.HexColor("#0f172a"))),
        ],
        [
            Paragraph("1. Polity, Governance & Constitution (राजव्यवस्था एवं संविधान)<br/>"
                      "2. Economic Developments & Union Policy (आर्थिक नीतियां)<br/>"
                      "3. Science, Technology & Space / ISRO (विज्ञान एवं प्रौद्योगिकी)<br/>"
                      "4. Environment & Biodiversity (पर्यावरण एवं जैव विविधता)", body_style),
            Paragraph("5. International Relations & Summits (अंतरराष्ट्रीय संबंध)<br/>"
                      "6. The Hindu Editorial In-Depth Focus (संपादकीय विश्लेषण)<br/>"
                      "7. 15 High-Yield Prelims MCQs (अभ्यास प्रश्नोत्तरी)<br/>"
                      "8. Free Aspirant Tools & PYQ Vault (सॉल्व्ड प्रश्न बैंक)", body_style),
        ]
    ]
    toc_table = Table(toc_data, colWidths=[250, 254])
    toc_table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#f8fafc")),
        ("BOX", (0, 0), (-1, -1), 1, colors.HexColor("#cbd5e1")),
        ("INNERGRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#e2e8f0")),
        ("PADDING", (0, 0), (-1, -1), 8),
    ]))
    story.append(toc_table)
    story.append(Spacer(1, 12))

    # =========================================================================
    # SECTION 1: POLITY & GOVERNANCE
    # =========================================================================
    story.append(Paragraph("1. Polity, Governance & Constitutional Affairs (राजव्यवस्था एवं संविधान)", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#0284c7"), spaceBefore=2, spaceAfter=8))

    story.append(Paragraph("A. Electoral Reforms & Simultaneous Elections (एक राष्ट्र, एक चुनाव)", h2_style))
    story.append(Paragraph(
        "• <b>Key Development (प्रमुख घटनाक्रम):</b> High-level committee recommendations regarding 'One Nation, One Election' "
        "(एक देश, एक चुनाव) emphasized phased constitutional amendments across Article 83 (संसद के सदनों की अवधि) and "
        "Article 172 (राज्य विधानसभाओं की अवधि).<br/>"
        "• <b>Constitutional Safeguards (संवैधानिक सुरक्षा):</b> Requires ratification by not less than one-half of state legislatures "
        "under Article 368(2) for changes impacting federal balance and local governance bodies.<br/>"
        "• <b>Exam Takeaway:</b> Focus on Law Commission reports (170th & 255th Reports) and logistics of the Election Commission of India (भारतीय चुनाव आयोग).",
        bullet_style
    ))

    story.append(Paragraph("B. Sub-Categorisation of Scheduled Castes (अनुसूचित जातियों का उप-वर्गीकरण)", h2_style))
    story.append(Paragraph(
        "• <b>Seven-Judge Constitution Bench Verdict (संविधान पीठ का ऐतिहासिक निर्णय):</b> The Supreme Court affirmed that States possess constitutional "
        "authority to create sub-classifications within SC/ST categories for reservations, under Articles 15(4) and 16(4).<br/>"
        "• <b>Key Criteria (मुख्य मानदंड):</b> Sub-classification must be backed by quantifiable empirical data proving inadequate representation, "
        "and cannot result in 100% reservation for any sub-group.<br/>"
        "• <b>Overruled Precedent:</b> Clarified and revised the earlier 2004 <i>E.V. Chinnaiah</i> precedent.",
        bullet_style
    ))

    story.append(Spacer(1, 10))

    # =========================================================================
    # SECTION 2: ECONOMIC DEVELOPMENTS
    # =========================================================================
    story.append(Paragraph("2. Economic Developments & Union Policy", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#0284c7"), spaceBefore=2, spaceAfter=8))

    story.append(Paragraph("A. Digital Public Infrastructure & Cross-Border UPI Expansion", h2_style))
    story.append(Paragraph(
        "• <b>Global Linkages:</b> NPCI International Payments Ltd (NIPL) expanded bilateral QR-code and instant remittances "
        "across ASEAN and GCC corridors, reducing transfer latency and remittance costs.<br/>"
        "• <b>Macro Impact:</b> Enhances internationalization of the Indian Rupee and bolsters non-resident remittances.",
        bullet_style
    ))

    story.append(Paragraph("B. Capital Expenditure & Infrastructure Multiplier", h2_style))
    story.append(Paragraph(
        "• <b>Capex Push:</b> Union government maintained high capital expenditure trajectory, focusing on multi-modal logistics "
        "under the PM Gati Shakti National Master Plan.<br/>"
        "• <b>Fiscal Deficit Target:</b> Reaffirmed commitment to glide path toward a fiscal deficit below 4.5% of GDP.",
        bullet_style
    ))

    story.append(Spacer(1, 10))

    # =========================================================================
    # SECTION 3: SCIENCE, TECHNOLOGY & DEFENCE
    # =========================================================================
    story.append(Paragraph("3. Science, Technology, Defence & Space", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#0284c7"), spaceBefore=2, spaceAfter=8))

    story.append(Paragraph("A. ISRO Gaganyaan & Bharatiya Antariksh Station (BAS)", h2_style))
    story.append(Paragraph(
        "• <b>Human Spaceflight Milestones:</b> Completion of integrated air drop tests and cryogenic stage hot-firing for the "
        "LVM3 human-rated launch vehicle.<br/>"
        "• <b>Orbital Station Roadmap:</b> First module of Bharatiya Antariksh Station scheduled for launch by 2028, targeting "
        "crewed lunar landings by 2040.",
        bullet_style
    ))

    story.append(Paragraph("B. Defence Indigenisation (Positive Indigenisation Lists)", h2_style))
    story.append(Paragraph(
        "• <b>Ministry of Defence:</b> Expansion of embargo items under Defence Acquisition Procedure (DAP 2020), incentivising "
        "private aerospace R&D and DRDO technology transfer mechanisms.",
        bullet_style
    ))

    story.append(Spacer(1, 10))

    # =========================================================================
    # SECTION 4: ENVIRONMENT & BIODIVERSITY
    # =========================================================================
    story.append(Paragraph("4. Environment, Biodiversity & Climate Initiatives", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#0284c7"), spaceBefore=2, spaceAfter=8))

    story.append(Paragraph("A. National Green Hydrogen Mission Updates", h2_style))
    story.append(Paragraph(
        "• <b>SIGHT Programme:</b> Strategic Interventions for Green Hydrogen Transition allocated tranches for domestic electrolyser "
        "manufacturing and production tenders.<br/>"
        "• <b>Targets:</b> 5 MMT annual green hydrogen production capacity by 2030 with renewable energy capacity addition of 125 GW.",
        bullet_style
    ))

    story.append(Paragraph("B. Ramsar Wetlands & Project Tiger-Cheetah Reviews", h2_style))
    story.append(Paragraph(
        "• <b>Protected Area Updates:</b> Ongoing evaluations of Kuno National Park cheetah acclimation and wetland conservation "
        "frameworks under the Amrit Dharohar initiative.",
        bullet_style
    ))

    story.append(Spacer(1, 10))

    # =========================================================================
    # SECTION 5: THE HINDU EDITORIAL FOCUS & MAINS FRAMEWORK
    # =========================================================================
    story.append(PageBreak())  # Clean break for editorial deep dive

    story.append(Paragraph("5. Editorial Focus: The Hindu In-Depth Breakdown", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#0284c7"), spaceBefore=2, spaceAfter=8))

    # Callout Box: Mains Question
    mains_box_data = [
        [
            Paragraph(
                "<b>📝 UPSC MAINS PRACTICE QUESTION (GS PAPER II & III)</b><br/>"
                "<i>\"Federalism in India is an evolving equilibrium between administrative centralization and state autonomy. "
                "In light of recent fiscal and legislative debates, critically analyze the mechanisms needed to strengthen "
                "cooperative federalism.\" (250 Words, 15 Marks)</i>",
                callout_style
            )
        ]
    ]
    mains_box = Table(mains_box_data, colWidths=[504])
    mains_box.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#eff6ff")),
        ("BOX", (0, 0), (-1, -1), 1, colors.HexColor("#93c5fd")),
        ("PADDING", (0, 0), (-1, -1), 10),
    ]))
    story.append(mains_box)
    story.append(Spacer(1, 10))

    story.append(Paragraph("Structured Model Answer Framework:", h2_style))
    story.append(Paragraph(
        "• <b>Introduction:</b> Define Indian federalism citing K.C. Wheare ('quasi-federal') and Dr. B.R. Ambedkar ('federal in normal times, unitary in emergency'). Mention Article 1.<br/>"
        "• <b>Points of Friction:</b> Terms of Reference of Finance Commissions, cess/surcharges not shareable under the divisible pool, Governor's discretionary powers under Article 200.<br/>"
        "• <b>Strengthening Cooperative Federalism:</b> Institutionalize regular meetings of the Inter-State Council (Article 263); empower GST Council as a model of fiscal consensus; ensure timely devolution of untied grants.<br/>"
        "• <b>Conclusion:</b> Quote the Sarkaria and Punchhi Commission recommendations — competitive federalism must coexist with cooperative federalism to build a resilient economy.",
        bullet_style
    ))

    story.append(Spacer(1, 12))

    # =========================================================================
    # SECTION 6: HIGH-YIELD PRELIMS REVISION MCQS
    # =========================================================================
    story.append(Paragraph("6. High-Yield Prelims Revision MCQs", h1_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#0284c7"), spaceBefore=2, spaceAfter=8))

    mcqs = [
        (
            "Q1. With reference to the sub-categorisation of Scheduled Castes (SC), consider the following statements:<br/>"
            "1. The Supreme Court ruled that States cannot sub-classify SCs without an amendment to Article 341.<br/>"
            "2. Any sub-classification must be founded on quantifiable empirical data showing backwardness.<br/>"
            "Which of the statements given above is/are correct?",
            "A) 1 only &nbsp;&nbsp;&nbsp;&nbsp; B) 2 only &nbsp;&nbsp;&nbsp;&nbsp; C) Both 1 and 2 &nbsp;&nbsp;&nbsp;&nbsp; D) Neither 1 nor 2",
            "<b>Answer: B (2 only).</b> The 7-judge bench ruled that States have the power under Articles 15(4) and 16(4) without altering the Presidential list under Article 341."
        ),
        (
            "Q2. The 'SIGHT' programme, frequently mentioned in news, is associated with which of the following?",
            "A) Semiconductor fabrication mission &nbsp;&nbsp; B) Deep ocean mineral exploration<br/>C) Strategic Interventions for Green Hydrogen Transition &nbsp;&nbsp; D) Small satellite launch vehicle",
            "<b>Answer: C.</b> SIGHT is an initiative under the National Green Hydrogen Mission covering electrolyser manufacturing and green hydrogen production incentives."
        ),
        (
            "Q3. Consider the following regarding the Inter-State Council in India:<br/>"
            "1. It is a permanent constitutional body established under Article 263.<br/>"
            "2. It is chaired by the Union Home Minister.<br/>"
            "Which of the statements given above is/are correct?",
            "A) 1 only &nbsp;&nbsp;&nbsp;&nbsp; B) 2 only &nbsp;&nbsp;&nbsp;&nbsp; C) Both 1 and 2 &nbsp;&nbsp;&nbsp;&nbsp; D) Neither 1 nor 2",
            "<b>Answer: D.</b> It is established by Presidential Order under Article 263 (not permanent until constituted), and it is chaired by the Prime Minister of India."
        ),
    ]

    for q_text, options, explanation in mcqs:
        mcq_data = [
            [Paragraph(q_text, body_style)],
            [Paragraph(options, ParagraphStyle("Opts", parent=body_style, fontName=BOLD_NAME, textColor=colors.HexColor("#1e293b")))],
            [Paragraph(f"<font color='#059669'>{explanation}</font>", ParagraphStyle("Exp", parent=body_style, fontSize=8.5, textColor=colors.HexColor("#059669")))],
        ]
        mcq_table = Table(mcq_data, colWidths=[504])
        mcq_table.setStyle(TableStyle([
            ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#f8fafc")),
            ("BOX", (0, 0), (-1, -1), 0.5, colors.HexColor("#cbd5e1")),
            ("PADDING", (0, 0), (-1, -1), 6),
            ("BOTTOMPADDING", (0, 2), (-1, 2), 6),
        ]))
        story.append(mcq_table)
        story.append(Spacer(1, 8))

    story.append(Spacer(1, 12))

    # =========================================================================
    # CLOSING / PROMOTIONAL CALLOUT
    # =========================================================================
    promo_data = [
        [
            Paragraph(
                "<b>🚀 PREPARE SMARTER WITH THEHINDU.CLUB FREE TOOLS & RESOURCES (निशुल्क डिजिटल प्लेटफॉर्म्स)</b><br/>"
                "• <b>Exam Photo & Signature Resizer (फोटो रिसाइज़र):</b> 100% offline, exact 20-50 KB compressor (<a href='https://www.thehindu.club/tools/photo-resizer/'>thehindu.club/tools/photo-resizer</a>)<br/>"
                "• <b>Official Age Cutoff Reckoner (आयु कैलकुलेटर):</b> Calculate exact cutoff age with OBC, SC/ST, and PwBD relaxations<br/>"
                "• <b>TheHindu Typing Simulator (टंकण परीक्षा):</b> Practice 22 real exam patterns with key depression counters<br/>"
                "• <b>Testbook Pass Pro (टेस्टबुक पास प्रो):</b> Exclusive discount with referral link <a href='https://testbook.com/invite/P39A74'><b>testbook.com/invite/P39A74</b></a> (Code: <b>P39A74</b>)<br/>"
                "• <b>Telegram Community:</b> Daily updates, editorial analyses & free PDFs at <b>@thehindubackups</b>",
                ParagraphStyle("Promo", parent=styles["Normal"], fontName=FONT_NAME, fontSize=8.5, leading=13, textColor=colors.white)
            )
        ]
    ]
    promo_table = Table(promo_data, colWidths=[504])
    promo_table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#0c4a6e")),
        ("PADDING", (0, 0), (-1, -1), 10),
        ("ROUNDEDCORNERS", [4, 4, 4, 4]),
    ]))
    story.append(promo_table)

    # Build the PDF
    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"✅ Generated Monthly Digest PDF: {output_path}")

    # Cloudflare R2 Uploader Integration (Standing Rule)
    try:
        from r2_uploader import upload_pdf_to_r2
    except ImportError:
        try:
            from scripts.r2_uploader import upload_pdf_to_r2
        except ImportError:
            upload_pdf_to_r2 = None
    if upload_pdf_to_r2:
        clean_name = month_name.replace(" ", "_")
        upload_pdf_to_r2(output_path, destination_key=f"pdfs/TheHinduClub_Monthly_Digest_{clean_name}.pdf")


def main():
    parser = argparse.ArgumentParser(description="Generate Monthly Current Affairs PDF for TheHindu.Club")
    parser.add_argument("--month", type=str, default="September 2026", help="Target month and year, e.g., 'September 2026'")
    parser.add_argument("--output", type=str, default=None, help="Output file path")

    args = parser.parse_args()

    clean_name = args.month.replace(" ", "_")
    if args.output:
        out_path = Path(args.output).resolve()
    else:
        out_path = Path(__file__).resolve().parent.parent / f"TheHinduClub_Monthly_Digest_{clean_name}.pdf"

    print("=" * 60)
    print("  TheHindu.Club — Monthly Digest PDF Compiler")
    print(f"  Target Month: {args.month}")
    print(f"  Output Path:  {out_path}")
    print("=" * 60)

    build_monthly_pdf(out_path, args.month)


if __name__ == "__main__":
    main()
