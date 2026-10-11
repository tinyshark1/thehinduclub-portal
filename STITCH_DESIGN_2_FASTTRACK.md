# ⚡ STITCH_DESIGN_2_FASTTRACK.md — Sarkari FastTrack & High-CTR Alert Portal

> **Prompt for Google Stitch:** Build the complete, multi-page website design for **"TheHindu.Club — Sarkari FastTrack"**, an ultra-fast, high-conversion Indian government job notification and exam preparation portal. Follow the design system, sitemap, real sample content, and component specifications below.

---

## 1. Brand Identity & Design System
- **Product Name**: TheHindu.Club
- **Aesthetic Archetype**: **Sarkari FastTrack (SarkariResult 2.0 Modernized)**.
- **Design Philosophy**: High scannability, instant 3-second information retrieval, high-contrast action triggers, Core Web Vitals speed (<0.8s load), and optimized ad click-through rates.
- **Color Tokens**:
  - `Primary Action`: `#059669` (Emerald Green) & `#047857` (Deep Forest)
  - `Secondary Accent`: `#1d4ed8` (Vibrant Royal Blue)
  - `Urgent Warning`: `#dc2626` (Crimson - "Last Date Tomorrow", "Closing Soon")
  - `New Alert Pulse`: `#10b981` (Bright Green Dot)
  - `Background Canvas`: `#ffffff` (Clean White) & `#f1f5f9` (Subtle Grid Grey)
  - `Cards & Tables`: `#ffffff` with crisp `1px solid #cbd5e1` borders
  - `Text Primary`: `#0f172a` (Jet Slate)
  - `Text Muted`: `#475569` (Medium Slate)
  - `Sponsorship / Ads`: `#4f46e5` (Testbook Indigo) & `#ff9900` (Amazon Gold)
- **Typography**:
  - Primary Font: `'Plus Jakarta Sans'`, sans-serif (Clean, bold, highly legible on budget Android smartphones)
  - Tabular & Numerical Data: `'Inter'`, sans-serif (Compact, sharp tabular numbers)
  - Exam Stats & Timers: `'JetBrains Mono'`, monospace

---

## 2. Header & Action Center
- **Top Notification Marquee**:
  - Ticker: *"🔥 SSC CGL 2026 Notification Released (14,500+ Posts) • RRB NTPC Application Window Open • SBI PO Admit Card Released • Join Telegram @thehindubackups for instant alerts"*
- **Main Header**:
  - Left: Logo **"TheHindu.Club | Sarkari FastTrack"** with lightning badge.
  - Center Search Bar: *"Search 50,000+ Govt Vacancies, Admit Cards, or Tools..."* with instant autocomplete.
  - Right: Quick Utility Buttons: `[🧰 Photo Resizer]` `[🎂 Age Calculator]` `[📱 Telegram]`

---

## 3. Page 1: Homepage Architecture

### A. Four Hero Quick-Action Tiles (Above the Fold)
1. **Latest Vacancies** (Emerald Green Banner): *"18,420 Active Vacancies across SSC, Banking, Railways"* `[View All →]`
2. **Admit Cards & Hall Tickets** (Royal Blue Banner): *"Download SSC CGL Tier-1, SBI Clerk & UPSC Hall Tickets"* `[Download →]`
3. **Exam Results & Cut-Offs** (Amber Gold Banner): *"Latest Answer Keys & Official Scorecards"* `[Check Status →]`
4. **Free Application Tools** (Purple Banner): *"Resize Photos to 20-50 KB & Check Age Eligibility Free"* `[Open Tools →]`

