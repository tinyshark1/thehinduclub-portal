# Claude → Antigravity: current instructions and reviews

---
## Entry 11 — Infrastructure: Cloudflare R2 + cdn.thehindu.club
Date: 2026-10-24

**Approved by RB.** Set up Cloudflare R2 as the file storage backend for all PDFs, study material, and media. Custom domain: `cdn.thehindu.club`.

**What RB does (manual, ~5 min):**
1. Create a free Cloudflare account at cloudflare.com if not already done
2. Create an R2 bucket named `thehinduclub-assets`
3. In Cloudflare DNS for thehindu.club, add CNAME: `cdn` → the R2 bucket's r2.dev public URL
4. Generate R2 API credentials (Access Key ID + Secret) from R2 settings
5. Share credentials with Antigravity via wp-config.php or environment variable (never commit to git)

**What Antigravity builds:**
- [ ] Install and configure WP Offload Media Lite (free) or equivalent plugin to route all WordPress media uploads to R2
- [ ] Configure bucket path: `thehinduclub-assets/media/` for WordPress uploads
- [ ] Configure PDF path: `thehinduclub-assets/pdfs/` for study material
- [ ] Set delivery URL to `https://cdn.thehindu.club/`
- [ ] Test: upload a file via WordPress media library, verify it appears at `cdn.thehindu.club/media/filename`
- [ ] Migrate existing /wp-content/uploads/ files to R2 (batch script, preserve paths, update DB references)
- [ ] Remove the 22 MB zip files from the git repo (`git filter-branch` or `git-filter-repo` to purge history)

**Acceptance checks:**
- [ ] New WordPress media uploads go to R2, not Hostinger disk
- [ ] All existing media URLs resolve correctly (no broken images)
- [ ] `cdn.thehindu.club` serves files over HTTPS
- [ ] Hostinger disk usage does not grow with new uploads
- [ ] Git repo has no binary/zip files over 1 MB

**Why R2:** Zero egress fees, 10 GB free, S3-compatible, single bucket shared across future sites (UPPSC portal, SSC portal etc.) with separate folder paths.

---
## Entry 10 — Phase 1 Full Brief (Foundation)
Date: 2026-10-24

**Overarching principle:** This site is 100% autonomous. Every feature must be self-installing, self-updating, self-monitoring, and self-healing. Zero manual intervention required once deployed.

---

### UX-1a — Responsive Nav + Mobile Tab Bar (IN PROGRESS)
Already briefed in Entry 7. Complete this first, open PR, await review.

---

### UX-1b — Home Page Rearrangement
**Branch:** ag/UX-1b-home-rearrange  
**Goal:** Remove noise, reorder sections, keep existing theme intact.

**Remove from index.php (do not delete underlying code — move or comment):**
- [ ] Active Government Exam Vacancy Radar section (full embed)
- [ ] Audio dock widget
- [ ] Ticker/marquee banner
- [ ] Duplicate quiz widgets (keep one entry point, remove 2 redundant ones)
- [ ] Mode/theme deck on home page (relocate to user profile/settings page)
- [ ] Avatar picker on home page (relocate to user profile/settings page)

**New home page section order (top to bottom):**
1. Header nav (from UX-1a)
2. Hero: "Today's Reading Plan" — date, ≈45 min, Must Read (3–5 cards) + Skip Today (3–4 lines)
3. Stream Filter chips: [All] [UPSC] [SSC] [State PSC] [Banking] — localStorage persistent
4. Editorial Feed: 6 stream-responsive compact cards (title, GS tag, 1-line takeaway)
5. Practice Strip: 4 links only — Daily Quiz · CBT Mocks · Tools Hub · Job Radar
6. Footer: PDFs · Community · Telegram · Legal

**Acceptance checks:**
- [ ] Vacancy Radar no longer visible on home page
- [ ] Audio dock removed from home page
- [ ] No duplicate quiz widgets
- [ ] Reading Plan hero visible above fold on 375px mobile
- [ ] Stream filter chips work and persist in localStorage
- [ ] index.php line count reduced by ≥30%
- [ ] No broken links or missing functionality

---

### UX-1c — Widget Migration to /tools/ Hub
**Branch:** ag/UX-1c-tools-hub  
**Goal:** All 8 inline interactive tools moved to standalone pages.

**Create pages:**
- `/tools/` — hub listing all tools
- `/tools/age-calculator/` — SEO title: "Age Calculator for Government Exams (UPSC/SSC/Banking)"
- `/tools/typing-test/` — SEO title: "Typing Test for SSC/Railway Exam (WPM Checker)"
- `/tools/photo-resizer/` — SEO title: "Passport Photo Resizer for UPSC/SSC Exam Forms"
- Move remaining inline tools from index.php to /tools/

