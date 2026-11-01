<?php
/**
 * Cloudflare R2 PDF & Asset Storage Engine (P3-1)
 *
 * Implements S3-compatible SigV4 server-side signing for Cloudflare R2.
 * Serves media through https://cdn.thehindu.club/ with zero egress fees.
 * Never exposes credentials to client-side browsers.
 *
 * @package TheHinduClub
 * @version 2.3.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Retrieve Cloudflare R2 credentials and configuration.
 * Reads constants set in wp-config.php (or environment variables).
 * Missing endpoint is treated as not configured (no hardcoded account fallback).
 *
 * @return array
 */
function thehinduclub_r2_config() {
    $access_key = defined('R2_ACCESS_KEY_ID') ? R2_ACCESS_KEY_ID : getenv('R2_ACCESS_KEY_ID');
    $secret_key = defined('R2_SECRET_ACCESS_KEY') ? R2_SECRET_ACCESS_KEY : getenv('R2_SECRET_ACCESS_KEY');
    $bucket     = defined('R2_BUCKET') ? R2_BUCKET : (getenv('R2_BUCKET') ?: 'thehinduclub-assets');
    $public_url = defined('R2_PUBLIC_URL') ? R2_PUBLIC_URL : (getenv('R2_PUBLIC_URL') ?: 'https://cdn.thehindu.club');

    $endpoint = '';
    if (defined('R2_ENDPOINT') && R2_ENDPOINT) {
        $endpoint = rtrim(R2_ENDPOINT, '/');
    } elseif (getenv('R2_ENDPOINT')) {
        $endpoint = rtrim(getenv('R2_ENDPOINT'), '/');
    } elseif (defined('R2_ACCOUNT_ID') && R2_ACCOUNT_ID) {
        $endpoint = 'https://' . trim(R2_ACCOUNT_ID) . '.r2.cloudflarestorage.com';
    } elseif (getenv('R2_ACCOUNT_ID')) {
        $endpoint = 'https://' . trim(getenv('R2_ACCOUNT_ID')) . '.r2.cloudflarestorage.com';
    } else {
        $endpoint = ''; // Removed hardcoded account fallback; treated as not configured.
    }

    return array(
        'access_key' => $access_key ? trim($access_key) : '',
        'secret_key' => $secret_key ? trim($secret_key) : '',
        'bucket'     => $bucket ? trim($bucket) : 'thehinduclub-assets',
        'public_url' => rtrim($public_url ? trim($public_url) : 'https://cdn.thehindu.club', '/'),
        'endpoint'   => $endpoint,
    );
}

/**
 * Check whether R2 credentials are fully configured.
 * Requires access key, secret key, bucket, and endpoint.
 *
 * @return bool
 */
function thehinduclub_r2_is_configured() {
    $cfg = thehinduclub_r2_config();
    return !empty($cfg['access_key']) && !empty($cfg['secret_key']) && !empty($cfg['bucket']) && !empty($cfg['endpoint']);
}

/**
 * Construct an RFC 3986 canonical URI path so signatures and HTTP URLs match identically.
 *
 * @param string $bucket Bucket name
 * @param string $key Object key
 * @return string Encoded canonical URI (e.g. '/bucket/pdfs/my%20file.pdf')
 */
function thehinduclub_r2_canonical_uri($bucket, $key) {
    $parts = explode('/', ltrim($key, '/'));
    $encoded = array();
    foreach ($parts as $p) {
        $encoded[] = rawurlencode(rawurldecode($p));
    }
    return '/' . rawurlencode($bucket) . '/' . implode('/', $encoded);
}

/**
 * Resolve public CDN delivery URL for a given object key.
 *
 * @param string $key Relative object key (e.g. 'pdfs/2026/10/editorial.pdf')
 * @return string Full public CDN URL (https://cdn.thehindu.club/...)
 */
function thehinduclub_r2_get_public_url($key) {
    $cfg = thehinduclub_r2_config();
    return $cfg['public_url'] . '/' . ltrim($key, '/');
}

