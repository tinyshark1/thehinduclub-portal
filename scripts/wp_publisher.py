"""
TheHindu.Club — WordPress REST API Publisher
==============================================
Provides high-reliability publishing to WordPress using native Application
Passwords and the standard WP REST API (/wp-json/wp/v2).

Features:
- Publish or draft posts with HTML formatting
- Auto-handles categories and tags (creates them if they do not exist)
- Upload media (images, PDFs, magazines) directly to the WP media library
- Zero OAuth2 expiration issues; works flawlessly in GitHub Actions

Usage:
  from wp_publisher import publish_post, test_connection
"""

import sys
import base64
import mimetypes
from pathlib import Path
from typing import List, Optional, Dict, Any, Tuple

from datetime import datetime, timedelta, timezone
import re
import requests

from config import WP_URL, WP_USERNAME, WP_APP_PASSWORD

# Ensure UTF-8 output across all environments
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")


def get_now_ist() -> datetime:
    """Return current timestamp in IST (UTC+05:30). Date-patchable for deterministic tests."""
    return datetime.now(timezone(timedelta(hours=5, minutes=30)))


def _get_auth_header() -> Dict[str, str]:
    """Generate Basic Auth header using WordPress Application Password."""
    if not WP_USERNAME or not WP_APP_PASSWORD:
        raise ValueError(
            "WordPress credentials missing! Ensure WP_USERNAME and WP_APP_PASSWORD "
            "are configured in your .env file or GitHub Secrets."
        )

    # Clean potential spaces in Application Passwords (e.g., 'xxxx yyyy zzzz')
    clean_password = WP_APP_PASSWORD.replace(" ", "")
    user_pass = f"{WP_USERNAME}:{clean_password}"
    encoded = base64.b64encode(user_pass.encode("utf-8")).decode("utf-8")
    return {
        "Authorization": f"Basic {encoded}",
        "User-Agent": "TheHinduClub-AutoPoster/2.0",
    }


def _clean_base_url() -> str:
    """Ensure base URL is formatted correctly without trailing slashes."""
    url = WP_URL.strip().rstrip("/")
    if not url.startswith("http://") and not url.startswith("https://"):
        url = f"https://{url}"
    return url


def test_connection() -> bool:
    """Test connection to the WordPress REST API and authenticate user."""
    base_url = _clean_base_url()
    endpoint = f"{base_url}/wp-json/wp/v2/users/me"

    print(f"[WP] Testing WordPress REST API connection to: {base_url}...")
    try:
        headers = _get_auth_header()
        res = requests.get(endpoint, headers=headers, timeout=15)

        if res.status_code == 200:
            user_data = res.json()
            user_name = user_data.get("name", WP_USERNAME)
            user_roles = user_data.get("roles", [])
            print(f"✅ Connection successful! Authenticated as: {user_name} (Roles: {', '.join(user_roles)})")
            return True
        elif res.status_code == 401:
            print(f"❌ Authentication failed (401 Unauthorized).")
            print("   Check your WP_USERNAME and WP_APP_PASSWORD.")
            return False
        else:
            print(f"⚠️ WordPress responded with status {res.status_code}: {res.text[:200]}")
            return False
    except Exception as e:
        print(f"❌ Connection error: {e}")
        return False


def get_or_create_term(taxonomy: str, name: str) -> Optional[int]:
    """Retrieve an existing category/tag ID or create it dynamically."""
    base_url = _clean_base_url()
    endpoint = f"{base_url}/wp-json/wp/v2/{taxonomy}"
    headers = _get_auth_header()

    try:
        # 1. Search for existing term
        search_res = requests.get(endpoint, headers=headers, params={"search": name}, timeout=10)
        if search_res.status_code == 200:
            terms = search_res.json()
            for t in terms:
                if t.get("name", "").lower() == name.lower():
                    return t.get("id")

        # 2. Term does not exist -> Create it
        create_res = requests.post(endpoint, headers=headers, json={"name": name}, timeout=10)
        if create_res.status_code in (200, 201):
            return create_res.json().get("id")
    except Exception as e:
        print(f"[WP] Warning: Could not resolve taxonomy {taxonomy} for '{name}': {e}")

    return None


def create_category(name: str) -> Optional[int]:
    """Retrieve an existing category ID or create it dynamically."""
    return get_or_create_term("categories", name)


