"""
The Hindu Club — Additional Sovereign Academic Compendiums Generator
Generates:
1. TheHinduClub_Advance_Maths_Formula_Vault_2026.pdf
2. TheHinduClub_Railway_General_Science_Master_Dossier_2026.pdf
3. TheHinduClub_UPSC_Prelims_Mains_Editorial_Compendium_2026.pdf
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

sys.stdout.reconfigure(encoding='utf-8')

NAVY_PRIMARY = colors.HexColor('#0B1C3D')
NAVY_SECONDARY = colors.HexColor('#1E3A8A')
GOLD_ACCENT = colors.HexColor('#D97706')
EMERALD_GREEN = colors.HexColor('#059669')
SLATE_TEXT = colors.HexColor('#1E293B')
SLATE_MUTED = colors.HexColor('#64748B')
BG_LIGHT = colors.HexColor('#F8FAFC')
BORDER_LIGHT = colors.HexColor('#CBD5E1')
CALLOUT_BG = colors.HexColor('#EFF6FF')

class NumberedCanvas(canvas.Canvas):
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
        if self._pageNumber == 1:
            return

        self.saveState()
        self.setFont("Helvetica-Bold", 36)
        self.setFillColor(colors.HexColor('#E2E8F0'), alpha=0.22)
        self.translate(300, 420)
        self.rotate(45)
        self.drawCentredString(0, 0, "THE HINDU CLUB")
        self.setFont("Helvetica-Bold", 11)
        self.drawCentredString(0, -22, "SOVEREIGN ACADEMIC DOSSIER • 2026")
        self.restoreState()

        # Running Header
        self.setFont("Helvetica-Bold", 8)
        self.setFillColor(NAVY_PRIMARY)
        self.drawString(40, 810, "THE HINDU CLUB — SOVEREIGN EXAMINATION DOSSIER")
        self.setFont("Helvetica", 8)
        self.setFillColor(SLATE_MUTED)
        self.drawRightString(555, 810, "ALL INDIA COMPETITIVE EXAMINATION BENCHMARK")

        self.setStrokeColor(BORDER_LIGHT)
        self.setLineWidth(0.75)
        self.line(40, 804, 555, 804)

        # Running Footer
        self.setStrokeColor(BORDER_LIGHT)
        self.setLineWidth(0.75)
        self.line(40, 45, 555, 45)

        self.setFont("Helvetica", 7.5)
        self.setFillColor(SLATE_MUTED)
        self.drawString(40, 32, "© 2026 The Hindu Club (thehindu.club). Authorized educational material under Sec 52 Indian Copyright Act.")
        page_str = f"Page {self._pageNumber} of {page_count}"
        self.setFont("Helvetica-Bold", 8)
        self.setFillColor(NAVY_PRIMARY)
        self.drawRightString(555, 32, page_str)

def get_compendium_styles():
    styles = getSampleStyleSheet()
    title_cover = ParagraphStyle(
        'CoverTitle', parent=styles['Normal'],
        fontName='Helvetica-Bold', fontSize=21, leading=27,
        textColor=NAVY_PRIMARY, alignment=1, spaceAfter=10
    )
    subtitle_cover = ParagraphStyle(
        'CoverSubtitle', parent=styles['Normal'],
        fontName='Helvetica', fontSize=10.5, leading=15,
        textColor=GOLD_ACCENT, alignment=1, spaceAfter=15
    )
    badge_cover = ParagraphStyle(
        'CoverBadge', parent=styles['Normal'],
        fontName='Helvetica-Bold', fontSize=8.5, leading=12,
        textColor=colors.white, alignment=1
    )
    h1_style = ParagraphStyle(
        'H1_Custom', parent=styles['Normal'],
        fontName='Helvetica-Bold', fontSize=12.5, leading=16,
        textColor=NAVY_PRIMARY, spaceBefore=14, spaceAfter=6, keepWithNext=True
    )
    h2_style = ParagraphStyle(
        'H2_Custom', parent=styles['Normal'],
        fontName='Helvetica-Bold', fontSize=10, leading=14,
        textColor=NAVY_SECONDARY, spaceBefore=10, spaceAfter=4, keepWithNext=True
    )
    body_style = ParagraphStyle(
        'Body_Custom', parent=styles['Normal'],
        fontName='Helvetica', fontSize=8.5, leading=12,
        textColor=SLATE_TEXT, spaceAfter=6
    )
    callout_style = ParagraphStyle(
        'Callout_Custom', parent=styles['Normal'],
        fontName='Helvetica-Bold', fontSize=8.5, leading=12,
        textColor=NAVY_PRIMARY
    )
    th_style = ParagraphStyle(
        'TH_Custom', parent=styles['Normal'],
        fontName='Helvetica-Bold', fontSize=8, leading=11,
        textColor=colors.white, alignment=1
    )
    td_style = ParagraphStyle(
        'TD_Custom', parent=styles['Normal'],
        fontName='Helvetica', fontSize=7.5, leading=10.5,
        textColor=SLATE_TEXT
    )
    td_bold = ParagraphStyle(
        'TDBold_Custom', parent=styles['Normal'],
        fontName='Helvetica-Bold', fontSize=7.5, leading=10.5,
        textColor=NAVY_PRIMARY
    )
    return {
        'cover_title': title_cover, 'cover_subtitle': subtitle_cover, 'cover_badge': badge_cover,
        'h1': h1_style, 'h2': h2_style, 'body': body_style, 'callout': callout_style,
        'th': th_style, 'td': td_style, 'td_bold': td_bold
    }

def add_executive_cover(story, styles, title, subtitle, doc_ref, target_exams):
    story.append(Spacer(1, 25))
    badge_data = [[Paragraph("🏛️ THE HINDU CLUB • SOVEREIGN ACADEMIC COMPENDIUM", styles['cover_badge'])]]
    badge_table = Table(badge_data, colWidths=[515])
    badge_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), NAVY_PRIMARY),
        ('ALIGN', (0,0), (-1,-1), 'CENTER'),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('BOX', (0,0), (-1,-1), 1, NAVY_PRIMARY),
    ]))
    story.append(badge_table)
    story.append(Spacer(1, 15))
    story.append(Paragraph(title, styles['cover_title']))
    story.append(Paragraph(subtitle, styles['cover_subtitle']))
    story.append(HRFlowable(width="100%", thickness=1.5, color=GOLD_ACCENT, spaceBefore=4, spaceAfter=14))

    meta_content = [
        [Paragraph("<b>Publisher:</b>", styles['td_bold']), Paragraph("The Hindu Club Academic Research Directorate", styles['td']),
         Paragraph("<b>Edition:</b>", styles['td_bold']), Paragraph("Official 2026 Benchmark Edition", styles['td'])],
        [Paragraph("<b>Document Ref:</b>", styles['td_bold']), Paragraph(doc_ref, styles['td']),
         Paragraph("<b>Target Exams:</b>", styles['td_bold']), Paragraph(target_exams, styles['td'])],
        [Paragraph("<b>Statutory Protection:</b>", styles['td_bold']), Paragraph("Sec 52 Indian Copyright Act (Educational Fair Dealing)", styles['td']),
         Paragraph("<b>Verification:</b>", styles['td_bold']), Paragraph("100% Commission Syllabus Compliant", styles['td'])]
    ]
    meta_table = Table(meta_content, colWidths=[90, 167, 90, 168])
    meta_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), BG_LIGHT),
        ('BOX', (0,0), (-1,-1), 0.75, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 4),
        ('BOTTOMPADDING', (0,0), (-1,-1), 4),
        ('LEFTPADDING', (0,0), (-1,-1), 8),
        ('RIGHTPADDING', (0,0), (-1,-1), 8),
    ]))
    story.append(meta_table)
    story.append(Spacer(1, 14))

# -------------------------------------------------------------
# 1. ADVANCE MATHS FORMULA VAULT
# -------------------------------------------------------------
def build_advance_maths_vault(output_path):
    doc = SimpleDocTemplate(output_path, pagesize=A4, leftMargin=40, rightMargin=40, topMargin=45, bottomMargin=45)
    styles = get_compendium_styles()
    story = []

    add_executive_cover(
        story, styles,
        "ADVANCE MATHEMATICS MASTER FORMULA VAULT",
        "Algebra, Geometry, Circles, Triangles & Coordinate Theorems for SSC CGL Tier-1/Tier-2 & Railways",
        "THC-MATHS-FRB-2026-V1",
        "SSC CGL Tier-1/2, CHSL, CPO, RRB NTPC CBT-1/2"
    )

    story.append(Paragraph("1. High-Yield Algebraic Identities & Power Recursion", styles['h1']))
    story.append(Paragraph("Master algebraic transformations tested consistently in SSC CGL Tier-2 and RRB NTPC exams:", styles['body']))

    algebra_rows = [
        [Paragraph("Condition / Form", styles['th']), Paragraph("Expansion / Transformation Formula", styles['th']), Paragraph("Exam Application & Short-trick", styles['th'])],
        [Paragraph("<b>Basic Expansion</b>", styles['td_bold']), Paragraph("(a + b + c)² = a² + b² + c² + 2(ab + bc + ca)", styles['td']), Paragraph("Substitute ab + bc + ca = 0 to obtain a² + b² + c² = (a+b+c)².", styles['td'])],
        [Paragraph("<b>Euler Sum Form</b>", styles['td_bold']), Paragraph("a³ + b³ + c³ - 3abc = (a+b+c)(a² + b² + c² - ab - bc - ca)<br/>= <b>½(a+b+c)[(a-b)² + (b-c)² + (c-a)²]</b>", styles['td']), Paragraph("If a+b+c = 0 or a = b = c, then <b>a³ + b³ + c³ = 3abc</b>. Crucial for Tier-2 consecutive integers.", styles['td'])],
        [Paragraph("<b>Reciprocal x + 1/x = k</b>", styles['td_bold']), Paragraph("• x² + 1/x² = k² - 2<br/>• x³ + 1/x³ = k³ - 3k<br/>• x⁴ + 1/x⁴ = (k² - 2)² - 2<br/>• x⁵ + 1/x⁵ = (x²+1/x²)(x³+1/x³) - (x+1/x)", styles['td']), Paragraph("If x + 1/x = 1 ⇒ x³ = -1<br/>If x + 1/x = 2 ⇒ x = 1<br/>If x + 1/x = √3 ⇒ x⁶ = -1", styles['td'])],
        [Paragraph("<b>Symmetric Difference</b>", styles['td_bold']), Paragraph("(x - 1/x = m)<br/>• x² + 1/x² = m² + 2<br/>• x³ - 1/x³ = m³ + 3m", styles['td']), Paragraph("Relation between sums:<br/>(x - 1/x)² = (x + 1/x)² - 4", styles['td'])]
    ]
    t_alg = Table(algebra_rows, colWidths=[105, 235, 175])
    t_alg.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), NAVY_PRIMARY),
        ('BOX', (0,0), (-1,-1), 1, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_alg)

    story.append(Spacer(1, 10))
    story.append(Paragraph("2. Triangle Centers & Pure Geometry Theorems", styles['h1']))
    story.append(Paragraph("Geometric relationships governing medians, angle bisectors, and perpendiculars:", styles['body']))

    geom_rows = [
        [Paragraph("Triangle Center / Theorem", styles['th']), Paragraph("Governing Formula / Property", styles['th']), Paragraph("Critical Exam Takeaway", styles['th'])],
        [Paragraph("<b>Incenter (I)</b><br/>Intersection of Angle Bisectors", styles['td_bold']), Paragraph("• ∠BIC = 90° + ∠A / 2<br/>• Inradius <b>r = Δ / s</b> (where s = semi-perimeter)<br/>• For Right Triangle: <b>r = (a + b - c) / 2</b>", styles['td']), Paragraph("Incenter is equidistant from all three sides. Tangent touchpoints create equal segments.", styles['td'])],
        [Paragraph("<b>Circumcenter (O)</b><br/>Intersection of Perpendicular Bisectors", styles['td_bold']), Paragraph("• ∠BOC = 2∠A<br/>• Circumradius <b>R = abc / (4Δ)</b><br/>• For Right Triangle: <b>R = Hypotenuse / 2</b>", styles['td']), Paragraph("Circumcenter is equidistant from all three vertices. In right triangle, midpoint of hypotenuse.", styles['td'])],
        [Paragraph("<b>Orthocenter (H)</b><br/>Intersection of Altitudes", styles['td_bold']), Paragraph("• ∠BHC = 180° - ∠A<br/>• For Right Triangle: Orthocenter lies exactly on the vertex with 90°.", styles['td']), Paragraph("Distance between H and O: In equilateral triangle, H, G, I, and O coincide.", styles['td'])],
        [Paragraph("<b>Centroid (G)</b><br/>Intersection of Medians", styles['td_bold']), Paragraph("• Divides each median in <b>2 : 1</b> ratio<br/>• <b>Appollonius Theorem:</b> AB² + AC² = 2(AD² + BD²)<br/>• Area of 3 medians triangle: Δ_orig = 4/3 × Δ_medians", styles['td']), Paragraph("Medians divide triangle into 6 equal areas. Centroid divides triangle into 3 equal areas.", styles['td'])],
        [Paragraph("<b>Euler Line Property</b>", styles['td_bold']), Paragraph("Orthocenter (H), Centroid (G), and Circumcenter (O) are collinear: <b>HG : GO = 2 : 1</b>", styles['td']), Paragraph("Tested directly in SSC CGL Tier-2 2024 & 2025 shift questions.", styles['td'])]
    ]
    t_geom = Table(geom_rows, colWidths=[120, 225, 170])
    t_geom.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), NAVY_SECONDARY),
        ('BOX', (0,0), (-1,-1), 1, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_geom)

    story.append(Spacer(1, 10))
    story.append(Paragraph("3. Circles, Tangents & Cyclic Quadrilaterals", styles['h1']))

    circle_rows = [
        [Paragraph("Circle Theorem", styles['th']), Paragraph("Formula & Standard Expression", styles['th']), Paragraph("Application Case", styles['th'])],
        [Paragraph("<b>Tangent-Secant Theorem</b>", styles['td_bold']), Paragraph("<b>PT² = PA × PB</b> (where PT is tangent from external point P, and PAB is secant)", styles['td']), Paragraph("Applies whether secant passes through center or not.", styles['td'])],
        [Paragraph("<b>Intersecting Chords</b>", styles['td_bold']), Paragraph("<b>PA × PB = PC × PD</b> (for chords intersecting internally or externally at P)", styles['td']), Paragraph("Constant power of point with respect to circle.", styles['td'])],
        [Paragraph("<b>Direct Common Tangent (DCT)</b>", styles['td_bold']), Paragraph("<b>DCT = √[d² - (r₁ - r₂)²]</b> (where d = distance between centers)", styles['td']), Paragraph("When circles touch externally, DCT = 2√(r₁r₂).", styles['td'])],
        [Paragraph("<b>Transverse Common Tangent (TCT)</b>", styles['td_bold']), Paragraph("<b>TCT = √[d² - (r₁ + r₂)²]</b>", styles['td']), Paragraph("Only exists if d ≥ r₁ + r₂.", styles['td'])],
        [Paragraph("<b>Cyclic Quadrilateral (Ptolemy)</b>", styles['td_bold']), Paragraph("• Opposite angles sum to 180°<br/>• <b>Ptolemy Theorem:</b> AC × BD = (AB × CD) + (BC × AD)<br/>• Area = √[(s-a)(s-b)(s-c)(s-d)] (Brahmagupta)", styles['td']), Paragraph("Diagonals product equals sum of opposite side products.", styles['td'])]
    ]
    t_circ = Table(circle_rows, colWidths=[120, 225, 170])
    t_circ.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), EMERALD_GREEN),
        ('BOX', (0,0), (-1,-1), 1, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_circ)

    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"Generated: {output_path}")

# -------------------------------------------------------------
# 2. RAILWAY GENERAL SCIENCE MASTER DOSSIER
# -------------------------------------------------------------
def build_railway_science_dossier(output_path):
    doc = SimpleDocTemplate(output_path, pagesize=A4, leftMargin=40, rightMargin=40, topMargin=45, bottomMargin=45)
    styles = get_compendium_styles()
    story = []

    add_executive_cover(
        story, styles,
        "RAILWAY GENERAL SCIENCE HIGH-YIELD MASTER DOSSIER",
        "Physics Laws, Chemical Formulations & Human Physiology for RRB NTPC, Group D & ALP",
        "THC-RRB-GS-SCI-2026",
        "RRB NTPC CBT-1/2, RRB Group D, RRB ALP, RRB JE"
    )

    story.append(Paragraph("1. Physics: Mechanics, Waves, Electricity & Optics", styles['h1']))
    story.append(Paragraph("Core principles tested by Railway Recruitment Boards across 2024-2026 shifts:", styles['body']))

    phys_rows = [
        [Paragraph("Concept & Principle", styles['th']), Paragraph("Governing Formula / Definition", styles['th']), Paragraph("Key Railway PYQ Facts", styles['th'])],
        [Paragraph("<b>Work, Energy & Power</b>", styles['td_bold']), Paragraph("• Work W = F·s·cos θ (Zero if angle = 90° e.g. coolie carrying load)<br/>• Kinetic Energy = ½mv² = p² / (2m)<br/>• Power P = W / t = V·I (1 Horsepower = 746 Watts)", styles['td']), Paragraph("If velocity doubles, Kinetic Energy quadruples. If momentum increases 50%, KE increases by 125%.", styles['td'])],
        [Paragraph("<b>Gravitation & Free Fall</b>", styles['td_bold']), Paragraph("• g = GM / R² (g at equator is minimum, poles maximum)<br/>• Escape velocity on Earth = 11.2 km/s (Moon = 2.38 km/s)<br/>• Variation with depth: g' = g(1 - d/R); at Earth center g = 0", styles['td']), Paragraph("Weight becomes zero at the center of the earth. Weight in freely falling elevator = 0.", styles['td'])],
        [Paragraph("<b>Wave Motion & Sound</b>", styles['td_bold']), Paragraph("• Speed v = f × λ (Sound travels fastest in Solids > Liquids > Gases)<br/>• Audible range: 20 Hz to 20,000 Hz<br/>• Infrasonic: < 20 Hz (Whales, Rhinos); Ultrasonic: > 20 kHz (Bats, SONAR)", styles['td']), Paragraph("Sound speed in dry air at 0°C is ~332 m/s; increases by 0.61 m/s per 1°C rise in temperature.", styles['td'])],
        [Paragraph("<b>Optics & Refraction</b>", styles['td_bold']), Paragraph("• Mirror Formula: 1/f = 1/v + 1/u<br/>• Lens Formula: 1/f = 1/v - 1/u; Power P = 1 / f(in meters) Dioptre<br/>• Total Internal Reflection (TIR): Optical fiber, Mirage, Sparkling diamond", styles['td']), Paragraph("Concave mirror is used in car headlights and by dentists. Convex mirror is used as rear-view mirror.", styles['td'])],
        [Paragraph("<b>Ohm's Law & Circuits</b>", styles['td_bold']), Paragraph("• V = IR; Resistance R = ρ(L / A)<br/>• Series: R_eq = R₁ + R₂; Parallel: 1/R_eq = 1/R₁ + 1/R₂<br/>• Joule Heating H = I²Rt", styles['td']), Paragraph("Domestic wiring is connected in Parallel so every appliance receives full 220V voltage.", styles['td'])]
    ]
    t_phys = Table(phys_rows, colWidths=[110, 225, 180])
    t_phys.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), NAVY_PRIMARY),
        ('BOX', (0,0), (-1,-1), 1, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_phys)

    story.append(Spacer(1, 10))
    story.append(Paragraph("2. Chemistry: Chemical Compounds, pH & Periodic Trends", styles['h1']))

    chem_rows = [
        [Paragraph("Compound / Common Name", styles['th']), Paragraph("Chemical Formula & Class", styles['th']), Paragraph("Commercial Use & Railway Focus", styles['th'])],
        [Paragraph("<b>Bleaching Powder</b>", styles['td_bold']), Paragraph("CaOCl₂ (Calcium oxychloride)", styles['td']), Paragraph("Disinfectant for water, bleaching agent in textiles. Prepared by passing Cl₂ over dry slaked lime.", styles['td'])],
        [Paragraph("<b>Baking Soda</b>", styles['td_bold']), Paragraph("NaHCO₃ (Sodium hydrogen carbonate)", styles['td']), Paragraph("Mild non-corrosive basic salt; antacid component and ingredient in fire extinguishers.", styles['td'])],
        [Paragraph("<b>Washing Soda</b>", styles['td_bold']), Paragraph("Na₂CO₃·10H₂O (Sodium carbonate decahydrate)", styles['td']), Paragraph("Used in glass, soap, and paper industries; permanently removes water hardness.", styles['td'])],
        [Paragraph("<b>Plaster of Paris (POP)</b>", styles['td_bold']), Paragraph("CaSO₄·½H₂O (Calcium sulphate hemihydrate)", styles['td']), Paragraph("Obtained by heating Gypsum (CaSO₄·2H₂O) at 373 K. Used for bone fracture casts and statuary.", styles['td'])],
        [Paragraph("<b>pH Scale & Litmus</b>", styles['td_bold']), Paragraph("• Blood pH = 7.35 - 7.45<br/>• Acid rain pH < 5.6<br/>• Tooth decay begins when mouth pH < 5.5", styles['td']), Paragraph("Litmus is extracted from Lichens. Blue litmus turns red in acid; red turns blue in base.", styles['td'])]
    ]
    t_chem = Table(chem_rows, colWidths=[110, 185, 220])
    t_chem.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), NAVY_SECONDARY),
        ('BOX', (0,0), (-1,-1), 1, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_chem)

    story.append(Spacer(1, 10))
    story.append(Paragraph("3. Biology: Cell Organelles, Human Physiology & Plant Hormones", styles['h1']))

    bio_rows = [
        [Paragraph("Biological System / Organelle", styles['th']), Paragraph("Structure & Function", styles['th']), Paragraph("Standard Railway Exam Traps", styles['th'])],
        [Paragraph("<b>Cell Organelles</b>", styles['td_bold']), Paragraph("• Mitochondria: 'Powerhouse of Cell' (ATP production, has own DNA)<br/>• Ribosomes: Protein factory<br/>• Lysosomes: 'Suicidal bags' containing hydrolytic enzymes", styles['td']), Paragraph("Mitochondria and Chloroplasts are semi-autonomous organelles possessing their own DNA and 70S ribosomes.", styles['td'])],
        [Paragraph("<b>Circulatory System</b>", styles['td_bold']), Paragraph("• Blood groups: Landsteiner discovered ABO; AB+ Universal recipient, O- Universal donor<br/>• Arteries carry oxygenated blood (except Pulmonary Artery)<br/>• Normal BP = 120/80 mmHg (Sphygmomanometer)", styles['td']), Paragraph("RBC lifespan ~ 120 days; produced in bone marrow, destroyed in spleen ('graveyard of RBC').", styles['td'])],
        [Paragraph("<b>Plant Hormones (Phytohormones)</b>", styles['td_bold']), Paragraph("• Auxin: Apical dominance & cell elongation<br/>• Gibberellin: Stem elongation & breaking seed dormancy<br/>• Cytokinin: Promotes cell division<br/>• Ethylene: Only gaseous hormone; ripens fruit<br/>• Abscisic Acid (ABA): Stress hormone; inhibits growth", styles['td']), Paragraph("Ethylene gas is used for artificial ripening. Abscisic acid causes closing of stomata during drought.", styles['td'])]
    ]
    t_bio = Table(bio_rows, colWidths=[110, 225, 180])
    t_bio.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), EMERALD_GREEN),
        ('BOX', (0,0), (-1,-1), 1, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_bio)

    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"Generated: {output_path}")

# -------------------------------------------------------------
# 3. UPSC PRELIMS & MAINS EDITORIAL COMPENDIUM
# -------------------------------------------------------------
def build_upsc_editorial_compendium(output_path):
    doc = SimpleDocTemplate(output_path, pagesize=A4, leftMargin=40, rightMargin=40, topMargin=45, bottomMargin=45)
    styles = get_compendium_styles()
    story = []

    add_executive_cover(
        story, styles,
        "UPSC CIVIL SERVICES PRELIMS & MAINS COMPENDIUM",
        "GS Papers I–IV Thematic Breakdown, Constitutional Jurisprudence & Gazetted Officer Verdicts",
        "THC-UPSC-GS-2026-V1",
        "UPSC CSE Prelims 2026/27, CSE Mains, State PSC (UPPSC, BPSC, RAS, MPPSC)"
    )

    story.append(Paragraph("1. General Studies Paper-II: Constitutional Morality & Institutional Dynamics", styles['h1']))
    story.append(Paragraph("In-depth analytical frameworks required for GS-2 analytical scoring:", styles['body']))

    upsc_gs2_rows = [
        [Paragraph("Constitutional Doctrine / Area", styles['th']), Paragraph("Jurisprudential Evolution & Articles", styles['th']), Paragraph("Mains Answer Writing Integration", styles['th'])],
        [Paragraph("<b>Climate Right under Article 21</b><br/><i>M.K. Ranjitsinh (2024)</i>", styles['td_bold']), Paragraph("CJI Chandrachud expanded Art 21 & Art 14 to recognize the right to be free from adverse impacts of climate change, balancing clean energy transition against biodiversity (Great Indian Bustard).", styles['td']), Paragraph("Cite in GS-3 Environment & GS-2 Fundamental Rights. Establish connection between anthropogenic degradation and right to dignified livelihood.", styles['td'])],
        [Paragraph("<b>Fiscal Federalism & Devolution</b><br/><i>Article 270, 280 & 16th FC</i>", styles['td_bold']), Paragraph("16th Finance Commission headed by Dr. Arvind Panagariya mandated to recommend vertical tax sharing (Union-State) and horizontal distribution across states considering demographic performance and climate vulnerabilities.", styles['td']), Paragraph("Highlight the tension between Southern states' demographic stabilization and Northern states' developmental expenditure requirements.", styles['td'])],
        [Paragraph("<b>Preamble & Basic Structure</b><br/><i>Kesavananda Bharati (1973)</i>", styles['td_bold']), Paragraph("Articles 368 cannot abrogate the essential constitutional core: Judicial Review, Federalism, Secularism, Free & Fair Elections, and Rule of Law.", styles['td']), Paragraph("Contrast procedure established by law (Art 21) with substantive 'due process of law' crystallized via Maneka Gandhi (1978).", styles['td'])]
    ]
    t_gs2 = Table(upsc_gs2_rows, colWidths=[120, 225, 170])
    t_gs2.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), NAVY_PRIMARY),
        ('BOX', (0,0), (-1,-1), 1, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_gs2)

    story.append(Spacer(1, 10))
    story.append(Paragraph("2. General Studies Paper-III: Green Transition & Macroeconomic Stability", styles['h1']))

    upsc_gs3_rows = [
        [Paragraph("Economic / Technological Sector", styles['th']), Paragraph("Policy Matrix & Targets", styles['th']), Paragraph("Strategic Policy Recommendation", styles['th'])],
        [Paragraph("<b>Panchamrit & Net Zero 2070</b>", styles['td_bold']), Paragraph("• 500 GW non-fossil energy capacity by 2030<br/>• 50% energy requirements from renewables<br/>• 1 billion tonnes carbon emissions reduction<br/>• 45% carbon intensity reduction by 2030", styles['td']), Paragraph("Requires massive grid battery storage (BESS) investments and green hydrogen electrolysis incentives under National Green Hydrogen Mission.", styles['td'])],
        [Paragraph("<b>Artificial Intelligence & Sovereign DPI</b>", styles['td_bold']), Paragraph("• IndiaAI Mission (10,000+ GPUs compute capacity)<br/>• Sovereign LLMs for Indian linguistic diversity<br/>• DPI integration with healthcare (ABDM) & agriculture (Agristack)", styles['td']), Paragraph("Mitigate algorithmic bias and compute monopoly through open-source foundation models and ethical AI governance guidelines.", styles['td'])],
        [Paragraph("<b>Fiscal Consolidation & Capex</b>", styles['td_bold']), Paragraph("Fiscal Deficit glide path target below 4.5% of GDP by 2025-26, driven by record capital expenditure (Capex > 3.4% of GDP) crowding in private investments.", styles['td']), Paragraph("Balance infrastructure outlay with revenue expenditure on primary health, education, and social safety nets.", styles['td'])]
    ]
    t_gs3 = Table(upsc_gs3_rows, colWidths=[120, 225, 170])
    t_gs3.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,0), NAVY_SECONDARY),
        ('BOX', (0,0), (-1,-1), 1, BORDER_LIGHT),
        ('INNERGRID', (0,0), (-1,-1), 0.5, BORDER_LIGHT),
        ('TOPPADDING', (0,0), (-1,-1), 5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 5),
        ('LEFTPADDING', (0,0), (-1,-1), 6),
        ('RIGHTPADDING', (0,0), (-1,-1), 6),
    ]))
    story.append(t_gs3)

    story.append(Spacer(1, 10))
    story.append(Paragraph("3. Gazetted Officer Verdict Blueprint (UPSC CSE Mains Scoring Standard)", styles['h1']))
    verdict_text = """
