import os
import sys
from urllib.parse import urljoin, urlparse
import requests
from bs4 import BeautifulSoup

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

TARGET_URL = sys.argv[1] if len(sys.argv) > 1 else os.environ.get("SITE_URL", "https://www.thehindu.club/")
HEADERS = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) TheHinduClubInspector/1.0"}

print(f"=== INSPECTING LIVE LINKS: {TARGET_URL} ===")
try:
    r = requests.get(TARGET_URL, headers=HEADERS, timeout=15)
    r.raise_for_status()
except Exception as e:
    print(f"Failed to fetch {TARGET_URL}: {e}")
    sys.exit(1)

soup = BeautifulSoup(r.text, "html.parser")
print(f"Page Title: {soup.title.string.strip() if soup.title and soup.title.string else 'No title'}\n")

anchors = soup.find_all("a")
print(f"Total Anchor Tags Found: {len(anchors)}")

seen = set()
broken_or_legacy = []
for a in anchors:
    href = a.get("href")
    text = a.get_text(strip=True)
    if not href or href.startswith(("#", "javascript:", "mailto:", "tel:")):
        continue
    
    full_url = urljoin(TARGET_URL, href)
    if full_url in seen:
        continue
    seen.add(full_url)
    
    is_legacy = "hostingersite.com" in full_url or "/p/" in full_url
    if is_legacy:
        broken_or_legacy.append((full_url, text, "LEGACY/STAGING"))

print(f"\nUnique Links Audited: {len(seen)}")
if broken_or_legacy:
    print(f"Found {len(broken_or_legacy)} legacy/staging links:")
    for u, t, reason in broken_or_legacy:
        print(f"  * [{reason}] {u} (text: '{t}')")
else:
    print("Zero legacy/staging links found on target page.")