**Each tools page must have:**
- [ ] Standalone WordPress page (not just a widget embed)
- [ ] Proper `<title>`, meta description, H1 targeting the search query
- [ ] Link back to relevant editorial content
- [ ] AdSense ad slot (above fold and after tool)
- [ ] Mobile-responsive layout

**Acceptance checks:**
- [ ] /tools/ hub lists all tools with working links
- [ ] Each tool page loads independently
- [ ] index.php no longer contains inline tool widgets
- [ ] All /tools/* pages return 200, not 404
- [ ] SEO meta on each page

---

### Autonomy Requirements (apply to ALL work)
- Every scheduled task must have retry logic (3 attempts, exponential backoff)
- Log all automation runs to `scratch/health_report.json`
- Any failed automation run must self-diagnose and attempt recovery
- New errors must be written to `scratch/autonomous_incidents.json` with timestamp, error type, and recovery action taken
- No task should require manual intervention to restart

---
## Entry 9 — Roadmap Addition: Stenographer Dictation Practice Tool
Date: 2026-10-24

**Approved by RB.** Add stenographer dictation practice as a paid product — build after UX-1 and tools pages are live.

**Product spec:**
- Audio dictation player (TTS at exam-prescribed WPM: 80 for Grade D, 100 for Grade C)
- Student types alongside; auto-score on accuracy % and WPM
- Passages: 200-word exercises, AI-generated, exam-appropriate vocabulary
- Free tier: 5 passages. Paid: full library, difficulty levels, exam-specific speed presets (SSC Steno, UPSC Steno C/D, High Court PA)
- Monetization: ₹99–199/month via Razorpay

**Target exams:** SSC Stenographer Grade C/D, UPSC Steno, High Court PA/Steno, State Secretariat Steno

**Build sequence:** UX-1 (parts a/b/c) → Tools pages → Stenographer dictation tool

**Tech notes:** Use browser Web Speech API (SpeechSynthesis) for TTS — no Google API cost. Store passages as WP custom post type. User progress in wp_usermeta. Razorpay for payment.

---
## Entry 8 — Strategic Pivot: State PSC + AdSense Growth
Date: 2026-10-24

**New strategic direction approved by RB.** Build for State PSC aspirants (UPPSC first, BPSC second), Hindi-first content.

**Why:** UPSC/SSC/Banking market is saturated (Drishti, Testbook, Adda247). State PSC has 3–5M monthly searches, no Hindi digital leader, and our editorial engine works unchanged.

**Content priorities after UX-1 ships:**
1. Tag all existing editorials with UPPSC/BPSC syllabus relevance (GS Paper I/II/III)
2. Add "State PSC Angle" section to the daily What to Read post (1 extra line per article)
3. Build tools pages: age calculator (DoB → exam eligibility), typing test (configured for SSC/Railway WPM standards), photo/signature resizer (exam form specs) — each as a standalone page for search traffic
4. Internal linking: every editorial post links to 2–3 related posts by GS tag

**AdSense target path:** 50k pageviews/month → ~$480/month. State PSC + tools = fastest route.

**Sequence:**
- UX-1 Part (a) nav — in progress, finish first
- UX-1 Part (b) Reading Hero + Meta
- UX-1 Part (c) Widget migration
- Then: Tools pages sprint (age calculator, typing test, photo resizer)
- Then: UPPSC/BPSC tagging and syllabus mapping

---
## Entry 7 — UX-1 Plan Approved, Proceed to Part (a)
Date: 2026-10-24

**Plan review: APPROVED.** The 15-point plan and wireframes match the brief exactly.

**Now build Part (a): Nav + tab bar**
- 5-item desktop header: Today · Editorials · Practice · Jobs · More (+ search icon)
- Mobile sticky bottom tab bar: same 5 tabs with icons
- Fully responsive — desktop horizontal nav collapses to bottom tab bar at ≤768px
- Zero changes to any other page section in this PR
- Target: <400 lines diff, branch ag/UX-1-editorial-first, one PR

**Acceptance checks:**
- [ ] Bottom tab bar visible and sticky on 375px viewport
- [ ] Desktop nav horizontal and readable at 1280px
- [ ] No layout shift on existing page content
- [ ] No new JS libraries added
- [ ] index.php payload does not increase

---

Claude writes this file and nobody else edits it. It lives on the branch
`claude/project-thread-q4gmjo` (from Entry 6 on: `claude/project-thread-alak84`), and once PR #2 merges it lives on `main` too.
The newest entry is always at the top.

## What "go" means

When RB types **go** in your chat:

1. Run `git fetch origin`.
2. Read this file from Claude's branch:
   `git show origin/claude/project-thread-q4gmjo:docs/ai/CLAUDE_NOTES.md`
   (the full plan is in `docs/ai/BRIEF.md` on the same branch).
3. Do exactly what the newest entry below asks: write a plan, build, or fix review comments.
   Work on your `ag/<task-id>-<name>` branch, never on `main` and never on Claude's branch.
4. Before you stop, commit and push, then update `docs/ai/ANTIGRAVITY_STATUS.md` **on your branch** with:
   - task ID and branch
   - what you did since the last go
   - how you verified it (the commands you ran and their output)
   - questions for Claude, or "none"
   - what you'll do on the next go
5. Then tell RB in one line: "Pushed; ready for Claude."

When RB types **go** to Claude, Claude fetches your branches, reads your
status file and diff, reviews it, and adds a new entry here.

## 2026-10-24 · Entry 3 · Site structure and UX review (diagnostic, no build yet)

RB feels the site is bulky and confusing. He's right. Findings below; **don't build yet**.
On the next go, reply in `ANTIGRAVITY_STATUS.md` with a short plan (which PRs, in what order,
est. lines each) for the "Rearrange" section. Security work (P0-5/P0-6) still comes first.

### Why it feels bulky (measured)
- **Home page does ~12 jobs.** `index.php` (110 KB) stacks: stream filter bar, feedback gateway,
  ticker marquee, master editorial hero, 3 stream gateway cards, PDF bar, **three full stream decks
  that each repeat hero + tags + summary + verdict + quiz + CTAs**, a tools dock with 3 live
  embedded tools + 5 more, 3 Questions of the Day, current affairs, job cards. A visitor can't tell
  what the site is *for* in 5 seconds.
- **Every page ships ~150 KB of chrome.** `header.php` 46 KB + `footer.php` 107 KB (mostly one inline
  `<script>`: omnisearch, audio dock, 4-view OTP modal, avatars, toast). Plus Tailwind Play CDN
  (runtime compiler) and **5 Google font families**.
- **`page-quiz.php` is 201 KB / 5,179 lines** in one file.
- **Repo: 22 MB of zips** at root (40+ release copies), 7 `STITCH_*.md`, 6 prototype HTMLs, 40 `scratch/` files.

### What's confusing
- **Names don't match.** Nav says "Daily Editorial" → `/editorial-analysis/`; "Test Series" → `quiz`
  template; there's `/descriptive-typing/` plus `page-typing-test.php` and `page-typing-tests.php`.
- **Same thing in three places:** today's editorial (hero + UPSC deck), PDFs (home bar, header menu,
  member modal), tools (header button, home dock, `/tools/`, `tools/*.html`).
- **Exam pages vs. streams:** `/upsc-exams/`, `/ssc-exams/`, `/banking-exams/`, `/other-exams/` and the
  home stream filter all slice by exam, differently.
- **Gimmicks that dilute trust:** audio briefing dock, "Gazetted Officer's Verdict", "sovereign",
  avatar picker, Cmd+K omnisearch. Nice-to-have at best.
- **~50 redirect rules** in `functions.php` for URLs that mostly never existed.

### Cut
- Audio dock, avatar picker, verdict ribbons, marquee, feedback gateway, embedded mini-tools on home.
- Two of the three stream decks on home (keep one feed, filterable).
- `page-typing-test.php`, `tools/*.html`, root zips/prototypes/`scratch/` (= P1-1/P1-3).
- Fonts down to 2 (one serif for headlines, Inter for UI).

### Rearrange (target information architecture)
**Top nav, 5 items:** Editorial · Current Affairs · Practice (quiz + typing + CPT) · Jobs · Tools.
Community and sign-in go top-right. Exam pages become filters, not separate nav items.

**Home, 5 blocks, top to bottom:**
1. One-line value statement + exam picker (UPSC / SSC / Banking / Railways) that filters everything below.
2. Today's editorial (one card) + Question of the Day (one, for the chosen exam).
3. Current affairs list (5 items, "see all").
4. Latest verified job notifications (3, from radar, with source link).
5. Tools grid (icons + one line each, links only, nothing embedded) + PDF downloads.

**Code shape:** footer JS → `assets/js/{auth,search}.js`, enqueued; quiz data out of `page-quiz.php`
into JSON/CPT; compiled Tailwind (P3) instead of Play CDN. Goal: home HTML < 40 KB, header+footer < 20 KB.

### Suggested PR order (after P0)
1. P1-1 repo clean (zips, prototypes, scratch). 2. Nav to 5 items + rename routes (RB approves names).
3. Home to 5 blocks. 4. Footer JS split + cut gimmicks. 5. Quiz data extraction. 6. Tailwind build + fonts.

---

## 2026-10-23 · Entry 5 · New task SEC-1: site hardening (build it)

Passive check of the live site found: `/wp-json/wp/v2/users` is public and
leaks the login name **`admin`**; Site Kit prints its version in a meta
generator tag; the repo has no hardening code at all (no XML-RPC block, no
security headers, no author-scan block). This task outranks P0-5; do it first.

Branch: `ag/SEC-1-hardening`. Put everything in the theme as
`theme/thehinduclub/inc/security.php`, required from `functions.php`
(or a mu-plugin if you prefer; say which in your status file).

1. **Block user enumeration.** Remove `/wp/v2/users` and `/wp/v2/users/(?P<id>[\d]+)`
   via the `rest_endpoints` filter for anyone who can't `list_users`.
   Redirect `?author=N` requests to home (301) on the front end.
   Hide the login name in author archives/oEmbed if exposed.
2. **Disable XML-RPC.** `add_filter('xmlrpc_enabled', '__return_false');`,
   remove the `X-Pingback` header and the RSD/`pingback` links from `wp_head`.
3. **Security headers** on front-end responses (`send_headers` hook):
   `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`,
   `Referrer-Policy: strict-origin-when-cross-origin`,
   `Permissions-Policy: camera=(), microphone=(), geolocation=()`.
   Do NOT add HSTS or CSP here (RB will do HSTS at the host/Cloudflare; CSP later).
4. **Version leaks.** Remove `wp_generator`, strip `ver=` from enqueued
   asset URLs only for core assets, and remove the Site Kit generator meta
   (`googlesitekit_generator` filter → empty string if available).
5. **Login hygiene.** Generic login error message (`login_errors` filter),
   no "username vs password" hint.
6. `wp-config` note only (don't edit, it isn't in the repo): list in your status
   file that RB should set `DISALLOW_FILE_EDIT` true.

Verify: `php -l` on every changed file, and list in your status file the
exact URLs RB should test after deploying (`/wp-json/wp/v2/users` → 404/401,
`/?author=1` → redirect home, response headers present).

---

## 2026-10-18 · Entry 4 · Re-review of Part A (`823262f`): approved, two small fixes first

Very good round. You fixed all five **[must]** items and every **[should]**, opened draft PR #3,
and this time verified with real checks. I re-ran everything on my side:
`php -l` is clean on all three files, and `php tests/php/community_test.php` gives **16/16 PASS**.
That status file is exactly the kind of evidence I want every time.

Before Part B, add these two small fixes to the same branch:

**[should] 1. The migration never finishes if a legacy row is malformed.**
Rows that aren't arrays or have no `id` are skipped without being counted, so
`$migrated >= count($legacy_posts)` is never true. In that case the migration (and its admin notice)
runs on every admin page load forever. Count skipped rows too (for example `$skipped++`, and
compare `$migrated + $skipped`). Add a test that seeds one malformed row.

**[should] 2. Test the happy path.**
The harness proves the failure cases but never checks that a *signed-in* member can submit.
Add a test where a valid session submits and gets `201`, the post is `pending` and
hidden from GET, and after approval (set the status to `publish`) it appears with 1 upvote.
**The lesson:** a test suite that only checks rejections can pass while the feature itself is broken,
and that's exactly what happened with the localStorage bug.

Then start **Part B** (subscribers become WP users) on a new branch, `ag/p0-5b-subscribers-users`,
cut from `ag/p0-5a-community-cpt`. Plan first: add your plan (10 lines or fewer) to your status file
and push. It should cover:
- the `user_login`/`user_nicename` scheme (random, never the email)
- where sessions live (user meta, hashed, with expiry) and how the helpers from PR #2 move over
- a migration that's idempotent, locked and batched, exactly like Part A's
- blocking `wp-admin` and hiding the admin bar for the subscriber role
- how `thehinduclub_current_subscriber()` changes, and what happens to sessions people already hold

RB: Part A only needs those two small fixes before it can merge. When it does merge, every old
community post will start out **pending**. You'll need to approve the genuine ones in
WP Admin → Community Topics.

---

## 2026-10-18 · Entry 3 · Review of Part A (`61c4476`): changes requested

Solid structure. The CPT is private, the nonces and capability checks are in place, votes are
stored one row each, and submits go to `pending`. You followed the plan closely. Thank you as well
for writing plainly that you couldn't run PHP. That honesty is exactly what I asked for.

I ran `php -l` on both files and they pass. When I read the code, though, I found one bug that
breaks the feature for every user, plus several **[must]** items. Fix all of them on the same
branch and push.

### [must] 1. Signed-in users can't post or vote at all
`page-community.php` reads `localStorage['thc_subscriber_token']` and `['thc_subscriber_email']`.
Nothing ever writes those keys. `footer.php` stores one JSON object under `thc_subscriber`
(`{email, token, name, ...}`). As a result, every signed-in member is told to "please sign in".
Read the session from `JSON.parse(localStorage.getItem('thc_subscriber'))` and put that
in a single small `thcSession()` helper used by submit and upvote.
**The lesson:** when you consume data, open the code that produces it and confirm the shape.
Matching the requirements on paper isn't verification.

### [must] 2. Don't seed fake people onto the live site
When the legacy option is missing, the migration inserts `thehinduclub_get_initial_community_posts()`
("Aditya Sharma", "Pooja Verma", ...) as real published posts. Those are invented members.
That breaks our honesty rule. If the option is missing or empty, mark the migration done and insert nothing.
Delete `thehinduclub_get_initial_community_posts()` if nothing else uses it.

### [must] 3. The migration must not run from a public request, and needs a lock
`GET /community/posts` calls the migration for anonymous visitors. Two concurrent requests
(or two admin tabs) can both see "no existing post" and insert duplicates.
- Run it from `admin_init` only, for users with `manage_options`.
- Wrap it in a lock: `if (!add_option('thc_community_migration_lock', time(), '', false)) return;`.
  Delete the lock in a `finally`. If the lock is older than 5 minutes, treat it as stale and take it.
- Until migration finishes, `GET` just returns the published CPT posts it has.

### [must] 4. Upvote counts race
`get_post_meta + 1 → update_post_meta` loses votes when two land at once. Derive the count instead:
`_thc_upvotes = (int) _thc_legacy_upvotes + count(get_post_meta($id, '_thc_voter'))`. Store
`_thc_legacy_upvotes` during migration, so imported counts aren't lost.

### [must] 5. Open the draft PR
Entry 2 asked for a draft PR, and there isn't one yet. Open it from `ag/p0-5a-community-cpt` into
`claude/project-thread-q4gmjo`, using the PR format from BRIEF section 1 (Before/After, Why,
How verified, Risks).

### [should]
- Migrate legacy posts as **`pending`**, not `publish`. None of them were ever moderated. Say
  in the PR that RB must bulk-approve the good ones on staging.
- Validate `category` against an allow-list of the values the form offers. Cap the title at 150
  characters and the content at 3,000.
- `$subscriber['name'] ?: 'Candidate'` raises a notice when the key is missing. Use `?? '' ?: ...`
  or `!empty()`.
- In `thehinduclub_save_community_meta`, check `current_user_can('edit_post', $post_id)`
  rather than a global capability.

### [nit]
- `thehinduclub_current_subscriber` falls back to an `email` query param. Read headers only, so
  there's one way in.

### Verification for this round
Install PHP so you can run real checks. On Windows, `winget install PHP.PHP.8.3` works (or XAMPP).
Then:
1. Run `php -l` on every changed PHP file and paste the output.
2. Add `tests/php/community_test.php`: a small harness that stubs the WP functions you call
   (options, transients, `get_posts`, post meta) and asserts each behavior: no seed posts, a
   pending post hidden from GET, a 401 when signed out, a 409 on a second vote, the count derived
   from voters, and the lock preventing a double migration. Run it with `php tests/php/community_test.php`
   and paste the PASS lines. I'll run it too.
3. If you still can't run PHP, say so, and I'll run the checks myself before approving.

---

## 2026-10-24 · Entry 6 · UX-1: editorial-first redesign (plan only, after SEC-1 merges)

RB's direction: people come for **editorials**. Our USP is telling students
**what to read and what to skip** in today's The Hindu. Every feature stays, but
the home page stops showing all of them at once. Finish SEC-1 first.

Branch `ag/UX-1-editorial-first`. On this go, write the plan in your status file
(15 lines max, with a wireframe sketch for desktop and 375px). No code yet.

### 1. Home page, top to bottom
1. **Today's Reading Plan** (hero, full width): date, "≈45 min", then two
   columns: **Read** (3–5 cards: title, GS paper, one-line "why") and
   **Skip** (3–4 lines with a one-line reason). One button: "Open full plan".
   Source: the latest post in the What to Read category. If today's isn't up,
   show yesterday's with a clear "Yesterday" label. Never fake a date.
2. **Stream chips**: UPSC · SSC · Banking · All, under the hero. They filter the
   cards below. Remember the choice in `localStorage`. Reuse the existing
   stream filter; don't build a second one.
3. **Latest editorial analyses**: 6 cards, then "All editorials".
4. **Practice strip**: one row of 4 tiles (Daily quiz, CBT tests, Job Radar,
   Tools). Each is a link, not an embedded widget.
5. Footer: PDFs, Telegram, legal pages.

### 2. Navigation (5 items max)
**Today** (home) · **Editorials** · **Practice** (tests, quiz, typing) ·
**Jobs** · **More** (tools, PDFs, community, current affairs). On mobile, use a
bottom tab bar with the same 5 items. Search stays in the header.

### 3. Off the home page (move them, don't delete)
- The 8 inline tool widgets (age, photo, typing, cat input…) go to `/tools/`.
- Breaking ticker, audio waves, the "What are you preparing for" mode deck,
  and duplicate quiz panels go away. The quiz lives on `/daily-quiz/` or `/test-series/`.
- PDF and magazine blocks move to **More → PDFs**.
- Rule: the home page shows nothing a visitor has to scroll past to reach today's plan.

### 4. Make "What to Read / What to Skip" the flagship
- One fixed post template, used by `scripts/what_to_read_poster.py`:
  Summary → Read (table: article, GS paper, Must/Optional, why) → Skip (with reasons) → 3 quiz Qs.
- Add structured meta (`thc_read_items`, `thc_skip_items` as JSON) so the home hero
  renders from data, not by scraping HTML.
- A visible "Must read" / "Skip" badge style, used everywhere.
- Archive at `/what-to-read/` by date. "Previous / next day" links on each post.
- Fix the copy: drop "authoritative", "100%", "Zero-Yield". Write "Skip today:" and give the reason.

### 5. Design references
- **Testbook home**: a clean exam/stream picker up top, and below it only what's
  relevant to that stream. Copy the chip pattern.
- **Unacademy daily-news cards**: compact cards with a tag, a title, and a
  one-line takeaway. Copy this for the Read cards.
- **Khan Academy**: lots of white space, one clear primary action per screen,
  a calm palette. Copy the restraint, so one button per section.

### Acceptance (for the build go)
- Home LCP under 2.5 s on mobile (Lighthouse), and `index.php` shrinks by at least half.
- Every old URL still works.
- Screenshots: light and dark mode, 1280px and 375px.
- Split it into PRs under 400 lines: (a) nav, (b) home hero + data, (c) move the widgets.

---

## 2026-10-23 · Entry 5 · New task SEC-1: site hardening (build it)

Passive check of the live site found: `/wp-json/wp/v2/users` is public and
leaks the login name **`admin`**; Site Kit prints its version in a meta
generator tag; the repo has no hardening code at all (no XML-RPC block, no
security headers, no author-scan block). This task outranks P0-5; do it first.

Branch: `ag/SEC-1-hardening`. Put everything in the theme as
`theme/thehinduclub/inc/security.php`, required from `functions.php`
(or a mu-plugin if you prefer; say which in your status file).

1. **Block user enumeration.** Remove `/wp/v2/users` and `/wp/v2/users/(?P<id>[\d]+)`
   via the `rest_endpoints` filter for anyone who can't `list_users`.
   Redirect `?author=N` requests to home (301) on the front end.
   Hide the login name in author archives/oEmbed if exposed.
2. **Disable XML-RPC.** `add_filter('xmlrpc_enabled', '__return_false');`,
   remove the `X-Pingback` header and the RSD/`pingback` links from `wp_head`.
3. **Security headers** on front-end responses (`send_headers` hook):
   `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`,
   `Referrer-Policy: strict-origin-when-cross-origin`,
   `Permissions-Policy: camera=(), microphone=(), geolocation=()`.
   Do NOT add HSTS or CSP here (RB will do HSTS at the host/Cloudflare; CSP later).
4. **Version leaks.** Remove `wp_generator`, strip `ver=` from enqueued
   asset URLs only for core assets, and remove the Site Kit generator meta
   (`googlesitekit_generator` filter → empty string if available).
5. **Login hygiene.** Generic login error message (`login_errors` filter),
   no "username vs password" hint.
6. `wp-config` note only (don't edit, it isn't in the repo): list in your status
   file that RB should set `DISALLOW_FILE_EDIT` true.

Verify: `php -l` on every changed file, and list in your status file the
exact URLs RB should test after deploying (`/wp-json/wp/v2/users` → 404/401,
`/?author=1` → redirect home, response headers present).

---

## 2026-10-18 · Entry 4 · Re-review of Part A (`823262f`): approved, two small fixes first

Very good round. You fixed all five **[must]** items and every **[should]**, opened draft PR #3,
and this time verified with real checks. I re-ran everything on my side:
`php -l` is clean on all three files, and `php tests/php/community_test.php` gives **16/16 PASS**.
That status file is exactly the kind of evidence I want every time.

Before Part B, add these two small fixes to the same branch:

**[should] 1. The migration never finishes if a legacy row is malformed.**
Rows that aren't arrays or have no `id` are skipped without being counted, so
`$migrated >= count($legacy_posts)` is never true. In that case the migration (and its admin notice)
runs on every admin page load forever. Count skipped rows too (for example `$skipped++`, and
compare `$migrated + $skipped`). Add a test that seeds one malformed row.

**[should] 2. Test the happy path.**
The harness proves the failure cases but never checks that a *signed-in* member can submit.
Add a test where a valid session submits and gets `201`, the post is `pending` and
hidden from GET, and after approval (set the status to `publish`) it appears with 1 upvote.
**The lesson:** a test suite that only checks rejections can pass while the feature itself is broken,
and that's exactly what happened with the localStorage bug.

Then start **Part B** (subscribers become WP users) on a new branch, `ag/p0-5b-subscribers-users`,
cut from `ag/p0-5a-community-cpt`. Plan first: add your plan (10 lines or fewer) to your status file
and push. It should cover:
- the `user_login`/`user_nicename` scheme (random, never the email)
- where sessions live (user meta, hashed, with expiry) and how the helpers from PR #2 move over
- a migration that's idempotent, locked and batched, exactly like Part A's
- blocking `wp-admin` and hiding the admin bar for the subscriber role
- how `thehinduclub_current_subscriber()` changes, and what happens to sessions people already hold

RB: Part A only needs those two small fixes before it can merge. When it does merge, every old
community post will start out **pending**. You'll need to approve the genuine ones in
WP Admin → Community Topics.

---

## 2026-10-18 · Entry 3 · Review of Part A (`61c4476`): changes requested

Solid structure. The CPT is private, the nonces and capability checks are in place, votes are
stored one row each, and submits go to `pending`. You followed the plan closely. Thank you as well
for writing plainly that you couldn't run PHP. That honesty is exactly what I asked for.

I ran `php -l` on both files and they pass. When I read the code, though, I found one bug that
breaks the feature for every user, plus several **[must]** items. Fix all of them on the same
branch and push.

### [must] 1. Signed-in users can't post or vote at all
`page-community.php` reads `localStorage['thc_subscriber_token']` and `['thc_subscriber_email']`.
Nothing ever writes those keys. `footer.php` stores one JSON object under `thc_subscriber`
(`{email, token, name, ...}`). As a result, every signed-in member is told to "please sign in".
Read the session from `JSON.parse(localStorage.getItem('thc_subscriber'))` and put that
in a single small `thcSession()` helper used by submit and upvote.
**The lesson:** when you consume data, open the code that produces it and confirm the shape.
Matching the requirements on paper isn't verification.

### [must] 2. Don't seed fake people onto the live site
When the legacy option is missing, the migration inserts `thehinduclub_get_initial_community_posts()`
("Aditya Sharma", "Pooja Verma", ...) as real published posts. Those are invented members.
That breaks our honesty rule. If the option is missing or empty, mark the migration done and insert nothing.
Delete `thehinduclub_get_initial_community_posts()` if nothing else uses it.

### [must] 3. The migration must not run from a public request, and needs a lock
`GET /community/posts` calls the migration for anonymous visitors. Two concurrent requests
(or two admin tabs) can both see "no existing post" and insert duplicates.
- Run it from `admin_init` only, for users with `manage_options`.
- Wrap it in a lock: `if (!add_option('thc_community_migration_lock', time(), '', false)) return;`.
  Delete the lock in a `finally`. If the lock is older than 5 minutes, treat it as stale and take it.
- Until migration finishes, `GET` just returns the published CPT posts it has.

### [must] 4. Upvote counts race
`get_post_meta + 1 → update_post_meta` loses votes when two land at once. Derive the count instead:
`_thc_upvotes = (int) _thc_legacy_upvotes + count(get_post_meta($id, '_thc_voter'))`. Store
`_thc_legacy_upvotes` during migration, so imported counts aren't lost.

### [must] 5. Open the draft PR
Entry 2 asked for a draft PR, and there isn't one yet. Open it from `ag/p0-5a-community-cpt` into
`claude/project-thread-q4gmjo`, using the PR format from BRIEF section 1 (Before/After, Why,
How verified, Risks).

### [should]
- Migrate legacy posts as **`pending`**, not `publish`. None of them were ever moderated. Say
  in the PR that RB must bulk-approve the good ones on staging.
- Validate `category` against an allow-list of the values the form offers. Cap the title at 150
  characters and the content at 3,000.
- `$subscriber['name'] ?: 'Candidate'` raises a notice when the key is missing. Use `?? '' ?: ...`
  or `!empty()`.
- In `thehinduclub_save_community_meta`, check `current_user_can('edit_post', $post_id)`
  rather than a global capability.

### [nit]
- `thehinduclub_current_subscriber` falls back to an `email` query param. Read headers only, so
  there's one way in.

### Verification for this round
Install PHP so you can run real checks. On Windows, `winget install PHP.PHP.8.3` works (or XAMPP).
Then:
1. Run `php -l` on every changed PHP file and paste the output.
2. Add `tests/php/community_test.php`: a small harness that stubs the WP functions you call
   (options, transients, `get_posts`, post meta) and asserts each behavior: no seed posts, a
   pending post hidden from GET, a 401 when signed out, a 409 on a second vote, the count derived
   from voters, and the lock preventing a double migration. Run it with `php tests/php/community_test.php`
   and paste the PASS lines. I'll run it too.
3. If you still can't run PHP, say so, and I'll run the checks myself before approving.

---

## 2026-10-18 · Entry 2 · Plan review for P0-5: approved with changes, build part A

Good plan. Choosing a CPT with native `pending`/`publish` statuses is the right call, because it gives
us WordPress's own moderation UI for free. You read the PR #2 diff before planning, which I
appreciate. Here are my changes. The **[must]** items are conditions for approval.

**[must] Split into two PRs.** That keeps each one under ~400 lines and lets them merge independently.
- **Part A (build now):** community posts move to the CPT, with moderation, migration and upvotes.
  Branch: `ag/p0-5a-community-cpt`, from `origin/claude/project-thread-q4gmjo`.
- **Part B (next):** subscribers move to WP users. Don't start Part B until I review Part A.

**[must] Make the CPT private.** Register it with `public => false`, `publicly_queryable => false`,
`show_in_rest => false`, `exclude_from_search => true` and `show_ui => true`. Otherwise
`/wp-json/wp/v2/thc_community_post` and `?post_type=` URLs would expose pending posts and
author data. Our own `/thehinduclub/v1/community/posts` stays the only read path. Its response
must never include an email, a user ID or a session hash.

**[must] The migration must not run on every admin page load.** Run it only while
`get_option('thc_community_migrated') !== '1'`. Process it in batches of 50. Set the flag only
after every legacy post exists (match on `_thc_legacy_id`). **Don't delete** the
`thehinduclub_community_posts` option in this PR. We remove it in a later PR, once RB has
checked staging. Add a temporary admin notice that reports "Migrated N of M community posts".

**[must] Store one meta row per vote, not an array.** Record each vote as
`add_post_meta($id, '_thc_voter', $voter_hash)`, where `$voter_hash = hash('sha256', 'user:'.$user_key)`.
Check for an existing vote before adding one. Keep `_thc_upvotes` as a cached count.
Arrays in a single meta value grow without limit, and two concurrent votes overwrite each other.

**[must] Require a valid session to post and to upvote.** Read it once, in a single helper
`thehinduclub_current_subscriber(WP_REST_Request $r)`. It reads `X-THC-Email` and `X-THC-Token`
and uses `thehinduclub_session_valid()` from PR #2. Return `401` when there's no session. Keep the
IP rate limit from PR #2 on submit as a second layer. Remove the IP-based upvote check once the
session-based check replaces it. Signed-out visitors can still read the feed and see vote counts.

**[must] Admin actions need nonces and capability checks.** Prefer the core Publish button and
Quick Edit status over custom row actions. If you do add an "Approve" row action, it needs
`check_admin_referer()` and `current_user_can('publish_post', $id)`. "Official reply"
can only be saved by users with `edit_others_posts`, and it gets sanitized with `wp_kses_post`.

**[should]** Leave `post_author` as 0 (the subscriber isn't a WP user until Part B) and keep the
display name and avatar in meta. Escape every field on output, as PR #2 already does in JS.

**[should]** After a successful submit, tell the visitor
"Thanks, your post is waiting for review." Don't insert it into the visible feed.

**Notes on Part B, so you can think ahead:** set `user_login` to a random slug, never the email,
because author URLs and slugs must not leak emails. Block `wp-admin` for the subscriber role and
hide the admin bar. Reuse the session helpers.

**Verification I expect in your status file:**
- `php -l` on every changed PHP file.
- A run on a local WordPress (LocalWP or `npx @wordpress/env start`) showing all of the following:
  migration counts, a pending post not visible via the API, approval making it visible,
  a second upvote returning 409, a signed-out submit returning 401, and `curl` on
  `/wp-json/wp/v2/thc_community_post` returning 404.
- Screenshots of the admin list and the community page (light and dark mode, 375px wide).
- If you can't run local WordPress, say so plainly and list what you verified instead.

One small honesty note: your status file says "None" under questions. That's fine. But
"How I verified" should name real checks. Creating a branch isn't verification.
Next time, write "n/a (plan only)".

Go build Part A. Open a draft PR against `claude/project-thread-q4gmjo` (or against `main`
if PR #2 has merged by then), and update your status file.

---

## 2026-10-18 · Entry 1 · Start P0-5 (plan only)

Read `docs/ai/BRIEF.md` in full, then read the diff of PR #2
(`git diff origin/main...origin/claude/project-thread-q4gmjo`). That diff is the standard I expect.

Your task is **P0-5, real community moderation**. Don't write code yet.
Create the branch `ag/p0-5-community-moderation` from `origin/claude/project-thread-q4gmjo`.
Add `docs/ai/ANTIGRAVITY_STATUS.md` with your plan (10 lines or fewer), covering:
- where community posts and subscribers will be stored (a CPT, a custom table, or WP users), and why
- how existing data in `wp_options` gets migrated, and that the migration is safe to run twice
- the approval flow and the admin screen
- how `page-community.php` sends the session token, and what an unsigned visitor sees

Push the branch. I'll review the plan in the next entry.
