#!/usr/bin/env python3
"""
scripts/repair_post_html.py - Entry 18 & Entry 22 Post HTML Sanitization & Repair Tool

Scans existing WordPress posts via REST API:
1. Entry 18/19: Runs HTML sanitizer (balances unclosed tags, strips markdown fences,
   inline style=, <script>, <style>, <font> tags).
2. Entry 22:
   - Detects plain-text lines matching known section labels (e.g. 'Context & Background Debate',
     'The Core Conflict', 'Timeline of the Debate', 'Governance, Economic & Legal Dimensions',
     'General Studies Syllabus Linkage', 'Hindi Summary', 'Practice Questions') and wraps them in <h2>.
   - Detects <p> tags containing run-on sentences separated only by <br> and splits into one <p> per line.
   - Detects and strips any sentence containing 'Simulated' or 'Hypothetical' and reports it.

Defaults to --dry-run. Only modifies posts when --execute is passed.
"""

import argparse
import difflib
import re
import sys
from pathlib import Path
from typing import Dict, Any, List, Tuple, Optional

# Ensure scripts dir is on python path
sys.path.insert(0, str(Path(__file__).resolve().parent))

try:
    from config import WP_URL, WP_USERNAME, WP_APP_PASSWORD
    from wp_publisher import _get_auth_header, _clean_base_url, sanitize_post_html
except ImportError:
    from scripts.config import WP_URL, WP_USERNAME, WP_APP_PASSWORD
    from scripts.wp_publisher import _get_auth_header, _clean_base_url, sanitize_post_html

from bs4 import BeautifulSoup

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")


SECTION_LABELS = [
    "Context & Background Debate",
    "Context & Background",
    "Context and Background",
    "The Core Conflict",
    "Core Conflict",
    "Timeline of the Debate",
    "Timeline & Evolution",
    "Timeline and Evolution",
    "Timeline",
    "Governance, Economic & Legal Dimensions",
    "Governance, Economic and Legal Dimensions",
    "Key Dimensions & Analysis",
    "Key Dimensions and Analysis",
    "Key Dimensions",
    "Way Forward & Policy Recommendations",
    "Way Forward and Policy Recommendations",
    "Way Forward",
    "General Studies Syllabus Linkage",
    "GS Syllabus Linkage",
    "Hindi Summary",
    "मुख्य बिंदु एवं सारांश (Hindi Summary)",
    "मुख्य बिंदु एवं सारांश",
    "संपादकीय सारांश",
    "Practice Questions & Mains Answer Framework",
    "Practice Questions and Mains Answer Framework",
    "Practice Questions",
    "Practice Questions & Answers",
]


def is_section_heading(text: str) -> bool:
    """Check if a string matches a known editorial section label."""
    if not text or not isinstance(text, str):
        return False
    clean = text.strip().strip(":").strip()
    # Strip leading numbering like '1. ', '2) '
    clean = re.sub(r"^\d+[\.\)]\s*", "", clean).strip()
    for label in SECTION_LABELS:
        if clean.lower() == label.lower():
            return True
    return False


def clean_sentence_for_simulated(text: str) -> Tuple[str, List[str]]:
    """Detect and strip any sentence containing 'Simulated' or 'Hypothetical'."""
    if not text:
        return "", []
    sentences = re.split(r"(?<=[.!?])\s+", text)
    clean = []
    removed = []
    for s in sentences:
        if re.search(r"\b(simulated|hypothetical)\b", s, re.IGNORECASE):
            removed.append(s.strip())
        else:
            clean.append(s)
    return " ".join(clean).strip(), removed


