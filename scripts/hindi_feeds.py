"""
The Hindu Club — Shared Hindi Broadsheet Editorial Feeds Module
==============================================================
Fetches and validates genuine editorial articles from official Hindi broadsheet RSS feeds:
- Amar Ujala (Opinion / Editor's Pick)
- Dainik Bhaskar (National / Editorial)

Validation Rule:
A Hindi item is accepted ONLY IF:
1. Link scheme is strictly 'https'.
2. Host ends with 'amarujala.com' or 'bhaskar.com' (e.g. www.amarujala.com, bhaskar.com).
Rejects non-https links (e.g. javascript:, http:), foreign hosts, and malicious redirectors.
"""

import sys
import re
import urllib.parse
from typing import Dict, List, Optional, Tuple

if sys.platform == "win32":
    try:
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
        sys.stderr.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass

try:
    import requests
except ImportError:
    requests = None

try:
    import feedparser
except ImportError:
    feedparser = None


HEADERS = {
    "User-Agent": (
        "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
        "AppleWebKit/537.36 (KHTML, like Gecko) "
        "Chrome/124.0.0.0 Safari/537.36"
    ),
    "Accept": "text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8",
}


def is_valid_hindi_article_url(url: str) -> bool:
    """
    Validate that an editorial article link:
    - uses the https scheme strictly (rejecting http, javascript:, data:, etc.)
    - host ends with amarujala.com or bhaskar.com (e.g. www.amarujala.com, bhaskar.com)
    """
    if not url or not isinstance(url, str):
        return False
    try:
        parsed = urllib.parse.urlparse(url.strip())
        if parsed.scheme.lower() != "https":
            return False
        host = (parsed.netloc or "").split(":")[0].lower()
        if not host:
            return False
        valid_domains = ("amarujala.com", "bhaskar.com")
        return any(host == d or host.endswith("." + d) for d in valid_domains)
    except Exception:
        return False


def clean_lead_text(text: str, max_chars: int = 250) -> str:
    """Strip HTML tags and truncate cleanly to whole words."""
    if not text:
        return ""
    clean = re.sub(r"<[^>]+>", " ", text)
    clean = re.sub(r"\s+", " ", clean).strip()
    if len(clean) > max_chars:
        clean = clean[:max_chars].rsplit(" ", 1)[0] + "..."
    return clean


def sanitize_error_message(msg: str) -> str:
    """Mask any potential secrets, passwords, or tokens in exception messages."""
    if not msg:
        return ""
    return re.sub(r"(token|key|pwd|password|secret)=[^&\s]+", r"\1=***", msg, flags=re.I)


def fetch_hindi_editorial_articles(per_feed_limit: int = 3, timeout: int = 12) -> List[Dict[str, str]]:
    """
    Fetch genuine editorial and opinion articles from official Hindi broadsheet RSS feeds.
    Returns list of dicts with:
      - title
      - link (and url alias)
      - paper (and source alias)
      - lead_text
      - section

    Skips on network/feed failure without fake filler.
    """
    articles, _ = fetch_hindi_editorial_articles_with_stats(per_feed_limit=per_feed_limit, timeout=timeout)
    return articles


def fetch_hindi_editorial_articles_with_stats(
    per_feed_limit: int = 3, timeout: int = 12
) -> Tuple[List[Dict[str, str]], Dict[str, int]]:
    """
    Fetch genuine editorial and opinion articles and return per-feed counts.
    """
    if not feedparser or not requests:
        print("[HINDI FEEDS] ⚠️ feedparser or requests not installed; skipping Hindi feeds.")
        return [], {"Amar Ujala": 0, "Dainik Bhaskar": 0}

    articles: List[Dict[str, str]] = []
    stats: Dict[str, int] = {"Amar Ujala": 0, "Dainik Bhaskar": 0}

    # 1. Amar Ujala Opinion RSS
    au_urls = [
        "https://www.amarujala.com/rss/opinion.xml",
        "https://www.amarujala.com/rss/editors-pick.xml",
    ]
    au_fetched = False
    for url in au_urls:
        try:
            r = requests.get(url, headers=HEADERS, timeout=timeout)
            if r.status_code == 200:
                feed = feedparser.parse(r.content)
                entries = getattr(feed, "entries", [])
                count = 0
                for it in entries:
                    title = (getattr(it, "title", "") or "").strip()
                    link = (getattr(it, "link", "") or "").strip()
                    desc = getattr(it, "description", "") or getattr(it, "summary", "") or ""
                    lead = clean_lead_text(desc, max_chars=250)

                    if title and link and len(title) > 10:
                        if not is_valid_hindi_article_url(link):
                            print(f"[HINDI FEEDS] ⚠️ Rejected article '{title[:30]}...' with invalid/foreign link: {link}")
                            continue

                        articles.append({
                            "title": title,
                            "link": link,
                            "url": link,
                            "paper": "Amar Ujala",
                            "source": "Amar Ujala",
                            "lead_text": lead,
                            "section": "Editorial & Opinion (Hindi)",
                        })
                        count += 1
                        if count >= per_feed_limit:
                            break
                if count > 0:
                    print(f"[HINDI FEEDS] ✅ Amar Ujala RSS: fetched {count} genuine editorial articles.")
                    stats["Amar Ujala"] = count
                    au_fetched = True
                    break
        except Exception as e:
            print(f"[HINDI FEEDS] ⚠️ Amar Ujala feed ({url}) error: {sanitize_error_message(str(e))}")

    if not au_fetched:
        print("[HINDI FEEDS] ⚠️ Amar Ujala feed failed or returned 0 entries; skipping without filler.")

    # 2. Dainik Bhaskar National / Editorial RSS
    db_urls = [
        "https://www.bhaskar.com/rss-feed/1061/",
        "https://www.bhaskar.com/rss-v1--category-1061.xml",
    ]
    db_fetched = False
    for url in db_urls:
        try:
            r = requests.get(url, headers=HEADERS, timeout=timeout)
            if r.status_code == 200:
                feed = feedparser.parse(r.content)
                entries = getattr(feed, "entries", [])
                count = 0
                for it in entries:
                    title = (getattr(it, "title", "") or "").strip()
                    link = (getattr(it, "link", "") or "").strip()
                    desc = getattr(it, "description", "") or getattr(it, "summary", "") or ""
                    lead = clean_lead_text(desc, max_chars=250)

                    if title and link and len(title) > 10:
                        if not is_valid_hindi_article_url(link):
                            print(f"[HINDI FEEDS] ⚠️ Rejected article '{title[:30]}...' with invalid/foreign link: {link}")
                            continue

                        articles.append({
                            "title": title,
                            "link": link,
                            "url": link,
                            "paper": "Dainik Bhaskar",
                            "source": "Dainik Bhaskar",
                            "lead_text": lead,
                            "section": "Editorial & Opinion (Hindi)",
                        })
                        count += 1
                        if count >= per_feed_limit:
                            break
                if count > 0:
                    print(f"[HINDI FEEDS] ✅ Dainik Bhaskar RSS: fetched {count} genuine articles.")
                    stats["Dainik Bhaskar"] = count
                    db_fetched = True
                    break
        except Exception as e:
            print(f"[HINDI FEEDS] ⚠️ Dainik Bhaskar feed ({url}) error: {sanitize_error_message(str(e))}")

    if not db_fetched:
        print("[HINDI FEEDS] ⚠️ Dainik Bhaskar feed failed or returned 0 entries; skipping without filler.")

    return articles, stats
