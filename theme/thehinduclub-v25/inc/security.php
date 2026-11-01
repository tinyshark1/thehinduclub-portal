<?php
/**
 * Security Hardening Module
 *
 * Implements SEC-1 hardening requirements:
 * 1. Block user enumeration (REST API endpoints & author query scans)
 * 2. Disable XML-RPC and pingbacks
 * 3. Enforce front-end security headers (nosniff, SAMEORIGIN, Referrer-Policy, Permissions-Policy)
 * 4. Suppress version leaks (wp_generator, core script/style ver, Site Kit generator)
 * 5. Sanitize login error messages to prevent username harvesting
 *
 * @package TheHinduClub
 * @subpackage Security
 * @since 2.1.1
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. BLOCK USER ENUMERATION
 *
 * - Unset /wp/v2/users and /wp/v2/users/<id> for non-administrators
 * - Redirect all /?author=N and /author/* archive requests to home_url('/')
 * - Strip author identification from public oEmbed response data
 */
add_filter('rest_endpoints', 'thehinduclub_security_block_user_enumeration_rest');
function thehinduclub_security_block_user_enumeration_rest($endpoints) {
    if (!current_user_can('list_users')) {
        if (isset($endpoints['/wp/v2/users'])) {
            unset($endpoints['/wp/v2/users']);
        }
        if (isset($endpoints['/wp/v2/users/(?P<id>[\d]+)'])) {
            unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
        }
    }
    return $endpoints;
}

add_action('template_redirect', 'thehinduclub_security_redirect_author_scans');
function thehinduclub_security_redirect_author_scans() {
    if (is_admin()) {
        return;
    }

    if (is_author() || (isset($_GET['author']) && is_numeric($_GET['author']))) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}

add_action('parse_request', 'thehinduclub_security_block_author_feed_scans');
function thehinduclub_security_block_author_feed_scans($wp) {
    if (is_admin()) {
        return;
    }

    if (!empty($wp->query_vars['author']) || !empty($wp->query_vars['author_name'])) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}

add_filter('author_link', 'thehinduclub_security_mask_author_links', 10, 3);
function thehinduclub_security_mask_author_links($link, $author_id, $author_nicename) {
    return home_url('/');
}

add_filter('oembed_response_data', 'thehinduclub_security_strip_oembed_author_data');
function thehinduclub_security_strip_oembed_author_data($data) {
    if (isset($data['author_name'])) {
        unset($data['author_name']);
    }
    if (isset($data['author_url'])) {
        unset($data['author_url']);
    }
    return $data;
}

/**
 * 2. DISABLE XML-RPC AND PINGBACKS
 *
 * - Disable XML-RPC completely
 * - Close pings and remove X-Pingback header
 * - Remove RSD and WLW manifest links from head
 */
add_filter('xmlrpc_enabled', '__return_false');
add_filter('pings_open', '__return_false', 9999);

add_filter('wp_headers', 'thehinduclub_security_remove_pingback_header');
function thehinduclub_security_remove_pingback_header($headers) {
    if (isset($headers['X-Pingback'])) {
        unset($headers['X-Pingback']);
    }
    return $headers;
}

add_action('init', 'thehinduclub_security_disable_xmlrpc_links');
function thehinduclub_security_disable_xmlrpc_links() {
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
}

/**
 * 3. FRONT-END SECURITY HEADERS
 *
 * Send standard defensive HTTP security headers on all front-end requests.
 * Note: HSTS and CSP are reserved for Cloudflare / hosting environment configuration.
 */
add_action('send_headers', 'thehinduclub_security_send_headers');
function thehinduclub_security_send_headers() {
    if (!is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    }
}

/**
 * 4. SUPPRESS VERSION LEAKS
 *
 * - Remove default wp_generator from wp_head and feeds
 * - Strip version parameter (?ver=) from core scripts/styles only (wp-includes & wp-admin)
 * - Remove Google Site Kit generator meta
 */
if (function_exists('remove_action')) {
    remove_action('wp_head', 'wp_generator');
} else {
    add_action('init', function() {
        if (function_exists('remove_action')) {
            remove_action('wp_head', 'wp_generator');
        }
    });
}
add_filter('the_generator', '__return_empty_string');

function thehinduclub_security_strip_core_ver($src) {
    if (strpos($src, 'wp-includes') !== false || strpos($src, 'wp-admin') !== false) {
        if (strpos($src, 'ver=') !== false) {
            $src = remove_query_arg('ver', $src);
        }
    }
    return $src;
}
add_filter('style_loader_src', 'thehinduclub_security_strip_core_ver', 9999);
add_filter('script_loader_src', 'thehinduclub_security_strip_core_ver', 9999);

add_filter('googlesitekit_generator', '__return_empty_string');

/**
 * 5. LOGIN HYGIENE
 *
 * Return generic error message to prevent username / email harvesting attacks.
 */
add_filter('login_errors', 'thehinduclub_security_generic_login_errors');
function thehinduclub_security_generic_login_errors($error) {
    return __('Invalid login credentials.', 'thehinduclub-v25');
}
