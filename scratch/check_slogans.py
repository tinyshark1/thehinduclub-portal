import urllib.request
from bs4 import BeautifulSoup

urls = [
    'https://mediumturquoise-dog-510606.hostingersite.com/',
    'https://mediumturquoise-dog-510606.hostingersite.com/?nocache=1',
    'https://mediumturquoise-dog-510606.hostingersite.com/photo-resizer/?nocache=1',
    'https://mediumturquoise-dog-510606.hostingersite.com/typing-test/?nocache=1',
    'https://mediumturquoise-dog-510606.hostingersite.com/age-calculator/?nocache=1',
]

for u in urls:
    req = urllib.request.Request(u, headers={'User-Agent': 'Mozilla/5.0', 'Cache-Control': 'no-cache', 'Pragma': 'no-cache'})
    resp = urllib.request.urlopen(req, timeout=10)
    html = resp.read().decode('utf-8', errors='ignore')
    soup = BeautifulSoup(html, 'html.parser')
    brand = soup.find(id='headerBrandBlock') or soup.find(class_='header-brand-block')
    slogan = brand.find(class_='brand-slogan') or (brand.find('p') if brand else None)
    
    print(f"URL: {u}")
    print(f"  Cache headers: {resp.headers.get('x-litespeed-cache')} | {resp.headers.get('x-hcdn-cache-status')}")
    if slogan:
        print(f"  Brand Slogan: {repr(slogan.get_text(strip=True))}")
    else:
        print(f"  Brand Block Text: {repr(brand.get_text(strip=True) if brand else 'None')}")
