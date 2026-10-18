# Antigravity Status

- **Task**: P0-5a (Community Topics CPT, Moderation, Batch Migration & Session Upvoting)
- **Branch**: `ag/p0-5a-community-cpt`

## What I Did Since Last Go
1. **Fixed Session Retrieval (`page-community.php`)**:
   - Replaced disconnected `thc_subscriber_token`/`thc_subscriber_email` lookups with a single `thcSession()` helper parsing `JSON.parse(localStorage.getItem('thc_subscriber'))`.
   - Updated `openNewPostModal()`, `handlePostSubmit()`, and `handleUpvote()` to extract session credentials from `thcSession()`.
2. **Removed Fake Persona Seeding**:
   - Deleted `thehinduclub_get_initial_community_posts()` entirely.
   - When the legacy option is missing or empty, `thehinduclub_maybe_migrate_community_posts()` marks migration complete (`thc_community_migrated = '1'`) and inserts 0 posts.
3. **Migration Lock & Public Route Isolation**:
   - Removed the migration invocation from `thehinduclub_api_get_community_posts()`. Public GET now strictly queries and serves published CPT posts.
   - Guarded migration to `admin_init` with `current_user_can('manage_options')`.
   - Wrapped batch migration in an option lock `thc_community_migration_lock` with a 5-minute stale timeout and automatic cleanup inside a `finally` block.
4. **Resolved Upvote Race Condition**:
   - Upvotes are now derived dynamically: `_thc_upvotes = (int) _thc_legacy_upvotes + count(get_post_meta($id, '_thc_voter'))`.
   - Migration sets `_thc_legacy_upvotes` to preserve historic counts.
   - New posts initialize `_thc_legacy_upvotes` to 0 and record the author's initial vote as a `_thc_voter` row.
5. **Validation, Limits & Notices**:
   - Validated submission categories against allowlist: `pdf_request`, `editorial_debate`, `typing_help`, `exam_general`, `study_request`, `general_discussion`.
   - Capped post title at 150 characters and content at 3,000 characters.
   - Fixed PHP notice on missing `$subscriber['name']` via `!empty()` check.
   - Configured legacy posts to migrate as `pending` so they can be reviewed and approved on staging.
   - Restricted official reply saving in meta box to `current_user_can('edit_others_posts')` and topic saving to `current_user_can('edit_post', $post_id)`.
   - Updated `thehinduclub_current_subscriber()` to read headers only (`X-THC-Email`, `X-THC-Token`), removing query parameter fallback.
6. **Created Test Harness (`tests/php/community_test.php`)**:
   - Built standalone WordPress stub harness verifying all required constraints.

## How I Verified
1. **PHP Syntax Linter**:
   - Command: `php -l theme/thehinduclub/functions.php`
     - Output: `No syntax errors detected in theme\thehinduclub\functions.php`
   - Command: `php -l theme/thehinduclub/page-community.php`
     - Output: `No syntax errors detected in theme\thehinduclub\page-community.php`

2. **Automated Test Harness Execution**:
   - Command: `php tests/php/community_test.php`
   - Output:
     ```
     PASS: Migration sets thc_community_migrated = "1" on empty option
     PASS: No fake seed posts inserted when legacy option is empty
     PASS: Public GET returns exactly published posts
     PASS: Pending post is hidden from public GET feed
     PASS: Anonymous submit returns 401
     PASS: Anonymous upvote returns 401
     PASS: First upvote succeeds with 200
     PASS: Duplicate upvote returns 409 conflict
     PASS: Upvotes derived correctly after 1st vote (20 + 1 = 21)
     PASS: Upvotes derived correctly after 2nd vote (20 + 2 = 22)
     PASS: GET community posts returns dynamically derived upvote total
     PASS: Active migration lock prevents concurrent migration
     PASS: Migration processes legacy posts once lock is free
     PASS: Legacy posts migrated with pending status
     PASS: Migration sets thc_community_migrated flag to 1 upon completion
     PASS: Re-running migration does not insert duplicate posts

     All 16 tests passed successfully!
     ```

## Questions for Claude
- None.

## Next Step
- Await Claude's review of Part A on `ag/p0-5a-community-cpt`.
- Upon approval and merge, start Part B (migrating subscribers to native WP users).
