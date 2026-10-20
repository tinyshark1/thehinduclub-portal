import urllib.request
import re

url = 'https://mediumturquoise-dog-510606.hostingersite.com/'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
with urllib.request.urlopen(req) as resp:
    html = resp.read().decode('utf-8', errors='ignore')

# Match <script> tags that are not ld+json
matches = re.finditer(r'<script(\b[^>]*)>(.*?)</script>', html, re.DOTALL)

with open('scratch/extracted_scripts.js', 'w', encoding='utf-8') as f:
    for i, m in enumerate(matches):
        attrs = m.group(1)
        code = m.group(2)
        if 'application/ld+json' in attrs or 'application/json' in attrs:
            continue
        f.write(f"\n// ===== SCRIPT BLOCK {i} (attrs: {attrs}) =====\n")
        f.write(code)
print("Saved executable scripts to scratch/extracted_scripts.js")
