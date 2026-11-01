import os
import unittest
from unittest.mock import patch, MagicMock
from datetime import datetime, timezone, timedelta

from scripts.ai_client import (
    MultiProviderAIClient,
    reset_openrouter_models_cache,
    is_free_model,
)
from scripts.schedule_day import (
    generate_slot_2030_mains_q,
    generate_slot_1200_explained,
    generate_slot_1600_editorial_3,
    fetch_explained_articles,
    fetch_editorial_3_articles,
    IST,
)


class TestSchedulerModelsAndFeeds(unittest.TestCase):
    def setUp(self):
        reset_openrouter_models_cache()
        self.orig_env = dict(os.environ)

    def tearDown(self):
        os.environ.clear()
        os.environ.update(self.orig_env)
        reset_openrouter_models_cache()

    @patch("scripts.ai_client.requests.get")
    @patch.object(MultiProviderAIClient, "_call_raw_provider")
    def test_unlisted_model_dropped_valid_free_model_called_zero_cost_guarded(self, mock_raw, mock_get):
        """
        S4.1: Mock /models with one good free ID and one paid ID; configure bad/model:free,good/model:free.
        Assert bad ID is skipped, good ID is called, run finishes, and nothing paid is ever called.
        """
        # Mock OpenRouter /models response
        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = {
            "data": [
                {
                    "id": "good/model:free",
                    "pricing": {"prompt": "0", "completion": "0"},
                },
                {
                    "id": "paid/model:paid",
                    "pricing": {"prompt": "0.0001", "completion": "0.0002"},
                },
            ]
        }
        mock_get.return_value = mock_resp

        os.environ["AI_PROVIDER_ORDER"] = "openrouter"
        os.environ["OPENROUTER_MODEL"] = "bad/model:free,good/model:free"
        os.environ["OPENROUTER_API_KEY"] = "sk-or-v1-testkey12345678"

        client = MultiProviderAIClient(skip_startup_model_check=False)

        # Assert bad/model:free was dropped during model registry validation
        openrouter_models = client.models_by_provider.get("openrouter", [])
        self.assertNotIn("bad/model:free", openrouter_models)
        self.assertIn("good/model:free", openrouter_models)
        self.assertNotIn("paid/model:paid", openrouter_models)

        # Mock API response for call
        mock_raw.return_value = "Test response content from good model"

        res, prov, model = client.generate_text_with_fallback("Draft an editorial snippet")

        # Assert good model was called and succeeded
        self.assertEqual(res, "Test response content from good model")
        self.assertEqual(prov, "openrouter")
        self.assertEqual(model, "good/model:free")

        # Verify calls made to _call_raw_provider: only good/model:free, never bad or paid
        called_models = [call.args[1] for call in mock_raw.call_args_list]
        self.assertEqual(called_models, ["good/model:free"])

    @patch.object(MultiProviderAIClient, "_call_raw_provider")
    def test_runtime_invalid_model_fails_over_to_next_candidate(self, mock_raw):
        """
        S4.2: Mock the first call failing with 'invalid model' and the second succeeding;
        assert fallback works and bad model is blacklisted for run.
        """
        os.environ["AI_PROVIDER_ORDER"] = "openrouter"
        os.environ["OPENROUTER_MODEL"] = "model1:free,model2:free"
        os.environ["OPENROUTER_API_KEY"] = "sk-or-v1-testkey12345678"

        client = MultiProviderAIClient(skip_startup_model_check=True)

        # First call fails with invalid model runtime error, second succeeds
        mock_raw.side_effect = [
            RuntimeError("OpenRouter returned HTTP 400: Model 'model1:free' not found / invalid model"),
            "Successful synthesis from model2:free",
        ]

        res, prov, model = client.generate_text_with_fallback("Analyze governance impact")

        self.assertEqual(res, "Successful synthesis from model2:free")
        self.assertEqual(prov, "openrouter")
        self.assertEqual(model, "model2:free")
        # Assert model1 was blacklisted immediately
        self.assertIn("openrouter:model1:free", client.skipped_models)

    @patch("scripts.schedule_day.generate_text")
    def test_slot_2030_mains_q_no_name_error_returns_draft_payload(self, mock_gen_text):
        """
        S4.3: Run the 20:30 mains slot with fake posts (not dry run, AI mocked)
        and assert no NameError and a draft payload is returned.
        """
        mock_gen_text.return_value = "<h2>Mains Practice Question</h2><p>Critically examine the constitutional dimensions.</p>"

        fake_today_posts = [
            {
                "title": "Federalism and Fiscal Transfers",
                "link": "https://www.thehindu.com/opinion/editorial/fiscal-federalism",
                "paper": "The Hindu",
            }
        ]

        today_dt = datetime(2026, 10, 31, 20, 30, tzinfo=IST)
        result = generate_slot_2030_mains_q(today_dt, fake_today_posts, dry_run=False)

        self.assertIsNotNone(result)
        self.assertEqual(result["title"], "Daily Mains Answer Practice (Question & Answer Outline): 31 October 2026")
        self.assertIn("content", result)
        self.assertIn("Critically examine the constitutional dimensions", result["content"])
        self.assertIn("Mains Answer Practice", result["categories"])
        self.assertEqual(len(result["sources"]), 1)
        self.assertEqual(result["sources"][0]["title"], "Federalism and Fiscal Transfers")

    @patch("scripts.schedule_day.requests.get")
    def test_feed_403_fallback_to_the_hindu_for_explained_and_editorial_3(self, mock_get):
        """
        S4.4: Mock IE feed 403 and The Hindu feed 200;
        assert explained (12:00) and editorial_3 (16:00) get a source from fallback feeds.
        """
        sample_hindu_rss = """<?xml version="1.0" encoding="UTF-8"?>
        <rss version="2.0">
          <channel>
            <title>The Hindu</title>
            <item>
              <title>Understanding the National Semiconductor Mission</title>
              <link>https://www.thehindu.com/news/national/semiconductor-mission-explained/article123.ece</link>
              <description>A detailed explainer on India's chip fabrication incentives.</description>
              <pubDate>Sat, 31 Oct 2026 06:00:00 +0530</pubDate>
            </item>
            <item>
              <title>Reforming Criminal Procedure Laws</title>
              <link>https://www.thehindu.com/opinion/editorial/criminal-procedure-reform/article456.ece</link>
              <description>Judicial safeguards in investigation and trial procedures.</description>
              <pubDate>Sat, 31 Oct 2026 07:00:00 +0530</pubDate>
            </item>
            <item>
              <title>Urban Governance and Municipal Finance</title>
              <link>https://www.thehindu.com/opinion/op-ed/urban-governance/article789.ece</link>
              <description>Devolution of financial powers under the 74th Amendment.</description>
              <pubDate>Sat, 31 Oct 2026 08:00:00 +0530</pubDate>
            </item>
          </channel>
        </rss>"""

        def mock_requests_get(url, *args, **kwargs):
            resp = MagicMock()
            if "indianexpress.com" in url:
                resp.status_code = 403
                resp.content = b"403 Forbidden Cloudflare block"
            else:
                resp.status_code = 200
                resp.content = sample_hindu_rss.encode("utf-8")
            return resp

        mock_get.side_effect = mock_requests_get

        today_dt = datetime(2026, 10, 31, 12, 0, tzinfo=IST)

        # 1. Slot 12:00 Explained
        explained_result = generate_slot_1200_explained(today_dt, dry_run=True)
        self.assertIsNotNone(explained_result)
        self.assertEqual(explained_result["status"], "would_create")
        self.assertGreaterEqual(len(explained_result["sources"]), 1)
        self.assertIn("The Hindu", explained_result["sources"][0]["paper"])

        # 2. Slot 16:00 Editorial 3
        editorial_3_result = generate_slot_1600_editorial_3(today_dt, dry_run=True)
        self.assertIsNotNone(editorial_3_result)
        self.assertEqual(editorial_3_result["status"], "would_create")
        self.assertGreaterEqual(len(editorial_3_result["sources"]), 1)
        self.assertIn("The Hindu", editorial_3_result["sources"][0]["paper"])

    @patch("scripts.schedule_day.requests.get")
    def test_editorial_3_skips_used_links_even_if_feed_order_changed(self, mock_get):
        """
        F3: Feed order changed since morning (item order inverted/shifted),
        Editorial 3 still skips the two used links from morning's editorial_1 and editorial_2.
        """
        reordered_rss = """<?xml version="1.0" encoding="UTF-8"?>
        <rss version="2.0">
          <channel>
            <title>The Hindu Editorial</title>
            <item>
              <title>Morning Editorial 2 Topic</title>
              <link>https://www.thehindu.com/opinion/editorial/topic-two-morning</link>
            </item>
            <item>
              <title>Fresh Afternoon Editorial 3 Topic</title>
              <link>https://www.thehindu.com/opinion/editorial/topic-three-fresh</link>
            </item>
            <item>
              <title>Morning Editorial 1 Topic</title>
              <link>https://www.thehindu.com/opinion/editorial/topic-one-morning</link>
            </item>
          </channel>
        </rss>"""

        def mock_feed(url, *args, **kwargs):
            resp = MagicMock()
            if "indianexpress.com" in url:
                resp.status_code = 403
                resp.content = b"403 Forbidden"
            else:
                resp.status_code = 200
                resp.content = reordered_rss.encode("utf-8")
            return resp

        mock_get.side_effect = mock_feed

        today_posts = [
            {
                "id": 101,
                "type": "editorial_1",
                "slot": "2026-10-31_0730",
                "source_urls": ["https://www.thehindu.com/opinion/editorial/topic-one-morning"],
                "sources": [{"link": "https://www.thehindu.com/opinion/editorial/topic-one-morning"}],
            },
            {
                "id": 102,
                "type": "editorial_2",
                "slot": "2026-10-31_0830",
                "source_urls": ["https://www.thehindu.com/opinion/editorial/topic-two-morning"],
                "sources": [{"link": "https://www.thehindu.com/opinion/editorial/topic-two-morning"}],
            },
        ]

        today_dt = datetime(2026, 10, 31, 16, 0, tzinfo=IST)
        result = generate_slot_1600_editorial_3(today_dt, today_posts=today_posts, dry_run=True)

        self.assertIsNotNone(result)
        self.assertEqual(result["status"], "would_create")
        self.assertEqual(result["sources"][0]["link"], "https://www.thehindu.com/opinion/editorial/topic-three-fresh")
        self.assertEqual(result["sources"][0]["title"], "Fresh Afternoon Editorial 3 Topic")


    @patch("scripts.ai_client.requests.get")
    def test_paid_model_with_free_substring_rejected_and_dropped(self, mock_get):
        """
        F4: is_free_model rejects IDs like 'vendor/model-free-preview' that contain '-free'
        but do not end in ':free'. When /models is fetched, models with non-zero pricing
        are dropped from configured models.
        """
        # 1. Direct unit check on is_free_model
        self.assertFalse(is_free_model("openrouter", "vendor/model-free-preview"))
        self.assertFalse(is_free_model("openrouter", "some-free-model"))
        self.assertTrue(is_free_model("openrouter", "valid/model:free"))

        # 2. Configured model with non-zero pricing or non-:free suffix is dropped
        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = {
            "data": [
                {
                    "id": "vendor/model-free-preview",
                    "pricing": {"prompt": "0.001", "completion": "0.002"},
                },
                {
                    "id": "vendor/fake-zero:free",
                    "pricing": {"prompt": "0.0001", "completion": "0"},
                },
                {
                    "id": "verified/free-model:free",
                    "pricing": {"prompt": "0", "completion": "0"},
                },
            ]
        }
        mock_get.return_value = mock_resp

        os.environ["AI_PROVIDER_ORDER"] = "openrouter"
        os.environ["OPENROUTER_MODEL"] = "vendor/model-free-preview,vendor/fake-zero:free,verified/free-model:free"
        os.environ["OPENROUTER_API_KEY"] = "sk-or-v1-testkey123"

        client = MultiProviderAIClient(skip_startup_model_check=False)

        openrouter_models = client.models_by_provider.get("openrouter", [])
        self.assertNotIn("vendor/model-free-preview", openrouter_models)
        self.assertNotIn("vendor/fake-zero:free", openrouter_models)
        self.assertIn("verified/free-model:free", openrouter_models)


if __name__ == "__main__":
    unittest.main()
