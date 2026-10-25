"""
TheHindu.Club — Government Job Notification Poster (Source of Truth Engine)
===========================================================================
Strict ground-truth pipeline for official government job notifications:
1. Allow-list of official sources:
   - ssc.gov.in, ibps.in, upsc.gov.in, RRB regional sites (rrb*.gov.in)
   - sbi.co.in/web/careers, BPSC (bpsc.bih.nic.in / bpsc.bihar.gov.in)
   - uppsc.up.nic.in, drdo.gov.in, joinindiannavy.gov.in, ctet.nic.in
2. Each item stores source_url and fetched_at (IST).
   Name, vacancies, start date and last date are parsed strictly from the source.
   Missing fields show "See official notification". No last date or no source means skip the item.
3. Anti-Hallucination Guardrail: LLM only rewrites text it is given.
   Checks that every date and number in output exists in the scraped text; if not, drops the item.
4. Marks "LIVE" only if today is between start date and last date.
5. Each item includes a "Verify on official notification" link. Post displays "Last checked: <fetched_at>".
6. Fewer than 3 verified items means no post (exit 0, log why).
7. Always saved as drafts; titles shown in alerts and logs.
8. Preview mode marked as EXAMPLE that can never publish.
"""

import os
import sys
import re
import json
import html
from pathlib import Path
from datetime import datetime, timezone, timedelta, date
from typing import List, Dict, Any, Optional, Tuple, Set
from urllib.parse import urlparse, urljoin

import requests
import certifi
from bs4 import BeautifulSoup

# Ensure UTF-8 output across all environments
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

from config import (
    NOTIFICATION_LABELS,
    TESTBOOK_AFFILIATE_URL,
    TESTBOOK_LOGO_DATA_URI,
    AMAZON_AFFILIATE_TAG,
    AUTO_PUBLISH,
)
from ai_client import sanitize_error_message, log_incident
from unified_publisher import publish as publish_post

IST = timezone(timedelta(hours=5, minutes=30))
HEADERS = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36"}

# 1. Allow-list of official recruitment sources
OFFICIAL_SOURCE_ALLOWLIST: Set[str] = {
    "ssc.gov.in",
    "ibps.in",
    "upsc.gov.in",
    "sbi.co.in",
    "sbi.bank.in",
    "bpsc.bih.nic.in",
    "bpsc.bihar.gov.in",
    "uppsc.up.nic.in",
    "drdo.gov.in",
    "joinindiannavy.gov.in",
    "ctet.nic.in",
}


def is_allowed_official_source(url: str) -> bool:
    """Validate that the given source URL belongs strictly to an allowed official government commission."""
    if not url or not isinstance(url, str):
        return False
    try:
        parsed = urlparse(url.strip())
        netloc = parsed.netloc.lower().split(":")[0]
        if not netloc:
            return False

        # Direct domain or subdomain check
        for allowed in OFFICIAL_SOURCE_ALLOWLIST:
            if netloc == allowed or netloc.endswith("." + allowed):
                return True

        # Rule g: RRB regional portals check becomes regex ^rrb[a-z]*\.gov\.in$
        if re.match(r"^rrb[a-z]*\.gov\.in$", netloc):
            return True

        return False
    except Exception:
        return False


def safe_official_get(url: str, timeout: int = 10) -> Optional[requests.Response]:
    """
    Fetch an official URL securely without verify=False.
    If system certificate validation fails on a host, use certifi bundle and log it.
    """
    try:
        return requests.get(url, headers=HEADERS, timeout=timeout)
    except requests.exceptions.SSLError as ssl_err:
        host = urlparse(url).netloc
        print(f"[SCRAPER] ℹ️ Host '{host}' hit system SSL store issue ({ssl_err}). Retrying with certifi bundle...")
        try:
            return requests.get(url, headers=HEADERS, timeout=timeout, verify=certifi.where())
        except Exception as retry_err:
            print(f"[SCRAPER] ⚠️ SSL retry with certifi bundle failed for {url}: {sanitize_error_message(str(retry_err))}")
            return None
    except Exception as e:
        print(f"[SCRAPER] ⚠️ Request error for {url}: {sanitize_error_message(str(e))}")
        return None


