import os
import re

base_dirs = ['theme/thehinduclub', 'tools', 'plugins/thehinduclub-recruitment-radar']

home_url_regex = re.compile(r'home_url\(\s*[\'\"]([^\'\"]*)[\'\"]\s*\)')
all_hrefs = re.compile(r'href=["\']([^"\']+)["\']')

home_urls = {}
suspicious_links = {}

for bdir in base_dirs:
    for root, dirs, files in os.walk(bdir):
        for f in files:
            if f.endswith(('.php', '.html')):
                path = os.path.join(root, f)
                with open(path, 'r', encoding='utf-8', errors='ignore') as fp:
                    content = fp.read()
                    
                    for m in home_url_regex.findall(content):
                        home_urls.setdefault(m, []).append(path)
                    
                    for h in all_hrefs.findall(content):
                        if any(x in h for x in ['aspirant_command_deck', '.html', 'thehindu.club', 'http', '../']):
                            suspicious_links.setdefault(h, []).append(path)

print("=== HOME_URL SLUGS ===")
for slug, files in sorted(home_urls.items()):
    print(f"Slug: '{slug}' (Count: {len(files)})")

print("\n=== SUSPICIOUS / RELATIVE / EXTERNAL LINKS ===")
for href, files in sorted(suspicious_links.items()):
    print(f"\nHref: {href}")
    for file in files:
        print(f"  - {file}")
