#!/usr/bin/env python3
"""
scripts/pyq_ingest.py - Previous Year Question Paper Ingestion & R2 Pipeline (Entry 19 D3, Entry 21 E21-1..E21-3)
===============================================================================================================
Downloads previous year exam question papers exclusively from official commission websites
(upsc.gov.in, ssc.gov.in, ctet.nic.in, nta.ac.in, state PSC portals).

Validation rules:
1. Official domain check: URL must belong to recognized .gov.in or .nic.in portal.
2. Genuine PDF check: File must start with %PDF magic bytes.
3. Minimum size check: File must be > 50 KB.
4. Page count check: File must contain at least 2 pages.
5. Storage rule: Uploads to Cloudflare R2 under pyq/<exam>/<year>/<file>.pdf.
6. Strict verification (E21-1): If upload_pdf_to_r2 returns nothing or R2 is unconfigured,
   the script exits non-zero. Before writing any record, verifies via HEAD request that the
   public URL returns HTTP 200, Content-Type application/pdf, and exact content size.
7. Zero local binary storage: PDFs are NEVER committed to git.
"""

import argparse
import json
import os
import re
import sys
import time
from pathlib import Path
from typing import Dict, Any, Optional, List
from urllib.parse import urlparse

# Add repo root and scripts to path
REPO_ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(REPO_ROOT / "scripts"))

from r2_uploader import upload_pdf_to_r2, is_r2_configured, check_bucket_guard, REQUIRED_R2_BUCKET

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

import requests

OFFICIAL_DOMAINS = {
    "upsc.gov.in",
    "ssc.gov.in",
    "ssc.nic.in",
    "ibps.in",
    "ctet.nic.in",
    "nta.ac.in",
    "rrbcdg.gov.in",
    "bpsc.bih.nic.in",
    "uppsc.up.nic.in",
    "mppsc.mp.gov.in",
    "opsc.gov.in",
    "rpsc.rajasthan.gov.in",
    "gov.in",
    "nic.in",
    "s3waas.gov.in",
}

DATA_FILE = REPO_ROOT / "data" / "pyq_papers.json"


def is_official_url(url: str) -> bool:
    """Validate that the source URL belongs to an official commission website."""
    parsed = urlparse(url)
    hostname = (parsed.hostname or "").lower()
    return any(hostname == dom or hostname.endswith("." + dom) for dom in OFFICIAL_DOMAINS)


def count_pdf_pages(data: bytes) -> int:
    """Count pages in raw PDF bytes using PDF object markers."""
    pages = re.findall(rb'/Type\s*/Page\b', data)
    if pages:
        return len(pages)
    counts = re.findall(rb'/Count\s+(\d+)', data)
    if counts:
        return max(int(c) for c in counts)
    return 1


def format_bytes(size: int) -> str:
    """Format bytes into readable MB/KB."""
    if size >= 1024 * 1024:
        return f"{size / (1024 * 1024):.1f} MB"
    return f"{size / 1024:.1f} KB"


def build_r2_filename(title: str) -> str:
    """
    Build standardized R2 filename returning '<clean_title>_theHINDUclub.pdf'.
    Strips trailing '.pdf' and any existing '_theHINDUclub' first for idempotence.
    """
    raw = str(title).strip()
    if raw.lower().endswith(".pdf"):
        raw = raw[:-4]
    raw = re.sub(r'_?theHINDUclub$', '', raw, flags=re.IGNORECASE)
    raw = re.sub(r'_?theHINDUclub', '', raw, flags=re.IGNORECASE)
    clean_title = re.sub(r'[^a-zA-Z0-9_-]', '_', raw)
    clean_title = re.sub(r'_?theHINDUclub$', '', clean_title, flags=re.IGNORECASE)
    clean_title = re.sub(r'_?theHINDUclub', '', clean_title, flags=re.IGNORECASE)
    return f"{clean_title}_theHINDUclub.pdf"


def verify_r2_head(url: str, expected_size: int, timeout: int = 15) -> tuple[int, str, int]:
    """
    Perform a HEAD request on the public R2 URL to verify availability and integrity.
    Returns (status_code, content_type, content_length).
    Raises RuntimeError on any mismatch or HTTP failure.
    """
    headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) TheHinduClub-PYQ-Verifier/2.5"}
    resp = requests.head(url, headers=headers, timeout=timeout)
    status = resp.status_code
    ctype = resp.headers.get("Content-Type", "")
    clength_header = resp.headers.get("Content-Length")
    clength = int(clength_header) if clength_header and clength_header.isdigit() else 0

    if status != 200:
        raise RuntimeError(f"R2 URL verification failed: HTTP {status} (expected 200) for {url}")

    if "application/pdf" not in ctype.lower():
        raise RuntimeError(f"R2 URL verification failed: Content-Type '{ctype}' does not contain application/pdf for {url}")

    if clength > 0 and clength != expected_size:
        raise RuntimeError(f"R2 URL verification failed: Content-Length {clength} does not match downloaded size {expected_size} for {url}")

    return status, ctype, clength or expected_size


