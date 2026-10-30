import urllib.request
import re
import sys
from bs4 import BeautifulSoup

url = 'https://mediumturquoise-dog-510606.hostingersite.com/daily-current-affairs-15-october-2026-upsc-ssc-railways-banking-thehindu-club/?v=' + str(re.sub(r'\D', '', str(sys.float_info.max)[:6]))
req = urllib.request.Request(url, headers={
    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
    'Cache-Control': 'no-cache',
    'Pragma': 'no-cache'
})
resp = urllib.request.urlopen(req, timeout=10)
html = resp.read().decode('utf-8', errors='ignore')
soup = BeautifulSoup(html, 'html.parser')

entry = soup.find(class_='entry-content') or soup.find('article')
print("Total <aside> in article:", len(entry.find_all('aside')))
for aside in entry.find_all('aside'):
    print("ASIDE:", aside.get('class'))

print("Total testbook banners:", len(entry.find_all('div', class_=re.compile(r'thc-testbook'))))
for div in entry.find_all('div', class_=re.compile(r'thc-testbook')):
    print("DIV classes:", div.get('class'))
    # Print the logo img tag
    for img in div.find_all('img'):
        print("  Img:", img.get('alt'), "src length:", len(img.get('src', '')))

# Check if old polygon SVG exists
svgs = entry.find_all('svg')
print("Total SVGs in article:", len(svgs))
for svg in svgs:
    print("  SVG:", svg.get('class'), str(svg)[:100])
