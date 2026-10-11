# 🏛️ STITCH_DESIGN_1_BROADSHEET.md — The Modern Editorial Broadsheet

> **Prompt for Google Stitch:** Build the complete, multi-page website design for **"TheHindu.Club"**, an authoritative Indian Civil Services & Competitive Exam preparation portal. Follow the design system, sitemap, real sample content, and component specifications below.

---

## 1. Brand Identity & Design System
- **Product Name**: TheHindu.Club
- **Aesthetic Archetype**: **The Modern Digital Broadsheet** (A prestigious blend of *The New York Times*, *The Hindu*, and *Axios*).
- **Design Philosophy**: Academic authority, high readability, zero visual clutter, optimized for fast mobile reading (Core Web Vitals compliant).
- **Color Tokens**:
  - `Header Masthead`: `#0f172a` (Deep Midnight Slate)
  - `Primary Action`: `#0284c7` (Sky Blue) & `#0369a1` (Deep Ocean)
  - `Canvas Background`: `#f8fafc` (Warm Slate/Paper)
  - `Card Surfaces`: `#ffffff` (Pure White) with `1px solid #e2e8f0` borders
  - `Text Primary`: `#0f172a` (Charcoal Ink)
  - `Text Muted`: `#64748b` (Slate Grey)
  - `Accents`: `#f59e0b` (Amber Gold - GS Paper tags), `#10b981` (Emerald - Active vacancies), `#dc2626` (Crimson - Urgent deadlines)
  - `Monetization/Community`: `#4f46e5` (Testbook Indigo), `#0088cc` (Telegram Blue)
- **Typography**:
  - Headings (`H1`, `H2`): `'Newsreader'` or `'Merriweather'` (Serif, Bold 700)
  - UI & Subheadings (`H3`, `Nav`): `'Plus Jakarta Sans'` or `'Inter'` (Semi-bold 600)
  - Long-Form Body: `'Inter'` (Regular 400, 16px, line-height 1.75)
  - Numerical HUD / Tools: `'JetBrains Mono'` (Monospace)

---

## 2. Global Site Header & Navigation
- **Top Utility Masthead**:
  - Left: "Sunday, 11 October 2026 • New Delhi Edition • UPSC CSE 2026 Focus"
  - Center: Wordmark **"THE HINDU CLUB"** in bold classic serif with a subtle fountain pen / column glyph.
  - Right: [Join Telegram @thehindubackups (10k+ Members)] pill button • Dark/Light mode toggle.
- **Main Sticky Navigation Bar**:
  - Menu Items: `Home` | `Daily Editorial Breakdown` | `Current Affairs Digest` | `Govt Job Alerts` | `Aspirant Tools` | `Monthly PDF Magazine`.
  - Right: Quick Search icon and "Download Today's Summary" button.

---

## 3. Page 1: Homepage Portal Architecture

### A. Lead Hero Section (Split 65% / 35%)
- **Left Column (65% - Lead Editorial Breakdown)**:
  - Pill Tag: `[GS Paper II • Polity & Governance]`
  - Headline: *"Balancing Federalism: Navigating Fiscal Devolution in the 16th Finance Commission"*
  - Context & Summary: 2 concise analytical paragraphs breaking down non-shareable cesses and divisible tax pools.
  - Interactive Component: Collapsible **"UPSC Mains Practice Question"** box with a 1-click copy button:
    > *"Critically evaluate the impact of cesses and surcharges on the fiscal autonomy of Indian States. (15 Marks, 250 Words)"*
  - Read Time: "7 min read • Updated today at 6:30 AM IST".
- **Right Column (35% - Daily Current Affairs Radar)**:
  - Header: *"High-Yield Daily Radar — 11 October 2026"*
  - 4 Bite-sized news cards with timestamps:
    1. *ISRO Gaganyaan: Integrated Crew Module Air-Drop Test Completed Successfully.*
    2. *Supreme Court 7-Judge Bench Upholds Sub-Classification within SC/ST Categories.*
    3. *NPCI Expands Bilateral QR-Code Remittances across ASEAN Corridors.*
    4. *National Green Hydrogen Mission: SIGHT Tranche II Production Allocations Released.*
  - Action Button: *"Read All 10 Daily Topics →"*

