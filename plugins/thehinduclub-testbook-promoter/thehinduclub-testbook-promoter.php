<?php
/**
 * Plugin Name: The Hindu Club — Testbook Pass Pro Promotion & Ad Engine
 * Plugin URI: https://thehindu.club
 * Description: Zero-theme-touch promotion engine. Automatically injects high-converting Testbook Pass partner banners with official brand logo, coupon code P39A74, and referral links into posts and widget areas.
 * Version: 1.0.0
 * Author: The Hindu Club Engineering Team
 * Author URI: https://thehindu.club
 * License: GPLv2 or later
 * Text Domain: thehinduclub-testbook
 */

if (!defined('ABSPATH')) {
    exit;
}

define('THC_TESTBOOK_PROMO_VERSION', '1.0.0');
define('THC_TESTBOOK_PROMO_DIR', plugin_dir_path(__FILE__));
define('THC_TESTBOOK_PROMO_URL', plugin_dir_url(__FILE__));

class THC_Testbook_Promoter {

    private static $instance = null;
    private $default_referral = 'https://testbook.com/invite/P39A74';
    private $default_code     = 'P39A74';

    // Standalone, self-contained base64 data URI of the official Testbook Pass logo (Zero file/URL dependency)
    const LOGO_DATA_URI = 'data:image/png;base64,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';

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        // Unhook theme internal testbook filter so this plugin takes 100% authoritative control
        add_action('init', function() {
            remove_filter('the_content', 'thehinduclub_upgrade_testbook_in_content', 20);
            remove_filter('the_content', 'thehinduclub_upgrade_testbook_in_content', 10);
            remove_filter('the_content', 'thehinduclub_upgrade_testbook_in_content', 99);
        }, 99);

        // Content injection filter at high priority
        add_filter('the_content', array($this, 'filter_post_content'), 99);

        // Shortcodes
        add_shortcode('testbook_banner', array($this, 'shortcode_banner'));
        add_shortcode('testbook_card', array($this, 'shortcode_card'));
        add_shortcode('testbook_badge', array($this, 'shortcode_badge'));

