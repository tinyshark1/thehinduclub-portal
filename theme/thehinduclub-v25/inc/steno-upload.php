<?php
/**
 * The Hindu Club — Handwritten Shorthand Upload & Review Submissions (Entry 9 S5)
 *
 * Implements:
 * 1. Private CPT 'steno_submission' (non-public, excluded from search and sitemaps).
 * 2. Multi-file upload validator: JPG/PNG/WebP/PDF, max 5 MB each, max 3 files.
 * 3. Privacy & security: image re-encoding to strip EXIF/GPS metadata, rate limit (5/day/IP),
 *    honeypot anti-spam, private token URL (/steno-upload/result/<token>/) with noindex.
 * 4. Secure storage in wp-content/uploads/steno-submissions/ with .htaccess deny,
 *    and automated 30-day deletion via WP Cron.
 * 5. WP Admin manual review meta box (score + mistakes).
 * 6. Future AI hook: thehinduclub_steno_review_submission($submission_id).
 *
 * @package TheHinduClub
 * @version 2.5.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register private CPT 'steno_submission'
 */
function thehinduclub_register_steno_submission_cpt() {
    $labels = array(
        'name'               => _x('Shorthand Submissions', 'post type general name', 'thehinduclub-v25'),
        'singular_name'      => _x('Shorthand Submission', 'post type singular name', 'thehinduclub-v25'),
        'menu_name'          => _x('Uploads Review', 'admin menu', 'thehinduclub-v25'),
        'all_items'          => __('All Submissions', 'thehinduclub-v25'),
        'edit_item'          => __('Review Submission', 'thehinduclub-v25'),
        'view_item'          => __('View Submission', 'thehinduclub-v25'),
        'search_items'       => __('Search Submissions', 'thehinduclub-v25'),
        'not_found'          => __('No submissions found.', 'thehinduclub-v25'),
    );

    $args = array(
        'labels'              => $labels,
        'public'              => false, // Strictly private
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => 'edit.php?post_type=steno_passage',
        'query_var'           => false,
        'rewrite'             => false,
        'capability_type'     => 'post',
        'has_archive'         => false,
        'hierarchical'        => false,
        'menu_position'       => null,
        'supports'            => array('title'),
        'exclude_from_search' => true,
        'show_in_rest'        => false,
    );

    register_post_type('steno_submission', $args);
}
if (function_exists('add_action')) {
    add_action('init', 'thehinduclub_register_steno_submission_cpt');
}

/**
 * Single hook for the future AI reviewer.
 * Returns 'coming_soon' until free multimodal model integration is live.
 *
 * @param int $submission_id
 * @return array
 */
function thehinduclub_steno_review_submission($submission_id) {
    return array(
        'status'   => 'coming_soon',
        'score'    => null,
        'mistakes' => array(),
    );
}

/**
 * Base directory for secure local submissions
 */
function thehinduclub_steno_get_upload_dir() {
    $upload_dir = wp_upload_dir();
    $base = $upload_dir['basedir'] . '/steno-submissions';
    if (!file_exists($base)) {
        wp_mkdir_p($base);
        // Place protective .htaccess preventing direct public HTTP downloads
        $htaccess = $base . '/.htaccess';
        if (!file_exists($htaccess)) {
            @file_put_contents($htaccess, "Deny from all\n");
        }
    }
    return $base;
}

/**
 * Handle secure shorthand notebook file upload
 *
 * @param array $files $_FILES array
 * @param array $meta Candidate metadata
 * @return array Result array with success, token, or error
 */
