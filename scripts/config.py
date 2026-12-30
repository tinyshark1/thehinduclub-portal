"""
TheHindu.Club Automation - Configuration
==========================================
All API keys and settings are loaded from environment variables.
NEVER hardcode secrets in this file.

Setup:
  1. Copy .env.example to .env
  2. Fill in your API keys
  3. The scripts will load from .env automatically
"""

import os
import sys
from pathlib import Path

# Ensure UTF-8 output across all scripts on Windows
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")
if hasattr(sys.stderr, "reconfigure"):
    sys.stderr.reconfigure(encoding="utf-8")

# Force IPv4 resolution in urllib3/requests so GitHub Actions runners (no IPv6 routing)
# do not fail with [Errno 101] Network is unreachable on dual-stack hosts like thehindu.club.
try:
    import socket as _socket
    import urllib3.util.connection as _urllib3_cn

    def _allowed_gai_family():
        return _socket.AF_INET

    _urllib3_cn.allowed_gai_family = _allowed_gai_family
except Exception:
    pass

# ---------------------------------------------------------------------------
# Load .env file if present (for local development)
# ---------------------------------------------------------------------------
_env_path = Path(__file__).resolve().parent.parent / ".env"
if _env_path.exists():
    with open(_env_path, encoding="utf-8") as f:
        for line in f:
            line = line.strip()
            if line and not line.startswith("#") and "=" in line:
                key, _, value = line.partition("=")
                os.environ.setdefault(key.strip(), value.strip())


# ---------------------------------------------------------------------------
# Resilient Environment Variable Parsers
# ---------------------------------------------------------------------------
def _env_float(name: str, default: float) -> float:
    """Read a float environment variable, falling back to default if unset, empty, or invalid."""
    val = os.environ.get(name)
    if val is None or not str(val).strip():
        return default
    try:
        return float(str(val).strip())
    except (ValueError, TypeError):
        return default


def _env_int(name: str, default: int) -> int:
    """Read an int environment variable, falling back to default if unset, empty, or invalid."""
    val = os.environ.get(name)
    if val is None or not str(val).strip():
        return default
    try:
        return int(str(val).strip())
    except (ValueError, TypeError):
        return default


# ---------------------------------------------------------------------------
# Platform Configuration ('wordpress' or 'blogger')
# ---------------------------------------------------------------------------
PUBLISH_PLATFORM = os.environ.get("PUBLISH_PLATFORM", "wordpress").lower()

# WordPress REST API Settings
WP_URL = (os.environ.get("WP_URL") or "").rstrip("/")
if (
    PUBLISH_PLATFORM == "wordpress"
    and not WP_URL
    and "unittest" not in sys.modules
    and not any("test" in arg or "dry-run" in arg or "preview" in arg or "help" in arg or "-h" in arg for arg in sys.argv)
):
    raise RuntimeError("Missing required environment variable: WP_URL must be configured when PUBLISH_PLATFORM is 'wordpress'.")
WP_USERNAME = os.environ.get("WP_USERNAME", "")
WP_APP_PASSWORD = os.environ.get("WP_APP_PASSWORD", "")

# Blogger Settings (Legacy / Fallback)
BLOG_ID = os.environ.get("BLOG_ID", "3693692115809557890")
BLOG_URL = os.environ.get("BLOG_URL", "https://www.thehindu.club")
BLOG_FEED_URL = f"{BLOG_URL}/feeds/posts/default"

# ---------------------------------------------------------------------------
# Multi-Model AI Engine Settings (Provider-Agnostic)
# ---------------------------------------------------------------------------
AI_PROVIDER_ORDER = os.environ.get("AI_PROVIDER_ORDER", "nvidia,openrouter,deepseek,gemini,claude").strip().lower()
AI_PROVIDER = os.environ.get("AI_PROVIDER", "").strip().lower()
AI_MODEL = os.environ.get("AI_MODEL", "").strip()

