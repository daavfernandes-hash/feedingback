<?php
/**
 * Debug helpers – only active when WP_DEBUG is true.
 * Remove or leave in place; no effect when WP_DEBUG is false.
 *
 * @package Feedingback
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('WP_DEBUG') || !WP_DEBUG) {
    return;
}

/**
 * Log a message to wp-content/debug.log when WP_DEBUG_LOG is true.
 *
 * @param string $message
 * @param array  $context Optional data to log (e.g. post_id, post_type).
 */
function feedingback_debug_log($message, $context = array()) {
    if (!defined('WP_DEBUG_LOG') || !WP_DEBUG_LOG) {
        return;
    }
    $out = '[feedingback] ' . $message;
    if (!empty($context)) {
        $out .= ' ' . wp_json_encode($context);
    }
    error_log($out);
}

/**
 * Hook into save_post_portfolio to confirm save flow (debug only).
 */
function feedingback_debug_portfolio_save($post_id) {
    if (get_post_type($post_id) !== 'portfolio') {
        return;
    }
    feedingback_debug_log('portfolio save', array(
        'post_id' => $post_id,
        'doing_autosave' => defined('DOING_AUTOSAVE') && DOING_AUTOSAVE,
        'has_details_nonce' => isset($_POST['custom_theme_details_nonce']),
        'has_gallery_nonce' => isset($_POST['custom_theme_gallery_nonce']),
    ));
}
add_action('save_post_portfolio', 'feedingback_debug_portfolio_save', 1);
