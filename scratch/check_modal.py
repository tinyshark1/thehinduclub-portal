import urllib.request
from bs4 import BeautifulSoup

url = 'https://mediumturquoise-dog-510606.hostingersite.com/daily-current-affairs-15-october-2026-upsc-ssc-railways-banking-thehindu-club/?nocache=1'
html = urllib.request.urlopen(url).read().decode('utf-8', errors='ignore')
soup = BeautifulSoup(html, 'html.parser')

modal = soup.find(id='authModal')
if modal:
    header = modal.find(class_='text-center')
    print("Modal header HTML:")
    print(header)
else:
    print("Modal not found")
