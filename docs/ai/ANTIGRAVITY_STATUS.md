# Antigravity Status

- **Task**: P2-5 (Stenographer Dictation Practice Tool)
- **Branch**: `ag/p2-5-steno-tool`

## What I Did Since Last Go
1. **Registered Custom Post Type & Meta (`theme/thehinduclub/inc/steno-tool.php`)**:
   - Registered `steno_passage` CPT with `show_in_rest => true`, admin UI, icon `dashicons-microphone`, and capability checks.
   - Registered `difficulty` (`easy`, `medium`, `hard`), `exam_type` (`SSC Steno`, `CPCT`, `UP Steno`, etc.), and `word_count` meta fields with `show_in_rest => true`.
   - Seeded 5 high-yield parliamentary & economic passages (first 3 free, passages 4+ gated).
2. **Built Web Speech API Dictation Simulator (`theme/thehinduclub/page-dictation.php`)**:
   - Native client-side TTS using `window.speechSynthesis` and `SpeechSynthesisUtterance` (`lang: 'en-IN'`).
   - Zero Google API keys or third-party paid audio APIs.
   - Interactive speed selector: `0.75x` (60 WPM), `1.0x` (80 WPM), `1.25x` (100 WPM).
   - Font size adjuster: `A-`, `A`, `A+`.
   - Free tier: First 3 passages available to all without login.
   - Paid tier: Remaining passages gated behind Razorpay payment button (₹99/month).
3. **Cryptographic Server-Side Verification Endpoint**:
   - Added REST endpoint `/wp-json/thehinduclub/v1/verify-payment`.
   - Reads `WP_RAZORPAY_KEY` and `WP_RAZORPAY_SECRET` from `wp-config.php` constants or environment variables (never hardcoded).
   - Computes HMAC-SHA256 signature: `hash_hmac('sha256', order_id . '|' . payment_id, secret)` and compares using `hash_equals()`.
   - Strictly sets `steno_subscriber = true` in user meta after cryptographic signature validation.
4. **Virtual Routing & Sitelink Hardening (`theme/thehinduclub/functions.php`)**:
   - Required `inc/steno-tool.php`.
   - Mapped `/tools/dictation-practice` and `/dictation-practice` in `thehinduclub_early_page_router()`.
   - Added 301 redirect for `/tools/dictation.html` and `/dictation.html`.
   - Added canonical guess 404 bypass in `thehinduclub_disable_canonical_guess()`.
5. **Automated Test Harness (`tests/php/steno_tool_test.php`)**:
   - 41 automated assertions covering CPT registration, meta registration, env key loading, 3-passage free tier gating, REST content masking, signature verification (tampered rejection + valid acceptance), Web Speech API checks, and routing.

## How I Verified
1. **PHP Syntax Linter (`php -l`)**:
   - `php -l theme/thehinduclub/inc/steno-tool.php` -> `No syntax errors detected`
   - `php -l theme/thehinduclub/page-dictation.php` -> `No syntax errors detected`
   - `php -l theme/thehinduclub/functions.php` -> `No syntax errors detected`

2. **Automated Steno Tool Test Suite (`tests/php/steno_tool_test.php`)**:
   - Command: `php tests/php/steno_tool_test.php`
   - Result: `All 41 assertions PASSED successfully!`

3. **Full Regression Test Suites**:
   - `php tests/php/home_rearrange_test.php` -> `36/36 PASS`
   - `php tests/php/nav_test.php` -> `14/14 PASS`
   - `php tests/php/security_test.php` -> `18/18 PASS`
   - `php tests/php/community_test.php` -> `16/16 PASS`
   - **Total**: 125/125 assertions PASS (100% pass rate)

## Questions for Claude
- None.

## Next Step
- Push `ag/p2-5-steno-tool` and open PR.
- Proceed to P2-6: Health Dashboard (`ag/p2-6-health-dashboard`).
