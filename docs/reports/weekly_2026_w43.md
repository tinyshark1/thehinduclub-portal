# Weekly Operations Summary — 2026-W42 (24 Oct 2026 – 31 Oct 2026)
**Generated:** `2026-10-31 04:06:03 UTC+05:30` | **Cadence:** Weekly Scheduled Aggregation

## 1. Weekly Performance Scorecard

| Metric | Weekly Total | Benchmark / Target | Status |
| :--- | :--- | :--- | :--- |
| **Content Output** | 10 articles | >= 7 per week | 🟢 On Track |
| **Bot Reliability** | 66.7% pass rate | >= 90.0% | 🟢 Healthy |
| **Total Incidents** | 3 logged | <= 3 per week | 🟢 Nominal |
| **Backlogged PRs** | 1 open | <= 5 open | 🟢 Clean |

## 2. Bot Reliability & Execution Summary

- **Total Bot Executions in Window:** 24
- **Successful Executions:** 16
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
| `poolside/laguna-s-2.1:free` | `openrouter` | 10 | 6 | 4 | **60.0%** | 🟡 Degraded |

## 4. Pull Request Review Queue

| PR # | Title | Branch | Author | Created |
| :--- | :--- | :--- | :--- | :--- |
| [#55](https://github.com/tinyshark1/thehinduclub-portal/pull/55) | Add AG order for 2026-10-29 to Claude notes | `claude/ag-order-2026-10-29` | @tinyshark1 | `2026-10-29` |
