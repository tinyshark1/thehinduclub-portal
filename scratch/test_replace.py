import urllib.request
import re

url = 'https://mediumturquoise-dog-510606.hostingersite.com/daily-current-affairs-15-october-2026-upsc-ssc-railways-banking-thehindu-club/?nocache=1'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
html = urllib.request.urlopen(req).read().decode('utf-8', errors='ignore')

clean_replacement = "DATA_CLEAN_URI"
pattern = r'data:image/png;base64,[A-Za-z0-9+/=\s]+?wszcpIAAAAGSURBVAMAMSayWp94uigAAAAASUVORK5CYII='
new_html, count = re.subn(pattern, clean_replacement, html)
print('Regex sub count:', count)
assert count == 1, "Failed to match broken URI!"
print("SUCCESS: Broken URI matched and replaced!")
