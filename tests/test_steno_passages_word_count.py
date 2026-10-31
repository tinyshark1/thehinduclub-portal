import csv
import os
import re
import pytest

def test_steno_passages_seed_word_counts():
    csv_path = os.path.join(os.path.dirname(__file__), '..', 'theme', 'thehinduclub', 'data', 'steno_passages_seed.csv')
    assert os.path.exists(csv_path), "steno_passages_seed.csv must exist"

    with open(csv_path, 'r', encoding='utf-8') as f:
        reader = csv.DictReader(f)
        rows = list(reader)

    # Must contain at least 48 passages
    assert len(rows) >= 48, f"Expected at least 48 passages, found {len(rows)}"

    counts = {}
    for i, row in enumerate(rows):
        exam = (row.get('exam') or 'ssc_d').strip().lower()
        lang = (row.get('language') or 'english').strip().lower()
        speed = int(row.get('speed_wpm') or 80)
        dur = int(row.get('duration_min') or 10)
        source = (row.get('source') or '').strip()
        text = (row.get('text') or '').strip()

        assert source != '', f"Row {i+1} ('{row.get('title')}') is missing source attribution"
        assert text != '', f"Row {i+1} ('{row.get('title')}') has empty text"

        # Word count calculation (whitespace tokenization for multi-byte & english)
        words = re.findall(r'\S+', text)
        actual_count = len(words)
        target_count = speed * dur

        diff_pct = abs(actual_count - target_count) / target_count * 100.0
        assert diff_pct <= 5.0, f"Row {i+1} ('{row.get('title')}'): word count {actual_count} does not match {speed} WPM x {dur} min = {target_count} within +-5% (diff: {diff_pct:.2f}%)"

        key = (exam, lang)
        counts[key] = counts.get(key, 0) + 1

    # Verify distribution
    en_total = sum(v for k, v in counts.items() if k[1] == 'english')
    hi_total = sum(v for k, v in counts.items() if k[1] == 'hindi')

    assert en_total >= 24, f"Expected >= 24 English passages, found {en_total}"
    assert hi_total >= 24, f"Expected >= 24 Hindi passages, found {hi_total}"
    print(f"\nPassage Roster Verified: {len(rows)} total ({en_total} English, {hi_total} Hindi)")
    for (exam, lang), cnt in sorted(counts.items()):
        print(f"  {exam:<12} | {lang:<8} | {cnt} passages")
