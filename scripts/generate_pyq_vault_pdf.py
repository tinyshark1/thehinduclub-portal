"""
TheHindu.Club — UPSC CSE & SSC CGL Solved PYQ Vault PDF Generator
==================================================================
Compiles a publication-grade, bilingual (English + Devanagari Hindi)
Previous Year Question Bank and strategic solution playbook for
aspirants of UPSC Civil Services and SSC CGL/CHSL.

Features:
- Devanagari script native rendering via Nirmala TTFont (zero tofu boxes)
- 8.5% opacity diagonal watermark on every single page ("THE HINDU CLUB")
- Two-pass NumberedCanvas for dynamic page numbering
- Categorized questions across Polity, Economy, Environment, History, and SSC DEST
- Clean, high-contrast typography and layout matching UPSC/SSC standards

Usage:
  python scripts/generate_pyq_vault_pdf.py
"""

import sys
import argparse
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


class WatermarkedNumberedCanvas(canvas.Canvas):
    """Two-pass canvas drawing 8.5% opacity watermark and running header/footer on each page."""

    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)
        self._saved_page_states = []
        full_title = "UPSC & SSC 10-Year Solved PYQ Vault — The Hindu Club [thehindu.club]"
        self.setTitle(full_title)
        self.setAuthor("The Hindu Club")
        self.setSubject("UPSC & SSC Solved Previous Year Questions Vault [thehindu.club]")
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
        self.setFont(BOLD_NAME, 46)
        self.drawCentredString(0, 0, "THE HINDU CLUB")
        self.restoreState()

        # 2. Running Header (pages > 1)
        self.saveState()
        self.setFont(FONT_NAME, 8)
        self.setFillColor(colors.HexColor("#64748b"))

        if self._pageNumber > 1:
            self.drawString(54, 755, "TheHindu.Club — UPSC & SSC Solved PYQ Vault 2026 (सॉल्व्ड प्रश्न बैंक)")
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


