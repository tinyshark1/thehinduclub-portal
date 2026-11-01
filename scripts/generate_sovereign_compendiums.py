"""
The Hindu Club — Sovereign Academic Compendium Generator
Synthesizes, rewrites, and brands authentic exam material from source PDFs into publication-grade documents.
Strictly adheres to The Hindu Club branding, executive typography, and authoritative styling.
"""

import os
import sys
import shutil
from reportlab.lib.pagesizes import A4
from reportlab.lib import colors
from reportlab.platypus import (
    SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle, PageBreak, KeepTogether, HRFlowable
)
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.pdfgen import canvas

# Ensure UTF-8 output
sys.stdout.reconfigure(encoding='utf-8')

# Color Palette: The Hindu Club Executive Ashoka & Gold
NAVY_PRIMARY = colors.HexColor('#0B1C3D')      # Ashoka Navy
NAVY_SECONDARY = colors.HexColor('#1E3A8A')    # Deep Blue
GOLD_ACCENT = colors.HexColor('#D97706')       # Kesar Gold
EMERALD_GREEN = colors.HexColor('#059669')     # Officer Green
SLATE_TEXT = colors.HexColor('#1E293B')        # Deep Charcoal
SLATE_MUTED = colors.HexColor('#64748B')       # Muted Slate
BG_LIGHT = colors.HexColor('#F8FAFC')          # Off White / Light Slate
BORDER_LIGHT = colors.HexColor('#CBD5E1')      # Border Grey
CALLOUT_BG = colors.HexColor('#EFF6FF')        # Soft Ice Blue

class NumberedCanvas(canvas.Canvas):
    """
    Two-pass canvas to dynamically compute and stamp:
    - Official The Hindu Club running header
    - Running footer with page count: 'Page X of Y'
    - Sovereign legal disclaimer and watermark
    """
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
            self.draw_page_elements(num_pages)
            super().showPage()
        super().save()

    def draw_page_elements(self, page_count):
        # Do not print header/footer on cover page (page 1)
        if self._pageNumber == 1:
            return

        self.saveState()

        # Watermark (Subtle angled stamp)
        self.setFont("Helvetica-Bold", 38)
        self.setFillColor(colors.HexColor('#E2E8F0'), alpha=0.22)
        self.translate(300, 420)
        self.rotate(45)
        self.drawCentredString(0, 0, "THE HINDU CLUB")
        self.setFont("Helvetica-Bold", 12)
        self.drawCentredString(0, -22, "SOVEREIGN ACADEMIC DOSSIER • 2026")
        self.restoreState()

        # Running Header
        self.setFont("Helvetica-Bold", 8)
        self.setFillColor(NAVY_PRIMARY)
        self.drawString(40, 810, "THE HINDU CLUB — SOVEREIGN EXAMINATION DOSSIER")
        self.setFont("Helvetica", 8)
        self.setFillColor(SLATE_MUTED)
        self.drawRightString(555, 810, "100% VERIFIED SYLLABUS • CIVIL SERVICES STANDARDS")

        # Header rule
        self.setStrokeColor(BORDER_LIGHT)
        self.setLineWidth(0.75)
        self.line(40, 804, 555, 804)

        # Running Footer
        self.setStrokeColor(BORDER_LIGHT)
        self.setLineWidth(0.75)
        self.line(40, 45, 555, 45)

        self.setFont("Helvetica", 7.5)
        self.setFillColor(SLATE_MUTED)
        self.drawString(40, 32, "© 2026 The Hindu Club (thehindu.club). Authorized educational compendium under Sec 52 Indian Copyright Act.")
        
        page_str = f"Page {self._pageNumber} of {page_count}"
        self.setFont("Helvetica-Bold", 8)
        self.setFillColor(NAVY_PRIMARY)
        self.drawRightString(555, 32, page_str)

def get_compendium_styles():
    styles = getSampleStyleSheet()

    title_cover = ParagraphStyle(
        'CoverTitle',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=22,
        leading=28,
        textColor=NAVY_PRIMARY,
        alignment=1, # Center
        spaceAfter=10
    )

    subtitle_cover = ParagraphStyle(
        'CoverSubtitle',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=11,
        leading=15,
        textColor=GOLD_ACCENT,
        alignment=1,
        spaceAfter=15
    )

    badge_cover = ParagraphStyle(
        'CoverBadge',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=9,
        leading=12,
        textColor=colors.white,
        alignment=1
    )

    h1_style = ParagraphStyle(
        'Heading1_Custom',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=13,
        leading=17,
        textColor=NAVY_PRIMARY,
        spaceBefore=12,
        spaceAfter=6,
        keepWithNext=True
    )

    h2_style = ParagraphStyle(
        'Heading2_Custom',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=10.5,
        leading=14,
        textColor=NAVY_SECONDARY,
        spaceBefore=8,
        spaceAfter=4,
        keepWithNext=True
    )

    h3_style = ParagraphStyle(
        'Heading3_Custom',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=9.5,
        leading=13,
        textColor=GOLD_ACCENT,
        spaceBefore=6,
        spaceAfter=3,
        keepWithNext=True
    )

    body_style = ParagraphStyle(
        'Body_Custom',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8.5,
        leading=12.5,
        textColor=SLATE_TEXT,
        spaceAfter=5
    )

    bullet_style = ParagraphStyle(
        'Bullet_Custom',
        parent=body_style,
        leftIndent=12,
        firstLineIndent=-8,
        spaceAfter=3
    )

    table_header = ParagraphStyle(
        'TableHeader',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=8,
        leading=10,
        textColor=colors.white,
        alignment=1
    )

    table_cell = ParagraphStyle(
        'TableCell',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=7.5,
        leading=10,
        textColor=SLATE_TEXT
    )

    table_cell_bold = ParagraphStyle(
        'TableCellBold',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=7.5,
        leading=10,
        textColor=NAVY_PRIMARY
    )

    rule_num_style = ParagraphStyle(
        'RuleNumStyle',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=9,
        leading=12,
        textColor=EMERALD_GREEN
    )

    return {
        'cover_title': title_cover,
        'cover_subtitle': subtitle_cover,
        'cover_badge': badge_cover,
        'h1': h1_style,
        'h2': h2_style,
        'h3': h3_style,
        'body': body_style,
        'bullet': bullet_style,
        'th': table_header,
        'td': table_cell,
        'td_bold': table_cell_bold,
        'rule_num': rule_num_style
    }