def ingest_paper(
    official_source_url: str,
    exam_family: str,
    exam_name: str,
    exam_slug: str,
    year: int,
    paper_type: str,
    title: str,
    shift_date: str = "",
    language: str = "English",
    custom_filename: Optional[str] = None,
    save_catalog: bool = True,
    dry_run: bool = False,
    paper_id: Optional[str] = None,
) -> Dict[str, Any]:
    """
    Download paper from official source, validate PDF integrity, upload to R2,
    verify live HEAD, and register into data/pyq_papers.json.
    """
    check_bucket_guard()

    if not is_official_url(official_source_url):
        raise ValueError(f"Source URL is not from an official government commission: {official_source_url}")

    print(f"[PYQ Ingest] Downloading from official source: {official_source_url}")
    headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) TheHinduClub-PYQ-Ingest/2.5"}

    max_attempts = 4
    delays = [5, 15, 45]
    resp = None

    for attempt in range(1, max_attempts + 1):
        try:
            resp = requests.get(official_source_url, headers=headers, timeout=120)
            status = getattr(resp, "status_code", None)
            if isinstance(status, int) and 500 <= status < 600:
                raise requests.exceptions.HTTPError(f"HTTP {status} Server Error", response=resp)
            if isinstance(status, int) and 400 <= status < 500:
                raise requests.exceptions.HTTPError(f"HTTP {status} Client Error", response=resp)
            resp.raise_for_status()
            break
        except (requests.exceptions.Timeout, requests.exceptions.ConnectionError) as exc:
            if attempt >= max_attempts:
                raise
            delay = delays[attempt - 1]
            print(f"[PYQ Ingest] Download attempt {attempt}/{max_attempts} failed ({type(exc).__name__}: {exc}). Retrying in {delay}s...")
            time.sleep(delay)
        except requests.exceptions.HTTPError as exc:
            status = getattr(exc.response, "status_code", None)
            if isinstance(status, int) and 500 <= status < 600:
                if attempt >= max_attempts:
                    raise
                delay = delays[attempt - 1]
                print(f"[PYQ Ingest] Download attempt {attempt}/{max_attempts} failed (HTTP {status}). Retrying in {delay}s...")
                time.sleep(delay)
            else:
                # Do not retry 4xx or other client errors
                raise

    pdf_bytes = resp.content

    # 1. Header validation
    if not pdf_bytes.startswith(b"%PDF"):
        raise ValueError("Invalid PDF: Missing %PDF magic signature header.")

    # 2. File size validation (> 50 KB)
    size_bytes = len(pdf_bytes)
    if size_bytes < 50 * 1024:
        raise ValueError(f"File too small ({size_bytes} bytes). Must be at least 50 KB.")

    # 3. Page count validation (>= 2 pages)
    page_count = count_pdf_pages(pdf_bytes)
    if page_count < 2:
        raise ValueError(f"File has only {page_count} page(s). Official papers must have at least 2 pages.")

    # 4. Construct R2 Key
    filename = custom_filename or build_r2_filename(title)
    if not filename.endswith(".pdf"):
        filename += ".pdf"
    r2_key = f"pyq/{exam_slug}/{year}/{filename}"

    entry_id = paper_id or f"{exam_slug}-{year}-{re.sub(r'[^a-z0-9]', '-', title.lower()).strip('-')}"

    # 5. Dry-run handling
    if dry_run:
        print(f"[PYQ Ingest] [DRY RUN] Downloaded & verified {format_bytes(size_bytes)}, {page_count} pages for {r2_key}")
        record = {
            "id": entry_id,
            "exam_family": exam_family,
            "exam_name": exam_name,
            "exam_slug": exam_slug,
            "year": int(year),
            "shift_date": shift_date or f"{year}",
            "language": language,
            "paper_type": paper_type,
            "title": title,
            "source_url": official_source_url,
            "r2_key": r2_key,
            "r2_url": None,
            "pdf_url": None,
            "file_size": format_bytes(size_bytes),
            "file_size_bytes": size_bytes,
            "page_count": page_count,
            "added_date": "2026-11-01",
            "http_status": 200,
            "content_type": "application/pdf",
            "result": "SKIPPED: dry-run",
        }
        return record

    # 6. Upload to Cloudflare R2 (Strict E21-1: No fake fallbacks)
    if not is_r2_configured():
        raise RuntimeError(f"R2 storage credentials are not configured in environment. Cannot upload {r2_key}.")

    print(f"[PYQ Ingest] Uploading to R2 key: {r2_key} ({format_bytes(size_bytes)}, {page_count} pages)")
    r2_url = upload_pdf_to_r2(pdf_bytes, destination_key=r2_key)
    if not r2_url:
        raise RuntimeError(f"R2 upload returned empty response for destination key: {r2_key}")

    # 7. Live verification via HEAD request (E21-1)
    status_code, content_type, verified_size = verify_r2_head(r2_url, expected_size=size_bytes)
    print(f"[PYQ Ingest] Verified live on R2: {r2_url} (HTTP {status_code}, {content_type}, {verified_size} bytes)")

    # 8. Formulate Metadata Entry
    record = {
        "id": entry_id,
        "exam_family": exam_family,
        "exam_name": exam_name,
        "exam_slug": exam_slug,
        "year": int(year),
        "shift_date": shift_date or f"{year}",
        "language": language,
        "paper_type": paper_type,
        "title": title,
        "source_url": official_source_url,
        "r2_key": r2_key,
        "r2_url": r2_url,
        "pdf_url": r2_url,
        "file_size": format_bytes(size_bytes),
        "file_size_bytes": size_bytes,
        "page_count": page_count,
        "added_date": "2026-11-01",
        "http_status": status_code,
        "content_type": content_type,
        "result": "UPLOADED",
    }

    if save_catalog:
        save_entry_to_catalog(record)

    return record


