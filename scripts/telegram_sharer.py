"""
TheHindu.Club — Telegram Auto-Sharer
======================================
Automatically shares new blog posts to the Telegram channel.
Can be called directly after publishing, or run standalone to
share any posts not yet shared.
"""

import requests
import feedparser
from pathlib import Path

from config import (
    TELEGRAM_BOT_TOKEN,
    TELEGRAM_CHANNEL_ID,
    TELEGRAM_ENABLED,
    BLOG_FEED_URL,
    SENT_POSTS_FILE,
    TESTBOOK_AFFILIATE_URL,
)


def _get_sent_posts():
    """Load the set of already-shared post URLs."""
    path = Path(SENT_POSTS_FILE)
    if path.exists():
        return set(path.read_text().strip().splitlines())
    return set()


def _save_sent_post(url):
    """Append a URL to the sent-posts tracking file."""
    with open(SENT_POSTS_FILE, "a", encoding="utf-8") as f:
        f.write(url + "\n")


def send_to_telegram(title, url, snippet="", status: str = "publish", is_draft: bool = False):
    """
    Send a single message to the Telegram channel.

    Args:
        title: Post title
        url: Post URL
        snippet: Optional short description
        status: Post publication status ('publish', 'draft', 'future')
        is_draft: If True, skips transmission (no sends allowed for drafts)
    """
    if is_draft or str(status).lower() in ("draft", "future"):
        print(f"[TELEGRAM] ⏸️ Telegram sharing skipped: post status is '{status}' (draft={is_draft}).")
        return False

    if not TELEGRAM_ENABLED:
        print("[TELEGRAM] ℹ️ Telegram sharing disabled (TELEGRAM_ENABLED=false). Skipping.")
        return False

    if not TELEGRAM_BOT_TOKEN:
        print("[TELEGRAM] ⚠️  No bot token configured. Skipping.")
        return False

    # Build a nice message with emoji
    message_lines = [
        f"📰 *{_escape_md(title)}*",
        "",
    ]
    if snippet:
        # Trim snippet to ~150 chars
        short = snippet[:150].strip()
        if len(snippet) > 150:
            short += "..."
        message_lines.append(f"_{_escape_md(short)}_")
        message_lines.append("")

    message_lines.extend([
        f"🔗 [Read Full Article]({url})",
        "",
        f"📚 [Best UPSC Test Series — Testbook]({TESTBOOK_AFFILIATE_URL})",
        "",
        "🔔 Turn on notifications to never miss an update!",
        "━━━━━━━━━━━━━━━",
        "📱 @thehindubackups",
    ])

    text = "\n".join(message_lines)

    api_url = f"https://api.telegram.org/bot{TELEGRAM_BOT_TOKEN}/sendMessage"
    payload = {
        "chat_id": TELEGRAM_CHANNEL_ID,
        "text": text,
        "parse_mode": "Markdown",
        "disable_web_page_preview": False,
    }

    try:
        resp = requests.post(api_url, json=payload, timeout=15)
        data = resp.json()
        if data.get("ok"):
            print(f"[TELEGRAM] ✅ Shared: {title}")
            return True
        else:
            print(f"[TELEGRAM] ❌ Error: {data.get('description', 'Unknown')}")
            return False
    except Exception as e:
        print(f"[TELEGRAM] ❌ Request failed: {e}")
        return False


def share_new_posts():
    """
    Check the blog RSS feed and share any posts not yet sent to Telegram.
    """
    print("[TELEGRAM] Checking for new posts to share...")
    sent = _get_sent_posts()

    feed = feedparser.parse(BLOG_FEED_URL)
    new_count = 0

    for entry in reversed(feed.entries):  # oldest first
        url = entry.get("link", "")
        if url and url not in sent:
            title = entry.get("title", "New Post")
            snippet = entry.get("summary", "")
            # Strip HTML from snippet
            import re
            snippet = re.sub(r"<[^>]+>", "", snippet)

            success = send_to_telegram(title, url, snippet)
            if success:
                _save_sent_post(url)
                new_count += 1

    if new_count == 0:
        print("[TELEGRAM] No new posts to share.")
    else:
        print(f"[TELEGRAM] ✅ Shared {new_count} new post(s).")


def _escape_md(text):
    """Escape special Markdown characters for Telegram."""
    for char in ["_", "*", "[", "]", "(", ")", "~", "`", ">", "#", "+", "-", "=", "|", "{", "}", ".", "!"]:
        text = text.replace(char, f"\\{char}")
    return text


if __name__ == "__main__":
    share_new_posts()
