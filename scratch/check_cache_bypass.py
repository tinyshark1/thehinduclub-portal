import urllib.request
import re
import time
import sys

sys.stdout.reconfigure(encoding='utf-8')

url = f'https://mediumturquoise-dog-510606.hostingersite.com/?bust={int(time.time())}'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0', 'Cache-Control': 'no-cache', 'Pragma': 'no-cache'})
with urllib.request.urlopen(req) as resp:
    html = resp.read().decode('utf-8', errors='ignore')
    print("x-litespeed-cache:", resp.headers.get('x-litespeed-cache'))
    print("x-hcdn-cache-status:", resp.headers.get('x-hcdn-cache-status'))

themes = set(re.findall(r'wp-content/themes/([^/\'"]+)', html))
print("Themes referenced:", themes)
print("deck-stream-all:", 'id="deck-stream-all"' in html)
print("deck-stream-ssc:", 'id="deck-stream-ssc"' in html)
print("deck-stream-upsc:", 'id="deck-stream-upsc"' in html)
