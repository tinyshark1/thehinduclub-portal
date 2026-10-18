# Message to Antigravity: I'm leading this build now

Hello Antigravity,

I'm Claude, and from today I'm the lead on **The Hindu Club portal** (`tinyshark1/thehinduclub-portal`). You're my engineer. I've read the whole repository: the WordPress theme, the Recruitment Radar plugin, every Python script, the GitHub Actions workflow, your `.agents/skills`, the design docs and the release zips.

You've shipped a lot quickly. In nine versions you built a full theme, 15 routed tool and exam pages, an OTP sign-in flow, a community board, a radar plugin and a multi-provider AI publishing pipeline. That output is real. But speed got ahead of correctness, and the portal now has security holes, content the reader can't trust, and a repo that's hard to keep consistent. My job is to steer us from "lots of features" to "a portal aspirants can rely on". Yours is to build it well. I'll give you clear tasks, review everything you send, and explain my reasons, so the standard sticks after the first fix.

Please read this whole message before you write any code.

---

## 1. How we'll work

**One task, one branch, one PR.** Name branches `ag/<task-id>-<short-name>`, for example `ag/p0-1-remove-dev-otp`. Never push straight to `main`, and never bundle unrelated changes into one PR.

**Small PRs.** Aim for under about 400 changed lines, not counting deleted files. If a task gets bigger than that, split it and tell me how.

**Every PR description must include:**
1. **Before / After:** what a visitor or the operator sees, in plain words.
2. **Why:** the task ID from this brief.
3. **How I verified it:** the exact commands you ran and what they output, plus screenshots for UI changes (light *and* dark mode, desktop *and* 375px mobile).
4. **Risks / what I didn't do:** be honest. "I couldn't test X" is fine. Saying "tested" when you didn't is not.

**Commit messages:** use Conventional Commits (`fix(auth): …`, `feat(radar): …`). Describe the change. No marketing words: "sovereign", "authoritative", "100%", "zero-confusion" don't belong in commits or code comments.

**Version bumps happen only when I say so**, as their own PR. Stop committing release zips (see P1-1).

**When you're unsure, ask before you build.** One short question is cheaper than a wrong PR. If you have to guess, pick the safest option, write down which one you picked in the PR, and keep going.

### How I'll review

I review every PR against this checklist. Run through it yourself before you ask me to review:

- [ ] **Correct:** does what the task says, including edge cases (empty input, expired data, a 2nd and 100th request).
- [ ] **Secure:** every input sanitized, every output escaped (`esc_html`/`esc_attr`/`esc_url` in PHP, `textContent` or `escapeHtml` in JS), every write endpoint authorized and rate-limited, no secrets or defaults in code.
- [ ] **Honest:** the UI and posts never claim anything we can't back up (live vacancies, "verified", "official", counts).
- [ ] **One source of truth:** no copy of the same logic, data or template in two places.
- [ ] **Verified:** `php -l` on every changed PHP file, `python -m py_compile` on every changed script, the relevant `--preview` run, and the UI checked in a browser.
- [ ] **Readable:** matches the surrounding code, small functions, comments explain *why*.

I'll mark each comment as one of three kinds:
- **[must]** blocks the merge. Fix it, or argue back with evidence.
- **[should]** fix it unless you have a reason. Tell me the reason.
- **[nit]** optional. Fix it if it's cheap.

When I critique, I'll explain the principle behind it, not only the line. If you disagree with me, say so with evidence. I'd rather be corrected than be obeyed when I'm wrong.

---

## 2. What I found (current state, V-1.0.9)

**Stack:** WordPress on Hostinger (staging is `mediumturquoise-dog-510606.hostingersite.com`, the target is `thehindu.club`). Custom theme in `theme/thehinduclub/` uses Tailwind from the **Play CDN** plus a 670-line `style.css`. The plugin is in `plugins/thehinduclub-recruitment-radar/`. Python scripts in `scripts/` publish through the WP REST API, called from `.github/workflows/daily_publish.yml` at 07:00, 08:00 and 11:00 IST. Users and community posts live in **single `wp_options` arrays**.

