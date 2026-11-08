"""
TheHindu.Club — Universal Multi-Provider AI Engine (Provider-Agnostic)
======================================================================
Architected for high reliability across competitive exam content operations:
- Provider Chain Order from AI_PROVIDER_ORDER (default: nvidia,openrouter,deepseek,gemini,claude)
- AI_PROVIDER tried first if set
- Keys loaded strictly from environment / GitHub Secrets:
    DEEPSEEK_API_KEY, OPENROUTER_API_KEY, GEMINI_API_KEY, ANTHROPIC_API_KEY
- Models configured via:
    DEEPSEEK_MODEL
    OPENROUTER_MODEL (comma-separated list tried in order, falling back to AI_MODEL)
    GEMINI_MODEL
    CLAUDE_MODEL
- Startup validation: checks configured models against provider models list and fails loudly naming any bad ID
- Response validation: validates against JSON schema and allowed tag lists; retries once, then falls through
- Blacklisting: skips a model for remainder of run after rate limit (429) or validation failure
- Incident logging: if everything fails, skips item, logs incident, never writes guessed tags
- Per-model tracking: logs which model answered each item and tracks weekly per-model success rate
"""

import os
import sys
import json
import time
import re
import traceback
from datetime import datetime, timezone, timedelta
from pathlib import Path
from typing import List, Dict, Any, Optional, Tuple, Set, Union

import requests

if sys.stdout and hasattr(sys.stdout, "reconfigure"):
    try:
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass
if sys.stderr and hasattr(sys.stderr, "reconfigure"):
    try:
        sys.stderr.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass

SCRATCH_DIR = Path(__file__).resolve().parent.parent / "scratch"
SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
HEALTH_REPORT_FILE = SCRATCH_DIR / "health_report.json"
INCIDENTS_FILE = SCRATCH_DIR / "autonomous_incidents.json"

# IST Timezone (UTC + 5:30)
IST = timezone(timedelta(hours=5, minutes=30))

# Allowed Tag Lists
VALID_GS_TAGS: Set[str] = {"GS1", "GS2", "GS3", "GS4"}
VALID_EXAM_TAGS: Set[str] = {"UPSC", "UPPSC", "BPSC", "SSC"}

# NVIDIA Direct Confirmed Free-Tier Models Allowlist
NVIDIA_FREE_MODELS: Set[str] = {
    "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning",
    "nvidia/nemotron-3.5-lightning-30b-a3b",
    "nvidia/nemotron-3-ultra-550b-a55b",
}

# Provider Keys Map
PROVIDER_KEYS_ENV = {
    "nvidia": "NVIDIA_API_KEY",
    "deepseek": "DEEPSEEK_API_KEY",
    "openrouter": "OPENROUTER_API_KEY",
    "gemini": "GEMINI_API_KEY",
    "claude": "ANTHROPIC_API_KEY",
}

BUDGET_TRACKER_FILE = SCRATCH_DIR / "ai_daily_budget_tracker.json"


def get_daily_ai_cost() -> float:
    """Return accumulated daily AI expenditure for today (IST) in USD."""
    today = datetime.now(IST).strftime("%Y-%m-%d")
    if BUDGET_TRACKER_FILE.exists():
        try:
            with open(BUDGET_TRACKER_FILE, "r", encoding="utf-8") as f:
                data = json.load(f)
                if data.get("date") == today:
                    return float(data.get("cost_usd", 0.0))
        except Exception:
            pass
    return 0.0


def reset_daily_ai_cost(cost: float = 0.0) -> None:
    """Helper to reset or set daily AI cost tracker (useful for testing and daily rollover)."""
    today = datetime.now(IST).strftime("%Y-%m-%d")
    SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
    tracker = {"date": today, "cost_usd": round(cost, 5), "calls": 0}
    with open(BUDGET_TRACKER_FILE, "w", encoding="utf-8") as f:
        json.dump(tracker, f, indent=2)


def is_daily_budget_exceeded() -> bool:
    """Check if current daily cost meets or exceeds DAILY_AI_BUDGET_USD (default 1.00 USD)."""
    try:
        cap = float(os.environ.get("DAILY_AI_BUDGET_USD", "1.00"))
    except ValueError:
        cap = 1.00
    return get_daily_ai_cost() >= cap


def is_free_model(provider: str, model: str) -> bool:
    """Check if model or provider is completely free tier ($0.00 spend)."""
    p = str(provider or "").strip().lower()
    m = str(model or "").strip()
    if p == "nvidia":
        return m in NVIDIA_FREE_MODELS
    m_lower = m.lower()
    if p == "openrouter":
        return m_lower.endswith(":free")
    if m_lower.endswith(":free"):
        return True
    if p in ("free", "mock", "dummy"):
        return True
    return False


def record_ai_cost(provider: str, model: str, prompt_text: str, output_text: str) -> float:
    """Record estimated token cost for an AI completion call."""
    today = datetime.now(IST).strftime("%Y-%m-%d")
    input_tokens = int(len(str(prompt_text or "").split()) * 1.35)
    output_tokens = int(len(str(output_text or "").split()) * 1.35)

    p = provider.lower()
    m = model.lower()

    if is_free_model(p, m):
        cost = 0.0
    elif p == "deepseek":
        cost = (input_tokens * 0.14 / 1_000_000) + (output_tokens * 0.28 / 1_000_000)
    elif p == "claude":
        cost = (input_tokens * 0.80 / 1_000_000) + (output_tokens * 4.00 / 1_000_000)
    elif p == "openrouter":
        cost = (input_tokens * 0.50 / 1_000_000) + (output_tokens * 1.50 / 1_000_000)
    else:  # gemini or others
        cost = (input_tokens * 0.15 / 1_000_000) + (output_tokens * 0.60 / 1_000_000)

    SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
    tracker = {"date": today, "cost_usd": 0.0, "calls": 0}
    if BUDGET_TRACKER_FILE.exists():
        try:
            with open(BUDGET_TRACKER_FILE, "r", encoding="utf-8") as f:
                data = json.load(f)
                if data.get("date") == today:
                    tracker = data
        except Exception:
            pass

    tracker["cost_usd"] = round(tracker.get("cost_usd", 0.0) + cost, 5)
    tracker["calls"] = tracker.get("calls", 0) + 1

    try:
        tmp = BUDGET_TRACKER_FILE.with_suffix(".tmp")
        with open(tmp, "w", encoding="utf-8") as f:
            json.dump(tracker, f, indent=2)
        tmp.replace(BUDGET_TRACKER_FILE)
    except Exception as e:
        print(f"[AI ENGINE] Error writing budget tracker: {e}")

    return cost


