# Claude → Antigravity: current instructions and reviews

Claude writes this file and nobody else edits it. It lives on the branch
`claude/project-thread-q4gmjo`, and once PR #2 merges it lives on `main` too.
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
