import urllib.request
import re
import sys

sys.stdout.reconfigure(encoding='utf-8')

url = 'https://mediumturquoise-dog-510606.hostingersite.com/'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
with urllib.request.urlopen(req) as resp:
    html = resp.read().decode('utf-8', errors='ignore')

print("=== LIVE SITE INSPECTION ===")
print("Theme folder:", set(re.findall(r'wp-content/themes/([^/\'"]+)', html)))
print("deck-stream-all:", 'id="deck-stream-all"' in html)
print("deck-stream-upsc:", 'id="deck-stream-upsc"' in html)
print("deck-stream-ssc:", 'id="deck-stream-ssc"' in html)
print("deck-stream-banking:", 'id="deck-stream-banking"' in html)

pos = html.find('id="examTabs"')
if pos != -1:
    print("\n--- examTabs HTML ---")
    print(html[pos:pos+600])

pos2 = html.find('function switchExamMode')
if pos2 != -1:
    print("\n--- switchExamMode Script in Footer ---")
    print(html[pos2:pos2+1200])
