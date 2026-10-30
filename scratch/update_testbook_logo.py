import re

b64 = open('scratch/clean_testbook_b64.txt', 'r', encoding='utf-8').read().strip()

# 1. Update functions.php
fn_file = 'theme/thehinduclub/functions.php'
code = open(fn_file, 'r', encoding='utf-8').read()

pattern = r"function thehinduclub_testbook_logo_data_uri\(\) \{.*?\n\}"
replacement = f"""function thehinduclub_testbook_logo_data_uri() {{
    $local_path = get_template_directory() . '/assets/img/testbook-pass-logo.png';
    if (file_exists($local_path)) {{
        return get_template_directory_uri() . '/assets/img/testbook-pass-logo.png';
    }}
    return 'data:image/png;base64,{b64}';
}}"""

new_code, count = re.subn(pattern, replacement, code, flags=re.DOTALL)
if count > 0:
    open(fn_file, 'w', encoding='utf-8').write(new_code)
    print("functions.php updated successfully!")
else:
    print("Warning: Pattern not found in functions.php")

# 2. Update plugin
plg_file = 'plugins/thehinduclub-testbook-promoter/thehinduclub-testbook-promoter.php'
if open(plg_file, 'r', encoding='utf-8'):
    plg_code = open(plg_file, 'r', encoding='utf-8').read()
    plg_pattern = r"const LOGO_DATA_URI = 'data:image/png;base64,[^']+';"
    plg_replacement = f"const LOGO_DATA_URI = 'data:image/png;base64,{b64}';"
    new_plg_code, plg_count = re.subn(plg_pattern, plg_replacement, plg_code)
    if plg_count > 0:
        open(plg_file, 'w', encoding='utf-8').write(new_plg_code)
        print("thehinduclub-testbook-promoter.php updated successfully!")
    else:
        print("Warning: Pattern not found in thehinduclub-testbook-promoter.php")