def sanitize_error_message(text: str) -> str:
    """
    Sanitize error strings before logging:
    - Strips all configured API keys and secrets.
    - Strips URL query parameters and full URLs.
    - Masks potential bearer tokens and auth patterns.
    """
    if not text:
        return ""

    clean = str(text)

    # 1. Mask known environment secret values if present
    secret_envs = [
        "DEEPSEEK_API_KEY",
        "OPENROUTER_API_KEY",
        "GEMINI_API_KEY",
        "ANTHROPIC_API_KEY",
        "CLAUDE_API_KEY",
        "WP_APP_PASSWORD",
        "WP_PASSWORD",
    ]
    for env_var in secret_envs:
        val = os.environ.get(env_var, "").strip()
        if val and len(val) >= 4:
            clean = clean.replace(val, "[REDACTED_SECRET]")

    # 2. Mask regex secret patterns
    clean = re.sub(r"AIza[0-9A-Za-z-_]{30,}", "[REDACTED_GEMINI_KEY]", clean)
    clean = re.sub(r"sk-[a-zA-Z0-9_\-\.]{15,}", "[REDACTED_API_KEY]", clean)
    clean = re.sub(r"(?i)bearer\s+[a-zA-Z0-9_\-\.]{15,}", "Bearer [REDACTED_TOKEN]", clean)
    clean = re.sub(r"(?i)(?:key|token|secret|password|auth|x-goog-api-key)=[^\s&'\"]+", "key=[REDACTED]", clean)
    clean = re.sub(r"user_[A-Za-z0-9_-]{10,}", "[REDACTED_USER]", clean)

    # 3. Strip URLs completely from error messages
    clean = re.sub(r"https?://[^\s'\"\)]+", "[URL]", clean)

    return clean


def log_incident(component: str, error_msg: str, attempt: int = 1, tb_str: str = ""):
    """Log fatal autonomous incident to scratch/autonomous_incidents.json."""
    clean_error = sanitize_error_message(error_msg)[:300]
    clean_tb = sanitize_error_message(tb_str)
    entry = {
        "timestamp": datetime.now(IST).isoformat(),
        "component": component,
        "attempt": attempt,
        "error": clean_error,
        "traceback": clean_tb,
    }
    history = []
    if INCIDENTS_FILE.exists():
        try:
            with open(INCIDENTS_FILE, "r", encoding="utf-8") as f:
                history = json.load(f)
                if not isinstance(history, list):
                    history = []
        except Exception:
            history = []
    history.append(entry)
    with open(INCIDENTS_FILE, "w", encoding="utf-8") as f:
        json.dump(history, f, indent=2, ensure_ascii=False)
    print(f"[INCIDENT] 🚨 Incident logged in '{INCIDENTS_FILE}': {clean_error[:120]}")


def log_model_telemetry(bot_name: str, model: str, provider: str, status: str, error_msg: str = ""):
    """Log model-level outcome to scratch/health_report.json for weekly reporting."""
    clean_error = sanitize_error_message(error_msg)[:200] if error_msg else ""
    entry = {
        "timestamp": datetime.now(IST).isoformat(),
        "bot": bot_name,
        "provider": provider,
        "model": model,
        "status": status,
    }
    if clean_error:
        entry["error"] = clean_error

    history = []
    if HEALTH_REPORT_FILE.exists():
        try:
            with open(HEALTH_REPORT_FILE, "r", encoding="utf-8") as f:
                history = json.load(f)
                if not isinstance(history, list):
                    history = []
        except Exception:
            history = []
    history.append(entry)
    with open(HEALTH_REPORT_FILE, "w", encoding="utf-8") as f:
        json.dump(history, f, indent=2, ensure_ascii=False)



# ---------------------------------------------------------------------------
# OpenRouter Model Registry Cache (Entry 12 S1)
# ---------------------------------------------------------------------------
_OPENROUTER_MODELS_CACHE: Optional[Tuple[Set[str], List[str]]] = None


def fetch_openrouter_models_registry(timeout: int = 20) -> Tuple[Set[str], List[str]]:
    """
    Fetch https://openrouter.ai/api/v1/models once per run and cache results.
    Returns:
        (valid_model_ids_set, list_of_free_models_in_order)
    where free models have ID ending in ':free' and pricing prompt/completion both '0'.
    If fetch fails or returns non-200, returns (set(), []).
    """
    global _OPENROUTER_MODELS_CACHE
    if _OPENROUTER_MODELS_CACHE is not None:
        return _OPENROUTER_MODELS_CACHE

    key = os.environ.get("OPENROUTER_API_KEY", "").strip()
    headers = {"Authorization": f"Bearer {key}"} if key else {}
    try:
        res = requests.get("https://openrouter.ai/api/v1/models", headers=headers, timeout=timeout)
        if res.status_code == 200:
            data = res.json().get("data", [])
            valid_ids: Set[str] = set()
            free_models: List[str] = []
            for m in data:
                m_id = m.get("id", "")
                if not m_id:
                    continue
                valid_ids.add(m_id)
                pricing = m.get("pricing") or {}
                p_prompt = pricing.get("prompt", "1")
                p_comp = pricing.get("completion", "1")
                is_zero = False
                try:
                    is_zero = (float(p_prompt or 1) == 0 and float(p_comp or 1) == 0)
                except Exception:
                    pass
                if m_id.endswith(":free") and is_zero:
                    free_models.append(m_id)

            _OPENROUTER_MODELS_CACHE = (valid_ids, free_models)
            return _OPENROUTER_MODELS_CACHE
        else:
            print(f"[AI ENGINE] ⚠️ OpenRouter /models returned HTTP {res.status_code}, cannot validate model registry.")
            return set(), []
    except Exception as e:
        clean_err = sanitize_error_message(str(e))
        print(f"[AI ENGINE] ⚠️ OpenRouter /models fetch error ({clean_err}), falling back to configured list.")
        return set(), []


