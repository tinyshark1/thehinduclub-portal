import subprocess
import os
import time

chrome_path = r"C:\Program Files\Google\Chrome\Application\chrome.exe"
artifact_dir = r"C:\Users\Raj K Verma\.gemini\antigravity-ide\brain\ba69332d-4d62-417d-9915-88710f659f5d"

# 1. Capture Light Mode
# We can create a local runner wrapper or user-data-dir
user_data = os.path.join(os.path.dirname(__file__), "chrome_test_profile")
os.makedirs(user_data, exist_ok=True)

# Test light mode screenshot by passing --blink-settings=preferredColorScheme=0 (light)
light_out = os.path.join(artifact_dir, "live_verified_light_mode.png")
subprocess.run([
    chrome_path,
    "--headless=new",
    "--disable-gpu",
    "--window-size=1280,1000",
    "--blink-settings=preferredColorScheme=0",
    f"--screenshot={light_out}",
    "https://mediumturquoise-dog-510606.hostingersite.com/daily-current-affairs-15-october-2026-upsc-ssc-railways-banking-thehindu-club/?nocache=1"
], check=False)

print("Light mode captured:", os.path.exists(light_out), os.path.getsize(light_out) if os.path.exists(light_out) else 0)