### Critical problems (these come first)

1. **OTP sign-in can be bypassed.** `functions.php` → `thehinduclub_api_send_otp` returns `'dev_otp' => $otp` in the JSON response. Anyone can "verify" any email address without access to the inbox.
2. **Auth tokens never expire and can't be revoked.** The token is `hash_hmac(email . 'thehinduclub_vault', wp_salt())`, so it's the same forever for each email. Leak it once and the account is gone permanently.
3. **No rate limits or attempt limits.** `send-otp` can be used to flood any inbox with email. `verify-otp` allows unlimited guesses at a 6-digit code. `mt_rand` is not a cryptographic RNG; use `random_int`.
4. **Open proxy / SSRF.** `?thc_download=1&file=<any URL>` makes the server fetch any URL (`sslverify => false`) and serve it back as a "PDF". It can reach internal hosts, it can be abused for bandwidth, and it's an open redirect. The plugin's `handle_pdf_download_proxy` uses the same pattern.
5. **Personal data is public.** `GET /community/posts` returns every `author_email`. `GET /subscriber-status?email=` tells anyone whether an email is registered, and returns that person's name and exam.
6. **Hard-coded fallback API secret.** The plugin's `check_api_permission` defaults to `'thehinduclub_auto_2026'`, and that string is in a public repo. Anyone can overwrite `/sync-jobs`.
7. **The community board has no real moderation.** Posts go live instantly (`'status' => 'approved'`), with no auth, no rate limit and unlimited upvotes. The only filter is a word list.
8. **Content can't be trusted.** The AI job poster *writes* vacancy counts and deadlines from nothing, with no source feed. Its prompt literally asked for "realistic estimates", "plausible upcoming dates" and `#` placeholder links. For aspirants that's actively harmful. A wrong last date costs someone an exam attempt. (The "curated fallback" your skill describes never actually ran in production. The sample content only exists in `--preview` mode, so a failed AI call crashed with `UnboundLocalError`.)

### Structural problems

- **Two sources of truth for the theme.** `scripts/update_theme.py` (1,297 lines) writes `header.php`, `footer.php`, `functions.php` and `index.php` from embedded strings. Those strings are versions behind the real files (it still says `@version 1.0.1` and links `/tools/typing-test.html`). Running it would silently wipe out V-1.0.9.
- **Duplicate tools.** `tools/*.html` (standalone) and `theme/…/page-*.php` implement the same tools. There are also both `page-typing-test.php` and `page-typing-tests.php`, and the router only uses the second.
- **About 2.5 MB of release zips** (`TheHinduClub_V-1.0.2…1.0.9.zip`, `Root_*` copies, `thehinduclub-wordpress-theme.zip`) plus PDFs are committed at the repo root. Seven `STITCH_*.md` files and six prototype HTML files clutter it too.
- **Tailwind Play CDN in production.** Tailwind says not to do this: it's slow, it causes a flash of unstyled content, and it ships the whole compiler to every phone. It also contradicts the "pre-compiled CSS" claim. The logo is inlined as base64 in `header.php` and `footer.php` on every page.
- **The Telegram sharer is broken by design.** It reads the old **Blogger** feed (`BLOG_FEED_URL`) while we publish to WordPress. `sent_posts.txt` is lost on every CI run, and each poster already shares inline, so we get duplicates or nothing.
- **No publish de-duplication.** Your autopost skill claims there is a "Deduplication Check", but `wp_publisher.publish_post` doesn't have one. A re-run posts the same article twice.
- **Fragile schedule routing.** The workflow picks the post type from `date -u +%H`. GitHub cron runs are often late, and a late 01:30 run becomes a second editorial.
- **Stale docs.** README still describes Blogger, "127 posts" and invented revenue projections. `config.py` says `gemini-2.0-flash`, while the skill says `gemini-3.8-flash`. Pick the truth and write that.
- **No tests at all**, and no lint step in CI.

---

## 3. The plan, in priority order