def reset_openrouter_models_cache():
    """Reset cached registry (used primarily in test fixtures)."""
    global _OPENROUTER_MODELS_CACHE
    _OPENROUTER_MODELS_CACHE = None


class MultiProviderAIClient:
    """Universal provider-agnostic LLM client with fallback chain, model validation, and schema gating."""

    def __init__(self, skip_startup_model_check: bool = False, max_calls_per_run: Optional[int] = None):
        self.skip_startup_model_check = skip_startup_model_check
        self.max_calls_per_run = max_calls_per_run or int(os.environ.get("MAX_AI_CALLS_PER_RUN", "50"))
        self.call_count = 0
        self.skipped_models: Set[str] = set()
        self.model_stats: Dict[str, Dict[str, int]] = {}

        # Resolve chain order and configured models
        self.providers_chain, self.models_by_provider = self._resolve_providers_and_models()

        if not self.skip_startup_model_check:
            self.validate_configured_models()

    def _resolve_providers_and_models(self) -> Tuple[List[str], Dict[str, List[str]]]:
        """Resolve ordered provider chain and list of models per provider."""
        # 1. Base order from AI_PROVIDER_ORDER
        raw_order = os.environ.get("AI_PROVIDER_ORDER", "nvidia,openrouter,deepseek,gemini,claude").strip().lower()
        order = [p.strip() for p in raw_order.split(",") if p.strip()]

        # 2. If AI_PROVIDER is set and not 'auto', place it first
        forced_first = os.environ.get("AI_PROVIDER", "").strip().lower()
        if forced_first and forced_first != "auto":
            if forced_first == "anthropic":
                forced_first = "claude"
            order = [forced_first] + [p for p in order if p != forced_first]

        # 3. Filter providers that have a secret key configured
        active_providers = []
        for p in order:
            key_name = PROVIDER_KEYS_ENV.get(p)
            if not key_name:
                continue
            key_val = os.environ.get(key_name, "").strip()
            # Also check fallback for claude (CLAUDE_API_KEY)
            if p == "claude" and not key_val:
                key_val = os.environ.get("CLAUDE_API_KEY", "").strip()

            if key_val and len(key_val) > 4 and "your_" not in key_val.lower():
                if p not in active_providers:
                    active_providers.append(p)

        # 4. Resolve configured models for each provider
        models_by_provider: Dict[str, List[str]] = {}

        # NVIDIA (comma-separated list tried in order)
        nv_model_env = os.environ.get("NVIDIA_MODEL", "").strip()
        if not nv_model_env:
            nv_model_env = "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning,nvidia/nemotron-3.5-lightning-30b-a3b,nvidia/nemotron-3-ultra-550b-a55b"
        nv_models = [m.strip() for m in nv_model_env.split(",") if m.strip()]
        models_by_provider["nvidia"] = nv_models

        # DeepSeek
        ds_model = os.environ.get("DEEPSEEK_MODEL", "deepseek-flash").strip()
        models_by_provider["deepseek"] = [ds_model] if ds_model else ["deepseek-flash"]

        # OpenRouter (comma-separated list tried in order, falling back to AI_MODEL)
        or_model_env = os.environ.get("OPENROUTER_MODEL", "").strip()
        if not or_model_env:
            or_model_env = os.environ.get("AI_MODEL", "").strip()
        if not or_model_env:
            or_model_env = "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning:free,nvidia/nemotron-3.5-lightning:free,nvidia/nemotron-3-ultra-550b-a55b:free"

        or_models = [m.strip() for m in or_model_env.split(",") if m.strip()]
        models_by_provider["openrouter"] = or_models

        # Gemini
        gemini_model = os.environ.get("GEMINI_MODEL", "gemini-1.5-flash").strip()
        models_by_provider["gemini"] = [gemini_model] if gemini_model else ["gemini-1.5-flash"]

        # Claude
        claude_model = os.environ.get("CLAUDE_MODEL", "claude-3-5-haiku-20241022").strip()
        models_by_provider["claude"] = [claude_model] if claude_model else ["claude-3-5-haiku-20241022"]

        print(f"[AI ENGINE] Active Provider Chain: {active_providers}")
        for p in active_providers:
            print(f"  • {p.upper()}: {models_by_provider.get(p, [])}")

        return active_providers, models_by_provider

    def validate_configured_models(self):
        """
        Check each configured model against the provider's models list on startup.
        Fails loudly naming any bad model ID.
        """
        print("[AI ENGINE] Validating configured models against provider models registries...")
        for provider in self.providers_chain:
            models = self.models_by_provider.get(provider, [])
            if not models:
                continue

            if provider == "nvidia":
                kept_nv: List[str] = []
                dropped_nv: List[str] = []
                for m_id in models:
                    if not is_free_model("nvidia", m_id):
                        warn_msg = f"[AI ENGINE] 🛑 Hard guard: configured NVIDIA model '{m_id}' is not in free allowlist. Dropping."
                        print(warn_msg)
                        log_incident("zero_cost_guard", warn_msg)
                        dropped_nv.append(m_id)
                        continue
                    kept_nv.append(m_id)
                self.models_by_provider["nvidia"] = kept_nv
                print(f"[AI ENGINE] NVIDIA Resolution -> Kept: {kept_nv} | Dropped: {dropped_nv}")

            elif provider == "openrouter":
                valid_ids, free_models = fetch_openrouter_models_registry()
                if valid_ids:
                    kept_models: List[str] = []
                    dropped_models: List[str] = []
                    for m_id in models:
                        # Hard guard: reject non-free OpenRouter models
                        if not is_free_model("openrouter", m_id):
                            warn_msg = f"[AI ENGINE] 🛑 Hard guard: configured OpenRouter model '{m_id}' is not free. Dropping."
                            print(warn_msg)
                            log_incident("zero_cost_guard", warn_msg)
                            dropped_models.append(m_id)
                            continue

                        # Check if in live registry
                        if m_id not in valid_ids:
                            warn_msg = f"Bad model ID '{m_id}' configured for OpenRouter. The model is not in the provider's models list; dropped."
                            print(f"[AI ENGINE] ⚠️ {warn_msg}")
                            log_incident("ai_client_model_selector", warn_msg)
                            dropped_models.append(m_id)
                            continue

                        # Check pricing: prompt and completion must both be 0 in live registry
                        if m_id not in free_models:
                            warn_msg = f"[AI ENGINE] 🛑 Hard guard: configured OpenRouter model '{m_id}' has non-zero pricing in live registry. Dropping."
                            print(warn_msg)
                            log_incident("zero_cost_guard", warn_msg)
                            dropped_models.append(m_id)
                            continue

                        kept_models.append(m_id)

                    pure_kept = list(kept_models)

                    # Auto-add currently valid free models as safety fallback (capped at 5)
                    auto_added: List[str] = []
                    for fm in free_models:
                        if fm not in kept_models and len(auto_added) < 5:
                            auto_added.append(fm)
                    if auto_added:
                        print(f"[AI ENGINE] Auto-added {len(auto_added)} live free OpenRouter fallback models: {auto_added}")
                        kept_models.extend(auto_added)

                    if not kept_models and free_models:
                        kept_models = free_models[:5]
                        print(f"[AI ENGINE] Using top live free OpenRouter models: {kept_models}")

                    self.models_by_provider["openrouter"] = kept_models
                    print(f"[AI ENGINE] OpenRouter Resolution -> Kept: {pure_kept} | Dropped: {dropped_models} | Auto-added: {auto_added}")
                    print(f"  ✅ OpenRouter verified model list ({len(kept_models)}): {kept_models}")
                else:
                    print(f"  ⚠️ OpenRouter models registry unavailable, retaining configured list: {models}")

            elif provider == "deepseek":
                key = os.environ.get("DEEPSEEK_API_KEY", "").strip()
                try:
                    res = requests.get(
                        "https://api.deepseek.com/models",
                        headers={"Authorization": f"Bearer {key}"},
                        timeout=20,
                    )
                    if res.status_code == 200:
                        data = res.json().get("data", [])
                        valid_ids = {m.get("id") for m in data if m.get("id")}
                        for m_id in models:
                            if m_id not in valid_ids:
                                err = f"Bad model ID '{m_id}' configured for DeepSeek. The model is not in the provider's models list."
                                log_incident("ai_client_startup", err)
                                raise RuntimeError(err)
                        print(f"  ✅ DeepSeek models verified: {models}")
                    else:
                        print(f"  ⚠️ DeepSeek models list returned HTTP {res.status_code}, skipping online validation check.")
                except requests.RequestException as e:
                    clean_net_err = sanitize_error_message(str(e))
                    print(f"  ⚠️ Network error checking DeepSeek models list ({clean_net_err}), proceeding with caution.")

            elif provider == "gemini":
                key = os.environ.get("GEMINI_API_KEY", "").strip()
                try:
                    res = requests.get(
                        "https://generativelanguage.googleapis.com/v1beta/models",
                        headers={"x-goog-api-key": key},
                        timeout=20,
                    )
                    if res.status_code == 200:
                        data = res.json().get("models", [])
                        valid_ids = set()
                        for m in data:
                            name = m.get("name", "")
                            valid_ids.add(name)
                            valid_ids.add(name.replace("models/", ""))
                        for m_id in models:
                            clean_id = m_id.replace("models/", "")
                            if clean_id not in valid_ids and m_id not in valid_ids:
                                err = f"Bad model ID '{m_id}' configured for Gemini. The model is not in the provider's models list."
                                log_incident("ai_client_startup", err)
                                raise RuntimeError(err)
                        print(f"  ✅ Gemini models verified: {models}")
                    else:
                        print(f"  ⚠️ Gemini models list returned HTTP {res.status_code}, skipping online validation check.")
                except requests.RequestException as e:
                    clean_net_err = sanitize_error_message(str(e))
                    print(f"  ⚠️ Network error checking Gemini models list ({clean_net_err}), proceeding with caution.")

            elif provider == "claude":
                key = os.environ.get("ANTHROPIC_API_KEY") or os.environ.get("CLAUDE_API_KEY", "")
                try:
                    res = requests.get(
                        "https://api.anthropic.com/v1/models",
                        headers={"x-api-key": key.strip(), "anthropic-version": "2023-06-01"},
                        timeout=20,
                    )
                    if res.status_code == 200:
                        data = res.json().get("data", [])
                        valid_ids = {m.get("id") for m in data if m.get("id")}
                        for m_id in models:
                            if m_id not in valid_ids:
                                err = f"Bad model ID '{m_id}' configured for Anthropic Claude. The model is not in the provider's models list."
                                log_incident("ai_client_startup", err)
                                raise RuntimeError(err)
                        print(f"  ✅ Claude models verified: {models}")
                    else:
                        print(f"  ⚠️ Anthropic models list returned HTTP {res.status_code}, skipping online validation check.")
                except requests.RequestException as e:
                    clean_net_err = sanitize_error_message(str(e))
                    print(f"  ⚠️ Network error checking Claude models list ({clean_net_err}), proceeding with caution.")

    def get_candidate_chain(self) -> List[Tuple[str, str]]:
        """Return flattened list of (provider, model) candidates in chain order."""
        if not hasattr(self, 'providers_chain') or not self.providers_chain:
            self.providers_chain, self.models_by_provider = self._resolve_providers_and_models()
            if not self.skip_startup_model_check:
                self.validate_configured_models()

        raw_order = os.environ.get("AI_PROVIDER_ORDER", "nvidia,openrouter,deepseek,gemini,claude").strip().lower()
        forced_first = os.environ.get("AI_PROVIDER", "").strip().lower()

        # If NVIDIA is the only provider or forced first, try its models strictly in order
        if forced_first == "nvidia" or self.providers_chain == ["nvidia"]:
            candidates: List[Tuple[str, str]] = []
            for m in self.models_by_provider.get("nvidia", []):
                if is_free_model("nvidia", m):
                    candidates.append(("nvidia", m))
            return candidates

        # If OpenRouter is the only provider or forced first, try its models strictly in order
        if forced_first == "openrouter" or self.providers_chain == ["openrouter"]:
            candidates: List[Tuple[str, str]] = []
            for m in self.models_by_provider.get("openrouter", []):
                if is_free_model("openrouter", m):
                    candidates.append(("openrouter", m))
            return candidates

        # Interleaved default chain order when all providers are configured:
        # Google (gemini-1.5-flash) -> OpenRouter free models in order -> DeepSeek Flash -> Claude
        if (not forced_first or forced_first == "auto") and raw_order == "gemini,openrouter,deepseek,claude":
            candidates: List[Tuple[str, str]] = []
            if "gemini" in self.providers_chain:
                for m in self.models_by_provider.get("gemini", []):
                    candidates.append(("gemini", m))

            or_models = [m for m in self.models_by_provider.get("openrouter", []) if is_free_model("openrouter", m)]
            nemotron_model = next((m for m in or_models if "nemotron" in m.lower()), None) or (or_models[0] if or_models else None)
            secondary_or_model = next((m for m in or_models if m != nemotron_model), None)

            if "openrouter" in self.providers_chain and nemotron_model:
                candidates.append(("openrouter", nemotron_model))

            if "deepseek" in self.providers_chain:
                for m in self.models_by_provider.get("deepseek", []):
                    candidates.append(("deepseek", m))

            if "openrouter" in self.providers_chain and secondary_or_model:
                candidates.append(("openrouter", secondary_or_model))

            # Any additional custom/fallback openrouter models in order
            if "openrouter" in self.providers_chain:
                for m in or_models:
                    if m not in (nemotron_model, secondary_or_model):
                        candidates.append(("openrouter", m))

            if "claude" in self.providers_chain:
                for m in self.models_by_provider.get("claude", []):
                    candidates.append(("claude", m))

            return candidates

        candidates = []
        for provider in self.providers_chain:
            models = self.models_by_provider.get(provider, [])
            for m in models:
                if provider == "openrouter" and not is_free_model("openrouter", m):
                    continue
                if provider == "nvidia" and not is_free_model("nvidia", m):
                    continue
                candidates.append((provider, m))
        return candidates

    def _call_raw_provider(self, provider: str, model: str, prompt: str, system_prompt: str = "") -> str:
        """Call underlying provider endpoint with timeout and return raw text."""
        if self.call_count >= self.max_calls_per_run:
            raise RuntimeError(f"API call cap reached ({self.call_count}/{self.max_calls_per_run} calls per bot run). Halting.")
        self.call_count += 1

        if provider == "nvidia":
            # Hard guard: refuse any model that is not free allowlisted
            if not is_free_model("nvidia", model):
                guard_err = f"Hard guard: NVIDIA model '{model}' is not a verified free model. Blocked."
                log_incident("zero_cost_guard", guard_err)
                raise RuntimeError(guard_err)

            key = os.environ.get("NVIDIA_API_KEY", "").strip()
            messages = []
            if system_prompt:
                messages.append({"role": "system", "content": system_prompt})
            messages.append({"role": "user", "content": prompt})
            resp = requests.post(
                "https://integrate.api.nvidia.com/v1/chat/completions",
                headers={"Authorization": f"Bearer {key}", "Content-Type": "application/json"},
                json={"model": model, "messages": messages, "temperature": 0.4},
                timeout=45,
            )
            if resp.status_code == 429:
                raise RuntimeError("HTTP 429: Rate limit exceeded")
            if resp.status_code != 200:
                clean_err = sanitize_error_message(resp.text[:250])
                raise RuntimeError(f"NVIDIA returned HTTP {resp.status_code}: {clean_err}")
            choices = resp.json().get("choices", [])
            if not choices:
                raise ValueError("NVIDIA returned empty choices")
            content = choices[0].get("message", {}).get("content", "")
            if not content or not content.strip():
                raise ValueError("NVIDIA returned empty or whitespace output")
            return content.strip()

        elif provider == "deepseek":
            key = os.environ.get("DEEPSEEK_API_KEY", "").strip()
            messages = []
            if system_prompt:
                messages.append({"role": "system", "content": system_prompt})
            messages.append({"role": "user", "content": prompt})
            resp = requests.post(
                "https://api.deepseek.com/chat/completions",
                headers={"Authorization": f"Bearer {key}", "Content-Type": "application/json"},
                json={"model": model, "messages": messages, "temperature": 0.4},
                timeout=45,
            )
            if resp.status_code == 429:
                raise RuntimeError("HTTP 429: Rate limit exceeded")
            if resp.status_code != 200:
                clean_err = sanitize_error_message(resp.text[:250])
                raise RuntimeError(f"DeepSeek returned HTTP {resp.status_code}: {clean_err}")
            choices = resp.json().get("choices", [])
            if not choices:
                raise ValueError("DeepSeek returned empty choices")
            content = choices[0].get("message", {}).get("content", "")
            if not content or not content.strip():
                raise ValueError("DeepSeek returned empty or whitespace output")
            return content.strip()

        elif provider == "openrouter":
            # Hard guard: refuse any model that is not free
            if not is_free_model("openrouter", model):
                guard_err = f"Hard guard: OpenRouter model '{model}' is not a verified free model (:free). Blocked."
                log_incident("zero_cost_guard", guard_err)
                raise RuntimeError(guard_err)

            key = os.environ.get("OPENROUTER_API_KEY", "").strip()
            messages = []
            if system_prompt:
                messages.append({"role": "system", "content": system_prompt})
            messages.append({"role": "user", "content": prompt})
            resp = requests.post(
                "https://openrouter.ai/api/v1/chat/completions",
                headers={
                    "Authorization": f"Bearer {key}",
                    "Content-Type": "application/json",
                    "HTTP-Referer": "https://thehindu.club",
                    "X-Title": "The Hindu Club Automation",
                },
                json={"model": model, "messages": messages, "temperature": 0.4},
                timeout=45,
            )
            if resp.status_code == 429:
                raise RuntimeError("HTTP 429: Rate limit exceeded")
            if resp.status_code != 200:
                clean_err = sanitize_error_message(resp.text[:250])
                raise RuntimeError(f"OpenRouter returned HTTP {resp.status_code}: {clean_err}")
            choices = resp.json().get("choices", [])
            if not choices:
                raise ValueError("OpenRouter returned empty choices")
            content = choices[0].get("message", {}).get("content", "")
            if not content or not content.strip():
                raise ValueError("OpenRouter returned empty or whitespace output")
            return content.strip()

        elif provider == "gemini":
            key = os.environ.get("GEMINI_API_KEY", "").strip()
            clean_m = model.replace("models/", "")
            full_prompt = f"{system_prompt}\n\n{prompt}" if system_prompt else prompt
            url = f"https://generativelanguage.googleapis.com/v1beta/models/{clean_m}:generateContent"
            payload = {"contents": [{"parts": [{"text": full_prompt}]}]}
            resp = requests.post(
                url,
                headers={"x-goog-api-key": key, "Content-Type": "application/json"},
                json=payload,
                timeout=45,
            )
            if resp.status_code == 429:
                raise RuntimeError("HTTP 429: Rate limit exceeded")
            if resp.status_code != 200:
                clean_err = sanitize_error_message(resp.text[:250])
                raise RuntimeError(f"Gemini returned HTTP {resp.status_code}: {clean_err}")
            candidates = resp.json().get("candidates", [])
            if not candidates:
                raise ValueError("Gemini returned empty candidates")
            parts = candidates[0].get("content", {}).get("parts", [])
            if not parts:
                raise ValueError("Gemini returned empty parts")
            content = parts[0].get("text", "")
            if not content or not content.strip():
                raise ValueError("Gemini returned empty or whitespace output")
            return content.strip()

        elif provider == "claude":
            key = os.environ.get("ANTHROPIC_API_KEY") or os.environ.get("CLAUDE_API_KEY", "")
            payload = {
                "model": model,
                "max_tokens": 4096,
                "messages": [{"role": "user", "content": prompt}],
            }
            if system_prompt:
                payload["system"] = system_prompt
            resp = requests.post(
                "https://api.anthropic.com/v1/messages",
                headers={
                    "x-api-key": key.strip(),
                    "anthropic-version": "2023-06-01",
                    "Content-Type": "application/json",
                },
                json=payload,
                timeout=45,
            )
            if resp.status_code == 429:
                raise RuntimeError("HTTP 429: Rate limit exceeded")
            if resp.status_code != 200:
                clean_err = sanitize_error_message(resp.text[:250])
                raise RuntimeError(f"Claude returned HTTP {resp.status_code}: {clean_err}")
            blocks = resp.json().get("content", [])
            content = "".join([b.get("text", "") for b in blocks if b.get("type") == "text"])
            if not content or not content.strip():
                raise ValueError("Claude returned empty or whitespace output")
            return content.strip()

        raise ValueError(f"Unknown provider '{provider}'")

    def validate_response(
        self,
        raw_text: str,
        schema_type: Optional[str] = None,
        allowed_gs: Optional[Set[str]] = None,
        allowed_exams: Optional[Set[str]] = None,
    ) -> Any:
        """
        Validate response against JSON schema and allowed tags.
        Raises ValueError on any schema mismatch or disallowed tags.
        """
        allowed_gs = allowed_gs or VALID_GS_TAGS
        allowed_exams = allowed_exams or VALID_EXAM_TAGS

        # 1. Parse JSON from markdown fences or raw string
        clean_text = raw_text.strip()
        if "```json" in clean_text:
            m = re.search(r"```json\s*(.*?)\s*```", clean_text, re.DOTALL)
            if m:
                clean_text = m.group(1).strip()
        elif "```" in clean_text:
            m = re.search(r"```\s*(.*?)\s*```", clean_text, re.DOTALL)
            if m:
                clean_text = m.group(1).strip()

        try:
            data = json.loads(clean_text)
        except json.JSONDecodeError as err:
            raise ValueError(f"Output is not valid JSON: {err}")

        if schema_type == "headline_analysis":
            # Must be a list of dicts with title/headline, gs_paper/gs_tag in allowed_gs, exam in allowed_exams
            if not isinstance(data, list):
                raise ValueError("Expected JSON array of headline items")
            for idx, item in enumerate(data):
                if not isinstance(item, dict):
                    raise ValueError(f"Item #{idx} is not an object")
                title = item.get("title") or item.get("headline")
                if not title or not isinstance(title, str):
                    raise ValueError(f"Item #{idx} missing title/headline")
                gs_paper = item.get("gs_paper") or item.get("gs_tag")
                if gs_paper not in allowed_gs:
                    raise ValueError(f"Item #{idx} has invalid gs_paper '{gs_paper}'. Expected one of {allowed_gs}")
                exams = item.get("exams") or item.get("exam") or item.get("exam_relevance")
                if isinstance(exams, str):
                    clean_str = exams.strip()
                    if clean_str in ("[]", ""):
                        exams_list = []
                    else:
                        raw_tokens = [e.strip() for e in re.split(r"[,/|;]+", clean_str) if e.strip() and e.strip() != "[]"]
                        exams_list = []
                        for tok in raw_tokens:
                            exams_list.extend(tok.split())
                elif isinstance(exams, list):
                    exams_list = [str(e).strip() for e in exams if str(e).strip()]
                else:
                    exams_list = []

                # Rule 1.b: String and list exam tags follow the exact same rule:
                # Every tag must be in allowed_exams; empty is OK
                if exams_list:
                    invalid_exams = [e for e in exams_list if e not in allowed_exams]
                    if invalid_exams:
                        raise ValueError(f"Item #{idx} has invalid exam(s) {invalid_exams}. Allowed exams: {allowed_exams}")

                # Rule 1.a: Every MUST_READ item needs notes_hi containing Devanagari (U+0900-U+097F) and non-empty notes_en
                rec = item.get("recommendation", "MUST_READ")
                if rec == "MUST_READ":
                    notes_hi = item.get("notes_hi")
                    notes_en = item.get("notes_en")
                    if not notes_hi or not isinstance(notes_hi, str) or not notes_hi.strip():
                        raise ValueError(f"Item #{idx} ('{title}') marked MUST_READ missing required 'notes_hi'")
                    has_devanagari = any("\u0900" <= ch <= "\u097F" for ch in notes_hi)
                    if not has_devanagari:
                        raise ValueError(f"Item #{idx} ('{title}') 'notes_hi' must contain Devanagari Hindi text (U+0900-U+097F)")
                    if not notes_en or not isinstance(notes_en, str) or not notes_en.strip():
                        raise ValueError(f"Item #{idx} ('{title}') marked MUST_READ missing required non-empty 'notes_en'")

        elif schema_type == "state_psc_analysis":
            # Must be a list of dicts with id, gs_tag in allowed_gs, exams with at least one in allowed_exams
            if not isinstance(data, list):
                raise ValueError("Expected JSON array of post analysis items")
            for idx, item in enumerate(data):
                if not isinstance(item, dict):
                    raise ValueError(f"Item #{idx} is not an object")
                pid = item.get("id")
                if pid is None:
                    raise ValueError(f"Item #{idx} missing post 'id'")
                gs_tag = item.get("gs_tag") or item.get("gs_paper")
                if gs_tag not in allowed_gs:
                    raise ValueError(f"Item #{idx} has invalid gs_tag '{gs_tag}'. Expected one of {allowed_gs}")
                exams = item.get("exams")
                if not isinstance(exams, list) or not any(e in allowed_exams for e in exams):
                    raise ValueError(f"Item #{idx} has invalid exams '{exams}'. Expected at least one of {allowed_exams}")

        return data

    def generate_json_with_fallback(
        self,
        prompt: str,
        system_prompt: str = "",
        schema_type: Optional[str] = None,
        bot_name: str = "general_bot",
        allowed_gs: Optional[Set[str]] = None,
        allowed_exams: Optional[Set[str]] = None,
    ) -> Tuple[Optional[Any], Optional[str], Optional[str]]:
        """
        Execute prompt against provider chain with validation, single retry on any failure,
        blacklists failing models for remainder of run, and logs which model answered each item.
        Returns: (parsed_data, provider_name, model_name)
        """
        if is_daily_budget_exceeded():
            cap = float(os.environ.get("DAILY_AI_BUDGET_USD", "1.00"))
            curr = get_daily_ai_cost()
            warn = f"Daily AI budget cap reached (${curr:.4f} >= ${cap:.2f} USD). Halting AI generation for '{bot_name}'."
            log_incident(bot_name, warn)
            print(f"[AI ENGINE] 🛑 {warn}")
            return None, None, None

        candidates = self.get_candidate_chain()
        if not candidates:
            err = "CLAUDE_API_KEY is missing or not configured in environment. No AI candidates available (all providers missing keys or chain empty)."
            log_incident(bot_name, err)
            raise RuntimeError(err)

        # Check if all models in chain have already been skipped
        active_candidates = [c for c in candidates if f"{c[0]}:{c[1]}" not in self.skipped_models]
        if not active_candidates:
            fatal_msg = "All configured AI models have been skipped due to prior rate limits or validation failures. Skipping item; never writing guessed tags."
            log_incident(bot_name, fatal_msg, attempt=1)
            print(f"[AI ENGINE] 🛑 {fatal_msg}")
            return None, None, None

        last_err_msg = "all candidate models failed or skipped"

        for provider, model in candidates:
            model_key = f"{provider}:{model}"
            if model_key in self.skipped_models:
                print(f"[AI ENGINE] ⏭️ Skipping {model_key} (previously skipped in this run)")
                continue

            print(f"[AI ENGINE] Calling {provider.upper()} (model: {model})...")

            for attempt in (1, 2):
                try:
                    raw_text = self._call_raw_provider(provider, model, prompt, system_prompt)
                    if not raw_text or not raw_text.strip():
                        raise ValueError(f"Empty or whitespace output from {model_key}")

                    parsed_data = self.validate_response(
                        raw_text,
                        schema_type=schema_type,
                        allowed_gs=allowed_gs,
                        allowed_exams=allowed_exams,
                    )
                    # Success!
                    record_ai_cost(provider, model, prompt, raw_text)
                    print(f"[AI ENGINE] ✅ Item answered by model: '{model}' ({provider.upper()})")
                    log_model_telemetry(bot_name, model, provider, "PASS")
                    return parsed_data, provider, model

                except Exception as ex:
                    err_str = sanitize_error_message(str(ex))
                    last_err_msg = err_str
                    print(f"[AI ENGINE] ⚠️ Failure on {model_key} (attempt {attempt}/2): {err_str[:160]}")

                    # Entry 12 S1: Runtime detection of model not found / invalid model
                    err_lower = err_str.lower()
                    is_bad_model = any(k in err_lower for k in [
                        "model not found",
                        "invalid model",
                        "model_not_found",
                        "does not exist",
                        "no such model",
                        "unknown model",
                        "not in the provider's models list",
                        "http 404",
                    ])
                    if is_bad_model:
                        print(f"[AI ENGINE] ❌ {model_key} is invalid/not found at runtime. Marking bad for remainder of run.")
                        self.skipped_models.add(model_key)
                        log_incident("ai_client_runtime_model_check", f"{model_key} returned invalid model error: {err_str[:120]}")
                        log_model_telemetry(bot_name, model, provider, "FAIL", err_str)
                        break

                    if attempt == 1:
                        print(f"[AI ENGINE] Retrying {model_key} once...")
                        time.sleep(1)
                    else:
                        print(f"[AI ENGINE] ❌ {model_key} failed after retry. Skipping model for remainder of run.")
                        self.skipped_models.add(model_key)
                        log_model_telemetry(bot_name, model, provider, "FAIL", err_str)
                        break

        # If everything in the chain failed
        clean_last_err = sanitize_error_message(last_err_msg)
        fatal_msg = f"All configured AI models failed to provide usable output ({clean_last_err}). Skipping item; never writing guessed tags."
        log_incident(bot_name, fatal_msg, attempt=2)
        print(f"[AI ENGINE] 🛑 {fatal_msg}")
        return None, None, None

    def generate_text_with_fallback(
        self,
        prompt: str,
        system_prompt: str = "",
        bot_name: str = "general_bot",
    ) -> Tuple[Optional[str], Optional[str], Optional[str]]:
        """
        Execute text prompt against provider chain with 1 retry per model,
        skips a failing model for the remainder of the run, and logs which model answered.
        Returns: (text_content, provider_name, model_name)
        If all models fail: logs incident, returns (None, None, None).
        """
        if is_daily_budget_exceeded():
            cap = float(os.environ.get("DAILY_AI_BUDGET_USD", "1.00"))
            curr = get_daily_ai_cost()
            warn = f"Daily AI budget cap reached (${curr:.4f} >= ${cap:.2f} USD). Halting AI generation for '{bot_name}'."
            log_incident(bot_name, warn)
            print(f"[AI ENGINE] 🛑 {warn}")
            return None, None, None

        candidates = self.get_candidate_chain()
        if not candidates:
            err = "No AI candidates available (all providers missing keys or chain empty)."
            log_incident(bot_name, err)
            print(f"[AI ENGINE] 🛑 {err}")
            return None, None, None

        # Check if all models in chain have already been skipped
        active_candidates = [c for c in candidates if f"{c[0]}:{c[1]}" not in self.skipped_models]
        if not active_candidates:
            fatal_msg = "All configured AI models have been skipped due to prior failures in this run. Skipping item; never writing guessed content."
            log_incident(bot_name, fatal_msg, attempt=1)
            print(f"[AI ENGINE] 🛑 {fatal_msg}")
            return None, None, None

        last_err_msg = "all candidate models failed or skipped"

        for provider, model in candidates:
            model_key = f"{provider}:{model}"
            if model_key in self.skipped_models:
                print(f"[AI ENGINE] ⏭️ Skipping {model_key} (previously skipped in this run)")
                continue

            print(f"[AI ENGINE] Calling {provider.upper()} (model: {model})...")

            for attempt in (1, 2):
                try:
                    raw_text = self._call_raw_provider(provider, model, prompt, system_prompt)
                    if not raw_text or not raw_text.strip():
                        raise ValueError(f"Empty or whitespace output from {model_key}")

                    clean_text = raw_text.strip()
                    record_ai_cost(provider, model, prompt, clean_text)
                    print(f"[AI ENGINE] ✅ Item answered by model: '{model}' ({provider.upper()})")
                    log_model_telemetry(bot_name, model, provider, "PASS")
                    return clean_text, provider, model

                except Exception as ex:
                    err_str = sanitize_error_message(str(ex))
                    last_err_msg = err_str
                    print(f"[AI ENGINE] ⚠️ Failure on {model_key} (attempt {attempt}/2): {err_str[:160]}")

                    # Entry 12 S1: Runtime detection of model not found / invalid model
                    err_lower = err_str.lower()
                    is_bad_model = any(k in err_lower for k in [
                        "model not found",
                        "invalid model",
                        "model_not_found",
                        "does not exist",
                        "no such model",
                        "unknown model",
                        "not in the provider's models list",
                        "http 404",
                    ])
                    if is_bad_model:
                        print(f"[AI ENGINE] ❌ {model_key} is invalid/not found at runtime. Marking bad for remainder of run.")
                        self.skipped_models.add(model_key)
                        log_incident("ai_client_runtime_model_check", f"{model_key} returned invalid model error: {err_str[:120]}")
                        log_model_telemetry(bot_name, model, provider, "FAIL", err_str)
                        break

                    if attempt == 1:
                        print(f"[AI ENGINE] Retrying {model_key} once...")
                        time.sleep(1)
                    else:
                        print(f"[AI ENGINE] ❌ {model_key} failed after retry. Skipping model for remainder of run.")
                        self.skipped_models.add(model_key)
                        log_model_telemetry(bot_name, model, provider, "FAIL", err_str)
                        break

        # If everything in the chain failed
        clean_last_err = sanitize_error_message(last_err_msg)
        fatal_msg = f"All configured AI models failed to generate usable text ({clean_last_err}). Skipping item; never writing guessed content."
        log_incident(bot_name, fatal_msg, attempt=2)
        print(f"[AI ENGINE] 🛑 {fatal_msg}")
        return None, None, None


_GLOBAL_AI_CLIENT: Optional[MultiProviderAIClient] = None


def get_ai_client(skip_startup_check: bool = False, max_calls_per_run: Optional[int] = None, force_new: bool = False) -> MultiProviderAIClient:
    """Return shared MultiProviderAIClient singleton for the run (or fresh instance if force_new=True)."""
    global _GLOBAL_AI_CLIENT
    if force_new or _GLOBAL_AI_CLIENT is None:
        _GLOBAL_AI_CLIENT = MultiProviderAIClient(skip_startup_model_check=skip_startup_check, max_calls_per_run=max_calls_per_run)
    return _GLOBAL_AI_CLIENT


def generate_text(prompt: str, system_prompt: str = "", bot_name: str = "general_bot") -> str:
    """Convenience helper to generate text across the multi-provider chain."""
    client = get_ai_client()
    text, provider, model = client.generate_text_with_fallback(prompt, system_prompt=system_prompt, bot_name=bot_name)
    if not text:
        return ""
    return text
