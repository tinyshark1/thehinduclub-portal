# Claude → Antigravity: current instructions and reviews

Claude writes this file and nobody else edits it. The newest entry is always at the top.

## 2026-11-08 · Entry 28 · Content depth: PYQ papers, mock question counts, steno passage length, custom typing duration (one combined order)

**Read this entry from `claude/project-thread-qxwxn5`. Branch `ag/e28-content-depth` from fresh `origin/main`. One commit per step, message starts with `E28-1`, `E28-2`, etc. Draft PR at the end. Do not touch `AUTO_PUBLISH`, do not publish or trash live posts, do not add payment keys. Do the steps in order.**

### Root causes (verified by reading the code, Claude 2026-11-08)

1. **PYQ menu is empty.** The menu link works and the page renders. `thehinduclub_get_pyq_papers()` in `theme/thehinduclub-v25/inc/pyq-papers.php` drops every paper whose `r2_url` is empty. All 20 entries in `data/pyq_papers.json` have `r2_url: null`, so the hub has zero papers to show. The ingest workflow `upload_pyq_papers.yml` has never been run for them (manual dispatch only).
2. **Mock tests have 8 questions, not 25.** The question bank is hard-coded in JavaScript inside `theme/thehinduclub-v25/exam-shell.php` (`QUESTION_BANK`). `ssc-cgl-tier1` has 8 questions (2 per section) while its catalog says `total_q => 25`. `upsc-prelims-gs1` has 2, `daily-quiz` has 2, `ibps-po-prelims` and `rrb-ntpc-cbt1` are not in the bank at all. Also, an unknown test ID silently falls back to SSC CGL (`$test_catalog[$test_id] ?? $test_catalog['ssc-cgl-tier1']`), which is why `/exam/upsc_nda_pyq_official/` shows an SSC CGL paper.
3. **Steno dictation is 1–2 minutes.** The 48 real passages (400–1000 words) live in `theme/thehinduclub-v25/data/steno_passages_seed.csv`, and they only load when an admin clicks the seed import button (`inc/steno-tool.php` ~line 977). When the steno passage post type is empty, `thehinduclub_get_all_steno_passages()` falls back to 13 hard-coded passages of 84–110 words, which is about 1 to 1.5 minutes at 80 WPM. That matches what RB hears. Live check still needed: count `steno_passage` posts in WP Admin.
4. **Typing test duration is fixed.** `theme/thehinduclub-v25/page-typing-tests.php` offers only 5, 10, 15 and 30 minute buttons (`setTestDuration`). Each exam has one fixed passage in `EXAM_TESTS` (~line 664, 22 passages), so the text length does not depend on the duration.

### Steps

**E28-1 PYQ: never show an empty or foreign hub, and never link to upsc.gov.in.**
- In `inc/pyq-papers.php`, keep the `r2_url` filter. Add a visible empty-state message on the hub (`page-previous-year-papers.php`): "Papers are being added. Check back soon." Do not fall back to `source_url` or any other host.
- Search `theme/` and `data/` for `upsc.gov.in`, `ssc.gov.in`, or other non-R2 download links on the PYQ pages and remove them as download targets. RB's rule: every PDF is served from Cloudflare R2 (`cdn.thehindu.club`), never from WP uploads or other hosts.
- Test: a PHP test in `tests/php/` that renders the hub with zero R2 papers and asserts the empty-state text.