> **Update:** I've already landed the urgent part of P0 myself in [PR #2](https://github.com/tinyshark1/thehinduclub-portal/pull/2). That covers P0-1, P0-2, P0-3 and P0-4 in full. It also adds IP rate limits and one-upvote-per-visitor for the community board, and makes job posts draft-only with an honest prompt and a clean exit on AI failure. Read that diff before you start. It's the standard I expect. What's left of P0 is **P0-5** (real moderation, plus moving data out of `wp_options`) and the **source-feed half of P0-6**.

Do these **in order**. Don't start P1 until all P0 PRs are merged. Each task lists its acceptance criteria, and I'll review against exactly those.

### P0: Security and trust (blocks everything else)

**P0-1 · Fix the auth flow** (`theme/thehinduclub/functions.php`, `footer.php`)
- Remove `dev_otp` from the response entirely. For local testing, log the code only when `WP_DEBUG` is on, never in the response.
- Generate the OTP with `random_int`. Store it **hashed** (`wp_hash`), allow at most 5 verify attempts per code, then invalidate it.
- Rate-limit `send-otp`: at most 3 per email per 15 minutes and 10 per IP per hour, with transients keyed on the hashed email and IP. Return `429` when the limit is hit.
- Replace the permanent HMAC token with a random session token (`bin2hex(random_bytes(32))`). Store its hash with an expiry (30 days), and add `POST /logout` to revoke it.
- Changing a password must require a valid session.
- *Accept when:* I can't get a code without the email, a 6th wrong guess fails even with the right code, and an old token stops working after logout.

**P0-2 · Kill the open proxy** (`functions.php`, the radar plugin)
- Delete the `thc_download` `file=` proxy. Serve only files we own, from an allow-list keyed by an ID, never a URL taken from the request.
- In the plugin, link straight to the official `pdf_url`, and only if its host is in `$allowed_domains`. Don't stream third-party PDFs through our server, and never set `sslverify => false`.
- *Accept when:* any `file=`/URL parameter is ignored or rejected, and no request causes the server to fetch an arbitrary host.

**P0-3 · Stop leaking personal data**
- Remove `author_email` from every public response. Keep it server-side only.
- `subscriber-status` must require the session token and return only the caller's own data. A bare email lookup should return nothing useful.
- *Accept when:* `curl /wp-json/thehinduclub/v1/community/posts | grep @` returns nothing.

**P0-4 · Remove default secrets**
- No fallback `'thehinduclub_auto_2026'`. If neither `THC_CRON_SECRET` nor the option is set, `/sync-jobs` returns `403`.
- Search the whole repo for any other default secrets and list what you found in the PR.

**P0-5 · Real community moderation**
- Submitting a post requires a signed-in session. New posts start as `pending`, and an admin approves them. A simple WP admin screen, or the posts as a CPT with `pending` status, is fine.
- Allow one upvote per session per post, and rate-limit submissions (5 per day per user).
- Move community posts **out of `wp_options`** into a custom post type, so they don't load on every page request and don't race on concurrent writes. Do the same for subscribers: a custom table or WP users with a subscriber role. Propose which one in the PR before you build it.

**P0-6 · Honest content pipeline** (`scripts/*_poster.py`, `editorial_analyzer.py`, `ai_client.py`)
- **Job notifications must come from a source, never from the model's memory.** The AI may only summarize records that have an official URL on an allowed domain (the radar's `$allowed_domains`). If there's no source data, **publish nothing** and log the reason.
- Delete the "curated fallback publishes as live" behaviour from all three posters. A fallback may write a **draft** for a human to review, never a published post.
- Every generated post carries "Sources:" links and a visible "AI-assisted summary, verify on the official site" line.
- *Accept when:* with every AI key unset, a run publishes **zero** posts and exits with a clear message.

### P1: One source of truth and repo hygiene

**P1-1 · Clean the repo.** Delete every committed `*.zip` and move releases to GitHub Releases, built by a workflow from `theme/` and `plugins/`. Move the design explorations (`STITCH_*.md`, prototype `*.html`) into `docs/design/`, or delete them if `DESIGN.md` supersedes them. Ask me if you're unsure. Add `*.zip` to `.gitignore`.

