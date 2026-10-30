import subprocess
import time
import sys

chrome_path = r"C:\Program Files\Google\Chrome\Application\chrome.exe"
port = 9222
proc = subprocess.Popen([
    chrome_path,
    "--headless=new",
    f"--remote-debugging-port={port}",
    "https://mediumturquoise-dog-510606.hostingersite.com"
])

time.sleep(3)
try:
    node_res = subprocess.run(["node", "scratch/test_tab_click.mjs"], capture_output=True, text=True)
    print("STDOUT:\n", node_res.stdout)
    print("STDERR:\n", node_res.stderr)
finally:
    proc.terminate()
