<?php
/**
 * One-off seeder: creates the Primary and Footer menus and assigns them to the
 * theme's registered menu locations so they are editable under
 * Appearance > Menus. Idempotent — only adds items when a menu is empty.
 *
 * Run inside the WordPress container:
 *   docker compose exec -T wordpress php /var/www/html/wp-content/themes/feedingback/scripts/seed-menus.php
 */

require '/var/www/html/wp-load.php';

function fb_seed_menu($menu_name, $location, array $items) {
    $menu = wp_get_nav_menu_object($menu_name);
    $menu_id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu($menu_name);

    $existing = wp_get_nav_menu_items($menu_id);
    if (empty($existing)) {
        foreach ($items as $item) {
            wp_update_nav_menu_item($menu_id, 0, array(
                'menu-item-title'  => $item['title'],
                'menu-item-url'    => $item['url'],
                'menu-item-status' => 'publish',
                'menu-item-type'   => 'custom',
            ));
        }
    }

    $locations = get_theme_mod('nav_menu_locations');
    if (!is_array($locations)) {
        $locations = array();
    }
    $locations[$location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);

    return $menu_id;
}

$items = array(
    array('title' => 'Projects',  'url' => home_url('/')),
    array('title' => 'Biography', 'url' => home_url('/#biography')),
    array('title' => 'Bandcamp',  'url' => 'https://bandcamp.com'),
    array('title' => 'Contact',   'url' => home_url('/contact')),
);

$primary = fb_seed_menu('Primary', 'primary', $items);
$footer  = fb_seed_menu('Footer', 'footer', $items);

echo "Primary menu id: {$primary}\n";
echo "Footer menu id:  {$footer}\n";
echo "Done. Edit them under Appearance > Menus.\n";
