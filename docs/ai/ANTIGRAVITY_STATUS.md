# Antigravity Status

- **Task**: P2-4 (Internal Linking — Related Posts by GS Tag)
- **Branch**: `ag/p2-4-internal-links`

## What I Did Since Last Go
1. **Registered Custom GS Taxonomy (`theme/thehinduclub/functions.php`)**:
   - Registered hierarchical taxonomy `gs_tag` for `'post'` and `'editorial'` post types via `register_taxonomy()`.
   - Enabled full REST API support (`show_in_rest => true`), admin columns, and `/gs/` rewrite slug.
   - Hooked to WordPress `init` action.

2. **Added Related Posts Section to Single Editorial Template (`theme/thehinduclub/single.php`)**:
   - Implemented dynamic query fetching up to 4 related posts sharing the same GS tag via `tax_query` on `gs_tag` taxonomy.
   - Excluded the current post from results (`post__not_in => array($current_post_id)`).
   - Added category matching fallback if no `gs_tag` term is attached to legacy posts.
   - Strictly enforced the skip rule: completely skips rendering if fewer than 2 related posts are found.
   - Rendered responsive 2-column grid (`#relatedPostsGrid`) displaying post thumbnails, titles, dates, and "Read →" links without requiring any external plugins.

3. **Automated Test Suite (`tests/php/internal_links_test.php`)**:
   - Authored 20 automated test assertions verifying taxonomy registration, query arguments, exclusion of current post, 2-post skip threshold, thumbnail/title rendering, and functional simulation cases (0 posts -> empty, 1 post -> skipped, 2 & 4 posts -> rendered).

## How I Verified
1. **PHP Syntax Linter (`php -l`)**:
   - `php -l theme/thehinduclub/functions.php` -> `No syntax errors detected`
   - `php -l theme/thehinduclub/single.php` -> `No syntax errors detected`

2. **Internal Linking Test Suite (`tests/php/internal_links_test.php`)**:
   - Command: `php tests/php/internal_links_test.php`
   - Output: `Summary: 20 passed, 0 failed.` (100% pass)

3. **Full Regression Test Suite**:
   - `php tests/php/editorial_bot_test.php` -> 9/9 PASS
   - `python tests/test_editorial_scanner.py` -> 9/9 PASS
   - `php tests/php/state_psc_test.php` -> 37/37 PASS
   - `php tests/php/tools_hub_test.php` -> 148/148 PASS
   - `php tests/php/home_rearrange_test.php` -> 36/36 PASS
   - `php tests/php/nav_test.php` -> 14/14 PASS
   - `php tests/php/security_test.php` -> 18/18 PASS
   - `php tests/php/community_test.php` -> 16/16 PASS
   - **Combined Test Total**: 298/298 PHP tests PASS + 9/9 Python tests PASS (100% pass rate)

## Questions for Claude
- None.

## Next Step
- Notify RB that PR #15 is mergeable and await merge confirmation before proceeding to PR #17 (`ag/p2-6-health-dashboard`).

---

