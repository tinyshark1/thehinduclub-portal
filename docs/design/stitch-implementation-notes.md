# Stitch editorial design: analysis and implementation scope

Prepared by Claude on 2026-11-01 for thread "Implement Stitch editorial landing design".
Source: RB's upload `dark_and_light.zip` (Stitch export). Copies are in `docs/design/stitch-reference/`
(`code.html`, `DESIGN.md`, `screen.png`). Antigravity builds from this file; see Entry 21 in `docs/ai/CLAUDE_NOTES.md`.

Note: the coordinator's relay mentioned `docs/design/stitch-editorial-brief.md`. That file does not exist in the repo.
This analysis uses Stitch's own `DESIGN.md` as the rule source for spacing and reading width.

## 1. What Stitch produced

Stitch gave one HTML page (`code.html`, about 70 KB) and a design spec (`DESIGN.md`). The page is a full mock-up of
the Daily Editorial article with a right sidebar, header, and footer. It is built with the Tailwind CDN and Google
Fonts, which are for preview only. Nothing from the CDN script should ship to production. The styles must be
moved into the theme's own CSS.

Blocks in the Stitch body (look only, not content):
- Breadcrumb, reading-progress bar, kicker line, H1, byline with reading time.
- Executive takeaway box (green left border, bullets with diamond markers).
- Body paragraphs, a Hindi block (Devanagari, separate script toggle), a Mains matrix table, an MCQ card, a pull quote, a source line.
- Sidebar: "Study Navigation" links, a fact box, an action button, and a syllabus card.
- Footer with "Related Editorial Syntheses" cards and a 4-column footer.

Stitch's sample text, links, and numbers are placeholders. They must not replace the live content.

## 2. Header and search (scope limit)

- Stitch has its own logo, top bar (date, countdown, Telegram button), a 4-item nav, and a "Sign In" button. Do not copy any of it.
  RB rule: keep the current logo, top bar, header, and all current menu items unchanged.
- **Search button** is the only header element that may take Stitch's look: a full pill (`rounded-full`), a search icon
  on the left, and a `⌘K` hint on the right. Keep the current form (`#headerSearchForm`, GET to `/`), the current
  shortcut behavior, and the current placeholder text unless RB asks for Stitch's placeholder.
  Stitch's placeholder is "Search Article 270, Photo Resizer, SSC CGL..." and is not approved as text.
- Stitch's header is `fixed` with `pt-[148px]` on `<main>`. The real theme header height must be measured. Do not copy 148px.

## 3. Colors (what the CSS variables say)

Stitch defines CSS variables on `:root` (dark) and `html.light` (light). Use these values, not the Tailwind config palette.

| Token | Dark | Light |
|---|---|---|
| Page canvas | `#070D18` | `#F8FAFC` |
| Card / surface | `#0B1424` | `#FFFFFF` |
| Elevated / subtle | `#111C33` / `#0E1A2F` | `#F1F5F9` |
| Border / hairline | `#1F3154` | `#E2E8F0` |
| Heading text | `#F8FAFC` | `#0F172A` |
| Body text | `#CBD5E1` | `#334155` (CSS var says `#475569`, see below) |
| Muted / metadata | `#94A3B8` | `#64748B` |
| Officer green (accent, takeaways, correct) | `#059669` | `#059669` |
| Kesar saffron (GS tags, dates, kickers) | `#D97706` | `#D97706` |
| Error crimson (wrong answer, pitfalls) | `#DC2626` | `#DC2626` |

Known mismatches inside Stitch's files, to resolve by using the CSS variables:
- `DESIGN.md` says light canvas `#FAF9F6` (ivory). The CSS uses `#F8FAFC`. Use `#F8FAFC` unless RB picks ivory.
- `DESIGN.md` body text in light mode is `#334155`. The CSS uses `#475569`. Use `#475569` (what renders), and ask RB if the darker `#334155` is wanted.
- The Tailwind config has a different palette (`surface: #0d131f`, `primary: #68dba9`). Stitch's rendered page does not use it for the editorial body, so do not import it.

## 4. Typography

| Role | Font | Size / line height (desktop / mobile) |
|---|---|---|
| H1 / display | Newsreader 600 | 44/52 (mobile 32/40) |
| H2 | Newsreader 600 | 34/42 (mobile 26/34) |
| H3 | Newsreader 500 | 24/32 |
| H4 | Newsreader 500 | 20/28 |
| Kicker / overline | Plus Jakarta Sans 700, uppercase, letter-spacing 0.08em | 12/16 |
| Body reading | Plus Jakarta Sans 400 | 18/31.5 (mobile 17/29.75) |
| Hindi body | Noto Sans Devanagari 400 | 19/36, paragraph gap 1.5rem |
| Sidebar / compact body | Plus Jakarta Sans 400 | 15/24 (compact 13/20) |
| UI labels | Plus Jakarta Sans 600 | 14/20 |
| Data / dates / MCQ letters | JetBrains Mono 500 | 13/18 |

