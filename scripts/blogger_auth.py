"""
TheHindu.Club — Blogger Authentication Helper (v2 - Robust)
=============================================================
Handles OAuth2 authentication for the Blogger API v3.

FIRST TIME SETUP:
  1. You need a credentials.json from Google Cloud Console
  2. Run: python blogger_auth.py
  3. A browser window opens → sign in with your Google account
  4. If browser doesn't open, copy-paste the URL manually
  5. After consent, a token.pickle is saved for future use

After first run, everything is automatic — no browser needed.
"""

import os
import sys
import json
import pickle
from pathlib import Path

from google_auth_oauthlib.flow import InstalledAppFlow
from google.auth.transport.requests import Request
from googleapiclient.discovery import build
from googleapiclient.errors import HttpError

# Add parent dir to path so config can be imported
sys.path.insert(0, str(Path(__file__).resolve().parent))
from config import CREDENTIALS_FILE, TOKEN_FILE, BLOGGER_SCOPES, BLOG_ID


def _check_credentials_file():
    """Verify credentials.json exists and is valid."""
    if not os.path.exists(CREDENTIALS_FILE):
        print("\n" + "=" * 60)
        print("  ❌ ERROR: credentials.json not found!")
        print("=" * 60)
        print(f"\n  Looked at: {CREDENTIALS_FILE}")
        print()
        print("  HOW TO GET IT:")
        print("  ─────────────")
        print("  1. Go to: https://console.cloud.google.com")
        print("  2. Create a project (or select existing)")
        print("  3. Search for 'Blogger API v3' → Enable it")
        print("  4. Go to: APIs & Services → Credentials")
        print("  5. Click '+ CREATE CREDENTIALS' → 'OAuth client ID'")
        print("  6. If asked for consent screen:")
        print("     → User Type: External → Fill app name + your email")
        print("     → Add your email as 'Test user'")
        print("  7. Application type: 'Desktop app'")
        print("  8. Click 'Create' → Download the JSON file")
        print("  9. Rename it to 'credentials.json'")
        print(f" 10. Place it in: {Path(CREDENTIALS_FILE).parent}")
        print()
        return False

    # Validate it's proper JSON with the right structure
    try:
        with open(CREDENTIALS_FILE, "r") as f:
            data = json.load(f)
        # Check it has the expected OAuth2 structure
        if "installed" not in data and "web" not in data:
            print("\n❌ credentials.json exists but looks wrong!")
            print("   It should contain 'installed' or 'web' key.")
            print("   Make sure you downloaded OAuth2 Client ID (not API key).")
            return False
    except json.JSONDecodeError:
        print("\n❌ credentials.json is not valid JSON!")
        print("   Re-download it from Google Cloud Console.")
        return False

    print(f"[AUTH] ✅ credentials.json found at {CREDENTIALS_FILE}")
    return True


def get_blogger_service():
    """
    Authenticate and return a Blogger API service object.

    On first run, opens a browser for Google OAuth2 consent.
    If browser fails, prints a URL for manual copy-paste auth.
    Saves the token to TOKEN_FILE so subsequent runs are automatic.
    """
    # Check credentials first
    if not _check_credentials_file():
        sys.exit(1)

    creds = None

    # Load existing token if available
    if os.path.exists(TOKEN_FILE):
        try:
            with open(TOKEN_FILE, "rb") as token:
                creds = pickle.load(token)
            print("[AUTH] Loaded existing token.")
        except Exception as e:
            print(f"[AUTH] ⚠️  Token file corrupted, will re-authenticate: {e}")
            creds = None
            # Remove corrupted token
            os.remove(TOKEN_FILE)

    # Refresh or get new credentials
    if creds and creds.valid:
        print("[AUTH] ✅ Token is valid.")
    elif creds and creds.expired and creds.refresh_token:
        print("[AUTH] Refreshing expired token...")
        try:
            creds.refresh(Request())
            print("[AUTH] ✅ Token refreshed.")
        except Exception as e:
            print(f"[AUTH] ⚠️  Token refresh failed: {e}")
            print("[AUTH] Will do fresh authentication...")
            creds = None
            if os.path.exists(TOKEN_FILE):
                os.remove(TOKEN_FILE)

    if not creds or not creds.valid:
        print("\n[AUTH] Starting OAuth2 authentication...")
        print("[AUTH] A browser window should open. Sign in with your Google account.")
        print("[AUTH] (The one that owns thehindu.club blog)")
        print()

        flow = InstalledAppFlow.from_client_secrets_file(
            CREDENTIALS_FILE, BLOGGER_SCOPES
        )

        try:
            # Try browser-based auth first (easiest)
            creds = flow.run_local_server(
                port=8080,
                prompt="consent",
                success_message=(
                    "✅ Authentication successful! You can close this tab "
                    "and go back to the terminal."
                ),
                open_browser=True,
            )
        except OSError:
            # Port 8080 in use, try another
            try:
                print("[AUTH] Port 8080 busy, trying 8888...")
                creds = flow.run_local_server(
                    port=8888,
                    prompt="consent",
                    open_browser=True,
                )
            except Exception:
                # Browser flow completely failed, fall back to console
                print("\n[AUTH] ⚠️  Browser auth failed. Using manual method.")
                print("[AUTH] Copy-paste the URL below into your browser:\n")
                creds = flow.run_console()
        except Exception as e:
            print(f"\n[AUTH] ⚠️  Browser auth error: {e}")
            print("[AUTH] Trying manual console method...\n")
            try:
                creds = flow.run_console()
            except Exception as e2:
                print(f"\n❌ Authentication completely failed: {e2}")
                print("\nTROUBLESHOOTING:")
                print("  1. Make sure you added your email as a 'Test user'")
                print("     in Google Cloud Console → OAuth consent screen")
                print("  2. Make sure you selected 'Desktop app' when creating credentials")
                print("  3. Try deleting credentials.json and re-downloading it")
                sys.exit(1)

        # Save the token
        try:
            with open(TOKEN_FILE, "wb") as token:
                pickle.dump(creds, token)
            print(f"\n[AUTH] ✅ Token saved to {TOKEN_FILE}")
            print("[AUTH] ✅ Future runs will be fully automatic!")
        except Exception as e:
            print(f"[AUTH] ⚠️  Could not save token: {e}")
            print("[AUTH] You may need to re-authenticate next time.")

    # Build and return the service
    try:
        service = build("blogger", "v3", credentials=creds)
        return service
    except Exception as e:
        print(f"\n❌ Failed to build Blogger service: {e}")
        sys.exit(1)