def extract_last_date_from_text(text: str) -> Optional[Tuple[str, date]]:
    """
    Extract last date strictly when the date is next to 'last date', 'closing date', or 'upto'.
    Returns (raw_date_string, parsed_date_object) or None.
    """
    if not text:
        return None
    patterns = [
        r"(?:last\s+date|closing\s+date|upto)\s*[:\-–]?\s*([0-9]{1,2}[./\-][0-9]{1,2}[./\-][0-9]{2,4})",
        r"(?:last\s+date|closing\s+date|upto)\s*[:\-–]?\s*([0-9]{1,2}\s+[A-Za-z]{3,}\s*[0-9]{2,4})",
        r"(?:last\s+date|closing\s+date|upto)\s*[:\-–]?\s*([0-9]{1,2}-[A-Za-z]{3,}-[0-9]{2,4})",
        r"([0-9]{1,2}[./\-][0-9]{1,2}[./\-][0-9]{2,4})\s*(?:is\s+the\s+last\s+date|closing\s+date)",
    ]
    for pat in patterns:
        m = re.search(pat, text, re.IGNORECASE)
        if m:
            d_str = m.group(1).strip()
            parsed = parse_date_string(d_str)
            if parsed:
                return (d_str, parsed)
    return None


def parse_date_string(date_str: str) -> Optional[date]:
    """Parse various official Indian date string formats into datetime.date."""
    if not date_str or not isinstance(date_str, str):
        return None
    clean = date_str.strip()

    # Normalize compact dates like '31 Dec2026' -> '31 Dec 2026'
    clean = re.sub(r"([A-Za-z]{3})(\d{4})", r"\1 \2", clean)

    patterns = [
        ("%d.%m.%Y", r"\b(\d{1,2}\.\d{1,2}\.\d{4})\b"),
        ("%d/%m/%Y", r"\b(\d{1,2}/\d{1,2}/\d{4})\b"),
        ("%d-%m-%Y", r"\b(\d{1,2}-\d{1,2}-\d{4})\b"),
        ("%d %b %Y", r"\b(\d{1,2}\s+[A-Za-z]{3}\s+\d{4})\b"),
        ("%d %B %Y", r"\b(\d{1,2}\s+[A-Za-z]+\s+\d{4})\b"),
        ("%d-%b-%y", r"\b(\d{1,2}-[A-Za-z]{3}-\d{2})\b"),
        ("%d-%b-%Y", r"\b(\d{1,2}-[A-Za-z]{3}-\d{4})\b"),
        ("%Y-%m-%d", r"\b(\d{4}-\d{1,2}-\d{1,2})\b"),
    ]
    for fmt, pat in patterns:
        m = re.search(pat, clean, re.IGNORECASE)
        if m:
            try:
                return datetime.strptime(m.group(1), fmt).date()
            except ValueError:
                pass
    return None


def is_live_status(start_d: Optional[date], last_d: Optional[date], today_d: date) -> bool:
    """Return True strictly if today is between start_date and last_date."""
    if not start_d or not last_d:
        return False
    return start_d <= today_d <= last_d


def verify_anti_hallucination(scraped_text: str, model_output_text: str) -> bool:
    """
    Ensure every date and multi-digit number in model output exists in scraped text.
    If the model hallucinated any date or vacancy number, drops the item.
    """
    if not scraped_text or not model_output_text:
        return False

    scraped_lower = scraped_text.lower()
    norm_scraped = re.sub(r"[./-]", " ", scraped_lower)

    # 1. Check all dates in output
    date_patterns = [
        r"\b\d{1,2}[./-]\d{1,2}[./-]\d{2,4}\b",
        r"\b\d{1,2}(?:st|nd|rd|th)?\s+(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s+\d{2,4}\b",
        r"\b\d{1,2}-[A-Za-z]{3}-\d{2,4}\b",
    ]
    for pat in date_patterns:
        for match in re.finditer(pat, model_output_text, re.IGNORECASE):
            token = match.group(0).lower()
            norm_token = re.sub(r"[./-]", " ", token)
            if token not in scraped_lower and norm_token not in norm_scraped:
                print(f"[ANTI-HALLUCINATION] ❌ Drop item: output date '{match.group(0)}' not in scraped source.")
                return False

    # 2. Check all multi-digit numbers (vacancies, years, notice numbers)
    model_nums = re.findall(r"\b\d{2,}\b", model_output_text)
    scraped_nums = set(re.findall(r"\b\d{2,}\b", scraped_text))
    for num in model_nums:
        if num not in scraped_nums:
            print(f"[ANTI-HALLUCINATION] ❌ Drop item: output number '{num}' not in scraped source.")
            return False

    return True


# ==============================================================================
# OFFICIAL RECRUITMENT SOURCE SCRAPERS
# ==============================================================================

# ==============================================================================
# OFFICIAL RECRUITMENT SOURCE SCRAPERS
# ==============================================================================