        // Admin Settings Page
        add_action('admin_menu', array($this, 'register_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));

        // Clipboard copy script in footer
        add_action('wp_footer', array($this, 'render_copy_script'));

        // High-contrast dark mode callout overrides
        add_action('wp_head', array($this, 'render_global_fixes_css'));
    }

    /**
     * Get logo source (Always returns robust Base64 Data URI)
     */
    public function get_logo_src() {
        return self::LOGO_DATA_URI;
    }

    /**
     * Get active referral URL from settings or default
     */
    public function get_referral_url() {
        return get_option('thc_testbook_referral_url', $this->default_referral);
    }

    /**
     * Get active coupon code from settings or default
     */
    public function get_coupon_code() {
        return get_option('thc_testbook_coupon_code', $this->default_code);
    }

    /**
     * Filter the post content to inject or upgrade Testbook banners
     */
    public function filter_post_content($content) {
        if (!is_singular('post')) {
            return $content;
        }

        $clean_logo = $this->get_logo_src();

        // 1. Repair any corrupted Base64 logo data URIs in existing post content
        if (strpos($content, 'wszcpIAAAAGSURBVAMAMSayWp94uigAAAAASUVORK5CYII=') !== false) {
            $content = preg_replace(
                '#data:image/png;base64,[A-Za-z0-9+/=\s]+?wszcpIAAAAGSURBVAMAMSayWp94uigAAAAASUVORK5CYII=#',
                $clean_logo,
                $content
            );
        }

        // 2. Repair any testbook-pass-badge img tag with corrupted or empty src
        $content = preg_replace_callback(
            '#<div[^>]*class="[^"]*testbook-pass-badge[^"]*"[^>]*>\s*<img[^>]*>\s*</div>#is',
            function($matches) use ($clean_logo) {
                return '<div class="testbook-pass-badge" style="background: #ffffff; padding: 6px 14px; border-radius: 10px; display: inline-flex; align-items: center; box-shadow: 0 2px 6px rgba(0,0,0,0.18);"><img src="' . esc_attr($clean_logo) . '" alt="Testbook Pass" style="height: 24px; width: auto; max-width: 140px; display: block; border: 0;" /></div>';
            },
            $content
        );

        $auto_inject = get_option('thc_testbook_auto_inject', '1');
        if ($auto_inject !== '1') {
            return $content;
        }

        $banner_html = $this->render_banner();

        // 1. Upgrade any existing Testbook banner (like theme's <aside class="... not-prose">) that lacks the official logo
        if (preg_match('#<aside[^>]*not-prose[^>]*>.*?</aside>#is', $content, $aside_match)) {
            if (strpos($aside_match[0], 'testbook-pass-badge') === false && strpos($aside_match[0], 'alt="Testbook Pass"') === false) {
                return str_replace($aside_match[0], $banner_html, $content);
            }
            return $content;
        }

        // 2. Upgrade any old legacy plain gradient banner
        if (strpos($content, "Ace Your Exams with India") !== false || strpos($content, 'Start Free Trial on Testbook') !== false) {
            $content = preg_replace(
                '#<div[^>]*style="[^"]*background:\s*linear-gradient\([^"]*\)[^"]*"[^>]*>.*?Start Free Trial on Testbook.*?</div>#is',
                $banner_html,
                $content
            );
            return $content;
        }

        // 3. Prevent duplicate injection if our verified banner is already present
        if (strpos($content, 'thc-testbook-banner-v2') !== false) {
            return $content;
        }

        $position = get_option('thc_testbook_position', 'after_first_h2');

        if ($position === 'top') {
            return $banner_html . "\n" . $content;
        }

        if ($position === 'bottom') {
            return $content . "\n" . $banner_html;
        }

        if ($position === 'after_second_h2') {
            $count = 0;
            $content = preg_replace_callback('#</h2>#i', function($matches) use (&$count, $banner_html) {
                $count++;
                if ($count === 2) {
                    return $matches[0] . "\n" . $banner_html . "\n";
                }
                return $matches[0];
            }, $content);
            return $content;
        }

        // Default: after_first_h2
        $h2_pos = stripos($content, '</h2>');
        if ($h2_pos !== false) {
            $insert_at = $h2_pos + 5;
            $content = substr($content, 0, $insert_at) . "\n" . $banner_html . "\n" . substr($content, $insert_at);
        } else {
            // If no H2 in post, append at bottom
            $content .= "\n" . $banner_html;
        }

        return $content;
    }

    /**
     * Render the rich in-content banner with logo
     */
    public function render_banner($title = "Unlock 50,000+ Mock Tests & PYQs on Testbook", $cta_label = "Claim Discount with Code: P39A74 →") {
        $logo_src   = $this->get_logo_src();
        $ref_url    = esc_url($this->get_referral_url());
        $code       = esc_html($this->get_coupon_code());

        ob_start();
        ?>
        <div class="thc-testbook-banner thc-testbook-banner-v2 not-prose" style="background: linear-gradient(135deg, #312e81 0%, #4338ca 50%, #3730a3 100%);
                    border-radius: 18px; padding: 24px; margin: 28px 0; border: 1px solid rgba(165, 180, 252, 0.35);
                    box-shadow: 0 12px 28px -6px rgba(49, 46, 129, 0.35); text-align: left; color: #ffffff;
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; position: relative; overflow: hidden;">
            
            <!-- Background Glow Elements -->
            <div style="position: absolute; right: -30px; top: -30px; width: 140px; height: 140px; background: rgba(99, 102, 241, 0.25); border-radius: 50%; filter: blur(30px); pointer-events: none;"></div>

            <div style="position: relative; z-index: 2;">
                <!-- Header: Official Logo + Partner Badge -->
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px; flex-wrap: wrap;">
                    <div class="testbook-pass-badge" style="background: #ffffff; padding: 6px 14px; border-radius: 10px; display: inline-flex; align-items: center; box-shadow: 0 2px 6px rgba(0,0,0,0.18);">
                        <img src="<?php echo esc_attr($logo_src); ?>" alt="Testbook Pass" style="height: 24px; width: auto; max-width: 140px; display: block; border: 0;" />
                    </div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);
                                color: #fde047; font-size: 11px; font-weight: 800; padding: 5px 12px; border-radius: 20px;
                                letter-spacing: 0.5px; text-transform: uppercase;">
                        <span style="display: inline-block; width: 6px; height: 6px; background: #34d399; border-radius: 50%;"></span>
                        <span>OFFICIAL PARTNER</span>
                        <span style="color: rgba(255,255,255,0.4);">•</span>
                        <span style="color: #6ee7b7;">EXTRA 10% OFF</span>
                    </div>
                </div>

                <!-- Title & Body Description -->
                <h3 style="color: #ffffff; font-size: 20px; font-weight: 800; margin: 0 0 8px; line-height: 1.35; letter-spacing: -0.2px;">
                    <?php echo esc_html($title); ?>
                </h3>
                <p style="color: #e0e7ff; font-size: 13px; margin: 0 0 16px; line-height: 1.55; max-width: 650px;">
                    India's #1 Test Series with exam-exact TCS iON interface, All India Ranks, percentiles and verified solutions for <strong>SSC CGL, CHSL, RRB NTPC, SBI/IBPS PO &amp; UPSC CSE Prelims</strong>.
                </p>

                <!-- Key Metrics & Proof Points -->
                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; font-size: 11px; color: #c7d2fe; margin-bottom: 16px; font-family: monospace;">
                    <span>⭐ <strong>4.8/5 Rating</strong></span>
                    <span>•</span>
                    <span>👥 <strong>1.5 Cr+ Aspirants</strong></span>
                    <span>•</span>
                    <span>📊 <strong>750+ Exams Covered</strong></span>
                </div>

                <!-- Coupon Code & Direct CTA Action -->
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; border-top: 1px solid rgba(255,255,255,0.15); padding-top: 16px;">
                    
                    <!-- Copyable Coupon Box -->
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.22); border-radius: 10px; padding: 6px 14px; text-align: center;">
                            <span style="display: block; font-size: 9px; color: #c7d2fe; text-transform: uppercase; font-family: monospace; letter-spacing: 0.5px;">Coupon Code:</span>
                            <span style="font-size: 16px; font-weight: 900; color: #fde047; font-family: monospace; letter-spacing: 1.5px;"><?php echo $code; ?></span>
                        </div>
                        <button type="button" onclick="thcCopyCode('<?php echo $code; ?>', this)" 
                                style="background: rgba(255,255,255,0.15); hover:background: rgba(255,255,255,0.25); color: #ffffff;
                                       border: 1px solid rgba(255,255,255,0.25); padding: 8px 12px; border-radius: 8px;
                                       font-size: 11px; font-weight: bold; cursor: pointer; transition: all 0.15s;">
                            📋 Copy
                        </button>
                    </div>