def upload_media(file_path: Path, alt_text: str = "") -> Optional[Dict[str, Any]]:
    """Upload a media file (Image or PDF) to the WordPress Media Library."""
    file_path = Path(file_path)
    if not file_path.exists():
        print(f"[WP] ❌ File not found for media upload: {file_path}")
        return None

    base_url = _clean_base_url()
    endpoint = f"{base_url}/wp-json/wp/v2/media"
    headers = _get_auth_header()

    mime_type, _ = mimetypes.guess_type(str(file_path))
    if not mime_type:
        mime_type = "application/octet-stream"

    headers["Content-Disposition"] = f'attachment; filename="{file_path.name}"'
    headers["Content-Type"] = mime_type

    print(f"[WP] Uploading {file_path.name} ({mime_type}) to WordPress Media Library...")
    try:
        with open(file_path, "rb") as f:
            data = f.read()

        res = requests.post(endpoint, headers=headers, data=data, timeout=30)
        if res.status_code in (200, 201):
            media_data = res.json()
            media_id = media_data.get("id")
            source_url = media_data.get("source_url", "")
            print(f"✅ Uploaded successfully! Media ID: {media_id} | URL: {source_url}")
            return media_data
        else:
            print(f"❌ Media upload failed: {res.status_code} - {res.text[:200]}")
            return None
    except Exception as e:
        print(f"❌ Media upload exception: {e}")
        return None



def extract_edition_date_from_title(title: str) -> Optional[str]:
    """Extract edition date from post title (e.g. '25 October 2026') and return YYYY-MM-DD."""
    m = re.search(
        r"\b(\d{1,2})\s+(January|February|March|April|May|June|July|August|September|October|November|December|Jan|Feb|Mar|Apr|Jun|Jul|Aug|Sep|Oct|Nov|Dec)\s+(\d{4})\b",
        title,
        re.I
    )
    if m:
        day, month_str, year = m.group(1), m.group(2), m.group(3)
        for fmt in ("%d %B %Y", "%d %b %Y"):
            try:
                dt = datetime.strptime(f"{day} {month_str} {year}", fmt)
                return dt.strftime("%Y-%m-%d")
            except ValueError:
                pass
    return None



def classify_post_type(title: str) -> str:
    """Classify post title into a canonical type prefix (fallback for legacy posts without meta)."""
    t = title.strip().lower()
    normalized = re.sub(r"^(the\s+hindu\s+|daily\s+|latest\s+government\s+)", "", t).strip()

    if "job" in t or "sarkari" in t or "vacancy" in t or "vacancies" in t or "vacanc" in t:
        return "jobs"
    if t.startswith("what to read") or normalized.startswith("what to read"):
        return "what_to_read"
    if "reading plan" in t or normalized.startswith("editorial reading plan"):
        return "reading_plan"
    if "quiz" in t or "mcq" in t:
        return "quiz"
    if "pib" in t and ("afternoon" in t or "#2" in t or "evening" in t or "fact sheet 2" in t or "fact-sheet (afternoon" in t):
        return "pib_2"
    if "pib" in t:
        return "pib_1"
    if "explained decoded" in t or "explained" in t:
        return "explained"
    if "संपादकीय" in t or "hindi editorial" in t:
        return "hindi_editorial"
    if "state psc" in t or "uppsc" in t or "bpsc" in t:
        return "state_psc"
    if "concept of the day" in t or t.startswith("concept"):
        return "concept"
    if "mains answer" in t or "mains daily" in t:
        return "mains_answer"
    if "evening recap" in t or "recap" in t:
        return "evening_recap"
    if "editorial analysis #2" in t or "editorial analysis 2" in t or "second lead editorial" in t:
        return "editorial_2"
    if "editorial analysis #3" in t or "editorial analysis 3" in t or "lead op-ed" in t or "indian express editorial" in t:
        return "editorial_3"
    if "editorial analysis" in t or normalized.startswith("editorial analysis"):
        return "editorial_1"
    if "current affairs" in t or normalized.startswith("current affairs"):
        return "current_affairs"
    return "other"



