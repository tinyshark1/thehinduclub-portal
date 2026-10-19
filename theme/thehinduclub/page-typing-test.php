<?php
/**
 * Template Name: SSC Typing Speed Simulator (Redirects to Master Suite)
 *
 * @package TheHinduClub
 * @version 1.1.0
 */

if (!headers_sent()) {
    wp_redirect(home_url('/descriptive-typing/'), 301);
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Redirecting to TheHindu Typing Suite...</title>
  <meta http-equiv="refresh" content="0;url=<?php echo esc_url(home_url('/descriptive-typing/')); ?>">
  <script>window.location.replace("<?php echo esc_url(home_url('/descriptive-typing/')); ?>");</script>
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      text-align: center;
      padding: 60px 20px;
      background: #f8fafc;
      color: #0f172a;
    }
    .redirect-card {
      max-width: 480px;
      margin: 0 auto;
      padding: 32px 24px;
      background: #ffffff;
      border-radius: 16px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 4px 6px -1px rgba(0,0,0,0.06);
    }
    .brand-logo { height: 34px; margin-bottom: 8px; }
    .brand-slogan { font-size: 11px; color: #64748b; font-weight: 500; margin-bottom: 24px; }
    a.btn {
      display: inline-block;
      margin-top: 16px;
      padding: 10px 20px;
      background: #046A38;
      color: #ffffff;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 700;
      font-size: 13px;
    }
  </style>
</head>
<body>
  <div class="redirect-card">
    <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center;">
      <a href="<?php echo esc_url(home_url('/')); ?>">
        <img src="data:image/png;base64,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" alt="theHINDU.club" class="brand-logo" style="height:34px; width:auto; display:block; margin:0 auto;">
      </a>
      <div class="brand-slogan">Read Smart. Rank Higher.</div>
    </div>
    <h2>Redirecting to Master Typing Suite</h2>
    <p style="font-size:13px; color:#64748b; line-height:1.6;">
      We have upgraded the single typing test to our comprehensive <strong>22-Exam Multi-Exam Typing & Descriptive Simulator</strong> (featuring authentic TCS iON Exam Console, Backspace rules, and live WPM scoring).
    </p>
    <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="btn">
      Launch 22-Exam Typing Suite &rarr;
    </a>
  </div>
</body>
</html>
