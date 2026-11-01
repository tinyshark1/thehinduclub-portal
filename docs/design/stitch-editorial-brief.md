# Stitch Design Brief: Editorial Analysis Page and Post Body

Site: https://thehindu.club (WordPress, theme `thehinduclub-v25`, Tailwind utility classes + `style.css`)
Pages in scope: the landing page https://thehindu.club/editorial-analysis/ and one editorial post, for example
https://thehindu.club/editorial-analysis/editorial_3-the-hindu-editorial-analysis-open-to-inv-01-nov-2026/

Paste this whole file into Google Stitch as the prompt. Ask for two screens (landing, post) at two widths each (360px mobile, 1366px desktop), dark mode first, then the light variant.

---

## Part 1: Editorial page and post body (design now)

### 1. Goal

Make the daily editorial analysis comfortable to read for 10 to 20 minutes on a phone, in English and in Hindi. Readers are UPSC, SSC and state PSC aspirants. The page should feel like a calm, serious study broadsheet, not a busy dashboard. Reading comfort beats decoration.

### 2. What the page has today (structure to keep)

Landing page, top to bottom:
1. Top strip: today's date, "UPSC CSE Prelims 2027 in N days", Telegram link.
2. Header: logo, tagline "Read Smart. Rank Higher.", search (Cmd K), Exam Tools, Sign In. Nav: Today, Editorials, Typing Test, Steno, Photo Resizer, Practice menu, More menu.
3. Breadcrumb: Home / Daily Editorial Analysis.
4. Hero: kicker "LIVE DAILY DISPATCH • UPSC GS I, II, III & IV", H1 "Daily Editorial Breakdown & Mains Matrix", one-line value text, Search Notes, latest edition date, "published 08:00 AM IST", Print/Save PDF.
5. Lead editorial (today's featured post, rendered in full): Executive Takeaway box, Context & Background, Timeline, Governance/Legal/Economic dimensions, GS Syllabus Linkage table, Hindi summary (हिंदी मुख्य बिंदु), Mains practice question with evaluation framework, keywords, source box, model-answer call to action, Quick Revision Quiz (MCQs), Download Editorial PDF + Telegram share.
6. Archive: one card per edition (date badge, PDF button, headline, preview, "Read In-Depth Breakdown", "Administrative Verdict" quote). Some cards are reading-plan tables (Headline, GS paper, Target exam, Syllabus anchor) that mix English and Hindi headlines.
7. Sidebar: Quick Shortcuts, audio digest, Aspirant Launchpad, Digital Platforms, Exam Hubs & Calendars, Daily Study Cadence, Testbook promo.
8. Footer.

Single post, top to bottom: title, meta (date, reading time, source, theme line), Executive Takeaway, H2 sections with H3 subsections, syllabus table, Hindi summary (H2 + four H3: संदर्भ और पृष्ठभूमि, संपादकीय का केंद्रीय तर्क, मुख्य आयाम, निष्कर्ष), Mains question (H3 Question, H3 Evaluation Framework, H4 Introduction / Body 1-4 / Conclusion / Keywords), Administrative Verdict quote, source box, Quick Revision Drill MCQ, Download PDF + Telegram, legal fair-dealing note, related posts (4 cards), sidebar.

### 3. Current problems to solve

- Text feels cramped: paragraphs touch each other, little space between sections, headings sit too close to the text above.
- Walls of text: long paragraphs and long bullet lists with no visual rhythm. The Mains "Body Paragraph" blocks are dense.
- The sidebar squeezes the reading column on laptops; sidebar headings wrapped one word per line before a hotfix.
- The Hindi body is hard to read: Devanagari at the same size and line-height as English looks small and tight, and English terms in brackets break the line rhythm.
- Too many promo boxes (Testbook appears about four times on one post) interrupt the reading flow.
- The post title appears twice.
- Boxes (takeaway, verdict, source, quiz) all look alike, so the eye cannot tell what matters.
- Tables overflow on mobile.

### 4. Target layout

Desktop (1366px):
- Centred container max 1120px. Two columns: reading column max 720px (about 68 characters per line), sidebar 320px, gap 48px.
- Sidebar is sticky only for the first short widget (Quick Shortcuts); the rest scrolls normally.
- Hero is short (max 280px tall) so the lead editorial starts above the fold.
- Landing page: lead editorial gets a clear "Today" card with its title, takeaway, and a "Read full analysis" link (do not render the whole post on the landing page; show takeaway + first section + read-more). Below it, the archive as a single-column list of edition cards (not a grid), newest first, grouped by date with a sticky date label.

Mobile (360px):
- One column, side padding 16px. Sidebar moves below the article and collapses into an accordion ("Study tools").
- Header collapses to logo + search + menu icon. Top strip becomes one line (countdown only).
- A thin reading progress bar under the header on posts.
- A compact sticky bottom bar on posts with: Takeaway (jump), Hindi (jump), Quiz (jump), PDF.

Post page:
- An "On this page" table of contents after the takeaway (collapsed on mobile, visible in sidebar on desktop).
- Title shown once. Meta row under the title in small muted text: date · reading time · source · GS paper chips.
- At most one promo block inside the article, placed after the syllabus table, plus one in the sidebar.

### 5. Typography

- Body (English): Inter or Plus Jakarta Sans, 18px desktop, 17px mobile, line-height 1.75, max 68ch.
- Headings: Newsreader (serif) for H1 and H2, sans for H3 and H4.
  - H1 40px desktop / 28px mobile, line-height 1.2.
  - H2 28px / 23px, line-height 1.3, 56px space above, 16px below, thin divider above.
  - H3 22px / 19px, line-height 1.4, 36px above, 12px below.
  - H4 18px bold sans, 24px above, 8px below.
- Hindi (any block with `lang="hi"` or class `.thc-hindi`): Noto Sans Devanagari (fallback Mukta, Mangal). Size 19px desktop / 18px mobile (one step larger than English), line-height 1.9, paragraph spacing 1.4em, weight 400 body / 600 headings. No italics and no letter-spacing on Devanagari. English terms inside Hindi text shown in the same font at normal weight, not bold.
- Small text (meta, captions, table headers): 14px, never below 13px.
- Numbers and dates in tables: tabular figures.

### 6. Spacing rules

- 8px spacing scale (8, 16, 24, 32, 48, 64).
- Paragraph gap 1.2em (Hindi 1.4em). List item gap 8px, list indent 24px.
- Every section (H2) is visually separated by 56px plus a 1px divider.
- Boxes: 24px inner padding desktop, 16px mobile, 32px margin above and below.
- No paragraph longer than about 6 lines on desktop should appear as a solid block; design should show how long paragraphs break (Stitch: just show the spacing, the content team will shorten paragraphs).

### 7. Color direction

Stay close to the current dark theme. Do not introduce new brand colors.
- Page background `#070D18`, card `#0B1424`, subtle surface `#0E1A2F`, border `#1F3154`.
- Body text `#CBD5E1`, headings `#F8FAFC`, muted `#94A3B8`.
- Accent green (officer) `#059669` for links, takeaway, correct answers. Accent saffron (kesar) `#D97706` for kicker labels, date badges, warnings. Use each accent sparingly.
- Light mode equivalents: page `#FAF9F6`, card `#FFFFFF`, text `#334155`, headings `#0F172A`, same accents.
- Contrast must meet WCAG AA (4.5:1 for body text).

### 8. Components to design

1. **Executive Takeaway box**: green left border (4px), subtle green tint background, label "EXECUTIVE TAKEAWAY", 3 to 5 bullets max, slightly larger text (19px).
2. **Section headings**: H2 with small kesar kicker above (for example "GS II · GOVERNANCE"), H3 plain.
3. **Timeline**: vertical line with date dots, date in mono font, one line of text per event.
4. **Tables** (syllabus linkage, reading plan): zebra rows, sticky header, 14 to 15px text, horizontal scroll inside the card on mobile with a fade hint on the right edge. On 360px, alternatively stack each row as a mini card (label: value).
5. **Hindi summary block**: its own card with a "हिंदी" language tag, Devanagari typography above, clear sub-headings, bullets with generous spacing.
6. **Mains question card**: question in a highlighted box with marks/word chips ("15 marks · 250 words"), evaluation framework as a numbered step list (Intro, Body 1-4, Conclusion), keywords as chips.
7. **Administrative Verdict quote**: serif italic pull quote, large opening quote mark, no heavy box.
8. **Source box**: small, muted, one line with source name and outbound link icon.
9. **MCQ quiz**: one question per card, options as full-width tappable rows (min 48px tall), states: default, selected, correct (green), wrong (red), explanation reveal below. Progress "1 of 3". Score summary after submit.
10. **PDF download button**: primary filled button with download icon and file size ("Download PDF · 420 KB"); Telegram share as secondary outline button next to it (stacked on mobile).
11. **Archive edition card**: date badge, edition type tag (Editorial / Reading Plan / PIB Facts), headline, 2-line preview, read link, small PDF icon button.
12. **Related posts**: 2 x 2 grid on desktop, horizontal scroll row on mobile.
13. **Promo slot**: one neutral card style for Testbook and ad slots, clearly labelled "Sponsored", same width as text, never between a heading and its first paragraph.

### 9. Responsive checks

- 360px: no horizontal page scroll; tables scroll inside their card; buttons full width; tap targets at least 44px; body 17px (Hindi 18px).
- 768px: still one column, sidebar below content in two columns of widgets.
- 1024px and up: two columns as in section 4.
- 1366px: reading column 720px, sidebar 320px, nothing stretched wider.

### 10. Must stay unchanged

- All content and data: post text, headings, tables, quiz questions and answers, PDFs, links, dates. Stitch only restyles; it does not rewrite or remove content.
- URLs and slugs (`/editorial-analysis/<slug>/`), breadcrumb, menu items and their order.
- Ad and promo slots must still exist (they can be restyled and reduced in repetition, not deleted).
- Dark/light toggle, Sign In, search, print/save PDF behaviour.
- WordPress markup hooks the theme relies on: `.entry-content`, `.thc-hindi`, `#main-lead-editorial`, `.thc-editorial-layout`, `.thc-editorial-main`, `.thc-editorial-sidebar`. New styling should target these, so it can be ported into `style.css` without changing PHP templates or generator scripts.

### 11. Deliverables from Stitch

- Landing page and single post, each at 360px and 1366px, dark mode (plus light mode for the post).
- One component sheet with the 13 components above in their states.
- Exported HTML/CSS (Tailwind) so the IDE can port tokens into the theme.

### Content issues noticed (not for Stitch, for the content pipeline)

These are content bugs, listed so nobody tries to "fix" them with design: post title repeated twice; MCQ and model-answer CTA unrelated to the post topic (Finance Commission questions on a DPDP post); source line says The Indian Express while the link points to The Hindu; body text says "Simulated Context"; Hindi date mismatch.

---

## Part 2: Second pass (separate Stitch copy, do not design yet)

After Part 1 is approved, use a separate Stitch project with the same tokens, type scale and components for these pages:

1. Home page (`/`): today's dispatch, countdown, tool shortcuts.
2. Current Affairs hub and daily current-affairs posts (PIB fact sheets).
3. Daily Prelims Quiz page (`page-quiz.php`) and the All India Test Series / exam shell (`exam-shell.php`).
4. Typing test and DEST simulator (`page-typing-test.php`, `page-typing-tests.php`).
5. Steno dictation pages (`page-dictation.php`, `page-steno-upload.php`), including the answer key and score screen.
6. PYQ Question Papers hub (`page-previous-year-papers.php`).
7. Exam hubs: UPSC, SSC, Banking, Other exams.
8. Tools: Photo Resizer, Age Calculator, Rank Calculator, Mock Analyzer.
9. Job alert posts (`single_job_template.html` pattern).
10. Profile / Study Desk and Community pages.
11. Static pages: About, Contact, Privacy, Disclaimer, 404.