def find_existing_post(
    title: str,
    edition_date: Optional[str] = None,
    thc_slot: Optional[str] = None,
    thc_type: Optional[str] = None,
) -> Optional[Dict[str, Any]]:
    """Query WordPress for existing posts in publish, draft, future, pending matching slot, type, or title."""
    target_date = edition_date or extract_edition_date_from_title(title)
    target_type = thc_type or classify_post_type(title)
    norm_target_title = re.sub(r"\s+", " ", re.sub(r"[\u2010-\u2015]", "-", title.strip().lower()))

    base_url = _clean_base_url()
    endpoint = f"{base_url}/wp-json/wp/v2/posts"
    try:
        headers = _get_auth_header()
    except Exception:
        return None

    if target_date:
        try:
            target_dt = datetime.strptime(target_date, "%Y-%m-%d")
            prev_day = (target_dt - timedelta(days=1)).strftime("%Y-%m-%d")
            next_day = (target_dt + timedelta(days=1)).strftime("%Y-%m-%d")
        except Exception:
            prev_day = target_date
            next_day = target_date
    else:
        prev_day = None
        next_day = None

    statuses = ["publish", "draft", "future", "pending"]
    for status in statuses:
        page = 1
        max_pages = 5
        while page <= max_pages:
            params: Dict[str, Any] = {
                "status": status,
                "per_page": 100,
                "page": page,
            }
            if prev_day and next_day:
                params["after"] = f"{prev_day}T18:00:00"
                params["before"] = f"{next_day}T06:00:00"
            else:
                params["search"] = title[:35]

            try:
                res = requests.get(endpoint, headers=headers, params=params, timeout=15)
                if res.status_code != 200:
                    break

                posts = res.json()
                if not posts or not isinstance(posts, list):
                    break

                for p in posts:
                    p_title = p.get("title", {}).get("rendered", "") if isinstance(p.get("title"), dict) else str(p.get("title") or "")
                    p_meta = p.get("meta") or {}
                    p_slot = p_meta.get("thc_slot")
                    p_type = p_meta.get("thc_type") or classify_post_type(p_title)
                    p_date = extract_edition_date_from_title(p_title) or p.get("date", "")[:10]

                    norm_p_title = re.sub(r"\s+", " ", re.sub(r"[\u2010-\u2015]", "-", p_title.strip().lower()))

                    # 1. Exact thc_slot match
                    if thc_slot and p_slot and p_slot == thc_slot:
                        return {
                            "id": p.get("id"),
                            "url": p.get("link", ""),
                            "status": p.get("status", ""),
                            "title": p_title,
                            "action": "skipped_duplicate",
                            "skipped_duplicate": True,
                        }

                    # 2. Normalized Title match (catches draft duplicates even if date/slot differs)
                    if norm_target_title and norm_target_title == norm_p_title:
                        return {
                            "id": p.get("id"),
                            "url": p.get("link", ""),
                            "status": p.get("status", ""),
                            "title": p_title,
                            "action": "skipped_duplicate",
                            "skipped_duplicate": True,
                        }

                    # 3. Exact thc_type + edition date match
                    if target_type and p_type and target_type != "other" and p_type == target_type and target_date and p_date == target_date:
                        return {
                            "id": p.get("id"),
                            "url": p.get("link", ""),
                            "status": p.get("status", ""),
                            "title": p_title,
                            "action": "skipped_duplicate",
                            "skipped_duplicate": True,
                        }

                if len(posts) < 100:
                    break
                page += 1

            except Exception as e:
                print(f"[WP] Deduplication pre-flight check exception (status={status}, page {page}): {e}")
                break

    return None



BLOCK_TAGS = {
    "p", "div", "section", "article", "aside", "header", "footer", "nav",
    "blockquote", "table", "thead", "tbody", "tr", "td", "th", "ul", "ol", "li",
    "h1", "h2", "h3", "h4", "h5", "h6", "hr", "pre", "figure", "figcaption"
}

INLINE_TAGS = {"strong", "b", "em", "i", "u", "s", "span", "small", "a", "sub", "sup"}