/**
 * Generate AWS Signature Version 4 (SigV4) headers for an S3-compatible request.
 *
 * @param string $method HTTP method (GET, PUT, DELETE, HEAD)
 * @param string $canonical_uri Request URI path (e.g. '/thehinduclub-assets/pdfs/file.pdf')
 * @param string $payload Request body string (binary or text)
 * @param array  $extra_headers Key-value array of additional headers (e.g. Content-Type)
 * @param int|null $timestamp Unix timestamp for testing
 * @return array Key-value array of headers including Authorization and x-amz-date
 */
function thehinduclub_r2_sign_request($method, $canonical_uri, $payload = '', $extra_headers = array(), $timestamp = null) {
    $cfg = thehinduclub_r2_config();
    $timestamp = $timestamp !== null ? $timestamp : time();

    $amz_date   = gmdate('Ymd\THis\Z', $timestamp);
    $date_stamp = gmdate('Ymd', $timestamp);
    $region     = 'auto';
    $service    = 's3';

    // Parse host from endpoint
    $parsed_endpoint = parse_url($cfg['endpoint']);
    $host = $parsed_endpoint['host'] ?? '';
    if (empty($host)) {
        return array();
    }

    $payload_hash = hash('sha256', $payload);

    // Prepare headers to sign
    $canonical_headers_map = array(
        'host'                 => strtolower(trim($host)),
        'x-amz-content-sha256' => $payload_hash,
        'x-amz-date'           => $amz_date,
    );

    foreach ($extra_headers as $k => $v) {
        $canonical_headers_map[strtolower(trim($k))] = trim($v);
    }

    ksort($canonical_headers_map);

    $canonical_headers_str = '';
    $signed_headers_arr    = array();
    foreach ($canonical_headers_map as $header_name => $header_val) {
        $canonical_headers_str .= $header_name . ':' . $header_val . "\n";
        $signed_headers_arr[]   = $header_name;
    }
    $signed_headers_str = implode(';', $signed_headers_arr);

    // Normalize canonical URI path
    $uri_parts = explode('/', $canonical_uri);
    $encoded_parts = array();
    foreach ($uri_parts as $part) {
        $encoded_parts[] = rawurlencode(rawurldecode($part));
    }
    $normalized_uri = implode('/', $encoded_parts);
    if (empty($normalized_uri)) {
        $normalized_uri = '/';
    }

    // Canonical request
    $canonical_request = strtoupper($method) . "\n"
        . $normalized_uri . "\n"
        . "" . "\n" // canonical query string
        . $canonical_headers_str . "\n"
        . $signed_headers_str . "\n"
        . $payload_hash;

    $credential_scope = $date_stamp . '/' . $region . '/' . $service . '/aws4_request';
    $string_to_sign   = "AWS4-HMAC-SHA256\n"
        . $amz_date . "\n"
        . $credential_scope . "\n"
        . hash('sha256', $canonical_request);

    // Calculate signing key
    $kSecret  = 'AWS4' . $cfg['secret_key'];
    $kDate    = hash_hmac('sha256', $date_stamp, $kSecret, true);
    $kRegion  = hash_hmac('sha256', $region, $kDate, true);
    $kService = hash_hmac('sha256', $service, $kRegion, true);
    $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);

    $signature = hash_hmac('sha256', $string_to_sign, $kSigning);

    $auth_header = "AWS4-HMAC-SHA256 Credential=" . $cfg['access_key'] . '/' . $credential_scope
        . ", SignedHeaders=" . $signed_headers_str
        . ", Signature=" . $signature;

    $out_headers = array();
    foreach ($canonical_headers_map as $hn => $hv) {
        $out_headers[$hn] = $hv;
    }
    $out_headers['Authorization'] = $auth_header;

    return $out_headers;
}

/**
 * Upload an arbitrary object (binary or text) to Cloudflare R2 via S3-compatible PUT.
 *
 * @param string $destination_key Object key inside bucket (e.g. 'pdfs/2026/10/summary.pdf')
 * @param string $content Raw file content / binary stream
 * @param string $content_type MIME content type (e.g. 'application/pdf')
 * @return string|WP_Error Public CDN URL on success, or WP_Error on failure
 */
