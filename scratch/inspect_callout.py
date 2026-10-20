import urllib.request
import sys
from bs4 import BeautifulSoup

url = 'https://mediumturquoise-dog-510606.hostingersite.com/daily-current-affairs-15-october-2026-upsc-ssc-railways-banking-thehindu-club/'
r = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
h = urllib.request.urlopen(r).read().decode('utf-8', errors='ignore')
soup = BeautifulSoup(h, 'html.parser')

entry = soup.find(class_='entry-content') or soup.find('article')
for tag in entry.find_all(True):
    txt = tag.get_text()
    if 'Compiled by TheHindu.Club' in txt:
        print(f"Tag: <{tag.name} class='{tag.get('class')}' style='{tag.get('style')}'>")
        print(str(tag)[:500])
        print("===")
        break
