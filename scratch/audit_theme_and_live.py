import os
import sys
import glob
import re
import zipfile
import urllib.request
from bs4 import BeautifulSoup

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

print("=====================================================================")
print("             THE HINDU CLUB — FULL SYSTEM & LIVE AUDIT               ")
print("=====================================================================")

# -------------------------------------------------------------------
# 1. LOCAL THEME CODE CHECK
# -------------------------------------------------------------------
print("\n[STEP 1] Auditing Local Theme Files (theme/thehinduclub)...")
theme_dir = r"theme\thehinduclub"
php_files = glob.glob(os.path.join(theme_dir, "*.php"))
print(f"Total PHP files found: {len(php_files)}")

theme_errors = []
for pf in php_files:
    fname = os.path.basename(pf)
    with open(pf, "r", encoding="utf-8", errors="ignore") as f:
        code = f.read()

    # Verify no older slogans
    old_matches = re.findall(r"(From Daily Headlines|From Newspaper to Officer|अख़बार से अफ़सर|Democratizing Civil Services & Competitive Exam Intelligence Across India • From)", code, re.I)
    if old_matches:
        theme_errors.append(f"{fname}: contains outdated slogan: {set(old_matches)}")

# Check style.css version
style_path = os.path.join(theme_dir, "style.css")
with open(style_path, "r", encoding="utf-8") as f:
    style_content = f.read()

v_match = re.search(r"Version:\s*([0-9\.]+)", style_content)
version = v_match.group(1) if v_match else "UNKNOWN"
print(f"Theme version in style.css: {version}")
if version != "1.1.1":
    theme_errors.append(f"style.css version is {version}, expected 1.1.1")

# Check flex layout in style.css
if "#headerBrandBlock" not in style_content or "flex-direction: column" not in style_content:
    theme_errors.append("style.css is missing column flex styling for #headerBrandBlock")

if not theme_errors:
    print("[PASS] Local theme files are 100% clean and correct (Version 1.1.1).")
else:
    print(f"[FAIL] Local theme issues: {theme_errors}")

# -------------------------------------------------------------------
# 2. STANDALONE TOOLS IN tools/
# -------------------------------------------------------------------
print("\n[STEP 2] Auditing Standalone Tools in tools/...")
tools_dir = "tools"
tool_files = glob.glob(os.path.join(tools_dir, "*.html"))
tool_errors = []
for tf in tool_files:
    fname = os.path.basename(tf)
    with open(tf, "r", encoding="utf-8", errors="ignore") as f:
        html = f.read()
    if "Read Smart. Rank Higher." not in html:
        tool_errors.append(f"{fname}: missing 'Read Smart. Rank Higher.'")
    if "From Daily Headlines" in html or "From Newspaper to Officer" in html:
        tool_errors.append(f"{fname}: contains legacy slogan")

if not tool_errors:
    print(f"[PASS] All {len(tool_files)} standalone tools have the correct universal slogan.")
else:
    print(f"[FAIL] Tool errors: {tool_errors}")

# -------------------------------------------------------------------
# 3. VERIFY BUILT ZIP PACKAGES IN DOWNLOADS
# -------------------------------------------------------------------
print("\n[STEP 3] Auditing Release Packages in Downloads...")
downloads_zip = r"C:\Users\Raj K Verma\Downloads\TheHinduClub_V-1.1.1.zip"
if not os.path.exists(downloads_zip):
    print(f"[FAIL] Archive not found at {downloads_zip}")
else:
    zip_size = os.path.getsize(downloads_zip)
    print(f"[INFO] Archive found: {downloads_zip} ({zip_size} bytes)")
    with zipfile.ZipFile(downloads_zip, "r") as zf:
        namelist = zf.namelist()
        has_style = any("style.css" in n for n in namelist)
        has_functions = any("functions.php" in n for n in namelist)
        has_header = any("header.php" in n for n in namelist)
        print(f"  Files inside zip: {len(namelist)}")
        print(f"  Contains style.css: {has_style}, functions.php: {has_functions}, header.php: {has_header}")
        
        # Read header.php directly from zip
        header_name = [n for n in namelist if n.endswith("header.php")][0]
        header_in_zip = zf.read(header_name).decode("utf-8", errors="ignore")
        if "Read Smart. Rank Higher." in header_in_zip and "From Daily Headlines" not in header_in_zip:
            print("  [PASS] header.php inside ZIP has 'Read Smart. Rank Higher.' verified.")
        else:
            print("  [FAIL] header.php inside ZIP has incorrect slogan!")

# -------------------------------------------------------------------
# 4. LIVE SERVER AUDIT (https://mediumturquoise-dog-510606.hostingersite.com)
# -------------------------------------------------------------------
print("\n[STEP 4] Auditing Live Hostinger Staging Site...")
live_urls = [
    ("Homepage", "https://mediumturquoise-dog-510606.hostingersite.com/"),
    ("Photo Resizer", "https://mediumturquoise-dog-510606.hostingersite.com/photo-resizer/"),
    ("Typing Test", "https://mediumturquoise-dog-510606.hostingersite.com/typing-test/"),
    ("Descriptive Typing", "https://mediumturquoise-dog-510606.hostingersite.com/descriptive-typing/"),
    ("Age Calculator", "https://mediumturquoise-dog-510606.hostingersite.com/age-calculator/"),
    ("UPSC Exams Hub", "https://mediumturquoise-dog-510606.hostingersite.com/upsc-exams/"),
    ("About", "https://mediumturquoise-dog-510606.hostingersite.com/about/"),
]

for label, url in live_urls:
    try:
        # First check with cache-busting v=111 to see WordPress PHP source
        req_fresh = urllib.request.Request(f"{url}?v=111", headers={"User-Agent": "Mozilla/5.0 THC-Auditor/1.0"})
        resp_fresh = urllib.request.urlopen(req_fresh, timeout=8)
        html_fresh = resp_fresh.read().decode("utf-8", errors="ignore")
        soup_fresh = BeautifulSoup(html_fresh, "html.parser")
        brand_fresh = soup_fresh.find(id="headerBrandBlock") or soup_fresh.find(class_="header-brand-block")
        slogan_fresh = brand_fresh.find(class_="brand-slogan") if brand_fresh else None
        slogan_fresh_txt = slogan_fresh.get_text(strip=True) if slogan_fresh else (brand_fresh.get_text(strip=True) if brand_fresh else "NONE")

        # Second check standard URL (what a regular visitor sees through CDN)
        req_std = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 THC-Auditor/1.0"})
        resp_std = urllib.request.urlopen(req_std, timeout=8)
        html_std = resp_std.read().decode("utf-8", errors="ignore")
        soup_std = BeautifulSoup(html_std, "html.parser")
        brand_std = soup_std.find(id="headerBrandBlock") or soup_std.find(class_="header-brand-block")
        slogan_std = brand_std.find(class_="brand-slogan") if brand_std else None
        slogan_std_txt = slogan_std.get_text(strip=True) if slogan_std else (brand_std.get_text(strip=True) if brand_std else "NONE")

        cdn_hit = resp_std.headers.get("x-hcdn-cache-status", "NONE")
        ls_hit = resp_std.headers.get("x-litespeed-cache", "NONE")

        print(f"-> {label:18} | Fresh WP Engine: '{slogan_fresh_txt}' | Public CDN: '{slogan_std_txt}' [CDN: {cdn_hit}, LS: {ls_hit}]")
    except Exception as e:
        print(f"-> {label:18} | ERROR: {e}")

print("\n=====================================================================")
print("                         AUDIT COMPLETE                              ")
print("=====================================================================")