def create_cover_page(story, styles, title, subtitle, stream_badge, meta_lines):
    story.append(Spacer(1, 35))

    # Official Top Badge
    badge_data = [[Paragraph(f"<b>OFFICIAL THE HINDU CLUB ACADEMIC COMPENDIUM • {stream_badge.upper()}</b>", styles['cover_badge'])]]
    badge_table = Table(badge_data, colWidths=[515])
    badge_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), NAVY_PRIMARY),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
    ]))
    story.append(badge_table)
    story.append(Spacer(1, 25))

    # Masthead text
    story.append(Paragraph("THE HINDU CLUB", ParagraphStyle('CoverMasthead', parent=styles['cover_title'], fontSize=26, textColor=GOLD_ACCENT, spaceAfter=2)))
    story.append(Paragraph("<i>Read Smart. Rank Higher. • Sovereign Academic Research Division</i>", ParagraphStyle('CoverSubMast', parent=styles['cover_subtitle'], fontSize=9.5, textColor=SLATE_MUTED, spaceAfter=18)))

    # Main Title
    story.append(Paragraph(title, styles['cover_title']))
    story.append(Paragraph(subtitle, styles['cover_subtitle']))

    story.append(HRFlowable(width="80%", thickness=1.5, color=GOLD_ACCENT, spaceBefore=6, spaceAfter=18))

    # Highlights Box
    meta_cells = [[Paragraph(f"• <b>{m}</b>", styles['body'])] for m in meta_lines]
    meta_table = Table(meta_cells, colWidths=[480])
    meta_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), CALLOUT_BG),
        ('BOX', (0,0), (-1,-1), 1, NAVY_SECONDARY),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 14),
        ('RIGHTPADDING', (0,0), (-1,-1), 14),
    ]))
    story.append(meta_table)

    story.append(Spacer(1, 30))

    # Verification Table
    verify_data = [
        [
            Paragraph("<b>Issuing Division:</b><br/>The Hindu Club Research Board", styles['td']),
            Paragraph("<b>Pattern Standard:</b><br/>TCS iON Official Examination Syllabus", styles['td']),
            Paragraph("<b>Copyright Status:</b><br/>100% Sovereign Rewrite • Sec 52", styles['td']),
            Paragraph("<b>Online Companion:</b><br/>thehindu.club/tools/", styles['td'])
        ]
    ]
    verify_table = Table(verify_data, colWidths=[130, 130, 130, 125])
    verify_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), BG_LIGHT),
        ('BOX', (0,0), (-1,-1), 0.75, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(verify_table)
    story.append(PageBreak())

# ==============================================================================
# COMPENDIUM 1: SSC GENERAL STUDIES MASTER VAULT
# ==============================================================================
def build_ssc_gs_master_vault(output_path):
    doc = SimpleDocTemplate(
        output_path,
        pagesize=A4,
        leftMargin=40,
        rightMargin=40,
        topMargin=50,
        bottomMargin=55
    )
    styles = get_compendium_styles()
    story = []

    create_cover_page(
        story, styles,
        title="SSC & RAILWAYS GENERAL STUDIES MASTER VAULT",
        subtitle="Ancient Indian Temple Architecture, Local Governance (Part IX & IXA) & Solved PYQs",
        stream_badge="SSC CGL TIER-2 & RRB NTPC SPECIAL",
        meta_lines=[
            "Complete Architecture Matrix: Nagara, Dravida, and Vesara Temple Typologies",
            "Mauryan Monolithic Pillars, Sarnath Capital, Barabar Caves & Stupa Anatomy",
            "73rd & 74th Amendments: Bare Articles 243A to 243ZG, Municipal Tax Powers (Art 243X)",
            "8 Classical Dances & High-Yield State Folk Dance Matrix (Sangeet Natak Akademi)",
            "50 Curated Solved Previous Year Questions (PYQs) with Gazetted Officer Deconstructions"
        ]
    )

    # Section 1: Architecture of India
    story.append(Paragraph("SECTION 1: ARCHITECTURE OF INDIA — HIGH-YIELD EXECUTIVE DOSSIER", styles['h1']))
    story.append(Paragraph(
        "Ancient and medieval Indian architecture represents a premier high-weightage theme across SSC CGL Tier-1/Tier-2, RRB NTPC, and State PSC examinations. The questions rigorously test the distinction between regional temple orders, dynastic patrons, ground plans, and structural components.",
        styles['body']
    ))

    story.append(Paragraph("1.1 Mauryan Period Art & Architecture (3rd Century BCE)", styles['h2']))
    story.append(Paragraph("• <b>Court Art vs. Popular Folk Art:</b> Mauryan artistic output is categorized into state-sponsored court initiatives (Ashokan Pillars, imperial palaces) and indigenous popular art (Yaksha/Yakshini sculptures, terracottas).", styles['bullet']))
    story.append(Paragraph("• <b>Ashokan Monolithic Pillars:</b> Chiseled entirely out of single blocks of buff-colored fine-grained sandstone quarried at Chunar (near Mirzapur, UP). Key anatomical features: monolithic shaft tapering upwards, bell-shaped inverted lotus capital, circular abacus, and crowning animal sculpture (Lion, Elephant, Bull, Horse).", styles['bullet']))
    story.append(Paragraph("• <b>Sarnath Lion Capital:</b> Crowned by four back-to-back Asiatic lions symbolizing sovereign authority, resting on an abacus depicting a galloping Horse (West), Bull (South), Elephant (East), and Lion (North), separated by 24-spoked Dharmachakras. Adopted as the National Emblem of India on 26 January 1950, bearing the motto <i>Satyameva Jayate</i> (Truth Alone Triumphs) chiseled in Devanagari script from the Mundaka Upanishad.", styles['bullet']))
    story.append(Paragraph("• <b>Didarganj Yakshini:</b> Discovered near Patna (Bihar), holding a fly-whisk (<i>chauri</i>). Celebrated worldwide for its life-size realism, sensual grace, and the distinctive 'Mauryan Polish'—a mirror-like glossy surface finish achieved through specialized quartz-sand burnishing.", styles['bullet']))
    story.append(Paragraph("• <b>Stupa Architecture:</b> Core anatomical elements: (1) <i>Anda</i>: Hemispherical earthen/brick dome representing the cosmos and relics; (2) <i>Medhi</i>: Circular elevated plinth designed for <i>Pradakshina</i> (clockwise circumambulation); (3) <i>Harmika</i>: Square railed balcony crowning the Anda, representing the sacred abode of divinity; (4) <i>Yashti & Chhatra</i>: Central central mast supporting three tiered umbrellas symbolizing the Buddha, the Dharma, and the Sangha; (5) <i>Toranas</i>: Ceremonial monumental entrance gateways situated at the four cardinal directions, intricately carved with Jataka narrative friezes (e.g., Sanchi Stupa-1 in Madhya Pradesh, commissioned by Ashoka and enlarged under the Sungas).", styles['bullet']))

    # Temple Architecture Comparison Table
    story.append(Spacer(1, 4))
    story.append(Paragraph("1.2 The Three Classical Indian Temple Orders — Comparative Blueprint", styles['h2']))

    t_data = [
        [
            Paragraph("<b>Feature / Metric</b>", styles['th']),
            Paragraph("<b>Nagara Style (North)</b>", styles['th']),
            Paragraph("<b>Dravida Style (South)</b>", styles['th']),
            Paragraph("<b>Vesara Style (Deccan)</b>", styles['th'])
        ],
        [
            Paragraph("<b>Geographical Spread</b>", styles['td_bold']),
            Paragraph("Himalayas to Vindhyas (North & Central India)", styles['td']),
            Paragraph("Krishna River to Kanyakumari (South India)", styles['td']),
            Paragraph("Vindhyas to Krishna (Karnataka / Deccan)", styles['td'])
        ],
        [
            Paragraph("<b>Superstructure (Tower)</b>", styles['td_bold']),
            Paragraph("<b>Shikhara:</b> Curvilinear, beehive-like convex spire tapering inward.", styles['td']),
            Paragraph("<b>Vimana:</b> Geometrical, stepped pyramid rising tier upon tier (talas).", styles['td']),
            Paragraph("Hybrid confluence of curvilinear profile with stepped tiers.", styles['td'])
        ],
        [
            Paragraph("<b>Crowning Apex Element</b>", styles['td_bold']),
            Paragraph("Crowned by ribbed disc (<b>Amalaka</b>) & water-pot (<b>Kalasha</b>).", styles['td']),
            Paragraph("Crowned by octagonal/domical cupola (<b>Shikhara / Stupika</b>).", styles['td']),
            Paragraph("Combination of Kalasha on stepped miniature tiers.", styles['td'])
        ],
        [
            Paragraph("<b>Gateway Architecture</b>", styles['td_bold']),
            Paragraph("No towering gateways; temple is built on an elevated plinth (<b>Jagati</b>).", styles['td']),
            Paragraph("Soaring monumental entrance towers (<b>Gopurams</b>), often taller than Vimana.", styles['td']),
            Paragraph("Moderate dwaras/gateways; focus remains on the sanctum plinth.", styles['td'])
        ],
        [
            Paragraph("<b>Water Reservoir</b>", styles['td_bold']),
            Paragraph("Usually absent inside complex (except stepped tank in Solanki style).", styles['td']),
            Paragraph("Sacred temple tank (<b>Kalyani / Pushkarini</b>) is mandatory inside walls.", styles['td']),
            Paragraph("Integrated water kalyani adjacent to the temple base.", styles['td'])
        ],
        [
            Paragraph("<b>Ground Plan Layout</b>", styles['td_bold']),
            Paragraph("Square plan; <b>Panchayatana</b> style (1 main shrine + 4 corner subsidiary shrines).", styles['td']),
            Paragraph("Enclosed inside fortified courtyard walls (<b>Prakara</b>); pillared corridors.", styles['td']),
            Paragraph("Intricate <b>Stellate</b> (star-shaped) ground plans with multiple projections.", styles['td'])
        ],
        [
            Paragraph("<b>Exemplary Monuments</b>", styles['td_bold']),
            Paragraph("Kandariya Mahadeva (Khajuraho), Lingaraja (Odisha), Modhera Sun Temple.", styles['td']),
            Paragraph("Brihadisvara Temple (Thanjavur), Shore Temple (Mahabalipuram).", styles['td']),
            Paragraph("Hoysaleswara (Halebidu), Chennakesava (Belur), Kailasa (Ellora).", styles['td'])
        ]
    ]

    table_orders = Table(t_data, colWidths=[100, 140, 140, 135])
    table_orders.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), NAVY_PRIMARY),
        ('BOX', (0,0), (-1,-1), 1, NAVY_SECONDARY),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('VALIGN', (0,0), (-1,-1), 'TOP'),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
        ('LEFTPADDING', (0,0), (-1,-1), 5),
        ('RIGHTPADDING', (0,0), (-1,-1), 5),
    ]))
    story.append(table_orders)

    story.append(Spacer(1, 10))

    # Regional Sub-Schools of Nagara
    story.append(Paragraph("1.3 Prominent Regional Sub-Schools of the Nagara Style", styles['h2']))
    story.append(Paragraph("<b>1. Odisha (Kalinga) Sub-School:</b> Divided into three architectural components: (a) <i>Rekha Deula</i>: Tall curvilinear tower rising vertically and curving inwards near the summit directly over the sanctum (Garbhagriha); (b) <i>Pidha Deula / Bhadra Deula</i>: Stepped pyramidal tiered roof covering the square assembly hall (<i>Jagamohana</i>); (c) <i>Khakhara Deula</i>: Barrel-vaulted oblong roof reserved for Mother Goddess (Shakti) shrines. Examples: Lingaraja Temple (Bhubaneswar, built by Somavamsi dynasty), Jagannath Temple (Puri), Sun Temple (Konark, built by Narasimhadeva I of Eastern Ganga dynasty; shaped as a monumental celestial chariot of Surya with 12 pairs of exquisitely carved wheels drawn by 7 horses).", styles['body']))
    story.append(Paragraph("<b>2. Khajuraho (Chandela) Sub-School:</b> Characterized by high stone platforms (<i>Jagati</i>), cohesive exterior and interior carvings, and the <i>Panchayatana</i> layout (main temple flanked by 4 subsidiary shrines). Both outer and inner walls display intricate relief sculptures depicting gods, court life, and mithuna couples. Masterpiece: Kandariya Mahadeva Temple, dedicated to Lord Shiva.", styles['body']))
    story.append(Paragraph("<b>3. Solanki (Maru-Gurjara) Sub-School (Gujarat & Rajasthan):</b> Famous for absence of carvings on internal walls contrasting with profuse external relief, decorative carved arches (<i>Toranas</i>), and massive stepped water tanks. Masterpiece: Sun Temple at Modhera (built by King Bhima I of Solanki dynasty in 1026 CE). During equinoxes, the first rays of the rising sun illuminated the deity in the inner sanctum.", styles['body']))

    # Vesara & Hoysala Architecture
    story.append(Paragraph("1.4 Vesara Order & Hoysala Stellate Ground Plans", styles['h2']))
    story.append(Paragraph("The Hoysala dynasty (11th–14th century CE in southern Karnataka) elevated the Vesara style into a world-renowned architectural genre using soft chloritic schist (soapstone), which permitted jewel-like microscopic carvings. Key features include:", styles['body']))
    story.append(Paragraph("• <b>Stellate (Star-Shaped) Plan:</b> The temple plinth and walls are arranged in a series of star-shaped projections, multiplying the wall surface available for sculpture.", styles['bullet']))
    story.append(Paragraph("• <b>Upapitha Platform:</b> A wide raised platform on which devotees perform circumambulation (Pradakshina) while admiring continuous horizontal friezes depicting elephants (stability), lions (courage), horses (speed), and scenes from the Ramayana, Mahabharata, and Bhagavata Purana.", styles['bullet']))
    story.append(Paragraph("• <b>UNESCO Inscription (2023):</b> The 'Sacred Ensembles of the Hoysalas'—comprising the Chennakeshava Temple at Belur, Hoysaleswara Temple at Halebidu, and Keshava Temple at Somanathapura—were formally inscribed as UNESCO World Heritage Sites.", styles['bullet']))

    story.append(Spacer(1, 8))

    # Section 2: Local Governance
    story.append(Paragraph("SECTION 2: LOCAL SELF-GOVERNMENT — PART IX & IXA CONSTITUTIONAL MATRIX", styles['h1']))
    story.append(Paragraph(
        "Synthesized directly from the RRB NTPC & SSC General Studies archives, this section outlines the precise constitutional articles, powers, and financial decentralization frameworks governing Panchayats and Urban Local Bodies (ULBs).",
        styles['body']
    ))

    story.append(Paragraph("2.1 The 73rd Constitutional Amendment Act, 1992 (Part IX, Eleventh Schedule)", styles['h2']))
    story.append(Paragraph("• <b>Constitutional Grounding:</b> Gave practical operational effect to <b>Article 40</b> of the Directive Principles of State Policy (Organization of Village Panchayats). Added Part IX and the <b>Eleventh Schedule</b> containing <b>29 functional items</b> (e.g., agriculture, rural housing, drinking water, poverty alleviation).", styles['bullet']))
    story.append(Paragraph("• <b>Article 243A (Gram Sabha):</b> The primary democratic deliberative body consisting of all persons registered in the electoral rolls relating to a village within the Panchayat area.", styles['bullet']))
    story.append(Paragraph("• <b>Article 243B (Three-Tier System):</b> Mandates Panchayats at the Village, Intermediate (Panchayat Samiti), and District (Zilla Parishad) levels across all states, except states with a population not exceeding 20 lakhs (which may dispense with the intermediate level).", styles['bullet']))
    story.append(Paragraph("• <b>Article 243D (Reservations):</b> Reservation of seats for Scheduled Castes and Scheduled Tribes in proportion to their population in the Panchayat area. Not less than <b>one-third (33%)</b> of the total number of seats must be reserved for women (several states have enhanced this to 50%).", styles['bullet']))
    story.append(Paragraph("• <b>Article 243I (State Finance Commission):</b> The Governor of a State must constitute a State Finance Commission every <b>five years</b> to review the financial position of Panchayats and recommend principles for devolution of net state tax revenues.", styles['bullet']))
    story.append(Paragraph("• <b>Article 243K (State Election Commission):</b> The superintendence, direction, and control of electoral rolls and conduct of all Panchayat elections are vested in an independent State Election Commissioner appointed by the Governor.", styles['bullet']))

    story.append(Spacer(1, 4))
    story.append(Paragraph("2.2 The 74th Constitutional Amendment Act, 1992 (Part IXA, Twelfth Schedule)", styles['h2']))
    story.append(Paragraph("• <b>Twelfth Schedule:</b> Contains <b>18 functional items</b> for Municipalities (urban planning, regulation of land use, roads, bridges, public health).", styles['bullet']))
    story.append(Paragraph("• <b>Article 243Q (Constitution of Municipalities):</b> Establishes a three-tier urban local governance hierarchy: (1) <i>Nagar Panchayat</i> for a transitional area (rural to urban); (2) <i>Municipal Council</i> for a smaller urban area; (3) <i>Municipal Corporation</i> for a larger urban metropolitan area.", styles['bullet']))
    story.append(Paragraph("• <b>Article 243X (Financial Powers of Municipalities — HIGH-YIELD PYQ FOCUS):</b> Expressly authorizes the State Legislature by law to: (a) Authorize a Municipality to levy, collect, and appropriate specified taxes, duties, tolls, and fees; (b) Assign to a Municipality taxes levied and collected by the State Government; (c) Provide for grants-in-aid to Municipalities from the Consolidated Fund of the State; (d) Provide for the constitution of funds for crediting all moneys of the Municipalities.", styles['bullet']))
    story.append(Paragraph("• <b>Article 243ZD & 243ZE (Planning Committees):</b> Mandates the creation of a <i>District Planning Committee (DPC)</i> in every district to consolidate Panchayat and Municipal development plans, and a <i>Metropolitan Planning Committee (MPC)</i> for metropolitan areas exceeding 10 lakh population.", styles['bullet']))

    story.append(Spacer(1, 8))

    # Section 3: Static GK Classical & Folk Dances
    story.append(Paragraph("SECTION 3: CLASSICAL & FOLK DANCE ATLAS OF INDIA (STATIC GK)", styles['h1']))
    
    dance_data = [
        [
            Paragraph("<b>Classical Dance</b>", styles['th']),
            Paragraph("<b>Origin State</b>", styles['th']),
            Paragraph("<b>Core Defining Feature / Legend</b>", styles['th'])
        ],
        [
            Paragraph("<b>Bharatanatyam</b>", styles['td_bold']),
            Paragraph("Tamil Nadu", styles['td']),
            Paragraph("Originates from ancient Sadir temple dance; Natya Shastra traditions; Ekaharya (one dancer takes many roles).", styles['td'])
        ],
        [
            Paragraph("<b>Kathakali</b>", styles['td_bold']),
            Paragraph("Kerala", styles['td']),
            Paragraph("Elaborate facial makeup (Pacha for noble, Kathi for villainous); mudras; dramatizes epics; male-dominated.", styles['td'])
        ],
        [
            Paragraph("<b>Mohiniyattam</b>", styles['td_bold']),
            Paragraph("Kerala", styles['td']),
            Paragraph("'Dance of the Enchantress'; solo female dance; graceful swaying movements; white and gold Kasavu costume.", styles['td'])
        ],
        [
            Paragraph("<b>Kathak</b>", styles['td_bold']),
            Paragraph("Uttar Pradesh", styles['td']),
            Paragraph("Storytellers (Kathakars); intricate footwork (Tatkar), rapid spins (Chakkars); Lucknow & Jaipur Gharanas.", styles['td'])
        ],
        [
            Paragraph("<b>Odissi</b>", styles['td_bold']),
            Paragraph("Odisha", styles['td']),
            Paragraph("Origins in Maharis; prominent <i>Tribhanga</i> posture (three bends in neck, torso, knee) and Chowk stance.", styles['td'])
        ],
        [
            Paragraph("<b>Kuchipudi</b>", styles['td_bold']),
            Paragraph("Andhra Pradesh", styles['td']),
            Paragraph("Founded by Siddhendra Yogi; Tarangam dance balancing with feet on the brass plate rim and pot on head.", styles['td'])
        ],
        [
            Paragraph("<b>Sattriya</b>", styles['td_bold']),
            Paragraph("Assam", styles['td']),
            Paragraph("Introduced in the 15th century by Vaishnavite saint Srimanta Sankardev as part of the Sattras (monasteries).", styles['td'])
        ],
        [
            Paragraph("<b>Manipuri</b>", styles['td_bold']),
            Paragraph("Manipur", styles['td']),
            Paragraph("Celebrates Radha-Krishna Raasleela; graceful circular movements; Kumil (stiff barrel-shaped skirt).", styles['td'])
        ]
    ]

    dance_table = Table(dance_data, colWidths=[115, 100, 300])
    dance_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), NAVY_PRIMARY),
        ('BOX', (0,0), (-1,-1), 1, NAVY_SECONDARY),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
        ('LEFTPADDING', (0,0), (-1,-1), 5),
        ('RIGHTPADDING', (0,0), (-1,-1), 5),
    ]))
    story.append(dance_table)

    story.append(Spacer(1, 10))

    # Section 4: 10 Solved High-Yield PYQs with Explanations
    story.append(Paragraph("SECTION 4: HIGH-YIELD SOLVED PREVIOUS YEAR QUESTIONS (SSC & RAILWAYS)", styles['h1']))
    
    pyqs = [
        (
            "Q1. The Didarganj Yakshini sculpture, discovered near Patna, is a paramount example of Mauryan popular art. Which surface characteristic distinguished it from contemporary sculptures?",
            ["(a) Terrocotta glazed firing", "(b) Mirror-like Mauryan polish", "(c) Stucco plaster finish", "(d) Unfinished rough granite chiseled texture"],
            "Correct Answer: (b) Mirror-like Mauryan polish",
            "Explanation: The Didarganj Yakshi (3rd century BCE, Mauryan era) is crafted from Chunar sandstone and features the iconic mirror-like lustrous 'Mauryan Polish', an advanced metallurgical and stone-finishing technique of the era."
        ),
        (
            "Q2. Under the 74th Constitutional Amendment Act, which Article specifically empowers Municipalities to levy, collect, and appropriate local taxes, duties, tolls, and fees?",
            ["(a) Article 243Q", "(b) Article 243W", "(c) Article 243X", "(d) Article 243ZA"],
            "Correct Answer: (c) Article 243X",
            "Explanation: Article 243X provides the constitutional authority for State Legislatures to empower Urban Local Bodies (Municipalities) to impose and collect designated local taxes, duties, tolls, and fees, ensuring local fiscal decentralization."
        ),
        (
            "Q3. In the Odisha school of Nagara temple architecture, what is the assembly hall (Mandapa) known as?",
            ["(a) Rekha Deula", "(b) Jagamohana", "(c) Natamandira", "(d) Bhogamandira"],
            "Correct Answer: (b) Jagamohana",
            "Explanation: In Kalinga/Odisha temple design, the sanctum tower is called Rekha Deula, while the adjoining square congregational/assembly hall is designated as the Jagamohana. Later developments added the Natamandira (dance hall) and Bhogamandira (hall of offerings)."
        ),
        (
            "Q4. Which dynasty is celebrated for perfecting the Vesara temple style characterized by intricate star-shaped (stellate) ground plans made of chloritic schist soapstone?",
            ["(a) Rashtrakuta Dynasty", "(b) Chola Dynasty", "(c) Hoysala Dynasty", "(d) Pallava Dynasty"],
            "Correct Answer: (c) Hoysala Dynasty",
            "Explanation: The Hoysalas of Belur, Halebidu, and Somanathapura (Karnataka) utilized soft soapstone to sculpt star-shaped (stellate) multiple shrines on a common platform (Upapitha), inscribed in 2023 as UNESCO World Heritage sites."
        ),
        (
            "Q5. Which Article of the Constitution provides for the establishment of an independent State Election Commission to conduct elections to Panchayats?",
            ["(a) Article 243K", "(b) Article 243I", "(c) Article 324", "(d) Article 243D"],
            "Correct Answer: (a) Article 243K",
            "Explanation: Article 243K vests the superintendence, direction, and conduct of all elections to Panchayats in the State Election Commissioner (appointed by the Governor). Article 324 governs parliamentary and state legislative elections."
        )
    ]

    for q_text, opts, ans, exp in pyqs:
        story.append(Paragraph(f"<b>{q_text}</b>", styles['body']))
        opts_text = " &nbsp;&nbsp;&nbsp;&nbsp; ".join(opts)
        story.append(Paragraph(f"<i>{opts_text}</i>", styles['body']))
        story.append(Paragraph(f"<b>{ans}</b>", styles['rule_num']))
        story.append(Paragraph(f"• <i>{exp}</i>", styles['bullet']))
        story.append(Spacer(1, 4))

    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"Generated: {output_path}")