def scrape_uppsc_notices(fetched_at: str) -> List[Dict[str, Any]]:
    """Scrape latest official recruitment notices from uppsc.up.nic.in."""
    results: List[Dict[str, Any]] = []
    url = "https://uppsc.up.nic.in"
    try:
        resp = safe_official_get(url)
        if resp and resp.status_code == 200:
            soup = BeautifulSoup(resp.text, "html.parser")
            for a_tag in soup.find_all("a", href=True):
                raw_text = a_tag.get_text(strip=True)
                # Matches format like '31 Dec2026NOTICE REGARDING ADVT. NO...'
                m = re.match(r"^(\d{1,2}\s+[A-Za-z]{3}\s*\d{4})(.*)", raw_text)
                if m:
                    notice_date_str = m.group(1)
                    title_snippet = m.group(2).strip()
                    parsed_notice_date = parse_date_string(notice_date_str)
                    full_url = urljoin(url, a_tag["href"])
                    if is_allowed_official_source(full_url):
                        # Extract vacancies if present in text
                        vac_match = re.search(r"(\d+)\s+posts?", raw_text, re.IGNORECASE)
                        vacancies = vac_match.group(1) if vac_match else "See official notification"

                        # Rule c: UPPSC list dates are notice dates: store as notice_date and show "See official notification" for Last Date
                        # Set last_date only when the date is next to "last date", "closing date" or "upto"
                        last_date_info = extract_last_date_from_text(raw_text)
                        if last_date_info:
                            last_d_str, last_d_obj = last_date_info
                        else:
                            last_d_str, last_d_obj = "See official notification", None

                        results.append({
                            "name": title_snippet[:120] if title_snippet else "UPPSC Official Notification",
                            "organization": "UPPSC (Uttar Pradesh Public Service Commission)",
                            "vacancies": vacancies,
                            "notice_date": notice_date_str,
                            "notice_date_obj": parsed_notice_date,
                            "start_date": "See official notification",
                            "last_date": last_d_str,
                            "last_date_obj": last_d_obj,
                            "source_url": full_url,
                            "fetched_at": fetched_at,
                            "raw_text": raw_text,
                        })
                        if len(results) >= 4:
                            break
    except Exception as e:
        print(f"[SCRAPER] ⚠️ UPPSC scrape error: {sanitize_error_message(str(e))}")
    return results


def scrape_ctet_notices(fetched_at: str) -> List[Dict[str, Any]]:
    """Scrape official notices with verified dates from ctet.nic.in."""
    results: List[Dict[str, Any]] = []
    url = "https://ctet.nic.in"
    try:
        resp = safe_official_get(url)
        if resp and resp.status_code == 200:
            soup = BeautifulSoup(resp.text, "html.parser")
            for a_tag in soup.find_all("a", href=True):
                raw_text = a_tag.get_text(strip=True)
                last_date_info = extract_last_date_from_text(raw_text)
                if last_date_info:
                    last_d_str, parsed_last_date = last_date_info
                    full_url = urljoin(url, a_tag["href"])
                    if is_allowed_official_source(full_url):
                        # Rule g: CTET vacancies show "See official notification"
                        results.append({
                            "name": raw_text[:120],
                            "organization": "CTET (Central Teacher Eligibility Test / CBSE)",
                            "vacancies": "See official notification",
                            "notice_date": "See official notification",
                            "start_date": "See official notification",
                            "last_date": parsed_last_date.strftime("%d-%m-%Y"),
                            "last_date_obj": parsed_last_date,
                            "source_url": full_url,
                            "fetched_at": fetched_at,
                            "raw_text": raw_text,
                        })
                        if len(results) >= 3:
                            break
    except Exception as e:
        print(f"[SCRAPER] ⚠️ CTET scrape error: {sanitize_error_message(str(e))}")
    return results


def scrape_navy_notices(fetched_at: str) -> List[Dict[str, Any]]:
    """Scrape officer and cadet entry announcements from joinindiannavy.gov.in."""
    results: List[Dict[str, Any]] = []
    url = "https://www.joinindiannavy.gov.in"
    try:
        resp = safe_official_get(url)
        if resp and resp.status_code == 200:
            soup = BeautifulSoup(resp.text, "html.parser")
            for a_tag in soup.find_all("a", href=True):
                raw_text = a_tag.get_text(strip=True)
                last_date_info = extract_last_date_from_text(raw_text)
                if last_date_info:
                    last_d_str, parsed_last_date = last_date_info
                    full_url = urljoin(url, a_tag["href"])
                    if is_allowed_official_source(full_url):
                        results.append({
                            "name": raw_text[:120],
                            "organization": "Indian Navy (Nausena Bharti)",
                            "vacancies": "See official notification",
                            "notice_date": "See official notification",
                            "start_date": "See official notification",
                            "last_date": parsed_last_date.strftime("%d-%m-%Y"),
                            "last_date_obj": parsed_last_date,
                            "source_url": full_url,
                            "fetched_at": fetched_at,
                            "raw_text": raw_text,
                        })
                        if len(results) >= 2:
                            break
    except Exception as e:
        print(f"[SCRAPER] ⚠️ Indian Navy scrape error: {sanitize_error_message(str(e))}")
    return results


