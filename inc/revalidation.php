<?php
/**
 * On-demand revalidation for the headless Next.js frontend.
 *
 * When content changes in WordPress this pings the frontend's
 * `/api/revalidate` route, which calls `revalidateTag("wordpress")` so the
 * live site reflects edits within seconds instead of waiting for time-based ISR.
 *
 * Configure in wp-config.php (NEVER commit secrets to the theme):
 *
 *   define('FEEDINGBACK_FRONTEND_URL', 'https://www.feedingback.xyz');
 *   define('FEEDINGBACK_REVALIDATE_SECRET', '...'); // must match REVALIDATE_SECRET on Vercel
 *
 * @package Feedingback
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Resolve the revalidation endpoint URL and secret.
 *
 * Values come from wp-config.php constants, with filters so the URL/secret can
 * be overridden per-environment without editing the theme.
 *
 * @return array|null Array with 'url' key, or null when not configured.
 */
function feedingback_revalidation_config() {
    $base   = defined('FEEDINGBACK_FRONTEND_URL') ? FEEDINGBACK_FRONTEND_URL : '';
    $secret = defined('FEEDINGBACK_REVALIDATE_SECRET') ? FEEDINGBACK_REVALIDATE_SECRET : '';

    $base   = apply_filters('feedingback_frontend_url', $base);
    $secret = apply_filters('feedingback_revalidate_secret', $secret);

    if (empty($base) || empty($secret)) {
        return null;
    }

    return array(
        'url' => trailingslashit($base) . 'api/revalidate?secret=' . rawurlencode($secret),
    );
}

/**
 * Queue a single revalidation for the end of the current request.
 *
 * Many hooks can fire while saving one item; this de-dupes so we send exactly
 * one POST per request, and defers it to `shutdown` so the editor save returns
 * without waiting on the network.
 *
 * @param string $reason Short tag describing what changed (for debugging).
 */
function feedingback_queue_revalidation($reason = '') {
    static $queued = false;
    if ($queued) {
        return;
    }
    $queued = true;

    add_action('shutdown', function () use ($reason) {
        feedingback_send_revalidation($reason);
    });
}

/**
 * Send the revalidation request to the frontend.
 *
 * Fire-and-forget (non-blocking) so it never slows down WordPress.
 *
 * @param string $reason Short tag describing what changed.
 */
function feedingback_send_revalidation($reason = '') {
    $config = feedingback_revalidation_config();

    if (null === $config) {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('[feedingback] revalidation skipped: FEEDINGBACK_FRONTEND_URL / FEEDINGBACK_REVALIDATE_SECRET not defined in wp-config.php.');
        }
        return;
    }

    $response = wp_remote_post($config['url'], array(
        'timeout'   => 5,
        'blocking'  => false, // fire-and-forget; don't delay the request
        'headers'   => array('Content-Type' => 'application/json'),
        'body'      => wp_json_encode(array('reason' => $reason)),
        'sslverify' => true,
    ));

    if (defined('WP_DEBUG') && WP_DEBUG && is_wp_error($response)) {
        error_log('[feedingback] revalidation request failed: ' . $response->get_error_message());
    }
}

/**
 * Should a change to this post trigger a revalidation?
 *
 * Skips autosaves/revisions and limits to the post types the frontend renders.
 *
 * @param WP_Post|int $post Post object or ID.
 * @return bool
 */
function feedingback_should_revalidate_post($post) {
    if (!$post instanceof WP_Post) {
        $post = get_post($post);
    }
    if (!$post instanceof WP_Post) {
        return false;
    }
    if (wp_is_post_autosave($post->ID) || wp_is_post_revision($post->ID)) {
        return false;
    }

    $types = apply_filters('feedingback_revalidate_post_types', array('portfolio', 'page', 'post'));
    return in_array($post->post_type, $types, true);
}

// --- Triggers --------------------------------------------------------------

// Publishing, updating a published item, or unpublishing/trashing it.
add_action('transition_post_status', function ($new_status, $old_status, $post) {
    if ('publish' !== $new_status && 'publish' !== $old_status) {
        return;
    }
    if (feedingback_should_revalidate_post($post)) {
        feedingback_queue_revalidation('post:' . $post->post_type . ':' . $post->ID);
    }
}, 10, 3);

// Permanent deletion (bypasses transition_post_status).
add_action('deleted_post', function ($post_id, $post = null) {
    if (!$post instanceof WP_Post) {
        $post = get_post($post_id);
    }
    if ($post instanceof WP_Post) {
        $types = apply_filters('feedingback_revalidate_post_types', array('portfolio', 'page', 'post'));
        if (in_array($post->post_type, $types, true)) {
            feedingback_queue_revalidation('deleted:' . $post->post_type . ':' . $post_id);
        }
    }
}, 10, 2);

// Portfolio category / tag changes.
foreach (array('created_term', 'edited_term', 'delete_term') as $feedingback_term_hook) {
    add_action($feedingback_term_hook, function ($term_id, $tt_id, $taxonomy) {
        $taxonomies = apply_filters('feedingback_revalidate_taxonomies', array('portfolio_category', 'portfolio_tag'));
        if (in_array($taxonomy, $taxonomies, true)) {
            feedingback_queue_revalidation('term:' . $taxonomy . ':' . $term_id);
        }
    }, 10, 3);
}

// Navigation menu edits.
add_action('wp_update_nav_menu', function ($menu_id) {
    feedingback_queue_revalidation('nav_menu:' . $menu_id);
});

// Theme mods (Customizer + the Press/Footer admin screens use set_theme_mod,
// which persists to the `theme_mods_{theme}` option).
add_action('updated_option', function ($option) {
    if (is_string($option) && 0 === strpos($option, 'theme_mods_')) {
        feedingback_queue_revalidation('theme_mod:' . $option);
    }
});