function thehinduclub_r2_put_object($destination_key, $content, $content_type = 'application/pdf') {
    if (!thehinduclub_r2_is_configured()) {
        return new WP_Error('r2_not_configured', 'Cloudflare R2 configuration is incomplete (R2_ACCESS_KEY_ID, R2_SECRET_ACCESS_KEY, R2_BUCKET, R2_ACCOUNT_ID/R2_ENDPOINT required).');
    }

    $cfg = thehinduclub_r2_config();
    $clean_key = ltrim($destination_key, '/');
    $uri = thehinduclub_r2_canonical_uri($cfg['bucket'], $clean_key);
    $url = $cfg['endpoint'] . $uri;

    $headers = thehinduclub_r2_sign_request('PUT', $uri, $content, array(
        'Content-Type' => $content_type,
    ));

    if (empty($headers)) {
        return new WP_Error('r2_sign_failed', 'Failed to generate SigV4 signing headers for R2 request.');
    }

    if (function_exists('wp_remote_request')) {
        $response = wp_remote_request($url, array(
            'method'    => 'PUT',
            'headers'   => $headers,
            'body'      => $content,
            'timeout'   => 45,
            'sslverify' => true,
        ));

        if (is_wp_error($response)) {
            return $response;
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code >= 200 && $code < 300) {
            return thehinduclub_r2_get_public_url($clean_key);
        }

        $body = wp_remote_retrieve_body($response);
        $clean_body = trim(strip_tags((string)$body));
        $err_msg = 'R2 upload failed with HTTP ' . $code . ($clean_body !== '' ? ': ' . $clean_body : '');
        return new WP_Error('r2_upload_failed', $err_msg);
    } else {
        return new WP_Error('r2_http_api_unavailable', 'WordPress HTTP API (wp_remote_request) is unavailable.');
    }
}

/**
 * Delete an object from Cloudflare R2 via S3-compatible DELETE.
 *
 * @param string $destination_key Object key inside bucket
 * @return bool|WP_Error True on success, or WP_Error on failure
 */
function thehinduclub_r2_delete_object($destination_key) {
    if (!thehinduclub_r2_is_configured()) {
        return new WP_Error('r2_not_configured', 'Cloudflare R2 configuration is incomplete.');
    }

    $cfg = thehinduclub_r2_config();
    $clean_key = ltrim($destination_key, '/');
    $uri = thehinduclub_r2_canonical_uri($cfg['bucket'], $clean_key);
    $url = $cfg['endpoint'] . $uri;

    $headers = thehinduclub_r2_sign_request('DELETE', $uri, '');

    if (empty($headers)) {
        return new WP_Error('r2_sign_failed', 'Failed to generate SigV4 signing headers for R2 request.');
    }

    if (function_exists('wp_remote_request')) {
        $response = wp_remote_request($url, array(
            'method'    => 'DELETE',
            'headers'   => $headers,
            'timeout'   => 30,
            'sslverify' => true,
        ));

        if (is_wp_error($response)) {
            return $response;
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code >= 200 && $code < 300) {
            return true;
        }

        $body = wp_remote_retrieve_body($response);
        $clean_body = trim(strip_tags((string)$body));
        $err_msg = 'R2 delete failed with HTTP ' . $code . ($clean_body !== '' ? ': ' . $clean_body : '');
        return new WP_Error('r2_delete_failed', $err_msg);
    } else {
        return new WP_Error('r2_http_api_unavailable', 'WordPress HTTP API (wp_remote_request) is unavailable.');
    }
}

/**
 * High-level helper: Upload a PDF file to Cloudflare R2 and return its cdn.thehindu.club URL.
 * Accepts either a local file path or raw binary string.
 *
 * Enforces strict validation:
 * - Rejects path traversal sequences (..) in filenames and paths.
 * - Requires a .pdf extension.
 * - Validates PDF binary signature (%PDF-).
 *
 * @param string $file_path_or_content Path to local PDF file, or binary string
 * @param string|null $destination_key Optional destination path in bucket (e.g. 'pdfs/daily-2026-10-25.pdf')
 * @return string|WP_Error Public CDN URL on success (e.g. 'https://cdn.thehindu.club/pdfs/...'), or WP_Error
 */
