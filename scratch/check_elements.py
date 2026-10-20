import urllib.request
import re

url = 'https://mediumturquoise-dog-510606.hostingersite.com/'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
with urllib.request.urlopen(req) as resp:
    html = resp.read().decode('utf-8', errors='ignore')

# Elements accessed by switchExamMode:
checks = [
    'id="tab-all"',
    'id="tab-upsc"',
    'id="tab-ssc"',
    'id="tab-banking"',
    'id="streamFeedbackBanner"',
    'id="streamFeedbackIcon"',
    'id="streamFeedbackTitle"',
    'id="streamFeedbackDesc"',
    'id="streamHubLink"',
    'id="modeHeadline"',
    'id="deck-stream-all"',
    'id="deck-stream-upsc"',
    'id="deck-stream-ssc"',
    'id="deck-stream-banking"',
    'id="quiz-panel-upsc"',
    'id="quiz-panel-ssc"',
    'id="quiz-panel-banking"',
    'id="radar-panel-upsc"',
    'id="radar-panel-ssc"',
    'id="radar-panel-banking"',
    'id="quizStreamBadge"',
    'id="radarStreamTag"',
    'class="radar-row"',
    'id="rcat-all"',
    'id="rcat-upsc"',
    'id="rcat-ssc"',
    'id="rcat-banking"',
    'class="rcat-btn"',
    'class="job-row"',
    'class="card-tool-interactive"',
    'id="appToast"'
]

print("=== CHECKING ALL ELEMENT IDS AND CLASSES USED IN switchExamMode ===")
for c in checks:
    present = c in html
    print(f"{c:30}: {present}")
