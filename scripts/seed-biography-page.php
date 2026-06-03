<?php
/**
 * One-off seeder: creates the Biography page (slug biography) with default copy,
 * Biography Page template, and hero featured image.
 *
 * Run inside the WordPress container:
 *   docker compose exec -T wordpress php /var/www/html/wp-content/themes/feedingback/scripts/seed-biography-page.php
 */

require '/var/www/html/wp-load.php';

$page_id = feedingback_ensure_biography_page();

if (!$page_id) {
    fwrite(STDERR, "Failed to create Biography page.\n");
    exit(1);
}

echo "Biography page id: {$page_id}\n";
echo "Edit under Pages in wp-admin: " . admin_url('post.php?post=' . $page_id . '&action=edit') . "\n";
echo "REST: " . rest_url('wp/v2/pages?slug=biography') . "\n";
