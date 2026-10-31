# Weekly Operations Summary — 2026-W42 (25 Oct 2026 – 01 Nov 2026)
**Generated:** `2026-11-01 03:18:06 UTC+05:30` | **Cadence:** Weekly Scheduled Aggregation

## 1. Weekly Performance Scorecard

| Metric | Weekly Total | Benchmark / Target | Status |
| :--- | :--- | :--- | :--- |
| **Content Output** | 15 articles | >= 7 per week | 🟢 On Track |
| **Bot Reliability** | 75.0% pass rate | >= 90.0% | 🟢 Healthy |
| **Total Incidents** | 1 logged | <= 3 per week | 🟢 Nominal |
| **Backlogged PRs** | 7 open | <= 5 open | 🟡 Backlog Growing |

## 2. Bot Reliability & Execution Summary

- **Total Bot Executions in Window:** 24
- **Successful Executions:** 18
- **Failed / Retried Executions:** 6

### Recent Run Breakdown

| Timestamp | Bot | Status | Attempt | Details |
| :--- | :--- | :--- | :--- | :--- |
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
| `2026-10-27 12:08:58` | `editorial_scanner` | `PASS` | 1 | Headlines: 0 |
| `2026-10-28 12:41:15` | `editorial_scanner` | `FAIL` | 1 | HTTP 429: Rate limit exceeded |

## 3. Weekly Per-Model Success Rate

| AI Model | Provider | Invocations | Successes | Failures | Success Rate | Health Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `claude-3-5-haiku-20241022` | `unknown` | 2 | 2 | 0 | **100.0%** | 🟢 Stable |
| `deepseek/deepseek-v4-flash` | `openrouter` | 2 | 2 | 0 | **100.0%** | 🟢 Stable |
| `nvidia/nemotron-3-ultra-550b-a55b:free` | `openrouter` | 7 | 6 | 1 | **85.7%** | 🟡 Degraded |
| `poolside/laguna-s-2.1:free` | `openrouter` | 12 | 8 | 4 | **66.7%** | 🟡 Degraded |

## 4. Pull Request Review Queue

| PR # | Title | Branch | Author | Created |
| :--- | :--- | :--- | :--- | :--- |
| [#68](https://github.com/tinyshark1/thehinduclub-portal/pull/68) | Entry 12b: combined follow-up for PR #67 review | `claude/project-thread-09mv47` | @tinyshark1 | `2026-10-31` |
| [#67](https://github.com/tinyshark1/thehinduclub-portal/pull/67) | Entry 12: fix 15-slot scheduler live-run failures (models, lead_post, feed fallbacks) | `ag/e12-scheduler-fixes` | @tinyshark1 | `2026-10-31` |
| [#66](https://github.com/tinyshark1/thehinduclub-portal/pull/66) | Entry 12 AG order: fix scheduler model and lead_post errors | `claude/project-thread-svnxj2` | @tinyshark1 | `2026-10-31` |
| [#65](https://github.com/tinyshark1/thehinduclub-portal/pull/65) | docs: Entry 11 AG order for non-intrusive ads | `claude/project-thread-cduci7` | @tinyshark1 | `2026-10-31` |
| [#63](https://github.com/tinyshark1/thehinduclub-portal/pull/63) | Entry 10 order: post URLs under menu sections + daily automation | `claude/project-thread-4oppca` | @tinyshark1 | `2026-10-31` |
| [#62](https://github.com/tinyshark1/thehinduclub-portal/pull/62) | Entry 9: steno upgrade (S1-S6) | `ag/e9-steno` | @tinyshark1 | `2026-10-31` |
| [#61](https://github.com/tinyshark1/thehinduclub-portal/pull/61) | Notes: Entry 9 order for AG (steno upgrade) | `claude/project-thread-by3mov` | @tinyshark1 | `2026-10-31` |