def sanitize_post_html(html: str) -> str:
    """
    Sanitize, balance, and clean HTML content for WordPress posts (Entries 16 & 17).
    
    1. Strips markdown fences (```html, ```).
    2. Strips any style= attributes from tags.
    3. Decomposes <script> and <style> tags; unwraps <font> tags.
    4. Balances unclosed inline tags (strong, b, em, etc.) so they never wrap block elements.
    5. Preserves clean semantic markup and THC classes (thc-tldr, thc-sec, etc.).
    """
    if html is None:
        return None
    if not isinstance(html, str) or not html.strip():
        return ""

    try:
        import re
        from bs4 import BeautifulSoup, Tag, NavigableString

        # 1. Strip markdown fences
        clean_str = re.sub(r'```(?:html)?', '', html)

        soup = BeautifulSoup(clean_str, "html.parser")

        # 2. Decompose script and style tags
        for bad in soup.find_all(["script", "style"]):
            bad.decompose()

        # 3. Unwrap font tags
        for font in soup.find_all("font"):
            font.unwrap()

        # 4. Strip style= attributes
        for elem in soup.find_all(True):
            if "style" in elem.attrs:
                del elem.attrs["style"]

        # 5. Balance unclosed inline formatting tags
        changed = True
        iterations = 0
        while changed and iterations < 50:
            changed = False
            iterations += 1
            for inline_elem in list(soup.find_all(INLINE_TAGS)):
                block_children = inline_elem.find_all(BLOCK_TAGS, recursive=False)
                if not block_children:
                    continue

                changed = True
                first_block = block_children[0]

                contents = list(inline_elem.contents)
                idx = contents.index(first_block)

                before_contents = contents[:idx]
                after_contents = contents[idx + 1:]

                inline_elem.clear()
                for c in before_contents:
                    inline_elem.append(c)

                inline_elem.insert_after(first_block)

                if after_contents:
                    has_meaningful_content = any(
                        (isinstance(c, Tag) or (isinstance(c, NavigableString) and c.strip()))
                        for c in after_contents
                    )
                    if has_meaningful_content:
                        new_inline = soup.new_tag(inline_elem.name, **inline_elem.attrs)
                        for c in after_contents:
                            new_inline.append(c)
                        first_block.insert_after(new_inline)

                if not inline_elem.text.strip() and not list(inline_elem.children):
                    inline_elem.decompose()

                break

        return str(soup)
    except Exception as e:
        print(f"[WP] Warning in sanitize_post_html: {e}")
        return html


def validate_editorial_format(html: str) -> bool:
    """
    Validate that post HTML meets Entry 17 editorial standards:
    1. Contains an element with class 'thc-tldr'
    2. Contains at least 5 elements with class 'thc-sec'
    """
    if not html or not isinstance(html, str):
        return False
    try:
        import re
        from bs4 import BeautifulSoup
        soup = BeautifulSoup(html, "html.parser")
        has_tldr = bool(soup.find(class_=lambda c: c and "thc-tldr" in c.split()))
        sec_count = len(soup.find_all(class_=lambda c: c and "thc-sec" in c.split()))
        return has_tldr and sec_count >= 5
    except Exception:
        import re
        has_tldr = 'thc-tldr' in html
        sec_count = html.count('thc-sec')
        return has_tldr and sec_count >= 5



# ---------------------------------------------------------------------------
# Entry 19 (C1, C3): Banned Phrases & Executive Takeaway Overlap Helpers
# ---------------------------------------------------------------------------

BANNED_PHRASES = [
    "simulated",
    "hypothetical scenario",
    "lorem",
    "placeholder",
    "as an ai",
    "as a language model",
]


def check_banned_phrases(html: str) -> list:
    """Check for forbidden AI boilerplate or fake framing phrases (C3)."""
    if not html or not isinstance(html, str):
        return []
    lower_html = html.lower()
    return [phrase for phrase in BANNED_PHRASES if phrase in lower_html]


def calculate_takeaway_overlap(html: str) -> float:
    """Calculate word overlap ratio between thc-tldr and first body paragraph (C1)."""
    if not html or not isinstance(html, str):
        return 0.0
    try:
        from bs4 import BeautifulSoup
        soup = BeautifulSoup(html, "html.parser")
        tldr = soup.find(class_=lambda c: c and "thc-tldr" in c.split())
        if not tldr:
            return 0.0
        tldr_text = tldr.get_text(separator=" ", strip=True)

        first_p_text = ""
        for p in soup.find_all("p"):
            if not p.find_parent(class_=lambda c: c and "thc-tldr" in c.split()):
                first_p_text = p.get_text(separator=" ", strip=True)
                break

        if not first_p_text:
            return 0.0

        tldr_words = set(re.findall(r'\b[a-zA-Z]{4,}\b', tldr_text.lower()))
        first_p_words = set(re.findall(r'\b[a-zA-Z]{4,}\b', first_p_text.lower()))

        if not tldr_words or not first_p_words:
            return 0.0

        shared = tldr_words.intersection(first_p_words)
        return len(shared) / max(len(tldr_words), len(first_p_words))
    except Exception:
        return 0.0


def drop_takeaway_box(html: str) -> str:
    """Drop the thc-tldr box from HTML if it repeats content (C1)."""
    if not html or not isinstance(html, str):
        return html
    try:
        from bs4 import BeautifulSoup
        soup = BeautifulSoup(html, "html.parser")
        tldr = soup.find(class_=lambda c: c and "thc-tldr" in c.split())
        if tldr:
            tldr.decompose()
            return str(soup)
        return html
    except Exception:
        import re
        return re.sub(r'<div[^>]*class=["\'][^"\']*thc-tldr[^"\']*["\'][^>]*>.*?</div>', '', html, flags=re.DOTALL)



