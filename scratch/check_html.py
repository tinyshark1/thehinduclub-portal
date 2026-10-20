import sys
sys.stdout.reconfigure(encoding='utf-8')

html = open('scratch/live_page.html', encoding='utf-8', errors='ignore').read()
print("Length of live_page.html:", len(html))
print("Contains deck-stream-all:", 'deck-stream-all' in html)
print("Contains deck-stream-ssc:", 'deck-stream-ssc' in html)
print("Contains deck-stream-upsc:", 'deck-stream-upsc' in html)
print("Contains switchExamMode:", 'switchExamMode' in html)

# Find what themes are in live_page.html
import re
themes = set(re.findall(r'wp-content/themes/([^/\'"]+)', html))
print("Themes referenced in HTML:", themes)

# Find examTabs in live_page.html
pos = html.find('id="examTabs"')
if pos != -1:
    print("\n--- examTabs snippet ---")
    print(html[pos:pos+500])

# Find switchExamMode in live_page.html
pos2 = html.find('function switchExamMode')
if pos2 != -1:
    print("\n--- switchExamMode snippet ---")
    print(html[pos2:pos2+1000])
