# Claude → Antigravity: current instructions and reviews

Claude writes this file and nobody else edits it. The newest entry is always at the top.

## What "go" means

When RB types **go** in your chat:

1. Run `git fetch origin`.
2. Read this file from the branch Claude named in the newest entry, for example
   `git show origin/claude/project-thread-by3mov:docs/ai/CLAUDE_NOTES.md`.
3. Do exactly what the newest entry asks. Work on your `ag/<task-id>-<name>` branch, never on `main`.
4. Before you stop, commit and push, then update `docs/ai/ANTIGRAVITY_STATUS.md` on your branch with:
   task ID and branch, what you did, how you verified it (commands and output), questions for Claude or "none", and what you'll do next.
5. Then tell RB in one line: "Pushed; ready for Claude."

---

## 2026-10-31 · Entry 9 · ONE combined order: Steno upgrade (bigger library, Hindi fix, answer key, upload page)

**This entry replaces Entry 8 (done, PR #60 merged). Do only this entry, top to bottom, in order.** Source: RB's request of 31 Oct. Files you will touch: `theme/thehinduclub/page-dictation.php`, `theme/thehinduclub/inc/steno-tool.php`, `theme/thehinduclub/data/steno_passages_seed.csv`, `tests/php/steno_tool_test.php`, plus new files named below.

**How to work**
- One branch `ag/e9-steno` from fresh `origin/main`. One commit per step, message starts with the step ID (`S1: ...`). **One draft PR** at the end. Do not merge, do not push to `main`.
- Standing rules: everything free, no login wall, no ₹ prices, `THEHINDUCLUB_PAYMENTS_ENABLED` stays false. Free/open-source tools only, no paid API or library. Do not touch `AUTO_PUBLISH`, Telegram or the bots.
- **Proof for every step**, pasted into the PR and `docs/ai/ANTIGRAVITY_STATUS.md` under the step ID: `php -l` on every changed PHP file; `pytest -q` passes and `git status` is clean after; `python scripts/check_mobile_widths.py` at 360 and 412 px passes for every changed page; plus the step's own proof. No proof = not done.

---

### S1 · Fix the dictation test itself (do first; S2-S4 build on it)

Bugs Claude found in `page-dictation.php`:
1. **The passage text is shown on screen while it is dictated** (`passageTextContent` gets `p.content` on load). That turns the test into reading. Hide the text until the student submits.
2. **`pCanPlay()` is declared twice** (~line 340 and ~line 425). The second one wins and ignores `PAYWALL_ENABLED`, so it can call `openRazorpayCheckout()`. Keep one version: when the paywall is off, always true. Remove every Razorpay button/call from this page while payments are off.
3. **Speed buttons are fake.** `rate = 1.25` is not 100 WPM; TTS speed depends on the voice. Build a pacing engine: split the passage into short chunks (one sentence or ~12 words), speak chunk by chunk, measure real elapsed time, and adjust rate and gaps so the actual speed stays within ±5% of the chosen WPM. Speeds offered: 60, 80, 100, 120 WPM (plus custom 40-140). Show a live "words spoken / elapsed / actual WPM" counter. Chunking also fixes Chrome's known cut-off of long utterances.
4. Add the exam flow: choose passage + speed → "Start" (3-second countdown) → dictation → "Dictation over, now transcribe" with a timer (English 50 min, Hindi 65 min by default, editable; show it as the SSC rule) and a large `<textarea>` (with `lang="hi"` for Hindi) → **Submit**.

Proof: screen recording or 3 screenshots (during dictation the text is not visible; after Submit it is); console log of the measured WPM for 80 and 100 WPM on one English passage (must be 76-84 and 95-105).

### S2 · Answer key after every test (MANDATORY, now and for every future steno test)

RB's rule: **after Submit, the next screen always shows the full dictation text as the answer key**, so the student can check every word.
1. Build it as one shared component, e.g. `theme/thehinduclub/inc/steno-result.php` + a small JS module, that any steno/dictation page includes. No steno test may exist without it.
2. The result screen shows: the full original passage; the student's text; a word-by-word comparison (correct, omitted, extra, wrong word, colour-coded and with a legend that does not rely on colour alone); counts of full and half mistakes (SSC style: omission/substitution/addition = full, spelling/punctuation/capital = half); error %; **score out of 100** = `round(100 × (1 − (full + 0.5·half) / total_words))`, minimum 0; pass/fail against the exam's allowed error (SSC Grade C 5%, Grade D 7%; store the limit per exam in `exam-specs.php`); a list "Mistakes to fix" (each mistake: your word → correct word).
3. Hindi comparison: normalise both texts with Unicode NFC, strip zero-width chars, compare by whitespace-split words (never `str_word_count`), treat `।` and `.` as the same punctuation.
4. Buttons: "Try again", "Next passage", "Download result (PDF/print)". Nothing is saved to the server unless the student uses S4.
5. Guard test: a PHP/pytest test that fails if any template containing a dictation player does not include the result component.

Proof: screenshots of the result screen for one English and one Hindi passage with deliberate mistakes; unit tests for the scoring (exact match = 100, 10% wrong words = 90, Hindi NFC vs NFD input gives the same score).

### S3 · Fix Hindi dictation (find the real cause first)

1. **Diagnose and write the cause in the PR before fixing.** Check on Chrome desktop (Windows), Edge, Chrome Android and one iPhone/Safari: (a) `speechSynthesis.getVoices()` is empty on first call (voices load async; current code never waits for `voiceschanged`), (b) the device has no `hi-IN` voice, (c) Hindi text in the DB is broken (mojibake/`?` marks; DB must be utf8mb4), (d) long utterance cut-off. Paste a table: device/browser → voices found → result.
2. Fix: wait for `voiceschanged` (with a 2-second timeout); prefer voices whose `lang` is `hi-IN` (e.g. "Google हिन्दी", "Microsoft Swara/Madhur"); load the free **Noto Sans Devanagari** font (OFL) for Hindi text and textarea.
3. **Guaranteed fallback for devices with no Hindi voice**: pre-generate audio for every Hindi passage with a free open-source TTS that has a Hindi voice (check Piper first, else eSpeak NG; confirm the licence of the voice model allows commercial use and note it in the PR). Add a script `scripts/build_steno_audio.py` that makes one compressed file (Opus or MP3, ~32-48 kbps) per passage at 80 WPM. Store in R2 if configured (existing `inc/r2-uploader.php`), else in the theme's uploads folder. The player uses `audio.playbackRate` (with `preservesPitch`) for other speeds. If no voice and no audio: show a clear message with steps to add a free Hindi voice (Windows: Settings > Time & language > Speech; Android: Google Speech Services > Hindi), never a silent button.
4. Do the same audio fallback for English (optional, only if time allows; English voices exist on all common devices).

Proof: the device table before and after; a recording/screenshot of a Hindi passage playing on at least one device that had no Hindi voice (using the audio fallback); the licence line for the TTS voice.

### S4 · Bigger passage library (standard Indian exam patterns)

Current library is 13 seed passages + 13 fallbacks, too small.
1. Add **at least 48 new passages: 24 English + 24 Hindi**, original text written by you in the exam style, or genuinely public-domain/official text (e.g. Constitution of India articles, PIB press releases, Parliament proceedings). **Never copy coaching-institute or past-paper passages** that are not public domain. Put the source line in a `source` column.
2. Cover these patterns, each with English and Hindi: SSC Stenographer Grade D (80 WPM, 10 min ≈ 800 words); SSC Grade C (100 WPM, 10 min ≈ 1000 words); High Court / District Court steno (100-120 WPM, legal and judgement style); CRPF / BSF / ITBP / Delhi Police Head Constable Ministerial and ASI Steno (80 WPM, 10 min); state-level (UPSSSC, Bihar, MP, Rajasthan) steno; plus short 5-minute practice drills at 60 WPM for beginners. Topics: parliament speeches, budget/economy, legal/court, administration, current affairs, editorials.
3. New CSV columns: `exam, speed_wpm, duration_min, source` (word count is computed). Update the importer, keep old CSVs importing. The exam picker on the page filters by exam, language and speed.
4. Word count must match `speed_wpm × duration_min` within ±5%; a test checks every row.
5. Keep all passages free (paywall is off).

Proof: a table exam × language × count; the word-count test passing; one screenshot of the filters.

### S5 · Upload page for handwritten shorthand (build now; AI review later)

1. New page `/steno-upload/` (template `page-steno-upload.php`), linked from the result screen ("Upload your shorthand notebook for review") and from the steno page. No login: student enters a name (optional) and picks the passage they wrote.
2. Upload: JPG/PNG/WebP/PDF, max 5 MB each, max 3 files. Server-side checks: real MIME type, re-encode images (strips EXIF/GPS), WP nonce, honeypot field, rate limit 5 uploads per IP per day, privacy note ("deleted after 30 days"). Storage: free only, R2 if configured else a non-public folder under `wp-content/uploads/steno-submissions/` with an `.htaccess` deny and files served only through a PHP handler. Auto-delete after 30 days via WP cron.
3. Data: private CPT `steno_submission` (not public, not in sitemap or search) with: passage ID, files, typed transcription (copied from S2 if the student came from the result screen), status (`pending_review` / `reviewed`), and reserved review fields: `review_score` (0-100), `review_mistakes` (JSON list of {wrong, correct, note}), `reviewer` (`ai` / `teacher`), `reviewed_at`. Admin list in WP Admin with thumbnails and a manual "Add review" box (score + mistakes) so RB or a teacher can review by hand now.
4. Student gets a private result link with a random token (no login), e.g. `/steno-upload/result/<token>/`, showing "Under review, coming soon" until reviewed, then score out of 100 + "Mistakes to fix". `noindex` on these pages.
5. One function as the single hook for the future AI reviewer: `thehinduclub_steno_review_submission( $submission_id ) : array{score:int, mistakes:array}`. For now it returns `status: coming_soon` and does nothing else.

Proof: screenshots of upload, admin list, manual review, and the token result page (before and after review); tests for: wrong file type rejected, 6th upload in a day rejected, direct file URL returns 403, result page has noindex.

### S6 · (Separate, last, optional) AI review of the handwritten upload

Claude's view: free vision models cannot reliably read Pitman/Hindi shorthand outlines yet, so do **not** ship an AI score from the image. Instead write a 1-page note `docs/ai/steno-ai-review-plan.md`: which free/open models you tested (if any) on 3 sample photos, what they got right, and a plan for later (e.g. student's typed transcription + image, teacher-in-the-loop). Leave the "coming soon" state in S5. The score out of 100 that students get today comes from S2 (their typed transcription versus the answer key).

---

### For RB (after the PR is merged and the theme zip is uploaded)
- WP Admin > Steno Passages > Import: click "Seed passages" once to load the new library.
- Pages > Add New: create page "Steno Upload", template "Steno Upload", slug `steno-upload`.

### When you finish
Push, open the draft PR "Entry 9: steno upgrade (S1-S6)", update `docs/ai/ANTIGRAVITY_STATUS.md`, and tell RB: "Pushed; ready for Claude."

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