function thehinduclub_r2_upload_pdf($file_path_or_content, $destination_key = null) {
    if ($destination_key !== null && strpos($destination_key, '..') !== false) {
        return new WP_Error('r2_invalid_destination', 'Path traversal sequences (..) are not permitted in destination key.');
    }

    $content = '';
    if (is_string($file_path_or_content) && file_exists($file_path_or_content) && is_file($file_path_or_content)) {
        if (strpos($file_path_or_content, '..') !== false) {
            return new WP_Error('r2_invalid_path', 'Path traversal sequences (..) are not permitted in file path.');
        }
        $content = file_get_contents($file_path_or_content);
        if ($destination_key === null) {
            $filename = basename($file_path_or_content);
            $destination_key = 'pdfs/' . date('Y/m') . '/' . sanitize_file_name($filename);
        }
    } else {
        $content = $file_path_or_content;
    }

    if (empty($content)) {
        return new WP_Error('r2_empty_file', 'Cannot upload empty PDF file to R2.');
    }

    if ($destination_key === null || trim($destination_key) === '') {
        $destination_key = 'pdfs/' . date('Y/m') . '/document-' . time() . '.pdf';
    }

    // Require a .pdf extension
    $ext = strtolower(pathinfo($destination_key, PATHINFO_EXTENSION));
    if ($ext !== 'pdf') {
        return new WP_Error('r2_invalid_extension', 'File destination key must have a .pdf extension.');
    }

    // Check that file really is a PDF (%PDF- magic signature)
    if (strncmp($content, '%PDF-', 5) !== 0) {
        return new WP_Error('r2_invalid_pdf_signature', 'File content is not a valid PDF document (missing %PDF- signature).');
    }

    return thehinduclub_r2_put_object($destination_key, $content, 'application/pdf');
}

/**
 * Diagnostic runner: Uploads a tiny test file to R2, verifies public URL generation,
 * and immediately deletes the test file.
 *
 * @return array Diagnostic result array with 'success', 'message', 'public_url', etc.
 */
function thehinduclub_r2_run_diagnostic_test() {
    if (!thehinduclub_r2_is_configured()) {
        $cfg = thehinduclub_r2_config();
        $missing = array();
        if (empty($cfg['access_key'])) $missing[] = 'R2_ACCESS_KEY_ID';
        if (empty($cfg['secret_key'])) $missing[] = 'R2_SECRET_ACCESS_KEY';
        if (empty($cfg['bucket']))     $missing[] = 'R2_BUCKET';
        if (empty($cfg['endpoint']))   $missing[] = 'R2_ACCOUNT_ID or R2_ENDPOINT';

        return array(
            'success' => false,
            'message' => 'Missing R2 configuration constants in wp-config.php: ' . implode(', ', $missing) . '.',
        );
    }

    $test_id = 'test-' . time() . '-' . wp_generate_password(6, false, false);
    $test_key = 'tests/diagnostic-' . $test_id . '.txt';
    $test_content = "The Hindu Club Cloudflare R2 Diagnostic Check\nTimestamp: " . gmdate('c') . "\nID: " . $test_id;

    $start_time = microtime(true);

    // 1. Upload test object
    $put_res = thehinduclub_r2_put_object($test_key, $test_content, 'text/plain');
    if (is_wp_error($put_res)) {
        return array(
            'success' => false,
            'message' => 'Upload failed: ' . $put_res->get_error_message(),
        );
    }

    $public_url = is_string($put_res) ? $put_res : thehinduclub_r2_get_public_url($test_key);

    // 2. Delete test object immediately
    $del_res = thehinduclub_r2_delete_object($test_key);
    $elapsed = round((microtime(true) - $start_time) * 1000);

    if (is_wp_error($del_res)) {
        return array(
            'success'    => false,
            'message'    => 'Uploaded successfully but deletion failed: ' . $del_res->get_error_message(),
            'public_url' => $public_url,
        );
    }

    return array(
        'success'     => true,
        'message'     => 'Cloudflare R2 connection healthy! Successfully uploaded test file to ' . esc_url($public_url) . ' and deleted cleanly in ' . $elapsed . 'ms.',
        'public_url'  => $public_url,
        'test_key'    => $test_key,
        'duration_ms' => $elapsed,
    );
}

/**
 * Register WP Admin page: Tools > R2 Storage
 */
