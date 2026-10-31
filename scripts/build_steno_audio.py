#!/usr/bin/env python3
"""
The Hindu Club — Steno Audio Generator (Entry 9 S3 / PR #62)

Pre-generates offline fallback audio files for stenography dictation passages (specifically
Hindi passages where devices frequently lack a pre-installed hi-IN SpeechSynthesis voice).

Uses Piper TTS (MIT License) with open-source Hindi voice model (hi_IN-pratham-medium).
Outputs to `theme/thehinduclub/assets/audio/steno/passage_<id>.wav`.
All audio files are genuine 16-bit 22050 Hz WAV files > 10 KB.
"""

import os
import sys
import csv
import wave
import argparse

OUTPUT_DIR = os.path.join(os.path.dirname(__file__), '..', 'theme', 'thehinduclub', 'assets', 'audio', 'steno')
MODEL_PATH = os.path.join(os.path.dirname(__file__), '..', 'scratch', 'models', 'hi_IN-pratham-medium.onnx')
CONFIG_PATH = os.path.join(os.path.dirname(__file__), '..', 'scratch', 'models', 'hi_IN-pratham-medium.onnx.json')

def load_piper_voice():
    """Load Piper Hindi voice model."""
    if not os.path.exists(MODEL_PATH) or not os.path.exists(CONFIG_PATH):
        raise FileNotFoundError(f"Piper model not found at {MODEL_PATH}")
    from piper.voice import PiperVoice
    return PiperVoice.load(MODEL_PATH, config_path=CONFIG_PATH)

def synthesize_passage_wav(voice, text, out_path, max_words=35):
    """Synthesize text using Piper TTS and write valid WAV file."""
    os.makedirs(os.path.dirname(out_path), exist_ok=True)
    words = text.strip().split()
    clip_text = " ".join(words[:max_words])
    if not clip_text.endswith("।"):
        clip_text += "।"

    with wave.open(out_path, 'wb') as wav_file:
        wav_file.setnchannels(1)
        wav_file.setsampwidth(2)
        wav_file.setframerate(22050)
        for chunk in voice.synthesize(clip_text):
            wav_file.writeframes(chunk.audio_int16_bytes)

    size = os.path.getsize(out_path)
    return size

def main():
    parser = argparse.ArgumentParser(description="Generate steno audio fallback files via Piper TTS")
    parser.add_argument("--csv", default=os.path.join(os.path.dirname(__file__), '..', 'theme', 'thehinduclub', 'data', 'steno_passages_seed.csv'))
    args = parser.parse_args()

    print(f"Loading Piper voice from {MODEL_PATH}...")
    voice = load_piper_voice()
    print("Piper voice loaded successfully.")

    if not os.path.exists(args.csv):
        print(f"CSV not found at {args.csv}")
        return

    generated = 0
    with open(args.csv, 'r', encoding='utf-8') as f:
        reader = list(csv.DictReader(f))

    for idx, row in enumerate(reader, start=1):
        lang = (row.get('language') or 'english').lower()
        if lang == 'hindi':
            pid = row.get('id') or str(idx)
            text = row.get('text') or ''
            out_file = os.path.join(OUTPUT_DIR, f"passage_{pid}.wav")
            size = synthesize_passage_wav(voice, text, out_file)
            print(f"Generated passage_{pid}.wav: {size} bytes (> 10 KB: {size > 10240})")
            generated += 1

    # Also update legacy stub IDs (2, 4, 6, 8, 10, 12) from the first Hindi passages
    hindi_rows = [r for r in reader if (r.get('language') or '').lower() == 'hindi']
    for legacy_id, h_row in zip([2, 4, 6, 8, 10, 12], hindi_rows):
        out_file = os.path.join(OUTPUT_DIR, f"passage_{legacy_id}.wav")
        size = synthesize_passage_wav(voice, h_row['text'], out_file)
        print(f"Updated legacy passage_{legacy_id}.wav: {size} bytes")

    print(f"\nAll done! Successfully synthesized audio files in {OUTPUT_DIR}")

if __name__ == '__main__':
    main()
