import sys
sys.stdout.reconfigure(encoding='utf-8')
import requests

url = "https://mediumturquoise-dog-510606.hostingersite.com"
r = requests.get(url, timeout=15)
text = r.text

for i, l in enumerate(text.splitlines(), 1):
    if 'tab-all' in l or 'tab-upsc' in l or 'tab-btn-pill' in l or 'switchExamMode' in l:
        print(f"{i}: {l.strip()[:150]}")