function thehinduclub_r2_register_admin_page() {
    add_management_page(
        __('Cloudflare R2 Storage', 'thehinduclub-v25'),
        __('THC R2 Storage', 'thehinduclub-v25'),
        'manage_options',
        'thc-r2-storage',
        'thehinduclub_r2_render_admin_page'
    );
}
add_action('admin_menu', 'thehinduclub_r2_register_admin_page');

/**
 * AJAX handler: Test R2 connection by uploading and deleting a test file.
 */
function thehinduclub_r2_ajax_test_connection() {
    check_ajax_referer('thc_r2_test_nonce', 'nonce');

    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Forbidden: insufficient permissions.'), 403);
    }

    $result = thehinduclub_r2_run_diagnostic_test();
    if ($result['success']) {
        wp_send_json_success($result);
    } else {
        wp_send_json_error($result);
    }
}
add_action('wp_ajax_thehinduclub_r2_test_connection', 'thehinduclub_r2_ajax_test_connection');

/**
 * Render WP Admin screen: Tools > R2 Storage
 */
function thehinduclub_r2_render_admin_page() {
    if (!current_user_can('manage_options')) {
        wp_die(
            __('You do not have sufficient permissions to access this page.', 'thehinduclub-v25'),
            __('Unauthorized', 'thehinduclub-v25'),
            array('response' => 403)
        );
    }

    $cfg = thehinduclub_r2_config();
    $is_configured = thehinduclub_r2_is_configured();

    // Mask sensitive keys for safe display (never expose secret key to browser)
    $masked_key = !empty($cfg['access_key']) 
        ? substr($cfg['access_key'], 0, 4) . '••••••••' . substr($cfg['access_key'], -4) 
        : '<span style="color:#d63638;">Not configured</span>';
    $secret_status = !empty($cfg['secret_key']) 
        ? '<span style="color:#00a32a; font-weight:600;">Configured (Hidden)</span>' 
        : '<span style="color:#d63638;">Not configured</span>';
    $endpoint_display = !empty($cfg['endpoint'])
        ? esc_html(parse_url($cfg['endpoint'], PHP_URL_HOST) ?: $cfg['endpoint'])
        : '<span style="color:#d63638;">Not configured (set R2_ACCOUNT_ID or R2_ENDPOINT)</span>';

    $nonce = wp_create_nonce('thc_r2_test_nonce');
    ?>
    <div class="wrap thc-r2-wrap" style="max-width: 960px;">
        <h1 class="wp-heading-inline" style="font-family: Georgia, serif; font-weight: bold; color: #046A38; display: flex; align-items: center; gap: 8px;">
            <span class="dashicons dashicons-cloud-upload" style="font-size: 32px; width: 32px; height: 32px; color: #046A38;"></span>
            <span>The Hindu Club &mdash; Cloudflare R2 Storage (P3-1)</span>
        </h1>
        <hr class="wp-header-end">

        <div style="background: #ffffff; border: 1px solid #ccd0d4; border-left: 4px solid <?php echo $is_configured ? '#00a32a' : '#d63638'; ?>; padding: 18px 24px; border-radius: 4px; margin-top: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <h2 style="margin-top: 0; font-size: 18px; color: #1d2327;">Storage Configuration Status</h2>
            <p style="color: #50575e; margin-bottom: 16px;">
                All PDF notes, study material, and media files are stored on Cloudflare R2 and served via the fast global edge CDN (<code><?php echo esc_html($cfg['public_url']); ?></code>) with zero egress bandwidth charges.
            </p>

            <table class="widefat striped" style="border: 1px solid #e2e4e7; margin-bottom: 20px;">
                <tbody>
                    <tr>
                        <td style="font-weight: 600; width: 220px;">Public CDN Delivery Base</td>
                        <td><code><?php echo esc_html($cfg['public_url']); ?>/</code></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">R2 Bucket Name</td>
                        <td><code><?php echo esc_html($cfg['bucket']); ?></code></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">S3 Endpoint Host</td>
                        <td><code><?php echo $endpoint_display; ?></code></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Access Key ID</td>
                        <td><code><?php echo $masked_key; ?></code></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Secret Access Key</td>
                        <td><?php echo $secret_status; ?></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600;">Overall Status</td>
                        <td>
                            <?php if ($is_configured): ?>
                                <span style="display: inline-flex; align-items: center; gap: 4px; color: #00a32a; font-weight: bold;">
                                    <span class="dashicons dashicons-yes-alt"></span> Ready for uploads
                                </span>
                            <?php else: ?>
                                <span style="display: inline-flex; align-items: center; gap: 4px; color: #d63638; font-weight: bold;">
                                    <span class="dashicons dashicons-warning"></span> Incomplete (Set constants in wp-config.php)
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style="background: #f6f7f7; border: 1px solid #c3c4c7; padding: 16px; border-radius: 4px;">
                <h3 style="margin-top: 0; font-size: 15px; color: #1d2327;">Test R2 Connection</h3>
                <p style="color: #646970; margin-bottom: 12px; font-size: 13px;">
                    Clicking the button below performs an end-to-end diagnostic check: uploads a temporary test object to R2, verifies signature authentication, and immediately deletes the object.
                </p>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <button type="button" id="thc-r2-test-btn" class="button button-primary" style="background: #046A38; border-color: #03522b; display: inline-flex; align-items: center; gap: 6px;">
                        <span class="dashicons dashicons-update" style="font-size: 16px; width: 16px; height: 16px; line-height: 16px;"></span>
                        <span>Test R2 Connection (Upload &amp; Delete)</span>
                    </button>
                    <span id="thc-r2-spinner" class="spinner" style="float: none; margin: 0;"></span>
                </div>

                <div id="thc-r2-test-result" style="margin-top: 14px; display: none;"></div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var btn = document.getElementById('thc-r2-test-btn');
        var spinner = document.getElementById('thc-r2-spinner');
        var resultDiv = document.getElementById('thc-r2-test-result');

        if (!btn) return;

        btn.addEventListener('click', function() {
            btn.disabled = true;
            spinner.classList.add('is-active');
            resultDiv.style.display = 'none';
            resultDiv.innerHTML = '';

            var formData = new FormData();
            formData.append('action', 'thehinduclub_r2_test_connection');
            formData.append('nonce', <?php echo json_encode($nonce); ?>);

            fetch(ajaxurl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                btn.disabled = false;
                spinner.classList.remove('is-active');
                resultDiv.style.display = 'block';
                resultDiv.innerHTML = '';

                var notice = document.createElement('div');
                notice.style.margin = '0';
                notice.style.padding = '12px';

                if (data.success) {
                    notice.className = 'notice notice-success inline';
                    notice.style.borderLeftColor = '#00a32a';

                    var strong = document.createElement('strong');
                    strong.textContent = '\u2714 Success: ';
                    notice.appendChild(strong);

                    var msgSpan = document.createElement('span');
                    msgSpan.textContent = data.data && data.data.message ? data.data.message : '';
                    notice.appendChild(msgSpan);

                    if (data.data && data.data.public_url) {
                        var br = document.createElement('br');
                        notice.appendChild(br);

                        var urlLabel = document.createElement('span');
                        urlLabel.style.fontSize = '12px';
                        urlLabel.style.color = '#50575e';
                        urlLabel.textContent = 'CDN Test URL: ';

                        var codeEl = document.createElement('code');
                        codeEl.textContent = data.data.public_url;
                        urlLabel.appendChild(codeEl);

                        notice.appendChild(urlLabel);
                    }
                } else {
                    notice.className = 'notice notice-error inline';
                    notice.style.borderLeftColor = '#d63638';

                    var strongErr = document.createElement('strong');
                    strongErr.textContent = '\u2718 Test Failed: ';
                    notice.appendChild(strongErr);

                    var errSpan = document.createElement('span');
                    errSpan.textContent = data.data && data.data.message ? data.data.message : 'Unknown error during R2 test.';
                    notice.appendChild(errSpan);
                }
                resultDiv.appendChild(notice);
            })
            .catch(function(err) {
                btn.disabled = false;
                spinner.classList.remove('is-active');
                resultDiv.style.display = 'block';
                resultDiv.innerHTML = '';

                var netErr = document.createElement('div');
                netErr.className = 'notice notice-error inline';
                netErr.style.margin = '0';
                netErr.style.padding = '12px';
                netErr.style.borderLeftColor = '#d63638';

                var strongNet = document.createElement('strong');
                strongNet.textContent = '\u2718 Network Error: ';
                netErr.appendChild(strongNet);

                var netSpan = document.createElement('span');
                netSpan.textContent = err.message || 'Network request failed.';
                netErr.appendChild(netSpan);

                resultDiv.appendChild(netErr);
            });
        });
    });
    </script>
    <?php
}