def repair_post_html_structure(html: str) -> Tuple[str, List[str]]:
    """
    Entry 22 Repair Rule:
    1. Wrap plain-text or bare <p> section headings in <h2>.
    2. Split <p> containing run-on sentences separated only by <br> into individual <p> tags.
    3. Strip any sentence containing 'Simulated' or 'Hypothetical' and collect report strings.
    """
    if not html or not isinstance(html, str):
        return html, []

    soup = BeautifulSoup(html, "html.parser")
    reports: List[str] = []

    # 1. Process <p> tags
    for p in list(soup.find_all("p")):
        brs = p.find_all("br")
        if brs:
            # Contains <br>: split into separate paragraphs or headings
            inner_html = "".join(str(c) for c in p.contents)
            lines = re.split(r"<br\s*/?>", inner_html, flags=re.IGNORECASE)
            new_elements = []
            for line in lines:
                line_str = line.strip()
                if not line_str:
                    continue
                cleaned_text, rem = clean_sentence_for_simulated(line_str)
                if rem:
                    reports.extend(rem)
                    line_str = cleaned_text
                if not line_str:
                    continue

                sub_soup = BeautifulSoup(line_str, "html.parser")
                text_content = sub_soup.get_text().strip()

                if is_section_heading(text_content):
                    h2 = soup.new_tag("h2")
                    h2.string = text_content
                    new_elements.append(h2)
                else:
                    new_p = soup.new_tag("p")
                    for child in sub_soup.contents:
                        new_p.append(child)
                    new_elements.append(new_p)

            if new_elements:
                for el in reversed(new_elements):
                    p.insert_after(el)
                p.decompose()
        else:
            # Single <p> without <br>
            inner_str = "".join(str(c) for c in p.contents)
            cleaned_str, rem = clean_sentence_for_simulated(inner_str)
            if rem:
                reports.extend(rem)
                if not cleaned_str:
                    p.decompose()
                    continue
                p.clear()
                sub = BeautifulSoup(cleaned_str, "html.parser")
                for c in sub.contents:
                    p.append(c)

            text_content = p.get_text().strip()
            if is_section_heading(text_content):
                h2 = soup.new_tag("h2")
                h2.string = text_content
                p.replace_with(h2)

    # 2. Check bare text lines outside tags or within containers
    for container in list(soup.find_all(["div", "section", "article", "body"])):
        for child in list(container.children):
            if isinstance(child, str):
                text_str = str(child)
                lines = text_str.split("\n")
                if len(lines) > 1 or any(is_section_heading(l.strip()) for l in lines):
                    new_nodes = []
                    for line in lines:
                        l_clean = line.strip()
                        if not l_clean:
                            continue
                        cleaned_l, rem = clean_sentence_for_simulated(l_clean)
                        if rem:
                            reports.extend(rem)
                            l_clean = cleaned_l
                        if not l_clean:
                            continue
                        if is_section_heading(l_clean):
                            h2 = soup.new_tag("h2")
                            h2.string = l_clean
                            new_nodes.append(h2)
                        else:
                            p_tag = soup.new_tag("p")
                            p_tag.string = l_clean
                            new_nodes.append(p_tag)
                    if new_nodes:
                        for n in reversed(new_nodes):
                            child.insert_after(n)
                        child.extract()

    # Also clean any remaining elements with simulated/hypothetical in headers or text
    for tag in list(soup.find_all(["h1", "h2", "h3", "h4", "h5", "h6", "li", "span"])):
        tag_text = tag.get_text()
        if re.search(r"\b(simulated|hypothetical)\b", tag_text, re.IGNORECASE):
            reports.append(tag_text.strip())
            tag.decompose()

    return str(soup), reports


def fetch_posts(base_url: str, headers: Dict[str, str], status: str = "publish", per_page: int = 100) -> List[Dict[str, Any]]:
    """Fetch posts from WordPress REST API with edit context to get raw content."""
    import requests
    url = f"{base_url}/wp-json/wp/v2/posts"
    params = {
        "status": status,
        "per_page": per_page,
        "context": "edit",
        "_fields": "id,title,slug,status,content,date",
    }
    resp = requests.get(url, headers=headers, params=params, timeout=30)
    resp.raise_for_status()
    return resp.json()


def update_post_content(base_url: str, headers: Dict[str, str], post_id: int, clean_content: str) -> bool:
    """Update post content in WordPress via REST API."""
    import requests
    url = f"{base_url}/wp-json/wp/v2/posts/{post_id}"
    resp = requests.post(url, headers=headers, json={"content": clean_content}, timeout=30)
    resp.raise_for_status()
    return True


