import requests
import sys
from bs4 import BeautifulSoup

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

url = "https://mediumturquoise-dog-510606.hostingersite.com/"
r = requests.get(url, headers={"User-Agent": "Mozilla/5.0"})
soup = BeautifulSoup(r.text, "html.parser")

print("=== LIVE PAGE TITLE ===")
print(soup.title.string if soup.title else "No title")

print("\n=== NAVIGATION LINKS ===")
nav = soup.find("nav")
if nav:
    for a in nav.find_all("a"):
        print(f"Text: '{a.get_text(strip=True)}' | Href: '{a.get('href')}'")
else:
    print("No <nav> element found!")

print("\n=== HEADER LINKS ===")
header = soup.find("header")
if header:
    for a in header.find_all("a"):
        print(f"Text: '{a.get_text(strip=True)}' | Href: '{a.get('href')}'")

print("\n=== ALL ANCHORS ON HOMEPAGE ===")
for a in soup.find_all("a"):
    t = a.get_text(strip=True)
    h = a.get("href")
    if t or h:
        print(f"Text: '{t}' | Href: '{h}'")