function thehinduclub_handle_steno_upload($files, $meta = array()) {
    // 1. Honeypot Anti-Spam Check
    if (!empty($_POST['steno_hp_field'])) {
        return array('success' => false, 'error' => 'Spam detected.');
    }

    // 2. WP Nonce Check
    if (empty($_POST['steno_upload_nonce']) || !wp_verify_nonce($_POST['steno_upload_nonce'], 'thehinduclub_steno_upload')) {
        return array('success' => false, 'error' => 'Security token expired. Please refresh the page.');
    }

    // 3. IP Rate Limiting (Max 5 uploads per IP per day)
    $ip = sanitize_text_field($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
    $rate_key = 'thc_steno_up_' . md5($ip);
    $current_count = (int) get_transient($rate_key);
    if ($current_count >= 5) {
        return array('success' => false, 'error' => 'Daily upload limit reached (5 uploads per day). Please try again tomorrow.');
    }

    // 4. File Count & Validation
    if (empty($files['name']) || !is_array($files['name'])) {
        return array('success' => false, 'error' => 'No files selected for upload.');
    }

    $file_count = count(array_filter($files['name']));
    if ($file_count === 0) {
        return array('success' => false, 'error' => 'Please upload at least one image or PDF of your shorthand notes.');
    }
    if ($file_count > 3) {
        return array('success' => false, 'error' => 'Maximum 3 files allowed per submission.');
    }

    $upload_dir = thehinduclub_steno_get_upload_dir();
    $allowed_mimes = array(
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'pdf'  => 'application/pdf',
    );

    $saved_files = array();

    for ($i = 0; $i < count($files['name']); $i++) {
        if (empty($files['name'][$i])) {
            continue;
        }

        $tmp_name = $files['tmp_name'][$i];
        $size     = $files['size'][$i];
        $orig_name = sanitize_file_name($files['name'][$i]);

        // Max 5 MB per file
        if ($size > 5 * 1024 * 1024) {
            return array('success' => false, 'error' => "File '{$orig_name}' exceeds 5 MB limit.");
        }

        // Verify MIME type using finfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmp_name);
        finfo_close($finfo);

        if (!in_array($mime, $allowed_mimes, true)) {
            return array('success' => false, 'error' => "Invalid file type '{$mime}' for '{$orig_name}'. Only JPG, PNG, WebP, and PDF allowed.");
        }

        $ext = pathinfo($orig_name, PATHINFO_EXTENSION);
        $random_name = 'sub_' . bin2hex(random_bytes(10)) . '.' . strtolower($ext);
        $target_path = $upload_dir . '/' . $random_name;

        // Image sanitization: Re-encode with GD to strip EXIF/GPS metadata
        if (strpos($mime, 'image/') === 0 && function_exists('imagecreatefromstring')) {
            $raw_data = file_get_contents($tmp_name);
            $img = @imagecreatefromstring($raw_data);
            if ($img !== false) {
                if ($mime === 'image/jpeg') {
                    imagejpeg($img, $target_path, 88);
                } elseif ($mime === 'image/png') {
                    imagepng($img, $target_path, 8);
                } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
                    imagewebp($img, $target_path, 85);
                } else {
                    imagejpeg($img, $target_path, 88);
                }
                imagedestroy($img);
            } else {
                if (!@move_uploaded_file($tmp_name, $target_path)) {
                    @copy($tmp_name, $target_path);
                }
            }
        } else {
            // PDF or fallback move
            if (!@move_uploaded_file($tmp_name, $target_path)) {
                @copy($tmp_name, $target_path);
            }
        }

        $saved_files[] = array(
            'filename'  => $random_name,
            'orig_name' => $orig_name,
            'path'      => $target_path,
            'mime'      => $mime,
            'size'      => filesize($target_path),
        );
    }

    // 5. Create CPT Record with Private Token
    $token = bin2hex(random_bytes(16));
    $passage_id = isset($meta['passage_id']) ? (int)$meta['passage_id'] : 0;
    $candidate_name = !empty($meta['name']) ? sanitize_text_field($meta['name']) : 'Anonymous Aspirant';
    $typed_transcription = !empty($meta['transcription']) ? sanitize_textarea_field($meta['transcription']) : '';

    $post_id = wp_insert_post(array(
        'post_type'   => 'steno_submission',
        'post_title'  => "Submission #{$token} — {$candidate_name}",
        'post_status' => 'publish', // Stored under private CPT
    ));

    if (is_wp_error($post_id)) {
        return array('success' => false, 'error' => 'Database error while saving submission.');
    }

    update_post_meta($post_id, '_steno_sub_token', $token);
    update_post_meta($post_id, '_steno_sub_passage_id', $passage_id);
    update_post_meta($post_id, '_steno_sub_candidate', $candidate_name);
    update_post_meta($post_id, '_steno_sub_transcription', $typed_transcription);
    update_post_meta($post_id, '_steno_sub_files', $saved_files);
    update_post_meta($post_id, '_steno_sub_status', 'pending_review');
    update_post_meta($post_id, '_steno_sub_review_score', null);
    update_post_meta($post_id, '_steno_sub_review_mistakes', array());
    update_post_meta($post_id, '_steno_sub_reviewer', null);
    update_post_meta($post_id, '_steno_sub_submitted_at', current_time('mysql'));

    // Increment rate limit transient (expires in 24 hours)
    set_transient($rate_key, $current_count + 1, DAY_IN_SECONDS);

    return array(
        'success'       => true,
        'submission_id' => $post_id,
        'token'         => $token,
        'redirect_url'  => home_url('/steno-upload/result/' . $token . '/'),
    );
}

