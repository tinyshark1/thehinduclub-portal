"""
tests/test_pyq_ingest.py - Unit Tests for PYQ Ingestion Pipeline & R2 Head Verification (Entry 21 E21-1)
========================================================================================================
Validates:
1. Official commission domain validation.
2. %PDF magic header, minimum size (>50KB), and minimum page count (>=2).
3. Missing R2 configuration strictly raises RuntimeError and fails run.
4. Failed HEAD verification (HTTP != 200, non-pdf content type, size mismatch) strictly fails run.
5. Successful upload and HEAD verification succeeds and records r2_url.
6. Dry-run mode validates without uploading.
"""

import os
import pytest
from unittest.mock import patch, MagicMock
from scripts.pyq_ingest import (
    is_official_url,
    count_pdf_pages,
    verify_r2_head,
    ingest_paper,
    process_pyq_papers,
)


def make_dummy_pdf(num_pages: int = 2, size_bytes: int = 60 * 1024) -> bytes:
    """Generate dummy valid PDF byte stream with specified page markers and size."""
    header = b"%PDF-1.4\n"
    body = b""
    for i in range(num_pages):
        body += f"\n{i+1} 0 obj\n<< /Type /Page >>\nendobj\n".encode("utf-8")
    
    pad_len = max(0, size_bytes - len(header) - len(body) - 10)
    padding = b"\n% " + (b"0" * pad_len) + b"\n"
    trailer = b"%%EOF\n"
    return header + body + padding + trailer


def test_is_official_url():
    """Verify only recognized commission/board domains pass."""
    assert is_official_url("https://upsc.gov.in/sites/default/files/CSP-2024-GS1.pdf")
    assert is_official_url("https://ssc.gov.in/notice_files/CGL_2024.pdf")
    assert is_official_url("https://cdnbbsr.s3waas.gov.in/s3443dec/CTET2024.pdf")
    assert is_official_url("https://bpsc.bih.nic.in/Advt/69th-CCE.pdf")
    assert not is_official_url("https://example.com/papers/upsc.pdf")
    assert not is_official_url("https://freeupscpdf.org/upsc.pdf")
    assert not is_official_url("https://testbook.com/pyq/ssc-cgl.pdf")


def test_count_pdf_pages():
    """Verify PDF page counting logic."""
    pdf = make_dummy_pdf(num_pages=5, size_bytes=60 * 1024)
    assert count_pdf_pages(pdf) == 5


def test_ingest_paper_fails_unofficial_url():
    """Verify ingestion immediately fails for unofficial domains."""
    with pytest.raises(ValueError, match="not from an official government commission"):
        ingest_paper(
            official_source_url="https://unofficial.com/exam.pdf",
            exam_family="UPSC",
            exam_name="CSE",
            exam_slug="upsc-cse",
            year=2024,
            paper_type="Prelims",
            title="Unofficial Paper",
        )


def test_ingest_paper_fails_invalid_pdf_header():
    """Verify ingestion fails if response is not a valid PDF."""
    mock_resp = MagicMock()
    mock_resp.content = b"<html>Not a PDF</html>"
    mock_resp.raise_for_status = MagicMock()

    with patch("requests.get", return_value=mock_resp):
        with pytest.raises(ValueError, match="Missing %PDF magic signature"):
            ingest_paper(
                official_source_url="https://upsc.gov.in/paper.pdf",
                exam_family="UPSC",
                exam_name="CSE",
                exam_slug="upsc-cse",
                year=2024,
                paper_type="Prelims",
                title="Bad Header Paper",
            )


def test_ingest_paper_fails_missing_r2_config():
    """E21-1: Missing R2 config must raise RuntimeError and exit non-zero (never lie)."""
    dummy_pdf = make_dummy_pdf(num_pages=3, size_bytes=65 * 1024)
    mock_resp = MagicMock()
    mock_resp.content = dummy_pdf
    mock_resp.raise_for_status = MagicMock()

    with patch("requests.get", return_value=mock_resp), \
         patch("scripts.pyq_ingest.is_r2_configured", return_value=False):
        with pytest.raises(RuntimeError, match="R2 storage credentials are not configured"):
            ingest_paper(
                official_source_url="https://upsc.gov.in/paper.pdf",
                exam_family="UPSC",
                exam_name="CSE",
                exam_slug="upsc-cse",
                year=2024,
                paper_type="Prelims",
                title="Test Paper",
                dry_run=False,
            )


def test_ingest_paper_fails_head_verification_404():
    """E21-1: Failed HEAD check (404) must fail the run."""
    dummy_pdf = make_dummy_pdf(num_pages=3, size_bytes=65 * 1024)
    mock_resp = MagicMock()
    mock_resp.content = dummy_pdf
    mock_resp.raise_for_status = MagicMock()

    mock_head_resp = MagicMock()
    mock_head_resp.status_code = 404
    mock_head_resp.headers = {"Content-Type": "text/html"}

    with patch("requests.get", return_value=mock_resp), \
         patch("scripts.pyq_ingest.is_r2_configured", return_value=True), \
         patch("scripts.pyq_ingest.upload_pdf_to_r2", return_value="https://cdn.thehindu.club/pyq/test.pdf"), \
         patch("requests.head", return_value=mock_head_resp):
        with pytest.raises(RuntimeError, match="HTTP 404"):
            ingest_paper(
                official_source_url="https://upsc.gov.in/paper.pdf",
                exam_family="UPSC",
                exam_name="CSE",
                exam_slug="upsc-cse",
                year=2024,
                paper_type="Prelims",
                title="Test Paper",
                dry_run=False,
            )


