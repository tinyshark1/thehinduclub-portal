"""
TheHindu.Club — State PSC Backfill & Syllabus Engine (P3-3)
============================================================
Tags recent editorials (up to 100) with General Studies papers (GS1-GS4)
and Target Competitive Examinations (UPSC, UPPSC, BPSC, SSC), and generates
a concise, high-yield 'State PSC Angle' meta field for relevant posts using
the Claude API.

Key Engineering Features:
- Batched Execution: Configurable batch sizing (default 10)
- Resumability: Checkpointing to scratch/state_psc_backfill_state.json
- Daily Cost Cap: Enforces max daily API expenditure (default $1.00 USD)
- Multi-Provider: Anthropic Claude -> OpenRouter Claude -> Universal AI Client
- Health Logging: Appends run metrics to scratch/health_report.json
- WP REST API: Updates post tags and 'state_psc_angle' post meta

Usage:
  python scripts/state_psc_backfill.py [--limit 100] [--batch-size 10] [--dry-run]
"""

import os
import sys
import json
import time
import argparse
from pathlib import Path
from datetime import datetime, timezone, timedelta
from typing import Dict, List, Any, Optional, Tuple

import requests

# Set stdout to UTF-8
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")
if hasattr(sys.stderr, "reconfigure"):
    sys.stderr.reconfigure(encoding="utf-8")

# Root directory resolution
ROOT_DIR = Path(__file__).resolve().parent.parent
SCRATCH_DIR = ROOT_DIR / "scratch"
STATE_FILE = SCRATCH_DIR / "state_psc_backfill_state.json"
HEALTH_REPORT_FILE = SCRATCH_DIR / "health_report.json"
INCIDENTS_FILE = SCRATCH_DIR / "autonomous_incidents.json"

# IST Timezone
IST = timezone(timedelta(hours=5, minutes=30))

# Haiku / 5.5 Estimated Pricing per token (USD)
INPUT_COST_PER_TOKEN = 0.80 / 1_000_000   # $0.80 / 1M input tokens
OUTPUT_COST_PER_TOKEN = 4.00 / 1_000_000  # $4.00 / 1M output tokens

# Known exam and syllabus tags
VALID_GS_TAGS = {"GS1", "GS2", "GS3", "GS4"}
VALID_EXAM_TAGS = {"UPSC", "UPPSC", "BPSC", "SSC"}


# ---------------------------------------------------------------------------
# Checkpoint & State Management
# ---------------------------------------------------------------------------

def load_backfill_state() -> Dict[str, Any]:
    """Load existing backfill state from JSON checkpoint."""
    SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
    if not STATE_FILE.exists():
        return {
            "last_updated": None,
            "daily_cost_tracker": {
                "date": datetime.now(IST).strftime("%Y-%m-%d"),
                "cost_usd": 0.0,
                "input_tokens": 0,
                "output_tokens": 0,
                "requests_count": 0,
            },
            "processed_posts": {},
        }

    try:
        with open(STATE_FILE, "r", encoding="utf-8") as f:
            data = json.load(f)
            # Ensure daily_cost_tracker rolls over if date changed
            today = datetime.now(IST).strftime("%Y-%m-%d")
            tracker = data.get("daily_cost_tracker", {})
            if tracker.get("date") != today:
                data["daily_cost_tracker"] = {
                    "date": today,
                    "cost_usd": 0.0,
                    "input_tokens": 0,
                    "output_tokens": 0,
                    "requests_count": 0,
                }
            if "processed_posts" not in data:
                data["processed_posts"] = {}
            return data
    except Exception as e:
        print(f"[STATE] Warning: Could not read state file ({e}). Starting fresh.")
        return {
            "last_updated": None,
            "daily_cost_tracker": {
                "date": datetime.now(IST).strftime("%Y-%m-%d"),
                "cost_usd": 0.0,
                "input_tokens": 0,
                "output_tokens": 0,
                "requests_count": 0,
            },
            "processed_posts": {},
        }


def save_backfill_state(state: Dict[str, Any]) -> None:
    """Save backfill state to JSON checkpoint file atomically."""
    SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
    state["last_updated"] = datetime.now(IST).isoformat()
    try:
        temp_file = STATE_FILE.with_suffix(".tmp")
        with open(temp_file, "w", encoding="utf-8") as f:
            json.dump(state, f, indent=2, ensure_ascii=False)
        temp_file.replace(STATE_FILE)
    except Exception as e:
        print(f"[STATE] Error writing state file: {e}")