def save_entry_to_catalog(record: Dict[str, Any], catalog_path: Optional[Path] = None):
    """Save or update entry in data/pyq_papers.json."""
    cat_file = catalog_path or DATA_FILE
    cat_file.parent.mkdir(parents=True, exist_ok=True)
    papers = []
    if cat_file.exists():
        try:
            papers = json.loads(cat_file.read_text(encoding="utf-8"))
        except Exception:
            papers = []

    clean_record = {k: v for k, v in record.items() if k not in ("http_status", "content_type", "result")}

    existing_idx = -1
    for i, p in enumerate(papers):
        if p.get("id") == clean_record["id"] or p.get("source_url") == clean_record["source_url"]:
            existing_idx = i
            break

    if existing_idx >= 0:
        papers[existing_idx] = clean_record
    else:
        papers.append(clean_record)

    papers.sort(key=lambda x: (-x.get("year", 0), x.get("exam_name", ""), x.get("title", "")))

    cat_file.write_text(json.dumps(papers, indent=2, ensure_ascii=False), encoding="utf-8")
    print(f"[PYQ Ingest] Successfully recorded in {cat_file} (Total papers: {len(papers)})")


def load_all_papers(catalog_path: Optional[Path] = None) -> List[Dict[str, Any]]:
    """Load all registered PYQ papers from JSON file."""
    cat_file = catalog_path or DATA_FILE
    if not cat_file.exists():
        return []
    try:
        return json.loads(cat_file.read_text(encoding="utf-8"))
    except Exception:
        return []


def format_summary_markdown(results: List[Dict[str, Any]]) -> str:
    """Format batch ingestion results into a Markdown table per E21-3."""
    lines = [
        "## PYQ Papers Ingestion & Upload Summary (Entry 21)",
        "",
        "| Paper ID | Exam | Year | Source URL | R2 Key | HTTP Status | Content-Type | Bytes | Page Count | Result |",
        "| :--- | :--- | :---: | :--- | :--- | :---: | :--- | :---: | :---: | :---: |",
    ]
    for r in results:
        pid = r.get("id", "-")
        exam = r.get("exam_name", "-")
        year = r.get("year", "-")
        source = r.get("source_url", "-")
        r2_key = r.get("r2_key", "-")
        status = r.get("http_status", "-")
        ctype = r.get("content_type", "-")
        b_count = r.get("file_size_bytes", r.get("bytes", "-"))
        pages = r.get("page_count", "-")
        res = r.get("result", "-")
        lines.append(f"| `{pid}` | {exam} | {year} | [Source]({source}) | `{r2_key}` | {status} | `{ctype}` | {b_count} | {pages} | **{res}** |")

    return "\n".join(lines)


def write_step_summary(results: List[Dict[str, Any]]) -> None:
    """Write markdown summary to GITHUB_STEP_SUMMARY environment file."""
    table_md = format_summary_markdown(results)
    print("\n" + table_md + "\n")

    step_summary_file = os.environ.get("GITHUB_STEP_SUMMARY")
    if step_summary_file:
        try:
            with open(step_summary_file, "a", encoding="utf-8") as f:
                f.write("\n" + table_md + "\n")
            print(f"[PYQ Ingest] Wrote summary to $GITHUB_STEP_SUMMARY ({step_summary_file})")
        except Exception as e:
            print(f"[PYQ Ingest] Warning: could not write to GITHUB_STEP_SUMMARY: {e}")


