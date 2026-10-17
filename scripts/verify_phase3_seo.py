import requests
import sys
from bs4 import BeautifulSoup

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

urls = [
    ("Homepage", "https://mediumturquoise-dog-510606.hostingersite.com/"),
    ("Photo Resizer", "https://mediumturquoise-dog-510606.hostingersite.com/photo-resizer/"),
    ("Typing Test", "https://mediumturquoise-dog-510606.hostingersite.com/typing-test/"),
    ("Age Calculator", "https://mediumturquoise-dog-510606.hostingersite.com/age-calculator/"),
    ("Tools Hub", "https://mediumturquoise-dog-510606.hostingersite.com/tools/"),
    ("Telegram Sitelink", "https://mediumturquoise-dog-510606.hostingersite.com/telegram/"),
    ("How-to Guide Sitelink", "https://mediumturquoise-dog-510606.hostingersite.com/how-to-download-the-hindu-newspaper-pdf/"),
    ("UPSC Materials Sitelink", "https://mediumturquoise-dog-510606.hostingersite.com/upsc-cse-materials/"),
    ("About", "https://mediumturquoise-dog-510606.hostingersite.com/about/"),
    ("Privacy Policy", "https://mediumturquoise-dog-510606.hostingersite.com/privacy-policy/"),
    ("Disclaimer", "https://mediumturquoise-dog-510606.hostingersite.com/disclaimer/"),
    ("Contact", "https://mediumturquoise-dog-510606.hostingersite.com/contact/")
]

headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Googlebot/2.1"}

print(f"{'Entity':<25} | {'Status':<6} | {'Title Length':<12} | {'Meta Desc':<10} | {'Canonical':<9} | {'H1 Present'}")
print("-" * 85)

for name, u in urls:
    try:
        r = requests.get(u, headers=headers, timeout=15)
        soup = BeautifulSoup(r.text, "html.parser")
        title = soup.title.string.strip() if soup.title and soup.title.string else "MISSING"
        meta_desc = soup.find("meta", attrs={"name": "description"})
        has_desc = "YES" if meta_desc and meta_desc.get("content") else "NO"
        canon = soup.find("link", attrs={"rel": "canonical"})
        has_canon = "YES" if canon and canon.get("href") else "NO"
        h1 = soup.find("h1")
        has_h1 = "YES" if h1 and h1.text.strip() else "NO"
        print(f"{name:<25} | {r.status_code:<6} | {len(title):<12} | {has_desc:<10} | {has_canon:<9} | {has_h1}")
    except Exception as e:
        print(f"{name:<25} | ERROR: {e}")
