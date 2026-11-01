# Stitch Editorial Design Implementation Notes

**Branch**: `ag/e21-stitch-editorial`  
**Reference**: Google Stitch export (`dark_and_light.zip`), `code.html`, and `DESIGN.md`  
**Scope**: Porting modern broadsheet typography, layout, sticky sidebar, and tokenized design system to `theme/thehinduclub-v25/` without modifying core content, live queries, or header navigation.

---

## 1. Typography Scale

The editorial design employs an editorial serif heading system paired with an ultra-legible humanist sans-serif body and dedicated Devanagari script typography.

| Role | Font Family | Weight | Size / Line-Height (Desktop) | Size / Line-Height (Mobile <768px) | Tracking |
|---|---|:---:|:---:|:---:|:---:|
| **Hero H1** | Newsreader | 600 | 44px / 52px | 32px / 40px | -0.02em |
| **Section H2** | Newsreader | 600 | 34px / 42px | 26px / 34px | -0.015em |
| **Subsection H3** | Newsreader | 500 | 24px / 32px | 20px / 28px | Normal |
| **Sub-sub H4** | Newsreader | 500 | 20px / 28px | 18px / 24px | Normal |
| **English Body** | Plus Jakarta Sans | 400 | 18px / 31.5px (1.75) | 17px / 29.75px (1.75) | Normal |
| **Hindi Body** | Noto Sans Devanagari | 400 | 19px / 36px (1.89) | 18px / 34px | Normal |
| **Sidebar Headings** | Newsreader | 600 | 16px – 18px / 24px | 16px / 24px | Normal |
| **UI Labels / Buttons** | Plus Jakarta Sans | 600 | 14px / 20px | 14px / 20px | +0.01em |
| **Kicker / Overline** | Plus Jakarta Sans | 700 | 12px / 16px | 11px / 15px | +0.08em (Upper) |
| **Data / Dates / Mono** | JetBrains Mono | 500 | 13px / 18px | 12px / 16px | Normal |
| **Breadcrumbs** | JetBrains Mono | 500 | 13px / 18px | 12px / 16px | Normal |

- **Font Loading**: Loaded via consolidated Google Fonts preconnect `<link>` in `header.php` (`Newsreader`, `Plus Jakarta Sans`, `JetBrains Mono`, `Noto Sans Devanagari`).
- **Sidebar Normalization**: Replaced legacy `Cinzel` in editorial sidebar with `Newsreader 600` for harmonic broadsheet rhythm.

---

## 2. Colour Palette & Design Tokens

Scoped to `.thc-editorial-page` via CSS custom properties in `theme/thehinduclub-v25/style.css`, matching the theme's `html.dark` and `html.light` modes.

| Token | Dark Mode (`html.dark`) | Light Mode (`html.light`) | Usage |
|---|:---:|:---:|---|
| `--bg-page` | `#070D18` | `#F8FAFC` | Page canvas background (cooler tone per RB decision) |
| `--bg-surface` | `#0B1424` | `#FFFFFF` | Article body, cards, panels |
| `--bg-surface-elevated` | `#111C33` | `#F1F5F9` | Elevated widgets, interactive hovers |
| `--border-subtle` | `#1F3154` | `#E2E8F0` | Hairline dividers (1px) between modules |
| `--text-primary` | `#F8FAFC` | `#0F172A` | Primary editorial headings and dark-mode text |
| `--text-secondary` | `#94A3B8` | `#475569` | Body reading copy (Stitch rendered value) |
| `--text-muted` | `#64748B` | `#64748B` | Timestamps, metadata, footnotes |
| `--accent-emerald` | `#059669` | `#059669` | Executive takeaways, verified indicators, badges |
| `--bg-emerald-soft` | `rgba(5, 150, 105, 0.12)` | `#ECFDF5` | Takeaway callout background |
| `--border-emerald` | `rgba(5, 150, 105, 0.3)` | `#A7F3D0` | Takeaway callout border |
| `--bg-amber-soft` | `rgba(217, 119, 6, 0.12)` | `#FFFBEB` | Question blueprint / callout background |
| `--border-amber` | `rgba(217, 119, 6, 0.3)` | `#FDE68A` | Question blueprint border |
| `--header-bg-top` | `#050b14` | `#F1F5F9` | Top telemetry ribbon background |
| `--header-bg-main` | `#0a1120` | `#FFFFFF` | Header brand bar background |
| `--header-bg-nav` | `#080e1a` | `#F8FAFC` | Desktop secondary navigation background |

### WCAG Contrast Compliance (Body Text)
- **Light Mode Body Text (`#475569`)**:
  - On Canvas (`#F8FAFC`): **7.24:1** (WCAG AAA)
  - On Card Surface (`#FFFFFF`): **7.58:1** (WCAG AAA)
  - On Elevated Surface (`#F1F5F9`): **6.92:1** (WCAG AA)
- **Dark Mode Body Text (`#94A3B8`)**:
  - On Canvas (`#070D18`): **7.58:1** (WCAG AAA)
  - On Card Surface (`#0B1424`): **7.19:1** (WCAG AAA)
  - On Elevated Surface (`#111C33`): **6.62:1** (WCAG AA)

### Hero Masthead Contrast & Readability
- **Masthead Background**: Deep Ashoka Navy gradient (`from-ashoka-950 via-ashoka-900 to-ashoka-950`).
- **Hero H1**: `#FFFFFF !important` in both light and dark mode, preventing dark-mode variable collision in light canvas.
- **Breadcrumb Navigation**: `#E2E8F0` for links (`#FCD34D` on hover), `/` separator in `#94A3B8`, active current page in `#FCD34D` (bold).

---

## 3. Layout & Geometry

- **Container**: Centered `max-width: 1120px` with responsive gutters (`1.5rem` desktop, `1rem` mobile).
- **Desktop Grid (≥1024px)**: `grid-template-columns: minmax(0, 720px) 320px; gap: 48px; align-items: start;`.
- **Reading Measure**: Article reading column constrained to `max-width: 68ch` (~720px) with `line-height: 1.75`.
- **Module Separation**: `3.5rem` vertical spacing between major editorial sections divided by 1px `--border-subtle` rules.
- **Border Radii**: Strict 8px radius on cards/containers, 4px on badges/chips. Zero pills in article body.
- **Search Button**: Rounded-full pill (`border-radius: 9999px`) in header with left search SVG icon, `⌘K` keyboard badge, and Stitch placeholder `"Search Article 270, Photo Resizer, SSC CGL..."`.
- **Sticky Sidebar (≥1024px)**: `position: sticky; top: calc(var(--thc-header-height, 72px) + 16px); width: 320px;`. Stops cleanly above footer with zero overlap. Mobile (`<1024px`) collapses to static stack below article.