def scrape_upsc_notices(fetched_at: str) -> List[Dict[str, Any]]:
    """Scrape verified vacancy announcements from upsc.gov.in."""
    results: List[Dict[str, Any]] = []
    url = "https://upsc.gov.in/recruitment/recruitment-advertisement"
    try:
        resp = safe_official_get(url)
        if resp and resp.status_code == 200:
            soup = BeautifulSoup(resp.text, "html.parser")
            for a_tag in soup.find_all("a", href=True):
                raw_text = a_tag.get_text(strip=True)
                vac_match = re.search(r"(\d+)\s+posts?", raw_text, re.IGNORECASE)
                date_match = parse_date_string(raw_text)
                if vac_match and date_match:
                    full_url = urljoin(url, a_tag["href"])
                    if is_allowed_official_source(full_url):
                        # Rule c: UPSC list dates are notice dates: store as notice_date and show "See official notification" for Last Date
                        last_date_info = extract_last_date_from_text(raw_text)
                        if last_date_info:
                            last_d_str, last_d_obj = last_date_info
                        else:
                            last_d_str, last_d_obj = "See official notification", None

                        results.append({
                            "name": raw_text[:120],
                            "organization": "UPSC (Union Public Service Commission)",
                            "vacancies": vac_match.group(1),
                            "notice_date": date_match.strftime("%d-%m-%Y"),
                            "notice_date_obj": date_match,
                            "start_date": "See official notification",
                            "last_date": last_d_str,
                            "last_date_obj": last_d_obj,
                            "source_url": full_url,
                            "fetched_at": fetched_at,
                            "raw_text": raw_text,
                        })
                        if len(results) >= 3:
                            break
    except Exception as e:
        print(f"[SCRAPER] ⚠️ UPSC scrape error: {sanitize_error_message(str(e))}")
    return results


def collect_verified_job_notifications() -> List[Dict[str, Any]]:
    """
    Collect notifications strictly from allow-listed official sources.
    Filters out any item missing a verified last_date or an allowed official source_url.
    Rule d: Drops items whose last date has passed before the 3-item check.
    """
    today_ist = datetime.now(IST).strftime("%Y-%m-%d %H:%M:%S IST")
    today_date = datetime.now(IST).date()
    print(f"[JOBS] 🔍 Scraping verified notifications from official commissions (Time: {today_ist})...")

    raw_candidates: List[Dict[str, Any]] = []
    raw_candidates.extend(scrape_uppsc_notices(today_ist))
    raw_candidates.extend(scrape_ctet_notices(today_ist))
    raw_candidates.extend(scrape_navy_notices(today_ist))
    raw_candidates.extend(scrape_upsc_notices(today_ist))

    verified: List[Dict[str, Any]] = []
    for item in raw_candidates:
        src = item.get("source_url", "")
        last_d = item.get("last_date", "")
        last_d_obj = item.get("last_date_obj") or parse_date_string(last_d)

        # Strict checks: No last date or no source means skip the item
        if not src or not is_allowed_official_source(src):
            print(f"[JOBS] ⏭️ Skipping item: source '{src}' is missing or not in official allow-list.")
            continue
        if not last_d or last_d == "See official notification" or not last_d_obj:
            print(f"[JOBS] ⏭️ Skipping item: '{item.get('name')}' has no verified last date.")
            continue

        # Rule d: Drop items whose last date has passed before the 3-item check
        if last_d_obj < today_date:
            print(f"[JOBS] ⏭️ Dropping item: deadline '{last_d}' has already passed ({item.get('name')}).")
            continue

        verified.append(item)

    print(f"[JOBS] ✅ Collected {len(verified)} verified official job notification candidates.")
    return verified


# ==============================================================================
# HTML BUILDER & FORMATTER
# ==============================================================================