Fonts already loaded by `header.php`: Newsreader, Plus Jakarta Sans, JetBrains Mono. Noto Sans Devanagari is missing and must be added to the same Google Fonts link (or self-hosted on Cloudflare, see the open question below).
The sidebar currently uses Cinzel (`font-cinzel`) for headings. Stitch does not. Inside the editorial page, switch sidebar headings to Newsreader so the page uses one font set.

## 5. Layout and spacing

- Stitch container: `max-width: 1120px`, centered, horizontal padding 2.5rem (1rem on mobile).
- Desktop grid (≥1024px): `minmax(0, 720px)` article + `320px` sidebar, `gap: 48px`, `align-items: start`.
- Article reading measure: max 68ch (720px here). Line height 1.75.
- Section gap between major modules: 3.5rem (56px). Modules are separated by 1px `#1F3154` (dark) or `#E2E8F0` (light) rules, not by changing the background.
- Cards: radius 8px. Badges and tags: radius 4px. Pills (`9999px`) are not allowed in body blocks. The header search pill is the one exception RB approved.
- Mobile (<768px): one column, margins 1rem, sidebar stacks after the article.
- Stitch's existing theme CSS (`.thc-editorial-layout`, `minmax(0,720px) minmax(300px,340px)`, `gap: 40px`) is close. Keep the current theme grid, but set the gap to 48px and the sidebar to 320px to match Stitch.

## 6. Sidebar behavior (what RB asked for)

- Stitch: `aside { position: sticky; top: 9rem (lg:top-36) }`, inside a grid whose row height equals the article height.
- Current theme: `single.php` uses `sticky top-20`. `page-daily-editorial.php` has **no** sticky on its sidebar, so it scrolls away.
- Why the sticky stops at the end: a sticky element can only move inside its containing block, which is the grid row. When the article ends, the row ends, and the sidebar stops with it, above the footer. The page must not set `overflow: hidden` or `overflow: auto` on any ancestor, because that breaks sticky.
- Fix: on `page-daily-editorial.php`, make the sidebar `position: sticky` at ≥1024px, `top` = measured theme-header height + 16px (use a CSS variable, not a fixed 9rem), and keep `align-items: start` on the grid.
- Check at 1366px: scroll to top, mid-article, and the end. The sidebar must stay visible through the article, then stop at the article's last line, above the footer. The footer must never overlap the sidebar.

## 7. Light and dark themes

- The theme already has a dark mode (`html.dark`, Tailwind `dark:` classes). Stitch uses `html.dark` for dark and `html.light` for light, with CSS variables.
- Implement Stitch's variables under a wrapper class (for example `.thc-editorial-page`) that works with the theme's existing `html.dark` class. Do not change the global theme toggle or other pages.
- Both modes must pass the same contrast checks as the rest of the page (WCAG AA for body text).

## 8. Content rule (must hold)

- Text, links, data, PHP queries, and dates stay identical. Only classes and CSS change.
- Do not add Stitch's sample blocks (matrix, quiz, pull quote, related-syntheses cards, breadcrumb, reading-progress bar) as new content. Style the blocks that already exist.
- Acceptance proof: extract the visible text of the editorial body before and after the change, and diff them. The only allowed difference is the header search button label, if any.

## 9. Decisions (RB, 2026-11-01)

RB chose Stitch's values for all four questions below. Stitch's rendered CSS values are used, not the DESIGN.md text.
1. Search placeholder: Stitch's "Search Article 270, Photo Resizer, SSC CGL...".
2. Light page canvas: `#F8FAFC` (cooler; RB switched from ivory to this rendered Stitch value).
3. Light body text: `#475569` (Stitch's rendered CSS).
4. Devanagari font: Noto Sans Devanagari, Stitch's setup, loaded in the existing Google Fonts link.

The brief RB is reading is `docs/design/stitch-editorial-brief.md` on PR #86 (branch `claude/project-thread-yhvv22`), not yet in main.

Former open questions, kept for reference:

1. Search placeholder: keep the current text (proposed) or use Stitch's "Search Article 270, Photo Resizer, SSC CGL...".
2. Light page canvas: `#F8FAFC` (proposed, matches CSS) or ivory `#FAF9F6` (matches DESIGN.md text).
3. Light body text: `#475569` (proposed, matches CSS) or `#334155` (matches DESIGN.md).
4. Noto Sans Devanagari: load from Google Fonts (same as the other fonts) or self-host on Cloudflare R2 (RB's rule: everything on Cloudflare).

## 10. Test plan

- Viewports: 360px and 1366px. Themes: light and dark. That is 4 full-page screenshots, plus 3 scroll-position shots for the sidebar at 1366px (top, middle, end).
- Save screenshots to `docs/screenshots/stitch/` on the branch and list them in the PR body.
- Run `php -l` on every changed PHP file and the existing theme tests.
- Text-diff check from section 8.
