"""
Unit tests for resilient environment variable parsing in scripts/config.py
Verifies that empty string, missing, and invalid ("abc") values all fall back to default.
"""

import os
import sys
import importlib
from pathlib import Path

# Add scripts directory to path
SCRIPTS_DIR = Path(__file__).resolve().parent.parent / "scripts"
if str(SCRIPTS_DIR) not in sys.path:
    sys.path.insert(0, str(SCRIPTS_DIR))

from config import _env_float, _env_int


def test_env_float_fallback(monkeypatch):
    # 1. Missing gives default
    monkeypatch.delenv("TEST_FLOAT_VAR", raising=False)
    assert _env_float("TEST_FLOAT_VAR", 1.00) == 1.00

    # 2. Empty string gives default
    monkeypatch.setenv("TEST_FLOAT_VAR", "")
    assert _env_float("TEST_FLOAT_VAR", 1.00) == 1.00

    # 3. Whitespace string gives default
    monkeypatch.setenv("TEST_FLOAT_VAR", "   ")
    assert _env_float("TEST_FLOAT_VAR", 1.00) == 1.00

    # 4. "abc" (invalid non-numeric) gives default
    monkeypatch.setenv("TEST_FLOAT_VAR", "abc")
    assert _env_float("TEST_FLOAT_VAR", 1.00) == 1.00

    # 5. Valid float string converts correctly
    monkeypatch.setenv("TEST_FLOAT_VAR", "2.75")
    assert _env_float("TEST_FLOAT_VAR", 1.00) == 2.75


def test_env_int_fallback(monkeypatch):
    # 1. Missing gives default
    monkeypatch.delenv("TEST_INT_VAR", raising=False)
    assert _env_int("TEST_INT_VAR", 50) == 50

    # 2. Empty string gives default
    monkeypatch.setenv("TEST_INT_VAR", "")
    assert _env_int("TEST_INT_VAR", 50) == 50

    # 3. Whitespace string gives default
    monkeypatch.setenv("TEST_INT_VAR", "   ")
    assert _env_int("TEST_INT_VAR", 50) == 50

    # 4. "abc" (invalid non-numeric) gives default
    monkeypatch.setenv("TEST_INT_VAR", "abc")
    assert _env_int("TEST_INT_VAR", 50) == 50

    # 5. Valid int string converts correctly
    monkeypatch.setenv("TEST_INT_VAR", "100")
    assert _env_int("TEST_INT_VAR", 50) == 100


def test_daily_ai_budget_empty_env_reload(monkeypatch):
    """Confirm config module handles empty or invalid DAILY_AI_BUDGET_USD without crashing."""
    import config

    # Test empty string
    monkeypatch.setenv("DAILY_AI_BUDGET_USD", "")
    importlib.reload(config)
    assert config.DAILY_AI_BUDGET_USD == 1.00

    # Test 'abc'
    monkeypatch.setenv("DAILY_AI_BUDGET_USD", "abc")
    importlib.reload(config)
    assert config.DAILY_AI_BUDGET_USD == 1.00

    # Test valid value
    monkeypatch.setenv("DAILY_AI_BUDGET_USD", "5.50")
    importlib.reload(config)
    assert config.DAILY_AI_BUDGET_USD == 5.50