# ---------------------------------------------------------------------------
# Entry 22: Paragraph Structure & Consecutive Unclosed Lines Check
# ---------------------------------------------------------------------------

def check_unstructured_consecutive_lines(html: str) -> Tuple[bool, str]:
    """
    Entry 22: Reject and log if a post body has more than 3 consecutive text lines
    with no closing </p>, </li>, or heading tag (</h2>, </h3>, </h4>, </h1>, etc.).
    Returns (is_valid, message).
    """
    if not html or not isinstance(html, str):
        return True, "ok"

    closing_pattern = re.compile(r"</(p|li|h[1-6]|summary|td|th|dt|dd)>", re.IGNORECASE)
    consecutive_count = 0
    for i, line in enumerate(html.splitlines(), start=1):
        stripped = line.strip()
        if not stripped:
            continue
        # Skip pure container tags
        if re.match(r"^</?(div|section|article|main|ul|ol|table|thead|tbody|tr|details|blockquote)[^>]*>$", stripped, re.IGNORECASE):
            continue
        if closing_pattern.search(stripped):
            consecutive_count = 0
        else:
            consecutive_count += 1
            if consecutive_count > 3:
                msg = f"Post rejected: >3 consecutive text lines ({consecutive_count}) without closing </p>, </li> or heading tag at line {i}: '{stripped[:60]}...'"
                return False, msg

    return True, "ok"


