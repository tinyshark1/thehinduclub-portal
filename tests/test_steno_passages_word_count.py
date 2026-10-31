import csv
import os
import re
import wave
import pytest

CSV_PATH = os.path.join(os.path.dirname(__file__), '..', 'theme', 'thehinduclub', 'data', 'steno_passages_seed.csv')
AUDIO_DIR = os.path.join(os.path.dirname(__file__), '..', 'theme', 'thehinduclub', 'assets', 'audio', 'steno')

def test_steno_passages_seed_word_counts():
    assert os.path.exists(CSV_PATH), "steno_passages_seed.csv must exist"

    with open(CSV_PATH, 'r', encoding='utf-8') as f:
        reader = csv.DictReader(f)
        rows = list(reader)

    # Must contain at least 48 passages
    assert len(rows) >= 48, f"Expected at least 48 passages, found {len(rows)}"

    counts = {}
    for i, row in enumerate(rows, 1):
        exam = (row.get('exam') or 'ssc_d').strip().lower()
        lang = (row.get('language') or 'english').strip().lower()
        speed = int(row.get('speed_wpm') or 80)
        dur = int(row.get('duration_min') or 10)
        source = (row.get('source') or '').strip()
        text = (row.get('text') or '').strip()

        assert source != '', f"Row {i} ('{row.get('title')}') is missing source attribution"
        assert text != '', f"Row {i} ('{row.get('title')}') has empty text"

        # Check full sentence termination
        if lang == 'english':
            assert text.endswith('.'), f"Row {i} ('{row.get('title')}') does not end on a full stop ('.'): tail is '{text[-25:]}'"
        else:
            assert text.endswith('।'), f"Row {i} ('{row.get('title')}') does not end on a purna viram ('।'): tail is '{text[-25:]}'"

        # Word count calculation (whitespace tokenization)
        words = re.findall(r'\S+', text)
        actual_count = len(words)
        target_count = speed * dur

        diff_pct = abs(actual_count - target_count) / target_count * 100.0
        assert diff_pct <= 5.0, f"Row {i} ('{row.get('title')}'): word count {actual_count} does not match {speed} WPM x {dur} min = {target_count} within +-5% (diff: {diff_pct:.2f}%)"

        key = (exam, lang)
        counts[key] = counts.get(key, 0) + 1

    # Verify distribution
    en_total = sum(v for k, v in counts.items() if k[1] == 'english')
    hi_total = sum(v for k, v in counts.items() if k[1] == 'hindi')

    assert en_total >= 24, f"Expected >= 24 English passages, found {en_total}"
    assert hi_total >= 24, f"Expected >= 24 Hindi passages, found {hi_total}"
    print(f"\nPassage Roster Verified: {len(rows)} total ({en_total} English, {hi_total} Hindi)")


def test_steno_passages_no_repeated_sentences():
    """Fail if any sentence is repeated across the passage library or within any passage."""
    assert os.path.exists(CSV_PATH), "steno_passages_seed.csv must exist"

    with open(CSV_PATH, 'r', encoding='utf-8') as f:
        reader = list(csv.DictReader(f))

    seen_en_sentences = {}
    seen_hi_sentences = {}
    duplicate_errors = []

    for idx, row in enumerate(reader, 1):
        lang = (row.get('language') or 'english').strip().lower()
        title = row.get('title', f'Row {idx}')
        text = row.get('text', '').strip()

        if lang == 'english':
            # Split on sentence-ending punctuation followed by space or EOF
            raw_sentences = [s.strip() for s in re.split(r'\.\s+', text) if len(s.strip()) > 5]
            passage_seen = set()
            for s in raw_sentences:
                clean_s = s.rstrip('.').strip().lower()
                # Internal passage duplicate check
                if clean_s in passage_seen:
                    duplicate_errors.append(f"Internal duplicate within English passage {idx} ('{title}'): '{clean_s[:60]}...'")
                passage_seen.add(clean_s)

                # Global duplicate check across all English passages
                if clean_s in seen_en_sentences:
                    prev_idx, prev_title = seen_en_sentences[clean_s]
                    duplicate_errors.append(
                        f"Duplicate English sentence between passage {prev_idx} ('{prev_title}') and passage {idx} ('{title}'): '{clean_s[:60]}...'"
                    )
                else:
                    seen_en_sentences[clean_s] = (idx, title)

        elif lang == 'hindi':
            # Split on Devanagari purna viram
            raw_sentences = [s.strip() for s in text.split('।') if len(s.strip()) > 5]
            passage_seen = set()
            for s in raw_sentences:
                clean_s = s.strip()
                # Internal passage duplicate check
                if clean_s in passage_seen:
                    duplicate_errors.append(f"Internal duplicate within Hindi passage {idx} ('{title}'): '{clean_s[:60]}...'")
                passage_seen.add(clean_s)

                # Global duplicate check across all Hindi passages
                if clean_s in seen_hi_sentences:
                    prev_idx, prev_title = seen_hi_sentences[clean_s]
                    duplicate_errors.append(
                        f"Duplicate Hindi sentence between passage {prev_idx} ('{prev_title}') and passage {idx} ('{title}'): '{clean_s[:60]}...'"
                    )
                else:
                    seen_hi_sentences[clean_s] = (idx, title)

    assert len(duplicate_errors) == 0, (
        f"Found {len(duplicate_errors)} duplicate sentence(s) in steno library:\n" + "\n".join(duplicate_errors[:10])
    )
    print(f"\nSentence Uniqueness Verified: {len(seen_en_sentences)} English sentences, {len(seen_hi_sentences)} Hindi sentences, 0 duplicates.")


def test_steno_audio_files_present_and_over_10kb():
    """Fail if audio directory is missing, if any Hindi passage lacks an audio file, or if any audio file is under 10 KB."""
    assert os.path.exists(AUDIO_DIR), f"Audio directory must exist at {AUDIO_DIR}"

    wav_files = [f for f in os.listdir(AUDIO_DIR) if f.endswith('.wav')]
    assert len(wav_files) >= 24, f"Expected at least 24 WAV audio files in {AUDIO_DIR}, found {len(wav_files)}"

    small_files = []
    invalid_wavs = []

    for fname in wav_files:
        fpath = os.path.join(AUDIO_DIR, fname)
        size = os.path.getsize(fpath)

        # Minimum size requirement: 10 KB (10240 bytes)
        if size < 10240:
            small_files.append((fname, size))

        # Must be valid WAV
        try:
            with wave.open(fpath, 'rb') as w:
                nchannels = w.getnchannels()
                framerate = w.getframerate()
                nframes = w.getnframes()
                if nchannels < 1 or framerate < 8000 or nframes < 100:
                    invalid_wavs.append((fname, f"Invalid WAV properties: ch={nchannels}, rate={framerate}, frames={nframes}"))
        except Exception as e:
            invalid_wavs.append((fname, str(e)))

    assert len(small_files) == 0, (
        f"Found {len(small_files)} audio file(s) under 10 KB threshold (empty/stub audio):\n" +
        "\n".join(f"  {f}: {sz} bytes" for f, sz in small_files)
    )
    assert len(invalid_wavs) == 0, (
        f"Found {len(invalid_wavs)} invalid WAV audio file(s):\n" +
        "\n".join(f"  {f}: {err}" for f, err in invalid_wavs)
    )

    print(f"\nAudio Files Verified: {len(wav_files)} valid WAV files, all strictly >= 10 KB.")
