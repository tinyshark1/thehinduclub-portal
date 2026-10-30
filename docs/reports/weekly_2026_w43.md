# Weekly Operations Summary — 2026-W42 (23 Oct 2026 – 30 Oct 2026)
**Generated:** `2026-10-30 04:25:35 UTC+05:30` | **Cadence:** Weekly Scheduled Aggregation

## 1. Weekly Performance Scorecard

| Metric | Weekly Total | Benchmark / Target | Status |
| :--- | :--- | :--- | :--- |
| **Content Output** | 6 articles | >= 7 per week | 🟡 Below Target |
| **Bot Reliability** | 63.6% pass rate | >= 90.0% | 🟢 Healthy |
| **Total Incidents** | 3 logged | <= 3 per week | 🟢 Nominal |
| **Backlogged PRs** | 8 open | <= 5 open | 🟡 Backlog Growing |

## 2. Bot Reliability & Execution Summary

- **Total Bot Executions in Window:** 22
- **Successful Executions:** 14
- **Failed / Retried Executions:** 8

### Recent Run Breakdown

| Timestamp | Bot | Status | Attempt | Details |
| :--- | :--- | :--- | :--- | :--- |
| `2026-10-25 02:22:30` | `editorial_scanner` | `FAIL` | 2 | OpenRouter Claude API returned HTTP 404: {"error":{"message":"ant |
| `2026-10-25 02:25:31` | `editorial_scanner` | `FAIL` | 2 | OpenRouter Claude API returned HTTP 404: {"error":{"message":"0 e |
| `2026-10-25 03:24:27` | `editorial_scanner` | `FAIL` | 2 | OpenRouter Claude API returned HTTP 400: {"error":{"message":"cla |
| `2026-10-25 04:12:20` | `editorial_scanner` | `PASS` | 1 | Headlines: 0 |
| `2026-10-25 04:12:37` | `editorial_scanner` | `PASS` | 1 | Headlines: 6 |
| `2026-10-25 12:05:16` | `editorial_scanner` | `FAIL` | 1 | HTTP 429 Rate Limit |
| `2026-10-25 12:05:39` | `editorial_scanner` | `PASS` | 1 | Headlines: 0 |
| `2026-10-25 12:05:42` | `editorial_scanner` | `PASS` | 1 | Headlines: 6 |
| `2026-10-25 13:50:01` | `editorial_scanner` | `PASS` | 1 | Headlines: 0 |
| `2026-10-25 13:50:04` | `editorial_scanner` | `PASS` | 1 | Headlines: 6 |
| `2026-10-26 01:38:08` | `editorial_scanner` | `FAIL` | 1 | HTTP 429: Rate limit exceeded |
| `2026-10-26 01:38:09` | `editorial_scanner` | `FAIL` | 1 | HTTP 429: Rate limit exceeded |
| `2026-10-26 01:38:34` | `editorial_scanner` | `PASS` | 1 | Headlines: 0 |
| `2026-10-26 01:38:36` | `editorial_scanner` | `PASS` | 1 | Headlines: 6 |
| `2026-10-26 12:15:37` | `editorial_scanner` | `PASS` | 1 | Headlines: 0 |

## 3. Weekly Per-Model Success Rate

| AI Model | Provider | Invocations | Successes | Failures | Success Rate | Health Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `claude-3-5-haiku-20241022` | `unknown` | 2 | 2 | 0 | **100.0%** | 🟢 Stable |
| `deepseek/deepseek-v4-flash` | `openrouter` | 2 | 2 | 0 | **100.0%** | 🟢 Stable |
| `nvidia/nemotron-3-ultra-550b-a55b:free` | `openrouter` | 7 | 6 | 1 | **85.7%** | 🟡 Degraded |
| `poolside/laguna-s-2.1:free` | `openrouter` | 8 | 4 | 4 | **50.0%** | 🔴 High Failure |

## 4. Pull Request Review Queue

| PR # | Title | Branch | Author | Created |
| :--- | :--- | :--- | :--- | :--- |
| [#55](https://github.com/tinyshark1/thehinduclub-portal/pull/55) | Add AG order for 2026-10-29 to Claude notes | `claude/ag-order-2026-10-29` | @tinyshark1 | `2026-10-29` |
| [#54](https://github.com/tinyshark1/thehinduclub-portal/pull/54) | feat(theme): mobile responsiveness audit at 360px & 412px, bump version to 2.4.1 | `ag/mobile-responsive` | @tinyshark1 | `2026-10-29` |
| [#8](https://github.com/tinyshark1/thehinduclub-portal/pull/8) | feat(nav): 5-item desktop navigation and mobile bottom tab bar (UX-1a) | `ag/UX-1-editorial-first` | @tinyshark1 | `2026-10-24` |
| [#6](https://github.com/tinyshark1/thehinduclub-portal/pull/6) | docs: Update Claude notes with SEC-1 hardening and UX-1 plan | `claude/project-thread-alak84` | @tinyshark1 | `2026-10-24` |
| [#5](https://github.com/tinyshark1/thehinduclub-portal/pull/5) | docs: Add diagnostic site structure and UX review (Entry 3) | `claude/project-thread-mszih1` | @tinyshark1 | `2026-10-24` |
| [#4](https://github.com/tinyshark1/thehinduclub-portal/pull/4) | Fix hardcoded hostinger staging URL in automation scripts | `fix-hostinger-url-3250683821785145138` | @tinyshark1 | `2026-10-23` |
| [#3](https://github.com/tinyshark1/thehinduclub-portal/pull/3) | feat(community): move community posts to private CPT with moderation and session upvoting | `ag/p0-5a-community-cpt` | @tinyshark1 | `2026-10-18` |
| [#2](https://github.com/tinyshark1/thehinduclub-portal/pull/2) | fix(security): close sign-in bypass, download proxy and data leaks | `claude/project-thread-q4gmjo` | @tinyshark1 | `2026-10-18` |