/**
 * Register rewrite rule for private result URL
 */
function thehinduclub_steno_upload_rewrites() {
    add_rewrite_rule(
        '^steno-upload/result/([a-f0-9]{32})/?$',
        'index.php?steno_token=$matches[1]',
        'top'
    );
}
if (function_exists('add_action')) {
    add_action('init', 'thehinduclub_steno_upload_rewrites');
}

function thehinduclub_steno_upload_query_vars($vars) {
    $vars[] = 'steno_token';
    return $vars;
}
if (function_exists('add_filter')) {
    add_filter('query_vars', 'thehinduclub_steno_upload_query_vars');
}

/**
 * Route /steno-upload/ and /steno-upload/result/<token>/ to page-steno-upload.php
 */
function thehinduclub_steno_upload_template_include($template) {
    $token = function_exists('get_query_var') ? get_query_var('steno_token') : '';
    $uri = isset($_SERVER['REQUEST_URI']) ? trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') : '';
    if ($token || $uri === 'steno-upload' || strpos($uri, 'steno-upload/result') === 0) {
        if (function_exists('locate_template')) {
            $upload_tpl = locate_template(array('page-steno-upload.php'));
            if ($upload_tpl) {
                return $upload_tpl;
            }
        }
        $fallback = (function_exists('get_template_directory') ? get_template_directory() : __DIR__ . '/..') . '/page-steno-upload.php';
        if (file_exists($fallback)) {
            return $fallback;
        }
    }
    return $template;
}
if (function_exists('add_filter')) {
    add_filter('template_include', 'thehinduclub_steno_upload_template_include');
}

/**
 * Retrieve submission by token
 *
 * @param string $token
 * @return WP_Post|null
 */
function thehinduclub_get_steno_submission_by_token($token) {
    if (!is_string($token) || strlen($token) !== 32) {
        return null;
    }

    $q = new WP_Query(array(
        'post_type'      => 'steno_submission',
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'meta_query'     => array(
            array(
                'key'   => '_steno_sub_token',
                'value' => sanitize_text_field($token),
            ),
        ),
    ));

    return $q->have_posts() ? $q->posts[0] : null;
}

/**
 * WP Cron daily cleanup: prune submissions older than 30 days
 */
