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
            "data": [{"id": "deepseek-chat"}, {"id": "deepseek-reasoner"}]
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
            client._call_raw_provider("deepseek", "deepseek-chat", "hello")

        self.assertIn("API call cap reached", str(ctx.exception))


if __name__ == "__main__":
    unittest.main()