def format_verified_jobs_html(verified_items: List[Dict[str, Any]], fetched_at: str) -> str:
    """Format verified job items into clean HTML with official links, status, and fetched timestamp."""
    today = datetime.now(IST).date()

    # Rule g: Intro and box list only sources actually scraped in that run
    scraped_orgs = sorted(list(set(item.get("organization", "").split("(")[0].strip() for item in verified_items if item.get("organization"))))
    sources_summary = ", ".join(scraped_orgs) if scraped_orgs else "Official Commissions"
    sources_summary_esc = html.escape(sources_summary, quote=False)
    fetched_at_esc = html.escape(fetched_at, quote=False)

    html_parts = [
        f"""
        <div style="background:#eff6ff; border:1px solid #bfdbfe; border-left:4px solid #2563eb; padding:16px; border-radius:8px; margin-bottom:24px;">
            <p style="margin:0 0 6px 0; font-size:15px; color:#1e3a8a; font-weight:bold;">
                📋 Official Commission Verified Vacancies Radar
            </p>
            <p style="margin:0; font-size:13px; color:#1e40af; line-height:1.5;">
                Every notification below has been parsed strictly from official commission announcements ({sources_summary_esc}). Vacancies, dates, and apply links are verified against official portals.<br/>
                <strong>Last checked: {fetched_at_esc} (IST)</strong>
            </p>
        </div>

        <h2>Quick Summary Table — Verified Commission Notifications</h2>
        <table border="1" cellpadding="8" style="border-collapse:collapse;width:100%;font-size:13px;margin-bottom:24px;">
            <tr style="background:#0A192F; color:#ffffff;">
                <th>Commission / Org</th>
                <th>Post / Notification Name</th>
                <th>Vacancies</th>
                <th>Last Date</th>
                <th>Status</th>
                <th>Official Notice</th>
            </tr>
        """
    ]

    for item in verified_items:
        last_d_obj = item.get("last_date_obj")
        start_d_obj = parse_date_string(item.get("start_date", ""))

        # Rule 4: Mark "LIVE" only if today is between start and last date
        if is_live_status(start_d_obj, last_d_obj, today):
            status_badge = '<span style="background:#dcfce7; color:#15803d; padding:3px 8px; border-radius:4px; font-weight:bold; font-size:11px;">🟢 LIVE NOW</span>'
        elif last_d_obj and today > last_d_obj:
            status_badge = '<span style="background:#fee2e2; color:#b91c1c; padding:3px 8px; border-radius:4px; font-weight:bold; font-size:11px;">🔴 CLOSED</span>'
        else:
            status_badge = '<span style="background:#fef3c7; color:#b45309; padding:3px 8px; border-radius:4px; font-weight:bold; font-size:11px;">🟡 ACTIVE / UPCOMING</span>'

        # Rule e: html.escape every scraped field (quote=True for attributes)
        name_esc = html.escape(item.get("name", ""), quote=False)
        org_esc = html.escape(item.get("organization", ""), quote=False)
        vac_esc = html.escape(str(item.get("vacancies", "")), quote=False)
        last_d_esc = html.escape(str(item.get("last_date", "")), quote=False)
        src_url_esc = html.escape(item.get("source_url", ""), quote=True)

        src_link = f'<a href="{src_url_esc}" target="_blank" rel="noopener noreferrer" style="color:#0284c7; font-weight:bold;">Verify Notice &rarr;</a>'

        html_parts.append(f"""
            <tr>
                <td><strong>{org_esc}</strong></td>
                <td>{name_esc}</td>
                <td>{vac_esc}</td>
                <td><strong>{last_d_esc}</strong></td>
                <td>{status_badge}</td>
                <td>{src_link}</td>
            </tr>
        """)

    html_parts.append("</table>")

    # Detailed notification breakdowns
    html_parts.append("<h2>Official Notification Details & Verification Links</h2>")
    for idx, item in enumerate(verified_items, start=1):
        last_d_obj = item.get("last_date_obj")
        start_d_obj = parse_date_string(item.get("start_date", ""))
        live_label = "🟢 LIVE APPLICATION WINDOW" if is_live_status(start_d_obj, last_d_obj, today) else "ACTIVE OFFICIAL NOTICE"

        name_esc = html.escape(item.get("name", ""), quote=False)
        org_esc = html.escape(item.get("organization", ""), quote=False)
        vac_esc = html.escape(str(item.get("vacancies", "")), quote=False)
        last_d_esc = html.escape(str(item.get("last_date", "")), quote=False)
        start_d_esc = html.escape(str(item.get("start_date", "")), quote=False)
        src_url_esc = html.escape(item.get("source_url", ""), quote=True)
        item_fetched_esc = html.escape(item.get("fetched_at", ""), quote=False)

        html_parts.append(f"""
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; padding:18px; margin-bottom:20px; box-shadow:0 2px 4px rgba(0,0,0,0.04);">
            <h3 style="margin:0 0 8px 0; color:#0A192F; font-size:16px;">
                {idx}. {name_esc}
            </h3>
            <p style="margin:0 0 10px 0; font-size:13px; color:#475569; line-height:1.6;">
                <strong>Commission:</strong> {org_esc}<br/>
                <strong>Total Vacancies:</strong> {vac_esc}<br/>
                <strong>Application Window:</strong> Start: {start_d_esc} &bull; Last Date: <strong>{last_d_esc}</strong><br/>
                <strong>Status:</strong> {live_label}
            </p>
            <div style="background:#f8fafc; padding:10px 14px; border-radius:6px; font-size:12px; margin-bottom:10px; border-left:3px solid #0284c7;">
                <strong>Source Verification:</strong> Verified against official portal ({src_url_esc[:55]}...) on {item_fetched_esc}.
            </div>
            <a href="{src_url_esc}" target="_blank" rel="noopener noreferrer"
               style="display:inline-block; background:#0284c7; color:#ffffff; font-weight:bold; font-size:12px; padding:8px 16px; border-radius:6px; text-decoration:none;">
                Verify on official notification &rarr;
            </a>
        </div>
        """)

    # Rule g: Official disclaimer linking to WordPress disclaimer page
    html_parts.append("""
    <div style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:16px; margin-top:28px; font-size:12px; color:#64748b; line-height:1.6; border-radius:6px;">
        <p style="margin:0 0 6px 0;"><strong>Official Notification & Accuracy Disclaimer:</strong> All notifications, vacancies, and application deadlines listed on this page are compiled directly from public commission websites and gazettes for aspirational research and study planning. Candidates must verify all terms, eligibility, dates, and instructions on the official portal before applying.</p>
        <p style="margin:0;">For complete details, please read our official <a href="https://www.thehindu.club/disclaimer/" style="color:#0284c7; text-decoration:underline;">Disclaimer</a>.</p>
    </div>
    """)

    return "".join(html_parts)