function thehinduclub_steno_prune_old_submissions() {
    $threshold = date('Y-m-d H:i:s', strtotime('-30 days'));
    
    $q = new WP_Query(array(
        'post_type'      => 'steno_submission',
        'post_status'    => 'any',
        'posts_per_page' => 50,
        'date_query'     => array(
            array(
                'before' => $threshold,
            ),
        ),
    ));

    if ($q->have_posts()) {
        foreach ($q->posts as $post) {
            $files = get_post_meta($post->ID, '_steno_sub_files', true);
            if (is_array($files)) {
                foreach ($files as $f) {
                    if (!empty($f['path']) && file_exists($f['path'])) {
                        @unlink($f['path']);
                    }
                }
            }
            wp_delete_post($post->ID, true);
        }
    }
}
if (function_exists('add_action')) {
    add_action('thehinduclub_steno_prune_submissions_cron', 'thehinduclub_steno_prune_old_submissions');
}

if (function_exists('wp_next_scheduled') && function_exists('wp_schedule_event')) {
    if (!wp_next_scheduled('thehinduclub_steno_prune_submissions_cron')) {
        wp_schedule_event(time(), 'daily', 'thehinduclub_steno_prune_submissions_cron');
    }
}

/**
 * Admin meta box for manual review
 */
function thehinduclub_steno_add_review_meta_box() {
    if (function_exists('add_meta_box')) {
        add_meta_box(
            'steno_submission_review_box',
            'Handwritten Shorthand Evaluation & Review',
            'thehinduclub_render_steno_review_meta_box',
            'steno_submission',
            'normal',
            'high'
        );
    }
}
if (function_exists('add_action')) {
    add_action('add_meta_boxes', 'thehinduclub_steno_add_review_meta_box');
}

