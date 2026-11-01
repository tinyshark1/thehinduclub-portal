---
name: Academic Broadsheet
colors:
  surface: '#0d131f'
  surface-dim: '#0d131f'
  surface-bright: '#333946'
  surface-container-lowest: '#080e19'
  surface-container-low: '#161c27'
  surface-container: '#1a202b'
  surface-container-high: '#242a36'
  surface-container-highest: '#2f3541'
  on-surface: '#dde2f3'
  on-surface-variant: '#bccac0'
  inverse-surface: '#dde2f3'
  inverse-on-surface: '#2a303d'
  outline: '#87948b'
  outline-variant: '#3d4a42'
  surface-tint: '#68dba9'
  primary: '#68dba9'
  on-primary: '#003825'
  primary-container: '#25a475'
  on-primary-container: '#00311f'
  inverse-primary: '#006c4a'
  secondary: '#ffb77d'
  on-secondary: '#4d2600'
  secondary-container: '#d97707'
  on-secondary-container: '#432100'
  tertiary: '#b5c6f2'
  on-tertiary: '#1e3053'
  tertiary-container: '#7f91b9'
  on-tertiary-container: '#16294c'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#85f8c4'
  primary-fixed-dim: '#68dba9'
  on-primary-fixed: '#002114'
  on-primary-fixed-variant: '#005137'
  secondary-fixed: '#ffdcc3'
  secondary-fixed-dim: '#ffb77d'
  on-secondary-fixed: '#2f1500'
  on-secondary-fixed-variant: '#6e3900'
  tertiary-fixed: '#d8e2ff'
  tertiary-fixed-dim: '#b5c6f2'
  on-tertiary-fixed: '#051a3d'
  on-tertiary-fixed-variant: '#35466b'
  background: '#0d131f'
  on-background: '#dde2f3'
  surface-variant: '#2f3541'
typography:
  display-hero:
    fontFamily: Newsreader
    fontSize: 44px
    fontWeight: '600'
    lineHeight: 52px
    letterSpacing: -0.02em
  display-hero-mobile:
    fontFamily: Newsreader
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Newsreader
    fontSize: 34px
    fontWeight: '600'
    lineHeight: 42px
    letterSpacing: -0.015em
  headline-lg-mobile:
    fontFamily: Newsreader
    fontSize: 26px
    fontWeight: '600'
    lineHeight: 34px
  headline-md:
    fontFamily: Newsreader
    fontSize: 24px
    fontWeight: '500'
    lineHeight: 32px
  headline-sm:
    fontFamily: Newsreader
    fontSize: 20px
    fontWeight: '500'
    lineHeight: 28px
  kicker-caps:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '700'
    lineHeight: 16px
    letterSpacing: 0.08em
  body-reading-desktop:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 31.5px
  body-reading-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 17px
    fontWeight: '400'
    lineHeight: 29.75px
  body-devanagari:
    fontFamily: Noto Sans Devanagari
    fontSize: 19px
    fontWeight: '400'
    lineHeight: 36px
  body-regular:
    fontFamily: Plus Jakarta Sans
    fontSize: 15px
    fontWeight: '400'
    lineHeight: 24px
  body-compact:
    fontFamily: Plus Jakarta Sans
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 20px
  label-ui:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.01em
  data-mono:
    fontFamily: JetBrains Mono
    fontSize: 13px
    fontWeight: '500'
    lineHeight: 18px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  gutter: 1.5rem
  gutter-mobile: 1rem
  margin: 2.5rem
  margin-mobile: 1rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2rem
  space-section: 3.5rem
---

## Brand & Style

This design system delivers an authoritative, distraction-free digital broadsheet engineered specifically for civil services aspirants (UPSC, State PSC, SSC) engaging in sustained 15–20 minute reading sessions. The visual atmosphere echoes high-order academic publishing, national gazettes, and premium longform journalism. 

The aesthetic is grounded in **Editorial Broadsheet Minimalism** combined with **Structural Framing**:
- **Atmosphere:** Deep scholarly focus, solemnity, intellectual rigor, and zero visual clutter. No decorative gradients, glowing backdrops, or whimsical physics.
- **Rhythm & Tone:** Content-first architecture where typography dictates hierarchy. Micro-details (fine hairline rules, classical kickers, and disciplined margin annotations) replace heavy visual ornamentation.
- **Cognitive Ergonomics:** High legibility under prolonged screen exposure, strictly capped measure lengths, structured takeaway callouts, and bilingual cadence optimized for technical English and formal Hindi (Devanagari).

