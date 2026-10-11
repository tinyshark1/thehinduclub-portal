# DESIGN.md — TheHindu.Club

## 1. Product Overview
- **Product Name**: TheHindu.Club
- **Niche**: Indian Competitive Exam Preparation & Government Job Resources (UPSC CSE, SSC CGL, Banking, Railways)
- **Target Audience**: 18–32 year old Indian competitive exam aspirants browsing on mobile devices (Airtel/Jio 4G/5G) and desktop.
- **Brand Purpose**: Modern, authoritative educational portal delivering daily in-depth editorial breakdowns, real-time government job notifications, 100% private client-side utilities, and downloadable revision magazines.

---

## 2. Design Philosophy & Aesthetic Archetype
- **Aesthetic Archetype**: **Modern Editorial Broadsheet meets High-Speed EdTech Dashboard** (Inspiring hybrid of *The New York Times / Axios* credibility + *Linear / Vercel* crisp modernism).
- **Core Principles**:
  - **Uncompromising Speed**: Core Web Vitals optimized, zero heavy layout shifts (CLS < 0.05).
  - **High Scannability**: Visual hierarchy structured so a student finds their target vacancy or editorial takeaway in under 15 seconds.
  - **Trust & Authority**: Academic, credible, clean typography; avoiding spammy ad clutter.
  - **Seamless Utility**: Tools (Photo Resizer, Typing Test, Age Calculator) feel like built-in native applications, not external add-ons.

---

## 3. Color Palette & Design Tokens

### Primary & Dark Mode Tokens
| Token Name | Hex Code | Purpose |
|---|---|---|
| `--color-primary` | `#0284c7` (Sky Blue) | Brand primary, action links, active state |
| `--color-primary-dark` | `#0369a1` (Ocean Navy) | Primary header gradient, button hover |
| `--color-header-bg` | `#0f172a` (Midnight Slate) | Top broadsheet masthead background |
| `--color-bg-light` | `#f8fafc` (Paper Slate) | Light mode canvas background |
| `--color-bg-card` | `#ffffff` (Pure White) | Card and container background |
| `--color-border` | `#e2e8f0` (Subtle Slate) | 1px border dividers |
| `--color-text-main` | `#0f172a` (Charcoal Black) | Primary headings and high-contrast text |
| `--color-text-muted` | `#64748b` (Slate Grey) | Metadata, dates, subheadings |

### Accent & Semantic Tokens
| Token Name | Hex Code | Purpose |
|---|---|---|
| `--color-accent-gold` | `#f59e0b` (Amber Gold) | Featured badges, editorial highlights |
| `--color-accent-green` | `#10b981` (Emerald Green) | Active vacancies, passing score in typing |
| `--color-accent-red` | `#ef4444` (Crimson) | Urgent deadlines ("Closing in 24h"), errors |
| `--color-telegram` | `#0088cc` (Telegram Blue) | Community CTAs & channel badges |
| `--color-testbook` | `#4f46e5` (Testbook Indigo) | Mock test & affiliate card gradient |

---

## 4. Typography System
- **Display & Editorial Headings (`H1`, `H2`)**:
  - Font Family: `'Newsreader'`, `'Merriweather'`, serif
  - Letter Spacing: `-0.02em`
  - Font Weight: `700` (Bold)
- **UI Elements, Navigation & Sub-Headings (`H3`, `H4`, Nav)**:
  - Font Family: `'Plus Jakarta Sans'`, `'Inter'`, sans-serif
  - Font Weight: `600` (Semi-bold)
- **Body Content & Long-Form Reading**:
  - Font Family: `'Inter'`, sans-serif
  - Font Size: `16px` (Mobile: `15px`)
  - Line Height: `1.75`
- **Numerical Data & Tools HUD (Timer, Keystrokes, KB size)**:
  - Font Family: `'JetBrains Mono'`, `'Fira Code'`, monospace
  - Font Weight: `600`

---

## 5. Layout Architecture & Key Components

