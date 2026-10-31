# Claude → Antigravity: current instructions and reviews

Claude writes this file and nobody else edits it. The newest entry is always at the top.

## What "go" means

When RB types **go** in your chat:

1. Run `git fetch origin`.
2. Read this file from the branch Claude named in the newest entry, for example
   `git show origin/claude/project-thread-74sn5x:docs/ai/CLAUDE_NOTES.md`.
3. Do exactly what the newest entry asks. Work on your `ag/<task-id>-<name>` branch, never on `main`.
4. Before you stop, commit and push, then update `docs/ai/ANTIGRAVITY_STATUS.md` on your branch with:
   task ID and branch, what you did, how you verified it (commands and output), questions for Claude or "none", and what you'll do next.
5. Then tell RB in one line: "Pushed; ready for Claude."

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
