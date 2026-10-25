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
        theme_dir = REPO_ROOT / "theme" / "thehinduclub"
        version = get_theme_version(theme_dir)
        assert version == "2.4.0"

    def test_get_plugin_version(self):
        radar_file = (
            REPO_ROOT
            / "plugins"
            / "thehinduclub-recruitment-radar"
            / "thehinduclub-recruitment-radar.php"
        )
        assert get_plugin_version(radar_file) == "1.1.3"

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
        std_theme = tmp_path / "thehinduclub.zip"
        assert std_theme.exists()
        with zipfile.ZipFile(std_theme, "r") as zf:
            namelist = zf.namelist()
            assert "thehinduclub/style.css" in namelist
            assert "thehinduclub/functions.php" in namelist
            assert "thehinduclub/header.php" in namelist
            # Verify all paths begin with thehinduclub/
            assert all(name.startswith("thehinduclub/") for name in namelist)
            # Verify no excluded files
            assert not any(".git" in name for name in namelist)

        # Check root drop-in theme zip
        root_theme = tmp_path / "TheHinduClub_Root_V-2.4.0.zip"
        assert root_theme.exists()
        with zipfile.ZipFile(root_theme, "r") as zf:
            namelist = zf.namelist()
            assert "style.css" in namelist
            assert "functions.php" in namelist
            assert "header.php" in namelist

        # Check plugin zips
        radar_zip = tmp_path / "thehinduclub-recruitment-radar.zip"
        assert radar_zip.exists()
        with zipfile.ZipFile(radar_zip, "r") as zf:
            namelist = zf.namelist()
            assert any("thehinduclub-recruitment-radar.php" in n for n in namelist)

        promoter_zip = tmp_path / "thehinduclub-testbook-promoter.zip"
        assert promoter_zip.exists()
        with zipfile.ZipFile(promoter_zip, "r") as zf:
            namelist = zf.namelist()
            assert any("thehinduclub-testbook-promoter.php" in n for n in namelist)
