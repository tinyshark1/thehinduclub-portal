"""
TheHindu.Club — System Health & Setup Diagnostic
=================================================
Checks all credentials, API connections, and dependencies.

Run: python test_setup.py
"""

import sys
from pathlib import Path

# Ensure UTF-8 output on Windows consoles
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")
if hasattr(sys.stderr, "reconfigure"):
    sys.stderr.reconfigure(encoding="utf-8")

# Add scripts directory to path
sys.path.insert(0, str(Path(__file__).resolve().parent))
import config

def check_env():
    print("\n[1/5] Checking .env file...")
    env_file = Path(__file__).resolve().parent.parent / ".env"
    if env_file.exists():
        print(f"  ✅ .env file found at {env_file}")
        return True
    else:
        print("  ❌ .env file not found. Copy .env.example to .env first.")
        return False

def check_gemini():
    print("\n[2/5] Testing Gemini AI API Key...")
    if not config.GEMINI_API_KEY or config.GEMINI_API_KEY == "your_gemini_api_key_here":
        print("  ⚠️  GEMINI_API_KEY is not configured in .env")
        return False
    try:
        import google.generativeai as genai
        genai.configure(api_key=config.GEMINI_API_KEY)
        model = genai.GenerativeModel(config.GEMINI_MODEL)
        resp = model.generate_content("Respond with 'OK' if you can read this.")
        if resp and resp.text:
            print(f"  ✅ Gemini API connected successfully! (Model: {config.GEMINI_MODEL})")
            return True
    except Exception as e:
        print(f"  ❌ Gemini API error: {e}")
        return False

def check_publishing_platform():
    platform = config.PUBLISH_PLATFORM
    print(f"\n[3/5] Checking Publishing Platform ({platform.upper()})...")

    if platform == "wordpress":
        if not config.WP_USERNAME or not config.WP_APP_PASSWORD:
            print("  ⚠️  WP_USERNAME or WP_APP_PASSWORD not configured in .env.")
            print("      To connect Hostinger WordPress: WP Admin -> Users -> Profile -> Application Passwords")
            return False
        else:
            print(f"  • Target URL: {config.WP_URL}")
            print(f"  • User:       {config.WP_USERNAME}")
            try:
                from wp_publisher import test_connection
                return test_connection()
            except Exception as e:
                print(f"  ❌ WordPress connection test failed: {e}")
                return False
    else:
        # Legacy Blogger check
        cred_path = Path(config.CREDENTIALS_FILE)
        token_path = Path(config.TOKEN_FILE)

        if not cred_path.exists():
            print(f"  ⚠️  credentials.json not found at {cred_path}")
            print("      Download it from Google Cloud Console (OAuth 2.0 Client ID -> Desktop App)")
            return False
        else:
            print(f"  ✅ credentials.json found at {cred_path}")

        if token_path.exists():
            print(f"  ✅ token.pickle found (Blogger already authenticated!)")
            return True
        else:
            print(f"  ℹ️  token.pickle not yet generated. Run 'python blogger_auth.py' to authenticate.")
            return False

def check_telegram():
    print("\n[4/5] Checking Telegram Bot configuration...")
    if not config.TELEGRAM_BOT_TOKEN or config.TELEGRAM_BOT_TOKEN == "your_telegram_bot_token_here":
        print("  ⚠️  TELEGRAM_BOT_TOKEN is not configured in .env (Telegram broadcast disabled)")
        return False
    try:
        import requests
        resp = requests.get(f"https://api.telegram.org/bot{config.TELEGRAM_BOT_TOKEN}/getMe", timeout=10)
        data = resp.json()
        if data.get("ok"):
            bot_name = data.get("result", {}).get("username", "Unknown")
            print(f"  ✅ Telegram Bot verified: @{bot_name} (Channel: {config.TELEGRAM_CHANNEL_ID})")
            return True
        else:
            print(f"  ❌ Telegram API error: {data.get('description')}")
            return False
    except Exception as e:
        print(f"  ❌ Telegram connection failed: {e}")
        return False

def check_affiliates():
    print("\n[5/5] Checking Affiliate Configuration...")
    print(f"  • Amazon Tag: {config.AMAZON_AFFILIATE_TAG}")
    print(f"  • Testbook URL: {config.TESTBOOK_AFFILIATE_URL}")
    print(f"  • Cuelinks ID: {config.CUELINKS_ID or 'Not set (Optional)'}")
    print("  ✅ Affiliate settings loaded.")
    return True

def run_diagnostics():
    print("=" * 60)
    print("  TheHindu.Club — Pre-Flight Diagnostics")
    print("=" * 60)

    env_ok = check_env()
    gemini_ok = check_gemini()
    platform_ok = check_publishing_platform()
    telegram_ok = check_telegram()
    affiliates_ok = check_affiliates()

    print("\n" + "=" * 60)
    print("  Diagnostic Summary")
    print("=" * 60)
    print(f"  [.env File]       {'✅ Ready' if env_ok else '❌ Missing'}")
    print(f"  [Gemini AI]       {'✅ Ready' if gemini_ok else '⚠️  Action needed'}")
    print(f"  [Platform ({config.PUBLISH_PLATFORM[:4].upper()})] {'✅ Ready' if platform_ok else '⚠️  Action needed'}")
    print(f"  [Telegram Bot]    {'✅ Ready' if telegram_ok else '⚠️  Optional / Pending'}")
    print(f"  [Affiliate Links] {'✅ Ready' if affiliates_ok else '⚠️  Check tags'}")
    print("=" * 60)

if __name__ == "__main__":
    run_diagnostics()
