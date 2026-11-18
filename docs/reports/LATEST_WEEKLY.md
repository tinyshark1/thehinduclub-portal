# Weekly Operations Summary — 2026-W45 (11 Nov 2026 – 18 Nov 2026)
**Generated:** `2026-11-18 06:41:49 UTC+05:30` | **Cadence:** Weekly Scheduled Aggregation

## 1. Weekly Performance Scorecard

| Metric | Weekly Total | Benchmark / Target | Status |
| :--- | :--- | :--- | :--- |
| **Content Output** | 50 articles | >= 7 per week | 🟢 On Track |
| **Bot Reliability** | 94.3% pass rate | >= 90.0% | 🟢 Healthy |
| **Total Incidents** | 52 logged | <= 3 per week | ⚠️ Review Needed |
| **Backlogged PRs** | 16 open | <= 5 open | 🟡 Backlog Growing |

## 2. Bot Reliability & Execution Summary

- **Total Bot Executions in Window:** 87
- **Successful Executions:** 82
- **Failed / Retried Executions:** 5

### Recent Run Breakdown

| Timestamp | Bot | Status | Attempt | Details |
| :--- | :--- | :--- | :--- | :--- |
| `2026-11-11 18:23:58` | `editorial_analyzer` | `FAIL` | 1 | OpenRouter returned empty or whitespace output |
| `2026-11-11 18:24:57` | `editorial_analyzer` | `PASS` | 1 | n/a |
| `2026-11-11 18:26:16` | `daily_quiz` | `PASS` | 1 | n/a |
| `2026-11-11 18:27:12` | `pib_factsheet` | `PASS` | 1 | n/a |
| `2026-11-11 18:28:26` | `editorial_analyzer` | `PASS` | 1 | n/a |
| `2026-11-11 18:29:03` | `state_psc` | `PASS` | 1 | n/a |
| `2026-11-11 18:29:27` | `concept` | `PASS` | 1 | n/a |
| `2026-11-11 18:29:43` | `mains_q` | `PASS` | 1 | n/a |
| `2026-11-11 18:29:56` | `recap` | `FAIL` | 1 | HTTP 429: Rate limit exceeded |
| `2026-11-11 18:29:57` | `recap` | `FAIL` | 1 | OpenRouter returned HTTP 403: {"error":{"message":"thinkingmachin |
| `2026-11-11 18:31:51` | `recap` | `FAIL` | 1 | OpenRouter returned empty or whitespace output |
| `2026-11-11 18:32:18` | `recap` | `PASS` | 1 | n/a |
| `2026-11-12 09:32:07` | `what_to_read_poster` | `PASS` | 1 | n/a |
| `2026-11-12 09:32:34` | `editorial_scanner` | `PASS` | 1 | n/a |
| `2026-11-12 09:34:12` | `daily_poster` | `PASS` | 1 | n/a |

## 3. Weekly Per-Model Success Rate

| AI Model | Provider | Invocations | Successes | Failures | Success Rate | Health Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `baidu/ernie-5.5-flash-preview:free` | `openrouter` | 8 | 7 | 1 | **87.5%** | 🟡 Degraded |
| `inclusionai/ling-3.2-flash:free` | `openrouter` | 4 | 4 | 0 | **100.0%** | 🟢 Stable |
| `liquid/lfm-3-1.7b:free` | `openrouter` | 1 | 0 | 1 | **0.0%** | 🔴 High Failure |
| `nvidia/nemotron-3-ultra-550b-a55b:free` | `openrouter` | 72 | 70 | 2 | **97.2%** | 🟢 Stable |
| `recursive/flint-v1.0:free` | `openrouter` | 1 | 1 | 0 | **100.0%** | 🟢 Stable |
| `thinkingmachines/inkling-2-small:free` | `openrouter` | 1 | 0 | 1 | **0.0%** | 🔴 High Failure |

## 4. Pull Request Review Queue

| PR # | Title | Branch | Author | Created |
| :--- | :--- | :--- | :--- | :--- |
| [#102](https://github.com/tinyshark1/thehinduclub-portal/pull/102) | docs: AG order for SEO audit Now-fixes (Entry 28) | `claude/project-thread-iqbijg` | @tinyshark1 | `2026-11-10` |
| [#101](https://github.com/tinyshark1/thehinduclub-portal/pull/101) | Entry 28: content depth order (PYQ, mocks, steno, typing) | `claude/project-thread-qxwxn5` | @tinyshark1 | `2026-11-08` |
| [#93](https://github.com/tinyshark1/thehinduclub-portal/pull/93) | docs(ai): Entry 24 combined site fix order for AG | `claude/project-thread-9goswx` | @tinyshark1 | `2026-11-07` |
| [#91](https://github.com/tinyshark1/thehinduclub-portal/pull/91) | docs(ai): Entry 23 combined audit-fix order for AG | `claude/project-thread-2zc1zr` | @tinyshark1 | `2026-11-05` |
| [#87](https://github.com/tinyshark1/thehinduclub-portal/pull/87) | docs: Stitch editorial analysis and Antigravity order (Entry 21) | `claude/project-thread-c42s35` | @tinyshark1 | `2026-11-01` |
| [#86](https://github.com/tinyshark1/thehinduclub-portal/pull/86) | Stitch design brief for editorial page and post body | `claude/project-thread-yhvv22` | @tinyshark1 | `2026-11-01` |
| [#85](https://github.com/tinyshark1/thehinduclub-portal/pull/85) | Entry 22: Editorial Spacing, Paragraph Structure & Post HTML Repair Engine | `ag/e22-spacing` | @tinyshark1 | `2026-11-01` |
| [#78](https://github.com/tinyshark1/thehinduclub-portal/pull/78) | Entry 17 AG order: readable post layout | `claude/project-thread-37xojp` | @tinyshark1 | `2026-11-01` |
| [#74](https://github.com/tinyshark1/thehinduclub-portal/pull/74) | docs(ai): Entry 13b combined fix list for AG | `claude/project-thread-9ailhz` | @tinyshark1 | `2026-11-01` |
| [#71](https://github.com/tinyshark1/thehinduclub-portal/pull/71) | docs(ai): Entry 14 AG order for top-menu tool links | `claude/project-thread-3sekdx` | @tinyshark1 | `2026-11-01` |
| [#70](https://github.com/tinyshark1/thehinduclub-portal/pull/70) | Notes: Entry 13 go-live order for AG | `claude/project-thread-3awnfm` | @tinyshark1 | `2026-11-01` |
| [#68](https://github.com/tinyshark1/thehinduclub-portal/pull/68) | Entry 12b: combined follow-up for PR #67 review | `claude/project-thread-09mv47` | @tinyshark1 | `2026-10-31` |
| [#66](https://github.com/tinyshark1/thehinduclub-portal/pull/66) | Entry 12 AG order: fix scheduler model and lead_post errors | `claude/project-thread-svnxj2` | @tinyshark1 | `2026-10-31` |
| [#65](https://github.com/tinyshark1/thehinduclub-portal/pull/65) | docs: Entry 11 AG order for non-intrusive ads | `claude/project-thread-cduci7` | @tinyshark1 | `2026-10-31` |
| [#63](https://github.com/tinyshark1/thehinduclub-portal/pull/63) | Entry 10 order: post URLs under menu sections + daily automation | `claude/project-thread-4oppca` | @tinyshark1 | `2026-10-31` |
| [#61](https://github.com/tinyshark1/thehinduclub-portal/pull/61) | Notes: Entry 9 order for AG (steno upgrade) | `claude/project-thread-by3mov` | @tinyshark1 | `2026-10-31` |
