# Steno Pro Billing & Content Verification Checklist (P3-2)

**Audience:** RB / Site Administrator  
**Scope:** Razorpay Test Mode Verification, 30-Day Expiry Engine & CSV Import of Steno Passages  
**Environment:** Local / Staging / Production with Test Keys  

---

## 1. Razorpay Test Mode Configuration (`wp-config.php`)

Ensure your `wp-config.php` has active Razorpay Test API credentials configured:

```php
// wp-config.php (or environment variables WP_RAZORPAY_KEY / WP_RAZORPAY_SECRET)
define('WP_RAZORPAY_KEY', 'rzp_test_YourTestKeyHere');
define('WP_RAZORPAY_SECRET', 'YourTestSecretHere');
```

> **Security Note:** Keys are strictly resolved on the server side (`inc/steno-tool.php`). The secret is never sent to the browser. Only the public Key ID is injected into the checkout script.

---

## 2. Test Payment Credentials (Razorpay Sandbox)

Use any of the following standard Razorpay sandbox payment methods:

| Method | Test Input | OTP / PIN | Expected Result |
| :--- | :--- | :--- | :--- |
| **Test Card (Success)** | Number: `4111 1111 1111 1111`<br>Expiry: Any future date (e.g. `12/28`)<br>CVV: `123` | Any 6-digit OTP (e.g. `333333`) | Instant Success |
| **Test UPI** | VPA: `success@razorpay` | Any UPI PIN | Instant Success |
| **Test Netbanking** | Select any bank (SBI, HDFC, ICICI) | Click "Success" in test portal | Instant Success |
| **Test Card (Failure)** | Number: `4000 0000 0000 0002`<br>Expiry: `12/28`<br>CVV: `123` | N/A | Payment Fails Gracefully |

---

## 3. Front-End Test Walkthrough (`/tools/dictation-practice`)

- [ ] **Step 1: Free Tier Verification (Guest / Free User)**
  - Visit `/tools/dictation-practice` (or `/dictation-practice`).
  - Verify that the first **3 free passages** (e.g., *Judicial Proceedings: Bail Jurisprudence*, *Parliamentary Debates*, *संसदीय कार्यवाही: वित्त आयोग रिपोर्ट*) show full text and speech dictation controls.
  - Verify that the remaining **10 paid passages** show only a 120-character preview teaser ending in `... [Pro Subscription Required to Unlock Full Dictation]`.
  - Check the page source: verify that the full text of paid passages is **not** leaked in HTML.

- [ ] **Step 2: Server-Side Order Generation**
  - Click the **"Unlock 30-Day Pro Access (₹99)"** button.
  - Verify that an authenticated REST request (`POST /wp-json/thehinduclub/v1/steno/create-order`) is sent with the `X-WP-Nonce` header.
  - Verify the Razorpay checkout overlay launches with the configured `order_id` and ₹99 (9900 paise) amount.

- [ ] **Step 3: Signature Verification & Expiry Calculation**
  - Complete the payment using `4111 1111 1111 1111`.
  - Razorpay invokes the completion handler which calls `POST /wp-json/thehinduclub/v1/steno/verify-payment` with:
    - `razorpay_order_id`
    - `razorpay_payment_id`
    - `razorpay_signature`
    - `X-WP-Nonce` header
  - Server verifies the HMAC SHA-256 signature using `WP_RAZORPAY_SECRET`.
  - Server sets user meta `steno_subscription_expiry` = `time() + (30 * 86400)`.

- [ ] **Step 4: Days Left & Unlocked UI**
  - Verify alert banner: `Subscription Activated! 30 days of unlimited access unlocked.`
  - Verify the header badge updates to: `PRO SUBSCRIBER (30 DAYS LEFT)`.
  - Verify all 10 paid Hindi & English passages instantly unlock in the browser without requiring a page refresh.
  - Verify audio speed playback (0.75x / 1.0x / 1.25x) and Devanagari text-to-speech work smoothly.

- [ ] **Step 5: Anti-Replay Protection**
  - Attempting to submit the same `razorpay_payment_id` returns HTTP `409 Conflict`.
  - Only the logged-in WordPress user ID receives the subscription grant.

---

## 4. Admin CSV Import & Seeder (`edit.php?post_type=steno_passage&page=steno-csv-import`)

- [ ] **Step 1: Navigate to Admin Tool**
  - Go to `WP Admin > Steno Passages > Import CSV / Seed`.
- [ ] **Step 2: One-Click Official Seed**
  - Click **"Seed Default 13 Passages"**.
  - Confirms: `Official seed passages imported successfully: 13 passages processed.`
- [ ] **Step 3: Custom CSV Upload**
  - CSV Format: `title,text,language,difficulty,exam`
  - Upload a test CSV with both Hindi (UTF-8) and English text.
  - Verify import updates existing passages by title or creates new `steno_passage` custom post type items.
