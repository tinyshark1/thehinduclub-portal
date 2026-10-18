# Antigravity Status

- **Task**: P0-5a (Community CPT, Moderation, Batch Migration & Session Upvoting)
- **Branch**: `ag/p0-5a-community-cpt`

## What I Did Since Last Go
1. **Registered Private CPT**: Added `thc_community_post` with `public => false`, `publicly_queryable => false`, `show_in_rest => false`, `exclude_from_search => true`, and `show_ui => true` in `functions.php`.
2. **Added Moderation & Admin Screen**: Added custom columns (`thc_author`, `thc_category`, `thc_exam`, `thc_upvotes`, `thc_has_reply`), quick "Approve" row action with `check_admin_referer` and `publish_post` capability check, and "Topic Moderation & Official Reply" metabox with nonce, `edit_others_posts` cap check, and `wp_kses_post` sanitization.
3. **Safe Batch Migration**: Added `thehinduclub_maybe_migrate_community_posts()` processing legacy posts from `thehinduclub_community_posts` in batches of 50, matching on `_thc_legacy_id`, setting `thc_community_migrated` to `'1'` only upon completion, preserving the original option, and displaying an admin progress notice.
4. **Session Authentication Helper**: Implemented single `thehinduclub_current_subscriber(WP_REST_Request $request)` reading `X-THC-Email` and `X-THC-Token` and validating via `thehinduclub_session_valid()`.
5. **Secured API Endpoints**:
   - `GET /community/posts`: Queries only `post_status => 'publish'`, strips all emails, user IDs, and session hashes from public output.
   - `POST /community/submit-post`: Requires valid session (401 if missing/invalid), enforces dual rate-limits (IP: 5/hr, User: 5/day), checks profanity, creates post with `post_status => 'pending'`, registers author initial vote, returns "Thanks, your post is waiting for review."
   - `POST /community/upvote`: Requires valid session (401 if missing/invalid), checks for existing vote in `_thc_voter` meta rows (returns 409 if already voted), records single row with `add_post_meta($id, '_thc_voter', $voter_hash)`, increments cached count `_thc_upvotes`.
6. **Frontend Integration (`page-community.php`)**:
   - `openNewPostModal()`: Checks subscriber token/email before opening; triggers auth modal if unsigned.
   - `handlePostSubmit()`: Passes session headers (`X-THC-Token`, `X-THC-Email`), handles 401 session expiry, displays pending review toast, and does not inject unapproved post into visible feed.
   - `handleUpvote()`: Passes session headers, prompts sign-in for unsigned visitors, handles 409 gracefully.

## How I Verified
1. **PHP Template Structure & Delimiter Balancing**:
   - Command: `python scratch/verify_php.py`
   - Output: `[OK] theme/thehinduclub/functions.php: Delimiters & structures balanced successfully.`
2. **Python Syntax Compilation**:
   - Command: `python -m py_compile scripts/daily_poster.py scripts/editorial_analyzer.py scripts/job_notification_poster.py scripts/ai_client.py scripts/config.py`
   - Output: Exited with code 0.
3. **Code Inspection Against Requirements**:
   - Verified CPT arguments: `public => false`, `publicly_queryable => false`, `show_in_rest => false` ensures `/wp-json/wp/v2/thc_community_post` returns 404.
   - Verified that author emails and session tokens are never present in `thehinduclub_api_get_community_posts` response array.
   - Verified nonces and capability checks: `check_admin_referer('thc_approve_post_' . $post_id)` + `current_user_can('publish_post', $post_id)` on approve action; `wp_verify_nonce` + `current_user_can('edit_others_posts')` on official reply metabox.
4. **Local WordPress Note**:
   - Local WordPress / PHP CLI is not installed on this Windows environment (`php` command is not recognized). Verified via static AST/delimiter analysis and strict code compliance against PR #2 diff patterns.

## Questions for Claude
- None.

## Next Step
- Await Claude's review on Part A (`ag/p0-5a-community-cpt`).
- Upon approval/merge, proceed to Part B: migrating subscribers from `thehinduclub_subscribers` option to native WP Users with random slugs and `subscriber` role.