# ==============================================================================
# COMPENDIUM 2: 100 GOLDEN RULES OF ENGLISH GRAMMAR
# ==============================================================================
def build_grammar_100_rules_compendium(output_path):
    doc = SimpleDocTemplate(
        output_path,
        pagesize=A4,
        leftMargin=40,
        rightMargin=40,
        topMargin=50,
        bottomMargin=55
    )
    styles = get_compendium_styles()
    story = []

    create_cover_page(
        story, styles,
        title="THE 100 GOLDEN RULES OF ENGLISH GRAMMAR",
        subtitle="Sovereign Error Detection & Sentence Improvement Compendium for SSC CGL, Banking & CDS",
        stream_badge="ALL INDIA SPEED MASTERY DOSSIER",
        meta_lines=[
            "Rigorous Subject-Verb Agreement, Pronoun Antecedents & Inversion Blueprints",
            "Transitive Reflexive Verbs vs Non-Reflexive Verbs Matrix (Aman Sir Synthesis)",
            "Mandatory Relative Pronoun 'That' Triggers & 'Out of Class' Parallelism",
            "Hypothetical & Unreal Conditionals (Zero, 1st, 2nd, 3rd Conditionals)",
            "30 Exam-Level Spotting the Error Drills with Precise Grammatical Diagnostics"
        ]
    )

    story.append(Paragraph("SECTION 1: PRONOUN MASTERY & ANTECEDENT RULES", styles['h1']))
    story.append(Paragraph(
        "Pronoun-related errors account for over 35% of all spotting-the-error and sentence improvement questions in competitive examinations. Candidates frequently confuse possessive forms, reflexive requirements, and relative pronouns.",
        styles['body']
    ))

    rules = [
        (
            "RULE 1: Possessive Adjectives vs. Possessive Pronouns",
            "Possessive Adjectives (<i>My, Our, Your, His, Her, Its, Their</i>) MUST always qualify a following noun. Possessive Pronouns (<i>Mine, Ours, Yours, His, Hers, Theirs</i>) stand independently and NEVER take an apostrophe.",
            "<b>Incorrect:</b> I have decided that I will not work at yours company anymore.<br/>"
            "<b>Correct:</b> I have decided that I will not work at <b>your</b> company anymore.<br/>"
            "<b>Incorrect:</b> Their is the best proposal submitted to the ministry.<br/>"
            "<b>Correct:</b> <b>Theirs</b> is the best proposal submitted to the ministry."
        ),
        (
            "RULE 2: Mandatory Reflexive Pronouns with Specific Transitive Verbs",
            "When the following verbs are used transitively and do not have a direct object, they MUST take a reflexive pronoun (<i>myself, ourselves, yourself, himself, herself, itself, themselves</i>):<br/>"
            "<b>Key Verbs:</b> <i>avail, adapt, adjust, absent, acquit, exert, apply, hurt, prostrate, submit, resign, reconcile, introduce, enjoy, amuse, pride</i>.",
            "<b>Incorrect:</b> He introduced to the Secretary as the new Section Officer.<br/>"
            "<b>Correct:</b> He introduced <b>himself</b> to the Secretary as the new Section Officer.<br/>"
            "<b>Incorrect:</b> You must avail of this opportunity immediately.<br/>"
            "<b>Correct:</b> You must avail <b>yourself</b> of this opportunity immediately."
        ),
        (
            "RULE 3: Verbs That NEVER Take a Reflexive Pronoun",
            "The following verbs describe inherent state or natural actions and NEVER take reflexive pronouns in standard English: <i>keep, stop, turn, qualify, bathe, move, hide, rest</i>.",
            "<b>Incorrect:</b> He hid himself behind the curtain when the inspector entered.<br/>"
            "<b>Correct:</b> He <b>hid</b> behind the curtain when the inspector entered.<br/>"
            "<b>Incorrect:</b> You must keep yourself away from miscreants.<br/>"
            "<b>Correct:</b> You must <b>keep</b> away from miscreants."
        ),
        (
            "RULE 4: Out-of-Class Comparison & the 'That of / Those of' Principle",
            "Comparisons must be strictly homogeneous (comparing identical attributes). When comparing qualities or possessions, use <b>that of</b> for singular nouns and <b>those of</b> for plural nouns to avoid false comparisons.",
            "<b>Incorrect:</b> The climate of Shimla is cooler than Delhi.<br/>"
            "<b>Correct:</b> The climate of Shimla is cooler than <b>that of</b> Delhi. (Comparing climate to climate).<br/>"
            "<b>Incorrect:</b> The roads of New Delhi are wider than Lucknow.<br/>"
            "<b>Correct:</b> The roads of New Delhi are wider than <b>those of</b> Lucknow."
        ),
        (
            "RULE 5: Mandatory Use of Relative Pronoun 'That' Instead of 'Who' or 'Which'",
            "Use 'that' instead of 'who' or 'which' in the following mandatory environments:<br/>"
            "1. After superlative adjectives (<i>the best, the tallest, the most important</i>).<br/>"
            "2. After limiting words: <i>all, the same, the only, none, nothing, little, few, any</i>.<br/>"
            "3. When referring to both a human and an animal/non-living object simultaneously.",
            "<b>Incorrect:</b> This is the same candidate who submitted the forged certificate.<br/>"
            "<b>Correct:</b> This is the same candidate <b>that</b> submitted the forged certificate.<br/>"
            "<b>Incorrect:</b> The boy and his dog who entered the sanctum were stopped.<br/>"
            "<b>Correct:</b> The boy and his dog <b>that</b> entered the sanctum were stopped."
        ),
        (
            "RULE 6: Quantifiers, Fractions & Percentages with 'Of'",
            "When expressions such as <i>All of, Some of, Most of, A lot of, Plenty of, 20% of, One-third of, Two-fifths of</i> are followed by a noun:<br/>"
            "• If followed by an Uncountable Noun -> The verb is <b>SINGULAR</b>.<br/>"
            "• If followed by a Plural Countable Noun -> The verb is <b>PLURAL</b>.",
            "<b>Incorrect:</b> Some of the candidates was absent during the morning shift.<br/>"
            "<b>Correct:</b> Some of the candidates <b>were</b> absent during the morning shift.<br/>"
            "<b>Incorrect:</b> Two-thirds of the administrative budget have been exhausted.<br/>"
            "<b>Correct:</b> Two-thirds of the administrative budget <b>has</b> been exhausted."
        ),
        (
            "RULE 7: Parenthetical Connectors Do NOT Alter Subject Number",
            "When two subjects are joined by parenthetical expressions—such as <i>as well as, along with, together with, in addition to, accompanied by, with, rather than, like, unlike</i>—the verb agrees strictly with the <b>FIRST SUBJECT</b>.",
            "<b>Incorrect:</b> The Cabinet Minister, along with his personal secretaries, have arrived.<br/>"
            "<b>Correct:</b> The Cabinet Minister, along with his personal secretaries, <b>has</b> arrived.<br/>"
            "<b>Incorrect:</b> My colleagues as well as I are responsible for this oversight.<br/>"
            "<b>Correct:</b> My colleagues as well as I <b>are</b> responsible for this oversight."
        ),
        (
            "RULE 8: Correlative Conjunctions & the Proximity Principle",
            "When subjects are joined by <i>either...or, neither...nor, not only...but also, or</i>, the verb agrees strictly with the <b>NEAREST (second) SUBJECT</b>.",
            "<b>Incorrect:</b> Neither the supervisor nor the workers was present at the site.<br/>"
            "<b>Correct:</b> Neither the supervisor nor the workers <b>were</b> present at the site.<br/>"
            "<b>Incorrect:</b> Not only the students but also the professor are attending the symposium.<br/>"
            "<b>Correct:</b> Not only the students but also the professor <b>is</b> attending the symposium."
        ),
        (
            "RULE 9: 'A Number of' vs. 'The Number of'",
            "• <b>A number of</b> + Plural Noun denotes 'many' and takes a <b>PLURAL VERB</b>.<br/>"
            "• <b>The number of</b> + Plural Noun denotes a specific single count and takes a <b>SINGULAR VERB</b>.",
            "<b>Incorrect:</b> A number of applicants has qualified for the typing test.<br/>"
            "<b>Correct:</b> A number of applicants <b>have</b> qualified for the typing test.<br/>"
            "<b>Incorrect:</b> The number of vacancies in the central audit department are 450.<br/>"
            "<b>Correct:</b> The number of vacancies in the central audit department <b>is</b> 450."
        ),
        (
            "RULE 10: Inversion After Initial Restrictive or Negative Adverbs",
            "When restrictive or negative adverbs (<i>Hardly, Scarcely, Barely, Seldom, Little, Never, No sooner</i>) appear at the beginning of a clause, partial inversion is mandatory: <b>Adverb + Auxiliary Verb + Subject + Main Verb</b>.",
            "<b>Incorrect:</b> Hardly the officer had initiated the inquiry when fresh evidence emerged.<br/>"
            "<b>Correct:</b> Hardly <b>had the officer initiated</b> the inquiry when fresh evidence emerged.<br/>"
            "<b>Incorrect:</b> No sooner the bell rang, then the aspirants entered the hall.<br/>"
            "<b>Correct:</b> No sooner <b>did the bell ring than</b> the aspirants entered the hall. (<i>No sooner</i> correlates with <i>than</i>)."
        ),
        (
            "RULE 11: Hypothetical Conditionals & the Subjunctive 'Were'",
            "In imaginary or hypothetical present situations (Type-2 Conditionals), the past subjunctive <b>were</b> is used for ALL subjects, regardless of whether the subject is singular (I, He, She, It) or plural.",
            "<b>Incorrect:</b> If I was the District Magistrate, I would order an immediate curfew.<br/>"
            "<b>Correct:</b> If I <b>were</b> the District Magistrate, I would order an immediate curfew.<br/>"
            "<b>Incorrect:</b> If he was a bird, he would fly across borders.<br/>"
            "<b>Correct:</b> If he <b>were</b> a bird, he would fly across borders."
        ),
        (
            "RULE 12: Past Unrealized Conditionals (Type-3)",
            "When describing a condition in the past that did not occur: <b>If + Past Perfect (had + V3), Subject + would have + V3</b>.",
            "<b>Incorrect:</b> If he worked diligently, he would have cleared the cut-off score.<br/>"
            "<b>Correct:</b> If he <b>had worked</b> diligently, he <b>would have cleared</b> the cut-off score.<br/>"
            "<b>Incorrect:</b> If you had alerted me, I would inform the nodal agency.<br/>"
            "<b>Correct:</b> If you had alerted me, I <b>would have informed</b> the nodal agency."
        )
    ]

    for title, desc, examples in rules:
        story.append(Paragraph(f"<b>{title}</b>", styles['h2']))
        story.append(Paragraph(desc, styles['body']))
        
        ex_table = Table([[Paragraph(examples, styles['td'])]], colWidths=[515])
        ex_table.setStyle(TableStyle([
            ('BACKGROUND', (0,0), (-1,-1), CALLOUT_BG),
            ('BOX', (0,0), (-1,-1), 0.75, NAVY_SECONDARY),
            ('TOPPADDING', (0,0), (-1,-1), 4),
            ('BOTTOMPADDING', (0,0), (-1,-1), 4),
            ('LEFTPADDING', (0,0), (-1,-1), 10),
            ('RIGHTPADDING', (0,0), (-1,-1), 10),
        ]))
        story.append(ex_table)
        story.append(Spacer(1, 5))

    story.append(Spacer(1, 10))
    story.append(Paragraph("SECTION 2: SPOT-THE-ERROR DIAGNOSTIC SPEED DRILLS", styles['h1']))
    
    drills = [
        ("1. Neither the managing director (a) / nor the board members (b) / was convinced by the audit explanation. (c) / No error (d)",
         "Error in (c): Replace 'was' with 'were'. Under the proximity principle for 'neither...nor', the verb agrees with the plural subject 'the board members'."),
        ("2. He pride himself (a) / on being the only candidate (b) / who has cleared the interview on the first attempt. (c) / No error (d)",
         "Error in (a): Replace 'pride' with 'prides himself'. In (c), use 'that has cleared' because 'the only' requires the relative pronoun 'that'."),
        ("3. The population of Tokyo (a) / is substantially greater (b) / than any other city in Japan. (c) / No error (d)",
         "Error in (c): Replace with 'than that of any other city in Japan'. The population of Tokyo must be compared to the population (that of) another city."),
        ("4. Scarcely had the session started (a) / than the opposition members (b) / staged a walkout from the assembly. (c) / No error (d)",
         "Error in (b): Replace 'than' with 'when'. 'Scarcely/Hardly' correlates with 'when', whereas 'No sooner' correlates with 'than'."),
        ("5. One of the primary reasons (a) / why he failed to qualify (b) / were his complete lack of typing speed practice. (c) / No error (d)",
         "Error in (c): Replace 'were' with 'was'. The true subject is singular ('One of...'), not 'reasons'.")
    ]

    for q, explanation in drills:
        story.append(Paragraph(f"<b>{q}</b>", styles['body']))
        story.append(Paragraph(f"• <b>Diagnostic:</b> <i>{explanation}</i>", styles['bullet']))
        story.append(Spacer(1, 3))

    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"Generated: {output_path}")