def publish_post(title, content, labels=None, is_draft=False):
    """
    Publish a post to the blog.

    Args:
        title: Post title (string)
        content: Post HTML content (string)
        labels: List of label/tag strings (optional)
        is_draft: If True, saves as draft instead of publishing

    Returns:
        dict: The published post data from Blogger API
    """
    service = get_blogger_service()

    post_body = {
        "kind": "blogger#post",
        "title": title,
        "content": content,
    }

    if labels:
        post_body["labels"] = labels

    try:
        result = service.posts().insert(
            blogId=BLOG_ID,
            body=post_body,
            isDraft=is_draft,
        ).execute()

        status = "DRAFT" if is_draft else "PUBLISHED"
        print(f"[BLOGGER] ✅ Post {status}: {result.get('title')}")
        print(f"[BLOGGER]    URL: {result.get('url', 'N/A')}")
        return result

    except HttpError as e:
        print(f"[BLOGGER] ❌ API Error: {e}")
        if e.resp.status == 403:
            print("   → Permission denied. Make sure the Google account")
            print("     you authorized is the owner of thehindu.club blog.")
        elif e.resp.status == 429:
            print("   → Rate limit hit. Wait a few minutes and try again.")
        raise


def update_post(post_id, title=None, content=None, labels=None):
    """
    Update an existing post (used by affiliate_injector).

    Args:
        post_id: The Blogger post ID
        title: New title (optional, keeps existing if None)
        content: New HTML content (optional)
        labels: New labels (optional)

    Returns:
        dict: The updated post data
    """
    service = get_blogger_service()

    patch_body = {}
    if title is not None:
        patch_body["title"] = title
    if content is not None:
        patch_body["content"] = content
    if labels is not None:
        patch_body["labels"] = labels

    if not patch_body:
        print(f"[BLOGGER] ⚠️  Nothing to update for post {post_id}")
        return None

    try:
        result = service.posts().patch(
            blogId=BLOG_ID,
            postId=post_id,
            body=patch_body,
        ).execute()
        print(f"[BLOGGER] ✅ Updated: {result.get('title', '')[:50]}")
        return result

    except HttpError as e:
        print(f"[BLOGGER] ❌ Update failed for post {post_id}: {e}")
        raise


def get_all_posts(max_results=500):
    """
    Fetch all posts from the blog.

    Returns:
        list: All post objects from the Blogger API
    """
    service = get_blogger_service()
    all_posts = []
    page_token = None

    while True:
        try:
            response = service.posts().list(
                blogId=BLOG_ID,
                maxResults=min(max_results - len(all_posts), 50),
                pageToken=page_token,
                fetchBodies=True,
            ).execute()
        except HttpError as e:
            print(f"[BLOGGER] ❌ Error fetching posts: {e}")
            break

        posts = response.get("items", [])
        all_posts.extend(posts)
        print(f"[BLOGGER] Fetched {len(all_posts)} posts so far...")

        page_token = response.get("nextPageToken")
        if not page_token or len(all_posts) >= max_results:
            break

    print(f"[BLOGGER] ✅ Total posts fetched: {len(all_posts)}")
    return all_posts


# ─────────────────────────────────────────────────────────
# Quick test when run directly
# ─────────────────────────────────────────────────────────
if __name__ == "__main__":
    print("=" * 60)
    print("  TheHindu.Club — Blogger API Authentication Test")
    print("=" * 60)
    print()

    service = get_blogger_service()

    try:
        blog = service.blogs().get(blogId=BLOG_ID).execute()
        print()
        print("  ✅ SUCCESS! Connected to your blog:")
        print(f"     Name:  {blog.get('name')}")
        print(f"     URL:   {blog.get('url')}")
        print(f"     Posts: {blog.get('posts', {}).get('totalItems', 0)}")
        print(f"     Pages: {blog.get('pages', {}).get('totalItems', 0)}")
        print()
        print("  You're all set! The automation scripts can now")
        print("  publish posts automatically.")
        print()
    except HttpError as e:
        print(f"\n  ❌ Connected but got error: {e}")
        print(f"\n  Blog ID being used: {BLOG_ID}")
        print("  Make sure this matches your blog.")