def test_ingest_paper_fails_head_verification_wrong_content_type():
    """E21-1: Failed HEAD check (wrong Content-Type) must fail the run."""
    dummy_pdf = make_dummy_pdf(num_pages=3, size_bytes=65 * 1024)
    mock_resp = MagicMock()
    mock_resp.content = dummy_pdf
    mock_resp.raise_for_status = MagicMock()

    mock_head_resp = MagicMock()
    mock_head_resp.status_code = 200
    mock_head_resp.headers = {"Content-Type": "text/plain", "Content-Length": str(len(dummy_pdf))}

    with patch("requests.get", return_value=mock_resp), \
         patch("scripts.pyq_ingest.is_r2_configured", return_value=True), \
         patch("scripts.pyq_ingest.upload_pdf_to_r2", return_value="https://cdn.thehindu.club/pyq/test.pdf"), \
         patch("requests.head", return_value=mock_head_resp):
        with pytest.raises(RuntimeError, match="does not contain application/pdf"):
            ingest_paper(
                official_source_url="https://upsc.gov.in/paper.pdf",
                exam_family="UPSC",
                exam_name="CSE",
                exam_slug="upsc-cse",
                year=2024,
                paper_type="Prelims",
                title="Test Paper",
                dry_run=False,
            )


def test_ingest_paper_fails_head_verification_size_mismatch():
    """E21-1: Failed HEAD check (size mismatch) must fail the run."""
    dummy_pdf = make_dummy_pdf(num_pages=3, size_bytes=65 * 1024)
    mock_resp = MagicMock()
    mock_resp.content = dummy_pdf
    mock_resp.raise_for_status = MagicMock()

    mock_head_resp = MagicMock()
    mock_head_resp.status_code = 200
    mock_head_resp.headers = {"Content-Type": "application/pdf", "Content-Length": "12345"}

    with patch("requests.get", return_value=mock_resp), \
         patch("scripts.pyq_ingest.is_r2_configured", return_value=True), \
         patch("scripts.pyq_ingest.upload_pdf_to_r2", return_value="https://cdn.thehindu.club/pyq/test.pdf"), \
         patch("requests.head", return_value=mock_head_resp):
        with pytest.raises(RuntimeError, match="does not match downloaded size"):
            ingest_paper(
                official_source_url="https://upsc.gov.in/paper.pdf",
                exam_family="UPSC",
                exam_name="CSE",
                exam_slug="upsc-cse",
                year=2024,
                paper_type="Prelims",
                title="Test Paper",
                dry_run=False,
            )


def test_ingest_paper_success():
    """E21-1: When upload and HEAD succeed, returns record with r2_url."""
    dummy_pdf = make_dummy_pdf(num_pages=4, size_bytes=70 * 1024)
    mock_resp = MagicMock()
    mock_resp.content = dummy_pdf
    mock_resp.raise_for_status = MagicMock()

    mock_head_resp = MagicMock()
    mock_head_resp.status_code = 200
    mock_head_resp.headers = {"Content-Type": "application/pdf", "Content-Length": str(len(dummy_pdf))}

    with patch("requests.get", return_value=mock_resp), \
         patch("scripts.pyq_ingest.is_r2_configured", return_value=True), \
         patch("scripts.pyq_ingest.upload_pdf_to_r2", return_value="https://cdn.thehindu.club/pyq/upsc-cse/2024/paper.pdf"), \
         patch("requests.head", return_value=mock_head_resp):
        record = ingest_paper(
            official_source_url="https://upsc.gov.in/paper.pdf",
            exam_family="UPSC",
            exam_name="Civil Services",
            exam_slug="upsc-cse",
            year=2024,
            paper_type="Prelims Paper 1",
            title="General Studies Paper 1",
            save_catalog=False,
            dry_run=False,
        )
        assert record["r2_url"] == "https://cdn.thehindu.club/pyq/upsc-cse/2024/paper.pdf"
        assert record["result"] == "UPLOADED"
        assert record["http_status"] == 200
        assert record["page_count"] == 4


def test_ingest_paper_dry_run():
    """E21-1: In dry-run mode, validates without uploading or requiring R2 config."""
    dummy_pdf = make_dummy_pdf(num_pages=3, size_bytes=55 * 1024)
    mock_resp = MagicMock()
    mock_resp.content = dummy_pdf
    mock_resp.raise_for_status = MagicMock()

    with patch("requests.get", return_value=mock_resp), \
         patch("scripts.pyq_ingest.is_r2_configured", return_value=False):
        record = ingest_paper(
            official_source_url="https://upsc.gov.in/paper.pdf",
            exam_family="UPSC",
            exam_name="Civil Services",
            exam_slug="upsc-cse",
            year=2024,
            paper_type="Prelims Paper 1",
            title="General Studies Paper 1",
            save_catalog=False,
            dry_run=True,
        )
        assert record["result"] == "SKIPPED: dry-run"
        assert record["r2_url"] is None
        assert record["file_size_bytes"] == len(dummy_pdf)
