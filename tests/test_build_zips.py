import re
import tempfile
import zipfile
from pathlib import Path

import pytest
from scripts.build_release_zips import (
    build_all,
    get_plugin_version,
    get_theme_version,
    should_exclude,
)

REPO_ROOT = Path(__file__).resolve().parent.parent


class TestBuildReleaseZips:
    def test_get_theme_version(self):
        theme_dir = REPO_ROOT / "theme" / "thehinduclub-v25"
        version = get_theme_version(theme_dir)
        style_css = (theme_dir / "style.css").read_text(encoding="utf-8")
        match = re.search(r"^Version:\s*([0-9a-zA-Z.-]+)", style_css, re.MULTILINE)
        expected_version = match.group(1).strip() if match else ""
        assert version == expected_version
        assert len(version.split(".")) >= 3

    def test_get_plugin_version(self):
        promoter_file = (
            REPO_ROOT
            / "plugins"
            / "thehinduclub-testbook-promoter"
            / "thehinduclub-testbook-promoter.php"
        )
        assert get_plugin_version(promoter_file) == "1.0.0"

    def test_should_exclude(self):
        assert should_exclude(Path(".git/config")) is True
        assert should_exclude(Path("assets/.DS_Store")) is True
        assert should_exclude(Path("__pycache__/foo.pyc")) is True
        assert should_exclude(Path("temp.tmp")) is True
        assert should_exclude(Path("style.css")) is False
        assert should_exclude(Path("inc/security.php")) is False

    def test_build_all_artifacts(self, tmp_path):
        artifacts = build_all(REPO_ROOT, tmp_path)
        assert len(artifacts) >= 5

        # Check standard theme zip
        std_theme = tmp_path / "thehinduclub-v25.zip"
        assert std_theme.exists()
        with zipfile.ZipFile(std_theme, "r") as zf:
            namelist = zf.namelist()
            assert "thehinduclub-v25/style.css" in namelist
            assert "thehinduclub-v25/functions.php" in namelist
            assert "thehinduclub-v25/header.php" in namelist
            # Verify all paths begin with thehinduclub/
            assert all(name.startswith("thehinduclub-v25/") for name in namelist)
            # Verify no excluded files
            assert not any(".git" in name for name in namelist)

        # Check root drop-in theme zip
        version = get_theme_version(REPO_ROOT / "theme" / "thehinduclub-v25")
        root_theme = tmp_path / f"TheHinduClub_Root_V-{version}.zip"
        assert root_theme.exists()
        with zipfile.ZipFile(root_theme, "r") as zf:
            namelist = zf.namelist()
            assert "style.css" in namelist
            assert "functions.php" in namelist
            assert "header.php" in namelist

        promoter_zip = tmp_path / "thehinduclub-testbook-promoter.zip"
        assert promoter_zip.exists()
        with zipfile.ZipFile(promoter_zip, "r") as zf:
            namelist = zf.namelist()
            assert any("thehinduclub-testbook-promoter.php" in n for n in namelist)
