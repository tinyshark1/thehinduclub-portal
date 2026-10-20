import urllib.request
from bs4 import BeautifulSoup

urls = [
    'https://mediumturquoise-dog-510606.hostingersite.com/?v=111',
    'https://mediumturquoise-dog-510606.hostingersite.com/photo-resizer/?v=111',
    'https://mediumturquoise-dog-510606.hostingersite.com/typing-test/?v=111',
    'https://mediumturquoise-dog-510606.hostingersite.com/descriptive-typing/?v=111',
    'https://mediumturquoise-dog-510606.hostingersite.com/age-calculator/?v=111',
    'https://mediumturquoise-dog-510606.hostingersite.com/upsc-exams/?v=111',
    'https://mediumturquoise-dog-510606.hostingersite.com/about/?v=111',
]

for u in urls:
    req = urllib.request.Request(u, headers={'User-Agent': 'Mozilla/5.0'})
    try:
        html = urllib.request.urlopen(req, timeout=10).read().decode('utf-8', errors='ignore')
        soup = BeautifulSoup(html, 'html.parser')
        brand = soup.find(id='headerBrandBlock') or soup.find(class_='header-brand-block')
        slogan = brand.find(class_='brand-slogan') if brand else None
        slogan_text = slogan.get_text(strip=True) if slogan else (brand.get_text(strip=True) if brand else 'NO BRAND')
        clean_url = u.split('?')[0]
        print(f"{clean_url:60} --> {slogan_text}")
    except Exception as e:
        clean_url = u.split('?')[0]
        print(f"{clean_url:60} --> ERROR: {e}")
