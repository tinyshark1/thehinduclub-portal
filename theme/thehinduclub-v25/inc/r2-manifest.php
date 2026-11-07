<?php
/**
 * Cloudflare R2 Verified Objects Manifest
 *
 * Tracks verified objects uploaded to the Cloudflare R2 bucket.
 * Updated by the automated R2 uploader pipeline.
 *
 * @package TheHinduClub
 * @version 2.5.2
 */

if (!defined('ABSPATH') && !defined('THEHINDUCLUB_TESTING')) {
    // Allow inclusion in isolated test environments
}

/**
 * Return the array of known verified R2 object keys.
 *
 * @return array List of verified R2 storage keys (e.g. 'pdfs/filename.pdf').
 */
function thehinduclub_get_r2_manifest() {
    static $static_manifest = null;

    if ($static_manifest === null) {
        $static_manifest = array(
            // Known verified R2 objects manifest
            // Upload pipelines append new keys here upon successful verification.
        );
    }

    $manifest = $static_manifest;

    // Allow dynamic runtime registration via WordPress filter or test hook
    if (function_exists('apply_filters')) {
        $manifest = apply_filters('thehinduclub_r2_manifest', $manifest);
    }

    return is_array($manifest) ? $manifest : array();
}

/**
 * Verify whether an object key or filename exists in the R2 manifest.
 *
 * @param string $key_or_filename Key (e.g. 'pdfs/file.pdf') or filename ('file.pdf').
 * @return bool True if key exists in manifest, false otherwise.
 */
function thehinduclub_r2_object_exists($key_or_filename) {
    if (empty($key_or_filename) || !is_string($key_or_filename)) {
        return false;
    }

    $manifest = thehinduclub_get_r2_manifest();
    if (empty($manifest)) {
        return false;
    }

    $clean = ltrim(trim($key_or_filename), '/');
    $basename = basename($clean);

    // Exact match, basename match, or prefixed match
    foreach ($manifest as $entry) {
        $entry_clean = ltrim(trim($entry), '/');
        if ($entry_clean === $clean || basename($entry_clean) === $basename || $entry_clean === 'pdfs/' . $basename) {
            return true;
        }
    }

    return false;
}
