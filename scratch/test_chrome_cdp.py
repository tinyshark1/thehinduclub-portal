import subprocess
import time
import json
import urllib.request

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
    # Get WebSocket debugger URL
    resp = urllib.request.urlopen(f"http://127.0.0.1:{port}/json")
    tabs = json.loads(resp.read().decode())
    print("Chrome tabs:", len(tabs))
    for t in tabs:
        print(t.get('title'), t.get('url'))
finally:
    proc.terminate()
