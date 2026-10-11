---
name: thehinduclub-engineering
description: >-
  Portal Architecture, Client-Side Utility Engineering & WordPress Theme Standards for The Hindu Club.
  Guides the development of zero-server-upload HTML5 Canvas tools, typing test simulators,
  age cutoff reckoners, and performance-optimized WordPress theme templates.
---

# The Hindu Club — Portal Engineering & Tool Standards

This skill documents technical architectures, client-side privacy guarantees, and theme development rules for **The Hindu Club** (*thehindu.club*).

---

## 1. Zero-Server-Upload Privacy Architecture

All interactive tools must guarantee 100% in-browser processing. Candidate documents, photos, signatures, and personal data **MUST NEVER** be uploaded to any server or external API.

### Photo, Signature & Declaration Resizer (`/photo-resizer/`)
- **Technology**: Pure HTML5 Canvas API + `FileReader` + `Blob` + Web Workers (if needed).
- **Preset Configurations**:
  - **Passport Photo**: `3.5 cm x 4.5 cm` (approx 138 x 177 px @ 100 DPI or 413 x 531 px @ 300 DPI), Target: `20 KB – 50 KB`.
  - **Signature**: `3.5 cm x 1.5 cm` (approx 140 x 60 px), Target: `10 KB – 20 KB`.
  - **Left Thumb Impression**: Target: `20 KB – 50 KB`.
  - **Handwritten Declaration**: Target: `50 KB – 100 KB`.
- **Iterative Compression Algorithm**:
  ```javascript
  function compressImage(canvas, minBytes, maxBytes, callback) {
    let quality = 0.92;
    function attempt() {
      canvas.toBlob(blob => {
        if (blob.size <= maxBytes && blob.size >= minBytes) {
          callback(blob);
        } else if (blob.size > maxBytes && quality > 0.1) {
          quality -= 0.05;
          attempt();
        } else {
          callback(blob); // Best effort
        }
      }, 'image/jpeg', quality);
    }
    attempt();
  }
  ```
- **Date of Photo (DOP) Stamp Generator**:
  - Direct canvas overlay at bottom: white text over semi-transparent/solid black badge (`DOP: DD/MM/YYYY`).

---

## 2. SSC CGL/CHSL DEST Typing Speed Simulator (`/typing-test/`)

- **Exam Standards**: 2000 Key Depressions per 15 minutes (approx. 27–30 WPM net speed).
- **Error Penalty Algorithm**:
  - Full mistakes (Omission of words, substitution of words, addition of words) = 100% deduction.
  - Half mistakes (Spelling error, spacing error, punctuation, capitalization) = 50% deduction.
  - Net WPM formula:
    $$\text{Net WPM} = \frac{\text{Correct Characters} / 5}{\text{Elapsed Time in Minutes}}$$
- **State Management**:
  - Real-time countdown timer (`15:00` down to `00:00`).
  - Strict backspace simulation matching SSC exam software behaviors.

---

## 3. Government Exam Age & Cut-off Reckoner (`/age-calculator/`)

- **Cut-Off Date Baseline**: Default `01-08-2026` (or `01-01-2026` depending on official recruitment cycle).
- **Reservation Relaxations (Statutory Rules)**:
  - **General / EWS**: 0 Years (Max Age: 30 / 32 depending on post).
  - **OBC (Non-Creamy Layer)**: +3 Years.
  - **SC / ST**: +5 Years.
  - **PwBD (General/EWS)**: +10 Years.
  - **PwBD (OBC)**: +13 Years.
  - **PwBD (SC/ST)**: +15 Years.
  - **Ex-Servicemen (ESM)**: Military service + 3 years.

---

## 4. WordPress Theme Engineering Best Practices

- **Zero 404 Logo**: Embed official logo as base64 in `header.php` to prevent broken media links.
- **Theme Detection & Instant Sync**:
  ```javascript
  (function() {
    const saved = localStorage.getItem('thc_theme');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (saved === 'dark' || (!saved && prefersDark)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  })();
  ```
- **Unified Route Standards**:
  - Always use `home_url('/photo-resizer/')`, `home_url('/typing-test/')`, etc., instead of relative or static file links.
  - Universal anchor navigation: `home_url('/#editorial-analysis')` allows jumping back to the home feed from any subpage.