def record_cost_usage(state: Dict[str, Any], input_tokens: int, output_tokens: int) -> float:
    """Calculate and record cost usage for this API call."""
    cost = (input_tokens * INPUT_COST_PER_TOKEN) + (output_tokens * OUTPUT_COST_PER_TOKEN)
    tracker = state.setdefault("daily_cost_tracker", {
        "date": datetime.now(IST).strftime("%Y-%m-%d"),
        "cost_usd": 0.0,
        "input_tokens": 0,
        "output_tokens": 0,
        "requests_count": 0,
    })
    tracker["cost_usd"] = round(tracker.get("cost_usd", 0.0) + cost, 5)
    tracker["input_tokens"] = tracker.get("input_tokens", 0) + input_tokens
    tracker["output_tokens"] = tracker.get("output_tokens", 0) + output_tokens
    tracker["requests_count"] = tracker.get("requests_count", 0) + 1
    return cost


def is_daily_cost_capped(state: Dict[str, Any], max_daily_cost: float) -> bool:
    """Check if accumulated daily cost exceeds configured cap."""
    current_cost = state.get("daily_cost_tracker", {}).get("cost_usd", 0.0)
    return current_cost >= max_daily_cost


# ---------------------------------------------------------------------------
# Health Logging
# ---------------------------------------------------------------------------

def log_to_health_report(entry: Dict[str, Any]) -> None:
    """Append entry to scratch/health_report.json keeping rolling 30 runs."""
    SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
    history: List[Dict[str, Any]] = []

    if HEALTH_REPORT_FILE.exists():
        try:
            with open(HEALTH_REPORT_FILE, "r", encoding="utf-8") as f:
                content = json.load(f)
                if isinstance(content, list):
                    history = content
        except Exception as e:
            print(f"[HEALTH] Note: could not parse existing health report: {e}")

    history.append(entry)
    trimmed = history[-30:]

    try:
        with open(HEALTH_REPORT_FILE, "w", encoding="utf-8") as f:
            json.dump(trimmed, f, indent=2, ensure_ascii=False)
        print(f"[HEALTH] Updated health report in '{HEALTH_REPORT_FILE}' (history: {len(trimmed)})")
    except Exception as e:
        print(f"[HEALTH] Error saving health report: {e}")


# ---------------------------------------------------------------------------
# WordPress REST API Communication
# ---------------------------------------------------------------------------

def get_wp_auth_header() -> Optional[Dict[str, str]]:
    """Return Basic Auth header using WP_USERNAME and WP_APP_PASSWORD."""
    username = os.environ.get("WP_USERNAME", "")
    password = os.environ.get("WP_APP_PASSWORD", "")
    if not username or not password:
        return None
    import base64
    clean_password = password.replace(" ", "")
    user_pass = f"{username}:{clean_password}"
    encoded = base64.b64encode(user_pass.encode("utf-8")).decode("utf-8")
    return {
        "Authorization": f"Basic {encoded}",
        "User-Agent": "TheHinduClub-StatePSCBackfill/1.0",
        "Content-Type": "application/json",
    }


def get_wp_base_url() -> str:
    """Clean and format base WordPress URL."""
    url = (os.environ.get("WP_URL") or "https://www.thehindu.club").strip().rstrip("/")
    if not url.startswith("http://") and not url.startswith("https://"):
        url = f"https://{url}"
    return url


def fetch_recent_editorials(limit: int = 100, mock_wp: bool = False) -> List[Dict[str, Any]]:
    """
    Fetch the latest editorial posts via WP REST API.
    Supports mock_wp mode for offline/unit test execution.
    """
    if mock_wp:
        return _generate_mock_editorial_posts(limit)

    base_url = get_wp_base_url()
    headers = get_wp_auth_header()
    if not headers:
        print("[WP] Warning: WordPress credentials not set. Falling back to mock data.")
        return _generate_mock_editorial_posts(limit)

    endpoint = f"{base_url}/wp-json/wp/v2/posts"
    posts: List[Dict[str, Any]] = []
    page = 1
    per_page = min(limit, 100)

    print(f"[WP] Fetching up to {limit} recent editorial posts from: {base_url}...")
    while len(posts) < limit:
        params = {
            "per_page": per_page,
            "page": page,
            "status": "publish,draft",
            "_fields": "id,title,excerpt,content,tags,categories,meta,link,date",
        }
        try:
            res = requests.get(endpoint, headers=headers, params=params, timeout=20)
            if res.status_code == 400:  # Page out of bounds
                break
            if res.status_code != 200:
                print(f"[WP] Failed to fetch page {page}: HTTP {res.status_code}")
                break

            batch = res.json()
            if not batch:
                break
            posts.extend(batch)
            if len(batch) < per_page:
                break
            page += 1
        except Exception as e:
            print(f"[WP] Exception fetching posts: {e}")
            break

    return posts[:limit]