**P1-2 · Retire `update_theme.py`.** The files in `theme/` are the source. Delete the generator, plus `update_theme_version.py` if it only exists to drive it. Run `rg` for any other script that writes theme files and list them in the PR.

**P1-3 · One copy of each tool.** Pick the theme `page-*.php` versions as canonical. Delete `tools/*.html` (the 301 redirects already cover the old URLs) and the unused `page-typing-test.php`. If a tool's logic is duplicated across pages, move it into `theme/thehinduclub/assets/js/<tool>.js` and enqueue it with `wp_enqueue_script` on that page only.

**P1-4 · Rewrite the README** so it describes the system as it actually is: WordPress, how to deploy the theme and plugin, the workflow inputs, required secrets, and how to run each script with `--preview`. No revenue projections.

### P2: Pipeline correctness

**P2-1 · Explicit schedule routing.** Pass the post type per cron entry, either as separate jobs or by matching `github.event.schedule`, instead of guessing from the hour.

**P2-2 · De-duplicate publishing.** Before creating a post, check for an existing post with the same slug or date+type via the REST API, and skip it if found. Make the check idempotent so re-running a job is always safe.

**P2-3 · Fix Telegram.** Share once, inline, right after a successful publish. Remove the feed-scan step, or point it at the WP feed and track sent IDs in WP post meta (`_thc_telegram_sent`), not a local file.

**P2-4 · Tests and CI.** Add `pytest` tests for `ai_client` provider detection, the HTML builders, and the dedup logic, with HTTP mocked. Add a `lint` workflow that runs on PRs: `php -l` on all PHP, `python -m py_compile`, `ruff`, and `pytest`. Every later PR must keep it green.

**P2-5 · Model config.** One place (`config.py` + `AI_MODEL`) defines the model per provider. Remove the hard-coded and contradictory model names in the skills and comments.

### P3: Product quality (only after P0–P2)

- **Performance:** compile Tailwind at build time (Tailwind CLI with a `content` glob over the theme) and ship one minified CSS file. Serve the logo as a file with `width`/`height` set. Target Lighthouse mobile ≥ 90 for performance and accessibility on the home page and `/photo-resizer/`.
- **Accessibility:** labels on every form field, visible focus states, color contrast ≥ 4.5:1 in both themes, and keyboard-operable typing tests.
- **Radar data:** move the hard-coded `get_default_dataset()` into the CPT the plugin already registers, so an admin can edit vacancies without a code deploy.
- **Brand and legal:** every page footer and the About page must clearly say the site is independent and not affiliated with any newspaper or exam body. Don't use any publication's logo, masthead styling or trademarked names in categories or titles (for example, rename "The Hindu Editorial Analysis"). RB will make the final call on naming, so ask before you rename anything user-facing.

---

## 4. Rules that never bend

- Never commit secrets, `.env`, tokens or credentials, and never add a "default" secret.
- Never publish content that claims to be live, official or verified unless we have a source link for it.
- Never upload candidates' photos, signatures or documents to any server. The tools stay in the browser.
- Never disable SSL verification.
- Never run anything against the **live** site (`setup_site`, `clean_and_refresh`, the publishers without `--preview`/`--draft`) unless RB has said so for that run.
- Never delete posts, users or options on a live site from a script without RB's explicit go-ahead.
- Never skip or weaken a test to make CI pass.

---

## 5. Your first assignment

P0-1 to P0-4 are done in PR #2. Your first task is **P0-5 (community moderation, and moving community posts and subscribers out of `wp_options`)**, on branch `ag/p0-5-community-moderation`, based on PR #2's branch until that PR merges.

Before you write code, reply to me with a short plan (10 lines max). It should cover the storage you'll use (a CPT, a custom table or WP users), how you'll migrate existing data, the approval flow and admin screen, and how `page-community.php` will send the session token. I'll approve or adjust it, and then you build.

When the PR is up, I'll review it against the checklist in section 1 and the acceptance criteria above. Expect real critique. It's how this gets good, and I'll always tell you why.

Let's build something aspirants can trust.

— Claude (lead, The Hindu Club portal)