# Per-Provider Model Configurations
NVIDIA_MODEL = os.environ.get("NVIDIA_MODEL", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning,nvidia/nemotron-3.5-lightning-30b-a3b,nvidia/nemotron-3-ultra-550b-a55b").strip()
DEEPSEEK_MODEL = os.environ.get("DEEPSEEK_MODEL", "deepseek-flash").strip()
OPENROUTER_MODEL = os.environ.get("OPENROUTER_MODEL", "nvidia/nemotron-3-nano-omni-30b-a3b-reasoning:free,nvidia/nemotron-3.5-lightning:free,nvidia/nemotron-3-ultra-550b-a55b:free").strip()
GEMINI_MODEL = os.environ.get("GEMINI_MODEL", "gemini-1.5-flash").strip()
CLAUDE_MODEL = os.environ.get("CLAUDE_MODEL", "claude-3-5-haiku-20241022").strip()

# Autonomous Editorial Scanner Bot Model (legacy alias)
EDITORIAL_BOT_MODEL = os.environ.get("EDITORIAL_BOT_MODEL", "claude-3-5-haiku-20241022")

# API Call Limits per run
MAX_AI_CALLS_PER_RUN = _env_int("MAX_AI_CALLS_PER_RUN", 50)
DAILY_AI_BUDGET_USD = _env_float("DAILY_AI_BUDGET_USD", 1.00)

# API Keys (strictly from environment / GitHub Secrets)
NVIDIA_API_KEY = os.environ.get("NVIDIA_API_KEY", "").strip()
DEEPSEEK_API_KEY = os.environ.get("DEEPSEEK_API_KEY", "").strip()
OPENROUTER_API_KEY = os.environ.get("OPENROUTER_API_KEY", "").strip()
GEMINI_API_KEY = os.environ.get("GEMINI_API_KEY", "").strip()
ANTHROPIC_API_KEY = (os.environ.get("ANTHROPIC_API_KEY") or os.environ.get("CLAUDE_API_KEY", "")).strip()
OPENAI_API_KEY = os.environ.get("OPENAI_API_KEY", "").strip()
GROQ_API_KEY = os.environ.get("GROQ_API_KEY", "").strip()

# Path to legacy OAuth2 credentials for Blogger (if used)
CREDENTIALS_FILE = os.environ.get(
    "GOOGLE_CREDENTIALS_FILE",
    str(Path(__file__).resolve().parent.parent / "credentials.json"),
)

# Token file is auto-generated after first OAuth2 flow
TOKEN_FILE = os.environ.get(
    "GOOGLE_TOKEN_FILE",
    str(Path(__file__).resolve().parent.parent / "token.pickle"),
)

# OAuth2 scopes needed for Blogger
BLOGGER_SCOPES = ["https://www.googleapis.com/auth/blogger"]

# ---------------------------------------------------------------------------
# Go-Live Switch & Telegram Broadcasting (Repository Variables)
# ---------------------------------------------------------------------------
# AUTO_PUBLISH: When false (default), bots save posts as status='draft'.
# When true, bots publish posts live (status='publish').
AUTO_PUBLISH = os.environ.get("AUTO_PUBLISH", "false").strip().lower() in ("true", "1", "yes")

# TELEGRAM_ENABLED: When false (default), Telegram broadcasting is skipped.
# When true, posts are shared to TELEGRAM_CHANNEL_ID.
TELEGRAM_ENABLED = os.environ.get("TELEGRAM_ENABLED", "false").strip().lower() in ("true", "1", "yes")

# ---------------------------------------------------------------------------
# Telegram Bot
# ---------------------------------------------------------------------------
TELEGRAM_BOT_TOKEN = os.environ.get("TELEGRAM_BOT_TOKEN", "")
TELEGRAM_CHANNEL_ID = os.environ.get("TELEGRAM_CHANNEL_ID", "@thehindubackups")

# ---------------------------------------------------------------------------
# Affiliate Links
# ---------------------------------------------------------------------------
AMAZON_AFFILIATE_TAG = os.environ.get("AMAZON_AFFILIATE_TAG", "thehinduclub-21")
TESTBOOK_AFFILIATE_URL = os.environ.get(
    "TESTBOOK_AFFILIATE_URL",
    "https://testbook.com/invite/P39A74",
)
TESTBOOK_COUPON_CODE = os.environ.get("TESTBOOK_COUPON_CODE", "P39A74")
CUELINKS_ID = os.environ.get("CUELINKS_ID", "")

# Official Testbook Pass Logo Data URI
_logo_file = Path(__file__).resolve().parent.parent / "theme" / "thehinduclub" / "assets" / "img" / "testbook-pass-logo.png"
if _logo_file.exists():
    import base64
    TESTBOOK_LOGO_DATA_URI = "data:image/png;base64," + base64.b64encode(_logo_file.read_bytes()).decode("utf-8")
else:
    TESTBOOK_LOGO_DATA_URI = "https://thehindu.club/wp-content/themes/thehinduclub-v25-v25/assets/img/testbook-pass-logo.png"


# ---------------------------------------------------------------------------
# Content Settings
# ---------------------------------------------------------------------------
# Gemini model to use for content generation
GEMINI_MODEL = "gemini-2.0-flash"

# Maximum posts per day (to avoid Blogger API rate limits)
MAX_POSTS_PER_DAY = _env_int("MAX_POSTS_PER_DAY", 3)

# Post labels/tags
DEFAULT_LABELS = ["Daily Current Affairs", "CURRENT AFFAIRS", "For UPSC IAS Preparation"]
EDITORIAL_LABELS = ["The Hindu Analysis", "UPSC Daily Dose", "For UPSC IAS Preparation"]
NOTIFICATION_LABELS = ["Government Job", "Result"]

# ---------------------------------------------------------------------------
# Book Affiliate Links (Amazon)
# These are the most commonly recommended UPSC books.
# Each key is a keyword; if it appears in content, we link to the Amazon page.
# ---------------------------------------------------------------------------
BOOK_AFFILIATE_LINKS = {
    "Laxmikant": f"https://www.amazon.in/dp/9355324413?tag={AMAZON_AFFILIATE_TAG}",
    "Indian Polity": f"https://www.amazon.in/dp/9355324413?tag={AMAZON_AFFILIATE_TAG}",
    "Spectrum": f"https://www.amazon.in/dp/9355324512?tag={AMAZON_AFFILIATE_TAG}",
    "Modern India": f"https://www.amazon.in/dp/9355324512?tag={AMAZON_AFFILIATE_TAG}",
    "Ramesh Singh": f"https://www.amazon.in/dp/9355324444?tag={AMAZON_AFFILIATE_TAG}",
    "Indian Economy": f"https://www.amazon.in/dp/9355324444?tag={AMAZON_AFFILIATE_TAG}",
    "Shankar IAS": f"https://www.amazon.in/dp/9352534832?tag={AMAZON_AFFILIATE_TAG}",
    "Environment": f"https://www.amazon.in/dp/9352534832?tag={AMAZON_AFFILIATE_TAG}",
    "Bipan Chandra": f"https://www.amazon.in/dp/8125036881?tag={AMAZON_AFFILIATE_TAG}",
    "NCERT": f"https://www.amazon.in/s?k=NCERT+books+UPSC&tag={AMAZON_AFFILIATE_TAG}",
    "Sriram IAS": f"https://www.amazon.in/s?k=Sriram+IAS+economy&tag={AMAZON_AFFILIATE_TAG}",
}

# ---------------------------------------------------------------------------
# File tracking (to avoid duplicate Telegram shares)
# ---------------------------------------------------------------------------
SENT_POSTS_FILE = str(Path(__file__).resolve().parent.parent / "sent_posts.txt")