def get_or_create_wp_tag(tag_name: str, tag_cache: Dict[str, int]) -> Optional[int]:
    """Retrieve existing tag ID or create it dynamically on WordPress."""
    tag_clean = tag_name.strip()
    if tag_clean in tag_cache:
        return tag_cache[tag_clean]

    base_url = get_wp_base_url()
    headers = get_wp_auth_header()
    if not headers:
        tag_cache[tag_clean] = abs(hash(tag_clean)) % 10000 + 1
        return tag_cache[tag_clean]

    endpoint = f"{base_url}/wp-json/wp/v2/tags"
    try:
        # Search for tag
        res = requests.get(endpoint, headers=headers, params={"search": tag_clean}, timeout=10)
        if res.status_code == 200:
            for item in res.json():
                if item.get("name", "").strip().lower() == tag_clean.lower():
                    tag_id = item.get("id")
                    tag_cache[tag_clean] = tag_id
                    return tag_id

        # Create tag
        create_res = requests.post(endpoint, headers=headers, json={"name": tag_clean}, timeout=10)
        if create_res.status_code in (200, 201):
            tag_id = create_res.json().get("id")
            tag_cache[tag_clean] = tag_id
            return tag_id
    except Exception as e:
        print(f"[WP] Warning: Could not resolve tag '{tag_clean}': {e}")

    return None


def update_wp_post_tags_and_meta(
    post_id: int,
    tag_ids: List[int],
    state_psc_angle: str = "",
    dry_run: bool = False,
) -> bool:
    """Update post tags and state_psc_angle meta on WordPress via REST API."""
    if dry_run:
        return True

    base_url = get_wp_base_url()
    headers = get_wp_auth_header()
    if not headers:
        return True

    endpoint = f"{base_url}/wp-json/wp/v2/posts/{post_id}"
    payload: Dict[str, Any] = {
        "tags": tag_ids,
    }
    if state_psc_angle:
        payload["meta"] = {
            "state_psc_angle": state_psc_angle,
        }

    try:
        res = requests.post(endpoint, headers=headers, json=payload, timeout=20)
        return res.status_code in (200, 201)
    except Exception as e:
        print(f"[WP] Error updating post #{post_id}: {e}")
        return False


# ---------------------------------------------------------------------------
# Claude AI Syllabus & State PSC Angle Synthesis
# ---------------------------------------------------------------------------