def process_pyq_papers(
    paper_ids: Optional[List[str]] = None,
    dry_run: bool = False,
    catalog_path: Optional[Path] = None,
) -> List[Dict[str, Any]]:
    """
    Process cataloged papers: download, validate, upload to R2, verify HEAD,
    write step summary, and fail on any FAILED result.
    """
    check_bucket_guard()
    cat_file = catalog_path or DATA_FILE
    all_papers = load_all_papers(cat_file)
    if not all_papers:
        print(f"[PYQ Ingest] No papers found in {cat_file}.")
        return []

    target_papers = all_papers
    if paper_ids:
        pid_set = {pid.strip().lower() for pid in paper_ids if pid.strip()}
        if pid_set:
            target_papers = [p for p in all_papers if p.get("id", "").lower() in pid_set]

    print(f"[PYQ Ingest] Processing {len(target_papers)} of {len(all_papers)} papers (dry_run={dry_run})...")

    results: List[Dict[str, Any]] = []
    has_failure = False

    for p in target_papers:
        pid = p.get("id", "unknown")
        src_url = p.get("source_url", "")
        filename = build_r2_filename(p.get("title", pid))
        r2_key = f"pyq/{p.get('exam_slug', 'exam')}/{p.get('year', 2024)}/{filename}"

        try:
            rec = ingest_paper(
                official_source_url=src_url,
                exam_family=p.get("exam_family", "Other"),
                exam_name=p.get("exam_name", "Exam"),
                exam_slug=p.get("exam_slug", "exam"),
                year=int(p.get("year", 2024)),
                paper_type=p.get("paper_type", "Question Paper"),
                title=p.get("title", pid),
                shift_date=p.get("shift_date", ""),
                language=p.get("language", "English"),
                save_catalog=(not dry_run),
                dry_run=dry_run,
                paper_id=pid,
            )
            results.append(rec)
        except Exception as exc:
            has_failure = True
            err_msg = str(exc)
            print(f"[PYQ Ingest] ERROR processing {pid}: {err_msg}")
            results.append({
                "id": pid,
                "exam_name": p.get("exam_name", "Exam"),
                "year": p.get("year", 2024),
                "source_url": src_url,
                "r2_key": r2_key,
                "http_status": "ERR",
                "content_type": "-",
                "file_size_bytes": 0,
                "page_count": 0,
                "result": f"FAILED: {err_msg}",
            })

    write_step_summary(results)

    if has_failure:
        if dry_run:
            print("[PYQ Ingest] Dry run completed with failure rows; exiting 0.")
            sys.exit(0)
        print("[PYQ Ingest] One or more papers failed ingestion/upload. Exiting with status 1.")
        sys.exit(1)

    return results


def main():
    # Startup bucket guard: refuse to run and exit non-zero if bucket is invalid
    try:
        check_bucket_guard()
    except ValueError as exc:
        print(f"[PYQ Ingest] FATAL: {exc}", file=sys.stderr)
        sys.exit(1)

    parser = argparse.ArgumentParser(description="Ingest authentic previous year question papers.")
    parser.add_argument("--url", type=str, help="Official commission PDF URL")
    parser.add_argument("--family", type=str, help="Exam family (UPSC, SSC, Banking, Railways, State PSC, Defence, Teaching)")
    parser.add_argument("--exam", type=str, help="Exam full name")
    parser.add_argument("--slug", type=str, help="Exam slug, e.g. upsc-cse")
    parser.add_argument("--year", type=int, help="Examination year")
    parser.add_argument("--type", type=str, help="Paper type, e.g. Prelims Paper 1")
    parser.add_argument("--title", type=str, help="Descriptive paper title")
    parser.add_argument("--paper-ids", type=str, default="", help="Comma-separated paper IDs to process (empty = all)")
    parser.add_argument("--dry-run", action="store_true", help="Download and validate only, skip R2 upload")
    args = parser.parse_args()

    if args.url:
        ingest_paper(
            official_source_url=args.url,
            exam_family=args.family or "UPSC",
            exam_name=args.exam or "Civil Services",
            exam_slug=args.slug or "upsc-cse",
            year=args.year or 2024,
            paper_type=args.type or "General Studies",
            title=args.title or "Question Paper",
            dry_run=args.dry_run,
        )
    else:
        paper_id_list = [x.strip() for x in args.paper_ids.split(",") if x.strip()] if args.paper_ids else None
        process_pyq_papers(paper_ids=paper_id_list, dry_run=args.dry_run)


if __name__ == "__main__":
    main()