def build_pyq_vault_pdf(output_path: Path):
    doc = SimpleDocTemplate(
        str(output_path),
        pagesize=letter,
        leftMargin=54,
        rightMargin=54,
        topMargin=54,
        bottomMargin=54,
        title="UPSC and SSC 10-Year Solved PYQ Vault — The Hindu Club [thehindu.club]",
        author="The Hindu Club",
        subject="UPSC and SSC Solved Previous Year Questions Vault [thehindu.club]"
    )

    styles = getSampleStyleSheet()

    # Core Typography Styles
    title_style = ParagraphStyle(
        "CoverTitle",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=22,
        leading=26,
        textColor=colors.HexColor("#0f172a"),
        spaceAfter=6,
    )

    subtitle_style = ParagraphStyle(
        "CoverSubtitle",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=11,
        leading=15,
        textColor=colors.HexColor("#0284c7"),
        spaceAfter=14,
    )

    h1_style = ParagraphStyle(
        "SectionHeading",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=14,
        leading=17,
        textColor=colors.HexColor("#0f172a"),
        spaceBefore=14,
        spaceAfter=6,
    )

    h2_style = ParagraphStyle(
        "TopicHeading",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=10.5,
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
        spaceAfter=5,
    )

    q_style = ParagraphStyle(
        "QuestionText",
        parent=styles["Normal"],
        fontName=BOLD_NAME,
        fontSize=9.5,
        leading=13.5,
        textColor=colors.HexColor("#0f172a"),
        spaceAfter=4,
    )

    opt_style = ParagraphStyle(
        "OptionText",
        parent=styles["Normal"],
        fontName=FONT_NAME,
        fontSize=8.5,
        leading=12,
        textColor=colors.HexColor("#1e293b"),
        spaceAfter=3,
    )

    ans_style = ParagraphStyle(
        "AnswerText",
        parent=styles["Normal"],
        fontName=FONT_NAME,
        fontSize=8.5,
        leading=12,
        textColor=colors.HexColor("#047857"),
    )

    story = []

    # =========================================================================
    # COVER BANNER
    # =========================================================================
    header_data = [
        [
            Paragraph(
                "<b>THE HINDU CLUB</b><br/>"
                "<font size='8' color='#e0f2fe'>UPSC CSE & SSC CGL SOLVED PREVIOUS YEAR QUESTIONS VAULT</font>",
                ParagraphStyle("HeadL", fontName=BOLD_NAME, fontSize=13, textColor=colors.white, leading=16)
            ),
            Paragraph(
                "<b>EDITION 2026/2027</b><br/>"
                "<font size='8' color='#e0f2fe'>द्विभाषी संस्करण (HINDI & ENGLISH)</font>",
                ParagraphStyle("HeadR", fontName=BOLD_NAME, fontSize=9, textColor=colors.white, alignment=2, leading=13)
            ),
        ]
    ]
    header_table = Table(header_data, colWidths=[320, 184])
    header_table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#0f766e")),  # Deep emerald
        ("PADDING", (0, 0), (-1, -1), 12),
        ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 12),
    ]))
    story.append(header_table)
    story.append(Spacer(1, 14))

    # Main Heading
    story.append(Paragraph("Sovereign PYQ Vault: High-Yield Solved Papers", title_style))
    story.append(Paragraph("Aspirant Revision Dossier with Devanagari Explanations & Constitutional Cross-References", subtitle_style))

    intro_p = (
        "Welcome to <b>The Hindu Club Solved PYQ Vault</b>. Analyzing previous year questions (PYQs) is the bedrock of "
        "clearing both UPSC Civil Services Examination and Staff Selection Commission (SSC CGL/CHSL). "
        "This dossier provides verified official solutions with dual-language conceptual context (हिंदी देवनागरी एवं अंग्रेजी) "
        "and direct constitutional articles for swift revision."
    )
    story.append(Paragraph(intro_p, body_style))
    story.append(HRFlowable(width="100%", thickness=1, color=colors.HexColor("#cbd5e1"), spaceBefore=6, spaceAfter=10))

    # Index Box
    toc_data = [
        [
            Paragraph("<b>📋 VAULT SECTIONS (प्रश्न बैंक विषय)</b>", ParagraphStyle("TH1", fontName=BOLD_NAME, fontSize=9, textColor=colors.HexColor("#0f172a"))),
            Paragraph("<b>EXAM FOCUS & PATTERNS</b>", ParagraphStyle("TH2", fontName=BOLD_NAME, fontSize=9, textColor=colors.HexColor("#0f172a"))),
        ],
        [
            Paragraph(
                "1. UPSC CSE Indian Polity & Governance (भारतीय राजव्यवस्था)<br/>"
                "2. UPSC CSE Indian Economy & Monetary Policy (अर्थव्यवस्था)<br/>"
                "3. UPSC CSE Environment, Climate & Ecology (पर्यावरण एवं जैव विविधता)<br/>"
                "4. SSC CGL General Awareness & Constitutional Articles (सामान्य ज्ञान)<br/>"
                "5. SSC CGL Speed Quants & Typing Standards (टंकण परीक्षा दिशा-निर्देश)",
                body_style
            ),
            Paragraph(
                "• <b>UPSC CSE Prelims:</b> Negative Marking 0.66 marks, 50:50 elimination.<br/>"
                "• <b>SSC CGL Tier-1:</b> 100 questions, 60 minutes, speed accuracy balance.<br/>"
                "• <b>SSC CGL Tier-2:</b> Computer Knowledge (CPT) & 15-min DEST (2000 KD).<br/>"
                "• <b>Referral Code:</b> Use <b>P39A74</b> on Testbook for maximum discount.",
                body_style
            ),
        ]
    ]
    toc_table = Table(toc_data, colWidths=[270, 234])
    toc_table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#f8fafc")),
        ("BOX", (0, 0), (-1, -1), 1, colors.HexColor("#cbd5e1")),
        ("INNERGRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#e2e8f0")),
        ("PADDING", (0, 0), (-1, -1), 7),
    ]))
    story.append(toc_table)
    story.append(Spacer(1, 14))

    # =========================================================================
    # PART I: UPSC POLITY & CONSTITUTION PYQs
    # =========================================================================
    story.append(Paragraph("Part I: UPSC Civil Services Examination (Polity & Governance / भारतीय राजव्यवस्था)", h1_style))
    story.append(HRFlowable(width="100%", thickness=1.5, color=colors.HexColor("#0f766e"), spaceBefore=2, spaceAfter=8))

    pyqs_upsc_polity = [
        (
            "Q1. [UPSC CSE Prelims] In the context of India, which one of the following is the characteristic appropriate for bureaucracy?<br/>"
            "<i>(भारत के संदर्भ में, निम्नलिखित में से कौन-सी नौकरशाही की उपयुक्त विशेषता है?)</i>",
            "A) An agency for widening the scope of parliamentary democracy<br/>"
            "B) An agency for strengthening the structure of federalism<br/>"
            "C) An agency for facilitating political stability and economic growth<br/>"
            "D) An agency for the implementation of public policy (लोक नीति को क्रियान्वित करने वाला अभिकरण)",
            "<b>Correct Answer: D</b><br/>"
            "<b>Explanation (व्याख्या):</b> Bureaucracy (लोक सेवा) is essentially an administrative agency whose primary function is the execution and implementation of public policy formulated by the political executive and legislature. (नौकरशाही का प्राथमिक दायित्व सरकार द्वारा निर्मित नीतियों को धरातल पर क्रियान्वित करना है।)"
        ),
        (
            "Q2. [UPSC CSE Prelims] Which one of the following factors constitutes the best safeguard of liberty in a liberal democracy?<br/>"
            "<i>(उदार लोकतंत्र में स्वतंत्रता की सर्वोत्तम सुरक्षा निम्नलिखित में से किसमें निहित है?)</i>",
            "A) A committed judiciary (एक प्रतिबद्ध न्यायपालिका)<br/>"
            "B) Centralization of powers (शक्तियों का केंद्रीकरण)<br/>"
            "C) Elected government (निर्वाचित सरकार)<br/>"
            "D) Separation of powers (शक्तियों का पृथक्करण)",
            "<b>Correct Answer: D</b><br/>"
            "<b>Explanation (व्याख्या):</b> Montesquieu's doctrine of 'Separation of Powers' (शक्तियों का पृथक्करण) among the Legislature, Executive, and Judiciary prevents tyranny and functions as the best safeguard of individual liberty. (शक्तियों का संतुलन और नियंत्रण नागरिकों की स्वतंत्रता को सुरक्षित रखता है।)"
        ),
        (
            "Q3. [UPSC CSE Prelims] Consider the following statements regarding the Attorney General of India (भारत के महान्यायवादी):<br/>"
            "1. He is appointed by the President under Article 76.<br/>"
            "2. He must have the qualifications required to be appointed as a Judge of the Supreme Court.<br/>"
            "3. He has the right of audience in all courts in India and right to take part in proceedings of Parliament without the right to vote.<br/>"
            "Which of the statements given above are correct?",
            "A) 1 and 2 only &nbsp;&nbsp;&nbsp;&nbsp; B) 2 and 3 only &nbsp;&nbsp;&nbsp;&nbsp; C) 1 and 3 only &nbsp;&nbsp;&nbsp;&nbsp; D) 1, 2 and 3 (सभी 1, 2 और 3)",
            "<b>Correct Answer: D</b><br/>"
            "<b>Explanation (व्याख्या):</b> Under Article 76 of the Constitution of India, the Attorney General is the highest law officer in the country. Under Article 88, he can participate in parliamentary proceedings without voting privileges. (अनुच्छेद 76 के तहत महान्यायवादी की नियुक्ति राष्ट्रपति द्वारा की जाती है और अनुच्छेद 88 के तहत उन्हें संसद में बोलने का अधिकार है परंतु मतदान का नहीं।)"
        ),
    ]

    for q_text, opt_text, exp_text in pyqs_upsc_polity:
        t_data = [
            [Paragraph(q_text, q_style)],
            [Paragraph(opt_text, opt_style)],
            [Paragraph(exp_text, ans_style)],
        ]
        t = Table(t_data, colWidths=[504])
        t.setStyle(TableStyle([
            ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#f8fafc")),
            ("BOX", (0, 0), (-1, -1), 0.5, colors.HexColor("#cbd5e1")),
            ("PADDING", (0, 0), (-1, -1), 6),
            ("BOTTOMPADDING", (0, 2), (-1, 2), 6),
        ]))
        story.append(t)
        story.append(Spacer(1, 8))

    # =========================================================================
    # PART II: UPSC ECONOMY & ENVIRONMENT PYQs
    # =========================================================================
    story.append(Spacer(1, 6))
    story.append(Paragraph("Part II: UPSC Economy, Science & Environment (अर्थव्यवस्था एवं पर्यावरण)", h1_style))
    story.append(HRFlowable(width="100%", thickness=1.5, color=colors.HexColor("#0f766e"), spaceBefore=2, spaceAfter=8))

    pyqs_upsc_eco = [
        (
            "Q4. [UPSC CSE Prelims] Which of the following is/are linked to the concept of 'Narrow Money' (M1) in Indian Monetary System?<br/>"
            "<i>(भारतीय मौद्रिक प्रणाली में संकीर्ण मुद्रा 'M1' में निम्नलिखित में से कौन सम्मिलित है?)</i>",
            "A) Currency with the public + Demand deposits with banking system + 'Other' deposits with RBI<br/>"
            "B) Currency with the public + Time deposits with banks<br/>"
            "C) Total post office savings + Demand deposits<br/>"
            "D) M3 minus net foreign exchange assets of RBI",
            "<b>Correct Answer: A</b><br/>"
            "<b>Explanation (व्याख्या):</b> Narrow Money M1 = Currency with Public (जनता के पास मुद्रा) + Demand Deposits with Banking System (मांग जमा) + Other Deposits with RBI. Time deposits are part of Broad Money (M3 / व्यापक मुद्रा)."
        ),
        (
            "Q5. [UPSC CSE Prelims] With reference to the 'Ramsar Convention', consider the following wetlands in India:<br/>"
            "1. Keoladeo Ghana National Park (Rajasthan)<br/>"
            "2. Loktak Lake (Manipur)<br/>"
            "Which of the above is/are currently placed under the Montreux Record?<br/>"
            "<i>(उपर्युक्त में से कौन मॉन्ट्रो रिकॉर्ड के अंतर्गत सूचीबद्ध है/हैं?)</i>",
            "A) 1 only &nbsp;&nbsp;&nbsp;&nbsp; B) 2 only &nbsp;&nbsp;&nbsp;&nbsp; C) Both 1 and 2 (दोनों 1 और 2) &nbsp;&nbsp;&nbsp;&nbsp; D) Neither 1 nor 2",
            "<b>Correct Answer: C</b><br/>"
            "<b>Explanation (व्याख्या):</b> Both Keoladeo National Park (केवलादेव) and Loktak Lake (लोकटक झील) are in India's Montreux Record. Chilika Lake was once on the record but was subsequently removed after ecological restoration."
        ),
    ]

    for q_text, opt_text, exp_text in pyqs_upsc_eco:
        t_data = [
            [Paragraph(q_text, q_style)],
            [Paragraph(opt_text, opt_style)],
            [Paragraph(exp_text, ans_style)],
        ]
        t = Table(t_data, colWidths=[504])
        t.setStyle(TableStyle([
            ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#f8fafc")),
            ("BOX", (0, 0), (-1, -1), 0.5, colors.HexColor("#cbd5e1")),
            ("PADDING", (0, 0), (-1, -1), 6),
            ("BOTTOMPADDING", (0, 2), (-1, 2), 6),
        ]))
        story.append(t)
        story.append(Spacer(1, 8))

    # =========================================================================
    # PART III: SSC CGL TIER-1 & TIER-2 SOLVED PAPERS
    # =========================================================================
    story.append(Spacer(1, 6))
    story.append(Paragraph("Part III: SSC CGL Tier-1 & Tier-2 General Awareness (कर्मचारी चयन आयोग सामान्य अध्ययन)", h1_style))
    story.append(HRFlowable(width="100%", thickness=1.5, color=colors.HexColor("#0f766e"), spaceBefore=2, spaceAfter=8))

    pyqs_ssc = [
        (
            "Q6. [SSC CGL Tier-1 Official] Which Article of the Indian Constitution mandates the constitution of a Finance Commission every five years by the President?<br/>"
            "<i>(भारतीय संविधान का कौन-सा अनुच्छेद प्रत्येक पांच वर्ष में राष्ट्रपति द्वारा वित्त आयोग के गठन का प्रावधान करता है?)</i>",
            "A) Article 270 (Taxes Devolution)<br/>"
            "B) Article 280 (Finance Commission / वित्त आयोग)<br/>"
            "C) Article 275 (Grants-in-Aid)<br/>"
            "D) Article 300A (Right to Property)",
            "<b>Correct Answer: B (Article 280)</b><br/>"
            "<b>Explanation (व्याख्या):</b> Article 280 provides that the President shall constitute a Finance Commission consisting of a Chairman and four other members. The 16th Finance Commission is chaired by Dr. Arvind Panagariya. (16वें वित्त आयोग के अध्यक्ष डॉ. अरविंद पनगढ़िया हैं।)"
        ),
        (
            "Q7. [SSC CGL Tier-1 Official] Under whose reign was the Fourth Buddhist Council held at Kundalvana in Kashmir?<br/>"
            "<i>(कश्मीर के कुंडलवन में चतुर्थ बौद्ध संगीति किसके शासनकाल में आयोजित की गई थी?)</i>",
            "A) Ashoka (अशोक)<br/>"
            "B) Kanishka (कनिष्क - Kushan Dynasty)<br/>"
            "C) Kalashoka (कालाशोक)<br/>"
            "D) Ajatashatru (अजातशत्रु)",
            "<b>Correct Answer: B (Kanishka)</b><br/>"
            "<b>Explanation (व्याख्या):</b> The 4th Buddhist Council was presided over by Vasumitra (वसुमित्र) with Asvaghosa as deputy during Kanishka's reign (78 CE). It led to the formal division of Buddhism into Mahayana (महायान) and Hinayana (हीनयान)."
        ),
        (
            "Q8. [SSC CGL Tier-2 CPT / Computer Knowledge] In MS Excel and spreadsheet applications, what is the default keyboard shortcut to edit the contents of an active cell?<br/>"
            "<i>(एमएस एक्सेल में सक्रिय सेल की सामग्री को संपादित करने के लिए शॉर्टकट कुंजी क्या है?)</i>",
            "A) F1 &nbsp;&nbsp;&nbsp;&nbsp; B) F2 &nbsp;&nbsp;&nbsp;&nbsp; C) F4 &nbsp;&nbsp;&nbsp;&nbsp; D) F7",
            "<b>Correct Answer: B (F2 Key)</b><br/>"
            "<b>Explanation (व्याख्या):</b> F2 places the insertion cursor inside the cell for editing. F1 opens Help, F4 toggles absolute/relative reference ($A$1), and F7 initiates Spellcheck."
        ),
    ]

    for q_text, opt_text, exp_text in pyqs_ssc:
        t_data = [
            [Paragraph(q_text, q_style)],
            [Paragraph(opt_text, opt_style)],
            [Paragraph(exp_text, ans_style)],
        ]
        t = Table(t_data, colWidths=[504])
        t.setStyle(TableStyle([
            ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#f8fafc")),
            ("BOX", (0, 0), (-1, -1), 0.5, colors.HexColor("#cbd5e1")),
            ("PADDING", (0, 0), (-1, -1), 6),
            ("BOTTOMPADDING", (0, 2), (-1, 2), 6),
        ]))
        story.append(t)
        story.append(Spacer(1, 8))

    # =========================================================================
    # PART IV: SSC DEST TYPING GUIDELINES & FORMULA MATRIX
    # =========================================================================
    story.append(Spacer(1, 6))
    story.append(Paragraph("Part IV: Official SSC CGL DEST Typing Evaluation Norms (टंकण परीक्षा नियम)", h1_style))
    story.append(HRFlowable(width="100%", thickness=1.5, color=colors.HexColor("#0f766e"), spaceBefore=2, spaceAfter=8))

    typing_data = [
        [
            Paragraph("<b>EVALUATION CRITERIA</b>", ParagraphStyle("THC1", fontName=BOLD_NAME, fontSize=8.5, textColor=colors.HexColor("#0f172a"))),
            Paragraph("<b>OFFICIAL SSC DEST STANDARD</b>", ParagraphStyle("THC2", fontName=BOLD_NAME, fontSize=8.5, textColor=colors.HexColor("#0f172a"))),
            Paragraph("<b>CANDIDATE TARGET</b>", ParagraphStyle("THC3", fontName=BOLD_NAME, fontSize=8.5, textColor=colors.HexColor("#0f172a"))),
        ],
        [
            Paragraph("Passage Duration & Length", body_style),
            Paragraph("15 Minutes • 2,000 Key Depressions (~350-400 words)", body_style),
            Paragraph("Practice 30-35 WPM minimum", body_style),
        ],
        [
            Paragraph("Permissible Error Threshold", body_style),
            Paragraph("UR: 5% (Tier-2 Post Specific) or 7% (General)<br/>OBC/EWS: 7% | SC/ST: 10% | PwBD: 10%", body_style),
            Paragraph("Keep errors strictly under 3%", body_style),
        ],
        [
            Paragraph("Mistake Categorisation", body_style),
            Paragraph("<b>Full Mistake:</b> Omission/substitution of word, addition of word.<br/>"
                      "<b>Half Mistake:</b> Spacing error, wrong capitalization, spelling error.", body_style),
            Paragraph("Use TheHindu Typing Simulator (<a href='https://www.thehindu.club/tools/typing-test/'>thehindu.club/tools/typing-test</a>)", body_style),
        ],
    ]
    typing_table = Table(typing_data, colWidths=[150, 234, 120])
    typing_table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#e0f2fe")),
        ("BOX", (0, 0), (-1, -1), 1, colors.HexColor("#cbd5e1")),
        ("INNERGRID", (0, 0), (-1, -1), 0.5, colors.HexColor("#cbd5e1")),
        ("PADDING", (0, 0), (-1, -1), 6),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
    ]))
    story.append(typing_table)
    story.append(Spacer(1, 12))

    # =========================================================================
    # CLOSING CALLOUT & AFFILIATE INVITATION
    # =========================================================================
    promo_data = [
        [
            Paragraph(
                "<b>⚡ THE HINDU CLUB SOVEREIGN STUDY ECOSYSTEM (प्रतियोगी परीक्षा समाधान)</b><br/>"
                "• <b>22 Exam Typing Test Simulator:</b> Official 15-minute DEST passages with real-time error penalty calculation.<br/>"
                "• <b>Client-Side Photo & Sign Resizer:</b> 100% offline, privacy-first 20-50 KB dimension converter.<br/>"
                "• <b>Age Eligibility Cutoff Reckoner:</b> Exact cutoff verification for UPSC, SSC CGL, RRB & IBPS.<br/>"
                "• <b>Testbook Pass Pro Special Offer:</b> Instant maximum discount via invite link: "
                "<a href='https://testbook.com/invite/P39A74'><b>testbook.com/invite/P39A74</b></a> (Referral Code: <b>P39A74</b>)<br/>"
                "• <b>Official Community & Discussion:</b> <a href='https://www.thehindu.club/community/'>thehindu.club/community</a> • Telegram: <b>@thehindubackups</b>",
                ParagraphStyle("VaultPromo", parent=styles["Normal"], fontName=FONT_NAME, fontSize=8.5, leading=13, textColor=colors.white)
            )
        ]
    ]
    promo_table = Table(promo_data, colWidths=[504])
    promo_table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, -1), colors.HexColor("#064e3b")),  # Dark emerald
        ("PADDING", (0, 0), (-1, -1), 10),
        ("ROUNDEDCORNERS", [4, 4, 4, 4]),
    ]))
    story.append(promo_table)

    # Build the document
    doc.build(story, canvasmaker=WatermarkedNumberedCanvas)
    print(f"✅ Generated Solved PYQ Vault PDF: {output_path}")