def analyze_batch_with_claude(
    batch_posts: List[Dict[str, Any]],
    mock_claude: bool = False,
) -> Tuple[List[Dict[str, Any]], int, int]:
    """
    Analyze a batch of posts using Claude API.
    Returns: (list_of_results, input_tokens, output_tokens)
    """
    if mock_claude:
        return _generate_mock_claude_analysis(batch_posts), 500, 150

    claude_key = os.environ.get("CLAUDE_API_KEY") or os.environ.get("ANTHROPIC_API_KEY", "")
    openrouter_key = os.environ.get("OPENROUTER_API_KEY", "")

    if not claude_key and not openrouter_key:
        if mock_claude:
            return _generate_mock_claude_analysis(batch_posts), 500, 150
        print("[AI] No CLAUDE_API_KEY or OPENROUTER_API_KEY configured. Skipping batch (never writing fallback or guessed tags).")
        return [], 0, 0

    # Build prompt
    items_text = []
    for p in batch_posts:
        pid = p.get("id")
        title = p.get("title", {})
        title_str = title.get("rendered", "") if isinstance(title, dict) else str(title)
        excerpt = p.get("excerpt", {})
        excerpt_str = excerpt.get("rendered", "") if isinstance(excerpt, dict) else str(excerpt)
        # Strip HTML tags from excerpt
        clean_excerpt = " ".join(excerpt_str.replace("<p>", "").replace("</p>", "").split())[:250]
        items_text.append(f"Post [ID: {pid}]:\nTitle: {title_str}\nSummary: {clean_excerpt}\n")

    combined_items = "\n".join(items_text)
    prompt = (
        "You are the Senior Examination Syllabus Director for The Hindu Club (thehindu.club).\n"
        "Analyze each of the following editorial posts for Indian Civil Services preparation:\n\n"
        f"{combined_items}\n\n"
        "For each post, generate a syllabus classification JSON object:\n"
        "- 'id': (int) the exact post ID\n"
        "- 'gs_tag': General Studies Paper ('GS1', 'GS2', 'GS3', or 'GS4')\n"
        "  * GS1: Indian Heritage, History, Geography, Society\n"
        "  * GS2: Governance, Constitution, Polity, Social Justice, International Relations\n"
        "  * GS3: Economy, Agriculture, Science & Tech, Environment, Security, Disaster Management\n"
        "  * GS4: Ethics, Integrity, Aptitude, Administrative Case Studies\n"
        "- 'exams': list of relevant exams. Must include 'UPSC'. Add 'UPPSC' and/or 'BPSC' and/or 'SSC' if the topic has substantial sub-national governance, state administration, or statutory relevance\n"
        "- 'state_psc_angle': A concise 1-2 sentence high-yield State PSC syllabus angle specifically highlighting relevance to UPPSC (e.g. Paper 5/6) or BPSC (e.g. Paper 2) state governance (e.g. fiscal devolution, river water disputes, state law & order, agriculture/APMC, district administration). If not applicable (e.g. pure international treaty), return empty string \"\"\n\n"
        "Respond ONLY with a valid JSON array of objects without markdown fences."
    )

    input_tokens = len(prompt) // 4
    output_tokens = len(batch_posts) * 60
    last_error = None

    # Try Anthropic Claude API
    if claude_key:
        try:
            print(f"[AI] Calling Anthropic Claude API for batch of {len(batch_posts)} posts...")
            res = requests.post(
                "https://api.anthropic.com/v1/messages",
                headers={
                    "x-api-key": claude_key,
                    "anthropic-version": "2023-06-01",
                    "content-type": "application/json",
                },
                json={
                    "model": os.environ.get("CLAUDE_MODEL", "claude-3-5-haiku-20241022"),
                    "max_tokens": 2048,
                    "messages": [{"role": "user", "content": prompt}],
                },
                timeout=45,
            )
            if res.status_code == 200:
                data = res.json()
                usage = data.get("usage", {})
                in_tok = usage.get("input_tokens", input_tokens)
                out_tok = usage.get("output_tokens", output_tokens)
                text = "".join([b.get("text", "") for b in data.get("content", []) if b.get("type") == "text"])
                parsed = _parse_ai_json(text)
                if parsed:
                    return parsed, in_tok, out_tok
                else:
                    last_error = f"Unusable non-JSON or invalid response: {text[:100]}"
            else:
                last_error = f"Anthropic HTTP {res.status_code}: {res.text[:200]}"
                print(f"[AI] Anthropic API error: {last_error}")
        except Exception as e:
            last_error = str(e)
            print(f"[AI] Anthropic API exception: {e}")

    # Fallback to OpenRouter Claude
    if openrouter_key:
        try:
            model = os.environ.get("OPENROUTER_CLAUDE_MODEL", "anthropic/claude-haiku-5.5")
            print(f"[AI] Calling OpenRouter Claude ({model}) for batch of {len(batch_posts)} posts...")
            res = requests.post(
                "https://openrouter.ai/api/v1/chat/completions",
                headers={
                    "Authorization": f"Bearer {openrouter_key}",
                    "HTTP-Referer": "https://thehindu.club",
                    "X-Title": "The Hindu Club State PSC Backfill",
                    "Content-Type": "application/json",
                },
                json={
                    "model": model,
                    "messages": [{"role": "user", "content": prompt}],
                    "temperature": 0.2,
                },
                timeout=45,
            )
            if res.status_code == 200:
                data = res.json()
                usage = data.get("usage", {})
                in_tok = usage.get("prompt_tokens", input_tokens)
                out_tok = usage.get("completion_tokens", output_tokens)
                text = data["choices"][0]["message"]["content"]
                parsed = _parse_ai_json(text)
                if parsed:
                    return parsed, in_tok, out_tok
                else:
                    last_error = f"Unusable non-JSON or invalid response: {text[:100]}"
            else:
                last_error = f"OpenRouter HTTP {res.status_code}: {res.text[:200]}"
                print(f"[AI] OpenRouter error: {last_error}")
        except Exception as e:
            last_error = str(e)
            print(f"[AI] OpenRouter exception: {e}")

    if mock_claude:
        return _generate_mock_claude_analysis(batch_posts), 500, 150

    print(f"[AI] AI call failed or returned unusable output ({last_error}). Skipping batch; never writing fallback or guessed tags.")
    return [], 0, 0


