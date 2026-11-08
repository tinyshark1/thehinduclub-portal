"""
The Hindu Club — Multi-Provider AI Client Hardening Unit Tests
==============================================================
Validates:
1. Gemini authentication via 'x-goog-api-key' header (never in URL).
2. Error sanitization (stripping API keys, secrets, user tokens, and full URLs).
3. Graceful handling when all models in the provider chain are skipped (no UnboundLocalError).
4. Startup model check fails loudly on bad model IDs when skip_startup_check=False.
5. Max API call cap enforcement per bot run.
"""

import os
import sys
import json
import unittest
from pathlib import Path
from unittest.mock import patch, MagicMock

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

# Add project root to sys.path
sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), "..")))
sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), "../scripts")))

from scripts.ai_client import (
    MultiProviderAIClient,
    get_ai_client,
    sanitize_error_message,
    log_incident,
    VALID_GS_TAGS,
    VALID_EXAM_TAGS,
)


import tempfile

class TestMultiProviderAIClientHardening(unittest.TestCase):
    """Test suite for AI client security and reliability hardening."""

    def setUp(self):
        self.orig_env = os.environ.copy()
        os.environ["NVIDIA_API_KEY"] = "nvapi-test-nvidia-key-1234567890123"
        os.environ["DEEPSEEK_API_KEY"] = "sk-test-deepseek-key-1234567890123"
        os.environ["OPENROUTER_API_KEY"] = "sk-or-v1-test-openrouter-key-123456789"
        os.environ["GEMINI_API_KEY"] = "AIzaSyDummyGeminiKeyForTestingPurposes12345"
        os.environ["ANTHROPIC_API_KEY"] = "sk-ant-api03-testanthropictoken-1234567890"

        self.temp_dir = tempfile.TemporaryDirectory()
        self.mock_scratch = Path(self.temp_dir.name)
        self.patchers = [
            patch("scripts.ai_client.SCRATCH_DIR", self.mock_scratch),
            patch("scripts.ai_client.INCIDENTS_FILE", self.mock_scratch / "autonomous_incidents.json"),
            patch("scripts.ai_client.HEALTH_REPORT_FILE", self.mock_scratch / "health_report.json"),
            patch("scripts.ai_client.BUDGET_TRACKER_FILE", self.mock_scratch / "ai_daily_budget_tracker.json"),
        ]
        for p in self.patchers:
            p.start()

    def tearDown(self):
        for p in self.patchers:
            p.stop()
        self.temp_dir.cleanup()
        os.environ.clear()
        os.environ.update(self.orig_env)

    def test_sanitize_error_message_strips_keys_and_urls(self):
        """Verify error messages redact secrets, tokens, user IDs, and URLs."""
        raw_msg = (
            "HTTP 404 from https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=AIzaSyDummyGeminiKeyForTestingPurposes12345 "
            "with user_id=user_3KYuEQ9awo3CLka8ZssaRZZPWdY and token sk-ant-api03-testanthropictoken-1234567890 and Bearer sk-test-bearer-token-12345"
        )
        sanitized = sanitize_error_message(raw_msg)

        # Keys and tokens must be absent
        self.assertNotIn("AIzaSyDummyGeminiKeyForTestingPurposes12345", sanitized)
        self.assertNotIn("sk-ant-api03-testanthropictoken-1234567890", sanitized)
        self.assertNotIn("sk-test-bearer-token-12345", sanitized)
        self.assertNotIn("user_3KYuEQ9awo3CLka8ZssaRZZPWdY", sanitized)

        # Full URL must be stripped
        self.assertNotIn("https://generativelanguage.googleapis.com", sanitized)
        self.assertIn("[URL]", sanitized)
        self.assertIn("[REDACTED_USER]", sanitized)

    @patch("scripts.ai_client.requests.post")
    def test_gemini_request_uses_header_not_url_parameter(self, mock_post):
        """Verify Gemini call passes API key in x-goog-api-key header and NOT in request URL."""
        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = {
            "candidates": [{"content": {"parts": [{"text": '{"result": "ok"}'}]}}]
        }
        mock_post.return_value = mock_resp

        client = MultiProviderAIClient(skip_startup_model_check=True)
        res = client._call_raw_provider("gemini", "gemini-1.5-flash", "test prompt")

        self.assertEqual(res, '{"result": "ok"}')
        self.assertTrue(mock_post.called)

        call_args, call_kwargs = mock_post.call_args
        target_url = call_args[0]
        headers = call_kwargs.get("headers", {})

        # URL must not contain the API key or 'key='
        self.assertNotIn("?key=", target_url)
        self.assertNotIn("&key=", target_url)
        self.assertNotIn(os.environ["GEMINI_API_KEY"], target_url)

        # Header must contain x-goog-api-key
        self.assertIn("x-goog-api-key", headers)
        self.assertEqual(headers["x-goog-api-key"], os.environ["GEMINI_API_KEY"])

    @patch("scripts.ai_client.requests.get")
    def test_gemini_startup_validation_uses_header_not_url(self, mock_get):
        """Verify Gemini startup model validation sends key in header and never in URL."""
        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = {
            "models": [{"name": "models/gemini-1.5-flash"}]
        }
        mock_get.return_value = mock_resp

        os.environ["AI_PROVIDER_ORDER"] = "gemini"
        client = MultiProviderAIClient(skip_startup_model_check=False)

        self.assertTrue(mock_get.called)
        call_args, call_kwargs = mock_get.call_args
        target_url = call_args[0]
        headers = call_kwargs.get("headers", {})

        self.assertNotIn("?key=", target_url)
        self.assertNotIn(os.environ["GEMINI_API_KEY"], target_url)
        self.assertIn("x-goog-api-key", headers)
        self.assertEqual(headers["x-goog-api-key"], os.environ["GEMINI_API_KEY"])

    def test_all_models_skipped_avoids_unbound_local_error(self):
        """Verify when all candidate models were previously skipped, no UnboundLocalError occurs."""
        client = MultiProviderAIClient(skip_startup_model_check=True)
        candidates = client.get_candidate_chain()
        self.assertTrue(len(candidates) > 0)

        # Pre-skip every candidate model in chain
        for provider, model in candidates:
            client.skipped_models.add(f"{provider}:{model}")

        # Must not raise UnboundLocalError; must log incident and return (None, None, None)
        try:
            data, prov, mod = client.generate_json_with_fallback(
                prompt="test prompt",
                bot_name="test_bot",
            )
            self.assertIsNone(data)
            self.assertIsNone(prov)
            self.assertIsNone(mod)
        except UnboundLocalError:
            self.fail("generate_json_with_fallback raised UnboundLocalError when all models skipped!")

    @patch.object(MultiProviderAIClient, "_call_raw_provider")
    def test_all_models_fail_avoids_unbound_local_error(self, mock_raw):
        """Verify when all models throw unexpected exceptions, it exits gracefully without UnboundLocalError."""
        mock_raw.side_effect = RuntimeError("API server offline")
        client = MultiProviderAIClient(skip_startup_model_check=True)

        try:
            data, prov, mod = client.generate_json_with_fallback(
                prompt="test prompt",
                bot_name="test_bot",
            )
            self.assertIsNone(data)
            self.assertIsNone(prov)
            self.assertIsNone(mod)
        except UnboundLocalError:
            self.fail("generate_json_with_fallback raised UnboundLocalError on complete chain failure!")

    @patch("scripts.ai_client.requests.get")
    def test_startup_check_fails_on_bad_model_id(self, mock_get):
        """Verify startup model check raises RuntimeError naming bad model ID when model not in list."""
        mock_resp = MagicMock()
        mock_resp.status_code = 200
        # Return only standard models, not our bad one
        mock_resp.json.return_value = {
            "data": [{"id": "deepseek-flash"}, {"id": "deepseek-reasoner"}]
        }
        mock_get.return_value = mock_resp

        os.environ["AI_PROVIDER_ORDER"] = "deepseek"
        os.environ["DEEPSEEK_MODEL"] = "non-existent-bad-model-id"

        with self.assertRaises(RuntimeError) as ctx:
            MultiProviderAIClient(skip_startup_model_check=False)

        self.assertIn("Bad model ID 'non-existent-bad-model-id'", str(ctx.exception))

    def test_max_calls_per_run_enforced(self):
        """Verify that client halts when max_calls_per_run is reached."""
        client = MultiProviderAIClient(skip_startup_model_check=True, max_calls_per_run=3)
        client.call_count = 3

        with self.assertRaises(RuntimeError) as ctx:
            client._call_raw_provider("deepseek", "deepseek-flash", "hello")

        self.assertIn("API call cap reached", str(ctx.exception))

    @patch("scripts.ai_client.time.sleep")
    @patch.object(MultiProviderAIClient, "_call_raw_provider")
    def test_model_fallback_first_two_providers_fail_third_answers(self, mock_raw, mock_sleep):
        """
        Simulate failures of first two providers (DeepSeek, OpenRouter) and verify:
        1. DeepSeek fails (attempts 1 & 2), and gets skipped for rest of run.
        2. OpenRouter fails (attempts 1 & 2), and gets skipped for rest of run.
        3. Gemini answers with valid response.
        4. Model answering the item is logged and returned.
        5. Subsequent calls skip DeepSeek and OpenRouter models immediately.
        6. Strictly NO API key is printed or logged.
        """
        os.environ["AI_PROVIDER_ORDER"] = "deepseek,openrouter,gemini,claude"
        os.environ["DEEPSEEK_MODEL"] = "deepseek-flash"
        os.environ["OPENROUTER_MODEL"] = "nvidia/nemotron-3-ultra-550b-a55b:free"
        os.environ["GEMINI_MODEL"] = "gemini-1.5-flash"

        call_history = []

        def side_effect(provider, model, prompt, system_prompt=""):
            call_history.append((provider, model))
            if provider == "deepseek":
                # Simulated server error
                raise RuntimeError("DeepSeek server 500 internal error")
            elif provider == "openrouter":
                # Simulated 429 rate limit
                raise RuntimeError("HTTP 429: Rate limit exceeded")
            elif provider == "gemini":
                # Gemini succeeds!
                return "Valid UPSC editorial analysis content generated by Gemini."
            raise ValueError(f"Unexpected provider {provider}")

        mock_raw.side_effect = side_effect

        client = MultiProviderAIClient(skip_startup_model_check=True)

        # First item execution
        text, provider, model = client.generate_text_with_fallback("Analyze editorial", bot_name="test_bot")

        # 1. Assert third provider (Gemini) answered successfully
        self.assertEqual(provider, "gemini")
        self.assertEqual(model, "gemini-1.5-flash")
        self.assertIn("Valid UPSC editorial analysis", text)

        # 2. Verify retry behavior: DeepSeek tried twice, OpenRouter tried twice, Gemini tried once
        expected_calls = [
            ("deepseek", "deepseek-flash"),
            ("deepseek", "deepseek-flash"),
            ("openrouter", "nvidia/nemotron-3-ultra-550b-a55b:free"),
            ("openrouter", "nvidia/nemotron-3-ultra-550b-a55b:free"),
            ("gemini", "gemini-1.5-flash"),
        ]
        self.assertEqual(call_history, expected_calls)

        # 3. Verify failing models are recorded in skipped_models for rest of run
        self.assertIn("deepseek:deepseek-flash", client.skipped_models)
        self.assertIn("openrouter:nvidia/nemotron-3-ultra-550b-a55b:free", client.skipped_models)
        self.assertNotIn("gemini:gemini-1.5-flash", client.skipped_models)

        # 4. Verify subsequent call in same run skips DeepSeek and OpenRouter immediately
        call_history.clear()
        text2, prov2, mod2 = client.generate_text_with_fallback("Analyze second article", bot_name="test_bot")
        self.assertEqual(prov2, "gemini")
        self.assertEqual(call_history, [("gemini", "gemini-1.5-flash")])

        # 5. Strictly verify NO API key was logged into scratch artifacts
        for filepath in self.mock_scratch.glob("*.json"):
            with open(filepath, "r", encoding="utf-8") as f:
                content = f.read()
                self.assertNotIn(os.environ["DEEPSEEK_API_KEY"], content)
                self.assertNotIn(os.environ["OPENROUTER_API_KEY"], content)
                self.assertNotIn(os.environ["GEMINI_API_KEY"], content)
                self.assertNotIn(os.environ["ANTHROPIC_API_KEY"], content)

    @patch("scripts.ai_client.time.sleep")
    @patch.object(MultiProviderAIClient, "_call_raw_provider")
    def test_model_fallback_json_first_two_fail_third_answers(self, mock_raw, mock_sleep):
        """Verify generate_json_with_fallback also moves to third provider when first two fail."""
        os.environ["AI_PROVIDER_ORDER"] = "deepseek,openrouter,gemini"
        os.environ["DEEPSEEK_MODEL"] = "deepseek-flash"
        os.environ["OPENROUTER_MODEL"] = "nvidia/nemotron-3-ultra-550b-a55b:free"
        os.environ["GEMINI_MODEL"] = "gemini-1.5-flash"

        call_history = []

        valid_json_response = json.dumps([
            {
                "title": "Judicial Reforms and Pendency",
                "gs_paper": "GS2",
                "exams": ["UPSC", "UPPSC"],
                "recommendation": "MUST_READ",
                "notes_hi": "न्यायिक सुधारों और मामलों के त्वरित निस्तारण पर सर्वोच्च न्यायालय का रुख।",
                "notes_en": "Supreme court stance on judicial accountability and pending arrears.",
            }
        ])

        def side_effect(provider, model, prompt, system_prompt=""):
            call_history.append((provider, model))
            if provider == "deepseek":
                raise ConnectionError("DeepSeek connection refused")
            elif provider == "openrouter":
                # Returns invalid/empty output
                return "   "
            elif provider == "gemini":
                return valid_json_response
            raise ValueError(f"Unexpected provider {provider}")

        mock_raw.side_effect = side_effect

        client = MultiProviderAIClient(skip_startup_model_check=True)
        data, provider, model = client.generate_json_with_fallback(
            prompt="Analyze headline JSON",
            schema_type="headline_analysis",
            bot_name="test_bot",
        )

        self.assertIsNotNone(data)
        self.assertEqual(len(data), 1)
        self.assertEqual(provider, "gemini")
        self.assertEqual(model, "gemini-1.5-flash")
        self.assertIn("deepseek:deepseek-flash", client.skipped_models)
        self.assertIn("openrouter:nvidia/nemotron-3-ultra-550b-a55b:free", client.skipped_models)

    @patch("scripts.ai_client.time.sleep")
    @patch.object(MultiProviderAIClient, "_call_raw_provider")
    def test_all_models_fail_generate_text_returns_empty_and_logs_incident(self, mock_raw, mock_sleep):
        """Verify generate_text returns empty string and logs incident when all models fail."""
        mock_raw.side_effect = RuntimeError("All providers offline")
        client = MultiProviderAIClient(skip_startup_model_check=True)

        text, prov, mod = client.generate_text_with_fallback("Prompt", bot_name="test_bot")
        self.assertIsNone(text)
        self.assertIsNone(prov)
        self.assertIsNone(mod)

        # Verify incident was logged
        incidents_file = self.mock_scratch / "autonomous_incidents.json"
        self.assertTrue(incidents_file.exists())
        with open(incidents_file, "r", encoding="utf-8") as f:
            incidents = json.load(f)
        self.assertTrue(len(incidents) >= 1)
        self.assertEqual(incidents[-1]["component"], "test_bot")

    @patch("scripts.ai_client.time.sleep")
    @patch.object(MultiProviderAIClient, "_call_raw_provider")
    def test_fallback_chain_default_order_and_fallthrough_no_secrets_printed(self, mock_raw, mock_sleep):
        """
        Verify the verified fallback chain order:
        NVIDIA direct (3 models) -> OpenRouter Nemotron (3 models) ->
        DeepSeek Flash (deepseek) -> Google (gemini-1.5-flash) -> Claude (safety net)
        1. Order matches exactly (9 candidates).
        2. Failing provider is logged and skipped, falling through to the next candidate.
        3. Never fills in a fake result.
        4. Strictly NO API key is printed or logged.
        """
        # Ensure all 5 provider keys are set in environment
        os.environ["NVIDIA_API_KEY"] = "nvapi-test-nvidia-key-1234567890123"
        os.environ["GEMINI_API_KEY"] = "AIzaSyTestGeminiSecretKey1234567890123"
        os.environ["OPENROUTER_API_KEY"] = "sk-or-v1-testopenroutersecretkey1234567"
        os.environ["DEEPSEEK_API_KEY"] = "sk-ds-testdeepseeksecretkey1234567890"
        os.environ["ANTHROPIC_API_KEY"] = "sk-ant-testclaudesecretkey1234567890123"
        os.environ.pop("AI_PROVIDER_ORDER", None)
        os.environ.pop("AI_PROVIDER", None)
        os.environ.pop("NVIDIA_MODEL", None)
        os.environ.pop("OPENROUTER_MODEL", None)
        os.environ.pop("DEEPSEEK_MODEL", None)
        os.environ.pop("GEMINI_MODEL", None)

        client = MultiProviderAIClient(skip_startup_model_check=True)
        candidates = client.get_candidate_chain()

        expected_chain = [
            ("nvidia", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning"),
            ("nvidia", "nvidia/nemotron-3.5-lightning-30b-a3b"),
            ("nvidia", "nvidia/nemotron-3-ultra-550b-a55b"),
            ("openrouter", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning:free"),
            ("openrouter", "nvidia/nemotron-3.5-lightning:free"),
            ("openrouter", "nvidia/nemotron-3-ultra-550b-a55b:free"),
            ("deepseek", "deepseek-flash"),
            ("gemini", "gemini-1.5-flash"),
            ("claude", "claude-3-5-haiku-20241022"),
        ]
        self.assertEqual(candidates, expected_chain)
        self.assertEqual(len(candidates), 9)

        # Simulate the first 7 failing, and 8th (Gemini) answering
        call_history = []
        def side_effect(provider, model, prompt, system_prompt=""):
            call_history.append((provider, model))
            if (provider, model) in [
                ("nvidia", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning"),
                ("nvidia", "nvidia/nemotron-3.5-lightning-30b-a3b"),
                ("nvidia", "nvidia/nemotron-3-ultra-550b-a55b"),
                ("openrouter", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning:free"),
                ("openrouter", "nvidia/nemotron-3.5-lightning:free"),
                ("openrouter", "nvidia/nemotron-3-ultra-550b-a55b:free"),
                ("deepseek", "deepseek-flash"),
            ]:
                raise RuntimeError(f"{provider} ({model}) simulated upstream outage")
            elif provider == "gemini":
                return "Valid UPSC answer synthesized by Gemini 1.5 Flash."
            raise ValueError(f"Unexpected provider {provider}")

        mock_raw.side_effect = side_effect

        text, prov, mod = client.generate_text_with_fallback("Test Prompt", bot_name="chain_bot")
        self.assertEqual(prov, "gemini")
        self.assertEqual(mod, "gemini-1.5-flash")
        self.assertIn("Valid UPSC answer", text)

        # Verify call order and 2-attempt retries for each failing candidate (7 failing * 2 = 14 + 1 success = 15)
        self.assertEqual(call_history[0], ("nvidia", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning"))
        self.assertEqual(call_history[1], ("nvidia", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning"))
        self.assertEqual(call_history[2], ("nvidia", "nvidia/nemotron-3.5-lightning-30b-a3b"))
        self.assertEqual(call_history[3], ("nvidia", "nvidia/nemotron-3.5-lightning-30b-a3b"))
        self.assertEqual(call_history[4], ("nvidia", "nvidia/nemotron-3-ultra-550b-a55b"))
        self.assertEqual(call_history[5], ("nvidia", "nvidia/nemotron-3-ultra-550b-a55b"))
        self.assertEqual(call_history[6], ("openrouter", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning:free"))
        self.assertEqual(call_history[7], ("openrouter", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning:free"))
        self.assertEqual(call_history[8], ("openrouter", "nvidia/nemotron-3.5-lightning:free"))
        self.assertEqual(call_history[9], ("openrouter", "nvidia/nemotron-3.5-lightning:free"))
        self.assertEqual(call_history[10], ("openrouter", "nvidia/nemotron-3-ultra-550b-a55b:free"))
        self.assertEqual(call_history[11], ("openrouter", "nvidia/nemotron-3-ultra-550b-a55b:free"))
        self.assertEqual(call_history[12], ("deepseek", "deepseek-flash"))
        self.assertEqual(call_history[13], ("deepseek", "deepseek-flash"))
        self.assertEqual(call_history[14], ("gemini", "gemini-1.5-flash"))

        # Verify no keys were leaked
        for filepath in self.mock_scratch.glob("*.json"):
            with open(filepath, "r", encoding="utf-8") as f:
                content = f.read()
                self.assertNotIn("nvapi-test-nvidia-key-1234567890123", content)
                self.assertNotIn("AIzaSyTestGeminiSecretKey1234567890123", content)
                self.assertNotIn("sk-or-v1-testopenroutersecretkey1234567", content)
                self.assertNotIn("sk-ds-testdeepseeksecretkey1234567890", content)
                self.assertNotIn("sk-ant-testclaudesecretkey1234567890123", content)

    @patch("scripts.ai_client.time.sleep")
    @patch.object(MultiProviderAIClient, "_call_raw_provider")
    def test_bad_deepseek_model_returns_gemini_result(self, mock_raw, mock_sleep):
        """Task 1: When DeepSeek has a bad model ID or fails, log it and try next; returns Gemini result."""
        os.environ["AI_PROVIDER"] = "deepseek"
        os.environ["DEEPSEEK_MODEL"] = "bad-model-id-deepseek-broken"
        os.environ["GEMINI_MODEL"] = "gemini-1.5-flash"
        os.environ["DEEPSEEK_API_KEY"] = "sk-ds-dummy-key"
        os.environ["GEMINI_API_KEY"] = "AIzaSyDummyGeminiKey"

        def side_effect(provider, model, prompt, system_prompt=""):
            if provider == "deepseek":
                raise RuntimeError(f"Bad model ID '{model}' not found on DeepSeek")
            elif provider == "gemini":
                return "Gemini valid response for UPSC syllabus topic."
            raise ValueError(f"Unexpected provider: {provider}")

        mock_raw.side_effect = side_effect
        client = MultiProviderAIClient(skip_startup_model_check=True)
        text, provider, model = client.generate_text_with_fallback("Explain Article 21", bot_name="pib_bot")

        self.assertEqual(provider, "gemini")
        self.assertEqual(model, "gemini-1.5-flash")
        self.assertIn("Gemini valid response", text)
        self.assertIn("deepseek:bad-model-id-deepseek-broken", client.skipped_models)

    def test_provider_order_config_and_client(self):
        """Task 2: Assert default provider order is nvidia, openrouter, deepseek, gemini, claude."""
        import scripts.config as cfg
        self.assertEqual(cfg.AI_PROVIDER_ORDER, "nvidia,openrouter,deepseek,gemini,claude")

        os.environ.pop("AI_PROVIDER_ORDER", None)
        os.environ.pop("AI_PROVIDER", None)
        client = MultiProviderAIClient(skip_startup_model_check=True)
        self.assertEqual(client.providers_chain, ["nvidia", "openrouter", "deepseek", "gemini", "claude"])

    def test_missing_key_skips_provider(self):
        """Task 4: A missing API key skips that provider entirely from candidates."""
        os.environ.pop("GEMINI_API_KEY", None)
        os.environ["DEEPSEEK_API_KEY"] = "sk-ds-test-key"
        os.environ["OPENROUTER_API_KEY"] = "sk-or-test-key"
        os.environ["ANTHROPIC_API_KEY"] = "sk-ant-test-key"

        client = MultiProviderAIClient(skip_startup_model_check=True)
        candidates = client.get_candidate_chain()
        providers = [p for p, _ in candidates]
        self.assertNotIn("gemini", providers)
        self.assertIn("openrouter", providers)
        self.assertIn("deepseek", providers)

    def test_daily_ai_budget_cap_stops_generation(self):
        """Task 5: When daily budget meets or exceeds DAILY_AI_BUDGET_USD, stop and log it."""
        from scripts.ai_client import is_daily_budget_exceeded, reset_daily_ai_cost

        os.environ["DAILY_AI_BUDGET_USD"] = "1.00"
        reset_daily_ai_cost(0.50)
        self.assertFalse(is_daily_budget_exceeded())

        # Exceed budget
        reset_daily_ai_cost(1.05)
        self.assertTrue(is_daily_budget_exceeded())

        client = MultiProviderAIClient(skip_startup_model_check=True)
        text, prov, mod = client.generate_text_with_fallback("Prompt", bot_name="budget_test_bot")
        self.assertIsNone(text)
        self.assertIsNone(prov)

        incidents_file = self.mock_scratch / "autonomous_incidents.json"
        self.assertTrue(incidents_file.exists())
        with open(incidents_file, "r", encoding="utf-8") as f:
            incidents = json.load(f)
        self.assertTrue(any("budget cap reached" in inc.get("error", "").lower() for inc in incidents))


    def test_free_models_cost_zero_and_tracker_remains_zero(self):
        """A5 Proof: 15 calls with free model (:free) record $0.00 spend and leave tracker at $0.00."""
        from scripts.ai_client import record_ai_cost, get_daily_ai_cost, reset_daily_ai_cost

        reset_daily_ai_cost(0.0)
        self.assertEqual(get_daily_ai_cost(), 0.0)

        for _ in range(15):
            cost = record_ai_cost(
                provider="openrouter",
                model="meta-llama/llama-3.3-70b-instruct:free",
                prompt_text="Detailed UPSC prompt with extensive analytical instructions",
                output_text="Exhaustive high-yield editorial analysis with 2000 words content",
            )
            self.assertEqual(cost, 0.0)

        self.assertEqual(get_daily_ai_cost(), 0.0)

    def test_paid_model_call_increments_tracker(self):
        """A5 Proof: calling a paid model accurately estimates tokens and increments daily spend tracker."""
        from scripts.ai_client import record_ai_cost, get_daily_ai_cost, reset_daily_ai_cost

        reset_daily_ai_cost(0.0)
        self.assertEqual(get_daily_ai_cost(), 0.0)

        cost = record_ai_cost(
            provider="deepseek",
            model="deepseek-chat",
            prompt_text="Prompt " * 500,
            output_text="Response " * 1000,
        )
        self.assertGreater(cost, 0.0)
        self.assertAlmostEqual(get_daily_ai_cost(), cost, places=4)

    def test_default_openrouter_models_are_valid_free(self):
        """E24-5 / E23-1: Default OpenRouter models in config and ai_client must end in :free and exclude bad IDs."""
        import scripts.config as cfg
        from scripts.ai_client import is_free_model

        bad_models = {"poolside/laguna-s-2.1:free", "deepseek/deepseek-v4-flash"}
        configured = [m.strip() for m in cfg.OPENROUTER_MODEL.split(",") if m.strip()]
        self.assertTrue(len(configured) > 0)
        for m in configured:
            self.assertNotIn(m, bad_models, f"Config contains banned/bad model: {m}")
            self.assertTrue(is_free_model("openrouter", m), f"Model {m} is not recognized as a zero-cost free model")

    def test_nvidia_free_model_allowlist(self):
        """E25-6: is_free_model accepts allowlisted NVIDIA models and rejects others."""
        from scripts.ai_client import is_free_model

        self.assertTrue(is_free_model("nvidia", "nvidia/nemotron-3-ultra-550b-a55b"))
        self.assertTrue(is_free_model("nvidia", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning"))
        self.assertTrue(is_free_model("nvidia", "nvidia/nemotron-3.5-lightning-30b-a3b"))
        self.assertFalse(is_free_model("nvidia", "nvidia/some-other-model"))
        self.assertFalse(is_free_model("nvidia", "meta/llama-3.1-70b-instruct"))

    @patch("requests.post")
    def test_non_allowlisted_nvidia_model_raises_and_never_reaches_post(self, mock_post):
        """E25-6: A non-allowlisted NVIDIA model raises RuntimeError and never calls requests.post."""
        client = MultiProviderAIClient(skip_startup_model_check=True)
        with self.assertRaises(RuntimeError) as ctx:
            client._call_raw_provider("nvidia", "nvidia/some-other-model", "test prompt")

        self.assertIn("not a verified free model", str(ctx.exception))
        mock_post.assert_not_called()

if __name__ == "__main__":
    unittest.main()
