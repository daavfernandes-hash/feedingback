<?php
/**
 * Feedingback Theme Functions
 *
 * @package Feedingback
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Include theme helpers (business logic for templates)
require_once get_template_directory() . '/inc/theme-helpers.php';
// Debug helpers (no-op unless WP_DEBUG is true)
require_once get_template_directory() . '/inc/debug.php';
// SEO and AI/crawler optimisation (canonical, meta, OG, Twitter, JSON-LD)
require_once get_template_directory() . '/inc/seo-ai.php';
require_once get_template_directory() . '/inc/portfolio-media.php';
// On-demand revalidation: ping the headless frontend when content changes
require_once get_template_directory() . '/inc/revalidation.php';
// Include Footer Content Manager
require_once get_template_directory() . '/admin-footer-content.php';
require_once get_template_directory() . '/admin-press.php';
// Appearance → Fonts (headless typography)
require_once get_template_directory() . '/admin-fonts.php';

/**
 * Theme Setup
 */
function custom_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Add custom image sizes
    set_post_thumbnail_size(1200, 800, true);
    add_image_size('portfolio-large', 1920, 1280, false);
    add_image_size('portfolio-medium', 800, 600, false);
    add_image_size('project-thumbnail', 400, 400, true);
    add_image_size('project-large', 800, 800, true);
    add_image_size('press-publication', 400, 300, true);
    add_image_size('press-card', 9999, 200, false); /* max 200px high, variable width */
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'feedingback'),
        'footer' => __('Footer Menu', 'feedingback'),
    ));
    
    // Add theme support for Custom Logo
    add_theme_support('custom-logo', array(
        'height'      => 48,
        'width'       => 120,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Editor style so project layout is previewed in the block editor
    add_theme_support('editor-styles');
    add_editor_style('editor-style.css');
}
add_action('after_setup_theme', 'custom_theme_setup');

/**
 * Flush rewrite rules on theme switch so portfolio single URLs work (/project/post-name/).
 */
function feedingback_flush_rewrites_on_activation() {
	// CPTs are registered on init, so we need to flush after they exist
	flush_rewrite_rules();
}
add_action('after_switch_theme', 'feedingback_flush_rewrites_on_activation');

/**
 * Default biography content for footer expand (Kusum Normoyle)
 *
 * @return string HTML content
 */
function feedingback_default_biography_content() {
    return '<p>Kusum Normoyle is a musician and artist working with voice for performance, video and installation. She takes screaming, feedback, resonance and intervention and puts them to work in outdoor, gallery, experimental and dance music contexts. Her work and research is particularly focused on the relation of body, voice, acoustic feedback to audio amplification systems of scale.</p>
<p>Her work has been included in numerous national and international galleries and events including: Borderlands, Dark Mofo; Arts House (VIC); TarraWarra Biennial 2018: From Will to Form; This is a Voice, MAAS &amp; The Wellcome Collection; The Substation; Bergen Kunsthall; Red Bull Music Academy; Artspace Sydney; Primavera: Young Australian Artists; Redlands Konica Minolta Art Prize; ISSUE Project Room NYC; SuperDeluxe at Artspace for the 17th Biennale of Sydney; Liquid Architecture; N.K Berlin; UrBANGUILD JPN; DOGODEK/THE EVENT: 29th Biennial of Graphic Art, Slovenia;  Dunedin Public Art Gallery; City Gallery Wellington.</p>
<p>She has on-going collaborative music projects with Ivan Lisyak as techno HVISKE and Peter Blamey in Hard Hat.</p>';
}

/**
 * Attach a local file as the featured image for a post (idempotent if thumbnail exists).
 *
 * @return int|false Attachment ID or false on failure.
 */
function feedingback_set_featured_image_from_file($post_id, $file_path) {
    if (!file_exists($file_path) || has_post_thumbnail($post_id)) {
        return has_post_thumbnail($post_id) ? (int) get_post_thumbnail_id($post_id) : false;
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $filename = basename($file_path);
    $upload   = wp_upload_bits($filename, null, file_get_contents($file_path));
    if (!empty($upload['error'])) {
        return false;
    }

    $filetype   = wp_check_filetype($filename, null);
    $attachment = array(
        'post_mime_type' => $filetype['type'],
        'post_title'     => sanitize_file_name(pathinfo($filename, PATHINFO_FILENAME)),
        'post_content'   => '',
        'post_status'    => 'inherit',
    );

    $attach_id = wp_insert_attachment($attachment, $upload['file'], $post_id);
    if (is_wp_error($attach_id)) {
        return false;
    }

    $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
    wp_update_attachment_metadata($attach_id, $attach_data);
    set_post_thumbnail($post_id, $attach_id);

    return (int) $attach_id;
}

/**
 * Create the Biography page for headless + classic theme (slug: biography).
 *
 * @return int Page ID, or 0 on failure.
 */
function feedingback_ensure_biography_page() {
    $existing = get_page_by_path('biography');
    if ($existing) {
        $page_id = (int) $existing->ID;
    } else {
        $page_id = wp_insert_post(array(
            'post_title'   => 'Biography',
            'post_name'    => 'biography',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => feedingback_default_biography_content(),
        ), true);

        if (is_wp_error($page_id) || !$page_id) {
            return 0;
        }
        $page_id = (int) $page_id;
    }

    update_post_meta($page_id, '_wp_page_template', 'page-biography.php');

    $hero = get_template_directory() . '/assets/images/biography-hero.png';
    feedingback_set_featured_image_from_file($page_id, $hero);

    return $page_id;
}

function feedingback_ensure_biography_page_on_boot() {
    if (get_page_by_path('biography')) {
        return;
    }
    feedingback_ensure_biography_page();
}
add_action('after_switch_theme', 'feedingback_ensure_biography_page');
add_action('init', 'feedingback_ensure_biography_page_on_boot', 25);

/**
 * Default homepage intro (headless site intro under the logo).
 *
 * @return string
 */
function feedingback_default_homepage_content() {
    return '<p>Kusum Normoyle is an Australian Noise musician and contemporary artist. She works in performance, video, installation and recording. Her experimental, non-linguistic, voice-body and it’s relation with audio amplification, are the primary source of her work. She’s presented in numerous national and international exhibitions and institutions.</p>';
}

/**
 * Create the Homepage page for headless intro copy (slug: homepage).
 *
 * @return int Page ID, or 0 on failure.
 */
function feedingback_ensure_homepage_page() {
    $existing = get_page_by_path('homepage');
    if ($existing) {
        return (int) $existing->ID;
    }

    $page_id = wp_insert_post(array(
        'post_title'   => 'Homepage',
        'post_name'    => 'homepage',
        'post_status'  => 'publish',
        'post_type'    => 'page',
        'post_content' => feedingback_default_homepage_content(),
    ), true);

    if (is_wp_error($page_id) || !$page_id) {
        return 0;
    }

    return (int) $page_id;
}

function feedingback_ensure_homepage_page_on_boot() {
    if (get_page_by_path('homepage')) {
        return;
    }
    feedingback_ensure_homepage_page();
}
add_action('after_switch_theme', 'feedingback_ensure_homepage_page');
add_action('init', 'feedingback_ensure_homepage_page_on_boot', 25);

/**
 * Enqueue Styles and Scripts
 */
function custom_theme_scripts() {
    // Enqueue Google Fonts - Inter
    wp_enqueue_style('google-fonts-inter', 'https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&display=swap', array(), null);
    
    // Enqueue Teeny Icons (via unpkg CDN - alternative: download and include locally)
    // Option 1: CDN (recommended for development)
    wp_enqueue_style('teeny-icons', 'https://unpkg.com/teenyicons@latest/dist/teenyicons.css', array(), null);
    
    // Option 2: If CDN doesn't work, download from https://github.com/teenyicons/teenyicons
    // and place in theme directory, then uncomment below:
    // wp_enqueue_style('teeny-icons', get_template_directory_uri() . '/assets/teenyicons/teenyicons.css', array(), '1.0.0');
    
    // Enqueue main stylesheet
    wp_enqueue_style('feedingback-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue scripts
    wp_enqueue_script('feedingback-script', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true);
    
    // Enqueue filters script on homepage only
    if (is_front_page() || is_home()) {
        wp_enqueue_script('feedingback-filters', get_template_directory_uri() . '/js/filters.js', array(), '1.0.0', true);
    }
    
    // Enqueue lightbox script on single portfolio pages
    if (is_singular('portfolio')) {
        wp_enqueue_script('feedingback-lightbox', get_template_directory_uri() . '/js/lightbox.js', array(), '1.0.0', true);
    }
    
    // Localize script for AJAX
    wp_localize_script('feedingback-script', 'customTheme', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('custom_theme_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'custom_theme_scripts');

/**
 * Register Custom Post Types
 */
function custom_theme_register_post_types() {
    // Portfolio Projects (admin label: Projects)
    register_post_type('portfolio', array(
        'labels' => array(
            'name'               => __('Projects', 'feedingback'),
            'singular_name'      => __('Project', 'feedingback'),
            'menu_name'          => __('Projects', 'feedingback'),
            'all_items'          => __('All Projects', 'feedingback'),
            'add_new'            => __('Add New Project', 'feedingback'),
            'add_new_item'       => __('Add New Project', 'feedingback'),
            'edit_item'          => __('Edit Project', 'feedingback'),
            'new_item'           => __('New Project', 'feedingback'),
            'view_item'          => __('View Project', 'feedingback'),
            'search_items'       => __('Search Projects', 'feedingback'),
            'not_found'          => __('No projects found', 'feedingback'),
            'not_found_in_trash' => __('No projects found in Trash', 'feedingback'),
        ),
        'public'       => true,
        'has_archive'  => false,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-portfolio',
        'menu_position' => 5,
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'),
        'rewrite'      => array('slug' => 'project'),
        // Project layout in main editor: matches single project page (title, description, image, gallery note)
        'template'     => array(
            array('core/post-title', array('level' => 1)),
            array('core/paragraph', array('placeholder' => 'Project description (appears below tags, above main image)…')),
            array('core/post-featured-image', array('align' => 'wide')),
            array('core/paragraph', array(
                'content' => '<strong>Gallery:</strong> Add images/videos in the <strong>Project Gallery</strong> panel on the right.',
                'placeholder' => '',
            )),
        ),
        'template_lock' => false,
    ));
}
add_action('init', 'custom_theme_register_post_types');

/**
 * WP Admin left nav: hide Posts/Comments, put Projects → Pages → Media first.
 */
function feedingback_admin_menu_cleanup() {
    remove_menu_page('edit.php');          // Posts
    remove_menu_page('edit-comments.php'); // Comments
}
add_action('admin_menu', 'feedingback_admin_menu_cleanup');

function feedingback_enable_custom_menu_order() {
    return true;
}
add_filter('custom_menu_order', 'feedingback_enable_custom_menu_order');

function feedingback_admin_menu_order($menu_order) {
    if (!is_array($menu_order)) {
        return $menu_order;
    }

    $priority = array(
        'index.php',                   // Dashboard
        'edit.php?post_type=portfolio', // Projects
        'edit.php?post_type=page',     // Pages
        'upload.php',                  // Media
    );

    $ordered = array();
    foreach ($priority as $slug) {
        if (in_array($slug, $menu_order, true)) {
            $ordered[] = $slug;
        }
    }
    foreach ($menu_order as $slug) {
        if (!in_array($slug, $ordered, true)) {
            $ordered[] = $slug;
        }
    }

    return $ordered;
}
add_filter('menu_order', 'feedingback_admin_menu_order');

/**
 * Register Taxonomies
 */
function custom_theme_register_taxonomies() {
    // Portfolio Tags
    register_taxonomy('portfolio_tag', 'portfolio', array(
        'labels' => array(
            'name'          => __('Portfolio Tags', 'feedingback'),
            'singular_name' => __('Portfolio Tag', 'feedingback'),
            'search_items'  => __('Search Tags', 'feedingback'),
            'all_items'     => __('All Tags', 'feedingback'),
            'edit_item'     => __('Edit Tag', 'feedingback'),
            'update_item'   => __('Update Tag', 'feedingback'),
            'add_new_item'  => __('Add New Tag', 'feedingback'),
            'new_item_name' => __('New Tag Name', 'feedingback'),
            'menu_name'     => __('Tags', 'feedingback'),
        ),
        'hierarchical'      => false,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'tag'),
    ));
    
    // Portfolio Categories
    register_taxonomy('portfolio_category', 'portfolio', array(
        'labels' => array(
            'name'              => __('Portfolio Categories', 'feedingback'),
            'singular_name'     => __('Portfolio Category', 'feedingback'),
            'search_items'      => __('Search Categories', 'feedingback'),
            'all_items'         => __('All Categories', 'feedingback'),
            'parent_item'       => __('Parent Category', 'feedingback'),
            'parent_item_colon' => __('Parent Category:', 'feedingback'),
            'edit_item'         => __('Edit Category', 'feedingback'),
            'update_item'       => __('Update Category', 'feedingback'),
            'add_new_item'      => __('Add New Category', 'feedingback'),
            'new_item_name'     => __('New Category Name', 'feedingback'),
            'menu_name'         => __('Categories', 'feedingback'),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'portfolio-category'),
    ));
}
add_action('init', 'custom_theme_register_taxonomies');

/**
 * Ensure default portfolio categories exist so Type multi-select has options.
 */
function feedingback_ensure_default_portfolio_categories() {
    if (!taxonomy_exists('portfolio_category')) {
        return;
    }
    $terms = get_terms(array('taxonomy' => 'portfolio_category', 'hide_empty' => false));
    if (!empty($terms) && !is_wp_error($terms)) {
        return;
    }
    $defaults = array('Installation', 'Live performance', 'Outside', 'Sound design', 'Collaboration', 'Video', 'Electronic', 'Performance', 'Interactive', 'Immersive', 'Outdoor', 'Generative');
    foreach ($defaults as $name) {
        if (!term_exists($name, 'portfolio_category')) {
            wp_insert_term($name, 'portfolio_category');
        }
    }
}
add_action('init', 'feedingback_ensure_default_portfolio_categories', 20);

/**
 * Add Custom Meta Boxes
 */
function custom_theme_add_meta_boxes() {
    // Portfolio Project Meta (sidebar so main editor shows title + description + featured image as preview)
    add_meta_box(
        'portfolio_details',
        __('Project Details', 'feedingback'),
        'custom_theme_details_callback',
        'portfolio',
        'side',
        'high'
    );
    
    // SEO Meta Box for Portfolio
    add_meta_box(
        'portfolio_seo',
        __('SEO Settings', 'feedingback'),
        'custom_theme_seo_callback',
        'portfolio',
        'normal',
        'default'
    );
    
    // Gallery Meta Box for Portfolio
    add_meta_box(
        'portfolio_gallery',
        __('Project Gallery', 'feedingback'),
        'custom_theme_gallery_callback',
        'portfolio',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'custom_theme_add_meta_boxes');

function custom_theme_details_callback($post) {
    wp_nonce_field('custom_theme_details_nonce', 'custom_theme_details_nonce');
    
    $work_title = get_post_meta($post->ID, '_work_title', true);
    if ($work_title === '') {
        $work_title = $post->post_title;
    }
    $subtitle = get_post_meta($post->ID, '_subtitle', true);
    $year = get_post_meta($post->ID, '_year', true);
    $featured = get_post_meta($post->ID, '_featured', true);
    $type_term_ids = array();
    $type_terms = get_the_terms($post->ID, 'portfolio_category');
    if ($type_terms && !is_wp_error($type_terms)) {
        $type_term_ids = wp_list_pluck($type_terms, 'term_id');
    }
    if (empty($type_term_ids)) {
        $old_category = get_post_meta($post->ID, '_category', true);
        if ($old_category) {
            $term = get_term_by('name', $old_category, 'portfolio_category');
            if ($term && !is_wp_error($term)) {
                $type_term_ids = array($term->term_id);
            }
        }
    }
    $all_types = get_terms(array('taxonomy' => 'portfolio_category', 'hide_empty' => false));
    if (empty($all_types) || is_wp_error($all_types)) {
        $all_types = array();
    }
    ?>
    <p>
        <label for="work_title"><?php _e('Work Title:', 'feedingback'); ?></label><br>
        <input type="text" id="work_title" name="work_title" value="<?php echo esc_attr($work_title); ?>" class="widefat">
    </p>
    <p>
        <label for="subtitle"><?php _e('Subtitle:', 'feedingback'); ?></label><br>
        <input type="text" id="subtitle" name="subtitle" value="<?php echo esc_attr($subtitle); ?>" class="widefat">
    </p>
    <p>
        <label for="year"><?php _e('Year:', 'feedingback'); ?></label><br>
        <input type="text" id="year" name="year" value="<?php echo esc_attr($year); ?>" class="widefat" placeholder="e.g., 2024">
    </p>
    <p>
        <label><?php _e('Type:', 'feedingback'); ?></label><br>
        <?php if (!empty($all_types)) : ?>
            <div style="max-height: 180px; overflow-y: auto; border: 1px solid #8c8f94; padding: 8px; background: #fff; border-radius: 2px;">
                <?php foreach ($all_types as $term) : ?>
                    <label style="display: block; margin-bottom: 6px;">
                        <input type="checkbox" name="portfolio_type[]" value="<?php echo esc_attr($term->term_id); ?>" <?php echo in_array($term->term_id, $type_term_ids) ? ' checked="checked"' : ''; ?>>
                        <?php echo esc_html($term->name); ?>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="description"><?php _e('Add types under Projects &rarr; Categories.', 'feedingback'); ?></p>
        <?php endif; ?>
    </p>
    <p>
        <label for="featured">
            <input type="checkbox" id="featured" name="featured" value="1" <?php checked($featured, '1'); ?>>
            <?php _e('Featured Project', 'feedingback'); ?>
        </label>
    </p>
    <?php
}

function custom_theme_save_details($post_id) {
    if (!isset($_POST['custom_theme_details_nonce']) || !wp_verify_nonce($_POST['custom_theme_details_nonce'], 'custom_theme_details_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    // Sync _work_title from the form. Post title is already saved by WordPress from the edit form; do not call wp_update_post() here (it re-triggers save_post and can cause a critical error).
    $title = isset($_POST['post_title']) ? sanitize_text_field($_POST['post_title']) : (isset($_POST['work_title']) ? sanitize_text_field($_POST['work_title']) : get_the_title($post_id));
    update_post_meta($post_id, '_work_title', $title);
    if (isset($_POST['subtitle'])) {
        update_post_meta($post_id, '_subtitle', sanitize_text_field($_POST['subtitle']));
    }
    if (isset($_POST['year'])) {
        update_post_meta($post_id, '_year', sanitize_text_field($_POST['year']));
    }
    if (isset($_POST['portfolio_type']) && is_array($_POST['portfolio_type'])) {
        $term_ids = array_map('absint', array_filter($_POST['portfolio_type']));
        wp_set_object_terms($post_id, $term_ids, 'portfolio_category');
        if (!empty($term_ids)) {
            $first = get_term(reset($term_ids), 'portfolio_category');
            if ($first && !is_wp_error($first)) {
                update_post_meta($post_id, '_category', $first->name);
            } else {
                delete_post_meta($post_id, '_category');
            }
        } else {
            delete_post_meta($post_id, '_category');
        }
    } else {
        wp_set_object_terms($post_id, array(), 'portfolio_category');
        delete_post_meta($post_id, '_category');
    }
    $featured = isset($_POST['featured']) ? '1' : '0';
    update_post_meta($post_id, '_featured', $featured);
}
add_action('save_post_portfolio', 'custom_theme_save_details');

/**
 * Keep _work_title in sync with post title when saving from block editor (no meta box in request).
 */
function feedingback_sync_work_title_on_portfolio_save( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( get_post_type( $post_id ) !== 'portfolio' || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    if ( isset( $_POST['custom_theme_details_nonce'] ) ) {
        return;
    }
    update_post_meta( $post_id, '_work_title', get_the_title( $post_id ) );
}
add_action( 'save_post_portfolio', 'feedingback_sync_work_title_on_portfolio_save', 20 );

/**
 * Enqueue media uploader scripts for gallery meta box
 */
function custom_theme_enqueue_media_uploader() {
    global $post_type;
    if ($post_type === 'portfolio') {
        wp_enqueue_media();
    }
}
add_action('admin_enqueue_scripts', 'custom_theme_enqueue_media_uploader');

/**
 * Block editor: show project content and layout when editing Portfolio (Project) posts.
 * Ensures default template is applied when content is empty so editor matches front-end preview.
 */
function feedingback_enqueue_block_editor_assets() {
    $is_portfolio = false;
    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'portfolio') {
        $is_portfolio = true;
    }
    if (!$is_portfolio && isset($_GET['post'])) {
        $post_id = absint($_GET['post']);
        if ($post_id && get_post_type($post_id) === 'portfolio') {
            $is_portfolio = true;
        }
    }
    if (!$is_portfolio) {
        return;
    }
    wp_enqueue_script(
        'feedingback-portfolio-editor',
        get_template_directory_uri() . '/js/portfolio-editor.js',
        array('wp-blocks', 'wp-element', 'wp-data', 'wp-block-editor', 'wp-dom-ready'),
        '1.0.0',
        true
    );
}
add_action('enqueue_block_editor_assets', 'feedingback_enqueue_block_editor_assets');

/**
 * Block editor: ensure page editor loads with a usable block when content is empty.
 * Fixes blank editor on pages (e.g. Upcoming and press using the Press template).
 */
function feedingback_enqueue_page_editor_assets() {
    $is_page = false;
    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'page') {
        $is_page = true;
    }
    if (!$is_page && isset($_GET['post'])) {
        $post_id = absint($_GET['post']);
        if ($post_id && get_post_type($post_id) === 'page') {
            $is_page = true;
        }
    }
    if (!$is_page) {
        return;
    }
    wp_enqueue_script(
        'feedingback-page-editor',
        get_template_directory_uri() . '/js/page-editor.js',
        array('wp-blocks', 'wp-element', 'wp-data', 'wp-block-editor', 'wp-dom-ready'),
        '1.0.0',
        true
    );
}
add_action('enqueue_block_editor_assets', 'feedingback_enqueue_page_editor_assets');

/**
 * Use the Classic Editor for Portfolio (Project) posts so the edit screen reliably shows
 * the project title, featured media, thumbnail, and description field, and so all meta boxes
 * (Project Details, SEO, Project Gallery) save with the form.
 */
function feedingback_use_block_editor_for_portfolio($use, $post_type) {
    if ($post_type === 'portfolio') {
        return false;
    }
    return $use;
}
add_filter('use_block_editor_for_post_type', 'feedingback_use_block_editor_for_portfolio', 10, 2);

/**
 * Gallery Meta Box Callback
 */
function custom_theme_gallery_callback($post) {
    wp_nonce_field('custom_theme_gallery_nonce', 'custom_theme_gallery_nonce');
    
    $gallery_items = get_post_meta($post->ID, '_gallery_items', true);
    if (!is_array($gallery_items)) {
        $gallery_items = array();
    }
    ?>
    <div id="gallery-items-container">
        <p class="description"><?php _e('Add images, videos, or embeds to the project gallery. Each item will appear in a lightbox when clicked.', 'feedingback'); ?></p>
        <div id="gallery-items-list">
            <?php if (!empty($gallery_items)) : ?>
                <?php foreach ($gallery_items as $index => $item) : 
                    $item_type = $item['type'] ?? 'image';
                    $item_value = $item['value'] ?? '';
                    $item_caption = $item['caption'] ?? '';
                    $image_preview = '';
                    if ($item_type === 'image' && $item_value) {
                        $image_id = absint($item_value);
                        $image_url = wp_get_attachment_image_url($image_id, 'thumbnail');
                        if ($image_url) {
                            $image_preview = '<div class="gallery-image-preview" style="margin-top: 10px;"><img src="' . esc_url($image_url) . '" style="max-width: 150px; height: auto; display: block;" /></div>';
                        }
                    }
                ?>
                    <div class="gallery-item-row" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; background: #f9f9f9;">
                        <p>
                            <label><strong><?php _e('Type:', 'feedingback'); ?></strong></label><br>
                            <select name="gallery_items[<?php echo $index; ?>][type]" class="gallery-item-type" style="width: 100%;">
                                <option value="image" <?php selected($item_type, 'image'); ?>><?php _e('Image', 'feedingback'); ?></option>
                                <option value="video" <?php selected($item_type, 'video'); ?>><?php _e('Video (YouTube/Vimeo URL)', 'feedingback'); ?></option>
                                <option value="embed" <?php selected($item_type, 'embed'); ?>><?php _e('Embed (iframe URL)', 'feedingback'); ?></option>
                            </select>
                        </p>
                        <p class="gallery-media-field">
                            <label><strong><?php _e('Media:', 'feedingback'); ?></strong></label><br>
                            <input type="hidden" name="gallery_items[<?php echo $index; ?>][value]" class="gallery-media-id" value="<?php echo esc_attr($item_value); ?>" />
                            <?php if ($item_type === 'image') : ?>
                                <button type="button" class="button choose-media-button" data-item-index="<?php echo $index; ?>"><?php _e('Choose Media', 'feedingback'); ?></button>
                                <button type="button" class="button remove-media-button" style="display: <?php echo $item_value ? 'inline-block' : 'none'; ?>;"><?php _e('Remove', 'feedingback'); ?></button>
                                <?php echo $image_preview; ?>
                            <?php else : ?>
                                <input type="text" name="gallery_items[<?php echo $index; ?>][value]" class="widefat gallery-media-url" value="<?php echo esc_attr($item_value); ?>" placeholder="<?php _e('Enter Video/Embed URL', 'feedingback'); ?>" />
                            <?php endif; ?>
                        </p>
                        <p>
                            <label><strong><?php _e('Caption (optional):', 'feedingback'); ?></strong></label><br>
                            <input type="text" name="gallery_items[<?php echo $index; ?>][caption]" value="<?php echo esc_attr($item_caption); ?>" class="widefat" placeholder="<?php _e('Caption text', 'feedingback'); ?>">
                        </p>
                        <button type="button" class="button remove-gallery-item"><?php _e('Remove Item', 'feedingback'); ?></button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <p>
            <button type="button" id="add-gallery-item" class="button button-secondary"><?php _e('+ Add Gallery Item', 'feedingback'); ?></button>
        </p>
    </div>
    <script>
    jQuery(document).ready(function($) {
        var itemIndex = <?php echo count($gallery_items); ?>;
        var currentMediaRow = null;
        
        // Initialize media frame
        function openMediaFrame(row) {
            var mediaFrame = wp.media({
                title: '<?php _e('Choose Media', 'feedingback'); ?>',
                button: {
                    text: '<?php _e('Use this media', 'feedingback'); ?>'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });
            
            mediaFrame.on('select', function() {
                var attachment = mediaFrame.state().get('selection').first().toJSON();
                
                row.find('.gallery-media-id').val(attachment.id);
                
                // Show preview
                var preview = $('<div class="gallery-image-preview" style="margin-top: 10px;"><img src="' + (attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url) + '" style="max-width: 150px; height: auto; display: block;" /></div>');
                row.find('.gallery-image-preview').remove();
                row.find('.gallery-media-field').append(preview);
                
                // Show remove button
                row.find('.remove-media-button').show();
                
                mediaFrame.close();
            });
            
            mediaFrame.open();
        }
        
        // Choose media button
        $(document).on('click', '.choose-media-button', function(e) {
            e.preventDefault();
            var row = $(this).closest('.gallery-item-row');
            openMediaFrame(row);
        });
        
        // Remove media button
        $(document).on('click', '.remove-media-button', function(e) {
            e.preventDefault();
            var row = $(this).closest('.gallery-item-row');
            row.find('.gallery-media-id').val('');
            row.find('.gallery-image-preview').remove();
            $(this).hide();
        });
        
        // Handle type change
        $(document).on('change', '.gallery-item-type', function() {
            var row = $(this).closest('.gallery-item-row');
            var type = $(this).val();
            var mediaField = row.find('.gallery-media-field');
            var currentValue = row.find('.gallery-media-id').val() || row.find('.gallery-media-url').val();
            var inputName = row.find('input[name*="[value]"]').attr('name') || 'gallery_items[0][value]';
            
            if (type === 'image') {
                mediaField.html(
                    '<label><strong><?php _e('Media:', 'feedingback'); ?></strong></label><br>' +
                    '<input type="hidden" name="' + inputName + '" class="gallery-media-id" value="' + (currentValue || '') + '" />' +
                    '<button type="button" class="button choose-media-button"><?php _e('Choose Media', 'feedingback'); ?></button>' +
                    '<button type="button" class="button remove-media-button" style="display: ' + (currentValue ? 'inline-block' : 'none') + ';"><?php _e('Remove', 'feedingback'); ?></button>'
                );
                if (currentValue) {
                    var imageId = parseInt(currentValue);
                    if (imageId) {
                        $.ajax({
                            url: ajaxurl,
                            type: 'POST',
                            data: {
                                action: 'get_attachment_url',
                                attachment_id: imageId
                            },
                            success: function(response) {
                                if (response.success && response.data.thumbnail) {
                                    var preview = $('<div class="gallery-image-preview" style="margin-top: 10px;"><img src="' + response.data.thumbnail + '" style="max-width: 150px; height: auto; display: block;" /></div>');
                                    mediaField.append(preview);
                                }
                            }
                        });
                    }
                }
            } else {
                mediaField.html(
                    '<label><strong><?php _e('Media:', 'feedingback'); ?></strong></label><br>' +
                    '<input type="text" name="' + inputName + '" class="widefat gallery-media-url" value="' + (currentValue || '') + '" placeholder="<?php _e('Enter Video/Embed URL', 'feedingback'); ?>" />'
                );
            }
        });
        
        $('#add-gallery-item').on('click', function() {
            var html = '<div class="gallery-item-row" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; background: #f9f9f9;">' +
                '<p><label><strong><?php _e('Type:', 'feedingback'); ?></strong></label><br>' +
                '<select name="gallery_items[' + itemIndex + '][type]" class="gallery-item-type" style="width: 100%;">' +
                '<option value="image"><?php _e('Image', 'feedingback'); ?></option>' +
                '<option value="video"><?php _e('Video (YouTube/Vimeo URL)', 'feedingback'); ?></option>' +
                '<option value="embed"><?php _e('Embed (iframe URL)', 'feedingback'); ?></option>' +
                '</select></p>' +
                '<p class="gallery-media-field"><label><strong><?php _e('Media:', 'feedingback'); ?></strong></label><br>' +
                '<input type="hidden" name="gallery_items[' + itemIndex + '][value]" class="gallery-media-id" value="" />' +
                '<button type="button" class="button choose-media-button"><?php _e('Choose Media', 'feedingback'); ?></button>' +
                '<button type="button" class="button remove-media-button" style="display: none;"><?php _e('Remove', 'feedingback'); ?></button></p>' +
                '<p><label><strong><?php _e('Caption (optional):', 'feedingback'); ?></strong></label><br>' +
                '<input type="text" name="gallery_items[' + itemIndex + '][caption]" value="" class="widefat" placeholder="<?php _e('Caption text', 'feedingback'); ?>"></p>' +
                '<button type="button" class="button remove-gallery-item"><?php _e('Remove Item', 'feedingback'); ?></button>' +
                '</div>';
            $('#gallery-items-list').append(html);
            itemIndex++;
        });
        
        $(document).on('click', '.remove-gallery-item', function() {
            $(this).closest('.gallery-item-row').remove();
        });
    });
    </script>
    <?php
}

/**
 * AJAX handler to get attachment URL for preview
 */
function custom_theme_get_attachment_url() {
    if (!current_user_can('upload_files')) {
        wp_send_json_error();
    }
    $attachment_id = intval($_POST['attachment_id'] ?? 0);
    if (!$attachment_id) {
        wp_send_json_error();
    }
    $thumbnail = wp_get_attachment_image_url($attachment_id, 'thumbnail');
    wp_send_json_success(array('thumbnail' => $thumbnail));
}
add_action('wp_ajax_get_attachment_url', 'custom_theme_get_attachment_url');

/**
 * Save Gallery Meta Box
 */
function custom_theme_save_gallery($post_id) {
    if (!isset($_POST['custom_theme_gallery_nonce']) || !wp_verify_nonce($_POST['custom_theme_gallery_nonce'], 'custom_theme_gallery_nonce')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['gallery_items']) && is_array($_POST['gallery_items'])) {
        $gallery_items = array();
        foreach ($_POST['gallery_items'] as $item) {
            if (!empty($item['value'])) {
                $gallery_items[] = array(
                    'type' => sanitize_text_field($item['type']),
                    'value' => sanitize_text_field($item['value']),
                    'caption' => sanitize_text_field($item['caption'] ?? ''),
                );
            }
        }
        update_post_meta($post_id, '_gallery_items', $gallery_items);
    } else {
        delete_post_meta($post_id, '_gallery_items');
    }
}
add_action('save_post_portfolio', 'custom_theme_save_gallery');

/**
 * Register project_year meta field
 */
function custom_theme_register_project_year_meta() {
    register_post_meta('portfolio', '_year', array(
        'type'              => 'string',
        'description'       => 'Project year',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => function() { return current_user_can('edit_posts'); },
    ));
}
add_action('init', 'custom_theme_register_project_year_meta');

/**
 * Headless REST fields.
 *
 * The `_year` meta is "protected" (leading underscore), so it is not surfaced in
 * the default `meta` object of the REST response. Expose it (and the gallery) as
 * clean top-level fields for the headless frontend to consume.
 */
function feedingback_register_headless_rest_fields() {
    register_rest_field('portfolio', 'year', array(
        'get_callback' => function ($post) {
            return get_post_meta($post['id'], '_year', true);
        },
        'schema' => array(
            'description' => 'Project year',
            'type'        => 'string',
            'context'     => array('view', 'edit'),
        ),
    ));

    register_rest_field('portfolio', 'gallery', array(
        'get_callback' => function ($post) {
            $items = get_post_meta($post['id'], '_gallery_items', true);
            if (!is_array($items)) {
                return array();
            }
            $resolved = array();
            foreach ($items as $item) {
                if (!is_array($item) || empty($item['value'])) {
                    continue;
                }
                $type = isset($item['type']) ? (string) $item['type'] : 'image';
                $value = (string) $item['value'];
                $url = '';
                if ($type === 'image' && ctype_digit($value)) {
                    $url = wp_get_attachment_url((int) $value) ?: '';
                } else {
                    $url = esc_url_raw($value);
                }
                if ($url === '') {
                    continue;
                }
                $resolved[] = array(
                    'type'    => $type,
                    'url'     => $url,
                    'caption' => isset($item['caption']) ? (string) $item['caption'] : '',
                );
            }
            return $resolved;
        },
        'schema' => array(
            'description' => 'Project gallery items',
            'type'        => 'array',
            'context'     => array('view', 'edit'),
        ),
    ));
}
add_action('rest_api_init', 'feedingback_register_headless_rest_fields');

/**
 * Headless footer: press publications carousel + press kit links.
 */
function feedingback_register_headless_press_route() {
    register_rest_route('feedingback/v1', '/press-footer', array(
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function () {
            $raw = json_decode(get_theme_mod('press_publications_items', '[]'), true);
            $publications = array();

            if (is_array($raw)) {
                foreach ($raw as $item) {
                    $image_id = isset($item['image_id']) ? (int) $item['image_id'] : 0;
                    if (!$image_id) {
                        continue;
                    }
                    $image_url = wp_get_attachment_image_url($image_id, 'press-card');
                    if (!$image_url) {
                        $image_url = wp_get_attachment_image_url($image_id, 'full');
                    }
                    if (!$image_url) {
                        continue;
                    }
                    $publications[] = array(
                        'title' => isset($item['title']) ? (string) $item['title'] : '',
                        'url'   => !empty($item['url']) ? esc_url_raw($item['url']) : '',
                        'image' => array(
                            'url' => $image_url,
                            'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true) ?: '',
                        ),
                    );
                }
            }

            $panel = feedingback_get_footer_panel_data();

            return rest_ensure_response(array_merge(
                array('publications' => $publications),
                $panel
            ));
        },
    ));
}
add_action('rest_api_init', 'feedingback_register_headless_press_route');

/**
 * Press kit gallery for the headless side panel.
 */
function feedingback_register_press_kit_route() {
    register_rest_route('feedingback/v1', '/press-kit', array(
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function () {
            $ready = feedingback_ensure_press_kit_has_items();
            if (is_wp_error($ready)) {
                return $ready;
            }

            return rest_ensure_response(array(
                'items' => feedingback_get_press_kit_items(),
            ));
        },
    ));
}
add_action('rest_api_init', 'feedingback_register_press_kit_route');

/**
 * Subscribe an email to the MailChimp audience (theme mod credentials).
 *
 * @return true|WP_Error
 */
function feedingback_mailchimp_subscribe($email) {
    $api_key = trim((string) get_theme_mod('mailchimp_api_key', ''));
    $list_id = trim((string) get_theme_mod('mailchimp_list_id', ''));

    if ($api_key === '' || $list_id === '') {
        return new WP_Error(
            'mailchimp_not_configured',
            __('Mailing list is not configured yet.', 'feedingback'),
            array('status' => 503)
        );
    }

    $dash = strrpos($api_key, '-');
    if ($dash === false) {
        return new WP_Error(
            'mailchimp_invalid_key',
            __('Invalid MailChimp API key.', 'feedingback'),
            array('status' => 500)
        );
    }

    $dc  = substr($api_key, $dash + 1);
    $url = sprintf(
        'https://%s.api.mailchimp.com/3.0/lists/%s/members',
        rawurlencode($dc),
        rawurlencode($list_id)
    );

    $response = wp_remote_post($url, array(
        'timeout' => 15,
        'headers' => array(
            'Authorization' => 'Basic ' . base64_encode('user:' . $api_key),
            'Content-Type'  => 'application/json',
        ),
        'body' => wp_json_encode(array(
            'email_address' => $email,
            'status'        => 'subscribed',
        )),
    ));

    if (is_wp_error($response)) {
        return $response;
    }

    $code = (int) wp_remote_retrieve_response_code($response);
    $body = json_decode(wp_remote_retrieve_body($response), true);

    if ($code >= 200 && $code < 300) {
        return true;
    }

    if ($code === 400 && is_array($body) && ($body['title'] ?? '') === 'Member Exists') {
        return true;
    }

    $detail = is_array($body) && !empty($body['detail'])
        ? (string) $body['detail']
        : __('Could not subscribe. Please try again.', 'feedingback');

    return new WP_Error('mailchimp_error', $detail, array('status' => $code >= 400 ? $code : 502));
}

/**
 * Headless + theme: mailing list subscribe (MailChimp).
 */
function feedingback_handle_mailing_subscribe($email) {
    $email = sanitize_email($email);

    if (!is_email($email)) {
        return new WP_Error(
            'invalid_email',
            __('Invalid email address.', 'feedingback'),
            array('status' => 400)
        );
    }

    $result = feedingback_mailchimp_subscribe($email);

    if (!is_wp_error($result)) {
        return array('message' => __('Successfully subscribed!', 'feedingback'));
    }

    if ($result->get_error_code() === 'mailchimp_not_configured') {
        $subscribers = get_option('custom_theme_subscribers', array());
        if (!is_array($subscribers)) {
            $subscribers = array();
        }
        if (!in_array($email, $subscribers, true)) {
            $subscribers[] = $email;
            update_option('custom_theme_subscribers', $subscribers);
        }
        return array('message' => __('Successfully subscribed!', 'feedingback'));
    }

    return $result;
}

function feedingback_register_headless_subscribe_route() {
    register_rest_route('feedingback/v1', '/subscribe', array(
        'methods'             => 'POST',
        'permission_callback' => '__return_true',
        'callback'            => function ($request) {
            $email = $request->get_param('email');
            $result = feedingback_handle_mailing_subscribe($email);

            if (is_wp_error($result)) {
                return $result;
            }

            return rest_ensure_response($result);
        },
        'args' => array(
            'email' => array(
                'required'          => true,
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_email',
            ),
        ),
    ));
}
add_action('rest_api_init', 'feedingback_register_headless_subscribe_route');

/**
 * SEO Meta Box Callback
 */
function custom_theme_seo_callback($post) {
    wp_nonce_field('custom_theme_seo_nonce', 'custom_theme_seo_nonce');
    
    $seo_title = get_post_meta($post->ID, '_seo_title', true);
    $seo_description = get_post_meta($post->ID, '_seo_description', true);
    $seo_keywords = get_post_meta($post->ID, '_seo_keywords', true);
    ?>
    <div style="margin-bottom: 15px;">
        <label for="seo_title" style="display: block; margin-bottom: 5px; font-weight: 600;">
            <?php _e('SEO Title (Meta Title):', 'feedingback'); ?>
        </label>
        <input type="text" id="seo_title" name="seo_title" value="<?php echo esc_attr($seo_title); ?>" class="widefat" placeholder="Leave empty to use post title">
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="seo_description" style="display: block; margin-bottom: 5px; font-weight: 600;">
            <?php _e('Meta Description:', 'feedingback'); ?>
        </label>
        <textarea id="seo_description" name="seo_description" rows="3" class="widefat" placeholder="Brief description for search engines"><?php echo esc_textarea($seo_description); ?></textarea>
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="seo_keywords" style="display: block; margin-bottom: 5px; font-weight: 600;">
            <?php _e('Focus Keywords:', 'feedingback'); ?>
        </label>
        <input type="text" id="seo_keywords" name="seo_keywords" value="<?php echo esc_attr($seo_keywords); ?>" class="widefat" placeholder="e.g., sound art, installation, performance">
    </div>
    <?php
}

/**
 * Save SEO Meta Data
 */
function custom_theme_save_seo($post_id) {
    if (get_post_type($post_id) !== 'portfolio') {
        return;
    }
    if (!isset($_POST['custom_theme_seo_nonce']) || !wp_verify_nonce($_POST['custom_theme_seo_nonce'], 'custom_theme_seo_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['seo_title'])) {
        update_post_meta($post_id, '_seo_title', sanitize_text_field($_POST['seo_title']));
    }
    
    if (isset($_POST['seo_description'])) {
        update_post_meta($post_id, '_seo_description', sanitize_textarea_field($_POST['seo_description']));
    }
    
    if (isset($_POST['seo_keywords'])) {
        update_post_meta($post_id, '_seo_keywords', sanitize_text_field($_POST['seo_keywords']));
    }
}
add_action('save_post', 'custom_theme_save_seo');

// SEO meta tags and structured data are handled by inc/seo-ai.php (canonical, description, OG, Twitter Card, JSON-LD).

/**
 * Customizer Settings
 */
function custom_theme_customize_register($wp_customize) {
    // Design panel (Appearance > Design > Styles)
    $wp_customize->add_panel('feedingback_design_panel', array(
        'title'       => __('Design', 'feedingback'),
        'description' => __('Global design and typography settings.', 'feedingback'),
        'priority'    => 30,
    ));

    $wp_customize->add_section('feedingback_styles_section', array(
        'title'       => __('Styles', 'feedingback'),
        'description' => __('Edit global type styles used across the site. These override the theme’s default typography in the CSS.', 'feedingback'),
        'priority'    => 10,
        'panel'       => 'feedingback_design_panel',
    ));

    // Font family
    $wp_customize->add_setting('feedingback_global_font_family', array(
        'default'           => 'inter',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('feedingback_global_font_family', array(
        'label'   => __('Font family', 'feedingback'),
        'section' => 'feedingback_styles_section',
        'type'    => 'select',
        'choices' => array(
            'inter' => __('Inter (theme default)', 'feedingback'),
            'system' => __('System (system-ui, sans-serif)', 'feedingback'),
        ),
    ));

    // Body font size
    $wp_customize->add_setting('feedingback_global_font_size', array(
        'default'           => '16',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('feedingback_global_font_size', array(
        'label'   => __('Body font size', 'feedingback'),
        'section' => 'feedingback_styles_section',
        'type'    => 'select',
        'choices' => array(
            '14' => __('14px (Small)', 'feedingback'),
            '16' => __('16px (Medium)', 'feedingback'),
            '18' => __('18px (Large)', 'feedingback'),
            '20' => __('20px (Extra large)', 'feedingback'),
        ),
    ));

    // Line height
    $wp_customize->add_setting('feedingback_global_line_height', array(
        'default'           => '1.6',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('feedingback_global_line_height', array(
        'label'   => __('Line height', 'feedingback'),
        'section' => 'feedingback_styles_section',
        'type'    => 'select',
        'choices' => array(
            '1.4' => __('1.4', 'feedingback'),
            '1.5' => __('1.5', 'feedingback'),
            '1.6' => __('1.6 (theme default)', 'feedingback'),
            '1.8' => __('1.8', 'feedingback'),
            '2'   => __('2', 'feedingback'),
        ),
    ));

    // Heading font weight
    $wp_customize->add_setting('feedingback_heading_font_weight', array(
        'default'           => '300',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('feedingback_heading_font_weight', array(
        'label'   => __('Heading font weight', 'feedingback'),
        'section' => 'feedingback_styles_section',
        'type'    => 'select',
        'choices' => array(
            '300' => __('300 (Light)', 'feedingback'),
            '400' => __('400 (Normal)', 'feedingback'),
            '500' => __('500 (Medium)', 'feedingback'),
        ),
    ));

    // Heading 2 size (content area)
    $wp_customize->add_setting('feedingback_heading2_size', array(
        'default'           => '32',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('feedingback_heading2_size', array(
        'label'       => __('Heading 2 font size (px)', 'feedingback'),
        'section'     => 'feedingback_styles_section',
        'type'        => 'number',
        'input_attrs' => array('min' => 12, 'max' => 72, 'step' => 1),
    ));

    // Heading 3 size
    $wp_customize->add_setting('feedingback_heading3_size', array(
        'default'           => '24',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('feedingback_heading3_size', array(
        'label'       => __('Heading 3 font size (px)', 'feedingback'),
        'section'     => 'feedingback_styles_section',
        'type'        => 'number',
        'input_attrs' => array('min' => 12, 'max' => 72, 'step' => 1),
    ));

    // Heading 4 size
    $wp_customize->add_setting('feedingback_heading4_size', array(
        'default'           => '20',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('feedingback_heading4_size', array(
        'label'       => __('Heading 4 font size (px)', 'feedingback'),
        'section'     => 'feedingback_styles_section',
        'type'        => 'number',
        'input_attrs' => array('min' => 12, 'max' => 72, 'step' => 1),
    ));

    // Site Logo Section
    $wp_customize->add_setting('site_logo', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'site_logo', array(
        'label'       => __('Site Logo', 'feedingback'),
        'description' => __('Upload a logo (PNG or SVG) to replace the site title text. Leave empty to use text.', 'feedingback'),
        'section'     => 'title_tagline',
        'mime_type'   => 'image',
        'priority'    => 10,
    )));
    // Contact Form Settings
    $wp_customize->add_section('custom_theme_contact_section', array(
        'title'    => __('Contact Form Settings', 'feedingback'),
        'priority' => 41,
    ));
    
    $wp_customize->add_setting('contact_email', array(
        'default'           => get_option('admin_email'),
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('contact_email', array(
        'label'       => __('Contact Form Email', 'feedingback'),
        'description' => __('Email address where contact form submissions will be sent.', 'feedingback'),
        'section'     => 'custom_theme_contact_section',
        'type'        => 'email',
    ));
    
    // Portfolio Settings
    $wp_customize->add_section('custom_theme_portfolio_section', array(
        'title'    => __('Portfolio Settings', 'feedingback'),
        'priority' => 35,
    ));
    
    $wp_customize->add_setting('portfolio_order', array(
        'default'           => 'date_desc',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('portfolio_order', array(
        'label'    => __('Portfolio Post Order', 'feedingback'),
        'section'  => 'custom_theme_portfolio_section',
        'type'     => 'select',
        'choices'  => array(
            'date_desc' => __('Date (Newest First)', 'feedingback'),
            'date_asc'  => __('Date (Oldest First)', 'feedingback'),
            'title_asc' => __('Title (A-Z)', 'feedingback'),
            'title_desc' => __('Title (Z-A)', 'feedingback'),
            'menu_order' => __('Custom Order', 'feedingback'),
        ),
    ));
    
    // Footer Settings
    $wp_customize->add_section('custom_theme_footer_section', array(
        'title'    => __('Footer Settings', 'feedingback'),
        'priority' => 40,
    ));
    
    $wp_customize->add_setting('biography_accordion_default', array(
        'default'           => 'closed',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('biography_accordion_default', array(
        'label'       => __('Biography Accordion Default State', 'feedingback'),
        'description' => __('Choose whether the Biography accordion should be open or closed by default.', 'feedingback'),
        'section'     => 'custom_theme_footer_section',
        'type'        => 'select',
        'choices'     => array(
            'closed' => __('Closed', 'feedingback'),
            'open'   => __('Open', 'feedingback'),
        ),
    ));

    $wp_customize->add_setting('mailchimp_api_key', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mailchimp_api_key', array(
        'label'       => __('MailChimp API Key', 'feedingback'),
        'description' => __('Used for the footer mailing list on the headless site. Format: key-datacenter (e.g. xxxxx-us1).', 'feedingback'),
        'section'     => 'custom_theme_footer_section',
        'type'        => 'password',
    ));

    $wp_customize->add_setting('mailchimp_list_id', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mailchimp_list_id', array(
        'label'       => __('MailChimp Audience ID', 'feedingback'),
        'description' => __('Audience / list ID from MailChimp (Audience → Settings → Audience ID).', 'feedingback'),
        'section'     => 'custom_theme_footer_section',
        'type'        => 'text',
    ));

    // Press page (Upcoming and press) – button links
    $wp_customize->add_section('custom_theme_press_section', array(
        'title'    => __('Press Page', 'feedingback'),
        'priority' => 42,
    ));
    $wp_customize->add_setting('press_email', array(
        'default'           => get_option('admin_email'),
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('press_email', array(
        'label'   => __('Email (for Email button)', 'feedingback'),
        'section' => 'custom_theme_press_section',
        'type'    => 'email',
    ));
    $wp_customize->add_setting('press_artist_cv_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('press_artist_cv_url', array(
        'label'   => __('Artist CV URL', 'feedingback'),
        'section' => 'custom_theme_press_section',
        'type'    => 'url',
    ));
    $wp_customize->add_setting('press_prof_cv_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('press_prof_cv_url', array(
        'label'   => __('Professional CV URL', 'feedingback'),
        'section' => 'custom_theme_press_section',
        'type'    => 'url',
    ));
    $wp_customize->add_setting('press_instagram_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('press_instagram_url', array(
        'label'   => __('Instagram URL', 'feedingback'),
        'section' => 'custom_theme_press_section',
        'type'    => 'url',
    ));
}
add_action('customize_register', 'custom_theme_customize_register');

/**
 * Output global typography CSS from Design > Styles (theme_mod)
 */
function feedingback_styles_inline_css() {
    $font_family  = get_theme_mod('feedingback_global_font_family', 'inter');
    $font_size    = get_theme_mod('feedingback_global_font_size', '16');
    $line_height  = get_theme_mod('feedingback_global_line_height', '1.6');
    $heading_wt   = get_theme_mod('feedingback_heading_font_weight', '300');
    $h2_size      = get_theme_mod('feedingback_heading2_size', '32');
    $h3_size      = get_theme_mod('feedingback_heading3_size', '24');
    $h4_size      = get_theme_mod('feedingback_heading4_size', '20');

    $stack = ($font_family === 'system')
        ? "system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif"
        : "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";

    $css = sprintf(
        "/* Design > Styles */\nbody,.footer-content-text,.content-page-content{font-family:%s;font-size:%spx;line-height:%s;}\n.content-page-content h2,.footer-content-text h2{font-size:%spx;font-weight:%s;}\n.content-page-content h3,.footer-content-text h3{font-size:%spx;font-weight:%s;}\n.content-page-content h4,.footer-content-text h4{font-size:%spx;font-weight:%s;}",
        $stack,
        $font_size,
        $line_height,
        $h2_size,
        $heading_wt,
        $h3_size,
        $heading_wt,
        $h4_size,
        $heading_wt
    );

    wp_add_inline_style('feedingback-style', $css);
}
add_action('wp_enqueue_scripts', 'feedingback_styles_inline_css', 20);

/**
 * Handle mailing list subscription (AJAX)
 */
function custom_theme_handle_subscription() {
    $email = sanitize_email($_POST['email'] ?? '');
    $result = feedingback_handle_mailing_subscribe($email);

    if (is_wp_error($result)) {
        wp_send_json_error(array('message' => $result->get_error_message()));
        return;
    }

    wp_send_json_success($result);
}
add_action('wp_ajax_subscribe_email', 'custom_theme_handle_subscription');
add_action('wp_ajax_nopriv_subscribe_email', 'custom_theme_handle_subscription');

/**
 * Handle Contact Form Submission
 */
function custom_theme_handle_contact_form() {
    if (!isset($_POST['contact_form_nonce']) || !wp_verify_nonce($_POST['contact_form_nonce'], 'contact_form_action')) {
        wp_die(__('Security check failed', 'feedingback'));
    }
    
    $name = isset($_POST['contact_name']) ? sanitize_text_field($_POST['contact_name']) : '';
    $email = isset($_POST['contact_email']) ? sanitize_email($_POST['contact_email']) : '';
    $message = isset($_POST['contact_message']) ? sanitize_textarea_field($_POST['contact_message']) : '';
    
    if (empty($name) || empty($email) || empty($message) || !is_email($email)) {
        wp_redirect(add_query_arg('contact', 'error', wp_get_referer()));
        exit;
    }
    
    $recipient_email = get_theme_mod('contact_email', get_option('admin_email'));
    if (empty($recipient_email) || !is_email($recipient_email)) {
        $recipient_email = get_option('admin_email');
    }
    
    $subject = 'Someone sent you a message online';
    $email_body = "Hey, someone has sent you a message from your site.\n\n";
    $email_body .= "-----------------------------------\n\n";
    $email_body .= "Name: " . $name . "\n";
    $email_body .= "Email: " . $email . "\n\n";
    $email_body .= "Message:\n";
    $email_body .= $message . "\n\n";
    $email_body .= "-----------------------------------\n\n";
    $email_body .= "Sent from: " . home_url() . "\n";
    $email_body .= "Date: " . date('F j, Y \a\t g:i a') . "\n";
    
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <' . $recipient_email . '>',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );
    
    wp_mail($recipient_email, $subject, $email_body, $headers);
    
    wp_redirect(add_query_arg('contact', 'success', wp_get_referer()));
    exit;
}
add_action('admin_post_nopriv_submit_contact_form', 'custom_theme_handle_contact_form');
add_action('admin_post_submit_contact_form', 'custom_theme_handle_contact_form');

/**
 * Custom Excerpt Length
 */
function custom_theme_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'custom_theme_excerpt_length');

/**
 * Custom Excerpt More
 */
function custom_theme_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'custom_theme_excerpt_more');

/**
 * Add custom body classes
 */
function custom_theme_body_classes($classes) {
    if (is_home() || is_front_page()) {
        $classes[] = 'homepage';
    }
    if (is_singular('portfolio')) {
        $classes[] = 'single-project';
    }
    return $classes;
}
add_filter('body_class', 'custom_theme_body_classes');

/**
 * Remove default WordPress emoji scripts for better performance
 */
function custom_theme_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
}
add_action('init', 'custom_theme_disable_emojis');

/**
 * Add Quick Edit fields for Portfolio posts
 */

// Add custom columns to portfolio list
function custom_theme_add_portfolio_columns($columns) {
    // Insert Year column after title
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['portfolio_year'] = __('Year', 'feedingback');
        }
    }
    return $new_columns;
}
add_filter('manage_portfolio_posts_columns', 'custom_theme_add_portfolio_columns');

// Populate custom columns
function custom_theme_populate_portfolio_columns($column, $post_id) {
    if ($column === 'portfolio_year') {
        $year = get_post_meta($post_id, '_year', true);
        if ($year) {
            echo esc_html($year);
        } else {
            echo '<span style="color: #999;">—</span>';
        }
    }
}
add_action('manage_portfolio_posts_custom_column', 'custom_theme_populate_portfolio_columns', 10, 2);

// Add Quick Edit fields
function custom_theme_add_quick_edit_fields($column_name, $post_type) {
    if ($post_type !== 'portfolio' || $column_name !== 'portfolio_year') {
        return;
    }
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <div class="inline-edit-group wp-clearfix">
                <label class="inline-edit-status alignleft">
                    <span class="title"><?php _e('Year', 'feedingback'); ?></span>
                    <input type="text" name="_year" class="portfolio_year" value="" placeholder="<?php _e('e.g., 2024', 'feedingback'); ?>">
                </label>
            </div>
            <div class="inline-edit-group wp-clearfix">
                <label class="inline-edit-status alignleft">
                    <span class="title"><?php _e('Featured Image', 'feedingback'); ?></span>
                    <div class="portfolio-featured-image-quick-edit" style="margin-top: 5px;">
                        <button type="button" class="button portfolio-set-featured-image" style="width: 100%;">
                            <?php _e('Set Featured Image', 'feedingback'); ?>
                        </button>
                        <button type="button" class="button portfolio-remove-featured-image" style="display: none; width: 100%; margin-top: 5px;">
                            <?php _e('Remove Featured Image', 'feedingback'); ?>
                        </button>
                        <div class="portfolio-featured-image-preview" style="margin-top: 10px; display: none;">
                            <img src="" alt="" style="max-width: 100%; height: auto; display: block;">
                        </div>
                        <input type="hidden" name="_thumbnail_id" class="portfolio_thumbnail_id" value="">
                    </div>
                </label>
            </div>
        </div>
    </fieldset>
    <?php
}
add_action('quick_edit_custom_box', 'custom_theme_add_quick_edit_fields', 10, 2);

// Enqueue scripts for Quick Edit
function custom_theme_enqueue_quick_edit_scripts($hook) {
    global $post_type;
    
    if ($hook !== 'edit.php' || $post_type !== 'portfolio') {
        return;
    }
    
    wp_enqueue_media();
    
    // Create inline script with proper escaping
    $script = "
    jQuery(document).ready(function($) {
        var \$wp_inline_edit = inlineEditPost.edit;
        
        // Override the inline edit function
        inlineEditPost.edit = function(id) {
            \$wp_inline_edit.apply(this, arguments);
            
            var post_id = 0;
            if (typeof(id) == 'object') {
                post_id = parseInt(this.getId(id));
            } else {
                post_id = parseInt(id);
            }
            
            if (post_id > 0) {
                // Get the row
                var \$row = $('#post-' + post_id);
                
                // Get year value
                var year = \$row.find('.column-portfolio_year').text().trim();
                if (year === '—' || year === '&mdash;') year = '';
                $('input[name=\"_year\"].portfolio_year').val(year);
                
                // Get featured image via AJAX
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'get_featured_image_url',
                        post_id: post_id
                    },
                    success: function(response) {
                        if (response.success) {
                            if (response.data.url && response.data.id) {
                                $('input[name=\"_thumbnail_id\"].portfolio_thumbnail_id').val(response.data.id);
                                $('.portfolio-featured-image-preview img').attr('src', response.data.url);
                                $('.portfolio-featured-image-preview').show();
                                $('.portfolio-set-featured-image').text('" . esc_js(__('Change Featured Image', 'feedingback')) . "');
                                $('.portfolio-remove-featured-image').show();
                            } else {
                                $('input[name=\"_thumbnail_id\"].portfolio_thumbnail_id').val('');
                                $('.portfolio-featured-image-preview').hide();
                                $('.portfolio-set-featured-image').text('" . esc_js(__('Set Featured Image', 'feedingback')) . "');
                                $('.portfolio-remove-featured-image').hide();
                            }
                        }
                    }
                });
            }
        };
        
        // Handle featured image button click
        $(document).on('click', '.portfolio-set-featured-image', function(e) {
            e.preventDefault();
            var button = $(this);
            var frame = wp.media({
                title: '" . esc_js(__('Select Featured Image', 'feedingback')) . "',
                button: {
                    text: '" . esc_js(__('Use this image', 'feedingback')) . "'
                },
                multiple: false
            });
            
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('input[name=\"_thumbnail_id\"].portfolio_thumbnail_id').val(attachment.id);
                var imageUrl = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                $('.portfolio-featured-image-preview img').attr('src', imageUrl);
                $('.portfolio-featured-image-preview').show();
                button.text('" . esc_js(__('Change Featured Image', 'feedingback')) . "');
                $('.portfolio-remove-featured-image').show();
            });
            
            frame.open();
        });
        
        // Handle remove featured image
        $(document).on('click', '.portfolio-remove-featured-image', function(e) {
            e.preventDefault();
            $('input[name=\"_thumbnail_id\"].portfolio_thumbnail_id').val('');
            $('.portfolio-featured-image-preview').hide();
            $('.portfolio-set-featured-image').text('" . esc_js(__('Set Featured Image', 'feedingback')) . "');
            $(this).hide();
        });
    });
    ";
    
    wp_add_inline_script('jquery', $script);
}
add_action('admin_enqueue_scripts', 'custom_theme_enqueue_quick_edit_scripts');

// AJAX handler to get featured image URL
function custom_theme_get_featured_image_url() {
    $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;
    if (!$post_id || get_post_type($post_id) !== 'portfolio') {
        wp_send_json_error();
    }
    if (!current_user_can('edit_post', $post_id)) {
        wp_send_json_error();
    }
    $thumbnail_id = get_post_thumbnail_id($post_id);
    if ($thumbnail_id) {
        $thumbnail_url = wp_get_attachment_image_url($thumbnail_id, 'thumbnail');
        wp_send_json_success(array('url' => $thumbnail_url, 'id' => $thumbnail_id));
    } else {
        wp_send_json_success(array('url' => '', 'id' => 0));
    }
}
add_action('wp_ajax_get_featured_image_url', 'custom_theme_get_featured_image_url');

// Save Quick Edit data
function custom_theme_save_quick_edit($post_id) {
    // Check if this is an autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Check post type
    if (get_post_type($post_id) !== 'portfolio') {
        return;
    }
    
    // Check if this is a Quick Edit save
    // WordPress Quick Edit sends action=inline-save
    if (!isset($_POST['action']) || $_POST['action'] !== 'inline-save') {
        return;
    }
    
    // Save Year
    if (isset($_POST['_year'])) {
        $year = sanitize_text_field($_POST['_year']);
        if (!empty($year)) {
            update_post_meta($post_id, '_year', $year);
        } else {
            delete_post_meta($post_id, '_year');
        }
    }
    
    // Save Featured Image
    if (isset($_POST['_thumbnail_id'])) {
        $thumbnail_id = absint($_POST['_thumbnail_id']);
        if ($thumbnail_id > 0) {
            if (wp_get_attachment_url($thumbnail_id)) {
                set_post_thumbnail($post_id, $thumbnail_id);
            }
        } else {
            delete_post_meta($post_id, '_thumbnail_id');
        }
    }
}
add_action('save_post', 'custom_theme_save_quick_edit');
