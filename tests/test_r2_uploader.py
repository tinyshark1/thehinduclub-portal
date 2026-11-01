"""
Tests for scripts/r2_uploader.py
Verifies Cloudflare R2 SigV4 signing, PDF validation, zero-credential safety,
and CDN URL generation.
"""

import os
from unittest.mock import patch, MagicMock
from pathlib import Path
import pytest

from scripts.r2_uploader import (
    get_r2_config,
    is_r2_configured,
    sign_sigv4_put,
    upload_pdf_to_r2,
)


def test_is_r2_configured_unconfigured(monkeypatch):
    """When env vars are empty, is_r2_configured should be False."""
    monkeypatch.delenv("R2_ACCESS_KEY_ID", raising=False)
    monkeypatch.delenv("R2_SECRET_ACCESS_KEY", raising=False)
    monkeypatch.delenv("R2_ENDPOINT", raising=False)
    monkeypatch.delenv("R2_ACCOUNT_ID", raising=False)
    assert not is_r2_configured()


def test_is_r2_configured_with_endpoint(monkeypatch):
    """When all 4 config items are present, is_r2_configured should be True."""
    monkeypatch.setenv("R2_ACCESS_KEY_ID", "test_acc_key")
    monkeypatch.setenv("R2_SECRET_ACCESS_KEY", "test_sec_key")
    monkeypatch.setenv("R2_BUCKET", "thehinduclub-assets")
    monkeypatch.setenv("R2_ENDPOINT", "https://test.r2.cloudflarestorage.com")
    assert is_r2_configured()


def test_upload_pdf_to_r2_unconfigured_returns_none(monkeypatch, tmp_path):
    """Without credentials, upload_pdf_to_r2 should log and return None safely."""
    monkeypatch.delenv("R2_ACCESS_KEY_ID", raising=False)
    dummy_pdf = tmp_path / "test.pdf"
    dummy_pdf.write_bytes(b"%PDF-1.4 dummy content")
    res = upload_pdf_to_r2(dummy_pdf)
    assert res is None


def test_upload_pdf_to_r2_rejects_non_pdf(monkeypatch, tmp_path):
    """Non-PDF files (missing %PDF- signature) must be rejected."""
    monkeypatch.setenv("R2_ACCESS_KEY_ID", "test_acc_key")
    monkeypatch.setenv("R2_SECRET_ACCESS_KEY", "test_sec_key")
    monkeypatch.setenv("R2_ENDPOINT", "https://test.r2.cloudflarestorage.com")

    fake_file = tmp_path / "fake.pdf"
    fake_file.write_bytes(b"NOT A REAL PDF DOCUMENT")
    res = upload_pdf_to_r2(fake_file)
    assert res is None


def test_upload_pdf_to_r2_sigv4_success(monkeypatch, tmp_path):
    """When configured, should build SigV4 request and return public CDN URL."""
    monkeypatch.setenv("R2_ACCESS_KEY_ID", "my_key")
    monkeypatch.setenv("R2_SECRET_ACCESS_KEY", "my_secret")
    monkeypatch.setenv("R2_BUCKET", "thehinduclub-assets")
    monkeypatch.setenv("R2_PUBLIC_URL", "https://cdn.thehindu.club")
    monkeypatch.setenv("R2_ENDPOINT", "https://123456.r2.cloudflarestorage.com")

    test_pdf = tmp_path / "TheHinduClub_Monthly_Digest_November_2026.pdf"
    test_pdf.write_bytes(b"%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF")

    mock_resp = MagicMock()
    mock_resp.status_code = 200

    with patch("scripts.r2_uploader.requests.put", return_value=mock_resp) as mock_put:
        url = upload_pdf_to_r2(test_pdf, destination_key="pdfs/TheHinduClub_Monthly_Digest_November_2026.pdf")
        assert url == "https://cdn.thehindu.club/pdfs/TheHinduClub_Monthly_Digest_November_2026.pdf"
        assert mock_put.called
        call_args = mock_put.call_args
        headers = call_args[1]["headers"]
        assert "Authorization" in headers
        assert "AWS4-HMAC-SHA256" in headers["Authorization"]
        assert "x-amz-date" in headers
        assert "x-amz-content-sha256" in headers
def test_r2_uploader_bucket_guard_valid(monkeypatch):
    """Bucket guard passes when bucket is exactly thehinduclub-assets."""
    monkeypatch.setenv("R2_BUCKET", "thehinduclub-assets")
    from scripts.r2_uploader import check_bucket_guard
    assert check_bucket_guard() == "thehinduclub-assets"


def test_r2_uploader_bucket_guard_refuses_wrong_bucket(monkeypatch, tmp_path):
    """Bucket guard refuses to run and raises ValueError if bucket is not thehinduclub-assets."""
    monkeypatch.setenv("R2_BUCKET", "unauthorized-bucket")
    from scripts.r2_uploader import check_bucket_guard, upload_pdf_to_r2, is_r2_configured
    assert not is_r2_configured()
    with pytest.raises(ValueError, match="bucket must be exactly 'thehinduclub-assets'"):
        check_bucket_guard()

    dummy_pdf = tmp_path / "test.pdf"
    dummy_pdf.write_bytes(b"%PDF-1.4 dummy")
    with pytest.raises(ValueError, match="bucket must be exactly 'thehinduclub-assets'"):
        upload_pdf_to_r2(dummy_pdf)
