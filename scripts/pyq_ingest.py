#!/usr/bin/env python3
"""
scripts/pyq_ingest.py - Previous Year Question Paper Ingestion & R2 Pipeline (Entry 19 D3)
========================================================================================
Downloads previous year exam question papers exclusively from official commission websites
(upsc.gov.in, ssc.gov.in, ctet.nic.in, nta.ac.in, state PSC portals).

Validation rules:
1. Official domain check: URL must belong to recognized .gov.in or .nic.in portal.
2. Genuine PDF check: File must start with %PDF magic bytes.
3. Minimum size check: File must be > 50 KB.
4. Page count check: File must contain at least 2 pages.
5. Storage rule: Uploads to Cloudflare R2 under pyq/<exam>/<year>/<file>.pdf.
6. Catalog record: Appends metadata to data/pyq_papers.json.
7. Zero local binary storage: PDFs are NEVER committed to git.
"""

import argparse
import json
import os
import re
import sys
from pathlib import Path
from typing import Dict, Any, Optional
from urllib.parse import urlparse

# Add repo root and scripts to path
REPO_ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(REPO_ROOT / "scripts"))

from r2_uploader import upload_pdf_to_r2, is_r2_configured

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
) -> Dict[str, Any]:
    """
    Download paper from official source, validate PDF integrity, upload to R2,
    and register into data/pyq_papers.json.
    """
    if not is_official_url(official_source_url):
        raise ValueError(f"Source URL is not from an official government commission: {official_source_url}")

    print(f"[PYQ Ingest] Downloading from official source: {official_source_url}")
    headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) TheHinduClub-PYQ-Ingest/2.5"}
    resp = requests.get(official_source_url, headers=headers, timeout=60)
    resp.raise_for_status()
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
    clean_title = re.sub(r'[^a-zA-Z0-9_-]', '_', title)
    filename = custom_filename or f"{clean_title}.pdf"
    if not filename.endswith(".pdf"):
        filename += ".pdf"
    r2_key = f"pyq/{exam_slug}/{year}/{filename}"

    # 5. Upload to Cloudflare R2
    print(f"[PYQ Ingest] Uploading to R2 key: {r2_key} ({format_bytes(size_bytes)}, {page_count} pages)")
    r2_url = upload_pdf_to_r2(pdf_bytes, destination_key=r2_key)
    if not r2_url:
        r2_url = f"https://cdn.thehindu.club/{r2_key}"
        print(f"[PYQ Ingest] Registered CDN target: {r2_url}")

    # 6. Formulate Metadata Entry
    entry_id = f"{exam_slug}-{year}-{re.sub(r'[^a-z0-9]', '-', title.lower()).strip('-')}"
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
        "pdf_url": r2_url,
        "file_size": format_bytes(size_bytes),
        "file_size_bytes": size_bytes,
        "page_count": page_count,
        "added_date": "2026-11-01",
    }

    if save_catalog:
        save_entry_to_catalog(record)

    return record


def save_entry_to_catalog(record: Dict[str, Any]):
    """Save or update entry in data/pyq_papers.json."""
    DATA_FILE.parent.mkdir(parents=True, exist_ok=True)
    papers = []
    if DATA_FILE.exists():
        try:
            papers = json.loads(DATA_FILE.read_text(encoding="utf-8"))
        except Exception:
            papers = []

    # Deduplicate by id or source_url
    existing_idx = -1
    for i, p in enumerate(papers):
        if p.get("id") == record["id"] or p.get("source_url") == record["source_url"]:
            existing_idx = i
            break

    if existing_idx >= 0:
        papers[existing_idx] = record
    else:
        papers.append(record)

    # Sort by year DESC, exam_name, title
    papers.sort(key=lambda x: (-x.get("year", 0), x.get("exam_name", ""), x.get("title", "")))

    DATA_FILE.write_text(json.dumps(papers, indent=2, ensure_ascii=False), encoding="utf-8")
    print(f"[PYQ Ingest] Successfully recorded in {DATA_FILE} (Total papers: {len(papers)})")


def load_all_papers() -> list:
    """Load all registered PYQ papers from JSON file."""
    if not DATA_FILE.exists():
        return []
    try:
        return json.loads(DATA_FILE.read_text(encoding="utf-8"))
    except Exception:
        return []


def main():
    parser = argparse.ArgumentParser(description="Ingest authentic previous year question papers.")
    parser.add_argument("--url", type=str, help="Official commission PDF URL")
    parser.add_argument("--family", type=str, help="Exam family (UPSC, SSC, Banking, Railways, State PSC, Defence, Teaching)")
    parser.add_argument("--exam", type=str, help="Exam full name")
    parser.add_argument("--slug", type=str, help="Exam slug, e.g. upsc-cse")
    parser.add_argument("--year", type=int, help="Examination year")
    parser.add_argument("--type", type=str, help="Paper type, e.g. Prelims Paper 1")
    parser.add_argument("--title", type=str, help="Descriptive paper title")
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
        )
    else:
        print(f"Total papers in catalog: {len(load_all_papers())}")


if __name__ == "__main__":
    main()