function thehinduclub_render_steno_review_meta_box($post) {
    wp_nonce_field('thehinduclub_save_steno_review', 'steno_review_nonce');

    $token        = get_post_meta($post->ID, '_steno_sub_token', true);
    $passage_id   = get_post_meta($post->ID, '_steno_sub_passage_id', true);
    $candidate    = get_post_meta($post->ID, '_steno_sub_candidate', true);
    $transcript   = get_post_meta($post->ID, '_steno_sub_transcription', true);
    $files        = get_post_meta($post->ID, '_steno_sub_files', true);
    $status       = get_post_meta($post->ID, '_steno_sub_status', true) ?: 'pending_review';
    $score        = get_post_meta($post->ID, '_steno_sub_review_score', true);
    $reviewer     = get_post_meta($post->ID, '_steno_sub_reviewer', true);
    $mistakes     = get_post_meta($post->ID, '_steno_sub_review_mistakes', true) ?: array();
    ?>
    <div style="font-family: monospace; font-size: 13px; line-height: 1.6;">
      <p><strong>Candidate:</strong> <?php echo esc_html($candidate); ?> | <strong>Passage ID:</strong> <?php echo esc_html($passage_id); ?></p>
      <p><strong>Private Result Token:</strong> <code><?php echo esc_html($token); ?></code></p>
      <p><strong>Result URL:</strong> <a href="<?php echo esc_url(home_url('/steno-upload/result/' . $token . '/')); ?>" target="_blank"><?php echo esc_html(home_url('/steno-upload/result/' . $token . '/')); ?></a></p>

      <hr style="margin: 15px 0;">

      <h4>Uploaded Shorthand Notebook Pages (<?php echo is_array($files) ? count($files) : 0; ?>)</h4>
      <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <?php if (!empty($files) && is_array($files)): ?>
          <?php foreach ($files as $f): ?>
            <div style="border: 1px solid #ccc; padding: 10px; border-radius: 6px; background: #fafafa;">
              <?php if (strpos($f['mime'], 'image/') === 0): ?>
                <img src="<?php echo esc_url(home_url('/wp-admin/admin-ajax.php?action=thc_view_steno_file&file=' . urlencode($f['filename']))); ?>" style="max-width: 200px; max-height: 200px; object-fit: contain; display: block; margin-bottom: 5px;">
              <?php else: ?>
                <div style="padding: 20px; font-weight: bold;">[PDF Document]</div>
              <?php endif; ?>
              <span style="font-size: 11px;"><?php echo esc_html($f['orig_name']); ?></span>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No files uploaded.</p>
        <?php endif; ?>
      </div>

      <hr style="margin: 15px 0;">

      <h4>Candidate's Typed Transcription</h4>
      <textarea readonly style="width: 100%; height: 100px; background: #f5f5f5; font-family: monospace;"><?php echo esc_textarea($transcript); ?></textarea>

      <hr style="margin: 15px 0;">

      <h4>Teacher / Evaluator Review</h4>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
        <div>
          <label style="display: block; font-weight: bold; margin-bottom: 4px;">Review Status:</label>
          <select name="steno_review_status" style="width: 100%;">
            <option value="pending_review" <?php selected($status, 'pending_review'); ?>>Pending Review (Coming Soon)</option>
            <option value="reviewed" <?php selected($status, 'reviewed'); ?>>Reviewed &amp; Scored</option>
          </select>
        </div>
        <div>
          <label style="display: block; font-weight: bold; margin-bottom: 4px;">Score out of 100:</label>
          <input type="number" min="0" max="100" name="steno_review_score" value="<?php echo esc_attr($score ?? ''); ?>" placeholder="e.g. 92" style="width: 100%;">
        </div>
      </div>

      <div style="margin-top: 15px;">
        <label style="display: block; font-weight: bold; margin-bottom: 4px;">Mistakes to Fix (JSON array or line-separated list of errors):</label>
        <textarea name="steno_review_mistakes" placeholder="[{&quot;wrong&quot;:&quot;parliment&quot;, &quot;correct&quot;:&quot;parliament&quot;, &quot;note&quot;:&quot;spelling error&quot;}]" style="width: 100%; height: 80px; font-family: monospace;"><?php echo esc_textarea(is_array($mistakes) ? json_encode($mistakes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : $mistakes); ?></textarea>
      </div>

      <div style="margin-top: 15px;">
        <label style="display: block; font-weight: bold; margin-bottom: 4px;">Reviewer Name / Title:</label>
        <input type="text" name="steno_reviewer" value="<?php echo esc_attr($reviewer ?: 'Senior Evaluator'); ?>" style="width: 100%;">
      </div>
    </div>
    <?php
}

function thehinduclub_save_steno_review($post_id) {
    if (!isset($_POST['steno_review_nonce']) || !wp_verify_nonce($_POST['steno_review_nonce'], 'thehinduclub_save_steno_review')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['steno_review_status'])) {
        update_post_meta($post_id, '_steno_sub_status', sanitize_text_field($_POST['steno_review_status']));
    }
    if (isset($_POST['steno_review_score']) && $_POST['steno_review_score'] !== '') {
        update_post_meta($post_id, '_steno_sub_review_score', (int)$_POST['steno_review_score']);
    }
    if (isset($_POST['steno_reviewer'])) {
        update_post_meta($post_id, '_steno_sub_reviewer', sanitize_text_field($_POST['steno_reviewer']));
    }
    if (isset($_POST['steno_review_mistakes'])) {
        $raw = stripslashes(trim($_POST['steno_review_mistakes']));
        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            update_post_meta($post_id, '_steno_sub_review_mistakes', $decoded);
        } else {
            // Split by lines
            $lines = array_filter(array_map('trim', explode("\n", $raw)));
            $parsed = array();
            foreach ($lines as $l) {
                $parsed[] = array('note' => $l);
            }
            update_post_meta($post_id, '_steno_sub_review_mistakes', $parsed);
        }
    }
    update_post_meta($post_id, '_steno_sub_reviewed_at', current_time('mysql'));
}
if (function_exists('add_action')) {
    add_action('save_post_steno_submission', 'thehinduclub_save_steno_review');
}
