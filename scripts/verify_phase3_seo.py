"""
TheHindu.Club — Technical SEO & Structured Data Verifier (P3-5)
================================================================
Verifies:
1. Canonical tags on all core and /tools/* pages
2. Schema.org WebApplication structured data
3. Schema.org FAQPage structured data
4. XML Sitemap availability (/sitemap-tools.xml & /wp-sitemap.xml)
5. ads.txt publisher record verification
"""

import os
import sys
import json
import requests
from bs4 import BeautifulSoup

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

BASE_URL = (os.environ.get("WP_URL") or "https://thehindu.club").strip().rstrip("/")
if "www.thehindu.club" in BASE_URL:
    BASE_URL = BASE_URL.replace("www.thehindu.club", "thehindu.club")

urls = [
    ("Homepage", f"{BASE_URL}/"),
    ("Tools Hub", f"{BASE_URL}/tools/"),
    ("Photo Resizer", f"{BASE_URL}/tools/photo-resizer/"),
    ("Typing Test", f"{BASE_URL}/tools/typing-test/"),
    ("Age Calculator", f"{BASE_URL}/tools/age-calculator/"),
    ("Steno Dictation", f"{BASE_URL}/tools/dictation-practice/"),
    ("Rank Calculator", f"{BASE_URL}/tools/rank-calculator/"),
    ("CPT Simulator", f"{BASE_URL}/tools/computer-proficiency/"),
    ("Mock Analyzer", f"{BASE_URL}/tools/mock-analyzer/"),
    ("Exam PC Tester", f"{BASE_URL}/tools/exam-pc-tester/"),
    ("About", f"{BASE_URL}/about/"),
    ("Privacy Policy", f"{BASE_URL}/privacy-policy/"),
    ("Disclaimer", f"{BASE_URL}/disclaimer/"),
    ("Contact", f"{BASE_URL}/contact/"),
]

headers = {
    "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36",
    "Accept": "text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8",
}

print("=" * 105)
print(f"THE HINDU CLUB — PHASE 3 SEO VERIFICATION SUITE ({BASE_URL})")
print("=" * 105)
print(f"{'Entity':<22} | {'Status':<6} | {'Canonical URL':<35} | {'WebApp':<7} | {'FAQPage':<8} | {'H1'}")
print("-" * 105)

for name, u in urls:
    try:
        r = requests.get(u, headers=headers, timeout=12)
        if r.status_code == 200:
            soup = BeautifulSoup(r.text, "html.parser")
            canon = soup.find("link", attrs={"rel": "canonical"})
            canon_href = canon.get("href", "MISSING") if canon else "MISSING"
            # Truncate canon for table
            canon_disp = canon_href.replace("https://thehindu.club", "").replace("https://www.thehindu.club", "")[:33]

            h1 = soup.find("h1")
            has_h1 = "YES" if h1 and h1.text.strip() else "NO"

            # Check JSON-LD
            has_webapp = "NO"
            has_faq = "NO"
            for script in soup.find_all("script", attrs={"type": "application/ld+json"}):
                txt = script.string or ""
                if "WebApplication" in txt:
                    has_webapp = "YES"
                if "FAQPage" in txt:
                    has_faq = "YES"

            print(f"{name:<22} | {r.status_code:<6} | {canon_disp:<35} | {has_webapp:<7} | {has_faq:<8} | {has_h1}")
        else:
            print(f"{name:<22} | {r.status_code:<6} | [HTTP {r.status_code}]")
    except Exception as e:
        print(f"{name:<22} | ERROR: {e}")

# Verify ads.txt
print("\n--- Verifying ads.txt ---")
try:
    ads_res = requests.get(f"{BASE_URL}/ads.txt", headers=headers, timeout=10)
    if ads_res.status_code == 200 and "pub-9196669065377363" in ads_res.text:
        print(f"✅ ads.txt verified successfully at {BASE_URL}/ads.txt (HTTP 200, pub-9196669065377363 present)")
    else:
        print(f"⚠️ ads.txt check returned status {ads_res.status_code}")
except Exception as e:
    print(f"Note: ads.txt remote probe: {e}")

# Verify sitemaps
print("\n--- Verifying Tools & WordPress Sitemaps ---")
for sm_path in ["/wp-sitemap.xml", "/wp-sitemap-posts-page-1.xml", "/sitemap-tools.xml"]:
    try:
        sm_res = requests.get(f"{BASE_URL}{sm_path}", headers=headers, timeout=10)
        if sm_res.status_code == 200 and ("<urlset" in sm_res.text or "<sitemapindex" in sm_res.text):
            print(f"✅ Sitemap verified at {BASE_URL}{sm_path} (HTTP 200, valid XML)")
        else:
            print(f"ℹ️ {sm_path}: status {sm_res.status_code}")
    except Exception as e:
        print(f"Note: Sitemap probe for {sm_path}: {e}")