### B. Core Feature: High-Density Vacancy Matrix
- Filter Chips with live counts: `All (18,420)` | `SSC (14,500)` | `Banking (2,450)` | `Railways (8,113)` | `State PSC (3,200)` | `Defence (940)`.
- Live Vacancy Table:
  | Exam / Organization | Post Name | Vacancies | Eligibility | Last Date | Direct Action |
  |---|---|---|---|---|---|
  | **SSC** | CGL 2026 (Tier 1) | 14,500+ | Graduate (18-32y) | <span style="color:#dc2626;font-weight:bold;">25 Oct (Closing Soon!)</span> | `[Apply Online]` `[Check Age]` |
  | **State Bank of India** | SBI PO 2026 | 2,000 | Degree (21-30y) | 30 Oct 2026 | `[Apply Online]` |
  | **Railway RRB** | NTPC Graduate Level | 8,113 | Degree (18-33y) | 15 Nov 2026 | `[Notification PDF]` |
  | **UPSC** | CDS II 2026 | 459 | Degree / 12th | Active | `[Apply Online]` |
  | **UPPSC** | Combined State Service | 220 | Graduate | 05 Nov 2026 | `[Apply Online]` |

### C. Daily Study & Editorial Stream (Below Table)
- 2-Column Section:
  - Left: **Daily Current Affairs Bulletins** (High-yield points for SSC CGL General Awareness & Banking GA).
  - Right: **The Hindu Daily Editorial Breakdown** (Vocab booster with 5 exam words & daily Mains practice question).

### D. Utility Tools Quick-Embed Bar
- Banner: *"Applying for an exam? Don't let application form rejections happen."*
  - Card 1: `[📷 Resize Photo to exact 20-50 KB]`
  - Card 2: `[✍️ Resize Signature to 10-20 KB]`
  - Card 3: `[⌨️ Take 15-min SSC Typing Test]`

### E. High-CTR Monetization & Testbook Affiliate Banner
- Full-width promotional container:
  - *"🎯 Clear SSC CGL & RRB NTPC on First Attempt — Testbook Pass Pro Offer"*
  - Includes feature checkmarks: *50,000+ Mocks • Real Exam Interface • Bilingual (Hindi/English)*.
  - Big High-Contrast Button: `[Claim Testbook Pass Discount →]`

---

## 4. Page 2: Single Job Notification Detail View
- **Summary Box at Top**:
  - Post Title, Department, Total Vacancies, Salary Scale (e.g., *Level-7: ₹44,900 – ₹1,42,400*).
- **Key Dates Timeline**:
  - Notification Date • Application Start Date • Last Date to Apply • Admit Card Date • Exam Date.
- **Eligibility Matrix**:
  - Educational Qualification table.
  - Age Limit breakdown with Category-wise Relaxation table:
    - *General: 18–30 Yrs* | *OBC: +3 Yrs (18–33)* | *SC/ST: +5 Yrs (18–35)* | *PwBD: +10 Yrs (18–40)*.
- **Embedded CTA**: *"Not sure about your eligibility? [Check Exact Age with our Free Calculator →]"*
- **Application Fee & Payment Mode Table**.
- **Important Links Box (High-Visibility Grid)**:
  - `[👉 Apply Online Link]` | `[📄 Official Notification PDF]` | `[🌐 Official Website]` | `[📚 Best Books on Amazon]`

---

## 5. Page 3: Tools Directory (`/tools/`)
- Direct visual card launchpad for:
  - **Photo Resizer**: Drag/drop, dimensions input, slider compression, instant download.
  - **Typing Simulator**: Timer dropdown (15m DEST / 10m CHSL), live WPM, depression count, error penalty rating.
  - **Age Calculator**: Date picker, target exam selector, category relaxation checkboxes, result card.

---

## 6. Page 4: Monthly Revision Magazine Hub (`/monthly-magazines/`)
- Grid of downloadable monthly compilations with cover preview images:
  - *September 2026 Issue (Current Affairs & Editorial Digest)* `[Download Free PDF (11 KB)]`
  - *August 2026 Issue* `[Download Free PDF]`
- Telegram channel subscribe card with 1-click redirect.

---

## 7. Global Footer & Mobile Bottom Bar
- Fast multi-column footer: Central Govt Jobs, State Govt Jobs, Banking Jobs, Defence Jobs, Free Tools.
- **Mobile Sticky Action Bar**:
  - `[🏠 Home]` | `[💼 Jobs]` | `[📰 Daily CA]` | `[🧰 Tools]` | `[📱 Telegram Alerts]`
