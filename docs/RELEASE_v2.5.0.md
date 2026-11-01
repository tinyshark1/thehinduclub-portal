# Release v2.5.0 Deployment Guide for RB

This guide outlines the safe deployment and verification steps for **The Hindu Club v2.5** (`thehinduclub-v25`).

Because this release packages the theme under the new folder slug `thehinduclub-v25`, WordPress treats it as an independent **new theme** rather than replacing the active v2.4.5 theme. This enables zero-downtime Live Preview and instant 1-click rollback.

---

## 1. Prerequisites & Artifact
- **Theme Package**: `dist/TheHinduClub_V-2.5.0.zip` (size ~1.12 MB, SHA-256 verifiable).
- Inside the zip, top-level folder is `thehinduclub-v25/`.
- Standing rules honored: 100% free, zero login wall, payments disabled, no ₹ prices.

---

## 2. Step-by-Step Installation

1. **Navigate to Themes**:
   - In WP Admin, go to **Appearance** → **Themes**.
2. **Add New Theme**:
   - Click **Add New Theme** → click **Upload Theme**.
3. **Upload Zip**:
   - Choose file `TheHinduClub_V-2.5.0.zip` and click **Install Now**.
   - > [!IMPORTANT]
   - > **Verify Prompt**: WordPress MUST show **"Theme installed successfully"** and offer **"Live Preview" / "Activate"**. It must **NOT** say "Replace current with uploaded" because the slug is `thehinduclub-v25`.
4. **Live Preview**:
   - Click **Live Preview** to inspect the layout, typography, navigation header, and dark mode.
5. **Activate**:
   - Click **Activate**.
   - *Automatic Migration*: On theme switch, `after_switch_theme` hook executes `thehinduclub_v25_migrate_theme_mods()`, copying all menu locations, custom logo, and customizer settings from `theme_mods_thehinduclub` to `theme_mods_thehinduclub-v25`.
6. **Flush Permalinks**:
   - Go to **Settings** → **Permalinks** → click **Save Changes** (without editing any fields) to register rewrites.
7. **Purge Caches**:
   - Purge **LiteSpeed Cache**: Click LiteSpeed icon in top admin bar → **Purge All**.
   - Purge **Cloudflare CDN**: Log into Cloudflare dashboard → Caching → Configuration → **Purge Everything**.

---

## 3. Instant Rollback Procedure

If any regression occurs on live traffic:
1. Go to **Appearance** → **Themes**.
2. Find the previous theme: **The Hindu Club Portal V-2.4.5** (slug `thehinduclub`).
3. Click **Activate**.
4. Purge LiteSpeed Cache and Cloudflare.
5. Previous code, styles, and templates are immediately restored without file changes.

---

## 4. Verification Checklist

- [ ] Theme name displays as **The Hindu Club v2.5** (Version 2.5.0).
- [ ] Primary navigation and mobile bottom tab bar render correctly.
- [ ] Single post layout has a dedicated >= 300px sidebar at desktop viewports (1366px - 1920px).
- [ ] Post typography is legible (18px desktop / 17px mobile, line-height 1.75).
- [ ] Previous Year Question Papers hub loads at `/previous-year-question-papers/`.
- [ ] No PHP errors or broken styles.
