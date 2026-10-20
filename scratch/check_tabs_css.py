import sys
sys.stdout.reconfigure(encoding='utf-8')
import requests
import re

url = "https://mediumturquoise-dog-510606.hostingersite.com"
r = requests.get(url, timeout=15)
text = r.text

# Find all occurrences of examTabs or tab-btn-pill in inline styles or linked css
inline_styles = re.findall(r'<style[^>]*>(.*?)</style>', text, re.DOTALL)
print("=== Inline Styles Matches ===")
for s in inline_styles:
    if 'examTabs' in s or 'tab-btn-pill' in s or 'tab-upsc' in s:
        print(s[:500])

# Also check linked CSS files
css_urls = re.findall(r'href=["\']([^"\']+\.css[^"\']*)["\']', text)
for c in css_urls:
    full_url = c if c.startswith('http') else url + c
    cr = requests.get(full_url, timeout=10)
    for line in cr.text.splitlines():
        if any(k in line for k in ['tab-btn-pill', 'examTabs', '#tab-']):
            print(f"{c}: {line}")
