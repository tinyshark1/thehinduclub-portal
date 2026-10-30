import urllib.request
import re
import time
import sys

sys.stdout.reconfigure(encoding='utf-8')

# Download the fresh V-1.2.3 HTML
url = f'https://mediumturquoise-dog-510606.hostingersite.com/?bust={int(time.time())}'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0', 'Cache-Control': 'no-cache'})
with urllib.request.urlopen(req) as resp:
    html = resp.read().decode('utf-8', errors='ignore')

# Save to scratch/v123_page.html
with open('scratch/v123_page.html', 'w', encoding='utf-8') as f:
    f.write(html)

print("Saved scratch/v123_page.html (length: %d)" % len(html))
