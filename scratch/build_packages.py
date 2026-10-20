import os
import zipfile
import shutil
import re

source_dir = r"c:\Users\Raj K Verma\Documents\A I 2026\Antigravity IDE\Websitess\The Hindu Club\theme\thehinduclub"
dest_dir = r"c:\Users\Raj K Verma\Documents\A I 2026\Antigravity IDE\Websitess\The Hindu Club"

# Auto-detect version from style.css header
theme_version = "1.1.5"
style_css_path = os.path.join(source_dir, "style.css")
if os.path.exists(style_css_path):
    with open(style_css_path, "r", encoding="utf-8", errors="ignore") as f:
        content = f.read(2048)
        m = re.search(r"Version:\s*([0-9\.]+)", content)
        if m:
            theme_version = m.group(1).strip()

print(f"Building packages for Theme Version: {theme_version}")

root_zip = os.path.join(dest_dir, f"TheHinduClub_Root_V-{theme_version}.zip")
sub_zip = os.path.join(dest_dir, f"TheHinduClub_V-{theme_version}.zip")
fallback_zip = os.path.join(dest_dir, "thehinduclub-wordpress-theme.zip")

downloads_dir = r"C:\Users\Raj K Verma\Downloads"
dl_sub_zip = os.path.join(downloads_dir, f"TheHinduClub_V-{theme_version}.zip")
dl_root_zip = os.path.join(downloads_dir, f"TheHinduClub_Root_V-{theme_version}.zip")
dl_fallback_zip = os.path.join(downloads_dir, "thehinduclub-wordpress-theme.zip")

plugin_dir = os.path.join(dest_dir, "plugins", "thehinduclub-recruitment-radar")
plugin_zip = os.path.join(dest_dir, "TheHinduClub_Radar_Plugin.zip")
plugin_v_zip = os.path.join(dest_dir, "TheHinduClub_Radar_Plugin_V-1.1.1.zip")
dl_plugin_zip = os.path.join(downloads_dir, "TheHinduClub_Radar_Plugin.zip")
dl_plugin_v_zip = os.path.join(downloads_dir, "TheHinduClub_Radar_Plugin_V-1.1.1.zip")

def add_file_with_posix(zipf, file_path, arcname):
    with open(file_path, "rb") as f:
        data = f.read()
    zinfo = zipfile.ZipInfo(arcname)
    zinfo.external_attr = 0o100644 << 16
    zinfo.create_system = 3  # UNIX
    zipf.writestr(zinfo, data, compress_type=zipfile.ZIP_DEFLATED)

def add_dir_with_posix(zipf, arcname):
    if not arcname.endswith('/'):
        arcname += '/'
    zinfo = zipfile.ZipInfo(arcname)
    zinfo.external_attr = 0o40755 << 16
    zinfo.create_system = 3  # UNIX
    zipf.writestr(zinfo, b'')

# 1. Root zip (style.css at root of zip)
with zipfile.ZipFile(root_zip, "w") as zf:
    for root, dirs, files in os.walk(source_dir):
        rel_dir = os.path.relpath(root, source_dir)
        if rel_dir != ".":
            add_dir_with_posix(zf, rel_dir.replace("\\", "/"))
        for file in files:
            full_path = os.path.join(root, file)
            arcname = os.path.relpath(full_path, source_dir).replace("\\", "/")
            add_file_with_posix(zf, full_path, arcname)

# 2. Subfolder zip (thehinduclub/style.css)
with zipfile.ZipFile(sub_zip, "w") as zf:
    add_dir_with_posix(zf, "thehinduclub")
    for root, dirs, files in os.walk(source_dir):
        rel_dir = os.path.relpath(root, source_dir)
        if rel_dir != ".":
            add_dir_with_posix(zf, "thehinduclub/" + rel_dir.replace("\\", "/"))
        for file in files:
            full_path = os.path.join(root, file)
            arcname = "thehinduclub/" + os.path.relpath(full_path, source_dir).replace("\\", "/")
            add_file_with_posix(zf, full_path, arcname)

# 3. Default fallback theme zip
shutil.copyfile(sub_zip, fallback_zip)

# 4. Plugin zip (thehinduclub-recruitment-radar)
if os.path.exists(plugin_dir):
    with zipfile.ZipFile(plugin_zip, "w") as zf:
        add_dir_with_posix(zf, "thehinduclub-recruitment-radar")
        for root, dirs, files in os.walk(plugin_dir):
            rel_dir = os.path.relpath(root, plugin_dir)
            if rel_dir != ".":
                add_dir_with_posix(zf, "thehinduclub-recruitment-radar/" + rel_dir.replace("\\", "/"))
            for file in files:
                full_path = os.path.join(root, file)
                arcname = "thehinduclub-recruitment-radar/" + os.path.relpath(full_path, plugin_dir).replace("\\", "/")
                add_file_with_posix(zf, full_path, arcname)

    shutil.copyfile(plugin_zip, plugin_v_zip)

# 4b. Plugin zip (thehinduclub-testbook-promoter)
testbook_plugin_dir = os.path.join(dest_dir, "plugins", "thehinduclub-testbook-promoter")
testbook_plugin_zip = os.path.join(dest_dir, "TheHinduClub_Testbook_Promoter.zip")
dl_testbook_plugin_zip = os.path.join(downloads_dir, "TheHinduClub_Testbook_Promoter.zip")

if os.path.exists(testbook_plugin_dir):
    with zipfile.ZipFile(testbook_plugin_zip, "w") as zf:
        add_dir_with_posix(zf, "thehinduclub-testbook-promoter")
        for root, dirs, files in os.walk(testbook_plugin_dir):
            rel_dir = os.path.relpath(root, testbook_plugin_dir)
            if rel_dir != ".":
                add_dir_with_posix(zf, "thehinduclub-testbook-promoter/" + rel_dir.replace("\\", "/"))
            for file in files:
                full_path = os.path.join(root, file)
                arcname = "thehinduclub-testbook-promoter/" + os.path.relpath(full_path, testbook_plugin_dir).replace("\\", "/")
                add_file_with_posix(zf, full_path, arcname)

# 5. Copy release packages to user Downloads folder
if os.path.exists(downloads_dir):
    shutil.copyfile(sub_zip, dl_sub_zip)
    shutil.copyfile(root_zip, dl_root_zip)
    shutil.copyfile(fallback_zip, dl_fallback_zip)
    if os.path.exists(plugin_zip):
        shutil.copyfile(plugin_zip, dl_plugin_zip)
        shutil.copyfile(plugin_v_zip, dl_plugin_v_zip)
    if os.path.exists(testbook_plugin_zip):
        shutil.copyfile(testbook_plugin_zip, dl_testbook_plugin_zip)
    print("\nCopied latest V-1.1.3 theme & plugin packages to Downloads directory:", downloads_dir)

print("\nAll Packages built successfully!")
print("1. Root theme zip:", root_zip, f"({os.path.getsize(root_zip)} bytes)")
print("2. Nested theme zip:", sub_zip, f"({os.path.getsize(sub_zip)} bytes)")
print("3. Fallback theme zip:", fallback_zip, f"({os.path.getsize(fallback_zip)} bytes)")
if os.path.exists(plugin_zip):
    print("4. Plugin zip (Radar):", plugin_zip, f"({os.path.getsize(plugin_zip)} bytes)")
if os.path.exists(testbook_plugin_zip):
    print("5. Plugin zip (Testbook):", testbook_plugin_zip, f"({os.path.getsize(testbook_plugin_zip)} bytes)")

