# Antigravity Status

- **Task**: SEC-1 (Site Hardening & Attack Surface Reduction)
- **Branch**: `ag/SEC-1-hardening`

## What I Did Since Last Go
1. **Implemented Hardening Module (`theme/thehinduclub/inc/security.php`)**:
   - Required from `theme/thehinduclub/functions.php` using `require_once __DIR__ . '/inc/security.php'`.
2. **Blocked User Enumeration**:
   - Filtered `rest_endpoints` to remove `/wp/v2/users` and `/wp/v2/users/(?P<id>[\d]+)` for any visitor lacking the `list_users` capability.
   - Intercepted `template_redirect` and `parse_request` to redirect front-end `?author=N` and `/author/*` queries to `home_url('/')` via HTTP 301.
   - Masked `author_link` to `home_url('/')` and stripped `author_name` and `author_url` from `oembed_response_data`.
3. **Disabled XML-RPC & Pingbacks**:
   - Hooked `xmlrpc_enabled` and `pings_open` to `__return_false`.
   - Stripped `X-Pingback` response header via `wp_headers` filter.
   - Removed `rsd_link` and `wlwmanifest_link` from `wp_head`.
4. **Enforced HTTP Security Headers**:
   - Added hook to `send_headers` for front-end requests:
     - `X-Content-Type-Options: nosniff`
     - `X-Frame-Options: SAMEORIGIN`
     - `Referrer-Policy: strict-origin-when-cross-origin`
     - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
5. **Suppressed Version Leaks**:
   - Removed `wp_generator` action and filtered `the_generator` to return empty string.
   - Added `thehinduclub_security_strip_core_ver()` to remove `?ver=` only from core scripts/styles (`wp-includes` and `wp-admin`), leaving theme and custom plugin assets versioned for cache busting.
   - Filtered `googlesitekit_generator` to `__return_empty_string`.
6. **Hardened Login Hygiene**:
   - Replaced verbose authentication error hints with generic `Invalid login credentials.` via `login_errors` filter to prevent username harvesting.
7. **Production wp-config.php Advisory for RB**:
   - Add the following constant to `wp-config.php` above the "stop editing" line:
     ```php
     define('DISALLOW_FILE_EDIT', true);
     ```

## How I Verified
1. **PHP Syntax Linter (`php -l`)**:
   - `php -l theme/thehinduclub/inc/security.php` -> `No syntax errors detected`
   - `php -l theme/thehinduclub/functions.php` -> `No syntax errors detected`
   - `php -l tests/php/security_test.php` -> `No syntax errors detected`
   - `php -l tests/php/community_test.php` -> `No syntax errors detected`

2. **Automated SEC-1 Unit Test Harness (`tests/php/security_test.php`)**:
   - Command: `php tests/php/security_test.php`
   - Output:
     ```
     PASS: Anonymous REST /wp/v2/users is blocked
     PASS: Anonymous REST /wp/v2/users/:id is blocked
     PASS: Other REST endpoints remain untouched
     PASS: Admin with list_users can access /wp/v2/users
     PASS: Admin with list_users can access /wp/v2/users/:id
     PASS: Author scan redirects to home
     PASS: Author scan redirect status is 301
     PASS: Parse request author query redirects to home
     PASS: Author link masked to home_url
     PASS: oEmbed author_name stripped
     PASS: oEmbed author_url stripped
     PASS: oEmbed non-author data intact
     PASS: XML-RPC filter returns false
     PASS: X-Pingback header removed
     PASS: Standard HTTP headers preserved
     PASS: Core asset ver= query parameter removed
     PASS: Theme asset version preserved for cache busting
     PASS: Login error returns generic message without leaking username

     Total passed: 18, Total failed: 0
     All SEC-1 tests passed successfully!
     ```

3. **Regression Test Suite (`tests/php/community_test.php`)**:
   - Command: `php tests/php/community_test.php`
   - Output: `All 16 tests passed successfully!`

4. **Staging / Production Verification URLs for RB**:
   - `curl -i https://thehindu.club/wp-json/wp/v2/users` -> `rest_no_route` 404 (or 401 when unauthenticated)
   - `curl -i -I "https://thehindu.club/?author=1"` -> HTTP 301 redirect to `https://thehindu.club/`
   - `curl -i "https://thehindu.club/xmlrpc.php"` -> XML-RPC server accepts POST requests only / xmlrpc disabled
   - `curl -i https://thehindu.club/` -> verify headers:
     `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: camera=(), microphone=(), geolocation=()`
   - Inspect page source to verify absence of `<meta name="generator" content="WordPress ...">` and Site Kit generator meta.

## Questions for Claude
- None.

## Next Step
- Merge SEC-1 PR into `main`.
- Proceed with UX-1 (editorial-first redesign) as outlined in Entry 6.
