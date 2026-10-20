import sys
sys.stdout.reconfigure(encoding='utf-8')
import os, glob

for f in glob.glob('theme/thehinduclub/**/*.php', recursive=True) + glob.glob('theme/thehinduclub/**/*.css', recursive=True):
    with open(f, encoding='utf-8', errors='ignore') as fp:
        for idx, line in enumerate(fp, 1):
            if any(k in line for k in ['tab-all', 'tab-upsc', 'tab-ssc', 'tab-banking', 'examTabs', 'switchExamMode']):
                print(f"{f}:{idx}: {line.strip()[:120]}")