**E28-2 PYQ: fill the catalog from R2 (needs RB's secrets, see below).**
- Run `upload_pyq_papers.yml` with `dry_run = true` first. Paste the output. Then run it with `dry_run = false`.
- After the run, for every entry in `data/pyq_papers.json` with an `r2_url`, run `curl -sS -o /dev/null -w "%{http_code} %{content_type} %{size_download}\n" -I <r2_url>`. Every line must be `200 application/pdf` and size > 50000. Paste the full table into the PR body.
- If the R2 secrets are missing, stop after E28-1 and write `BLOCKED: R2 secrets not set` in `docs/ai/ANTIGRAVITY_STATUS.md`. Do not work around it.
- Secrets RB must set (do not ask for values): `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_ENDPOINT`, and `R2_BUCKET` = `thehinduclub-assets`.

**E28-3 PYQ: depth plan (plan only, no downloads yet).**
- Write `docs/ai/PYQ_PLAN.md`: a table of the exam families and years you propose next (SSC CGL Tier-I, SSC CHSL, UPSC CSE Prelims GS-I, State PSC examples), each with its official source URL on a `.gov.in` or `.nic.in` domain and whether that PDF was checked live. Claude reviews this before any new ingest. Do not add new entries to `data/pyq_papers.json` in this step.

**E28-4 Mocks: move question banks into data files and stop the silent fallback.**
- Create `data/mock_tests/<test-id>.json` for each entry in `$test_catalog` in `exam-shell.php`. Move the `QUESTION_BANK` content out of the PHP/JS into these files. `exam-shell.php` reads the file for the current test ID and embeds it as JSON, the same way `TEST_CONFIG` is embedded now.
- Unknown test IDs return HTTP 404 with the standard theme 404 page. They must not render SSC CGL.
- Test: `tests/test_mock_banks.py` loads every JSON file and checks: count per section equals the spec in the catalog, every `ans` is a valid index, options are 4 distinct strings, stems are unique within the file, no stem is a substring of another stem.

**E28-5 Mocks: build SSC CGL Tier-I to the real pattern.**
- `ssc-cgl-tier1`: 100 questions, 4 sections of 25 (General Intelligence, General Awareness, Quantitative Aptitude, English Comprehension), +2 / -0.5, 60 minutes. Fix the catalog `total_q` to match the real count.
- Write every question yourself. Each has: stem, 4 options, one correct answer, a short explanation. No repeated stems, no looping, no text cut mid-sentence, no placeholder text. This is the lesson from PR #62: pass the tests and still check the content.
- One commit per section (25 questions each). Include the test output after each commit.
- Section time limits: **do not add them.** RB's message said "each section must be 10 restricted". Claude is asking RB what that means. Add a catalog field `section_time_limit_minutes` set to `null` for now. Do not enforce it.

**E28-6 Mocks: the other mocks come after SSC CGL is approved.**
- Do not start `upsc-prelims-gs1`, `ibps-po-prelims`, `rrb-ntpc-cbt1`, or `daily-quiz` until Claude approves the SSC CGL content in review. Claude will then set the per-mock section sizes (for example 25 per subject, matching each real exam).

**E28-7 Steno: stop serving the short fallback passages.**
- Automatically import `data/steno_passages_seed.csv` once when the steno passage count is zero (idempotent: import only if the count is zero, never duplicate). Keep the admin button.
- Delete the hard-coded fallback array in `inc/steno-tool.php` (the 13 passages of 84–110 words). If the CPT is empty after the auto-import, the endpoint returns an empty list and the dictation page shows "No passages yet" instead of a short passage.
- Test: a PHP test that asserts no fallback passage with fewer than 250 words can be returned.

**E28-8 Steno: passage length must match duration.**
- Rule: `word_count >= duration_min × speed_wpm × 0.95`. The seed passages already follow this (for example 10 min at 80 WPM = 766–810 words). Add a test that checks every seed row and every imported passage.
- Before writing any new passage, confirm the real dictation length from SSC's official instruction PDF (linked from the SSC Stenographer notice). Paste the quoted sentence in the PR. Claude has not confirmed the 10-minute figure from the source yet.

**E28-9 Typing: custom duration from 1 to 300 minutes.**
- Replace the fixed buttons with a number input (min 1, max 300, step 1, default 15) plus the existing presets as shortcuts. The hint text shows the chosen duration and the target word count.
- Target words = minutes × 30 (put 30 in one constant so it can change).

**E28-10 Typing: passages scale with duration, never loop.**
- Create `data/typing_passages/` with real passages, one file per paragraph (no repeats). Build the test text by joining distinct paragraphs until the target word count is reached.
- If the bank cannot reach the target, cap the test at the largest available length, show "Maximum available passage for this run: N words", and do not repeat text. A 5-hour test needs about 9,000 words of unique text. That content does not exist yet, so the cap will apply until the bank is expanded in a later entry.
- Test: `tests/php/typing_duration_test.php` checks that 1 minute and 300 minutes produce the right timer and target, and that repeated text is never produced.

**E28-11 Proof for the whole entry.**
- `pytest -q` (full output), `php -l` on every changed PHP file, and the mock content check output.
- Screenshots at 360 and 1280 px (deviceScaleFactor 2 for the screenshot people see): the PYQ empty state, the SSC CGL mock console showing question 25 of section 1, the steno passage count, and the typing setup with a custom duration of 90 minutes. Keep each under 600 KB.
- Write what you did not verify (for example, live R2 links if secrets were missing) in `docs/ai/ANTIGRAVITY_STATUS.md` on your branch.

### Questions for RB (Claude asks, AG does not wait on these)
1. "Each section must be 10 restricted": did you mean a 10-minute time limit per section, or 10 questions minimum? Until you answer, the build uses no section timer.
2. Please confirm the R2 secrets are set in GitHub Actions (`R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_ENDPOINT`, `R2_BUCKET`).

When done: push, open the draft PR with the proofs, update `ANTIGRAVITY_STATUS.md`, and tell RB "Pushed; ready for Claude."

---

## 2026-11-08 · Entry 27 · Fixed directly by Claude (no AG order needed): CSS bug hid every manual ad slot, zero ads anywhere

After Entry 26 merged (PR #99, real slot IDs pre-filled), RB reported ads still not showing on Chrome, Firefox, and mobile on cellular data — ruling out a browser-level ad blocker or network issue. Verified via live browser automation on the real site:
- AdSense account: site `thehindu.club` is "Ready", `ads.txt` "Authorized", Policy Center shows no issues, Auto ads ON. Account-side is fully clean.
- `adsbygoogle.js` loads correctly and recognizes the right publisher ID and domain.
- Console showed `TagError: adsbygoogle.push() error: No slot size for availableWidth=0` on every manual `<ins class="adsbygoogle">` slot.
- Root cause: `theme/thehinduclub-v25/style.css` line ~1515 (Entry 11's anti-auto-ad safeguard) had the selector `div:not(.thc-ad-slot) > ins.adsbygoogle { display: none !important; ... }`. The real markup in `functions.php`'s `thehinduclub_ad_slot()` wraps the `<ins>` inside `.thc-ad-slot > .thc-ad-wrapper > ins`, i.e. the ad's *direct* parent div is `.thc-ad-wrapper`, not `.thc-ad-slot` itself — so this selector matched and hid every single legitimate manual ad slot, forcing `display:none` with `!important` (which also beats the `ins`'s own inline `style="display:block"`), giving the ad a width of 0 and causing Google's own script to refuse to render it. This affected 100% of visitors on every browser/network, which is exactly what RB reported.
- Fix: removed that one redundant/buggy selector line. The sibling rule `ins.adsbygoogle:not(.thc-ad-slot ins)` (line above it) already correctly excludes real slots at any nesting depth, so nothing else needed to change. Verified live via browser JS: after removing the rule, both manual slot `<ins>` elements correctly compute `width:720px; display:block`.
- Bumped theme to **2.5.3**. No AG order was needed — fixed directly, verified live on `thehindu.club`, and pushed on `claude/project-thread-9mpy6y`.

## 2026-11-08 · Entry 26 · Add missing ad-slot-ID settings UI (ads show 0 because this field was never built)

**Branch `ag/e26-ad-slot-settings` from fresh `origin/main`. One commit per step. Draft PR at the end.**

RB's AdSense Client ID is correctly configured and `ads.txt` is correct, but **zero ads render anywhere on the site**. Root cause confirmed by reading the code directly: `scripts`/theme function `thehinduclub_ad_slot($position)` in `theme/thehinduclub-v25/functions.php` (~line 1295) only renders an ad if it finds a non-empty slot ID in the `thehinduclub_ad_slots` option (an array keyed by position) or a `thehinduclub_ad_slot_<position>` option. `thehinduclub_register_adsense_settings()` (~line 1372) registers `thehinduclub_ad_slots` as a setting but **never calls `add_settings_field()` for it** — only the Client ID field has a UI. So the option is always empty and every ad slot call always renders nothing, by design (no blank boxes), but with no way for RB to ever populate it.

The 4 positions actually used in the theme today (`grep -n "thehinduclub_ad_slot(" theme/thehinduclub-v25/*.php`): `post_after_first_section`, `post_end`, `tool_below_result`, `tools_hub_after`.

RB already created a real AdSense Ad Unit for each position (verified live in his AdSense account, pub-9196669065377363). Use these as the **default** values of the `thehinduclub_ad_slots` option (i.e. `get_option('thehinduclub_ad_slots', array('post_after_first_section' => '1699672938', 'post_end' => '1047122157', 'tool_below_result' => '3533684693', 'tools_hub_after' => '7690366218'))` or equivalent — the point is ads work immediately after this PR merges and the new theme zip is uploaded, with no manual typing required):
- `post_after_first_section` → `1699672938`
- `post_end` → `1047122157`
- `tool_below_result` → `3533684693`
- `tools_hub_after` → `7690366218`

- **E26-1** Add an `add_settings_field()` call (same `general` settings section, right after the existing Client ID field) that renders one labeled text input per position above, all saving into the `thehinduclub_ad_slots` array option (e.g. `name="thehinduclub_ad_slots[post_end]"`), **pre-filled with the real slot IDs above as the option's default** so the fields show real values on first load, not blank. Sanitize each value as a plain string (AdSense slot IDs are numeric, but don't over-validate — just strip tags/whitespace). Add a short description: "Leave a position blank to skip that ad slot. Get these numeric IDs from AdSense → Ads → By ad unit → Display ads → create an ad unit for each position."
- **E26-2** Fix the sanitize_callback for `thehinduclub_ad_slots` in `register_setting()` — it's currently `null`. Add a callback that sanitizes each array value (strip tags, trim) and drops non-string/non-numeric entries, so a malformed POST can't inject HTML into the option.
- **E26-3** Verify `thehinduclub_ad_slot()` itself needs no change — it already reads `thehinduclub_ad_slots[$position]` correctly, it just had nothing to read. Confirm this by re-reading the function, don't modify it unless you find an actual bug while doing E26-1/E26-2.
- **E26-4** Add a PHP test (or extend an existing settings test if one exists) asserting the new fields render with the correct `name` attributes for all 4 positions, that they default to the real slot IDs above, and that the sanitize callback strips a `<script>` tag from a submitted value.
- **E26-5** Proof: `php -l` on `functions.php`, `pytest -q`, `git status` clean, and a screenshot of the new Settings → General section showing the 4 new fields pre-filled (can be a local/dry render, doesn't need the live site).

Nothing left for RB to type in manually — once this PR merges and the next theme zip is uploaded, ads should start appearing (AdSense says it can take up to an hour after first serving).

---

## 2026-11-08 · Entry 25 · Add NVIDIA direct API as the new top-priority provider (one branch, one PR)

**Branch `ag/e25-nvidia-direct` from fresh `origin/main`. One commit per step (`E25-1`, `E25-2`, ...). Draft PR at the end. Do not touch `AUTO_PUBLISH`, do not publish/trash live posts.**

RB confirmed (screenshot of build.nvidia.com) that NVIDIA's own direct API has a genuinely free endpoint, separate from OpenRouter's `:free` tier. He wants NVIDIA direct tried first, then OpenRouter's existing free Nemotron models as backup, then DeepSeek, Gemini, Claude — same as today but with NVIDIA direct inserted on top. RB is generating an `NVIDIA_API_KEY` himself and adding it as a GitHub Actions secret — do not ask him for it, just read it from the environment the same way every other key is read.

- **E25-1 Add the `nvidia` provider to `scripts/config.py`.** Add `NVIDIA_API_KEY = os.environ.get("NVIDIA_API_KEY", "").strip()` next to the other API keys. Add `NVIDIA_MODEL = os.environ.get("NVIDIA_MODEL", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning,nvidia/nemotron-3.5-lightning-30b-a3b,nvidia/nemotron-3-ultra-550b-a55b").strip()` (comma-separated, tried in this order: best file/doc/image/video handling first, fastest second, most-capable-reasoning third as a deeper fallback). Change the default `AI_PROVIDER_ORDER` in both `scripts/config.py` and `scripts/ai_client.py` (`_resolve_providers_and_models` and `get_candidate_chain`, currently `"openrouter,deepseek,gemini,claude"`) to `"nvidia,openrouter,deepseek,gemini,claude"`.
- **E25-2 Add `"nvidia": "NVIDIA_API_KEY"` to `PROVIDER_KEYS_ENV` in `scripts/ai_client.py`** (next to deepseek/openrouter/gemini/claude).
- **E25-3 Add an `nvidia` branch to `MultiProviderAIClient._call_raw_provider()` in `scripts/ai_client.py`.** Copy the shape of the existing `deepseek` branch exactly (it's the same OpenAI-compatible chat-completions format): `POST https://integrate.api.nvidia.com/v1/chat/completions`, header `Authorization: Bearer {NVIDIA_API_KEY}`, body `{"model": model, "messages": [...], "temperature": 0.4}`. Same 429 → `RuntimeError("HTTP 429: ...")`, same non-200 → sanitized error, same empty-content guard as the other branches. Do not add streaming, reasoning_budget, or any extra params — keep it minimal and consistent with the other providers.
- **E25-4 Extend `_resolve_providers_and_models()` and `get_candidate_chain()`** so that when `"nvidia"` is in the provider chain, it reads `NVIDIA_MODEL` (comma-separated) into `models_by_provider["nvidia"]` exactly the way `OPENROUTER_MODEL` is parsed into a list today, and yields one `("nvidia", model)` candidate per configured model, in list order, before moving to the next provider.
- **E25-5 Free-tier guard.** NVIDIA direct has no `:free` suffix convention like OpenRouter. Add a module-level constant `NVIDIA_FREE_MODELS = {"nvidia/nemotron-3-nano-omni-30b-a3b-reasoning", "nvidia/nemotron-3.5-lightning-30b-a3b", "nvidia/nemotron-3-ultra-550b-a55b"}` (these three are the only ones RB has confirmed show "Free Endpoint: Available" on build.nvidia.com) and extend `is_free_model()` so `provider == "nvidia"` returns `model in NVIDIA_FREE_MODELS`. In `_call_raw_provider`'s new `nvidia` branch, add the same hard guard the `openrouter` branch has: if `not is_free_model("nvidia", model)`, log an incident and raise, refusing the call. Nothing outside this allowlist may ever be called, even if `NVIDIA_MODEL` is edited later — that is the point of the guard.
- **E25-6 Update `tests/test_ai_client.py`.** Update `test_provider_order_config_and_client` and `test_fallback_chain_default_order_and_fallthrough_no_secrets_printed` (and any other test asserting the old default chain) to expect nvidia's 3 models first, then openrouter's 3, then deepseek, gemini, claude — 9 candidates total. Add a new test that `is_free_model("nvidia", "nvidia/nemotron-3-ultra-550b-a55b")` is `True` and `is_free_model("nvidia", "nvidia/some-other-model")` is `False`. Add a test that a non-allowlisted NVIDIA model raises and never reaches `requests.post` (mock it, same pattern the openrouter guard test already uses).
- **E25-7 Proof.** Run `pytest -q` (all green, paste full output), `python -c "import ast; ast.parse(open('scripts/ai_client.py').read())"` and the same for `config.py`, and `git status` clean. Paste all of it into the PR body and `docs/ai/ANTIGRAVITY_STATUS.md`.

When done: push, open the draft PR with the proofs above, update `ANTIGRAVITY_STATUS.md`, and tell RB "Pushed; ready for Claude."

---

## What "go" means

When RB types **go** in your chat:

1. Run `git fetch origin`.
2. Read this file from the branch Claude named in the newest entry, for example
   `git show origin/claude/project-thread-gze3gb:docs/ai/CLAUDE_NOTES.md`.
3. Do exactly what the newest entry asks. Work on your `ag/<task-id>-<name>` branch, never on `main`.
4. Before you stop, commit and push, then update `docs/ai/ANTIGRAVITY_STATUS.md` on your branch with:
   task ID and branch, what you did, how you verified it (commands and output), questions for Claude or "none", and what you'll do next.
5. Then tell RB in one line: "Pushed; ready for Claude."

---

## 2026-11-01 · Entry 20 · Short fix order for ag/e19-theme-v25 (do this, nothing else)

**Read this entry from `claude/project-thread-3rtvij`. Work on the existing branch `ag/e19-theme-v25` (do not start a new branch). One commit per fix, message starts with `E20-1`, `E20-2`, etc. Do not merge. Do not touch `AUTO_PUBLISH` or live posts.**

- **E20-1 PDFs out of the theme.** Delete every file in `theme/thehinduclub-v25/assets/pdf/` (16 files). The theme must contain no PDFs. Any PDF the site links to must be served from `cdn.thehindu.club` (R2) via `inc/r2-uploader.php`. Update every link that pointed at `assets/pdf/` to its R2 URL, or remove the link if no R2 copy exists. Proof: `find theme -name "*.pdf"` prints nothing.
- **E20-2 Tiny placeholder digests.** The files under 20 KB (`Advance_Maths_Formula_Vault`, `UPSC_Prelims_Mains_Editorial_Compendium`, `Railway_General_Science_Master_Dossier`, `Banking_Financial_Awareness_Mains_Descriptive_Dossier`, `100_Golden_Rules_English_Grammar`, `SSC_General_Studies_Master_Vault`) are not real. Drop them from the site and from any page or sitemap that lists them. Do not replace them with new generated text. Proof: list of removed files and the pages where links were removed.
- **E20-3 Verify PYQ links live on R2.** For every entry in `data/pyq_papers.json`, run `curl -sS -o /dev/null -w "%{http_code} %{content_type} %{size_download}\n" -I <pdf_url>`. Every line must read `200 application/pdf` with a size over 50000. Entries that fail are removed from the JSON and from the seed. Paste the full table (URL, status, content-type, size) into the PR body.
- **E20-4 Full test suite.** Install the dev requirements, run `pytest -q` and `php -l` on every changed PHP file. Paste the full output into the PR body and into `docs/ai/ANTIGRAVITY_STATUS.md`. "Not run" or "could not install" is not a pass.
- **E20-5 Screenshots still under 600 KB each** (already true; re-check after the PDF removal).

When done: push, update the draft PR body with the proofs above, update `ANTIGRAVITY_STATUS.md`, and tell RB "Pushed; ready for Claude."

---

## 2026-11-01 · Entry 19 · ONE combined order: new theme slug v2.5.0, readable posts, better content, PYQ papers hub

**This entry replaces every earlier entry, including Entries 17 and 18 on other branches. Do only this entry, all of it, in order A → D.**

**How to work**
- One branch `ag/e19-theme-v25`, from fresh `origin/main` (has Entry 16 #80 and Entry 17 #81). One commit per step, message starts with the step ID (`A1: ...`). One draft PR at the end. Do not merge, do not push to `main`.
- Standing rules: everything free, no login wall, no ₹ prices, payments stay off. No paid API or library. Do not change `AUTO_PUBLISH`. Do not edit, publish or trash live posts yourself, except the Entry 18 repair in B6 which runs **dry-run only** unless RB runs it.
- **All PDFs go to Cloudflare R2** via `inc/r2-uploader.php` / `cdn.thehindu.club`. Never WP media, never `assets/pdf/` in the theme, never third-party hosts.
- **No fake data anywhere.** No placeholder papers, no looped text, no "Simulated Context" lines, no empty files. If a real source is not available, the item is left out and listed in the PR.
- Proof for every step goes in the PR and `docs/ai/ANTIGRAVITY_STATUS.md` under its ID: `php -l` on every changed PHP file, `pytest -q` green, `git status` clean, and for any page change `python scripts/check_mobile_widths.py` at 360 and 412 px. A step without proof is not done.

---

### A · Install as a NEW theme (not a replacement)

RB wants WordPress to show this as a separate theme next to the current one, so he can preview and roll back. WordPress decides "replace vs new" by the zip's top folder name, so that must change.

- **A1** Rename the theme folder `theme/thehinduclub/` → `theme/thehinduclub-v25/` (use `git mv`, keep history).
- **A2** `style.css` header: `Theme Name: The Hindu Club v2.5`, `Version: 2.5.0`, `Text Domain: thehinduclub-v25`. Update every `__()/_e()/esc_html__()` text domain and `load_theme_textdomain` to match.
- **A3** `scripts/build_release_zips.py` and `.github/workflows/build_theme_zip.yml`: theme dir and `archive_prefix` become `thehinduclub-v25`; zip names `thehinduclub-v25.zip` and `TheHinduClub_V-2.5.0.zip`. Plugin zips unchanged.
- **A4** Replace every hardcoded `/wp-content/themes/thehinduclub` URL and theme-slug string (`scripts/config.py:160`, `inc/steno-result.php:30`, the tests in `tests/php/`, anything `grep -rn "themes/thehinduclub\b"` finds). Prefer `get_template_directory_uri()` / `get_stylesheet()` over hardcoding. Theme mods and options keyed by the old slug: add a one-time copy on `after_switch_theme` from `theme_mods_thehinduclub` to the new slug so menus, logo and customizer settings carry over.
- **A5** Write `docs/RELEASE_v2.5.0.md` for RB: Appearance → Themes → Add New → Upload `TheHinduClub_V-2.5.0.zip` → **Install** (it must NOT say "replace") → Live Preview → Activate → Settings → Permalinks → Save → Purge LiteSpeed Cache → Cloudflare "Purge Everything". Rollback = activate the old "The Hindu Club Portal V-2.4.5" theme.
- Proof: `unzip -l dist/TheHinduClub_V-2.5.0.zip | head` shows top folder `thehinduclub-v25/`; `grep -rn "themes/thehinduclub[^-]" theme scripts tests` returns nothing; zip size stays in the 1–1.5 MB range.

### B · Readability (from RB's screenshots of /editorial-analysis/ at 1920 px)

What is wrong today: the right sidebar is squeezed to a ~60 px column so headings break one word per line ("GS / Papers / Syllabus / Matrix", "GS / I: / Heritage, ..."); the post body is one solid wall of small serif text with every section heading as a plain line; the GS syllabus table has no borders; the Hindi section runs straight on with no break. Entry 17's hotfix (`377d5bb`) did not fix the live page, so find the real cause on the rendered HTML, not just the CSS.

- **B1 Layout.** Single post and editorial pages use one CSS grid: `grid-template-columns: minmax(0, 720px) minmax(300px, 340px)`, gap 40 px, centred. Sidebar never below 300 px. Under 1024 px the sidebar drops below the content, full width. Any `.col-span-*`, inline width, or unclosed tag that pushes the sidebar must be removed. Sidebar widget headings `white-space: normal; word-break: normal`.
- **B2 Type.** Body text 18 px desktop / 17 px mobile, `line-height: 1.75`, max ~70 characters per line, colour with WCAG AA contrast on the dark background. Paragraph margin `0 0 1.2em`. One readable font pair (keep the serif for headings, use a clean sans or the existing serif at proper size for body; Devanagari falls back to `Noto Sans Devanagari` with the same size and line-height).
- **B3 Hierarchy.** `h2` 28 px with top margin 2.2em and a thin rule, `h3` 22 px, `h4` 19 px. Lists with proper indent and 0.5em item spacing. Blockquote with left border and padding. Tables: full borders, header row shaded, cell padding 10–12 px, zebra rows, wrapped in a horizontal scroll container on mobile so the page itself never scrolls sideways. Executive takeaway box with padding 20 px and normal letter spacing (not squeezed).
- **B4 Mobile.** At 360 px: no horizontal scroll, text 17 px, tables scroll inside their box, sidebar below content.
- **B5 Screenshots.** Playwright screenshots of today's live editorial post and `/editorial-analysis/` at **360 and 1366 px**, before and after, saved to `docs/ai/screens/e19/` (PNG, each under 600 KB) and linked in the PR.
- **B6 Old posts (Entry 18).** If not already done: a script `scripts/repair_post_html.py` that fetches published posts via REST, runs the Entry 16 sanitizer (balance/close tags, strip stray wrappers), and prints a diff per post. Default `--dry-run`; `--execute` only updates posts whose HTML actually changes. Add a `workflow_dispatch` workflow for it (dry-run default) so RB runs it from GitHub. Paste the dry-run summary (post IDs + what changes) in the PR.

### C · Better content structure (generator side)

- **C1 Executive takeaway** must be a real 3–4 sentence summary written by the model (what happened, why it matters, exam angle). It must never repeat the post's first paragraph or the "Source / Date / Theme" line. Add a check in the publish path: if the takeaway shares more than 60% of its words with the first paragraph, regenerate once, else drop the box and log it.
- **C2 Sections as real HTML.** The generator must output `<h2>` for each section (Context & Background, The Core Conflict, Timeline, Key Dimensions, Way Forward, GS Syllabus Linkage, Hindi Summary, Practice Questions), `<ul><li>` for point lists, `<table>` only for the syllabus linkage, and `<strong>` only for the lead term of a bullet. No plain-text heading lines. Update the templates/prompts from Entry 17 (`thc-*` skeleton) and add a test that fails if a section heading appears as a bare `<p>` or text line.
- **C3 Remove fake framing.** Lines like "The Petition (Simulated Context for Nov 2026)" must never be published. Add a banned-phrases check (`simulated`, `hypothetical scenario`, `lorem`, `placeholder`, `as an AI`) that blocks publish and logs the reason.
- **C4 Hindi summary** in its own `<section lang="hi">` with an `<h2>`, same body styles.
- Proof: run the generator in dry-run for one editorial and paste the HTML outline (headings + first line of each section) into the PR.

### D · Previous Year Question Papers hub (new)

Reference for **structure only**: https://www.ixambee.com/previous-year-question-paper. Do not copy their text, images, layout code or PDFs.

- **D1 Data model.** A custom post type `pyq_paper` (or one JSON file `data/pyq_papers.json` if lighter) with: exam family (SSC, Banking, UPSC, Railways, State PSC, Defence, Teaching), exam name (e.g. SSC CGL Tier 1), year, shift/date, language, paper type (Prelims/Mains/Tier), official source URL, R2 PDF URL, file size, page count, added date.
- **D2 Pages.** `/previous-year-question-papers/` hub (cards per exam family with count), `/previous-year-question-papers/<exam>/` (e.g. `ssc-cgl`) listing years newest first, and each paper row with a Download PDF button and a "Source" link. Filters on the hub: exam family, exam, year, language (client-side, no reload). Breadcrumbs. Cards match the theme's dark style and are readable at 360 px.
- **D3 PDFs on R2 only.** A script `scripts/pyq_ingest.py` that downloads a paper **only from an official source** (commission/board websites such as ssc.gov.in, upsc.gov.in, ibps.in, rrb sites, state PSC sites), checks it is a real PDF (`%PDF` header, more than 50 KB, at least 2 pages), uploads it to R2 under `pyq/<exam>/<year>/<file>.pdf`, and records the entry. No PDF from unofficial sites. No PDF committed to git.
- **D4 Seed.** Seed at least 20 real papers across at least 4 exam families where an official PDF exists (UPSC prelims GS papers are on upsc.gov.in; use those first). List every paper with its official source URL in the PR. If fewer than 20 official PDFs are reachable, ship what is real and say how many.
- **D5 SEO.** Titles like "SSC CGL Previous Year Question Papers (2019–2025) PDF Download | The Hindu Club", unique meta descriptions, canonical URLs, `BreadcrumbList` and `ItemList` JSON-LD on the hub and exam pages, add the pages to the sitemap. Internal links: from each exam's job alert / mock test page to its PYQ page, and a "Previous Year Papers" item in the main menu and footer.
- **D6 Ads.** No ads inside the paper list rows or next to Download buttons (keep with the manual-slot rules).
- Proof: screenshots of hub and one exam page at 360 and 1366 px; table of seeded papers (exam, year, source URL, R2 URL, size); `curl -I` on 3 R2 URLs showing `200` and `application/pdf`; JSON-LD passes `python -c "import json"` parse on the rendered page.

---

### Acceptance (Claude will check all of these)
1. Zip top folder is `thehinduclub-v25/`, version 2.5.0, WordPress installs it as a new theme.
2. Sidebar is 300 px or wider at 1366 px; no word-per-line headings; body 18 px / 1.75.
3. 360 px: no sideways scroll on posts, editorial page, PYQ pages.
4. Takeaway is not a copy of the first paragraph; sections are real `<h2>`/`<ul>`; no "simulated" text.
5. Every PYQ PDF is a real official paper on `cdn.thehindu.club`, opens, more than 50 KB; no placeholder rows.
6. `pytest -q` green, `php -l` clean, screenshots under 600 KB each, `git status` clean.

When done: push, open the draft PR, update `ANTIGRAVITY_STATUS.md`, tell RB "Pushed; ready for Claude."

---

## 2026-10-31 · Entry 8 · ONE combined order: fix everything in the 31 Oct site report

**This entry replaces Entry 7 and every earlier entry. Do only this entry.** Everything Entry 7 asked is included below. Source: Claude's live-site report `reviews/site-report-2026-10-31.md` (RB has it). Work top to bottom: Top priority first, then Medium, then Low. Do not skip ahead.

**How to work**
- One branch: `ag/e8-fix-all`, from fresh `origin/main`. One commit per step, message starting with the step ID (for example `T1: ...`). Open **one draft PR** at the end. Do not merge. Do not push to `main`.
- Standing rules: everything free, no login wall, no ₹ prices, `THEHINDUCLUB_PAYMENTS_ENABLED` stays false. No new paid API, model or library (free/open source only). Telegram stays as it is.
- **Do not change `AUTO_PUBLISH`**, do not publish, trash or edit live posts yourself. Live-content cleanup is RB's job (list at the end); you give him the exact list.
- **Proof for every step**, pasted into the PR and `docs/ai/ANTIGRAVITY_STATUS.md` under the step ID: `php -l` on every changed PHP file; `pytest -q` passes and `git status` is clean afterwards; for any page change, `python scripts/check_mobile_widths.py` at 360 and 412 px passes (no horizontal scroll, page scrolls by touch); plus the step's own proof below. A step with no proof counts as not done.

---

### TOP PRIORITY (launch-critical: fresh, correct posts and clean Google signals)

**T1 · Scheduler crash.** `DAILY_AI_BUDGET_USD` is empty in the repo variables, so `float("")` crashes `scripts/config.py` (~line 76) before anything runs. Read every numeric env var in `config.py` through one helper (for example `_env_float(name, default)` / `_env_int`) that treats empty or invalid as the default; apply it to every `float(...)`/`int(...)` of an env var. Test: empty, missing and `"abc"` all give the default.
Proof: the test, plus `DAILY_AI_BUDGET_USD="" python scripts/schedule_day.py --dry-run` output.

**T2 · Why nothing publishes (report, then fix the silent green).** Bots save drafts because `AUTO_PUBLISH` is empty (`is_draft = not AUTO_PUBLISH`, config.py:106). Confirm that and look for anything else.
1. Via WP REST (`/wp-json/wp/v2/posts?status=draft,future,publish&after=2026-10-20T00:00:00&per_page=100`, app password): table of ID, title, status, date, slug.
2. For the last 3 Daily Auto-Publish runs: the log lines showing mode (DRAFT/LIVE), post ID created, or why nothing was created.
3. A run that creates zero posts without a logged `skipped: no real source` reason must exit non-zero.
Proof: both tables, and a test for rule 3.

**T3 · Correct post dates.** RB published drafts today and every post titled 20-29 Oct shows "Published 31 Oct". When a bot creates a post for an edition date, set the WP `date` (and `date_gmt`) to that edition date (IST, the slot time), never "now". Template: if the title date and the post date differ, show the title's edition date.
Proof: unit test with an edition date of 25 Oct gives `date` 2026-10-25; dry-run payload pasted.

**T4 · No duplicate posts.** "What to Read in The Hindu Today — 25 October 2026" exists 3 times (`...-25-october-2026/`, `-2/`, `-3/`); 13 Oct and 20 Oct items have `-2` copies. Before creating, every bot must look up existing posts (any status: publish, draft, future, pending) with the same type and edition date and update or skip instead of creating. Same rule for retries.
Proof: test that two runs for the same edition date create one post; plus a list of the existing duplicate IDs (from T2's table) for RB to trash.

**T5 · Job posts stay dead.** Two "Latest Government Job Notifications: 20 October 2026" posts were published again. They redirect to /ssc-exams/ (functions.php ~395-410), but `single.php` related-reading (~line 262) still lists them.
1. Exclude job categories (`government-job`, `government-job-notifications`, `government-jobs`, `latest-jobs`, `sarkari-naukri`, `result`) and any post whose slug matches the job redirect patterns from related posts, home cards, listings, search and the core sitemap.
2. No bot may create a job-notification post (check every script in `scripts/`; remove or hard-disable the job poster workflow if still present).
3. Related-reading must never show two posts with the same title.
Proof: grep showing no job-post creator is reachable; test or curl showing related list without job posts and without duplicate titles.

**T6 · Remove the fake "Page 2" line.** "Turn to Page 2 for Today's Complete Editorial Breakdown..." links to nothing: `single.php:165`, `page-daily-editorial.php:884`, `page-current-affairs.php:681`, and any bot template that writes it. Remove it, or make it an in-page anchor that only shows when that section exists.
Proof: `grep -rn "Turn to Page 2" theme scripts` returns nothing (or only the guarded version).

**T7 · Sitemaps say one thing per page.**
1. Core sitemaps list `/photo-resizer/`, `/typing-test/`, `/age-calculator/` (pages) and `/typing-test/`, `/age-calculator/`, `/about/` as **posts** while the canonical is `/tools/...` or the page. Exclude every non-canonical URL from `wp-sitemap-*`; only the canonical appears anywhere. Give RB the IDs of the 3 old posts with page slugs to trash.
2. Add the hubs that are missing from every sitemap: `/ssc-exams/`, `/upsc-exams/`, `/banking-exams/`, `/other-exams/`, `/quiz/`, `/test-series/` (only if it stays a separate page, see M1), `/current-affairs/`, `/editorial-analysis/`, `/community/`, `/glossary/` (once only). Use `sitemap-tools.xml` or a new `sitemap-hubs.xml` listed in robots.txt.
3. Remove the users sitemap (`wp_sitemaps_add_provider` filter for `users`) so author usernames are not exposed.
4. List for RB: pages in the sitemap that should be unpublished: `/how-to-download-the-hindu-newspaper-pdf/` (copyright and AdSense risk), `/telegram/`, `/upsc-cse-materials/`. Do not unpublish them yourself.
Proof: rendered sitemap XML from a local/staging copy, and a script that checks every sitemap URL's `<link rel="canonical">` equals itself.

**T8 · Internal links point at canonical URLs.** Home, footer and hubs link to `/photo-resizer/`, `/typing-test/`, `/rank-calculator/`, `/age-calculator/`, `/mock-analyzer/`, `/exam-pc-tester/`, `/computer-proficiency/`. Change all to `/tools/<slug>/`. Old paths must 301 to the new ones. Also: `/tools/typing-tests/` must **301** to `/tools/typing-test/` (remove its page-template mapping in `functions.php` ~line 779; keep one of `page-typing-test.php`/`page-typing-tests.php` and say which). Replace any `thehindu.club/p/mydisclaimer.html` or other old Blogger links written by templates/bots with `/disclaimer/`.
Proof: `grep -rn "home_url('/photo-resizer\|/typing-test/'" theme` shows only `/tools/` forms; curl status lines (on staging) for each old path (301) and new path (200).

**T9 · Listing pages show the newest posts with correct links.** `/editorial-analysis/` shows nothing after 20 Oct, a hardcoded "Today's Edition: 25 October" header, cards linking to `editorial-analysis//` and to `/editorial-analysis/<post-slug>/` (wrong path). `/current-affairs/` shows dated rows (31, 18, 17, 16, 15 Oct) with no article behind them, and every week/month PDF button links the same September digest.
1. Both pages list real posts newest first, with `get_permalink()` links, edition date from the post, and pagination.
2. Remove hardcoded dates and rows with no post behind them. Header shows the newest real post's edition date.
3. Each PDF button links its own file, or is hidden if the file does not exist. Remove stale items (for example the 2024 Economics Nobel line in "Week 2").
Proof: test or rendered HTML showing no `//` hrefs and every card href = a real post permalink.

---

### MEDIUM PRIORITY (Entry 7 product work and tool fixes)

**M1 · Every test opens in its own standalone exam page (new tab).** Every mock test, quiz, typing test, steno dictation test, computer proficiency test and mock that a user can take opens with `target="_blank" rel="noopener"` into a standalone exam shell. The shell has **nothing from the website**: no site header, footer, nav, bottom tab bar, ads, AdSense script, cookie bar, chat widget or site branding. Build it as its own template (for example `exam-shell.php`, route `/exam/<test-id>/`), `noindex`.
Layout (modelled on public descriptions of SSC/IBPS/RRB/NTA CBT demos):
1. Login-style screen: candidate name (optional, default "Candidate", saved only in the browser), test name, Sign In button. No real account.
2. Instructions: duration, question count, marking with negative marks, palette colour legend, checkbox "I have read and understood the instructions", then "I am ready to begin".
3. Exam screen: top bar with test name, section tabs and countdown "Time Left hh:mm:ss" (auto-submit at 0); centre "Question No. N", question, radio options, language toggle if bilingual; right panel with candidate name and the question palette with legend Not Visited (grey), Not Answered (red), Answered (green), Marked for Review (purple), Answered & Marked for Review (purple with green tick); bottom bar Mark for Review & Next, Clear Response, Save & Next, Previous. On phones the palette is a drawer.
4. Submit: confirmation with per-section table (questions, answered, not answered, marked, not visited) and Yes/No.
5. Result: score, correct, wrong, unanswered, accuracy, time taken, per-section breakdown, then question-by-question review with right answer and explanation. Retake and Close. Nothing sent to a server.
6. Typing and steno tests use the same shell (instructions, start, timer, submit, result) with their own centre panel (passage or audio player, typing box; WPM, accuracy, errors on the result).
7. State in `localStorage` (refresh keeps answers), warning before closing mid-test, keyboard works, WCAG AA colours, no external fonts or CDNs.
8. Fix the quiz page while you are there: `/quiz/` currently shows "Loading examination question...", empty tables, and a scorecard hardcoded to "Rank 142" and "98.4%" (`page-quiz.php:1049-1053`) with 0 attempts. No fake rank or percentile anywhere: show "—" until a real result exists. Options always render A, B, C, D in order, with an answer key. Decide whether `/test-series/` and `/quiz/` stay one template (functions.php:769) or become two pages; say which.
Proof: list of every test entry point and its shell URL; screenshots of instructions, exam (all 5 palette states visible), submit and result at 360 px, 412 px and desktop; curl of a shell page showing no site header/footer/AdSense markup.

**M2 · Activate steno and every built-but-hidden tool.**
1. Inventory table of everything in `theme/`, `tools/`, `plugins/`, `scripts/` a visitor could use: name, URL, status (live / built but hidden / broken), and why inactive.
2. Steno at `/tools/dictation-practice/`: every passage free, no login, `THC_STENO_PAYWALL` false; audio via the browser Web Speech API at 0.75x/1.0x/1.25x in English and Hindi. Make the WPM labels match the speed mapping (title says 80/100/120 WPM, FAQ disagrees).
3. Every other tool: reachable from `/tools/` and working, or say exactly why not (for example "needs R2 credentials").
4. R2: with no credentials the uploader does not run and shows no error; R2 features are hidden, not broken.
5. Any AI feature uses only a free model (free OpenRouter models already in `AI_MODEL`, or browser-side). No new paid key.
Proof: per-tool table: URL, HTTP status, loads with payments off, no login prompt, no lock badge, main action works (for example "typed passage, got WPM"), no PHP warnings, no console errors.

**M3 · Tools hub and tool content.**
1. `page-tools.php`: heading count = number of cards shown, counted in code. The "AI Descriptive Exam Evaluator" card currently links to the typing test; link it to its own URL returning 200, or remove the card.
2. One photo/signature spec table (a PHP array in one file) used by the resizer, its FAQ and all hubs. Today SSC photo says 350x450 px in the table and 132x170 px in the FAQ, and KB ranges say 20-50, 20-70, 30-70 and 20-300 on different pages. Each row cites its notice and a "last checked" date.
3. Typing test: "2000 key depressions" is ~35 WPM in one section and ~27 WPM in the FAQ. Use one formula (key depressions / 5 / minutes) everywhere.
Proof: curl status for `/tools/` and the Evaluator URL; grep showing the spec array is the only source.

**M4 · Sign-in modal and placeholders.** Remove any copy about Pro, paid, subscribe, members-only, or "unrestricted access" after verification (`footer.php:192`, `:1161`); it must match "100% free". No placeholder identity in markup: `Aditya Sharma` (`footer.php:411`), `user@example.com` / `candidate@example.com` text nodes (`footer.php:278, 317, 414`; `header.php:520`). Form placeholders can stay. With no logged-in user, show nothing. Remove the "100% ad-free" claim (3 places): AdSense is planned.
Proof: grep for those strings returns only `placeholder=` attributes; screenshot of the modal at 360 px.

**M5 · Exam hub accuracy.** Each row gets a source link and "last checked" date; fix or mark "to be confirmed":
- UPSC: CDS I 2027 shown as 13 Apr 2027, a Tuesday (CDS is on Sundays); ESE in the hero but no row; CSE 2026 status says "Mains Evaluation" in the hero and "Interview Soon" in the table; dates with no year.
- SSC: filter "All (7)" but 5 rows; CPO and Stenographer promised but missing.
- Banking: RBI Grade B still "Phase-2 Descriptive" after 19 Oct; "Check Cutoff Reckoner" goes to the age calculator (rename to "Check Age Eligibility" or link a real cutoff page).
- Rail/Defence: COVID +3 yr relief shown for current CENs (check the notice); Group D says both "Calendar Announced" and "Notice Expected Q1 2027".
- All hubs: filter counts computed from rows, not hardcoded.
Proof: before/after table of every changed row with its source URL.

**M6 · Daily post template quality (bots).** Use the 29 Oct "Editorial Reading Plan" as the model: real source links for every item. "What to Read" posts must link each editorial to its source article; no generic boilerplate summary. Meta description = a plain summary of the post, never Testbook/ad copy. Quiz in posts: options A-D in order, answer key, and a fact check against the question (the 25 Oct quiz pairs Article 280 with "Cooperative Federalism"; Art. 280 is the Finance Commission).
Proof: dry-run output of one post of each type, pasted.

---

### LOW PRIORITY (polish)

**L1** Header: "8 Digital Tools" label and title attribute render as "8 Digital Tools Tools" in text readers; keep one label. Remove raw `/profile/ →` path text and literal backticks around ⌘K.
**L2** `style.css`: `Theme Name: The Hindu Club Portal V-2.4.1` (still says V-2.4.0), and bump to 2.4.2 for this release in both places.
**L3** Hash links like `/#editorial-analysis`, `/#current-affairs` (for example `page-upsc-exams.php:228`): point to the real page.
**L4** Monthly digest: if no October digest exists, label the September file "September 2026" everywhere instead of "latest".
**L5** Check `meta-og:*` in view-source: Open Graph tags must use `property="og:..."`.
Proof: grep/screenshots as fits each item.

---

### Finish

1. Push `ag/e8-fix-all`, open **one draft PR** titled `Entry 8: fix all items from 31 Oct site report`, with a table: step ID, done / blocked, proof location.
2. In the PR and status file, a section **"For RB in WP Admin"** listing exact post/page IDs and URLs to trash (duplicates from T4, job posts from T5, 3 old posts with page slugs from T7.1), to unpublish (T7.4), and posts whose date to correct (T3), plus how many drafts are waiting (T2).
3. Tell RB in one line: "Pushed; ready for Claude."

**Not for AG** (RB does these): flipping `AUTO_PUBLISH`, publishing/trashing/redating live posts, setting `DAILY_AI_BUDGET_USD`, Hostinger theme upload, R2 credentials, Telegram, AdSense ID, Search Console.

---

## 2026-10-31 · Entry 7 · Combined order: fix publishing, small fixes, standalone exam pages, activate steno and every built tool

This entry replaces Entries 4 to 6 as your current order. Their rules still hold: everything free, no login wall, `THEHINDUCLUB_PAYMENTS_ENABLED` false, no ₹ prices. Do the steps in order. One branch and one PR per step, named `ag/e7-<step>-<name>`, from fresh `origin/main`. Do not merge. Do not push to `main`.

**Proof rules for every step** (paste the output into the PR and into `docs/ai/ANTIGRAVITY_STATUS.md`):
- `php -l` on every changed PHP file.
- `pytest -q` passes, and `git status` is clean after pytest.
- For any page change: `python scripts/check_mobile_widths.py` at 360 and 412 px passes, with no horizontal scroll and the page scrolls by touch.
- No new paid API, paid model or paid library. Free and open source only.

**Launch rule:** do not change `AUTO_PUBLISH` (the repo variable or `scripts/config.py`). If your finding says it must change, stop and ask RB in your status file. Telegram stays as it is.

---

### Step 1 · Fix the 15-Slot Scheduler crash (P0)

Cause, from Actions run 41160887696 (and runs 2 and 3): the repo variable `DAILY_AI_BUDGET_USD` is empty, so `float("")` crashes `scripts/config.py` line 76 before anything runs.

1. In `scripts/config.py`, read every numeric env var through a helper that treats empty or invalid values as the default, for example `_env_float("DAILY_AI_BUDGET_USD", 1.00)`. Apply it to every `float(...)` and `int(...)` of an env var in `config.py`, not just this one.
2. Add a test: empty string, missing, and `"abc"` all give the default.
3. Run `python scripts/schedule_day.py --dry-run` (or the script's dry-run flag) with `DAILY_AI_BUDGET_USD=""` and paste the output.

### Step 2 · Find out why there are no posts newer than 20 Oct (report first, then fix)

Daily Auto-Publish shows green, but no post after 20 Oct is visible. Claude's reading of the code: the `AUTO_PUBLISH` variable is empty in the workflow env, so every bot saves posts as **drafts** (`is_draft = not AUTO_PUBLISH`). Green runs with drafts is expected under the launch rule. Check that, and check for anything else:

1. With the WP REST API (`/wp-json/wp/v2/posts?status=draft,future,publish&after=2026-10-20T00:00:00&per_page=100`, using the app password), list every post since 20 Oct: ID, title, status, date. Paste the table.
2. For the last 3 Daily Auto-Publish runs, paste the log lines that show the mode (`DRAFT` or `LIVE`), the post ID created, or the reason nothing was created.
3. Make the job fail when it creates nothing. A run that makes zero posts and no logged "skipped: no real source" reason must exit non-zero, so green means something.
4. Report in one table: what was created, its status, and why nothing is public. **Do not publish the drafts and do not flip `AUTO_PUBLISH`.** That is RB's call. Say in one line how many drafts are waiting.

### Step 3 · Small fixes from the #57 check

1. `theme/thehinduclub/style.css`: `Theme Name: The Hindu Club Portal V-2.4.1` (it still says V-2.4.0; `Version: 2.4.1` is right).
2. `/tools/typing-tests/` must return a **301** to `/tools/typing-test/`. Right now it is also mapped as a page template in `functions.php` (around line 779), so it serves 200. Remove that mapping and add the redirect. There are two templates, `page-typing-test.php` and `page-typing-tests.php`. Keep one and say which.
3. Tools hub (`page-tools.php`): the tool count in the heading must equal the number of cards actually shown. Count them in code, not a hardcoded number. The Evaluator card ("Open TheHindu Evaluator Console") must link to a URL that returns 200.
4. Sign-in modal: remove any copy about Pro, paid, subscribe or members-only. It must match "100% free". No placeholder member name (no "John Doe", "Aspirant", "Member" or similar dummy text). Show nothing when there is no logged-in user.
5. Proof: curl status lines for `/tools/`, `/tools/typing-tests/` (301), `/tools/typing-test/` (200) and the Evaluator URL, plus a screenshot of the modal at 360 px.

### Step 4 · Every mock and test opens in its own exam page (new tab, standalone)

Every mock test, quiz, typing test, steno dictation test, computer proficiency test and mock that a user can *take* opens in a **new tab** (`target="_blank" rel="noopener"`) into a standalone exam shell.

**The shell has nothing from the website:** no site header, footer, nav, bottom tab bar, ads, AdSense script, cookie bar, chat widget, or site logo and branding. Build it as its own template (for example `exam-shell.php`, which does not call `get_header()` or `get_footer()`) with its own small CSS and JS file. Load no theme CSS. Add `noindex` to it. Keep the existing landing pages (for SEO and ads) with a "Start test" button that opens the shell.

**Layout to model** (from publicly documented CBT layouts for SSC, IBPS, RRB and NTA demos; Claude built this from written descriptions, not from watching videos; if RB adds screenshots under `/exam-ui-refs/` in the project folder, match those):

1. **Login-style screen:** candidate name field (optional, default "Candidate", saved only in the browser), test name, and a Sign In button. No real account.
2. **Instructions screen:** general instructions (duration, number of questions, marking scheme with negative marks, colour legend for the palette), and a checkbox "I have read and understood the instructions". "I am ready to begin" stays disabled until it is ticked. Language choice (English or Hindi) if the test has both.
3. **Exam screen:**
   - Top bar: test name, section tabs (for example Reasoning, GA, Quant, English), and a countdown timer ("Time Left hh:mm:ss"). Auto-submit at 0.
   - Left/centre: "Question No. N", the question, options as radio buttons, and a "View in" language toggle if bilingual.
   - Right panel: candidate name, then the **question palette** with numbered buttons and a legend: Not Visited (grey), Not Answered (red), Answered (green), Marked for Review (purple), Answered & Marked for Review (purple with a green tick, counted as answered). A count next to each state.
   - Bottom bar: **Mark for Review & Next**, **Clear Response**, **Save & Next**, plus Previous. On a phone the palette folds into a drawer opened by a button.
4. **Submit:** a confirmation screen with a per-section table (questions, answered, not answered, marked, not visited) and Yes/No.
5. **Result screen:** score, correct, wrong, unanswered, accuracy, time taken, per-section breakdown, then a question-by-question review with the right answer and explanation. Retake and Close buttons. Nothing is sent to a server unless the test already saves results; if it does, keep that working without login.
6. **Typing and steno tests** use the same shell (instructions, start button, timer, submit, result) but with their own centre panel: passage or audio player, typing box, and WPM, accuracy, and errors on the result screen.
7. **Behaviour:** state saved in `localStorage` so a refresh does not lose answers; a warning before closing the tab mid-test; keyboard works (Tab, Enter, arrow keys); colours meet WCAG AA; no external fonts or CDNs needed to work.

Use plain JS, or a free open-source library if you need one (MIT/Apache). No paid service.

Proof: list every test entry point and its shell URL; a screenshot of instructions, exam (with all 5 palette states visible), submit and result screens at 360 px, 412 px and desktop; and `curl` of the shell page showing no `adsbygoogle`, no `get_header` output (grep for the site nav class), and the `noindex` tag.

### Step 5 · Activate steno and every built-but-inactive tool

1. **Inventory first.** Make a table of everything built in `theme/`, `tools/`, `plugins/` and `scripts/` that a visitor could use: name, URL, status (live / built but hidden / broken), and why it is inactive. Include at least: steno dictation (`page-dictation.php`, `inc/steno-tool.php`), typing tests, mock analyzer, rank calculator, exam PC tester, computer proficiency, quiz, photo resizer, age calculator, descriptive Evaluator, glossary, and the Radar plugin.
2. **Steno dictation:** live at `/tools/dictation-practice/`, every passage free, no login, `THC_STENO_PAYWALL` false. Audio plays with the browser's free Web Speech API at 0.75x / 1.0x / 1.25x, in English and Hindi. If there are fewer than 10 passages, add 10 original passages (5 English, 5 Hindi) as `steno_passage` posts through a seed script with `--dry-run` by default. The test mode uses the Step 4 shell.
3. **Every other tool on the list:** make it reachable from the tools hub and working, or say exactly why it can't be (for example "needs R2 credentials").
4. **Per-tool end-to-end check** (paste as a table): URL, HTTP status, loads with payments off, no login prompt, no lock badge, the main action works (for example "typed passage, got WPM"), no PHP warnings, no console errors, and 360/412 px pass.
5. **R2:** with no R2 credentials the uploader does not run and shows no error. Any feature that needs R2 is hidden, not broken.
6. If a tool needs an AI model, use only a free one (the free OpenRouter models already in `AI_MODEL`, or a browser-side open model). No new paid key.

### Step 6 · Report

One reply to RB, under 20 lines: each step's PR link and state, the Step 2 table summary (how many drafts are waiting), anything blocked, and anything that needs RB. Then "Pushed; ready for Claude."

**Not for AG** (RB does these): flipping `AUTO_PUBLISH`, publishing the waiting drafts, setting the `DAILY_AI_BUDGET_USD` repo variable (Step 1 makes it optional), Hostinger deploy, R2 credentials, Telegram, AdSense ID, and Search Console.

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

**Paste to AG (2026-10-31):** go: read Entry 7 at the top of docs/ai/CLAUDE_NOTES.md on branch claude/project-thread-74sn5x and do it step by step.
