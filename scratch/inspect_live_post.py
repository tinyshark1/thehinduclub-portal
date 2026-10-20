import urllib.request
import re
import sys
from bs4 import BeautifulSoup

url = 'https://mediumturquoise-dog-510606.hostingersite.com/daily-current-affairs-15-october-2026-upsc-ssc-railways-banking-thehindu-club/?nocache=' + str(re.sub(r'\D', '', str(sys.float_info.max)[:6]))
req = urllib.request.Request(url, headers={
    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
    'Cache-Control': 'no-cache',
    'Pragma': 'no-cache'
})
try:
    resp = urllib.request.urlopen(req, timeout=10)
    html = resp.read().decode('utf-8', errors='ignore')
    soup = BeautifulSoup(html, 'html.parser')
    
    print("URL REQUESTED:", url)
    print("HEADERS:")
    for k, v in resp.headers.items():
        if any(w in k.lower() for w in ['cache', 'litespeed', 'server']):
            print(f"  {k}: {v}")

    # Check for Testbook logo or banner
    entry = soup.find(class_='entry-content') or soup.find('article')
    if entry:
        for aside in entry.find_all('aside'):
            print("\nFound <aside> in article:")
            print(str(aside)[:1200])
        for div in entry.find_all('div', class_=re.compile(r'thc-testbook|testbook')):
            print("\nFound testbook div:")
            print(str(div)[:600])
        # Check all img tags in entry
        for img in entry.find_all('img'):
            print("IMG tag in article:", img.get('src')[:80] if img.get('src') else 'no src', img.get('alt'))

    # Check footer script or wp_footer
    scripts = soup.find_all('script')
    has_copy_script = any('thcCopyCode' in (s.string or '') for s in scripts)
    print("\nHas thcCopyCode script in footer?:", has_copy_script)

except Exception as e:
    print('Error:', e)