### B. Live Government Vacancy Tracker
- Filter Pills: `All Vacancies` | `SSC` | `Banking` | `Railways` | `State PSC` | `Defence`.
- 4 Compact Cards:
  - **SSC CGL 2026**: 14,500+ Posts | Graduate | Deadline: 30 Oct 2026 | `[Apply Online]` `[Check Age]`
  - **SBI PO 2026**: 2,000 Posts | Degree | Deadline: 25 Oct 2026 | `[Apply Online]`
  - **RRB NTPC Graduate**: 8,113 Posts | 18-33 Yrs | Upcoming | `[Notification PDF]`
  - **UPSC CDS II**: 450+ Vacancies | Defence | Active | `[Apply Online]`

### C. Free Aspirant Tools Showcase Grid
- 3 Dedicated Tool Cards:
  1. **Exam Photo & Signature Resizer**: *"100% Client-Side. Compress to exact 20–50 KB & 3.5×4.5 cm for SSC/UPSC."* `[Open Tool →]`
  2. **SSC Typing Test Simulator**: *"Real 15-min DEST interface, key depression counter & official error penalty calculation."* `[Start Typing →]`
  3. **Government Exam Age Calculator**: *"Instant eligibility checker with OBC (+3y), SC/ST (+5y) category relaxations."* `[Calculate Age →]`

### D. Featured Monthly Magazine & Sponsorship Strip
- **Left**: 3D Magazine Mockup: *"TheHindu.Club Monthly Revision Magazine — September 2026 Edition (Free Download)"*.
- **Right**: Testbook Pass Pro Card: *"Practice 50,000+ Mock Tests & Previous Year Papers. Use Code HINDUCLUB for Special Discount."*

---

## 4. Page 2: Editorial Breakdown & Article View
- **Breadcrumbs**: `Home > Daily Editorial > GS Paper II > Article`
- **Article Header**: Full headline, author/mentor attribution, publication date, audio-listen button.
- **Reading Progress Bar**: Slim sky-blue progress line at top of viewport.
- **In-Article Components**:
  - Sticky left sidebar with Table of Contents (Context, Constitutional Basis, Points of Friction, Way Forward).
  - Highlighted **"Vocabulary & Key Terms"** box (e.g., *Divisible Pool, Horizontal Devolution, FRBM Act*).
  - Mains Answer Writing Framework (Introduction, Body Points, Committee Recommendations, Conclusion).
  - 3 Embedded **Prelims Practice MCQs** with interactive expandable answer keys.
- **In-Content Ad & Affiliate Hook**: Non-intrusive Testbook banner and Amazon recommended books card.

---

## 5. Page 3: Government Jobs Hub
- Full-width search and state-level dropdown selector (e.g., Central, UP, Bihar, Rajasthan, Maharashtra).
- Comprehensive Vacancy Table:
  - Columns: `Post & Department` | `Vacancies` | `Qualification` | `Age Limit` | `Application Fee` | `Last Date` | `Action`
- "How to Apply" Step-by-Step accordion guide for new aspirants.

---

## 6. Page 4: Interactive Tools Suite (`/tools/`)
- Unified tools layout where aspirants can toggle between:
  - **Photo Resizer**: Upload box, preset dropdown (SSC, UPSC, IBPS), custom KB target slider, download button.
  - **Typing Simulator**: Passage box on top, typing input below, live HUD (Time Left, Keystrokes, Net WPM, Accuracy, Error Rate), scorecard popup.
  - **Age Calculator**: DOB picker, post cutoff date picker, category radio buttons, instant eligibility result badge.

---

## 7. Global Footer
- Brand statement: *"TheHindu.Club — Independent daily educational companion for Indian competitive exam aspirants."*
- Column Links: UPSC Resources • SSC & Banking • Free Utilities • Legal (Privacy, Terms, Disclaimer).
- Sticky Mobile Bar: *"🔔 Daily Notes & Job Alerts on Telegram → Join @thehindubackups"*.