def main():
    parser = argparse.ArgumentParser(description="Generate UPSC & SSC Solved PYQ Vault PDF for TheHindu.Club")
    parser.add_argument("--output", type=str, default=None, help="Output file path")
    args = parser.parse_args()

    if args.output:
        out_path = Path(args.output).resolve()
    else:
        out_path = Path(__file__).resolve().parent.parent / "theme" / "thehinduclub" / "assets" / "pdf" / "TheHinduClub_UPSC_SSC_PYQ_Vault_2026.pdf"

    out_path.parent.mkdir(parents=True, exist_ok=True)

    print("=" * 60)
    print("  TheHindu.Club — UPSC & SSC Solved PYQ Vault Compiler")
    print(f"  Target File: {out_path.name}")
    print(f"  Destination: {out_path}")
    print("=" * 60)

    build_pyq_vault_pdf(out_path)

    # Cloudflare R2 Uploader Integration (Standing Rule)
    try:
        from r2_uploader import upload_pdf_to_r2
    except ImportError:
        try:
            from scripts.r2_uploader import upload_pdf_to_r2
        except ImportError:
            upload_pdf_to_r2 = None
    if upload_pdf_to_r2:
        upload_pdf_to_r2(out_path, destination_key=f"pdfs/{out_path.name}")


if __name__ == "__main__":
    main()