                    <!-- Direct Referral Button -->
                    <a href="<?php echo $ref_url; ?>" target="_blank" rel="nofollow sponsored" 
                       style="display: inline-flex; align-items: center; justify-content: center; gap: 8px;
                              background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: #0f172a;
                              font-weight: 800; padding: 12px 26px; border-radius: 12px; text-decoration: none;
                              font-size: 13px; box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35); transition: transform 0.15s;">
                        <span>🚀</span>
                        <span><?php echo esc_html($cta_label); ?></span>
                    </a>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Render compact card for sidebar or widget area
     */
    public function render_card() {
        $logo_src = $this->get_logo_src();
        $ref_url  = esc_url($this->get_referral_url());
        $code     = esc_html($this->get_coupon_code());

        ob_start();
        ?>
        <div class="thc-testbook-card" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
                    border-radius: 16px; padding: 18px; margin: 16px 0; border: 1px solid rgba(165, 180, 252, 0.3);
                    box-shadow: 0 8px 20px rgba(30, 27, 75, 0.3); color: #ffffff; text-align: left;
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div style="background: #ffffff; padding: 4px 10px; border-radius: 8px; display: inline-flex; align-items: center;">
                    <img src="<?php echo esc_attr($logo_src); ?>" alt="Testbook Pass" style="height: 18px; width: auto; display: block;" />
                </div>
                <span style="background: #f59e0b; color: #0f172a; font-size: 10px; font-weight: 800; padding: 2px 8px; border-radius: 6px; font-family: monospace;">EXTRA 10% OFF</span>
            </div>
            <h4 style="color: #ffffff; font-size: 14px; font-weight: 800; margin: 0 0 6px; line-height: 1.3;">
                50,000+ TCS iON Mocks &amp; PYQs
            </h4>
            <p style="color: #c7d2fe; font-size: 11px; margin: 0 0 12px; line-height: 1.45;">
                Official pattern test series for SSC CGL, RRB NTPC, Banking &amp; State PSCs.
            </p>
            <div style="background: rgba(255,255,255,0.1); border-radius: 8px; padding: 6px; text-align: center; margin-bottom: 12px; font-family: monospace; font-size: 11px;">
                <span style="color: #c7d2fe;">Coupon: </span><strong style="color: #fde047; font-weight: 900;"><?php echo $code; ?></strong>
            </div>
            <a href="<?php echo $ref_url; ?>" target="_blank" rel="nofollow sponsored"
               style="display: block; width: 100%; box-sizing: border-box; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
                      color: #0f172a; font-weight: 800; padding: 9px 12px; border-radius: 10px; text-align: center;
                      text-decoration: none; font-size: 12px; box-shadow: 0 3px 10px rgba(245, 158, 11, 0.3);">
                Claim Pass Pro Offer →
            </a>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Render inline badge with logo
     */
    public function render_badge() {
        $logo_src = $this->get_logo_src();
        $ref_url  = esc_url($this->get_referral_url());
        $code     = esc_html($this->get_coupon_code());

        ob_start();
        ?>
        <a href="<?php echo $ref_url; ?>" target="_blank" rel="nofollow sponsored" 
           style="display: inline-flex; align-items: center; gap: 8px; background: #ffffff; border: 1px solid #e2e8f0;
                  padding: 4px 10px; border-radius: 20px; text-decoration: none; vertical-align: middle; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <img src="<?php echo esc_attr($logo_src); ?>" alt="Testbook Pass" style="height: 16px; width: auto; display: block;" />
            <span style="background: #f59e0b; color: #0f172a; font-size: 10px; font-weight: 800; padding: 1px 6px; border-radius: 10px; font-family: monospace;">CODE: <?php echo $code; ?></span>
        </a>
        <?php
        return ob_get_clean();
    }

    public function shortcode_banner($atts) {
        $a = shortcode_atts(array(
            'title' => 'Unlock 50,000+ Mock Tests & PYQs on Testbook',
            'cta'   => 'Claim Discount with Code: P39A74 →'
        ), $atts);
        return $this->render_banner($a['title'], $a['cta']);
    }

    public function shortcode_card() {
        return $this->render_card();
    }

    public function shortcode_badge() {
        return $this->render_badge();
    }

    public function render_copy_script() {
        ?>
        <script>
        function thcCopyCode(code, btn) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(function() {
                    const orig = btn.innerHTML;
                    btn.innerHTML = '✓ Copied!';
                    btn.style.background = '#10b981';
                    setTimeout(function() {
                        btn.innerHTML = orig;
                        btn.style.background = '';
                    }, 2000);
                });
            } else {
                alert('Coupon code: ' + code);
            }
        }
        </script>
        <?php
    }

    /**
     * Dark Mode Callout Contrast CSS Overrides
     */
    public function render_global_fixes_css() {
        ?>
        <style id="thc-promoter-global-contrast-fixes">
        /* Dark Mode Editorial Callout Boxes Contrast Override */
        html.dark .entry-content div[style*="#e8f5e9"],
        .dark .entry-content div[style*="#e8f5e9"],
        html.dark .entry-content div[style*="rgb(232, 245, 233)"],
        .dark .entry-content div[style*="rgb(232, 245, 233)"] {
            background: rgba(6, 78, 59, 0.45) !important;
            border-left-color: #10b981 !important;
            border-radius: 8px !important;
            color: #ecfdf5 !important;
            border: 1px solid rgba(16, 185, 129, 0.3) !important;
            border-left: 4px solid #10b981 !important;
        }
        html.dark .entry-content div[style*="#e8f5e9"] *,
        .dark .entry-content div[style*="#e8f5e9"] * {
            color: #ecfdf5 !important;
        }
        html.dark .entry-content div[style*="#e8f5e9"] strong,
        .dark .entry-content div[style*="#e8f5e9"] strong,
        html.dark .entry-content div[style*="#e8f5e9"] b,
        .dark .entry-content div[style*="#e8f5e9"] b {
            color: #34d399 !important;
        }
        </style>
        <?php
    }

    /**
     * Admin Settings
     */
    public function register_admin_menu() {
        add_options_page(
            'Testbook Promo Settings',
            'Testbook Promo',
            'manage_options',
            'thc-testbook-promo',
            array($this, 'render_admin_page')
        );
    }

    public function register_settings() {
        register_setting('thc_testbook_promo_group', 'thc_testbook_auto_inject');
        register_setting('thc_testbook_promo_group', 'thc_testbook_position');
        register_setting('thc_testbook_promo_group', 'thc_testbook_referral_url');
        register_setting('thc_testbook_promo_group', 'thc_testbook_coupon_code');
    }

    public function render_admin_page() {
        ?>
        <div class="wrap">
            <h1>Testbook Pass Pro Promotion &amp; Ad Engine</h1>
            <p>Configure automated Testbook partner banner injection across your blog posts without touching or modifying your active theme.</p>
            
            <form method="post" action="options.php">
                <?php settings_fields('thc_testbook_promo_group'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Auto-Inject in Posts</th>
                        <td>
                            <label>
                                <input type="checkbox" name="thc_testbook_auto_inject" value="1" <?php checked('1', get_option('thc_testbook_auto_inject', '1')); ?> />
                                Automatically insert Testbook Pass graphic banner into single posts
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Banner Placement</th>
                        <td>
                            <select name="thc_testbook_position">
                                <option value="after_first_h2" <?php selected('after_first_h2', get_option('thc_testbook_position', 'after_first_h2')); ?>>After First &lt;h2&gt; Heading (Recommended)</option>
                                <option value="after_second_h2" <?php selected('after_second_h2', get_option('thc_testbook_position')); ?>>After Second &lt;h2&gt; Heading</option>
                                <option value="top" <?php selected('top', get_option('thc_testbook_position')); ?>>Top of Post Content</option>
                                <option value="bottom" <?php selected('bottom', get_option('thc_testbook_position')); ?>>Bottom of Post Content</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Testbook Referral URL</th>
                        <td>
                            <input type="url" name="thc_testbook_referral_url" value="<?php echo esc_attr($this->get_referral_url()); ?>" class="regular-text" />
                            <p class="description">Your affiliate invite link (Default: <code>https://testbook.com/invite/P39A74</code>)</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Discount Coupon Code</th>
                        <td>
                            <input type="text" name="thc_testbook_coupon_code" value="<?php echo esc_attr($this->get_coupon_code()); ?>" class="regular-text" />
                            <p class="description">Coupon code offering extra 10% discount (Default: <code>P39A74</code>)</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button('Save Promotion Settings'); ?>
            </form>

            <hr style="margin: 30px 0;" />
            <h2>Live Banner Preview</h2>
            <p>This is how the banner appears inside your posts:</p>
            <div style="max-width: 750px;">
                <?php echo $this->render_banner(); ?>
            </div>

            <hr style="margin: 30px 0;" />
            <h2>Available Shortcodes</h2>
            <ul>
                <li><code>[testbook_banner]</code> — Full-width graphic banner with logo, stats, and coupon.</li>
                <li><code>[testbook_card]</code> — Compact card ideal for sidebars or widget areas.</li>
                <li><code>[testbook_badge]</code> — Inline badge with logo and coupon.</li>
            </ul>
        </div>
        <?php
    }
}

// Initialize plugin
function thc_testbook_promoter_init() {
    return THC_Testbook_Promoter::get_instance();
}
add_action('plugins_loaded', 'thc_testbook_promoter_init');