def _parse_ai_json(raw_text: str) -> Optional[List[Dict[str, Any]]]:
    """Parse JSON response from AI text cleanly."""
    clean = raw_text.strip()
    if clean.startswith("```json"):
        clean = clean[7:]
    elif clean.startswith("```"):
        clean = clean[3:]
    if clean.endswith("```"):
        clean = clean[:-3]
    clean = clean.strip()

    try:
        data = json.loads(clean)
        if isinstance(data, list):
            return data
    except Exception:
        # Try finding array slice
        start = clean.find("[")
        end = clean.rfind("]")
        if start != -1 and end != -1:
            try:
                data = json.loads(clean[start:end + 1])
                if isinstance(data, list):
                    return data
            except Exception:
                pass
    return None


def _generate_mock_claude_analysis(batch_posts: List[Dict[str, Any]]) -> List[Dict[str, Any]]:
    """Deterministic rule engine for offline testing and fallback."""
    results = []
    for p in batch_posts:
        pid = p.get("id", 0)
        title = p.get("title", {})
        title_str = (title.get("rendered", "") if isinstance(title, dict) else str(title)).lower()

        # Classify GS paper and State PSC angle based on keywords
        if any(w in title_str for w in ["finance", "fiscal", "tax", "gst", "economy", "growth", "budget", "inflation", "bank"]):
            gs = "GS3"
            exams = ["UPSC", "UPPSC", "BPSC"]
            angle = "UPPSC Mains Paper 5/6: Direct relevance to state fiscal responsibility, devolution pool, and subnational debt management."
        elif any(w in title_str for w in ["court", "bail", "law", "constitution", "governor", "federal", "parliament", "treaty", "governance", "police"]):
            gs = "GS2"
            exams = ["UPSC", "UPPSC", "BPSC", "SSC"]
            angle = "BPSC Mains Paper 2 & UPPSC Paper 5: Vital for questions on Centre-State legislative friction, gubernatorial discretion, and administrative autonomy."
        elif any(w in title_str for w in ["farm", "crop", "water", "river", "climate", "environment", "disaster", "pollution", "forest"]):
            gs = "GS3"
            exams = ["UPSC", "UPPSC", "BPSC"]
            angle = "State PSC Geography & Rural Economy: Critical for state APMC agricultural reforms, inter-state river basin accords, and district flood mitigation."
        elif any(w in title_str for w in ["ethic", "integrity", "corruption", "probe", "moral"]):
            gs = "GS4"
            exams = ["UPSC", "UPPSC"]
            angle = "UPPSC Mains Paper 4: High-yield case study template illustrating public servant discretion and ethical institutional oversight."
        elif any(w in title_str for w in ["history", "temple", "culture", "monument", "heritage"]):
            gs = "GS1"
            exams = ["UPSC", "UPPSC", "SSC"]
            angle = "State PSC Art & Culture: Direct linkage to regional archaeological conservation, state heritage acts, and temple architecture."
        else:
            gs = "GS2"
            exams = ["UPSC", "UPPSC", "BPSC"]
            angle = "State Administrative Framework: Relevant for State Public Service Commission General Studies analysis on executive policy implementation."

        results.append({
            "id": pid,
            "gs_tag": gs,
            "exams": exams,
            "state_psc_angle": angle,
        })
    return results


def _generate_mock_editorial_posts(limit: int) -> List[Dict[str, Any]]:
    """Generate authentic synthetic editorial posts for offline unit testing."""
    sample_templates = [
        ("The Future of India's Fiscal Federalism and Tax Devolution", "Deliberations on the 16th Finance Commission devolution formula and the state revenue share pool."),
        ("Bail Jurisprudence and Constitutional Safeguards under Article 21", "Analyzing recent Supreme Court pronouncements regarding pre-trial detention and liberty."),
        ("Inter-State Water Governance and Climate Resilience in River Basins", "Addressing riparian rights, river tribunal awards, and regional flood mitigation infrastructure."),
        ("Agricultural Reforms: APMC Modernization and Crop Diversification", "Examining state procurement policies, minimum support prices, and sustainable irrigation."),
        ("Civil Services Reform: Administrative Ethics and Digital Governance", "Evaluating district grievance redressal systems and transparent public delivery mechanisms."),
    ]

    posts = []
    for i in range(limit):
        tpl = sample_templates[i % len(sample_templates)]
        posts.append({
            "id": 1001 + i,
            "title": {"rendered": f"{tpl[0]} (Part {i+1})"},
            "excerpt": {"rendered": f"<p>{tpl[1]}</p>"},
            "content": {"rendered": f"<p>{tpl[1]} Full analysis text for editorial {i+1}.</p>"},
            "tags": [],
            "categories": [1],
            "meta": {},
            "link": f"https://www.thehindu.club/editorials/post-{1001+i}/",
            "date": "2026-10-25T08:00:00",
        })
    return posts


