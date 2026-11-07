"""
The Hindu Club — Permalink & Canonical Section Redirect Verifier (#B3)
=====================================================================
Audits:
1. Canonical section post URL returns HTTP 200: /<section>/<slug>/
2. Old bare post URL returns HTTP 301 redirecting to canonical section in a SINGLE HOP: /<slug>/ -> /<section>/<slug>/
3. Old .html post URL returns HTTP 301 redirecting to canonical section in a SINGLE HOP: /<slug>.html -> /<section>/<slug>/
4. Section hub page returns HTTP 200: /editorial-analysis/
5. Tool page returns HTTP 200: /tools/age-calculator/
6. Standard static page returns HTTP 200: /contact/
7. Section archive pagination returns HTTP 200: /editorial-analysis/page/2/

Usage:
  python scripts/check_permalinks.py --url https://thehindu.club
  python scripts/check_permalinks.py --dry-run
"""

import sys
import os
import argparse
from typing import List, Dict, Any, Optional
import requests

if hasattr(sys.stdout, "reconfigure"):
    try:
        sys.stdout.reconfigure(encoding="utf-8")
    except Exception:
        pass

from sections import VALID_SECTIONS, SLOT_TYPE_SECTION_MAP, get_post_section

# Archives that have a paginated route in the theme (functions.php early router).
PAGINATED_SECTIONS = {"editorial-analysis", "current-affairs"}


def simulate_local_redirect_rules(path: str, post_registry: Optional[Dict[str, str]] = None) -> Dict[str, Any]:
    """
    Model the theme's redirect and rewrite rules locally (dry-run mode).
    This is a model of the PHP rules, not a request to the server; live mode
    (without --dry-run) checks the real site. Keep the two in step.
    post_registry: maps slug -> canonical section.
    """
    clean = path.strip().strip("/")
    registry = post_registry or {
        "the-hindu-editorial-31-october-2026": "editorial-analysis",
        "daily-upsc-prelims-quiz-31-october-2026": "quiz",
        "pib-5-minute-factsheet-31-october-2026": "current-affairs",
    }

    # Reserved routes
    reserved_hubs = set(VALID_SECTIONS) | {"tools", "exam", "community", "downloads", "steno", "contact", "about"}

    # Case 0: Empty path (home)
    if not clean:
        return {"status_code": 200, "final_url": "/"}

    is_html = clean.endswith(".html")
    stem = clean[:-5] if is_html else clean
    segments = stem.split("/")

    # Check for pagination: /editorial-analysis/page/N and /current-affairs/page/N.
    # Mirrors the early router in functions.php (thehinduclub_early_page_router).
    # Only these two archives have a route; page 1 redirects to the hub.
    if len(segments) == 3 and segments[0] in PAGINATED_SECTIONS and segments[1] == "page":
        if segments[2].isdigit() and int(segments[2]) >= 2:
            return {"status_code": 200, "final_url": f"/{clean}/"}
        if segments[2].isdigit() and int(segments[2]) == 1:
            return {"status_code": 301, "location": f"/{segments[0]}/", "hop_count": 1}
        return {"status_code": 404, "final_url": f"/{clean}/"}

    # Check for tool: /tools/age-calculator
    if len(segments) == 2 and segments[0] == "tools":
        return {"status_code": 200, "final_url": f"/{clean}/"}

    # Check for hub: /editorial-analysis
    if len(segments) == 1 and segments[0] in reserved_hubs:
        return {"status_code": 200, "final_url": f"/{segments[0]}/"}

    # Check for canonical single post: /<section>/<slug>
    if len(segments) == 2 and segments[0] in VALID_SECTIONS and not is_html:
        slug = segments[1]
        canonical_sec = registry.get(slug, "editorial-analysis")
        if segments[0] == canonical_sec:
            return {"status_code": 200, "final_url": f"/{segments[0]}/{slug}/"}
        else:
            # Wrong section -> 301 to correct section
            return {
                "status_code": 301,
                "location": f"/{canonical_sec}/{slug}/",
                "hop_count": 1,
            }

    # Case: Old bare slug: /<slug>/ or /<slug>.html
    if len(segments) == 1:
        slug = segments[0]
        if slug in registry:
            sec = registry[slug]
            return {
                "status_code": 301,
                "location": f"/{sec}/{slug}/",
                "hop_count": 1,
            }

    # Case: Section URL with .html: /<section>/<slug>.html
    if len(segments) == 2 and segments[0] in VALID_SECTIONS and is_html:
        slug = segments[1]
        sec = registry.get(slug, segments[0])
        return {
            "status_code": 301,
            "location": f"/{sec}/{slug}/",
            "hop_count": 1,
        }

    return {"status_code": 404, "final_url": f"/{clean}/"}