## Colors

The palette is tuned to alleviate eye strain across prolonged reading intervals, anchoring deep navy-slate foundations with deliberate, meaningful semantic accents.

### Dark Mode (Default)
- **Base Canvas (`#070D18`):** Deep obsidian-slate base creating a low-glare reading environment.
- **Surface / Card (`#0B1424`):** Elevated reading containers and sectional modules.
- **Surface Subtle (`#0E1A2F`):** Secondary nested blocks, side notes, and interactive hover states.
- **Structural Border (`#1F3154`):** Hairline boundary rules, matrix grids, and divider borders.
- **Text Headings (`#F8FAFC`):** Crisp high-contrast chalk white for authoritative titles.
- **Text Body (`#CBD5E1`):** Softened mist gray preventing the optical fatigue caused by pure white body copy.
- **Text Muted / Metadata (`#94A3B8`):** Neutral slate for kicker badges, timestamps, and secondary references.

### Light Mode Support
- **Page Canvas (`#FAF9F6`):** Warm intellectual newsprint ivory.
- **Card / Surface (`#FFFFFF`):** Crisp editorial paper containers.
- **Border / Hairlines (`#E2E8F0`):** Fine architectural paper rules.
- **Text Headings (`#0F172A`):** Deep charcoal-black ink.
- **Text Body (`#334155`):** High-legibility graphite slate.
- **Text Muted (`#64748B`):** Archival stone gray.

### Semantic Accents
- **Officer Green (`#059669`):** Reserved for syllabus mastery, executive summary key takeaways, verified model points, and correct MCQ states.
- **Kesar Saffron (`#D97706`):** Reserved for academic syllabus tags (e.g., GS-II, GS-III), paper dates, timeline anchors, and editorial kickers.
- **Error Crimson (`#DC2626`):** Incorrect answer choices, Mains pitfall warnings, and critical syllabus exclusions.

## Typography

The typographic hierarchy balances literary authority with systematic readability:
- **Serif Display & Headlines (Newsreader):** Used exclusively for editorial titles, thesis statements, and major article subdivisions. Evokes historical newspaper printing with digital optical sizing.
- **Kickers & Overlines (Plus Jakarta Sans):** Always rendered in uppercase tracking (`0.08em`) to delineate statutory modules, dates, and UPSC General Studies papers (`GS-I`, `GS-II`, `GS-III`, `GS-IV`, `ESSAY`).
- **Reading Measure:** The primary article column enforces an uncompromising `max-width: 68ch` limit. A desktop line height ratio of `1.75` guarantees effortless eye-tracking across long paragraphs.
- **Devanagari Typesetting (Noto Sans Devanagari):** Hindi editorial translations and bilingual summaries require enhanced vertical headroom. Rendered at `19px` with a `1.9` line-height (`36px`) and an additional `1.5rem` paragraph gap to accommodate conjuncts, matras, and diacritics without clipping.

## Layout & Spacing

The layout is structured around an uncompromising 8px baseline rhythm, organizing broadsheet density into calm, systematic zones.

### Grid & Breakpoints
- **Desktop (1200px+):** Fixed reading canvas max-width of `1380px` utilizing an asymmetric 12-column study broadsheet grid:
  - Columns 1–8 (`68ch` bounded container): Primary editorial essay, bilingual summaries, and evaluation matrices.
  - Columns 9–12: Fixed study rail containing syllabus tags, terminology glossaries, prelims fact-files, and answer timers.
- **Tablet (768px – 1199px):** 8-column layout. The study sidebar flows below the primary argument or docks into a collapsible bottom drawer.
- **Mobile (< 768px):** Single-column vertical stream. Margins compress to `1rem`, body type scales down to `17px / 29.75px` to preserve 60–70 characters per line.

### Rhythm & Separators
- **Standard Structural Gap:** `3.5rem` (`56px`) dividers separate major analysis modules (e.g., between the Editorial Analysis and the Mains Evaluation Matrix).
- **Hairline Dividing Rules:** Modules are separated by explicit 1px `#1F3154` rules instead of dramatic drops in background tone.

## Elevation & Depth

This system avoids expressive drop shadows, neon glows, and floaty glass blurs. Depth is achieved strictly through **Structural Framing and Tonal Layering**:

