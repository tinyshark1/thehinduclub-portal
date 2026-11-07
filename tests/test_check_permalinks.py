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


def test_archive_pagination_is_routed_only_for_real_archives():
    """Page 2+ of the editorial and current-affairs archives return 200; page 1 goes to the hub; other sections 404."""
    assert simulate_local_redirect_rules("/editorial-analysis/page/2/")["status_code"] == 200
    assert simulate_local_redirect_rules("/editorial-analysis/page/3/")["status_code"] == 200
    assert simulate_local_redirect_rules("/current-affairs/page/2/")["status_code"] == 200
    sim_p1 = simulate_local_redirect_rules("/editorial-analysis/page/1/")
    assert sim_p1["status_code"] == 301
    assert sim_p1["location"] == "/editorial-analysis/"
    assert simulate_local_redirect_rules("/quiz/page/2/")["status_code"] == 404


def test_theme_router_has_pagination_route():
    """Guard the PHP side: the early router must keep a pagination route for both archives."""
    import pathlib
    php = pathlib.Path(__file__).resolve().parent.parent / "theme" / "thehinduclub-v25" / "functions.php"
    src = php.read_text(encoding="utf-8")
    assert "#^(editorial-analysis|current-affairs)/page/([0-9]+)$#" in src
    assert "set_query_var('paged', $pg_number);" in src