def publish_post(
    title: str,
    content: str,
    categories: Optional[List[str]] = None,
    tags: Optional[List[str]] = None,
    is_draft: bool = False,
    featured_media_id: Optional[int] = None,
    meta: Optional[Dict[str, Any]] = None,
    status: Optional[str] = None,
    date: Optional[str] = None,
    excerpt: Optional[str] = None,
    slug: Optional[str] = None,
    thc_type: Optional[str] = None,
    thc_slot: Optional[str] = None,
) -> Dict[str, Any]:
    """Publish a post to WordPress using the REST API."""
    # Entry 16: Sanitize and balance HTML content before WordPress dispatch
    clean_content = sanitize_post_html(content)

    # Entry 19 C3: Banned phrases check (blocks fake framing upfront)
    banned_found = check_banned_phrases(clean_content)
    if banned_found:
        print(f"[WP] ❌ BANNED PHRASES BLOCKED: {banned_found} found in post '{title}'. Publishing aborted.")
        return {
            "status": "blocked",
            "reason": "banned_phrases",
            "details": banned_found,
            "title": title,
        }

    # Entry 19 C1: Executive takeaway overlap check (>60% shares with first paragraph)
    overlap_ratio = calculate_takeaway_overlap(clean_content)
    if overlap_ratio > 0.60:
        print(f"[WP] ⚠️ Takeaway overlap is {overlap_ratio:.1%} (>60%). Dropping thc-tldr box to prevent repetition.")
        clean_content = drop_takeaway_box(clean_content)

    # Entry 22: Reject and log if post body has > 3 consecutive text lines with no closing </p>, </li> or heading tag
    lines_ok, lines_msg = check_unstructured_consecutive_lines(clean_content)
    if not lines_ok:
        print(f"[WP] ❌ UNSTRUCTURED TEXT REJECTED: {lines_msg} in post '{title}'. Publishing aborted.")
        return {
            "status": "blocked",
            "reason": "unstructured_text_lines",
            "details": lines_msg,
            "title": title,
        }
    # A4 Jobs Guard: permanently block job, recruitment, vacancy, vacancies, sarkari, notification
    jobs_terms = ["job", "recruitment", "vacancy", "vacancies", "sarkari", "notification"]
    strings_to_check = [title.lower()]
    if categories:
        strings_to_check.extend([str(c).lower() for c in categories])
    if tags:
        strings_to_check.extend([str(t).lower() for t in tags])

    for text in strings_to_check:
        if any(term in text for term in jobs_terms):
            print(f"[WP] 🛑 Post creation blocked: jobs retired ('{title}').")
            return {"error": "jobs retired: Job posts are permanently retired per architectural order."}

    post_status = status if status else ("draft" if is_draft else "publish")

    # A4 Guard: If date is older than today, block status=publish (only drafts allowed for backfills)
    now_ist = get_now_ist()
    today_ist_str = now_ist.strftime("%Y-%m-%d")
    target_date_check = date or extract_edition_date_from_title(title)
    if target_date_check and target_date_check[:10] < today_ist_str and post_status == "publish":
        print(f"[WP] 🛑 Retroactive publishing blocked: date {target_date_check[:10]} is older than today {today_ist_str}. Only draft allowed.")
        return {"error": f"Retroactive publishing older than today is blocked ({target_date_check[:10]}). Only drafts allowed."}

    base_url = _clean_base_url()
    endpoint = f"{base_url}/wp-json/wp/v2/posts"
    headers = _get_auth_header()

    # Resolve category IDs
    cat_ids = []
    if categories:
        for cat in categories:
            cid = get_or_create_term("categories", cat.strip())
            if cid:
                cat_ids.append(cid)

    # Resolve tag IDs
    tag_ids = []
    if tags:
        for tag in tags:
            tid = get_or_create_term("tags", tag.strip())
            if tid:
                tag_ids.append(tid)




    # Entry 17: Format validation check for editorial slots
    editorial_types = ("editorial_1", "editorial_2", "editorial_3", "explained", "hindi_editorial")
    is_editorial = (
        (thc_type and str(thc_type).lower() in editorial_types) or
        (thc_slot and any(s in str(thc_slot) for s in ("0730", "0830", "0930", "1200", "1600")))
    )
    if is_editorial and not validate_editorial_format(clean_content):
        print(f"[WP] ⚠️ format_fallback: Editorial post missing required format (thc-tldr or < 5 thc-sec). Publishing anyway.")

    payload: Dict[str, Any] = {
        "title": title,
        "content": clean_content,
        "status": post_status,
    }
    if excerpt:
        payload["excerpt"] = excerpt
    if slug:
        payload["slug"] = slug

    # Set WP date and date_gmt to the edition date (IST, slot time), never "now"
    target_date = date
    if not target_date:
        edition_d = extract_edition_date_from_title(title)
        if edition_d:
            target_date = f"{edition_d}T06:30:00"

    if target_date:
        if len(target_date) == 10:
            target_date = f"{target_date}T06:30:00"
        payload["date"] = target_date
        try:
            dt_local = datetime.fromisoformat(target_date)
            dt_gmt = dt_local - timedelta(hours=5, minutes=30)
            payload["date_gmt"] = dt_gmt.strftime("%Y-%m-%dT%H:%M:%S")
        except Exception:
            pass
    if cat_ids:
        payload["categories"] = cat_ids
    if tag_ids:
        payload["tags"] = tag_ids
    if featured_media_id:
        payload["featured_media"] = featured_media_id
    if meta:
        payload["meta"] = meta

        # Deduplication Guard: Check if a post with same slot, type, or title already exists
    slot_id = (meta.get("thc_slot") if meta else None) or thc_slot
    type_id = (meta.get("thc_type") if meta else None) or thc_type
    existing = find_existing_post(
        title,
        edition_date=target_date[:10] if target_date else None,
        thc_slot=slot_id,
        thc_type=type_id,
    )
    if existing:
        print(f"[WP] ⏭️ Duplicate post detected: '{title}' already exists as ID {existing['id']} (status={existing['status']}). Skipping creation.")
        return existing

    
    action_label = "Scheduling" if post_status == "future" else ("Drafting" if post_status == "draft" else "Publishing")
    print(f"[WP] {action_label} post (status={post_status}): '{title}'...")

    try:
        res = requests.post(endpoint, headers=headers, json=payload, timeout=25)
        if res.status_code in (200, 201):
            post_data = res.json()
            post_url = post_data.get("link", "")
            post_id = post_data.get("id")
            actual_status = post_data.get("status", post_status)
            print(f"✅ Post {actual_status} successfully!")
            print(f"   ID:  {post_id}")
            print(f"   URL: {post_url}")
            return {
                "id": post_id,
                "url": post_url,
                "status": actual_status,
                "title": title,
            }
        else:
            print(f"❌ Publishing failed ({res.status_code}): {res.text[:300]}")
            return {"error": f"HTTP {res.status_code}: {res.text[:300]}"}
    except Exception as e:
        print(f"❌ Failed to reach WordPress REST API: {e}")
        return {"error": str(e)}


if __name__ == "__main__":
    if "--test" in sys.argv:
        test_connection()
    else:
        print("Run with --test to verify WordPress connection:")
        print("  python wp_publisher.py --test")