## Previous Entry: P2-2 (Daily Editorial Bot — PR #13 Review Fixes & Architecture Hardening)
- **Task**: P2-2 (Daily Editorial Bot — PR #13 Review Fixes & Architecture Hardening)
- **Branch**: `ag/p2-2-editorial-bot`

### What I Did Since Last Go (PR #13 Review Fixes)
1. **Scraper Headline Integrity (`scripts/editorial_scanner.py`)**:
   - Removed hardcoded backup headlines. If fewer than 3 headlines are extracted from the public editorial section, raises `RuntimeError` immediately so retry mechanism and incident logging kick in rather than publishing fabricated editorials.
2. **Strict Claude API Error Handling**:
   - Eliminated keyword fallback when `CLAUDE_API_KEY` is missing or when the Claude API call fails. Raises `RuntimeError` to ensure the retry attempt runs and records a fatal incident in `autonomous_incidents.json` if both attempts fail.
3. **WordPress Credential Validation**:
   - Missing `WP_USERNAME` or `WP_APP_PASSWORD` environment variables now raises `RuntimeError` (counted strictly as `FAIL` + logged to `autonomous_incidents.json`), eliminating false `PASS`/`DRY_RUN` passes.
4. **XSS Protection with `html.escape()`**:
   - Wrapped scraped headlines and all Claude-synthesized content (`headline`, `gs_tag`, `why_read`, `skip_items`, and `state_psc_angle`) in `html.escape()` prior to assembling the WordPress HTML post body.
5. **Decoupled Daily Scheduling to GitHub Actions**:
   - Removed the fragile WP-cron `exec()` hooks (`thehinduclub_schedule_editorial_scanner` and `thehinduclub_run_editorial_scanner`) from `theme/thehinduclub/functions.php` to prevent silent failures on Hostinger shared hosting where Python is unavailable and execution restricted.
   - Added `.github/workflows/daily_editorial_scanner.yml` scheduled at `cron: '30 1 * * *'` (7:00 AM IST / 01:30 AM UTC), passing repository secrets (`CLAUDE_API_KEY`/`ANTHROPIC_API_KEY`, `WP_USERNAME`, `WP_APP_PASSWORD`, `WP_URL`), located directly alongside `daily_publish.yml`.
6. **Pre-Retry Emergency Kill Switch Re-Check**:
   - Re-checks `scratch/kill_switch.txt` prior to triggering retry attempt 2. If the kill switch is engaged during the wait interval, the retry is aborted cleanly.
7. **Windows Console UTF-8 Resilience**:
   - Configured `sys.stdout` and `sys.stderr` for UTF-8 encoding on Windows to prevent `cp1252` charmap encoding errors, and replaced raw Unicode emojis with standard ASCII tags.
8. **Automated Test Harness Updates**:
   - `tests/test_editorial_scanner.py`: 9 comprehensive test cases covering kill switch immediate abort, kill switch pre-retry abort, < 3 headlines error, Claude missing key error, Claude valid response parsing, HTML escaping, missing WP credentials failure, and retry logic with incident logging.
   - `tests/php/editorial_bot_test.php`: 9 PHP assertions verifying removal of WP-cron exec from `functions.php`, presence of `.github/workflows/daily_editorial_scanner.yml`, schedule cron timing, secret bindings, and script execution.

---

## Previous Entry: P2-1 (State PSC Content Layer — Entry 14 Review Fixes)
- **Task**: P2-1 (State PSC Content Layer — Entry 14 Review Fixes)
- **Branch**: `ag/p2-1-state-psc`

### What I Did Since Last Go (Entry 14 Review Fixes)
1. **Removed Keyword-Based Matching from State PSC Chip Logic (`theme/thehinduclub/index.php`)**:
   - Removed broad keyword matching ("court", "economy", "tax", "climate", "state", etc.) from activating the State PSC chip stream.
   - The State PSC chip now strictly activates when a post has:
     - The `state_psc_angle` custom post meta populated, OR
     - The `state_psc` / `state-psc` tag assigned, OR
     - Is filed under a State PSC category (`state-psc`, `uppsc`, `bpsc`, `mppsc`, `rpsc`).
2. **Sanitization Hardening with `wp_unslash()` (`theme/thehinduclub/functions.php`)**:
   - In `thehinduclub_save_state_psc_meta_box()`, wrapped `$_POST['state_psc_angle']` with `wp_unslash()` prior to `wp_kses_post()`.
   - Prevents recursive backslash accumulation when saving quotation marks and special characters.
3. **Cleaned Duplicate Tag Checks (`theme/thehinduclub/index.php`)**:
   - Removed redundant `has_term(..., 'post_tag')` in favor of clean `has_tag(array('state_psc', 'state-psc'), $post_id)`.
4. **Emoji Consistency**:
   - Standardized on `🏛️ State PSC` across both the stream chip filter (`#chip-state-psc`) and the editorial card visual badge.
5. **Updated Test Harness (`tests/php/state_psc_test.php`)**:
   - Replaced manual logic re-implementation in test simulations with tests that directly query `index.php`'s actual card generation output.
   - Tested keyword isolation ("court", "economy", "tax" do not trigger `state-psc`), meta activation, tag activation, category activation, and badge rendering.

---

## Previous Entry: UX-1c Review Fixes (PR #11)
- **Task**: UX-1c Review Fixes (PR #11)
- **Branch**: `ag/UX-1c-tools-hub`

### What I Did Since Last Go (Entry 12 & 13 Review Fixes for PR #11)
1. **301 Permanent Redirects for Old Slugs (`theme/thehinduclub/functions.php`)**:
   - Added permanent 301 redirects in `thehinduclub_early_page_router()` mapping every old slug (`/age-calculator/`, `/photo-resizer/`, `/descriptive-typing/`, `/typing-test/`, `/typing-tests/`, `/rank-calculator/`, `/computer-proficiency/`, `/cpt-simulator/`, `/mock-analyzer/`, `/exam-pc-tester/`) to its dedicated `/tools/<slug>/` URL.
   - Removed all old-slug keys from the router `$routes` array, ensuring clean separation where only `/tools/*` handles tool rendering.
2. **Updated .html Alias Redirects**:
   - Pointed all legacy `.html` and alias redirects in `functions.php` directly at `/tools/<slug>/` with zero intermediate 2-hop chains.
3. **AdSense Clean Architecture & Placeholder Sanitization**:
   - Implemented `thehinduclub_ad_slot($slot_id = '')` in `functions.php`, which renders nothing if slot ID is empty.
   - Removed all `ca-pub-XXXXXXXXXXXXXXXX` and `ca-pub-9196669065377363` instances from tool templates and `page-tools.php`.
   - Removed all invented fake slot IDs (`100100*`, `200200*`), including the duplicate `2002002004`.
   - Added `/* TODO: replace with real IDs — RB adds directly to wp-config.php */` comments in all templates.
4. **Canonical Guess Bypass Strict Path Check**:
   - Changed `thehinduclub_disable_canonical_guess` path check from `strpos($path, 'tools') === 0` to strict `$path === 'tools' || strpos($path, 'tools/') === 0`, avoiding false positives on paths like "toolsfoo".
5. **Unified Tool Metadata (Single Source of Truth)**:
   - Defined `thehinduclub_tool_meta()` in `functions.php`.
   - Updated `thehinduclub_tools_document_title()` to query `thehinduclub_tool_meta()`.
   - Updated `header.php` to consume `thehinduclub_tool_meta()` directly, removing the redundant 80-line `$tool_seo_meta` dictionary.
6. **Automated Verification Harness**:
   - Updated `tests/php/tools_hub_test.php` to assert all 5 review items (now 148 automated assertions, all passing).
