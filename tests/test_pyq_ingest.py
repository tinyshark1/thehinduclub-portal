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
import requests
import json
from unittest.mock import patch, MagicMock
from scripts.pyq_ingest import (
    is_official_url,
    count_pdf_pages,
    verify_r2_head,
    ingest_paper,
    process_pyq_papers,
    build_r2_filename,
    DATA_FILE,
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


def test_format_summary_markdown_columns():
    """E21-3: Verify all 10 required columns exist in summary table."""
    from scripts.pyq_ingest import format_summary_markdown

    results = [{
        "id": "sample-id",
        "exam_name": "SSC CGL",
        "year": 2024,
        "source_url": "https://ssc.gov.in/sample.pdf",
        "r2_key": "pyq/ssc-cgl/2024/sample.pdf",
        "http_status": 200,
        "content_type": "application/pdf",
        "file_size_bytes": 123456,
        "page_count": 12,
        "result": "UPLOADED",
    }]
    md = format_summary_markdown(results)
    assert "| Paper ID | Exam | Year | Source URL | R2 Key | HTTP Status | Content-Type | Bytes | Page Count | Result |" in md
    assert "`sample-id`" in md
    assert "SSC CGL" in md
    assert "2024" in md
    assert "[Source](https://ssc.gov.in/sample.pdf)" in md
    assert "`pyq/ssc-cgl/2024/sample.pdf`" in md
    assert "200" in md
    assert "`application/pdf`" in md
    assert "123456" in md
    assert "12" in md
    assert "**UPLOADED**" in md


def test_write_step_summary(tmp_path, monkeypatch):
    """E21-3: Verify write_step_summary appends to GITHUB_STEP_SUMMARY."""
    from scripts.pyq_ingest import write_step_summary

    summary_file = tmp_path / "step_summary.md"
    monkeypatch.setenv("GITHUB_STEP_SUMMARY", str(summary_file))

    results = [{
        "id": "upsc-sample",
        "exam_name": "UPSC CSE",
        "year": 2024,
        "source_url": "https://upsc.gov.in/sample.pdf",
        "r2_key": "pyq/upsc-cse/2024/sample.pdf",
        "http_status": 200,
        "content_type": "application/pdf",
        "file_size_bytes": 85000,
        "page_count": 8,
        "result": "UPLOADED",
    }]
    write_step_summary(results)

    content = summary_file.read_text(encoding="utf-8")
    assert "PYQ Papers Ingestion & Upload Summary (Entry 21)" in content
    assert "`upsc-sample`" in content


def test_build_r2_filename_suffix_applied_once():
    """E21-10: Suffix '_theHINDUclub.pdf' is applied once to clean title."""
    res = build_r2_filename("UPSC CSE Prelims 2024 General Studies Paper 1")
    assert res == "UPSC_CSE_Prelims_2024_General_Studies_Paper_1_theHINDUclub.pdf"


def test_build_r2_filename_idempotent_second_pass():
    """E21-10: A second pass on a title or filename with the suffix gives the exact same key."""
    first = build_r2_filename("UPSC CSE Prelims 2024 General Studies Paper 1")
    second = build_r2_filename(first)
    assert second == first
    assert second == "UPSC_CSE_Prelims_2024_General_Studies_Paper_1_theHINDUclub.pdf"


def test_catalogue_key_equals_upload_key():
    """E21-10: Catalogue r2_key matches the key used during upload and dry run."""
    if DATA_FILE.exists():
        papers = json.loads(DATA_FILE.read_text(encoding="utf-8"))
        for p in papers:
            expected_fn = build_r2_filename(p["title"])
            expected_key = f"pyq/{p['exam_slug']}/{p['year']}/{expected_fn}"
            assert p["r2_key"] == expected_key, f"Mismatch for {p.get('id')}: {p['r2_key']} != {expected_key}"

    # Verify upload key matches generated key
    dummy_pdf = make_dummy_pdf(num_pages=3, size_bytes=55 * 1024)
    mock_resp = MagicMock()
    mock_resp.content = dummy_pdf
    mock_resp.raise_for_status = MagicMock()

    with patch("requests.get", return_value=mock_resp), \
         patch("scripts.pyq_ingest.is_r2_configured", return_value=True), \
         patch("scripts.pyq_ingest.upload_pdf_to_r2", return_value="https://cdn.thehindu.club/pyq/test.pdf") as mock_upload, \
         patch("requests.head", return_value=MagicMock(status_code=200, headers={"Content-Type": "application/pdf", "Content-Length": str(len(dummy_pdf))})):
        rec = ingest_paper(
            official_source_url="https://upsc.gov.in/paper.pdf",
            exam_family="UPSC",
            exam_name="Civil Services",
            exam_slug="upsc-cse",
            year=2024,
            paper_type="Prelims",
            title="General Studies Paper 1",
            save_catalog=False,
            dry_run=False,
        )
        expected_key = f"pyq/upsc-cse/2024/{build_r2_filename('General Studies Paper 1')}"
        assert rec["r2_key"] == expected_key
        mock_upload.assert_called_once()
        assert mock_upload.call_args[1]["destination_key"] == expected_key


def test_process_pyq_papers_failure_exits_nonzero(tmp_path):
    """E21-3 / E21-10: In live mode (dry_run=False), any FAILED row makes process_pyq_papers fail the run (sys.exit(1))."""
    import json
    from scripts.pyq_ingest import process_pyq_papers

    catalog = tmp_path / "pyq_papers.json"
    catalog.write_text(json.dumps([{
        "id": "bad-paper",
        "exam_family": "UPSC",
        "exam_name": "Civil Services",
        "exam_slug": "upsc-cse",
        "year": 2024,
        "title": "Bad Paper",
        "source_url": "https://invalid-non-official.com/paper.pdf",
    }]), encoding="utf-8")

    with pytest.raises(SystemExit) as excinfo:
        process_pyq_papers(catalog_path=catalog, dry_run=False)
    assert excinfo.value.code == 1


def test_process_pyq_papers_dry_run_failure_exits_zero(tmp_path):
    """E21-10: In dry-run mode (dry_run=True), a failed row still records summary and exits 0."""
    import json
    from scripts.pyq_ingest import process_pyq_papers

    catalog = tmp_path / "pyq_papers.json"
    catalog.write_text(json.dumps([{
        "id": "bad-paper",
        "exam_family": "UPSC",
        "exam_name": "Civil Services",
        "exam_slug": "upsc-cse",
        "year": 2024,
        "title": "Bad Paper",
        "source_url": "https://invalid-non-official.com/paper.pdf",
    }]), encoding="utf-8")

    with pytest.raises(SystemExit) as excinfo:
        process_pyq_papers(catalog_path=catalog, dry_run=True)
    assert excinfo.value.code == 0


def test_ingest_paper_retry_on_timeout_succeeds():
    """E21-10: A download timeout is retried with backoff and succeeds on next attempt."""
    dummy_pdf = make_dummy_pdf(num_pages=3, size_bytes=55 * 1024)
    mock_success = MagicMock()
    mock_success.content = dummy_pdf
    mock_success.raise_for_status = MagicMock()

    with patch("requests.get", side_effect=[requests.exceptions.Timeout("Read timed out"), mock_success]) as mock_get, \
         patch("time.sleep") as mock_sleep:
        record = ingest_paper(
            official_source_url="https://upsc.gov.in/sites/default/files/CSP-2024-GS1.pdf",
            exam_family="UPSC",
            exam_name="Civil Services",
            exam_slug="upsc-cse",
            year=2024,
            paper_type="Prelims",
            title="General Studies Paper 1",
            save_catalog=False,
            dry_run=True,
        )
        assert record["result"] == "SKIPPED: dry-run"
        assert mock_get.call_count == 2
        mock_sleep.assert_called_once_with(5)
def test_pyq_ingest_bucket_guard_valid(monkeypatch):
    """Bucket guard passes when bucket is exactly thehinduclub-assets."""
    monkeypatch.setenv("R2_BUCKET", "thehinduclub-assets")
    from scripts.pyq_ingest import check_bucket_guard
    assert check_bucket_guard() == "thehinduclub-assets"


def test_pyq_ingest_bucket_guard_refuses_wrong_bucket(monkeypatch):
    """Bucket guard in pyq_ingest raises ValueError if bucket is not thehinduclub-assets."""
    monkeypatch.setenv("R2_BUCKET", "wrong-bucket-123")
    from scripts.pyq_ingest import check_bucket_guard, ingest_paper, process_pyq_papers
    with pytest.raises(ValueError, match="bucket must be exactly 'thehinduclub-assets'"):
        check_bucket_guard()

    with pytest.raises(ValueError, match="bucket must be exactly 'thehinduclub-assets'"):
        ingest_paper(
            official_source_url="https://upsc.gov.in/paper.pdf",
            exam_family="UPSC",
            exam_name="CSE",
            exam_slug="upsc-cse",
            year=2024,
            paper_type="Prelims",
            title="Paper",
        )

    with pytest.raises(ValueError, match="bucket must be exactly 'thehinduclub-assets'"):
        process_pyq_papers()