- **Ground Level (Canvas):** The base canvas (`#070D18`) anchors the page.
- **Elevation 1 (Card / Reader Surface):** Modules rest at `#0B1424`, clearly bounded by a crisp 1px `#1F3154` border.
- **Elevation 2 (Sub-modules & Inputs):** Inner cards, quiz options, and Devanagari blocks sit on `#0E1A2F` with identical boundary rules.
- **Floating Modals / Popovers:** When persistent navigation or sticky dictionary references float, they use `#0B1424` backed by a 1px border and an ultra-subtle, non-directional shadow: `0 8px 30px rgba(0, 0, 0, 0.45)`.
- **Active / Focused Interactive States:** Elevated through crisp 1px hairline color shifts to Officer Green (`#059669`) or Kesar Saffron (`#D97706`), rather than positional elevation or scaling.

## Shapes

The design uses **Soft (Level 1)** geometric framing to maintain academic austerity and broadsheet discipline:
- **Base Components:** Radius of `0.25rem` (`4px`) on badges, tags, inputs, and list blocks.
- **Cards & Modules:** Radius of `0.5rem` (`8px`) on executive summaries, quiz containers, and evaluation matrix boards.
- **Pill Exceptions:** Rounded pills (`9999px`) are strictly prohibited except for small status indicator dots. All metadata tags retain crisp, squared-off rectangular or subtle 4px corner geometry.

## Components

### 1. Executive Takeaway Module
- **Container:** `#0B1424` background, 1px `#1F3154` outline, padded at `1.5rem`.
- **Accent Framing:** Solid 4px left-border anchor in Officer Green (`#059669`).
- **Header:** Features a kicker label `EXECUTIVE SUMMARY & CORE THESIS` in uppercase 12px bold, accompanied by a Newsreader H3 italic summary.
- **Content:** Bulleted core arguments using Officer Green diamond markers (`◆`), formatted in `15px / 24px` type.

### 2. Bilingual Hindi Translation Block
- **Container:** `#0E1A2F` nested container with a 1px dashed `#1F3154` top and bottom divider.
- **Header:** Kesar Saffron kicker (`मुख्य सम्पादकीय सारांश | GS-II`) with a togglable Devanagari/English script switcher.
- **Typography:** Uses Noto Sans Devanagari (`19px / 36px`), generous `1.5rem` paragraph gaps, and softened mist text `#CBD5E1`.

### 3. Mains Answer Evaluation Matrix
- **Layout:** High-structure dual-column or tabular grid bounded by 1px `#1F3154` hairline cells.
- **Column A (Arguments in Favor / Dimensions):** Headed with a subtle `#059669` tinted header tag.
- **Column B (Challenges / Counter-Arguments):** Headed with a subtle amber/red `#D97706` tinted tag.
- **Way Forward Cell:** Spans full width across the bottom with a 1px solid top border and subtle green marker.

### 4. Interactive MCQ Quiz Cards
- **Card State:** Base `#0B1424` with 8px radius and 1px `#1F3154` border.
- **Option Items:** Unselected state `#0E1A2F` border `#1F3154`.
- **Selected Correct State:** Fill `#059669` at 12% opacity, border `#059669`, with a checkmark badge and detailed editorial rationale reveal.
- **Selected Incorrect State:** Fill `#DC2626` at 12% opacity, border `#DC2626`, accompanied by the correct answer hint.
- **Option Badges:** Neutral square tokens `A`, `B`, `C`, `D` rendered in JetBrains Mono.

### 5. Syllabus Tags & Metadata Chips
- **Syllabus Tags (GS Badges):** Background `#1F3154` at 40% fill, border `#D97706`, text `#D97706`, 11px uppercase bold, 4px border radius.
- **Reading Time & Date:** Text `#94A3B8`, leading dot separator in `#D97706`.

### 6. Study Sidebar Widgets
- **Vocabulary / Jargon Anchors:** Clean definition blocks with word etymology, UPSC Mains usage context, and bookmark actions.
- **Prelims Pointer Box:** Callout card with hairline border, `#D97706` accent icon, and quick bulleted constitutional articles or economic indicators.

### 7. Form Controls & Inputs
- **Text Inputs & Search:** Background `#0E1A2F`, border 1px `#1F3154`, text `#F8FAFC`, placeholder `#94A3B8`. Focus state introduces a crisp 1px ring in `#059669` with zero displacement.
- **Buttons (Primary):** Solid Officer Green `#059669`, text `#FFFFFF`, font weight 600, 4px radius. Hover state transitions to `#047857`.
- **Buttons (Secondary / Outlined):** Transparent background, 1px border `#1F3154`, text `#CBD5E1`. Hover changes border to `#94A3B8`.