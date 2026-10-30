import sys
sys.stdout.reconfigure(encoding='utf-8')
import requests
from bs4 import BeautifulSoup

url = "https://mediumturquoise-dog-510606.hostingersite.com"
r = requests.get(url, timeout=15)
soup = BeautifulSoup(r.text, 'html.parser')

print("=== Check elements on live homepage ===")
print("examTabs:", soup.find(id='examTabs') is not None)
print("tab-all:", soup.find(id='tab-all') is not None)
print("tab-upsc:", soup.find(id='tab-upsc') is not None)
print("tab-ssc:", soup.find(id='tab-ssc') is not None)
print("tab-banking:", soup.find(id='tab-banking') is not None)
print("streamFeedbackBanner:", soup.find(id='streamFeedbackBanner') is not None)
print("radar-row count:", len(soup.find_all(class_='radar-row')))
print("rcat-btn count:", len(soup.find_all(class_='rcat-btn')))
print("card-tool-interactive count:", len(soup.find_all(class_='card-tool-interactive')))