<b>Master Answer Writing Rule:</b> In GS Paper II and III answers, avoid purely adversarial conclusions. Structure the terminal paragraph under the <i>Gazetted Officer Verdict</i> framework:
<br/><br/>
<b>1. The Synthesis Principle:</b> Recognize the legitimate public policy trade-off (e.g. industrial economic growth versus environmental ecological preservation).<br/>
<b>2. Constitutional Anchor:</b> Ground the proposed remediation in constitutional ethos (Articles 14, 21, 38, or 48A).<br/>
<b>3. Actionable Administrative Roadmap:</b> Conclude with technological, institutional, or regulatory safeguards (e.g., automated EIA compliance tracking, community-participatory forest management under FRA 2006).<br/>
<b>Exemplar Closing Statement:</b> <i>"Ultimately, sustainable development cannot be conceived as an irreconcilable binary between infrastructure expansion and ecological preservation. By institutionalizing rigorous technological monitoring and anchoring policy choices in constitutional stewardship, India can attain economic dynamism while fulfilling its solemn environmental mandate to future generations."</i>
"""
    verdict_table = Table([[Paragraph(verdict_text, styles['td'])]], colWidths=[515])
    verdict_table.setStyle(TableStyle([
        ('BACKGROUND', (0,0), (-1,-1), CALLOUT_BG),
        ('BOX', (0,0), (-1,-1), 1, GOLD_ACCENT),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 12),
        ('RIGHTPADDING', (0,0), (-1,-1), 12),
    ]))
    story.append(verdict_table)

    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"Generated: {output_path}")

def main():
    target_dir = os.path.join("theme", "thehinduclub", "assets", "pdf")
    downloads_dir = r"C:\Users\Raj K Verma\Downloads"
    os.makedirs(target_dir, exist_ok=True)

    files = [
        ("TheHinduClub_Advance_Maths_Formula_Vault_2026.pdf", build_advance_maths_vault),
        ("TheHinduClub_Railway_General_Science_Master_Dossier_2026.pdf", build_railway_science_dossier),
        ("TheHinduClub_UPSC_Prelims_Mains_Editorial_Compendium_2026.pdf", build_upsc_editorial_compendium)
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

        dl_path = os.path.join(downloads_dir, filename)
        try:
            shutil.copyfile(theme_path, dl_path)
            print(f"Copied to Downloads: {dl_path}")
        except Exception as e:
            print(f"Error copying to Downloads: {e}")

if __name__ == '__main__':
    main()