/**
 * Retrieve the current month's Digest PDF if one exists.
 * Never returns a stale digest from a prior month.
 *
 * Scans options (for Cloudflare R2 URLs) and local theme assets/pdf directory.
 * If no digest matches the current calendar month, returns null so buttons and cards are hidden.
 *
 * @return array|null Array with 'url', 'download', 'label', 'month', 'year', 'is_r2', or null if none exists.
 */
function thehinduclub_get_current_monthly_digest() {
    $current_month = function_exists('current_time') ? current_time('F') : date('F');
    $current_year  = function_exists('current_time') ? current_time('Y') : date('Y');
    $expected_slug = "TheHinduClub_Monthly_Digest_{$current_month}_{$current_year}.pdf";

    // 1. Check if option stores an R2 URL for current month
    if (function_exists('get_option')) {
        $r2_digest = get_option('thehinduclub_monthly_digest');
        if (!empty($r2_digest) && is_array($r2_digest)) {
            if (!empty($r2_digest['month']) && !empty($r2_digest['year'])) {
                if (strcasecmp($r2_digest['month'], $current_month) === 0 && (string)$r2_digest['year'] === (string)$current_year) {
                    if (!empty($r2_digest['url'])) {
                        return array(
                            'url'      => esc_url($r2_digest['url']),
                            'download' => "TheHinduClub_Monthly_Digest_{$current_month}_{$current_year}-[thehindu.club].pdf",
                            'label'    => sprintf(
                                /* translators: 1: Month name, 2: Year */
                                __('Download %1$s %2$s Digest PDF', 'thehinduclub-v25'),
                                $current_month,
                                $current_year
                            ),
                            'month'    => $current_month,
                            'year'     => $current_year,
                            'is_r2'    => true,
                        );
                    }
                }
            }
        }
    }

    // 2. Scan assets/pdf for any TheHinduClub_Monthly_Digest_*.pdf
    $pdf_dir = function_exists('get_template_directory') ? get_template_directory() . '/assets/pdf' : dirname(__DIR__) . '/assets/pdf';
    if (is_dir($pdf_dir)) {
        $files = glob($pdf_dir . '/TheHinduClub_Monthly_Digest_*.pdf');
        if (!empty($files)) {
            $latest_ts   = 0;
            $latest_info = null;

            foreach ($files as $file) {
                $base = basename($file);
                if (preg_match('/TheHinduClub_Monthly_Digest_([A-Za-z]+)_([0-9]{4})\.pdf$/i', $base, $matches)) {
                    $m_str = $matches[1];
                    $y_str = $matches[2];
                    $ts = strtotime("1 {$m_str} {$y_str}");
                    if ($ts && $ts > $latest_ts) {
                        $latest_ts   = $ts;
                        $latest_info = array(
                            'month'    => $m_str,
                            'year'     => $y_str,
                            'filename' => $base,
                            'filepath' => $file,
                            'url'      => function_exists('get_template_directory_uri') ? get_template_directory_uri() . '/assets/pdf/' . $base : '/assets/pdf/' . $base,
                        );
                    }
                }
            }

            // If the latest found digest is for the current month, return it
            if ($latest_info) {
                if (strcasecmp($latest_info['month'], $current_month) === 0 && (string)$latest_info['year'] === (string)$current_year) {
                    return array(
                        'url'      => $latest_info['url'],
                        'download' => "TheHinduClub_Monthly_Digest_{$latest_info['month']}_{$latest_info['year']}-[thehindu.club].pdf",
                        'label'    => sprintf(
                            /* translators: 1: Month name, 2: Year */
                            __('Download %1$s %2$s Digest PDF', 'thehinduclub-v25'),
                            $latest_info['month'],
                            $latest_info['year']
                        ),
                        'month'    => $latest_info['month'],
                        'year'     => $latest_info['year'],
                        'is_r2'    => false,
                    );
                }
            }
        }
    }

    // If none exists for the current month, return null (prevents showing stale digest)
    return null;
}