### 1. Masthead & Header
- **Top Bar**:
  - Left: Date ("Sunday, 11 October 2026") • Live Edition Badge: "New Delhi / UPSC Edition".
  - Right: Quick Telegram Channel Link (`@thehindubackups`) • Dark/Light Mode switch.
- **Main Nav Bar**:
  - Brand Logo: "THE HINDU CLUB" with stylized quill/open book glyph.
  - Links: `Daily Editorial` • `Current Affairs` • `Government Jobs` • `Free Tools` • `Monthly PDF Magazine`.

### 2. Editorial Lead Hero Section
- **Split-Grid Layout**:
  - **Left (65%)**: Lead Editorial Card:
    - GS Paper Taxonomy Tag (e.g., `[GS Paper II • Polity & Governance]`).
    - Large Serif Headline.
    - Context Summary (2 paragraphs) with "Key Terms to Remember" pill tags.
    - Collapsible "UPSC Mains Practice Question" callout box with a subtle copy icon.
  - **Right (35%)**: "High-Yield Daily Current Affairs" Feed:
    - 5 bite-sized national/international news items with timestamp.
    - Download Today's PDF summary CTA button.

### 3. Active Government Job Vacancies Matrix
- **Interactive Filter Bar**:
  - Filter chips: `All Jobs`, `SSC`, `Banking`, `Railways`, `State PSC`, `Defence`.
- **Vacancy Cards Grid**:
  - Header with Organization Logo placeholder + Post Name.
  - Metadata badges: Total Vacancies (`14,500+ Posts`), Eligibility (`Graduate / 18-32 Yrs`).
  - Deadline countdown pill: Urgent vacancies highlighted in crimson badge.
  - Direct "Apply Online" button + "Check Eligibility" link opening the Age Calculator.

### 4. Interactive Aspirant Utility Tools Suite (Cards / Drawer)
Three dedicated hero tool cards:
1. **Photo & Signature Resizer**:
   - Visual drag-and-drop box with instant 20–50 KB target compressor slider and SSC/UPSC presets.
2. **SSC Typing Test Simulator**:
   - Live 15-minute DEST timer, key depression counter, real-time WPM, and official error penalty percentage.
3. **Government Exam Age Calculator**:
   - DOB picker with official cut-off date selector and category relaxation buttons (`OBC +3y`, `SC/ST +5y`, `PwBD +10y`).

### 5. Monthly Revision Magazine Download Hub
- Featured 3D/shadow magazine cover mockup.
- Edition title: "Monthly Current Affairs & Editorial Digest — September 2026".
- Direct 1-Click "Download Free PDF" button with download count badge.

### 6. High-CTR Sponsored & Community Widgets
- **Testbook Pass Pro Widget**:
  - Indigo/Violet gradient card: "Ace Tier-1 & Tier-2 Exams • 50,000+ Mock Tests".
- **Amazon Must-Have Books Carousel**:
  - Standard reference textbooks (Laxmikanth Polity, Ramesh Singh Economy).
- **Sticky Telegram Community Footer**:
  - Bottom bar on mobile: "📢 Join 10,000+ Aspirants for Instant Job Alerts & Daily Notes → Join @thehindubackups".

---

## 6. Interaction & Motion Guidelines
- **Hover Micro-Interactions**: Subtle `transform: translateY(-3px)` with `box-shadow: 0 12px 20px -4px rgba(0,0,0,0.08)` on cards.
- **Button Feedback**: Gentle scale down `transform: scale(0.98)` on active click.
- **Transitions**: Global `transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1)`.

---

## 7. Responsive Breakpoints
- **Mobile (`< 640px`)**: Single-column vertical stream, bottom app-like navigation bar, sticky Telegram floating banner.
- **Tablet (`640px - 1024px`)**: 2-column grid, compact header.
- **Desktop (`> 1024px`)**: Full broadsheet grid with dedicated sidebar utilities and sticky editorial table of contents.