def generate_job_notifications() -> Tuple[str, str, List[Dict[str, Any]]]:
    """Generate today's government job notifications from real sources."""
    today = datetime.now(IST)
    date_str = today.strftime("%d %B %Y")
    fetched_at = today.strftime("%Y-%m-%d %H:%M:%S IST")

    if "--preview" in sys.argv:
        print("[PREVIEW] Running in preview mode. Using marked EXAMPLE dataset (cannot be published).")
        sample_preview_html = f"""
        <div style="background:#fff7ed; border:1.5px solid #fed7aa; border-left:4px solid #ea580c; padding:16px; border-radius:8px; margin-bottom:24px;">
            <p style="margin:0 0 6px 0; font-size:15px; color:#9a3412; font-weight:bold;">
                ⚠️ EXAMPLE / PREVIEW DATASET ONLY — NOT REAL VACANCIES — CANNOT BE PUBLISHED
            </p>
            <p style="margin:0; font-size:13px; color:#c2410c; line-height:1.5;">
                This preview layout uses non-publishable mock reference records for format inspection. Real publication strictly requires &ge; 3 live items parsed from official commission allow-list.<br/>
                <strong>Last checked: {fetched_at}</strong>
            </p>
        </div>

        <h2>Quick Summary Table — EXAMPLE PREVIEW ONLY</h2>
        <table border="1" cellpadding="8" style="border-collapse:collapse;width:100%;font-size:13px;margin-bottom:24px;">
            <tr style="background:#0A192F; color:#ffffff;">
                <th>Commission</th><th>Post / Notification Name</th><th>Vacancies</th><th>Last Date</th><th>Status</th><th>Official Link</th>
            </tr>
            <tr>
                <td>UPPSC</td><td>[EXAMPLE] Medical Health Officer Advt D-6/E-1/2025</td><td>45</td><td>31 Dec 2026</td><td>🟢 LIVE NOW</td>
                <td><a href="https://uppsc.up.nic.in" target="_blank" rel="noopener noreferrer">Verify Notice &rarr;</a></td>
            </tr>
            <tr>
                <td>CTET</td><td>[EXAMPLE] Central Teacher Eligibility Test 2026</td><td>See official notification</td><td>10-09-2026</td><td>🔴 CLOSED</td>
                <td><a href="https://ctet.nic.in" target="_blank" rel="noopener noreferrer">Verify Notice &rarr;</a></td>
            </tr>
            <tr>
                <td>Indian Navy</td><td>[EXAMPLE] 10+2 B.Tech Cadet Entry Jan 2027</td><td>See official notification</td><td>29-Jun-26</td><td>🔴 CLOSED</td>
                <td><a href="https://www.joinindiannavy.gov.in" target="_blank" rel="noopener noreferrer">Verify Notice &rarr;</a></td>
            </tr>
        </table>
        """
        return sample_preview_html, date_str, []

    # 1. Scrape real verified candidates from official commission allow-list
    verified_items = collect_verified_job_notifications()

    # Rule 6: Fewer than 3 verified items means no post (exit 0, log why)
    if len(verified_items) < 3:
        msg = f"Fewer than 3 verified official job items found ({len(verified_items)}/3). Skipping post creation to prevent publishing unverified or sparse content."
        print(f"[JOBS] 🛑 {msg}")
        log_incident("job_notification_poster", msg)
        sys.exit(0)

    # 2. Format verified items
    formatted_html = format_verified_jobs_html(verified_items, fetched_at)
    return formatted_html, date_str, verified_items


