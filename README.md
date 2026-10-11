# 🚀 TheHindu.Club — Automated Traffic & Revenue Engine

> Fully automated blog posting, exam notification engine, interactive utilities suite, and monthly magazine generator for thehindu.club. Drives organic Google search traffic, Telegram subscribers, and revenue through Testbook, Amazon Associates, AdSense, and EdTech sponsorships.

## 📁 Project Structure

```
The Hindu Club/
├── scripts/
│   ├── config.py                  # All settings & API key loading
│   ├── blogger_auth.py            # Blogger API OAuth2 + publish/update helpers
│   ├── daily_poster.py            # 🤖 Daily Current Affairs post (7:00 AM IST)
│   ├── editorial_analyzer.py      # 🤖 Editorial Analysis post (8:00 AM IST)
│   ├── job_notification_poster.py # 📢 Govt Job Notifications post (11:00 AM IST)
│   ├── monthly_pdf_compiler.py    # 📄 Monthly CA & Editorial Magazine PDF generator
│   ├── generate_plan_pdf.py       # 📊 Masterplan PDF document generator
│   ├── telegram_sharer.py         # 📱 Auto-share to Telegram channel (@thehindubackups)
│   ├── affiliate_injector.py      # 💰 Inject affiliates into old posts
│   └── test_setup.py              # 🔍 Pre-flight diagnostic verification
├── tools/
│   ├── index.html                 # ⚡ Aspirants Tools Portal Landing Page
│   ├── age-calculator.html        # 🎂 Multi-exam age eligibility with reservations
│   ├── photo-resizer.html         # 📷 100% private in-browser photo/signature compressor
│   └── typing-test.html           # ⌨️ SSC CGL & CHSL 15-min DEST typing simulator
├── .github/workflows/
│   └── daily_publish.yml          # ⏰ GitHub Actions cron (7 AM, 8 AM, 11 AM IST)
├── .env.example                   # Template for API keys
├── .gitignore                     # Keeps secrets out of git
├── requirements.txt               # Python dependencies
└── README.md                      # Documentation
```

## ⚡ 15-Day Quick Start

### Day 1: Sign Up for Everything (30 minutes)

| Service | URL | What You Get |
|---------|-----|-------------|
| Amazon Associates India | https://affiliate-program.amazon.in | Book affiliate tag |
| Cuelinks | https://www.cuelinks.com | EdTech affiliate aggregator |
| Testbook Affiliate | https://testbook.com (check footer) | Test series affiliate link |
| Google AI Studio | https://aistudio.google.com | Gemini API key |

### Day 1: Google Cloud Setup (15 minutes)

1. Go to https://console.cloud.google.com
2. Create a new project (name: "TheHinduClub")
3. Enable **Blogger API v3**
4. Go to Credentials → Create → OAuth 2.0 Client ID → Desktop App
5. Download the JSON → save as `credentials.json` in this folder

### Day 1: Telegram Bot (5 minutes)

1. Open Telegram → search `@BotFather`
2. Send `/newbot` → follow prompts → get your **bot token**
3. Add the bot as **admin** to your `@thehindubackups` channel

### Day 2: Configure & Test

```bash
# 1. Install Python dependencies
pip install -r requirements.txt

# 2. Create your .env file
copy .env.example .env
# Then edit .env with your actual API keys

# 3. First-time auth (opens browser for Google consent)
cd scripts
python blogger_auth.py

# 4. Test: publish your first automated post!
python daily_poster.py
```

### Day 3: Inject Affiliates Into ALL Old Posts

```bash
cd scripts
python affiliate_injector.py
```

This updates all 127 existing posts with Testbook banners, Amazon book links, and Telegram CTAs. Takes about 5 minutes to run.

### Day 4: Deploy to GitHub Actions (Fully Automated)

```bash
# 1. Initialize git and push to GitHub
git init
git add .
git commit -m "Initial commit: automation system"
git remote add origin https://github.com/YOUR_USERNAME/thehinduclub-auto.git
git push -u origin main

# 2. Add secrets in GitHub repo Settings > Secrets:
#    - GEMINI_API_KEY
#    - TELEGRAM_BOT_TOKEN
#    - GOOGLE_CREDENTIALS_B64  (run: base64 credentials.json)
#    - GOOGLE_TOKEN_B64        (run: base64 token.pickle)

# 3. Done! GitHub Actions now publishes daily at 7 AM & 8 AM IST.
```

### Day 5–15: Monitor & Optimize

- Check Google Search Console daily for indexing
- Watch affiliate dashboard for first commissions
- Promote posts in Telegram channel
- Write 3–5 manual "money pages" (best books, test series reviews)

## 💰 Revenue Streams

| Stream | How It Works | Expected |
|--------|-------------|----------|
| **Testbook Affiliate** | Banner in every post → user signs up | ₹200–₹350 per sale |
| **Amazon Books** | UPSC book links in content | 5% of sale price |
| **Google AdSense** | Re-apply after 30+ posts, auto-display ads | ₹20–40 RPM |
| **Telegram Promos** | Affiliate links shared to channel | Varies |
| **Sponsored Posts** | Coaching institutes pay for placement | ₹5k–₹10k/post |

## 🔧 Manual Commands

```bash
# Publish current affairs post NOW
cd scripts && python daily_poster.py

# Publish editorial analysis NOW
cd scripts && python editorial_analyzer.py

# Share any unshared posts to Telegram
cd scripts && python telegram_sharer.py

# Update all old posts with affiliate links (one-time)
cd scripts && python affiliate_injector.py
```

## ⚠️ Important Notes

- **Never commit `.env`, `credentials.json`, or `token.pickle`** to git
- **Max 3 posts/day** on Blogger to avoid rate limits
- **Review AI content** periodically for quality
- **Amazon affiliate tag** must match your Associates account
- **AdSense re-application**: Do this after you have 30+ quality posts live

## 📊 Expected Timeline

| Day | Traffic | Revenue |
|-----|---------|---------|
| 1–3 | 100–300/day | Setup phase |
| 4–7 | 300–1,000/day | First affiliate clicks |
| 8–15 | 1,000–3,000/day | ₹5,000–₹20,000 |
| 30 | 3,000–5,000/day | ₹20,000–₹50,000 |
| 60 | 5,000–10,000/day | ₹50,000–₹80,000 |
| 90 | 10,000+/day | ₹1,00,000+ |
