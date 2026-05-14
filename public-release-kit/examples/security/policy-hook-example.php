<?php
/**
 * Public-safe security policy hook example.
 * Demonstrates one policy guard pattern without exposing private logic.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('authenticate', function ($user, $username, $password) {
    $request_method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper((string) $_SERVER['REQUEST_METHOD']) : '';
    if ($request_method !== 'POST') {
        return $user;
    }

    $username = sanitize_user((string) $username);
    if ($username === '') {
        return $user;
    }

    // Example: reject obviously invalid login pattern early.
    if (strlen($username) < 3) {
        return new WP_Error('pocket_policy_block', 'Blocked by policy.');
    }

    return $user;
}, 5, 3);