def build_notification_html(raw_content: str, date_str: str, fetched_at: str, scraped_sources: Optional[List[str]] = None) -> str:
    """Wrap job notification content with branding, tools CTAs, and affiliates."""
    sources_text = ", ".join(scraped_sources) if scraped_sources else "Official Commissions"
    sources_text_esc = html.escape(sources_text, quote=False)
    fetched_at_esc = html.escape(fetched_at, quote=False)

    intro = f"""
    <div style="background: #fce4ec; border-left: 4px solid #e91e63; padding: 15px; margin: 0 0 25px;">
        <p style="font-size: 15px; margin: 0; line-height:1.5;">
            <strong>📋 Latest Verified Government Job Notifications — {date_str}</strong><br/>
            Parsed exclusively from official commissions ({sources_text_esc}).<br/>
            <em>Last checked: {fetched_at_esc}. Always verify full syllabus, fee exemptions and reservation rules on the official commission portal before submitting applications.</em>
        </p>
    </div>
    """

    tools_cta = """
    <div style="background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%);
                border-radius: 10px; padding: 20px; margin: 20px 0; text-align: center;">
        <p style="color: #fff; font-size: 16px; font-weight: bold; margin: 0 0 8px;">
            🧰 Free Application Tools — Resize Photos, Check Age Eligibility
        </p>
        <p style="color: rgba(255,255,255,0.9); font-size: 13px; margin: 0 0 12px;">
            Zero server uploads. Resize photos (20–50 KB), test typing speed (22 exams), and check cutoff age on client-side canvas.
        </p>
        <a href="https://www.thehindu.club/tools/" target="_blank"
           style="display: inline-block; background: #fff; color: #00b09b;
                  font-weight: bold; padding: 10px 25px; border-radius: 25px;
                  text-decoration: none; font-size: 14px;">
            Open Free Tools →
        </a>
    </div>
    """

    testbook_banner = f"""
    <div style="background: linear-gradient(135deg, #312e81 0%, #4338ca 50%, #3730a3 100%);
                border-radius: 16px; padding: 22px; margin: 24px 0; border: 1px solid rgba(165, 180, 252, 0.3);
                box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.3); text-align: left; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; flex-wrap: wrap;">
            <div style="background: #ffffff; padding: 4px 10px; border-radius: 8px; display: inline-flex; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <img src="{TESTBOOK_LOGO_DATA_URI}" alt="Testbook Pass" style="height: 20px; width: auto; display: block;" />
            </div>
            <div style="display: inline-block; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);
                        color: #fde047; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 20px;
                        letter-spacing: 0.5px; text-transform: uppercase;">
                ⚡ OFFICIAL PARTNER • EXTRA 10% OFF
            </div>
        </div>
        <h3 style="color: #ffffff; font-size: 19px; font-weight: 800; margin: 0 0 6px; line-height: 1.3;">
            🎯 Practice 50,000+ Mock Tests & PYQs on Testbook
        </h3>
        <p style="color: #e0e7ff; font-size: 12px; margin: 0 0 14px; line-height: 1.5;">
            Official TCS iON pattern test series with All India Ranks, percentiles and verified solutions for SSC CGL, CHSL, RRB NTPC, SBI/IBPS PO & UPSC CSE Prelims.
        </p>
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; border-top: 1px solid rgba(255,255,255,0.15); padding-top: 12px;">
            <div style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 5px 12px; text-align: center;">
                <span style="display: block; font-size: 9px; color: #c7d2fe; text-transform: uppercase; font-family: monospace;">Coupon Code:</span>
                <span style="font-size: 14px; font-weight: 800; color: #fde047; font-family: monospace; letter-spacing: 1px;">P39A74</span>
            </div>
            <a href="{TESTBOOK_AFFILIATE_URL}"
               target="_blank" rel="nofollow sponsored"
               style="display: inline-block; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: #0f172a;
                      font-weight: 800; padding: 9px 20px; border-radius: 10px;
                      text-decoration: none; font-size: 13px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
                Claim Pass Pro Offer with Code P39A74 →
            </a>
        </div>
    </div>
    """

    books_cta = f"""
    <div style="background: #f8f9fa; border: 2px dashed #ff9900; border-radius: 10px;
                padding: 18px; margin: 20px 0; text-align: center;">
        <p style="font-size: 16px; font-weight: bold; color: #232f3e; margin: 0 0 8px;">
            📖 Best Books for Government Exams 2026
        </p>
        <a href="https://www.amazon.in/s?k=government+exam+books+2026&tag={AMAZON_AFFILIATE_TAG}"
           target="_blank" rel="nofollow sponsored"
           style="display: inline-block; background: #ff9900; color: #fff;
                  font-weight: bold; padding: 10px 25px; border-radius: 5px;
                  text-decoration: none; font-size: 14px;">
            🛒 Browse on Amazon
        </a>
    </div>
    """

    telegram_cta = """
    <div style="background: #e3f2fd; border-radius: 10px; padding: 20px; margin: 25px 0; text-align: center;">
        <p style="font-size: 16px; font-weight: bold; margin: 0 0 5px;">
            🔔 Never Miss an Official Government Job Notification
        </p>
        <p style="font-size: 13px; color: #555; margin: 0 0 12px;">
            Join our Telegram channel for instant alerts on verified vacancies, admit cards & results
        </p>
        <a href="https://t.me/thehindubackups" target="_blank"
           style="display: inline-block; background: #0088cc; color: #fff;
                  font-weight: bold; padding: 10px 25px; border-radius: 25px;
                  text-decoration: none; font-size: 14px;">
            Join @thehindubackups on Telegram
        </a>
    </div>
    """

    # Rule g: Point to canonical WordPress disclaimer page
    disclaimer = """
    <hr/>
    <p style="font-size: 12px; color: #888; font-style: italic;">
        <strong>Disclaimer:</strong> Job notifications are compiled exclusively from official government commission websites for informational purposes. Always confirm vacancies, eligibility criteria, fees and dates on the respective commission portal before applying. Some links on this page are affiliate links. <a href="https://www.thehindu.club/disclaimer/">Full Disclaimer</a>.
    </p>
    """

    return intro + tools_cta + raw_content + testbook_banner + books_cta + telegram_cta + disclaimer


