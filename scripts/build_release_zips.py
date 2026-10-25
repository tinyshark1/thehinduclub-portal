#!/usr/bin/env python3
"""
build_release_zips.py - Theme & Plugin Packaging Engine for The Hindu Club

Builds production-ready, clean WordPress theme and plugin zip archives from main:
1. Standard WordPress theme zip (inside 'thehinduclub/' directory)
2. Root-level theme zip (inside zip root for direct extraction)
3. Plugin zips for recruitment-radar and testbook-promoter

Usage:
    python scripts/build_release_zips.py [--output-dir dist]
"""

import argparse
import hashlib
import os
import re
import sys
import zipfile
from pathlib import Path

EXCLUDED_NAMES = {
    ".git",
    ".gitignore",
    ".DS_Store",
    "Thumbs.db",
    "__pycache__",
    ".pytest_cache",
}

EXCLUDED_EXTS = {
    ".pyc",
    ".tmp",
    ".bak",
    ".swp",
}


def should_exclude(rel_path: Path) -> bool:
    for part in rel_path.parts:
        if part in EXCLUDED_NAMES or part.startswith("."):
            return True
    if rel_path.suffix in EXCLUDED_EXTS:
        return True
    return False


def get_theme_version(theme_dir: Path) -> str:
    style_css = theme_dir / "style.css"
    if not style_css.exists():
        raise FileNotFoundError(f"style.css not found at {style_css}")
    content = style_css.read_text(encoding="utf-8")
    match = re.search(r"^Version:\s*([0-9a-zA-Z.-]+)", content, re.MULTILINE)
    if not match:
        raise ValueError("Could not extract Version from style.css")
    return match.group(1).strip()


def get_plugin_version(plugin_file: Path) -> str:
    if not plugin_file.exists():
        raise FileNotFoundError(f"Plugin main file not found at {plugin_file}")
    content = plugin_file.read_text(encoding="utf-8")
    match = re.search(r"^\s*\*\s*Version:\s*([0-9a-zA-Z.-]+)", content, re.MULTILINE)
    if not match:
        return "1.0.0"
    return match.group(1).strip()


def compute_sha256(filepath: Path) -> str:
    sha = hashlib.sha256()
    with open(filepath, "rb") as f:
        for chunk in iter(lambda: f.read(65536), b""):
            sha.update(chunk)
    return sha.hexdigest()


def create_zip(source_dir: Path, target_zip: Path, archive_prefix: str = "") -> int:
    target_zip.parent.mkdir(parents=True, exist_ok=True)
    file_count = 0
    with zipfile.ZipFile(target_zip, "w", zipfile.ZIP_DEFLATED) as zf:
        for root, dirs, files in os.walk(source_dir):
            for file in sorted(files):
                full_path = Path(root) / file
                rel_path = full_path.relative_to(source_dir)
                if should_exclude(rel_path):
                    continue
                if archive_prefix:
                    arcname = str(Path(archive_prefix) / rel_path).replace("\\", "/")
                else:
                    arcname = str(rel_path).replace("\\", "/")
                zf.write(full_path, arcname)
                file_count += 1
    return file_count


