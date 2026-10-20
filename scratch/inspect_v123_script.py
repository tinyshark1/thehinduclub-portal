import sys
sys.stdout.reconfigure(encoding='utf-8')

with open('scratch/v123_page.html', encoding='utf-8', errors='ignore') as f:
    html = f.read()

pos = html.find('function switchExamMode')
print("--- SCRIPT SECTION ---")
print(html[pos:pos+3500])