def verify_permalinks(base_url: str, sample_slug: str, dry_run: bool = False) -> bool:
    """Run all permalink checks against live URL or local simulation."""
    url_base = base_url.strip().rstrip("/")
    canonical_section = "editorial-analysis"
    canonical_post_path = f"/{canonical_section}/{sample_slug}/"
    bare_slug_path = f"/{sample_slug}/"
    html_slug_path = f"/{sample_slug}.html"
    hub_path = "/editorial-analysis/"
    tool_path = "/tools/age-calculator/"
    page_path = "/contact/"
    pagination_path = "/editorial-analysis/page/2/"

    test_plan = [
        {"name": "Canonical Post URL", "path": canonical_post_path, "expected_status": 200},
        {"name": "Old Bare Slug (Single-Hop 301)", "path": bare_slug_path, "expected_status": 301, "expected_target": canonical_post_path},
        {"name": "Old .html Slug (Single-Hop 301)", "path": html_slug_path, "expected_status": 301, "expected_target": canonical_post_path},
        {"name": "Section Hub Archive", "path": hub_path, "expected_status": 200},
        {"name": "Client-Side Tool", "path": tool_path, "expected_status": 200},
        {"name": "Static Page", "path": page_path, "expected_status": 200},
        {"name": "Section Archive Pagination", "path": pagination_path, "expected_status": 200},
    ]

    print("=" * 70)
    print("  The Hindu Club — Permalink & Section Routing Audit")
    print(f"  Target Base URL: {url_base} | Mode: {'DRY RUN (Simulation)' if dry_run else 'LIVE HTTP'}")
    print("=" * 70)

    all_passed = True
    session = requests.Session()
    session.headers.update({"User-Agent": "TheHinduClub-PermalinkChecker/1.0"})

    for test in test_plan:
        test_name = test["name"]
        test_path = test["path"]
        expected_code = test["expected_status"]
        full_url = f"{url_base}{test_path}"

        if dry_run:
            sim = simulate_local_redirect_rules(test_path, post_registry={sample_slug: canonical_section})
            actual_code = sim["status_code"]
            actual_target = sim.get("location", "")
            hop_count = sim.get("hop_count", 0)
        else:
            try:
                # Use allow_redirects=False to verify 301 and Location header without auto-following
                r = session.get(full_url, allow_redirects=False, timeout=12)
                actual_code = r.status_code
                actual_target = r.headers.get("Location", "")
                hop_count = 1 if actual_code == 301 else 0
            except Exception as e:
                print(f"[FAIL] {test_name}: Exception querying {full_url}: {e}")
                all_passed = False
                continue

        # Evaluate status code
        if actual_code != expected_code:
            print(f"[FAIL] {test_name} ({test_path}): Expected HTTP {expected_code}, got HTTP {actual_code}")
            all_passed = False
            continue

        # If 301 redirect, evaluate single-hop destination
        if expected_code == 301:
            target_expected = test.get("expected_target", "")
            if not actual_target.endswith(target_expected):
                print(f"[FAIL] {test_name} ({test_path}): 301 Target mismatch! Expected '{target_expected}', got '{actual_target}'")
                all_passed = False
                continue
            if hop_count != 1:
                print(f"[FAIL] {test_name} ({test_path}): Expected single-hop redirect (hop_count=1), got {hop_count}")
                all_passed = False
                continue

        print(f"[PASS] {test_name}: {test_path} -> HTTP {actual_code} " + (f"-> {actual_target} (single-hop)" if expected_code == 301 else ""))

    print("=" * 70)
    if all_passed:
        print("[SUCCESS] ALL 7 PERMALINK & ROUTING CHECKS PASSED PERFECTLY!\n")
        return True
    else:
        print("[FAIL] ONE OR MORE PERMALINK ROUTING CHECKS FAILED!\n")
        return False


def main():
    parser = argparse.ArgumentParser(description="Audit The Hindu Club section permalinks and 301 redirects.")
    parser.add_argument("--url", default=os.getenv("WP_URL", "https://thehindu.club"), help="Base website URL")
    parser.add_argument("--slug", default="the-hindu-editorial-31-october-2026", help="Sample post slug to test")
    parser.add_argument("--dry-run", action="store_true", help="Run local simulation without making live network requests")
    args = parser.parse_args()

    success = verify_permalinks(args.url, args.slug, dry_run=args.dry_run)
    sys.exit(0 if success else 1)


if __name__ == "__main__":
    main()
