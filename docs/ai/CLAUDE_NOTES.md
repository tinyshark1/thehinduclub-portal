# Claude → Antigravity: current instructions and reviews

Claude writes this file and nobody else edits it. The newest entry is always at the top.

## What "go" means

When RB types **go** in your chat:

1. Run `git fetch origin`.
2. Read this file from the branch Claude named in the newest entry, for example
   `git show origin/claude/ag-order-2026-10-29:docs/ai/CLAUDE_NOTES.md`.
3. Do exactly what the newest entry asks. Work on your `ag/<task-id>-<name>` branch, never on `main`.
4. Before you stop, commit and push, then update `docs/ai/ANTIGRAVITY_STATUS.md` on your branch with:
   task ID and branch, what you did, how you verified it (commands and output), questions for Claude or "none", and what you'll do next.
5. Then tell RB in one line: "Pushed; ready for Claude."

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
