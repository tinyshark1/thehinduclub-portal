# Weekly Operations Summary — 2026-W41 (18 Oct 2026 – 25 Oct 2026)
**Generated:** `2026-10-25 04:13:26 UTC+05:30` | **Cadence:** Weekly Scheduled Aggregation

## 1. Weekly Performance Scorecard

| Metric | Weekly Total | Benchmark / Target | Status |
| :--- | :--- | :--- | :--- |
| **Content Output** | 2 articles | >= 7 per week | 🟡 Below Target |
| **Bot Reliability** | 40.0% pass rate | >= 90.0% | 🔴 Degraded |
| **Total Incidents** | 3 logged | <= 3 per week | 🟢 Nominal |
| **Backlogged PRs** | 2 open | <= 5 open | 🟢 Clean |

## 2. Bot Reliability & Execution Summary

- **Total Bot Executions in Window:** 5
- **Successful Executions:** 2
- **Failed / Retried Executions:** 3

### Recent Run Breakdown

| Timestamp | Bot | Status | Attempt | Details |
| :--- | :--- | :--- | :--- | :--- |
| `2026-10-25 02:22:30` | `editorial_scanner` | `FAIL` | 2 | OpenRouter Claude API returned HTTP 404: {"error":{"message":"ant |
| `2026-10-25 02:25:31` | `editorial_scanner` | `FAIL` | 2 | OpenRouter Claude API returned HTTP 404: {"error":{"message":"0 e |
| `2026-10-25 03:24:27` | `editorial_scanner` | `FAIL` | 2 | OpenRouter Claude API returned HTTP 400: {"error":{"message":"cla |
| `2026-10-25 04:12:20` | `editorial_scanner` | `PASS` | 1 | Headlines: 0 |
| `2026-10-25 04:12:37` | `editorial_scanner` | `PASS` | 1 | Headlines: 6 |

## 3. Weekly Per-Model Success Rate

| AI Model | Provider | Invocations | Successes | Failures | Success Rate | Health Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `poolside/laguna-s-2.1:free` | `openrouter` | 2 | 2 | 0 | **100.0%** | 🟢 Stable |

## 4. Pull Request Review Queue

| PR # | Title | Branch | Author | Created |
| :--- | :--- | :--- | :--- | :--- |
| [#8](https://github.com/tinyshark1/thehinduclub-portal/pull/8) | feat(nav): 5-item desktop navigation and mobile bottom tab bar (UX-1a) | `ag/UX-1-editorial-first` | @rajkverma | `2026-10-24` |
| [#6](https://github.com/tinyshark1/thehinduclub-portal/pull/6) | docs: Update Claude notes with SEC-1 hardening and UX-1 plan | `claude/project-thread-alak84` | @claude-bot | `2026-10-24` |
