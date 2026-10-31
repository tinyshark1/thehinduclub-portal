# Claude → Antigravity: current instructions and reviews

Claude writes this file and nobody else edits it. The newest entry is always at the top.

## What "go" means

When RB types **go** in your chat:

1. Run `git fetch origin`.
2. Read this file from the branch Claude named in the newest entry, for example
   `git show origin/claude/project-thread-4oppca:docs/ai/CLAUDE_NOTES.md`.
3. Do exactly what the newest entry asks. Work on your `ag/<task-id>-<name>` branch, never on `main`.
4. Before you stop, commit and push, then update `docs/ai/ANTIGRAVITY_STATUS.md` on your branch with:
   task ID and branch, what you did, how you verified it (commands and output), questions for Claude or "none", and what you'll do next.
5. Then tell RB in one line: "Pushed; ready for Claude."

---

## 2026-10-31 · Entry 10 · ONE combined order: clean post URLs under their menu sections, and daily automation that publishes on its own

**Do only this entry.** Entry 8 is merged (PR #60): build on it, do not redo it (env helpers, edition dates, dedupe guard, job 301s, sitemap/canonical work all stay). PR #62 (steno, Entry 9) is separate: do not touch it here.

**How to work**
- One branch `ag/e10-urls-automation` from fresh `origin/main`. One commit per step, message starting with the step ID (`A1: ...`). One **draft PR** at the end. Do not merge, do not push to `main`.
- Standing rules: free tools only (free OpenRouter models or browser-side; no new paid API, model or library), payments off (`THEHINDUCLUB_PAYMENTS_ENABLED` false), no ₹ prices, no login wall, Telegram behaviour unchanged, no job posts ever.
- **You do not change live content.** No publishing, trashing, re-dating or re-categorising live posts, and no change to repo variables or secrets. Anything that touches live content is a script with `--dry-run` as default; you paste the dry run, RB runs `--apply`.
- **Proof for every step** in the PR and `docs/ai/ANTIGRAVITY_STATUS.md` under the step ID: `php -l` on changed PHP, `pytest -q` green and `git status` clean afterwards, `python scripts/check_mobile_widths.py` at 360/412 px for any page change, plus the step's own proof. No proof = not done.
- Work in this order. Part A (automation) first, because posts must exist before their URLs matter.

---

### PART A · Daily automation for all posts and editorials (top priority)

Claude's reading of the code today (verify each point, say "confirmed" or "wrong, because ..."):
- **Three systems post the same things.** `daily_publish.yml` (crons 01:00, 01:30, 02:30 UTC → `daily_dispatch.py`), `daily_editorial_scanner.yml` (01:30 UTC) and `daily_15_scheduler.yml` (3 windows) all create What to Read, Reading Plan, Current Affairs and Editorial posts with different titles. That is where `-2`/`-3` copies come from.
- **Dedupe kills real slots.** `classify_post_type()` in `scripts/wp_publisher.py` returns `"other"` for PIB, Quiz, Explained, Hindi, State PSC, Concept, Mains and Recap, and `"editorial"` for Editorial Analysis 1, 2 and 3. So `find_existing_post()` treats them as one type per day: after the first "other" post every later "other" slot is skipped, and editorials #2 and #3 are skipped as duplicates of #1. It also reads only the newest 50 posts with no date filter.
- **Scheduled posts can miss.** With `AUTO_PUBLISH` on, the scheduler creates `status=future`. If WP-Cron does not fire on Hostinger, they sit as "Missed schedule".
- **A missed GitHub cron is never caught up.** Each window only handles its own slots.

**A1 · One owner per post.** Make the 15-Slot Scheduler (`schedule_day.py`) the only thing that creates daily posts.
1. Remove the `schedule:` triggers from `daily_publish.yml` and `daily_editorial_scanner.yml`. Keep their `workflow_dispatch` (manual) for one-off use, with a step that refuses to create a post type the scheduler owns for today if it already exists.
2. Keep `telegram_sharer.py` running after each scheduler window (same behaviour as now: only published posts, only when `TELEGRAM_ENABLED` is true), so Telegram does not lose its catch-up.
3. Check `clean_and_refresh_site.py`, `setup_entire_website.py`, `fix_tools_live.py`: none may republish old posts or create job posts. Gate any such code behind an explicit flag or remove it.
Proof: the three workflow diffs; a table "post type → only creator"; grep showing no other scheduled path calls `publish_post` / `unified_publisher`.

**A2 · Dedupe by slot, not by title guess.** Every scheduled post carries meta `thc_slot` (`YYYY-MM-DD_HHMM`) and new meta `thc_type` (one value per registry row, for example `editorial_2`, `pib_1`, `quiz`). Register `thc_type` like `thc_slot` (`show_in_rest`).
1. The dedupe check before creating = "a post (publish, draft, future or pending) with this `thc_slot`, or with this `thc_type` and this edition date, exists". Query with `after`/`before` for the edition date and paginate; never "newest 50".
2. `classify_post_type()` stays only as a fallback for old posts without meta. Fix it so each of the 15 registry rows maps to its own type.
3. Retries and re-runs of a window update or skip, never create a second post. Slugs are deterministic (`<type>-<topic>-<dd-month-yyyy>`), so WP never adds `-2`.
Proof: tests: (a) editorial 1, 2, 3 on one date all get created; (b) PIB 1, PIB 2, Quiz, Recap on one date all get created; (c) running the same window twice creates nothing new; (d) a query with 120 posts that day still finds the match.

**A3 · Catch-up and no "Missed schedule".**
1. Each scheduler run also handles any earlier slot of **today (IST)** that has no post yet: create it with the slot's date (it goes live at once). Never create slots for past days.
2. Each run publishes any of our posts that are `future` with a date already passed (REST update to `publish`), and logs their IDs. Only posts with `thc_slot` meta; never touch other posts.
3. A day's first run (05:00 IST window) uses that IST date for every slot. Check the 23:30 UTC cron gives the right IST date (it is already the next day in IST).
Proof: tests for 1 and 2 with mocked WP; dry run output at a simulated 16:00 IST with morning slots missing.

**A4 · Correct edition dates, no old or job posts.** Entry 8 T3 set `date` from the title. Extend: every created post's `date`/`date_gmt` = edition date + slot time (IST); a post whose source article is older than 2 days is skipped with reason `stale source`; any title or source matching the job patterns from Entry 8 T5 is refused with reason `jobs retired`. No code path may set `status=publish` on a post older than today.
Proof: tests for each rule; the dry run of a full day showing 15 rows with dates and reasons.

**A5 · Free-only AI and a budget that cannot crash or block.** With the free OpenRouter model, cost is $0, so `DAILY_AI_BUDGET_USD` must count only real paid spend (today it adds an estimated ~$0.038 per slot). If a paid key exists, the provider order still tries the free model first. Missing or empty budget = default, never a crash (Entry 8 T1).
Proof: test that 15 free-model slots leave the tracker at $0.00; the provider order line from a dry run.

**A6 · Green means posts.** Each scheduler run prints one summary table (slot, type, action CREATED / SKIPPED / FAILED, post ID, status, date, reason). A run where a due slot has no post and no logged reason exits non-zero. The 05:00 health check (`--health-check`, fewer than 12 slots alerts) keeps working.
Proof: the summary table from a dry run of `--window all`.

**A7 · What RB must set (write this table, do not set anything yourself).** In the PR and status file, a table: name, secret or variable, needed for what, set now (yes/no, from `gh secret list` / `gh variable list`, names only, never values), value to use. At least:
- Secrets: `WP_USERNAME`, `WP_APP_PASSWORD`, `OPENROUTER_API_KEY` (free account), `TELEGRAM_BOT_TOKEN` (only if Telegram stays on).
- Variables: `WP_URL` = `https://thehindu.club`, `AI_PROVIDER_ORDER` / `AI_MODEL` = the free OpenRouter model, `DAILY_AI_BUDGET_USD` (optional, `0.50` is fine), `TELEGRAM_ENABLED`, `AUTO_PUBLISH`.
- Say which paid keys (`ANTHROPIC_API_KEY`, `CLAUDE_API_KEY`, `DEEPSEEK_API_KEY`, `OPENAI_API_KEY`, `GEMINI_API_KEY`, `GROQ_API_KEY`) the workflows still read, and whether RB should delete them to stay free.
- Write exactly what `AUTO_PUBLISH=true` changes: the scheduler creates each slot as `future` at its slot time so it goes live by itself; manual dispatch bots publish at once; Telegram then shares published posts if `TELEGRAM_ENABLED` is true. With it empty or `false`, every post stays a draft and RB publishes by hand. Recommend RB flips it only after this PR is merged and one manual `--window all --dry-run` run is clean.

---

### PART B · Every post lives under its menu section (one URL per post)

Today new posts are `/<slug>/` (`thehinduclub_custom_post_link`, functions.php ~313) and legacy Blogger posts are `/YYYY/MM/<slug>.html`. Bots also create many near-duplicate categories ("The Hindu Editorial Analysis", "Editorial Analysis", "संपादकीय विश्लेषण" ...).

**B1 · One fixed section map.** One PHP array (and the same map in `scripts/` for bots, one source file each, with a test that both match): `thc_type` / category → section. Proposed:
- `/editorial-analysis/<slug>/`: What to Read, Reading Plan, Editorial Analysis 1-3, Explained Decoded, Indian Express editorial, Hindi editorial summary.
- `/current-affairs/<slug>/`: Daily Current Affairs, PIB Fact Sheets, Evening Recap.
- `/quiz/<slug>/`: Daily Quiz.
- `/upsc-exams/<slug>/`: Mains Answer Practice.
- `/glossary/<slug>/`: Concept of the Day (only if it does not clash with glossary term URLs; else `/upsc-exams/`).
- State PSC Angle: the matching exam hub (`/other-exams/` unless a State PSC hub exists).
- No jobs section. Job posts keep their Entry 8 301s.
Each post gets exactly one primary category from the map; other labels become tags. Bots may only use map categories (test fails otherwise). Say if you change the proposal and why.

**B2 · Permalinks and routing.** `post_link` returns `/<section>/<post-slug>/` for every post with a mapped category. Add rewrite rules for each section so `/<section>/<slug>/` resolves the post, without breaking the hub page itself, its pagination (`/<section>/page/2/`), tool routes (`/tools/...`), the exam shell route (Entry 8 M1) or child pages. `flush_rewrite_rules` once on theme switch/version bump only, not on every `init`.

**B3 · 301s and no duplicates.**
1. Old `/<slug>/` and legacy `/YYYY/MM/<slug>.html` URLs of mapped posts 301 to the new URL in one hop. Unmapped legacy posts keep their URL; list them for RB.
2. `/category/<name>/` archives of mapped categories 301 to their section hub page. Each wrong-section URL (post requested under the wrong section) 301s to the right one.
3. `-2`/`-3` duplicate slugs: list them for RB to trash (Entry 8 list plus any new).
Proof: a script `scripts/check_permalinks.py` that, for every published post: old URL → 301 → new URL (one hop) → 200; new URL's `<link rel="canonical">`, `og:url` and JSON-LD `url` equal itself; breadcrumb = Home > Section > Post. Paste its output on staging or local WP.

**B4 · Sitemaps, menus and listings say the same URL.** Core post sitemap lists only new section URLs (no old `/<slug>/`, no `.html` of moved posts, no category archives of mapped categories). Hub pages, home cards, related posts, search results, RSS and Telegram links use `get_permalink()` only (no hand-built paths). Extend `check_permalinks.py`: every sitemap URL returns 200 with self-canonical; no URL appears twice across all sitemaps; every post link on home and the hub pages equals a sitemap URL.
Proof: the script output, and `grep -rn "home_url(\"/{\$post\|home_url('/' \. \$post" theme` showing no hand-built post URLs remain.

**B5 · Move existing posts (RB applies).** `scripts/recategorise_posts.py`: assigns each live post its primary category from the map (by `thc_type`, else title fallback), moves the rest to tags, and lists empty duplicate categories to delete. `--dry-run` default: prints ID, title, old URL, new URL, old categories, new category. Paste the full dry run. RB runs `--apply`.

---

### Finish
1. Push `ag/e10-urls-automation`, open one draft PR `Entry 10: post URLs under menu sections + daily automation`, with a table: step ID, done/blocked, proof location.
2. In the PR and status file, a section **"For RB"**: the A7 table, the B5 command to run, duplicate posts to trash, unmapped legacy posts, and "Search Console: resubmit wp-sitemap.xml after the theme upload".
3. Tell RB in one line: "Pushed; ready for Claude."

**Not for AG** (RB does these): setting secrets/variables, flipping `AUTO_PUBLISH`, running `recategorise_posts.py --apply`, trashing posts, theme zip upload, Search Console.

---

## 2026-10-31 · Entry 8 · ONE combined order: fix everything in the 31 Oct site report

**This entry replaces Entry 7 and every earlier entry. Do only this entry.** Everything Entry 7 asked is included below. Source: Claude's live-site report `reviews/site-report-2026-10-31.md` (RB has it). Work top to bottom: Top priority first, then Medium, then Low. Do not skip ahead.

**How to work**
- One branch: `ag/e8-fix-all`, from fresh `origin/main`. One commit per step, message starting with the step ID (for example `T1: ...`). Open **one draft PR** at the end. Do not merge. Do not push to `main`.
- Standing rules: everything free, no login wall, no ₹ prices, `THEHINDUCLUB_PAYMENTS_ENABLED` stays false. No new paid API, model or library (free/open source only). Telegram stays as it is.
- **Do not change `AUTO_PUBLISH`**, do not publish, trash or edit live posts yourself. Live-content cleanup is RB's job (list at the end); you give him the exact list.
- **Proof for every step**, pasted into the PR and `docs/ai/ANTIGRAVITY_STATUS.md` under the step ID: `php -l` on every changed PHP file; `pytest -q` passes and `git status` is clean afterwards; for any page change, `python scripts/check_mobile_widths.py` at 360 and 412 px passes (no horizontal scroll, page scrolls by touch); plus the step's own proof below. A step with no proof counts as not done.

---

### TOP PRIORITY (launch-critical: fresh, correct posts and clean Google signals)

**T1 · Scheduler crash.** `DAILY_AI_BUDGET_USD` is empty in the repo variables, so `float("")` crashes `scripts/config.py` (~line 76) before anything runs. Read every numeric env var in `config.py` through one helper (for example `_env_float(name, default)` / `_env_int`) that treats empty or invalid as the default; apply it to every `float(...)`/`int(...)` of an env var. Test: empty, missing and `"abc"` all give the default.
Proof: the test, plus `DAILY_AI_BUDGET_USD="" python scripts/schedule_day.py --dry-run` output.

**T2 · Why nothing publishes (report, then fix the silent green).** Bots save drafts because `AUTO_PUBLISH` is empty (`is_draft = not AUTO_PUBLISH`, config.py:106). Confirm that and look for anything else.
1. Via WP REST (`/wp-json/wp/v2/posts?status=draft,future,publish&after=2026-10-20T00:00:00&per_page=100`, app password): table of ID, title, status, date, slug.
2. For the last 3 Daily Auto-Publish runs: the log lines showing mode (DRAFT/LIVE), post ID created, or why nothing was created.
3. A run that creates zero posts without a logged `skipped: no real source` reason must exit non-zero.
Proof: both tables, and a test for rule 3.

**T3 · Correct post dates.** RB published drafts today and every post titled 20-29 Oct shows "Published 31 Oct". When a bot creates a post for an edition date, set the WP `date` (and `date_gmt`) to that edition date (IST, the slot time), never "now". Template: if the title date and the post date differ, show the title's edition date.
Proof: unit test with an edition date of 25 Oct gives `date` 2026-10-25; dry-run payload pasted.

**T4 · No duplicate posts.** "What to Read in The Hindu Today — 25 October 2026" exists 3 times (`...-25-october-2026/`, `-2/`, `-3/`); 13 Oct and 20 Oct items have `-2` copies. Before creating, every bot must look up existing posts (any status: publish, draft, future, pending) with the same type and edition date and update or skip instead of creating. Same rule for retries.
Proof: test that two runs for the same edition date create one post; plus a list of the existing duplicate IDs (from T2's table) for RB to trash.

**T5 · Job posts stay dead.** Two "Latest Government Job Notifications: 20 October 2026" posts were published again. They redirect to /ssc-exams/ (functions.php ~395-410), but `single.php` related-reading (~line 262) still lists them.
1. Exclude job categories (`government-job`, `government-job-notifications`, `government-jobs`, `latest-jobs`, `sarkari-naukri`, `result`) and any post whose slug matches the job redirect patterns from related posts, home cards, listings, search and the core sitemap.
2. No bot may create a job-notification post (check every script in `scripts/`; remove or hard-disable the job poster workflow if still present).
3. Related-reading must never show two posts with the same title.
Proof: grep showing no job-post creator is reachable; test or curl showing related list without job posts and without duplicate titles.

**T6 · Remove the fake "Page 2" line.** "Turn to Page 2 for Today's Complete Editorial Breakdown..." links to nothing: `single.php:165`, `page-daily-editorial.php:884`, `page-current-affairs.php:681`, and any bot template that writes it. Remove it, or make it an in-page anchor that only shows when that section exists.
Proof: `grep -rn "Turn to Page 2" theme scripts` returns nothing (or only the guarded version).

**T7 · Sitemaps say one thing per page.**
1. Core sitemaps list `/photo-resizer/`, `/typing-test/`, `/age-calculator/` (pages) and `/typing-test/`, `/age-calculator/`, `/about/` as **posts** while the canonical is `/tools/...` or the page. Exclude every non-canonical URL from `wp-sitemap-*`; only the canonical appears anywhere. Give RB the IDs of the 3 old posts with page slugs to trash.
2. Add the hubs that are missing from every sitemap: `/ssc-exams/`, `/upsc-exams/`, `/banking-exams/`, `/other-exams/`, `/quiz/`, `/test-series/` (only if it stays a separate page, see M1), `/current-affairs/`, `/editorial-analysis/`, `/community/`, `/glossary/` (once only). Use `sitemap-tools.xml` or a new `sitemap-hubs.xml` listed in robots.txt.
3. Remove the users sitemap (`wp_sitemaps_add_provider` filter for `users`) so author usernames are not exposed.
4. List for RB: pages in the sitemap that should be unpublished: `/how-to-download-the-hindu-newspaper-pdf/` (copyright and AdSense risk), `/telegram/`, `/upsc-cse-materials/`. Do not unpublish them yourself.
Proof: rendered sitemap XML from a local/staging copy, and a script that checks every sitemap URL's `<link rel="canonical">` equals itself.

**T8 · Internal links point at canonical URLs.** Home, footer and hubs link to `/photo-resizer/`, `/typing-test/`, `/rank-calculator/`, `/age-calculator/`, `/mock-analyzer/`, `/exam-pc-tester/`, `/computer-proficiency/`. Change all to `/tools/<slug>/`. Old paths must 301 to the new ones. Also: `/tools/typing-tests/` must **301** to `/tools/typing-test/` (remove its page-template mapping in `functions.php` ~line 779; keep one of `page-typing-test.php`/`page-typing-tests.php` and say which). Replace any `thehindu.club/p/mydisclaimer.html` or other old Blogger links written by templates/bots with `/disclaimer/`.
Proof: `grep -rn "home_url('/photo-resizer\|/typing-test/'" theme` shows only `/tools/` forms; curl status lines (on staging) for each old path (301) and new path (200).

**T9 · Listing pages show the newest posts with correct links.** `/editorial-analysis/` shows nothing after 20 Oct, a hardcoded "Today's Edition: 25 October" header, cards linking to `editorial-analysis//` and to `/editorial-analysis/<post-slug>/` (wrong path). `/current-affairs/` shows dated rows (31, 18, 17, 16, 15 Oct) with no article behind them, and every week/month PDF button links the same September digest.
1. Both pages list real posts newest first, with `get_permalink()` links, edition date from the post, and pagination.
2. Remove hardcoded dates and rows with no post behind them. Header shows the newest real post's edition date.
3. Each PDF button links its own file, or is hidden if the file does not exist. Remove stale items (for example the 2024 Economics Nobel line in "Week 2").
Proof: test or rendered HTML showing no `//` hrefs and every card href = a real post permalink.

---

### MEDIUM PRIORITY (Entry 7 product work and tool fixes)

**M1 · Every test opens in its own standalone exam page (new tab).** Every mock test, quiz, typing test, steno dictation test, computer proficiency test and mock that a user can take opens with `target="_blank" rel="noopener"` into a standalone exam shell. The shell has **nothing from the website**: no site header, footer, nav, bottom tab bar, ads, AdSense script, cookie bar, chat widget or site branding. Build it as its own template (for example `exam-shell.php`, route `/exam/<test-id>/`), `noindex`.
Layout (modelled on public descriptions of SSC/IBPS/RRB/NTA CBT demos):
1. Login-style screen: candidate name (optional, default "Candidate", saved only in the browser), test name, Sign In button. No real account.
2. Instructions: duration, question count, marking with negative marks, palette colour legend, checkbox "I have read and understood the instructions", then "I am ready to begin".
3. Exam screen: top bar with test name, section tabs and countdown "Time Left hh:mm:ss" (auto-submit at 0); centre "Question No. N", question, radio options, language toggle if bilingual; right panel with candidate name and the question palette with legend Not Visited (grey), Not Answered (red), Answered (green), Marked for Review (purple), Answered & Marked for Review (purple with green tick); bottom bar Mark for Review & Next, Clear Response, Save & Next, Previous. On phones the palette is a drawer.
4. Submit: confirmation with per-section table (questions, answered, not answered, marked, not visited) and Yes/No.
5. Result: score, correct, wrong, unanswered, accuracy, time taken, per-section breakdown, then question-by-question review with right answer and explanation. Retake and Close. Nothing sent to a server.
6. Typing and steno tests use the same shell (instructions, start, timer, submit, result) with their own centre panel (passage or audio player, typing box; WPM, accuracy, errors on the result).
7. State in `localStorage` (refresh keeps answers), warning before closing mid-test, keyboard works, WCAG AA colours, no external fonts or CDNs.
8. Fix the quiz page while you are there: `/quiz/` currently shows "Loading examination question...", empty tables, and a scorecard hardcoded to "Rank 142" and "98.4%" (`page-quiz.php:1049-1053`) with 0 attempts. No fake rank or percentile anywhere: show "—" until a real result exists. Options always render A, B, C, D in order, with an answer key. Decide whether `/test-series/` and `/quiz/` stay one template (functions.php:769) or become two pages; say which.
Proof: list of every test entry point and its shell URL; screenshots of instructions, exam (all 5 palette states visible), submit and result at 360 px, 412 px and desktop; curl of a shell page showing no site header/footer/AdSense markup.

**M2 · Activate steno and every built-but-hidden tool.**
1. Inventory table of everything in `theme/`, `tools/`, `plugins/`, `scripts/` a visitor could use: name, URL, status (live / built but hidden / broken), and why inactive.
2. Steno at `/tools/dictation-practice/`: every passage free, no login, `THC_STENO_PAYWALL` false; audio via the browser Web Speech API at 0.75x/1.0x/1.25x in English and Hindi. Make the WPM labels match the speed mapping (title says 80/100/120 WPM, FAQ disagrees).
3. Every other tool: reachable from `/tools/` and working, or say exactly why not (for example "needs R2 credentials").
4. R2: with no credentials the uploader does not run and shows no error; R2 features are hidden, not broken.
5. Any AI feature uses only a free model (free OpenRouter models already in `AI_MODEL`, or browser-side). No new paid key.
Proof: per-tool table: URL, HTTP status, loads with payments off, no login prompt, no lock badge, main action works (for example "typed passage, got WPM"), no PHP warnings, no console errors.

**M3 · Tools hub and tool content.**
1. `page-tools.php`: heading count = number of cards shown, counted in code. The "AI Descriptive Exam Evaluator" card currently links to the typing test; link it to its own URL returning 200, or remove the card.
2. One photo/signature spec table (a PHP array in one file) used by the resizer, its FAQ and all hubs. Today SSC photo says 350x450 px in the table and 132x170 px in the FAQ, and KB ranges say 20-50, 20-70, 30-70 and 20-300 on different pages. Each row cites its notice and a "last checked" date.
3. Typing test: "2000 key depressions" is ~35 WPM in one section and ~27 WPM in the FAQ. Use one formula (key depressions / 5 / minutes) everywhere.
Proof: curl status for `/tools/` and the Evaluator URL; grep showing the spec array is the only source.

**M4 · Sign-in modal and placeholders.** Remove any copy about Pro, paid, subscribe, members-only, or "unrestricted access" after verification (`footer.php:192`, `:1161`); it must match "100% free". No placeholder identity in markup: `Aditya Sharma` (`footer.php:411`), `user@example.com` / `candidate@example.com` text nodes (`footer.php:278, 317, 414`; `header.php:520`). Form placeholders can stay. With no logged-in user, show nothing. Remove the "100% ad-free" claim (3 places): AdSense is planned.
Proof: grep for those strings returns only `placeholder=` attributes; screenshot of the modal at 360 px.

**M5 · Exam hub accuracy.** Each row gets a source link and "last checked" date; fix or mark "to be confirmed":
- UPSC: CDS I 2027 shown as 13 Apr 2027, a Tuesday (CDS is on Sundays); ESE in the hero but no row; CSE 2026 status says "Mains Evaluation" in the hero and "Interview Soon" in the table; dates with no year.
- SSC: filter "All (7)" but 5 rows; CPO and Stenographer promised but missing.
- Banking: RBI Grade B still "Phase-2 Descriptive" after 19 Oct; "Check Cutoff Reckoner" goes to the age calculator (rename to "Check Age Eligibility" or link a real cutoff page).
- Rail/Defence: COVID +3 yr relief shown for current CENs (check the notice); Group D says both "Calendar Announced" and "Notice Expected Q1 2027".
- All hubs: filter counts computed from rows, not hardcoded.
Proof: before/after table of every changed row with its source URL.

**M6 · Daily post template quality (bots).** Use the 29 Oct "Editorial Reading Plan" as the model: real source links for every item. "What to Read" posts must link each editorial to its source article; no generic boilerplate summary. Meta description = a plain summary of the post, never Testbook/ad copy. Quiz in posts: options A-D in order, answer key, and a fact check against the question (the 25 Oct quiz pairs Article 280 with "Cooperative Federalism"; Art. 280 is the Finance Commission).
Proof: dry-run output of one post of each type, pasted.

---

### LOW PRIORITY (polish)

**L1** Header: "8 Digital Tools" label and title attribute render as "8 Digital Tools Tools" in text readers; keep one label. Remove raw `/profile/ →` path text and literal backticks around ⌘K.
**L2** `style.css`: `Theme Name: The Hindu Club Portal V-2.4.1` (still says V-2.4.0), and bump to 2.4.2 for this release in both places.
**L3** Hash links like `/#editorial-analysis`, `/#current-affairs` (for example `page-upsc-exams.php:228`): point to the real page.
**L4** Monthly digest: if no October digest exists, label the September file "September 2026" everywhere instead of "latest".
**L5** Check `meta-og:*` in view-source: Open Graph tags must use `property="og:..."`.
Proof: grep/screenshots as fits each item.

---

### Finish

1. Push `ag/e8-fix-all`, open **one draft PR** titled `Entry 8: fix all items from 31 Oct site report`, with a table: step ID, done / blocked, proof location.
2. In the PR and status file, a section **"For RB in WP Admin"** listing exact post/page IDs and URLs to trash (duplicates from T4, job posts from T5, 3 old posts with page slugs from T7.1), to unpublish (T7.4), and posts whose date to correct (T3), plus how many drafts are waiting (T2).
3. Tell RB in one line: "Pushed; ready for Claude."

**Not for AG** (RB does these): flipping `AUTO_PUBLISH`, publishing/trashing/redating live posts, setting `DAILY_AI_BUDGET_USD`, Hostinger theme upload, R2 credentials, Telegram, AdSense ID, Search Console.

---

## 2026-10-31 · Entry 7 · Combined order: fix publishing, small fixes, standalone exam pages, activate steno and every built tool

This entry replaces Entries 4 to 6 as your current order. Their rules still hold: everything free, no login wall, `THEHINDUCLUB_PAYMENTS_ENABLED` false, no ₹ prices. Do the steps in order. One branch and one PR per step, named `ag/e7-<step>-<name>`, from fresh `origin/main`. Do not merge. Do not push to `main`.

**Proof rules for every step** (paste the output into the PR and into `docs/ai/ANTIGRAVITY_STATUS.md`):
- `php -l` on every changed PHP file.
- `pytest -q` passes, and `git status` is clean after pytest.
- For any page change: `python scripts/check_mobile_widths.py` at 360 and 412 px passes, with no horizontal scroll and the page scrolls by touch.
- No new paid API, paid model or paid library. Free and open source only.

**Launch rule:** do not change `AUTO_PUBLISH` (the repo variable or `scripts/config.py`). If your finding says it must change, stop and ask RB in your status file. Telegram stays as it is.

---

### Step 1 · Fix the 15-Slot Scheduler crash (P0)

Cause, from Actions run 41160887696 (and runs 2 and 3): the repo variable `DAILY_AI_BUDGET_USD` is empty, so `float("")` crashes `scripts/config.py` line 76 before anything runs.

1. In `scripts/config.py`, read every numeric env var through a helper that treats empty or invalid values as the default, for example `_env_float("DAILY_AI_BUDGET_USD", 1.00)`. Apply it to every `float(...)` and `int(...)` of an env var in `config.py`, not just this one.
2. Add a test: empty string, missing, and `"abc"` all give the default.
3. Run `python scripts/schedule_day.py --dry-run` (or the script's dry-run flag) with `DAILY_AI_BUDGET_USD=""` and paste the output.

### Step 2 · Find out why there are no posts newer than 20 Oct (report first, then fix)

Daily Auto-Publish shows green, but no post after 20 Oct is visible. Claude's reading of the code: the `AUTO_PUBLISH` variable is empty in the workflow env, so every bot saves posts as **drafts** (`is_draft = not AUTO_PUBLISH`). Green runs with drafts is expected under the launch rule. Check that, and check for anything else:

1. With the WP REST API (`/wp-json/wp/v2/posts?status=draft,future,publish&after=2026-10-20T00:00:00&per_page=100`, using the app password), list every post since 20 Oct: ID, title, status, date. Paste the table.
2. For the last 3 Daily Auto-Publish runs, paste the log lines that show the mode (`DRAFT` or `LIVE`), the post ID created, or the reason nothing was created.
3. Make the job fail when it creates nothing. A run that makes zero posts and no logged "skipped: no real source" reason must exit non-zero, so green means something.
4. Report in one table: what was created, its status, and why nothing is public. **Do not publish the drafts and do not flip `AUTO_PUBLISH`.** That is RB's call. Say in one line how many drafts are waiting.

### Step 3 · Small fixes from the #57 check

1. `theme/thehinduclub/style.css`: `Theme Name: The Hindu Club Portal V-2.4.1` (it still says V-2.4.0; `Version: 2.4.1` is right).
2. `/tools/typing-tests/` must return a **301** to `/tools/typing-test/`. Right now it is also mapped as a page template in `functions.php` (around line 779), so it serves 200. Remove that mapping and add the redirect. There are two templates, `page-typing-test.php` and `page-typing-tests.php`. Keep one and say which.
3. Tools hub (`page-tools.php`): the tool count in the heading must equal the number of cards actually shown. Count them in code, not a hardcoded number. The Evaluator card ("Open TheHindu Evaluator Console") must link to a URL that returns 200.
4. Sign-in modal: remove any copy about Pro, paid, subscribe or members-only. It must match "100% free". No placeholder member name (no "John Doe", "Aspirant", "Member" or similar dummy text). Show nothing when there is no logged-in user.
5. Proof: curl status lines for `/tools/`, `/tools/typing-tests/` (301), `/tools/typing-test/` (200) and the Evaluator URL, plus a screenshot of the modal at 360 px.

### Step 4 · Every mock and test opens in its own exam page (new tab, standalone)

Every mock test, quiz, typing test, steno dictation test, computer proficiency test and mock that a user can *take* opens in a **new tab** (`target="_blank" rel="noopener"`) into a standalone exam shell.

**The shell has nothing from the website:** no site header, footer, nav, bottom tab bar, ads, AdSense script, cookie bar, chat widget, or site logo and branding. Build it as its own template (for example `exam-shell.php`, which does not call `get_header()` or `get_footer()`) with its own small CSS and JS file. Load no theme CSS. Add `noindex` to it. Keep the existing landing pages (for SEO and ads) with a "Start test" button that opens the shell.

**Layout to model** (from publicly documented CBT layouts for SSC, IBPS, RRB and NTA demos; Claude built this from written descriptions, not from watching videos; if RB adds screenshots under `/exam-ui-refs/` in the project folder, match those):

1. **Login-style screen:** candidate name field (optional, default "Candidate", saved only in the browser), test name, and a Sign In button. No real account.
2. **Instructions screen:** general instructions (duration, number of questions, marking scheme with negative marks, colour legend for the palette), and a checkbox "I have read and understood the instructions". "I am ready to begin" stays disabled until it is ticked. Language choice (English or Hindi) if the test has both.
3. **Exam screen:**
   - Top bar: test name, section tabs (for example Reasoning, GA, Quant, English), and a countdown timer ("Time Left hh:mm:ss"). Auto-submit at 0.
   - Left/centre: "Question No. N", the question, options as radio buttons, and a "View in" language toggle if bilingual.
   - Right panel: candidate name, then the **question palette** with numbered buttons and a legend: Not Visited (grey), Not Answered (red), Answered (green), Marked for Review (purple), Answered & Marked for Review (purple with a green tick, counted as answered). A count next to each state.
   - Bottom bar: **Mark for Review & Next**, **Clear Response**, **Save & Next**, plus Previous. On a phone the palette folds into a drawer opened by a button.
4. **Submit:** a confirmation screen with a per-section table (questions, answered, not answered, marked, not visited) and Yes/No.
5. **Result screen:** score, correct, wrong, unanswered, accuracy, time taken, per-section breakdown, then a question-by-question review with the right answer and explanation. Retake and Close buttons. Nothing is sent to a server unless the test already saves results; if it does, keep that working without login.
6. **Typing and steno tests** use the same shell (instructions, start button, timer, submit, result) but with their own centre panel: passage or audio player, typing box, and WPM, accuracy, and errors on the result screen.
7. **Behaviour:** state saved in `localStorage` so a refresh does not lose answers; a warning before closing the tab mid-test; keyboard works (Tab, Enter, arrow keys); colours meet WCAG AA; no external fonts or CDNs needed to work.

Use plain JS, or a free open-source library if you need one (MIT/Apache). No paid service.

Proof: list every test entry point and its shell URL; a screenshot of instructions, exam (with all 5 palette states visible), submit and result screens at 360 px, 412 px and desktop; and `curl` of the shell page showing no `adsbygoogle`, no `get_header` output (grep for the site nav class), and the `noindex` tag.

### Step 5 · Activate steno and every built-but-inactive tool

1. **Inventory first.** Make a table of everything built in `theme/`, `tools/`, `plugins/` and `scripts/` that a visitor could use: name, URL, status (live / built but hidden / broken), and why it is inactive. Include at least: steno dictation (`page-dictation.php`, `inc/steno-tool.php`), typing tests, mock analyzer, rank calculator, exam PC tester, computer proficiency, quiz, photo resizer, age calculator, descriptive Evaluator, glossary, and the Radar plugin.
2. **Steno dictation:** live at `/tools/dictation-practice/`, every passage free, no login, `THC_STENO_PAYWALL` false. Audio plays with the browser's free Web Speech API at 0.75x / 1.0x / 1.25x, in English and Hindi. If there are fewer than 10 passages, add 10 original passages (5 English, 5 Hindi) as `steno_passage` posts through a seed script with `--dry-run` by default. The test mode uses the Step 4 shell.
3. **Every other tool on the list:** make it reachable from the tools hub and working, or say exactly why it can't be (for example "needs R2 credentials").
4. **Per-tool end-to-end check** (paste as a table): URL, HTTP status, loads with payments off, no login prompt, no lock badge, the main action works (for example "typed passage, got WPM"), no PHP warnings, no console errors, and 360/412 px pass.
5. **R2:** with no R2 credentials the uploader does not run and shows no error. Any feature that needs R2 is hidden, not broken.
6. If a tool needs an AI model, use only a free one (the free OpenRouter models already in `AI_MODEL`, or a browser-side open model). No new paid key.

### Step 6 · Report

One reply to RB, under 20 lines: each step's PR link and state, the Step 2 table summary (how many drafts are waiting), anything blocked, and anything that needs RB. Then "Pushed; ready for Claude."

**Not for AG** (RB does these): flipping `AUTO_PUBLISH`, publishing the waiting drafts, setting the `DAILY_AI_BUDGET_USD` repo variable (Step 1 makes it optional), Hostinger deploy, R2 credentials, Telegram, AdSense ID, and Search Console.

---

## 2026-10-30 · Entry 4 · Go-live order

Goal: get the site live within a few hours. `main` is the live branch. `AUTO_PUBLISH` stays `False`. Do not merge anything. Claude and RB merge.

**Rules for every PR below**
- Merge `origin/main` into the PR branch. Do not rebase, and never force-push.
- Resolve conflicts, keeping `main`'s behaviour unless the PR is the intended change.
- Run `php -l` on every changed PHP file and `pytest` for Python.
- Post the result on the PR and in your status file.

**Step A: open PRs, in this order** (the order matters: #3 needs the session helpers from #2)

1. **PR #2** (`claude/project-thread-q4gmjo`, draft): sign-in bypass, download proxy and data leaks.
   Highest priority. Confirm every fix is present and tested, then say in one line whether it is ready to mark ready.
2. **PR #4** (`fix-hostinger-url-3250683821785145138`): hardcoded staging URL in automation scripts.
   Make `WP_URL` come only from the environment. No default hostname.
3. **PR #8** (`ag/UX-1-editorial-first`): desktop nav and mobile bottom tab bar.
   Check it does not undo the phone scroll fix from #54 (`touch-action`, `overflow`). Run `scripts/check_mobile_widths.py` at 360 and 412 px and paste the output.
4. **PR #3** (`ag/p0-5a-community-cpt`, draft): community posts as a private CPT with moderation.
   Rebase onto the merged #2 by merging, then check it against the 2026-10-18 must-items. If any is unmet, say which.
5. **PR #5** and **PR #6** (docs only): resolve conflicts in `docs/ai/` files. If the content is already on `main`, say so and recommend closing.

**Step B: go-live checklist** (run on a branch `ag/go-live-check`, report only, change nothing live)
- `AUTO_PUBLISH` is `False` in `scripts/config.py` and in the workflow.
- No secrets in the repo: search for API keys, tokens and passwords. Paste hits, or "none".
- Mobile scroll at 360 and 412 px: `scripts/check_mobile_widths.py` passes.
- Home has exactly one H1.
- `/wp-sitemap.xml` and `/sitemap-tools.xml` load. `robots.txt` names the sitemap.
- `ads.txt` loads and the AdSense publisher ID comes from settings, not a placeholder.
- Smoke test with status and H1 count for `/`, `/tools/`, one single post, `/glossary/`, `/about/`. Paste results.
- Job routes: the redirect map is still waiting on Claude's decision. Do not change redirects.

**Step C: report back** in one reply: the PR list with its state, what is blocked, and the proof for each checklist item. Keep it under 20 lines.

**Not for AG** (RB does these): DNS and domain, the Hostinger deploy, live payment keys and webhooks, R2 credentials, the AdSense publisher ID, Search Console submission, Telegram on or off, and flipping `AUTO_PUBLISH`.

---

## 2026-10-29 · Entry 3 · Order for AG: 8 items, including phone scroll P0

Scope: stay in AG's own files. Do not touch Jules' files. Do not merge, push to `main`, or change AUTO_PUBLISH.

1. **PR #48 (ag/daily-15-schedule).** Drop duplicate commit e75500d so the branch only carries its own schedule changes. Post the new commit list in the PR.
2. **PR #54 (ag/mobile-responsive).** Run `scripts/check_mobile_widths.py` at 360 px and 412 px. Paste the scrollWidth output for both. Keep the style.css bump to 2.4.1 only if the proof passes.
3. **Real sources for the dry-run slots.** Quiz, concept, mains and recap slots cite our own page as the source. Replace each with a real external source URL, or mark the slot "no source yet" so it doesn't publish.
4. **Home page H1.** The home template has no H1. Add one and paste the rendered heading.
5. **Job routes to exam pages.** Job redirects currently go to home. Send me a job-to-exam redirect map for review before changing any redirect. Don't ship a redirect change without my OK.
6. **Status file.** Add an entry for today's work to `docs/ai/ANTIGRAVITY_STATUS.md`.
7. **P0: phone scroll bug.** On phones, touching an editorial box or card stops the page from scrolling. Reproduce in Playwright touch emulation at 360 and 412 px. Paste before and after proof.
8. **Mobile performance pass.** Targets: LCP under 2.5 s, CLS under 0.1, INP under 200 ms. Paste Lighthouse mobile scores before and after.

**Report back:** one reply with what is done, what is blocked, and the proof for items 2, 4 and 7.

---

## 2026-10-18 · Entry 2 · Plan review for P0-5: approved with changes, build part A

Good plan. Choosing a CPT with native `pending`/`publish` statuses is the right call. Split into two PRs: Part A (CPT, moderation, migration, upvotes) on `ag/p0-5a-community-cpt`, and Part B (subscribers as WP users) after I review Part A.

**[must]** The CPT is private: `public => false`, `publicly_queryable => false`, `show_in_rest => false`, `exclude_from_search => true`. The custom community endpoint stays the only read path, and it never returns an email, user ID or session hash.

**[must]** The migration runs only while `get_option('thc_community_migrated') !== '1'`, in batches of 50. Don't delete the legacy option in this PR.

**[must]** One meta row per vote (`_thc_voter`, hashed), checked before adding. `_thc_upvotes` is a cached count.

**[must]** Posting and upvoting require a valid session through `thehinduclub_current_subscriber()`, which uses `thehinduclub_session_valid()`. Return `401` without one.

**[must]** Admin actions use core Publish or Quick Edit, or nonce and capability checks on any custom action.

**Verification:** `php -l` on every changed PHP file. Show migration counts, a pending post hidden from the API, a second upvote returning 409, a signed-out submit returning 401, and `/wp-json/wp/v2/thc_community_post` returning 404. If you can't run local WordPress, say so.

---

## 2026-10-18 · Entry 1 · Start P0-5 (plan only)

Read `docs/ai/BRIEF.md` and the diff of PR #2. Create the branch `ag/p0-5-community-moderation`, add a plan of 10 lines or fewer to `docs/ai/ANTIGRAVITY_STATUS.md`, and push it.

---

## 2026-10-30 · Entry 5 · Addendum to Entry 4: launch with Razorpay off

RB has confirmed: launch with Razorpay disabled. This addendum applies on top of Entry 4 and does not change its text.

1. **Hide or disable every pay, subscribe and checkout control.** That includes the steno Pro gate, any subscription or upgrade button, and any ₹ price shown in the UI. Gate them behind a single config flag set to off. Don't delete the code.
2. **No page may break without Razorpay keys.** With no keys set, every page must load with status 200, no PHP warnings, no 500 errors, and no JavaScript console errors. Check the steno tool and any subscription page by name.
3. **Make the pay check safe.** Any checkout request made while the flag is off must return a clear "not available" response, not an error page.
4. **R2 uploads stay off unless credentials exist.** With no R2 credentials set, the uploader must not run and must show no error on any page.
5. **Report** in your Entry 4 report: the flag name, a list of every control you gated, and the smoke-test output for the steno page and one subscription page with the flag off.

---

## 2026-10-30 · Entry 6 · Addendum: every tool and product free, payments stay off

RB's instruction, which overrides any paywall or login gate in Entries 4 and 5:

1. **Every tool and product is free for every visitor, with no sign-in required.** That covers all `/tools/*` pages, the steno dictation tool and all of its passages, the quiz, the typing tests, the PDFs and any other product. Remove or bypass any "Pro", "locked", "subscribers only" or login wall on them. Don't delete the underlying code.
2. **Payment-related tabs, menu items and plugins stay off.** Keep `THEHINDUCLUB_PAYMENTS_ENABLED` false. Don't load the Razorpay checkout script. Hide any Pro, Upgrade, Subscribe, Pricing or Membership tab or menu item, and deactivate or stop loading any payment plugin.
3. **No ₹ prices anywhere** on any page.
4. **Verify:** list every tool and product URL you checked, with its HTTP status, and confirm each one shows no lock badge and no login prompt. Paste the grep hits for `razorpay`, `checkout`, `subscribe`, `upgrade`, `pricing` and `₹` with their status. Run the smoke test against https://thehindu.club, not localhost.
5. **Report** in one reply: the list of gated items you unlocked, the payment items still off, and the verification output.

---

**Paste to AG:** go: read the newest entry in docs/ai/CLAUDE_NOTES.md on branch claude/ag-order-2026-10-29 and do all of it. Entry 6 is the all-free tools addendum.

**Paste to AG (2026-10-31):** go: read Entry 7 at the top of docs/ai/CLAUDE_NOTES.md on branch claude/project-thread-74sn5x and do it step by step.
