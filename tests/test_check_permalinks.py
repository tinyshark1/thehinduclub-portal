"""
tests/test_check_permalinks.py - Unit tests for permalink auditing and single-hop 301 redirects (B3)
"""

from unittest.mock import MagicMock, patch
from scripts.check_permalinks import verify_permalinks, simulate_local_redirect_rules


def test_dry_run_permalink_audit_all_pass():
    """Verify that simulate_local_redirect_rules and verify_permalinks pass all 7 checks in dry-run."""
    result = verify_permalinks("https://thehindu.club", "the-hindu-editorial-31-october-2026", dry_run=True)
    assert result is True


def test_single_hop_301_from_bare_slug():
    """Verify that bare slug /<slug>/ returns single-hop 301 to /<section>/<slug>/."""
    sim = simulate_local_redirect_rules("/the-hindu-editorial-31-october-2026/")
    assert sim["status_code"] == 301
    assert sim["location"] == "/editorial-analysis/the-hindu-editorial-31-october-2026/"
    assert sim["hop_count"] == 1


def test_single_hop_301_from_html_slug():
    """Verify that .html slug /<slug>.html returns single-hop 301 to /<section>/<slug>/."""
    sim = simulate_local_redirect_rules("/the-hindu-editorial-31-october-2026.html")
    assert sim["status_code"] == 301
    assert sim["location"] == "/editorial-analysis/the-hindu-editorial-31-october-2026/"
    assert sim["hop_count"] == 1


def test_hub_and_pagination_preserved_as_200():
    """Verify that section hubs, tools, pages, and pagination return 200 without redirecting."""
    sim_hub = simulate_local_redirect_rules("/editorial-analysis/")
    assert sim_hub["status_code"] == 200

    sim_page = simulate_local_redirect_rules("/editorial-analysis/page/2/")
    assert sim_page["status_code"] == 200

    sim_tool = simulate_local_redirect_rules("/tools/age-calculator/")
    assert sim_tool["status_code"] == 200


def test_live_network_mock_success():
    """Test verify_permalinks with mocked requests session simulating live WordPress server responses."""
    with patch("scripts.check_permalinks.requests.Session") as mock_session_cls:
        session = MagicMock()
        mock_session_cls.return_value = session

        def mock_get(url, allow_redirects=False, timeout=12):
            resp = MagicMock()
            if "/editorial-analysis/the-hindu-editorial-31-october-2026/" in url:
                resp.status_code = 200
            elif "/the-hindu-editorial-31-october-2026/" in url:
                resp.status_code = 301
                resp.headers = {"Location": "https://thehindu.club/editorial-analysis/the-hindu-editorial-31-october-2026/"}
            elif "/the-hindu-editorial-31-october-2026.html" in url:
                resp.status_code = 301
                resp.headers = {"Location": "https://thehindu.club/editorial-analysis/the-hindu-editorial-31-october-2026/"}
            elif "/editorial-analysis/page/2/" in url:
                resp.status_code = 200
            elif "/editorial-analysis/" in url:
                resp.status_code = 200
            elif "/tools/age-calculator/" in url:
                resp.status_code = 200
            elif "/contact/" in url:
                resp.status_code = 200
            else:
                resp.status_code = 404
            return resp

        session.get = mock_get

        result = verify_permalinks("https://thehindu.club", "the-hindu-editorial-31-october-2026", dry_run=False)
        assert result is True