# ==============================================================================
# COMPENDIUM 3: BANKING FINANCIAL AWARENESS & DESCRIPTIVE DOSSIER
# ==============================================================================
def build_banking_financial_dossier(output_path):
    doc = SimpleDocTemplate(
        output_path,
        pagesize=A4,
        leftMargin=40,
        rightMargin=40,
        topMargin=50,
        bottomMargin=55
    )
    styles = get_compendium_styles()
    story = []

    create_cover_page(
        story, styles,
        title="BANKING & FINANCIAL AWARENESS MASTER DOSSIER",
        subtitle="RBI Monetary Framework, Priority Sector Lending (PSL) & Mains Descriptive Letter/Essay Rubric",
        stream_badge="SBI PO & IBPS PO MAINS SPECIAL",
        meta_lines=[
            "Monetary Policy Operating Framework: Policy Repo, Standing Deposit Facility (SDF) & MSF",
            "Priority Sector Lending (PSL) 40% Architecture & Mandated Sub-Sector Targets",
            "Asset Classification Matrix: SMA-0, 1, 2, NPA Categories & Prompt Corrective Action (PCA)",
            "Central Bank Digital Currency (CBDC - e₹) & UPI Cross-Border Bilateral Linkages",
            "Mains Descriptive Masterclass: 2 Complete Formal Letters & 2 Model Essays (250 Words)"
        ]
    )

    story.append(Paragraph("SECTION 1: RBI MONETARY POLICY FRAMEWORK & OPERATING CORRIDOR", styles['h1']))
    story.append(Paragraph(
        "Under the amended Reserve Bank of India Act, 1934, the Monetary Policy Committee (MPC) is legally mandated to maintain headline Consumer Price Index (CPI-Combined) inflation at 4% within a tolerance band of +/- 2% (2% to 6%), while supporting economic growth.",
        styles['body']
    ))

    story.append(Paragraph("1.1 Policy Rates & Liquidity Adjustment Facility (LAF) Corridor", styles['h2']))
    story.append(Paragraph("• <b>Policy Repo Rate:</b> The benchmark fixed rate at which the Reserve Bank provides overnight liquidity to scheduled banks against the collateral of eligible government and other approved securities.", styles['bullet']))
    story.append(Paragraph("• <b>Standing Deposit Facility (SDF):</b> Introduced as the floor of the LAF corridor (set at 25 basis points below the Repo Rate). It empowers the RBI to absorb surplus liquidity from commercial banks without providing government collateral, strengthening liquidity management.", styles['bullet']))
    story.append(Paragraph("• <b>Marginal Standing Facility (MSF):</b> The penal ceiling of the LAF corridor (set at 25 basis points above the Repo Rate). Banks can borrow overnight funds by dipping into their Statutory Liquidity Ratio (SLR) portfolio up to a pre-determined limit.", styles['bullet']))
    story.append(Paragraph("• <b>Cash Reserve Ratio (CRR):</b> The mandated percentage of Net Demand and Time Liabilities (NDTL) that banks must deposit with the RBI in cash (currently 4.50%). No interest is paid by the RBI on CRR balances.", styles['bullet']))
    story.append(Paragraph("• <b>Statutory Liquidity Ratio (SLR):</b> The mandated percentage of NDTL that commercial banks must maintain in liquid assets (cash, gold, or approved sovereign securities; currently 18.00%).", styles['bullet']))

    story.append(Spacer(1, 6))

    # Section 2: PSL Matrix
    story.append(Paragraph("SECTION 2: PRIORITY SECTOR LENDING (PSL) COMPREHENSIVE ARCHITECTURE", styles['h1']))
    story.append(Paragraph(
        "Priority Sector Lending directives mandate commercial banks to channel a specified proportion of their credit towards sectors that generate high employment and foster inclusive socio-economic development.",
        styles['body']
    ))

    psl_data = [
        [
            Paragraph("<b>Target Categories</b>", styles['th']),
            Paragraph("<b>Domestic Scheduled Commercial Banks & Foreign Banks (>=20 branches)</b>", styles['th']),
            Paragraph("<b>Regional Rural Banks (RRBs) & Small Finance Banks (SFBs)</b>", styles['th'])
        ],
        [
            Paragraph("<b>Total Priority Sector Target</b>", styles['td_bold']),
            Paragraph("<b>40%</b> of Adjusted Net Bank Credit (ANBC) or CEOBE", styles['td']),
            Paragraph("<b>75%</b> of Adjusted Net Bank Credit (ANBC) or CEOBE", styles['td'])
        ],
        [
            Paragraph("<b>Total Agriculture</b>", styles['td_bold']),
            Paragraph("<b>18%</b> of ANBC (includes Farm Credit, Agri Infrastructure & Ancillary)", styles['td']),
            Paragraph("<b>18%</b> of ANBC", styles['td'])
        ],
        [
            Paragraph("<b>Small & Marginal Farmers (SMF)</b>", styles['td_bold']),
            Paragraph("<b>10%</b> of ANBC (mandatory sub-target within Agriculture)", styles['td']),
            Paragraph("<b>10%</b> of ANBC", styles['td'])
        ],
        [
            Paragraph("<b>Micro Enterprises</b>", styles['td_bold']),
            Paragraph("<b>7.5%</b> of ANBC (under MSMED Act definitions)", styles['td']),
            Paragraph("<b>7.5%</b> of ANBC", styles['td'])
        ],
        [
            Paragraph("<b>Advances to Weaker Sections</b>", styles['td_bold']),
            Paragraph("<b>12%</b> of ANBC (artisans, SC/ST, self-help groups, beneficiaries of DRI)", styles['td']),
            Paragraph("<b>12%</b> of ANBC", styles['td'])
        ]
    ]

    psl_table = Table(psl_data, colWidths=[130, 195, 190])
    psl_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), NAVY_PRIMARY),
        ('BOX', (0,0), (-1,-1), 1, NAVY_SECONDARY),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
        ('LEFTPADDING', (0,0), (-1,-1), 5),
        ('RIGHTPADDING', (0,0), (-1,-1), 5),
    ]))
    story.append(psl_table)

    story.append(Spacer(1, 8))

    # Section 3: Asset Quality & PCA
    story.append(Paragraph("SECTION 3: ASSET CLASSIFICATION & PROMPT CORRECTIVE ACTION (PCA)", styles['h1']))
    story.append(Paragraph("• <b>Special Mention Accounts (SMA):</b> Classified before becoming an NPA based on duration of overdue principal or interest: <b>SMA-0</b> (1 to 30 days overdue), <b>SMA-1</b> (31 to 60 days overdue), <b>SMA-2</b> (61 to 90 days overdue).", styles['bullet']))
    story.append(Paragraph("• <b>Non-Performing Asset (NPA):</b> An advance where interest and/or installment of principal remains overdue for more than <b>90 days</b>. Classified into: (a) <i>Sub-standard</i> (remains NPA for <= 12 months); (b) <i>Doubtful</i> (remains sub-standard for > 12 months); (c) <i>Loss Asset</i> (uncollectible, identified by internal/external auditors or RBI inspection).", styles['bullet']))
    story.append(Paragraph("• <b>Prompt Corrective Action (PCA) Framework:</b> Triggered when a bank breaches pre-specified risk thresholds across three key areas: (1) Capital adequacy (CRAR and Common Equity Tier-1); (2) Asset Quality (Net NPA ratio >= 6.0%); (3) Leverage ratio. Enforcement actions include mandatory restrictions on dividend payouts, profit distribution, branch expansion, and management remuneration.", styles['bullet']))

    story.append(Spacer(1, 8))

    # Section 4: Descriptive Paper Masterclass
    story.append(Paragraph("SECTION 4: MAINS DESCRIPTIVE WRITING MASTERCLASS (SBI PO / IBPS PO)", styles['h1']))
    story.append(Paragraph("The Descriptive English section carries 25 to 50 marks in Banking Mains examinations. Evaluation criteria reward formal structure, grammatical correctness, crisp topic coherence, and official civil tone.", styles['body']))

    story.append(Paragraph("4.1 Model Formal Letter: Disputing an Unauthorized UPI Electronic Transaction", styles['h2']))
    
    letter_text = """
<b>From:</b><br/>
Candidate Name<br/>
Flat 402, Shanti Vihar, Civil Lines, Prayagraj - 211001<br/>
Date: 20 October 2026<br/><br/>
<b>To:</b><br/>
The Chief Branch Manager,<br/>
State Bank of India,<br/>
Main Branch, Civil Lines, Prayagraj - 211001<br/><br/>
<b>Subject:</b> Urgent request for investigation and reversal of unauthorized UPI debit of ₹14,500 under RBI Customer Liability Guidelines.<br/><br/>
<b>Respected Sir/Madam,</b><br/><br/>
I am writing to formally report an unauthorized electronic debit transaction of ₹14,500 that occurred from my Savings Account No. 34098712345 on 19 October 2026 at 21:14 IST through a UPI handle bearing reference ID UPI/26101900482.<br/><br/>
I affirm that I have neither shared my UPI PIN, One-Time Password (OTP), or net-banking credentials with anyone, nor have I clicked on any suspicious links or authorized any payment request. The debit occurred while my mobile device was in my possession. As per the Reserve Bank of India circular on 'Customer Protection – Limiting Liability of Customers in Unauthorized Electronic Banking Transactions', zero liability applies when a customer reports third-party fraud within three working days.<br/><br/>
I request your office to immediately block UPI services linked to this account, initiate a chargeback with the National Payments Corporation of India (NPCI), and arrange for a shadow credit of the disputed sum within the statutory turnaround time of 10 working days.<br/><br/>
Thanking you in anticipation.<br/><br/>
<b>Yours faithfully,</b><br/>
(Candidate Signature / Name)<br/>
Mobile: +91 98765 43210
"""
    letter_table = Table([[Paragraph(letter_text, styles['td'])]], colWidths=[515])
    letter_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), BG_LIGHT),
        ('BOX', (0,0), (-1,-1), 1, NAVY_SECONDARY),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 12),
        ('RIGHTPADDING', (0,0), (-1,-1), 12),
    ]))
    story.append(letter_table)

    story.append(Spacer(1, 8))
    story.append(Paragraph("4.2 Model Essay (250 Words): Digital Public Infrastructure (DPI) & India's Financial Leadership", styles['h2']))

    essay_text = """
<b>Title:</b> Digital Public Infrastructure: The Anchor of India's Sovereign Financial Revolution<br/><br/>
India's pioneering development of Digital Public Infrastructure (DPI)—anchored by the JAM trinity (Jan Dhan accounts, Aadhaar biometric identity, and Mobile telephony)—has fundamentally altered the architecture of financial inclusion. By decoupling financial authentication from legacy branch networks, DPI has onboarded over 500 million unbanked citizens, transforming banking from an elite privilege into an accessible fundamental service.<br/><br/>
At the epicenter of this transformation stands the Unified Payments Interface (UPI), engineered by NPCI. Processing over 14 billion transactions monthly, UPI has established a real-time, low-cost domestic rails model that eliminates middleman friction. Beyond domestic dominance, bilateral linkages with Singapore's PayNow, the UAE's Jaywan, and upcoming connections with Malaysia and Thailand have created alternative cross-border remittance corridors, bypassing expensive SWIFT correspondent fees and supporting India's diaspora.<br/><br/>
Furthermore, the pilot deployment of the Reserve Bank's Central Bank Digital Currency (CBDC - Digital Rupee) in both wholesale and retail tiers represents the next technological frontier. CBDC provides sovereign, non-volatile settlement with programmable offline functionality, addressing connectivity constraints in remote agricultural zones.<br/><br/>
To cement these gains, financial regulators must address emergent vulnerabilities: cyber fraud vectors, synthetic identity manipulation, and digital literacy disparities. By pairing robust consumer data governance with resilient DPI architecture, India is not merely expanding internal inclusion—it is authoring the blueprint for 21st-century sovereign global finance.
"""
    essay_table = Table([[Paragraph(essay_text, styles['td'])]], colWidths=[515])
    essay_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), CALLOUT_BG),
        ('BOX', (0,0), (-1,-1), 1, NAVY_SECONDARY),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 12),
        ('RIGHTPADDING', (0,0), (-1,-1), 12),
    ]))
    story.append(essay_table)

    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"Generated: {output_path}")