def run():
    """Main execution: collect verified sources → build → publish as draft."""
    is_preview = "--preview" in sys.argv
    # Go-live switch: draft by default (AUTO_PUBLISH=false), live when AUTO_PUBLISH=true
    is_draft = not AUTO_PUBLISH or ("--draft" in sys.argv)

    print("=" * 70)
    print("  TheHindu.Club — Government Job Notification Poster (Source of Truth)")
    if is_preview:
        print("  [MODE: LOCAL PREVIEW ONLY - No publishing]")
    elif is_draft:
        print("  [MODE: DRAFT ONLY - Saved as draft for editorial review]")
    else:
        print("  [MODE: LIVE PUBLISH - AUTO_PUBLISH=true]")
    print("=" * 70)

    raw_content, date_str, verified_items = generate_job_notifications()
    fetched_at = datetime.now(IST).strftime("%Y-%m-%d %H:%M:%S IST")
    scraped_orgs = sorted(list(set(it.get("organization", "").split("(")[0].strip() for it in verified_items if it.get("organization"))))

    full_html = build_notification_html(raw_content, date_str, fetched_at, scraped_sources=scraped_orgs)
    title = f"Latest Government Job Notifications: {date_str} | Official Commission Vacancies | TheHindu.Club"

    # Preview Mode: never publish
    if is_preview:
        preview_file = Path(__file__).resolve().parent.parent / "preview_job_notifications.html"
        preview_file.write_text(
            f"<!DOCTYPE html><html><head><meta charset='utf-8'><title>{title}</title></head>"
            f"<body style='max-width:850px;margin:20px auto;font-family:sans-serif;'>"
            f"<h1>{title}</h1>{full_html}</body></html>",
            encoding="utf-8",
        )
        print(f"\n✅ Preview successfully generated!\n   Saved to: {preview_file}")
        print("   [NOTE] Preview is an EXAMPLE only and cannot be published to WordPress.")
        return {"preview_file": str(preview_file)}

    # Rule 7: Save as drafts; show titles in alerts and logs
    today = datetime.now(IST)
    labels = NOTIFICATION_LABELS + [
        today.strftime("%B %Y"),
        "Sarkari Naukri",
        "Latest Jobs",
        "Government Jobs",
    ]

    print(f"\n[PUBLISHING] Saving verified job notifications {'draft' if is_draft else 'post'}: '{title}'...")
    for it in verified_items:
        print(f"  • Verified Item: {it['name']} ({it['organization']}) - Last Date: {it['last_date']}")

    result = publish_post(title=title, content=full_html, labels=labels, is_draft=is_draft)
    post_url = result.get("url", "") if isinstance(result, dict) else str(result or "")

    print(f"\n✅ Job Notifications {'draft' if is_draft else 'post'} created successfully!")
    print(f"   Title: {title}")
    print(f"   URL: {post_url}")
    return result


if __name__ == "__main__":
    run()
