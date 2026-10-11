---
name: thehinduclub-autopost
description: >-
  Automated Daily Publishing Pipeline, Multi-Model AI Engine & WordPress Distribution Skill for The Hindu Club.
  Guides GitHub Actions orchestration, multi-provider API failovers (OpenRouter, DeepSeek, Gemini),
  REST API publishing, rate limit backoff, and Telegram channel distribution.
---

# The Hindu Club — Automated Daily Publishing & Pipeline Skill

This skill defines the autonomous pipeline architecture, execution triggers, error recovery protocols, and distribution mechanics for **The Hindu Club** (*thehindu.club*).

---

## 1. Publishing Pipeline Architecture

```
GitHub Actions Cron / Dispatch
        │
        ▼
   Pre-flight Validation (Secrets, Models, WP_URL)
        │
        ▼
   Multi-Model AI Engine (ai_client.py)
   ├── 1. OpenRouter (DeepSeek / Claude / Mini)
   ├── 2. Fallback: Google Gemini (gemini-3.8-flash)
   └── 3. Offline Curated Fallback (Zero Downtime)
        │
        ▼
   WordPress REST API Publisher (wp_publisher.py)
   ├── Basic Auth with WP Application Password
   ├── Category / Tag Auto-Resolution (/wp/v2/categories)
   └── Deduplication Check
        │
        ▼
   Telegram Community Broadcast (telegram_sharer.py)
   └── Instant Push to @thehindubackups
```

---

## 2. Multi-Model AI Failover Protocols

1. **OpenRouter Priority**:
   - If `OPENROUTER_API_KEY` is set, calls `https://openrouter.ai/api/v1/chat/completions`.
   - If response is `402 Payment Required` (account credit exhausted), automatically cascades to Google Gemini without throwing an exception.
2. **Google Gemini Protocol**:
   - Active Model: `gemini-3.8-flash` (note: `gemini-2.5-flash` and `gemini-1.5-flash` are deprecated).
   - Rate Limit Handling: Free tier limit is **5 requests/minute**.
   - If a `429 Quota Exceeded` or `ResourceExhausted` error occurs, pause for `10 seconds` and retry.
3. **Curated Fallback Standard**:
   - Every poster module (`daily_poster.py`, `editorial_analyzer.py`, `job_notification_poster.py`) maintains high-quality curated sample content.
   - If all remote API calls fail or time out, the script logs a warning, switches to the curated fallback, and completes publication. **No workflow job will ever crash with an unhandled exit code.**

---

## 3. Daily Publishing Schedule (IST)

| Time (IST) | Time (UTC) | Content Generated | Target Category |
| :--- | :--- | :--- | :--- |
| **07:00 AM** | 01:30 UTC | Daily Current Affairs Digest | `Daily Current Affairs` |
| **08:00 AM** | 02:30 UTC | The Hindu Editorial Analysis | `The Hindu Editorial Analysis` |
| **11:00 AM** | 05:30 UTC | Government Job Vacancy Radar | `Government Job Notifications` |

---

## 4. Manual Operations & Maintenance Commands

### Dispatching via Antigravity / Shell
To trigger or test workflows manually from the command line:

```bash
# Setup entire website (pages, legal docs, initial categories)
python scripts/trigger_workflow.py setup_site

# Clean legacy dummy posts and publish fresh master editorial
python scripts/trigger_workflow.py clean_and_refresh

# Publish single post types
python scripts/trigger_workflow.py current_affairs
python scripts/trigger_workflow.py editorial
python scripts/trigger_workflow.py jobs
```

### Checking Run Telemetry
```bash
python scripts/check_site_run.py
```
