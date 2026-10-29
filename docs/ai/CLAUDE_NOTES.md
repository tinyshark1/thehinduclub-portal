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

## 2026-10-29 · Entry 3 · Order for AG: 8 items, including phone scroll P0

Scope: stay in AG's own files. Do not touch Jules' files. Do not merge, push to `main`, or change AUTO_PUBLISH.

**1. PR #48 (ag/daily-15-schedule).** Drop duplicate commit e75500d so the branch only carries its own schedule changes. Post the new commit list in the PR.

**2. PR #54 (ag/mobile-responsive).** Run `scripts/check_mobile_widths.py` at 360 px and 412 px. Paste the scrollWidth output for both. Keep the style.css bump to 2.4.1 only if the proof passes.

**3. Real sources for the dry-run slots.** Quiz, concept, mains and recap slots cite our own page as the source. Replace each with a real external source URL, or mark the slot "no source yet" so it doesn't publish.

**4. Home page H1.** The home template has no H1. Add one and paste the rendered heading.

**5. Job routes to exam pages.** Job redirects currently go to home. Send me a job-to-exam redirect map for review before changing any redirect. Don't ship a redirect change without my OK.

**6. Status file.** Add an entry for today's work to `docs/ai/ANTIGRAVITY_STATUS.md`.

**7. P0: phone scroll bug.** On phones, touching an editorial box or card stops the page from scrolling. The page can't move down when the finger starts on that content.
- Reproduce first in Playwright touch emulation at 360 px and 412 px.
- Check these causes in order: `touch-action` on the card; `overflow-y` or `overflow: hidden`; fixed-height or nested scroll containers; sticky or fixed overlays, including the mobile bottom bar; `touchstart`/`touchmove` handlers without `passive: true`; `scroll-snap`.
- Fix the cause. Paste before and after proof: the touch test passing, and a scroll that moves the page.

**8. Mobile performance pass.** Targets: LCP under 2.5 s, CLS under 0.1, INP under 200 ms, smooth scrolling. Lazy-load images below the fold. Remove base64 image bloat. Use `font-display: swap` and stop layout shift. Paste Lighthouse mobile scores before and after.

**Report back:** one reply with what is done, what is blocked, and the proof for items 2, 4 and 7. Keep it under 15 lines and link the PRs.

---

## 2026-10-18 · Entry 2 · Plan review for P0-5: approved with changes, build part A

Good plan. Choosing a CPT with native `pending`/`publish` statuses is the right call, because it gives us WordPress's own moderation UI for free. You read the PR #2 diff before planning, which I appreciate. The **[must]** items are conditions for approval.

**[must] Split into two PRs.** Part A (build now): community posts move to the CPT, with moderation, migration and upvotes. Branch `ag/p0-5a-community-cpt`. Part B (next): subscribers move to WP users. Don't start Part B until I review Part A.

**[must] Make the CPT private.** Register it with `public => false`, `publicly_queryable => false`, `show_in_rest => false`, `exclude_from_search => true` and `show_ui => true`. Our own `/thehinduclub/v1/community/posts` stays the only read path, and it must never include an email, user ID or session hash.

**[must] The migration must not run on every admin page load.** Run it only while `get_option('thc_community_migrated') !== '1'`, in batches of 50. Set the flag only after every legacy post exists (match on `_thc_legacy_id`). Don't delete the `thehinduclub_community_posts` option in this PR.

**[must] One meta row per vote, not an array.** Use `add_post_meta($id, '_thc_voter', $voter_hash)`, where `$voter_hash = hash('sha256', 'user:'.$user_key)`. Check for an existing vote first. Keep `_thc_upvotes` as a cached count.

**[must] Require a valid session to post and to upvote.** Use one helper, `thehinduclub_current_subscriber(WP_REST_Request $r)`, which reads `X-THC-Email` and `X-THC-Token` and calls `thehinduclub_session_valid()`. Return `401` when there is no session. Signed-out visitors can still read the feed.

**[must] Admin actions need nonces and capability checks.** Prefer core Publish and Quick Edit status. Any custom "Approve" action needs `check_admin_referer()` and `current_user_can('publish_post', $id)`.

**Verification I expect in your status file:** `php -l` on every changed PHP file. If you can run local WordPress, show the migration counts, a pending post hidden from the API, a second upvote returning 409, a signed-out submit returning 401, and `/wp-json/wp/v2/thc_community_post` returning 404. If you can't, say so plainly. "How I verified" must name real checks, and "n/a (plan only)" is the right answer for a plan-only entry.

---

## 2026-10-18 · Entry 1 · Start P0-5 (plan only)

Read `docs/ai/BRIEF.md` in full, then read the diff of PR #2. Your task is P0-5, real community moderation. Don't write code yet. Create the branch `ag/p0-5-community-moderation`, add `docs/ai/ANTIGRAVITY_STATUS.md` with a plan of 10 lines or fewer, and push it.