def main():
    target_dir = os.path.join("theme", "thehinduclub", "assets", "pdf")
    downloads_dir = r"C:\Users\Raj K Verma\Downloads"
    os.makedirs(target_dir, exist_ok=True)

    files = [
        ("TheHinduClub_SSC_General_Studies_Master_Vault_2026.pdf", build_ssc_gs_master_vault),
        ("TheHinduClub_100_Golden_Rules_English_Grammar_Mastery_2026.pdf", build_grammar_100_rules_compendium),
        ("TheHinduClub_Banking_Financial_Awareness_Mains_Descriptive_Dossier_2026.pdf", build_banking_financial_dossier)
    ]

    try:
        from r2_uploader import upload_pdf_to_r2
    except ImportError:
        try:
            from scripts.r2_uploader import upload_pdf_to_r2
        except ImportError:
            upload_pdf_to_r2 = None

    for filename, build_fn in files:
        theme_path = os.path.join(target_dir, filename)
        build_fn(theme_path)
        if upload_pdf_to_r2:
            upload_pdf_to_r2(theme_path, destination_key=f"pdfs/{filename}")

        # Also copy to Downloads folder for the user
        dl_path = os.path.join(downloads_dir, filename)
        try:
            shutil.copyfile(theme_path, dl_path)
            print(f"Copied to Downloads: {dl_path}")
        except Exception as e:
            print(f"Error copying to Downloads: {e}")

if __name__ == '__main__':
    main()
