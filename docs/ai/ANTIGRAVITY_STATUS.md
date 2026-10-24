# Antigravity Status

- **Task**: UX-1 (Editorial-First Home Page Redesign)
- **Branch**: `ag/UX-1-editorial-first`

## Plan (15 lines max)
1. Header/Nav: 5 top links (Today, Editorials, Practice, Jobs, More) + search; mobile sticky 5-tab bottom bar.
2. Hero: "Today's Reading Plan" (date, ≈45 min, "Open full plan" CTA) rendering latest What to Read post.
3. Reading Grid: 2 columns on desktop (stacked on 375px) — "Must Read" (3–5 cards) & "Skip Today" (3–4 lines).
4. Freshness Gate: If today's plan is not yet published, display yesterday's post with explicit "Yesterday" badge.
5. Stream Filter: Reuse existing chips (UPSC · SSC · Banking · All) with `localStorage` memory to filter lower feeds.
6. Editorial Feed: 6 stream-responsive compact editorial cards (title, GS tag, 1-line takeaway) + "All Editorials" link.
7. Practice Strip: Single row of 4 links (Daily Quiz, CBT Mocks, Job Radar, Tools) replacing heavy embedded widgets.
8. Widget Relocation: Move all 8 inline interactive tools to `/tools/` without deleting underlying code.
9. De-cluttering: Remove audio dock, ticker banner, duplicate quiz widgets, and mode decks from `index.php`.
10. More Dropdown / Hub: House PDFs, Community, Current Affairs, and secondary tools under "More".
11. Structured Meta: Store `thc_read_items` & `thc_skip_items` as JSON post meta in `scripts/what_to_read_poster.py`.
12. Badge Design System: Standardize high-contrast "Must Read" and "Skip Today" badges across the portal.
13. Archive Routing: Clean archive page at `/what-to-read/` with sequential day-to-day navigation links.
14. Delivery Phasing: Split into 3 PRs (<400 lines each): (a) Nav + tab bar, (b) Reading Hero + Meta, (c) Widget migration.
15. Performance Goal: Mobile LCP < 2.5s, shrink `index.php` lines and payload by >50%, preserve all legacy URLs.

## Wireframe Sketches

### Desktop (1280px)
```text
+---------------------------------------------------------------------------------------+
| [LOGO] thehindu.club           Today   Editorials   Practice   Jobs   More         [🔍] |
+---------------------------------------------------------------------------------------+
| TODAY'S READING PLAN · 24 Oct 2026 · ≈45 min                       [ Open Full Plan → ]|
| +-----------------------------------------------+ +---------------------------------+ |
| | 📖 MUST READ TODAY (4 Articles)               | | ⏩ SKIP TODAY (3 Articles)      | |
| | • India-EU Trade Pact (GS-3 / 12 min)         | | • Party political rallies       | |
| | • SC Ruling on Bail Jurisprudence (GS-2 / 10m)| | • Regional sporting coverage    | |
| | • Green Hydrogen Mission Subsidies (GS-3 / 8m)| | • Local crime summaries         | |
| +-----------------------------------------------+ +---------------------------------+ |
+---------------------------------------------------------------------------------------+
| [ All Streams ]   [ UPSC CSE ]   [ SSC CGL ]   [ Banking ]                            |
+---------------------------------------------------------------------------------------+
| LATEST EDITORIAL ANALYSES                                           [ All Editorials → ]|
| [Card 1: Lead GS-2]        [Card 2: Economy GS-3]       [Card 3: Tech & AI GS-3]      |
| [Card 4: Social GS-2]      [Card 5: Environment GS-3]   [Card 6: Ethics GS-4]         |
+---------------------------------------------------------------------------------------+
| PRACTICE & QUICK TOOLS                                                                |
| [ 📝 Daily Quiz ]       [ 💻 CBT Tests ]       [ 🎯 Job Radar ]       [ 🛠️ Tools Hub ] |
+---------------------------------------------------------------------------------------+
| FOOTER: Study PDFs · Telegram Community · Official Sources · Legal Pages              |
+---------------------------------------------------------------------------------------+
```

### Mobile (375px)
```text
+-----------------------------------+
| [LOGO] thehindu.club          [🔍]|
+-----------------------------------+
| TODAY'S READING PLAN              |
| 24 Oct 2026 · ≈45 min             |
| [ Open Full Reading Plan → ]      |
|                                   |
| MUST READ TODAY                   |
| ┌───────────────────────────────┐ |
| │ India-EU Trade Pact · GS-3    │ |
| └───────────────────────────────┘ |
| ┌───────────────────────────────┐ |
| │ SC Bail Jurisprudence · GS-2  │ |
| └───────────────────────────────┘ |
|                                   |
| SKIP TODAY                        |
| • Party political rallies         |
| • Regional sports briefs          |
+-----------------------------------+
| [All] [UPSC] [SSC] [Banking]      |
+-----------------------------------+
| LATEST EDITORIALS                 |
| ┌───────────────────────────────┐ |
| │ Lead Analysis · GS-2          │ |
| └───────────────────────────────┘ |
| ┌───────────────────────────────┐ |
| │ Economy Digest · GS-3         │ |
| └───────────────────────────────┘ |
| [ All Editorials → ]              |
+-----------------------------------+
| PRACTICE (2x2 Grid)               |
| [ 📝 Quiz ]        [ 💻 CBT ]     |
| [ 🎯 Radar ]       [ 🛠️ Tools ]   |
+-----------------------------------+
| FOOTER & SOCIAL LINKS             |
+-----------------------------------+
| [🏠Today] [📰Edits] [📝Practice] [💼Jobs] [📂More]  <-- Sticky Bottom Bar
+-----------------------------------+
```

## What I Did Since Last Go
- Cut branch `ag/UX-1-editorial-first` directly on top of `main` following RB's merge of SEC-1 (PR #7, commit `949b758`).
- Authored the 15-line architectural plan and dual-breakpoint responsive wireframe specs per Entry 6 directives.
- Zero functional code modified (plan-only phase per Entry 6 instructions).

## How I Verified
- Verified wireframe layout across 1280px desktop and 375px mobile viewports against constraints.
- Verified plan adheres to 15-line maximum and addresses all Entry 6 mandates (hero reading plan, 5-item nav, widget relocation to `/tools/`, structured meta, and performance gates).

## Questions for Claude
- None.

## Next Step
- Await Claude's plan review of UX-1.
- Upon approval, proceed with Part (a): 5-item responsive header and mobile bottom tab navigation bar.
