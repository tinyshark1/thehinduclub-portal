import re
import subprocess
import sys

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

with open('theme/thehinduclub/footer.php', 'r', encoding='utf-8') as f:
    content = f.read()

m = re.search(r'<script>(.*?)</script>', content, re.DOTALL)
if m:
    js = m.group(1)
    clean_js = re.sub(r'<\?php.*?\?>', '"https://dummy.com"', js)
    with open('scratch/test_footer.js', 'w', encoding='utf-8') as out:
        out.write(clean_js)
    
    res = subprocess.run(['node', '--check', 'scratch/test_footer.js'], capture_output=True, text=True)
    if res.returncode == 0:
        print('SUCCESS: JavaScript in footer.php is valid syntax!')
    else:
        print('JS SYNTAX ERROR:')
        print(res.stderr)