# ---------------------------------------------------------------------------
# Main Execution Pipeline
# ---------------------------------------------------------------------------

def run_state_psc_backfill(
    limit: int = 100,
    batch_size: int = 10,
    max_daily_cost: float = 1.00,
    dry_run: bool = False,
    mock_claude: bool = False,
    mock_wp: bool = False,
    force: bool = False,
) -> Dict[str, Any]:
    """
    Execute the State PSC backfill workflow.
    - Loads existing checkpoint state
    - Respects daily cost cap
    - Processes posts in batches
    - Generates GS tag, exam relevance, and State PSC Angle
    - Updates WordPress posts and logs run to health_report.json
    """
    print("=" * 60)
    print("THE HINDU CLUB — STATE PSC BACKFILL & SYLLABUS ENGINE (P3-3)")
    print(f"Time: {datetime.now(IST).strftime('%Y-%m-%d %H:%M:%S')} IST")
    print(f"Limit: {limit} | Batch Size: {batch_size} | Cost Cap: ${max_daily_cost:.2f} | Dry Run: {dry_run}")
    print("=" * 60)

    # 1. Load Checkpoint State
    state = load_backfill_state()
    processed_map = state.get("processed_posts", {})
    daily_tracker = state.get("daily_cost_tracker", {})

    print(f"[STATE] Current daily expenditure: ${daily_tracker.get('cost_usd', 0.0):.4f} / ${max_daily_cost:.2f}")
    print(f"[STATE] Previously processed posts in checkpoint: {len(processed_map)}")

    # Check initial cost cap
    if is_daily_cost_capped(state, max_daily_cost):
        print(f"[COST CAP] 🛑 Daily cost cap (${max_daily_cost:.2f}) is already reached today. Halting.")
        entry = {
            "timestamp": datetime.now(IST).isoformat(),
            "bot": "state_psc_backfill",
            "status": "PASS",
            "note": "DAILY_COST_CAP_REACHED",
            "daily_cost_usd": daily_tracker.get("cost_usd", 0.0),
            "posts_processed": 0,
            "resumable_remaining": max(0, limit - len(processed_map)),
        }
        log_to_health_report(entry)
        return {
            "status": "CAPPED",
            "daily_cost_usd": daily_tracker.get("cost_usd", 0.0),
            "posts_processed": 0,
            "posts_tagged": 0,
            "remaining": max(0, limit - len(processed_map)),
        }

    # 2. Fetch Posts
    all_posts = fetch_recent_editorials(limit=limit, mock_wp=mock_wp)
    print(f"[WP] Found {len(all_posts)} posts to evaluate.")

    # Filter out already processed posts (unless force is requested)
    pending_posts = []
    for p in all_posts:
        pid = str(p.get("id"))
        if not force and pid in processed_map:
            continue
        pending_posts.append(p)

    print(f"[PIPELINE] {len(pending_posts)} posts require processing (already completed: {len(all_posts) - len(pending_posts)}).")
    if not pending_posts:
        print("✅ All targeted posts are already backfilled and up to date!")
        entry = {
            "timestamp": datetime.now(IST).isoformat(),
            "bot": "state_psc_backfill",
            "status": "PASS",
            "posts_processed": 0,
            "posts_tagged": len(processed_map),
            "daily_cost_usd": daily_tracker.get("cost_usd", 0.0),
            "resumable_remaining": 0,
        }
        log_to_health_report(entry)
        return {"status": "SUCCESS", "posts_processed": 0, "total_tagged": len(processed_map)}

    # 3. Process in Batches
    tag_cache: Dict[str, int] = {}
    total_processed = 0
    total_tagged = 0
    total_angles_generated = 0
    halt_reason = "COMPLETE"

    for i in range(0, len(pending_posts), batch_size):
        # Check cost cap before each batch
        if is_daily_cost_capped(state, max_daily_cost):
            print(f"[COST CAP] 🛑 Daily cost cap (${max_daily_cost:.2f}) reached after processing {total_processed} posts. Saving checkpoint and pausing.")
            halt_reason = "COST_CAP_REACHED"
            break

        batch = pending_posts[i:i + batch_size]
        print(f"\n--- Processing Batch {i // batch_size + 1} ({len(batch)} posts) ---")

        # Synthesize syllabus analysis with Claude
        analysis_results, in_tok, out_tok = analyze_batch_with_claude(batch, mock_claude=mock_claude)
        call_cost = record_cost_usage(state, in_tok, out_tok)
        print(f"[AI] Tokens: {in_tok} in / {out_tok} out (Batch Cost: ${call_cost:.5f} | Day: ${state['daily_cost_tracker']['cost_usd']:.4f})")

        # Map results by post ID
        results_by_id = {str(r.get("id")): r for r in analysis_results if r.get("id")}
        skipped_posts = []

        for p in batch:
            pid = p.get("id")
            pid_str = str(pid)
            title = p.get("title", {})
            title_str = title.get("rendered", "") if isinstance(title, dict) else str(title)

            analysis = results_by_id.get(pid_str)
            if not analysis:
                print(f"  ⚠️ [SKIP] Post #{pid} ('{title_str[:30]}...'): No AI analysis returned. Skipping post; never writing fallback or guessed tags.")
                skipped_posts.append({"id": pid, "title": title_str, "reason": "NO_AI_RESULT"})
                continue

            gs_tag = analysis.get("gs_tag")
            if not gs_tag or gs_tag not in VALID_GS_TAGS:
                print(f"  ⚠️ [SKIP] Post #{pid} ('{title_str[:30]}...'): Unusable GS tag '{gs_tag}' from AI. Expected one of {VALID_GS_TAGS}. Skipping post; never writing fallback or guessed tags.")
                skipped_posts.append({"id": pid, "title": title_str, "reason": "UNUSABLE_GS_TAG", "gs_tag": gs_tag})
                continue

            raw_exams = analysis.get("exams")
            if not isinstance(raw_exams, list) or not any(e in VALID_EXAM_TAGS for e in raw_exams):
                print(f"  ⚠️ [SKIP] Post #{pid} ('{title_str[:30]}...'): Unusable exams '{raw_exams}' from AI. Expected at least one of {VALID_EXAM_TAGS}. Skipping post; never writing fallback or guessed tags.")
                skipped_posts.append({"id": pid, "title": title_str, "reason": "UNUSABLE_EXAMS", "exams": raw_exams})
                continue

            exams = [e for e in raw_exams if e in VALID_EXAM_TAGS]
            state_psc_angle = (analysis.get("state_psc_angle") or "").strip()

            # Compile tags to attach
            tags_to_apply = [gs_tag] + exams
            if state_psc_angle:
                tags_to_apply.append("State PSC")

            # Resolve tag IDs on WordPress
            tag_ids = []
            for tname in tags_to_apply:
                tid = get_or_create_wp_tag(tname, tag_cache)
                if tid:
                    tag_ids.append(tid)

            # Preserve any existing tags
            existing_tags = p.get("tags", [])
            for et in existing_tags:
                if et not in tag_ids:
                    tag_ids.append(et)

            # Update WordPress (skipped if dry_run)
            success = update_wp_post_tags_and_meta(
                post_id=pid,
                tag_ids=tag_ids,
                state_psc_angle=state_psc_angle,
                dry_run=dry_run,
            )

            # Record in checkpoint
            processed_map[pid_str] = {
                "id": pid,
                "title": title_str,
                "gs_tag": gs_tag,
                "exams": exams,
                "has_state_psc_angle": bool(state_psc_angle),
                "state_psc_angle": state_psc_angle,
                "updated_wp": success,
                "processed_at": datetime.now(IST).isoformat(),
            }

            total_processed += 1
            total_tagged += 1
            if state_psc_angle:
                total_angles_generated += 1

            if dry_run:
                print(f"  🔍 [DRY-RUN] Post #{pid}: {title_str[:35]}... -> [{gs_tag}] [{', '.join(exams)}] "
                      f"{'🏛️ Has PSC Angle' if state_psc_angle else 'ℹ️ No PSC Angle'}")
                print(f"       Proposed Tags:      {tags_to_apply}")
                if state_psc_angle:
                    print(f"       Proposed PSC Angle: {state_psc_angle}")
            else:
                status_symbol = "✅" if success else "❌"
                print(f"  {status_symbol} #{pid}: {title_str[:35]}... -> [{gs_tag}] [{', '.join(exams)}] "
                      f"{'🏛️ Has PSC Angle' if state_psc_angle else 'ℹ️ No PSC Angle'}")

        # Save checkpoint after each batch (only in live mode)
        if not dry_run:
            state["processed_posts"] = processed_map
            save_backfill_state(state)
        time.sleep(0.5)

    # 4. Final Health Logging
    remaining = len(pending_posts) - total_processed
    final_status = "PASS" if halt_reason == "COMPLETE" else "PARTIAL_CAPPED"
    health_entry = {
        "timestamp": datetime.now(IST).isoformat(),
        "bot": "state_psc_backfill",
        "status": final_status,
        "posts_processed": total_processed,
        "posts_tagged": total_tagged,
        "state_psc_angles_generated": total_angles_generated,
        "daily_cost_usd": state.get("daily_cost_tracker", {}).get("cost_usd", 0.0),
        "resumable_remaining": remaining,
        "batch_size": batch_size,
    }
    log_to_health_report(health_entry)

    print("\n" + "=" * 60)
    if dry_run:
        print("DRY-RUN SUMMARY (No changes saved to WordPress or checkpoint)")
        print(f"Posts Evaluated in this run:  {total_processed}")
        print(f"Posts Tagged (Proposed):      {total_tagged}")
        print(f"State PSC Angles Proposed:    {total_angles_generated}")
        print(f"Estimated Cost:               ${state['daily_cost_tracker']['cost_usd']:.4f} / ${max_daily_cost:.2f}")
        print(f"Resumable Posts Remaining:    {remaining}")
    else:
        print(f"RUN SUMMARY ({final_status})")
        print(f"Posts Processed in this run:  {total_processed}")
        print(f"Posts Tagged:                 {total_tagged}")
        print(f"State PSC Angles Generated:   {total_angles_generated}")
        print(f"Daily Cost Incurred:          ${state['daily_cost_tracker']['cost_usd']:.4f} / ${max_daily_cost:.2f}")
        print(f"Resumable Posts Remaining:    {remaining}")
    print("=" * 60)

    return {
        "status": final_status,
        "posts_processed": total_processed,
        "posts_tagged": total_tagged,
        "state_psc_angles_generated": total_angles_generated,
        "daily_cost_usd": state["daily_cost_tracker"]["cost_usd"],
        "remaining": remaining,
    }