def repair_posts(dry_run: bool = True, per_page: int = 100, status: str = "publish", sample_posts: Optional[List[Dict[str, Any]]] = None) -> Dict[str, Any]:
    """Audit and optionally repair post HTML."""
    mode_label = "DRY-RUN (No changes applied)" if dry_run else "EXECUTE (Live updates enabled)"
    print("=" * 80)
    print("THE HINDU CLUB — POST HTML REPAIR ENGINE (Entry 18 & Entry 22)")
    print(f"Mode: {mode_label}")
    print("=" * 80)

    if sample_posts is not None:
        posts = sample_posts
        base_url = "https://thehindu.club"
        headers = {}
    else:
        try:
            base_url = _clean_base_url()
            headers = _get_auth_header()
        except Exception as e:
            print(f"[!] Authentication/Config error: {e}")
            return {"scanned": 0, "needs_repair": 0, "repaired": 0, "posts": []}

        print(f"Connecting to {base_url} to fetch status='{status}' posts (max {per_page})...")
        try:
            posts = fetch_posts(base_url, headers, status=status, per_page=per_page)
        except Exception as e:
            print(f"[!] Failed to fetch posts: {e}")
            return {"scanned": 0, "needs_repair": 0, "repaired": 0, "posts": []}

    print(f"Loaded {len(posts)} posts for audit.\n")

    repaired_count = 0
    needs_repair_count = 0
    results = []

    for post in posts:
        post_id = post.get("id")
        title = post.get("title", {}).get("raw") or post.get("title", {}).get("rendered") or f"Post #{post_id}"
        raw_content = post.get("content", {}).get("raw", "")
        if not raw_content and "rendered" in post.get("content", {}):
            raw_content = post["content"]["rendered"]

        # Step 1: Repair structure (headings, <br> split, simulated stripping)
        structured_content, stripped_reports = repair_post_html_structure(raw_content)

        # Step 2: Sanitize tags, fences, and styles
        clean_content = sanitize_post_html(structured_content)

        if clean_content != raw_content or stripped_reports:
            needs_repair_count += 1
            print(f"--------------------------------------------------------------------------------")
            print(f"Post ID: {post_id} | Title: {title}")
            if stripped_reports:
                print(f"  [STRIPPED {len(stripped_reports)} FAKE/SIMULATED SENTENCES]:")
                for r in stripped_reports:
                    print(f"    - {r}")
            print(f"Diff Summary:")

            diff = list(difflib.unified_diff(
                raw_content.splitlines(keepends=True),
                clean_content.splitlines(keepends=True),
                fromfile=f"post_{post_id}_original.html",
                tofile=f"post_{post_id}_repaired.html",
                n=1,
            ))
            for line in diff[:30]:
                sys.stdout.write(f"  {line}")
            if len(diff) > 30:
                print(f"  ... [+{len(diff) - 30} more diff lines]")

            if not dry_run:
                try:
                    update_post_content(base_url, headers, post_id, clean_content)
                    print(f"  --> [SUCCESS] Updated post {post_id} on WordPress.")
                    repaired_count += 1
                except Exception as e:
                    print(f"  --> [ERROR] Failed to update post {post_id}: {e}")
            else:
                print(f"  --> [DRY-RUN] Skipped live update for post {post_id}.")

            results.append({
                "id": post_id,
                "title": title,
                "changed": True,
                "diff_lines": len(diff),
                "stripped": stripped_reports,
            })
        else:
            results.append({
                "id": post_id,
                "title": title,
                "changed": False,
                "diff_lines": 0,
                "stripped": [],
            })

    print("\n" + "=" * 80)
    print("REPAIR SUMMARY:")
    print(f"  Total posts scanned:    {len(posts)}")
    print(f"  Posts needing repair:   {needs_repair_count}")
    print(f"  Posts updated in live:  {repaired_count}")
    print("=" * 80)

    return {
        "scanned": len(posts),
        "needs_repair": needs_repair_count,
        "repaired": repaired_count,
        "posts": results,
    }


def main():
    parser = argparse.ArgumentParser(description="Repair and sanitize post HTML on WordPress.")
    parser.add_argument("--execute", action="store_true", help="Apply updates to live WordPress site (default: dry-run only).")
    parser.add_argument("--dry-run", action="store_true", default=True, help="Run without applying changes (default: True).")
    parser.add_argument("--limit", type=int, default=100, help="Maximum number of posts to inspect.")
    parser.add_argument("--status", type=str, default="publish", help="Post status to query (publish, draft, etc.).")
    args = parser.parse_args()

    is_dry_run = not args.execute if args.execute else True
    repair_posts(dry_run=is_dry_run, per_page=args.limit, status=args.status)


if __name__ == "__main__":
    main()
