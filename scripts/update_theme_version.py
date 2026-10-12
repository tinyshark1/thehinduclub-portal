import os
import re
import base64

root = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
theme_dir = os.path.join(root, 'theme', 'thehinduclub')

# 1. Read light & dark logos
with open(os.path.join(root, 'assets', 'logo.png'), 'rb') as f:
    b64_light = base64.b64encode(f.read()).decode('utf-8')

with open(os.path.join(root, 'assets', 'logo-dark.png'), 'rb') as f:
    b64_dark = base64.b64encode(f.read()).decode('utf-8')

print(f"Loaded b64_light ({len(b64_light)} chars) and b64_dark ({len(b64_dark)} chars)")

# 2. Update style.css
style_path = os.path.join(theme_dir, 'style.css')
with open(style_path, 'r', encoding='utf-8') as f:
    style_content = f.read()

style_content = re.sub(
    r'Theme Name:.*',
    'Theme Name: The Hindu Club V-1.0.2',
    style_content
)
style_content = re.sub(
    r'Version:.*',
    'Version: 1.0.2',
    style_content
)
with open(style_path, 'w', encoding='utf-8') as f:
    f.write(style_content)
print("Updated style.css to The Hindu Club V-1.0.2")

# 3. Update functions.php version
functions_path = os.path.join(theme_dir, 'functions.php')
with open(functions_path, 'r', encoding='utf-8') as f:
    func_content = f.read()

func_content = re.sub(r'@version\s+[\d\.]+', '@version 1.0.2', func_content)
func_content = re.sub(r"'1\.0\.\d+'", "'1.0.2'", func_content)
with open(functions_path, 'w', encoding='utf-8') as f:
    f.write(func_content)
print("Updated functions.php to 1.0.2")

# 4. Update header.php with dual logo
header_path = os.path.join(theme_dir, 'header.php')
with open(header_path, 'r', encoding='utf-8') as f:
    header_content = f.read()

header_content = re.sub(r'@version\s+[\d\.]+', '@version 1.0.2', header_content)

# Replace old single logo img
old_logo_pattern = r'<img\s+src="data:image/png;base64,[^"]+"\s+alt="theHINDU\.club"[^>]*>'
new_dual_logo = f'''<!-- Light Mode Logo: Red PDF Icon + Deep Black text on transparent background -->
          <img src="data:image/png;base64,{b64_light}" alt="theHINDU.club" class="h-8 sm:h-9 w-auto object-contain block dark:hidden">
          <!-- Dark Mode Logo: Red PDF Icon + Crisp Pure White text on transparent background -->
          <img src="data:image/png;base64,{b64_dark}" alt="theHINDU.club" class="h-8 sm:h-9 w-auto object-contain hidden dark:block">'''

if re.search(old_logo_pattern, header_content):
    header_content = re.sub(old_logo_pattern, new_dual_logo, header_content, count=1)
    print("Replaced single logo with adaptive dual light/dark logo in header.php")
else:
    print("Warning: could not find old logo in header.php")

with open(header_path, 'w', encoding='utf-8') as f:
    f.write(header_content)

# 5. Update footer.php
footer_path = os.path.join(theme_dir, 'footer.php')
with open(footer_path, 'r', encoding='utf-8') as f:
    footer_content = f.read()

footer_content = re.sub(r'@version\s+[\d\.]+', '@version 1.0.2', footer_content)

# Add dual logo to footer brand
old_footer_brand = r'<span class="font-cinzel text-xl font-bold text-white tracking-wide">THE HINDU CLUB</span>'
new_footer_brand = f'''<div class="flex items-center gap-2">
              <img src="data:image/png;base64,{b64_dark}" alt="theHINDU.club" class="h-7 w-auto object-contain">
            </div>'''

if old_footer_brand in footer_content:
    footer_content = footer_content.replace(old_footer_brand, new_footer_brand, 1)
    print("Replaced footer text brand with dark-friendly logo in footer.php")

with open(footer_path, 'w', encoding='utf-8') as f:
    f.write(footer_content)

# 6. Update single.php, page.php, index.php version docblock
for php_file in ['single.php', 'page.php', 'index.php']:
    p = os.path.join(theme_dir, php_file)
    if os.path.exists(p):
        with open(p, 'r', encoding='utf-8') as f:
            c = f.read()
        c = re.sub(r'@version\s+[\d\.]+', '@version 1.0.2', c)
        with open(p, 'w', encoding='utf-8') as f:
            f.write(c)

print("All theme files updated to The Hindu Club V-1.0.2 successfully.")
