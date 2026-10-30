import urllib.request
from bs4 import BeautifulSoup
import re

urls = {
    'home': 'https://mediumturquoise-dog-510606.hostingersite.com/',
    'typing': 'https://mediumturquoise-dog-510606.hostingersite.com/typing-test/',
    'resizer': 'https://mediumturquoise-dog-510606.hostingersite.com/photo-resizer/',
    'age': 'https://mediumturquoise-dog-510606.hostingersite.com/age-calculator/',
}

for name, url in urls.items():
    req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
    try:
        html = urllib.request.urlopen(req, timeout=10).read().decode('utf-8', errors='ignore')
        soup = BeautifulSoup(html, 'html.parser')
        
        # Check headerBrandBlock
        brand = soup.find(id='headerBrandBlock') or soup.find(class_='header-brand-block')
        
        print(f"=== {name.upper()} ({url}) ===")
        if brand:
            print("Brand block outer HTML:")
            print(str(brand)[:400])
        else:
            print("No brand block found. Searching for 'Headlines' or 'Rank':")
            for t in soup.find_all(string=re.compile(r'Headlines|Rank Higher', re.I)):
                parent = t.parent
                print(f"  Parent <{parent.name} class='{parent.get('class')}'>: {t.strip()}")
                
        # Check if page is using LiteSpeed cache header
        resp = urllib.request.urlopen(req)
        cache_headers = {k: v for k, v in resp.headers.items() if 'cache' in k.lower() or 'litespeed' in k.lower()}
        print("Cache headers:", cache_headers)
        print()
    except Exception as e:
        print(f"Error fetching {url}: {e}")
