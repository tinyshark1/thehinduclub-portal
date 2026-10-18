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