def build_all(repo_root: Path, output_dir: Path) -> list:
    theme_dir = repo_root / "theme" / "thehinduclub"
    plugins_dir = repo_root / "plugins"
    radar_dir = plugins_dir / "thehinduclub-recruitment-radar"
    promoter_dir = plugins_dir / "thehinduclub-testbook-promoter"

    if not theme_dir.exists():
        raise FileNotFoundError(f"Theme directory missing: {theme_dir}")

    theme_version = get_theme_version(theme_dir)
    radar_version = get_plugin_version(radar_dir / "thehinduclub-recruitment-radar.php")
    promoter_version = get_plugin_version(promoter_dir / "thehinduclub-testbook-promoter.php")

    output_dir.mkdir(parents=True, exist_ok=True)
    built_files = []

    # 1. Standard WordPress Theme Zip (thehinduclub/...)
    std_theme_zip = output_dir / "thehinduclub.zip"
    count = create_zip(theme_dir, std_theme_zip, archive_prefix="thehinduclub")
    built_files.append({
        "type": "theme",
        "format": "standard",
        "name": std_theme_zip.name,
        "path": std_theme_zip,
        "version": theme_version,
        "file_count": count,
        "size_bytes": std_theme_zip.stat().st_size,
        "sha256": compute_sha256(std_theme_zip),
    })

    # 2. Versioned Theme Zip (TheHinduClub_V-2.3.0.zip)
    ver_theme_zip = output_dir / f"TheHinduClub_V-{theme_version}.zip"
    count = create_zip(theme_dir, ver_theme_zip, archive_prefix="thehinduclub")
    built_files.append({
        "type": "theme",
        "format": "standard_versioned",
        "name": ver_theme_zip.name,
        "path": ver_theme_zip,
        "version": theme_version,
        "file_count": count,
        "size_bytes": ver_theme_zip.stat().st_size,
        "sha256": compute_sha256(ver_theme_zip),
    })

    # 3. Root-Format Theme Zip (TheHinduClub_Root_V-2.3.0.zip)
    root_theme_zip = output_dir / f"TheHinduClub_Root_V-{theme_version}.zip"
    count = create_zip(theme_dir, root_theme_zip, archive_prefix="")
    built_files.append({
        "type": "theme",
        "format": "root_dropin",
        "name": root_theme_zip.name,
        "path": root_theme_zip,
        "version": theme_version,
        "file_count": count,
        "size_bytes": root_theme_zip.stat().st_size,
        "sha256": compute_sha256(root_theme_zip),
    })

    # 4. Recruitment Radar Plugin Zip
    if radar_dir.exists():
        radar_zip = output_dir / f"thehinduclub-recruitment-radar.zip"
        count = create_zip(radar_dir, radar_zip, archive_prefix="thehinduclub-recruitment-radar")
        built_files.append({
            "type": "plugin",
            "format": "standard",
            "name": radar_zip.name,
            "path": radar_zip,
            "version": radar_version,
            "file_count": count,
            "size_bytes": radar_zip.stat().st_size,
            "sha256": compute_sha256(radar_zip),
        })

        ver_radar_zip = output_dir / f"TheHinduClub_Radar_Plugin_V-{radar_version}.zip"
        count = create_zip(radar_dir, ver_radar_zip, archive_prefix="thehinduclub-recruitment-radar")
        built_files.append({
            "type": "plugin",
            "format": "standard_versioned",
            "name": ver_radar_zip.name,
            "path": ver_radar_zip,
            "version": radar_version,
            "file_count": count,
            "size_bytes": ver_radar_zip.stat().st_size,
            "sha256": compute_sha256(ver_radar_zip),
        })

    # 5. Testbook Promoter Plugin Zip
    if promoter_dir.exists():
        promo_zip = output_dir / f"thehinduclub-testbook-promoter.zip"
        count = create_zip(promoter_dir, promo_zip, archive_prefix="thehinduclub-testbook-promoter")
        built_files.append({
            "type": "plugin",
            "format": "standard",
            "name": promo_zip.name,
            "path": promo_zip,
            "version": promoter_version,
            "file_count": count,
            "size_bytes": promo_zip.stat().st_size,
            "sha256": compute_sha256(promo_zip),
        })

        ver_promo_zip = output_dir / f"TheHinduClub_Testbook_Promoter_V-{promoter_version}.zip"
        count = create_zip(promoter_dir, ver_promo_zip, archive_prefix="thehinduclub-testbook-promoter")
        built_files.append({
            "type": "plugin",
            "format": "standard_versioned",
            "name": ver_promo_zip.name,
            "path": ver_promo_zip,
            "version": promoter_version,
            "file_count": count,
            "size_bytes": ver_promo_zip.stat().st_size,
            "sha256": compute_sha256(ver_promo_zip),
        })

    return built_files


def main():
    parser = argparse.ArgumentParser(description="Build The Hindu Club release zips")
    parser.add_argument(
        "--output-dir",
        default="dist",
        help="Directory to place zip archives (default: dist)",
    )
    args = parser.parse_args()

    repo_root = Path(__file__).resolve().parent.parent
    output_dir = repo_root / args.output_dir

    print(f"Building release zips from {repo_root} -> {output_dir}...")
    artifacts = build_all(repo_root, output_dir)

    print("\n" + "=" * 80)
    print("THE HINDU CLUB - RELEASE ARTIFACTS")
    print("=" * 80)
    for a in artifacts:
        print(
            f"[{a['type'].upper():6}] {a['name']:40} | v{a['version']:5} | "
            f"{a['file_count']:2} files | {a['size_bytes']:>8,} B | sha256:{a['sha256'][:12]}..."
        )
    print("=" * 80)
    return 0


if __name__ == "__main__":
    sys.exit(main())