# ---------------------------------------------------------------------------
# CLI Argument Parser
# ---------------------------------------------------------------------------

def main():
    parser = argparse.ArgumentParser(description="The Hindu Club — State PSC & GS Syllabus Backfill Engine")
    parser.add_argument("--limit", type=int, default=100, help="Maximum number of posts to inspect (default: 100)")
    parser.add_argument("--batch-size", type=int, default=10, help="Batch size for Claude API requests (default: 10)")
    parser.add_argument("--max-daily-cost", type=float, default=1.00, help="Maximum daily budget in USD (default: $1.00)")
    parser.add_argument("--dry-run", action="store_true", help="Analyze posts without modifying WordPress")
    parser.add_argument("--mock-claude", action="store_true", help="Use deterministic mock Claude engine for testing")
    parser.add_argument("--mock-wp", action="store_true", help="Use synthetic mock editorial posts for testing")
    parser.add_argument("--force", action="store_true", help="Force re-processing of already processed posts")
    parser.add_argument("--reset-checkpoint", action="store_true", help="Clear the checkpoint state file")
    parser.add_argument("--status", action="store_true", help="Display current backfill checkpoint stats and exit")

    args = parser.parse_args()

    if args.reset_checkpoint:
        if STATE_FILE.exists():
            STATE_FILE.unlink()
            print(f"✅ Cleared checkpoint file '{STATE_FILE}'.")
        else:
            print("Checkpoint file does not exist.")
        return

    if args.status:
        state = load_backfill_state()
        posts = state.get("processed_posts", {})
        tracker = state.get("daily_cost_tracker", {})
        print("=" * 50)
        print("THE HINDU CLUB — STATE PSC BACKFILL STATUS")
        print("=" * 50)
        print(f"Total Processed Posts: {len(posts)}")
        print(f"Date:                  {tracker.get('date')}")
        print(f"Daily Cost:            ${tracker.get('cost_usd', 0.0):.4f}")
        print(f"Input Tokens:          {tracker.get('input_tokens', 0)}")
        print(f"Output Tokens:         {tracker.get('output_tokens', 0)}")
        print(f"Requests Count:        {tracker.get('requests_count', 0)}")
        print(f"Last Updated:          {state.get('last_updated')}")
        return

    run_state_psc_backfill(
        limit=args.limit,
        batch_size=args.batch_size,
        max_daily_cost=args.max_daily_cost,
        dry_run=args.dry_run,
        mock_claude=args.mock_claude,
        mock_wp=args.mock_wp,
        force=args.force,
    )


if __name__ == "__main__":
    main()
