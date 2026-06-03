<?php
/**
 * Footer Content Manager — grey panel on the headless site footer.
 *
 * @package Feedingback
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default footer nav links (headless grey panel).
 *
 * @return array<int, array{label: string, type: string, url: string, page_id: int}>
 */
function feedingback_default_footer_nav_links() {
    return array(
        array('label' => 'Projects', 'type' => 'internal', 'url' => '/', 'page_id' => 0),
        array('label' => 'Biography', 'type' => 'internal', 'url' => '/biography', 'page_id' => 0),
        array('label' => 'Bandcamp', 'type' => 'external', 'url' => 'https://bandcamp.com', 'page_id' => 0),
        array('label' => 'Contact', 'type' => 'internal', 'url' => '/contact', 'page_id' => 0),
    );
}

/**
 * Resolve a media attachment ID to a public URL.
 */
function feedingback_attachment_url($attachment_id) {
    $attachment_id = (int) $attachment_id;
    if (!$attachment_id) {
        return '';
    }
    $url = wp_get_attachment_url($attachment_id);
    return $url ? esc_url_raw($url) : '';
}

/**
 * Press kit image attachment IDs (gallery), with legacy single-file fallback.
 *
 * @return int[]
 */
function feedingback_get_press_kit_image_ids() {
    $raw = json_decode(get_theme_mod('press_kit_images', '[]'), true);
    $ids = array();

    if (is_array($raw)) {
        foreach ($raw as $id) {
            $id = absint($id);
            if ($id) {
                $ids[] = $id;
            }
        }
    }

    if (empty($ids)) {
        $legacy = (int) get_theme_mod('press_kit_attachment_id', 0);
        if ($legacy) {
            $ids[] = $legacy;
        }
    }

    return $ids;
}

/**
 * Press kit items for the headless unlock response.
 *
 * @return array<int, array{id: int, url: string, alt: string, filename: string}>
 */
function feedingback_get_press_kit_items() {
    $items = array();

    foreach (feedingback_get_press_kit_image_ids() as $id) {
        $url = wp_get_attachment_url($id);
        if (!$url) {
            continue;
        }

        $path = get_attached_file($id);
        $filename = $path ? basename($path) : basename((string) parse_url($url, PHP_URL_PATH));

        $items[] = array(
            'id'       => $id,
            'url'      => esc_url_raw($url),
            'alt'      => (string) get_post_meta($id, '_wp_attachment_image_alt', true),
            'filename' => $filename,
        );
    }

    return $items;
}

/**
 * Ensure the press kit has at least one image.
 *
 * @return true|WP_Error
 */
function feedingback_ensure_press_kit_has_items() {
    if (empty(feedingback_get_press_kit_items())) {
        return new WP_Error(
            'press_kit_empty',
            __('The press kit has no images yet. Add images under Appearance → Footer Content → Press kit images.', 'feedingback'),
            array('status' => 404)
        );
    }

    return true;
}

/**
 * Map a footer nav item to a headless site href.
 *
 * @param string $type      internal|external
 * @param int    $page_id   WordPress page ID for internal links.
 * @param string $url       Stored URL fallback.
 * @return string
 */
function feedingback_headless_link_href($type, $page_id, $url) {
    $type = (string) $type;
    $page_id = (int) $page_id;
    $url = (string) $url;

    if ($type === 'internal' && $page_id) {
        $page = get_post($page_id);
        if ($page instanceof WP_Post && $page->post_status === 'publish') {
            if ((int) get_option('page_on_front') === $page_id) {
                return '/';
            }
            $permalink = get_permalink($page_id);
            if ($permalink) {
                $path = wp_make_link_relative($permalink);
                if (is_string($path) && $path !== '') {
                    return $path;
                }
            }
        }
    }

    if ($url !== '') {
        if ($url[0] === '/') {
            return $url;
        }
        $site_host = wp_parse_url(home_url(), PHP_URL_HOST);
        $link_host = wp_parse_url($url, PHP_URL_HOST);
        if ($link_host && $site_host && strcasecmp($link_host, $site_host) === 0) {
            $path = wp_parse_url($url, PHP_URL_PATH) ?: '/';
            $query = wp_parse_url($url, PHP_URL_QUERY);
            return $query ? $path . '?' . $query : $path;
        }
        return esc_url_raw($url);
    }

    return '';
}

/**
 * Footer nav links for the headless grey panel.
 *
 * @return array<int, array{label: string, href: string}>
 */
function feedingback_get_footer_nav_links() {
    $raw = json_decode(get_theme_mod('footer_nav_links', '[]'), true);
    if (!is_array($raw) || empty($raw)) {
        $raw = feedingback_default_footer_nav_links();
    }

    $links = array();
    foreach ($raw as $item) {
        $label = isset($item['label']) ? trim((string) $item['label']) : '';
        if ($label === '') {
            continue;
        }

        $type = isset($item['type']) ? (string) $item['type'] : 'internal';
        $page_id = isset($item['page_id']) ? (int) $item['page_id'] : 0;
        $url = isset($item['url']) ? (string) $item['url'] : '';

        $href = feedingback_headless_link_href($type, $page_id, $url);
        if ($href === '') {
            continue;
        }

        $links[] = array(
            'label' => $label,
            'href'  => $href,
        );
    }

    return $links;
}

/**
 * Headless footer panel payload (press kit column).
 *
 * @return array<string, mixed>
 */
function feedingback_get_footer_panel_data() {
    $artist_id = (int) get_theme_mod('press_artist_cv_attachment_id', 0);
    $prof_id   = (int) get_theme_mod('press_prof_cv_attachment_id', 0);

    $artist_url = feedingback_attachment_url($artist_id);
    if ($artist_url === '') {
        $artist_url = esc_url_raw(get_theme_mod('press_artist_cv_url', ''));
    }

    $prof_url = feedingback_attachment_url($prof_id);
    if ($prof_url === '') {
        $prof_url = esc_url_raw(get_theme_mod('press_prof_cv_url', ''));
    }

    return array(
        'panelHeading'      => (string) get_theme_mod('footer_panel_heading', 'Press kit and CV'),
        'artistCvUrl'       => $artist_url,
        'professionalCvUrl' => $prof_url,
        'artistCvLabel'   => (string) get_theme_mod('press_artist_cv_label', __('Artist CV', 'feedingback')),
        'professionalCvLabel' => (string) get_theme_mod('press_prof_cv_label', __('Professional CV', 'feedingback')),
        'pressKitAvailable' => !empty(feedingback_get_press_kit_items()),
        'footerLinks'       => feedingback_get_footer_nav_links(),
        'mailingList'       => array(
            'intro'       => (string) get_theme_mod(
                'mailing_list_intro',
                'To find out about upcoming events and performances, join the mailing list below.'
            ),
            'buttonLabel' => (string) get_theme_mod('mailing_list_button_label', 'Subscribe'),
        ),
    );
}

function custom_theme_add_footer_content_menu() {
    add_theme_page(
        __('Footer Content Manager', 'feedingback'),
        __('Footer Content', 'feedingback'),
        'edit_theme_options',
        'footer-content-manager',
        'custom_theme_render_footer_content_page'
    );
}
add_action('admin_menu', 'custom_theme_add_footer_content_menu');

/**
 * Scripts for Appearance → Footer Content.
 *
 * @param string $hook_suffix Admin screen hook.
 */
function feedingback_enqueue_footer_content_admin_assets($hook_suffix) {
    $on_footer_screen = ($hook_suffix === 'appearance_page_footer-content-manager')
        || (isset($_GET['page']) && $_GET['page'] === 'footer-content-manager');

    if (!$on_footer_screen) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script('jquery-ui-sortable');

    $script_path = get_template_directory() . '/js/footer-content-admin.js';
    $script_version = file_exists($script_path) ? (string) filemtime($script_path) : '1.0.0';

    wp_enqueue_script(
        'feedingback-footer-admin',
        get_template_directory_uri() . '/js/footer-content-admin.js',
        array('jquery', 'jquery-ui-sortable'),
        $script_version,
        true
    );

    $pages = get_pages(array(
        'post_status' => 'publish',
        'sort_column' => 'menu_order,post_title',
    ));

    wp_localize_script(
        'feedingback-footer-admin',
        'feedingbackFooterAdmin',
        array(
            'ajaxUrl'     => admin_url('admin-ajax.php'),
            'justSaved'   => isset($_GET['footer-saved']) && $_GET['footer-saved'] === '1',
            'saveLabel'   => __('Save Footer Content', 'feedingback'),
            'savedLabel'  => __('Saved', 'feedingback'),
            'savingLabel' => __('Saving…', 'feedingback'),
            'pages'       => array_map(function ($page) {
                return array(
                    'id'    => (int) $page->ID,
                    'title' => $page->post_title,
                );
            }, $pages),
            'i18n'        => array(
                'saveSuccess'    => __('Footer content has been saved.', 'feedingback'),
                'saveFailed'     => __('Save failed.', 'feedingback'),
                'sessionExpired' => __('Session expired. Refresh the page and try again.', 'feedingback'),
                'noAjaxUrl'      => __('Save failed: admin URL is missing. Refresh the page.', 'feedingback'),
                'dragReorder'    => __('Drag to reorder', 'feedingback'),
                'remove'         => __('Remove', 'feedingback'),
                'addPressKitImage' => __('Add press kit image', 'feedingback'),
                'addToPressKit'  => __('Add to press kit', 'feedingback'),
                'selectPage'     => __('— Select page —', 'feedingback'),
                'label'          => __('Label', 'feedingback'),
                'internalPage'   => __('Internal page', 'feedingback'),
                'externalUrl'    => __('External URL', 'feedingback'),
                'selectFile'     => __('Select file', 'feedingback'),
                'useFile'        => __('Use this file', 'feedingback'),
            ),
        )
    );
}
add_action('admin_enqueue_scripts', 'feedingback_enqueue_footer_content_admin_assets');

/**
 * Handle non-AJAX form POST (fallback when JS is unavailable).
 */
function feedingback_handle_footer_content_form_post() {
    if (defined('DOING_AJAX') && DOING_AJAX) {
        return;
    }
    if (!is_admin() || !current_user_can('edit_theme_options')) {
        return;
    }
    if (empty($_POST['feedingback_footer_save'])) {
        return;
    }
    if (
        !isset($_POST['custom_theme_footer_content_nonce'])
        || !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['custom_theme_footer_content_nonce'])),
            'custom_theme_footer_content_save'
        )
    ) {
        wp_safe_redirect(admin_url('themes.php?page=footer-content-manager&footer-save-error=nonce'));
        exit;
    }
    $page = '';
    if (isset($_REQUEST['page'])) {
        $page = sanitize_text_field(wp_unslash($_REQUEST['page']));
    }
    if ($page !== 'footer-content-manager') {
        return;
    }

    custom_theme_save_footer_content();

    wp_safe_redirect(admin_url('themes.php?page=footer-content-manager&footer-saved=1'));
    exit;
}
add_action('admin_init', 'feedingback_handle_footer_content_form_post');

function custom_theme_render_footer_content_page() {
    if (!current_user_can('edit_theme_options')) {
        return;
    }

    // Ensure assets load even if admin_enqueue_scripts hook suffix differs by WP version.
    feedingback_enqueue_footer_content_admin_assets('appearance_page_footer-content-manager');

    $footer_just_saved = isset($_GET['footer-saved']) && $_GET['footer-saved'] === '1';
    $footer_save_error = isset($_GET['footer-save-error']) ? sanitize_key(wp_unslash($_GET['footer-save-error'])) : '';
    if ($footer_just_saved) {
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Footer content has been saved.', 'feedingback') . '</p></div>';
        wp_add_inline_script(
            'feedingback-footer-admin',
            'window.feedingbackFooterAdmin=window.feedingbackFooterAdmin||{};window.feedingbackFooterAdmin.justSaved=true;',
            'before'
        );
    }
    if ($footer_save_error === 'nonce') {
        echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__('Save failed: your session expired. Refresh the page and try again.', 'feedingback') . '</p></div>';
    }

    $pages = get_pages(array(
        'post_status' => 'publish',
        'sort_column' => 'menu_order,post_title',
    ));

    $panel_heading = get_theme_mod('footer_panel_heading', 'Press kit and CV');
    $artist_cv_id  = (int) get_theme_mod('press_artist_cv_attachment_id', 0);
    $prof_cv_id    = (int) get_theme_mod('press_prof_cv_attachment_id', 0);
    $press_kit_image_ids = feedingback_get_press_kit_image_ids();
    $footer_links = json_decode(get_theme_mod('footer_nav_links', '[]'), true);
    if (!is_array($footer_links) || empty($footer_links)) {
        $footer_links = feedingback_default_footer_nav_links();
    }

    $artist_cv_label = (string) get_theme_mod('press_artist_cv_label', __('Artist CV', 'feedingback'));
    $prof_cv_label   = (string) get_theme_mod('press_prof_cv_label', __('Professional CV', 'feedingback'));

    $mailing_intro = get_theme_mod(
        'mailing_list_intro',
        'To find out about upcoming events and performances, join the mailing list below.'
    );
    $mailing_button = get_theme_mod('mailing_list_button_label', 'Subscribe');
    $mailchimp_key  = get_theme_mod('mailchimp_api_key', '');
    $mailchimp_list = get_theme_mod('mailchimp_list_id', '');

    ?>
    <div class="wrap feedingback-footer-admin">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <p><?php esc_html_e('Content saved here appears in the grey footer panel on the headless site: section heading, CV downloads, press kit side panel, footer links, and mailing list.', 'feedingback'); ?></p>

        <div id="feedingback-footer-notice" class="notice notice-success is-dismissible" style="display:none; max-width: 960px;" role="status" aria-live="polite">
            <p><?php esc_html_e('Footer content saved.', 'feedingback'); ?></p>
        </div>

        <form id="feedingback-footer-form" method="post" action="<?php echo esc_url(admin_url('themes.php?page=footer-content-manager')); ?>" novalidate>
            <?php wp_nonce_field('custom_theme_footer_content_save', 'custom_theme_footer_content_nonce'); ?>
            <input type="hidden" name="feedingback_footer_save" value="1">
            <input type="hidden" name="page" value="footer-content-manager">

            <div class="fb-footer-section">
                <h2><?php esc_html_e('Download buttons', 'feedingback'); ?></h2>
                <p class="description"><?php esc_html_e('Files shown as bordered buttons in the Press kit and CV area.', 'feedingback'); ?></p>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="footer_panel_heading"><?php esc_html_e('Section heading', 'feedingback'); ?></label></th>
                        <td><input type="text" id="footer_panel_heading" name="footer_panel_heading" value="<?php echo esc_attr($panel_heading); ?>" class="regular-text"></td>
                    </tr>
                </table>

                <?php
                $download_rows = array(
                    array(
                        'key'         => 'artist_cv',
                        'label'       => __('Artist CV', 'feedingback'),
                        'label_field' => 'press_artist_cv_label',
                        'label_value' => $artist_cv_label,
                        'id'          => $artist_cv_id,
                        'field'       => 'press_artist_cv_attachment_id',
                    ),
                    array(
                        'key'         => 'prof_cv',
                        'label'       => __('Professional CV', 'feedingback'),
                        'label_field' => 'press_prof_cv_label',
                        'label_value' => $prof_cv_label,
                        'id'          => $prof_cv_id,
                        'field'       => 'press_prof_cv_attachment_id',
                    ),
                );
                foreach ($download_rows as $row) :
                    $file_url = feedingback_attachment_url($row['id']);
                    $file_name = $file_url ? basename(parse_url($file_url, PHP_URL_PATH)) : '';
                    ?>
                    <div class="fb-download-row">
                        <label>
                            <strong><?php echo esc_html($row['label']); ?></strong>
                            <input type="text" name="<?php echo esc_attr($row['label_field']); ?>" value="<?php echo esc_attr($row['label_value']); ?>" class="regular-text" style="display:block;margin-top:4px;" placeholder="<?php esc_attr_e('Button label on site', 'feedingback'); ?>">
                        </label>
                        <input type="hidden" id="<?php echo esc_attr($row['field']); ?>" name="<?php echo esc_attr($row['field']); ?>" value="<?php echo esc_attr($row['id']); ?>">
                        <button type="button" class="button fb-media-upload" data-target="<?php echo esc_attr($row['field']); ?>" data-filename="<?php echo esc_attr($row['key']); ?>-file-name">
                            <?php esc_html_e('Select / Upload file', 'feedingback'); ?>
                        </button>
                        <button type="button" class="button-link fb-media-clear" data-target="<?php echo esc_attr($row['field']); ?>" data-filename="<?php echo esc_attr($row['key']); ?>-file-name">
                            <?php esc_html_e('Remove', 'feedingback'); ?>
                        </button>
                        <span id="<?php echo esc_attr($row['key']); ?>-file-name" class="fb-file-name"><?php echo esc_html($file_name); ?></span>
                    </div>
                <?php endforeach; ?>

            </div>

            <div class="fb-footer-section">
                <h2><?php esc_html_e('Press kit images', 'feedingback'); ?></h2>
                <p class="description"><?php esc_html_e('Images shown in the press kit side panel on the site. Drag to reorder.', 'feedingback'); ?></p>

                <div id="press-kit-images-container">
                    <?php foreach ($press_kit_image_ids as $index => $image_id) :
                        $image_url = wp_get_attachment_image_url($image_id, 'thumbnail');
                        if (!$image_url) {
                            $image_url = wp_get_attachment_url($image_id);
                        }
                        $file_path = get_attached_file($image_id);
                        $file_name = $file_path ? basename($file_path) : '';
                        if (!$image_url) {
                            continue;
                        }
                        ?>
                        <div class="fb-press-kit-row" data-index="<?php echo esc_attr($index); ?>">
                            <span class="fb-drag-handle" title="<?php esc_attr_e('Drag to reorder', 'feedingback'); ?>">☰</span>
                            <img src="<?php echo esc_url($image_url); ?>" alt="" class="fb-press-kit-thumb">
                            <span class="fb-file-name"><?php echo esc_html($file_name); ?></span>
                            <input type="hidden" name="press_kit_images[]" value="<?php echo esc_attr($image_id); ?>">
                            <button type="button" class="button-link fb-remove-press-kit-image"><?php esc_html_e('Remove', 'feedingback'); ?></button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <p>
                    <button type="button" class="button" id="add-press-kit-image"><?php esc_html_e('Add image', 'feedingback'); ?></button>
                </p>

            </div>

            <div class="fb-footer-section">
                <h2><?php esc_html_e('Link buttons', 'feedingback'); ?></h2>
                <p class="description"><?php esc_html_e('Navigation links at the bottom of the grey panel. Drag to reorder.', 'feedingback'); ?></p>

                <div id="footer-links-container">
                    <?php foreach ($footer_links as $index => $link) :
                        $link_type = isset($link['type']) ? $link['type'] : 'internal';
                        $page_id = isset($link['page_id']) ? (int) $link['page_id'] : 0;
                        if (!$page_id && !empty($link['url']) && $link_type === 'internal') {
                            $page_id = url_to_postid($link['url']);
                        }
                        ?>
                        <div class="fb-link-row" data-index="<?php echo esc_attr($index); ?>">
                            <span class="fb-drag-handle" title="<?php esc_attr_e('Drag to reorder', 'feedingback'); ?>">☰</span>
                            <input type="text" name="footer_nav_links[<?php echo esc_attr($index); ?>][label]" value="<?php echo esc_attr($link['label'] ?? ''); ?>" placeholder="<?php esc_attr_e('Label', 'feedingback'); ?>" class="regular-text fb-link-label">
                            <select name="footer_nav_links[<?php echo esc_attr($index); ?>][type]" class="fb-link-type">
                                <option value="internal" <?php selected($link_type, 'internal'); ?>><?php esc_html_e('Internal page', 'feedingback'); ?></option>
                                <option value="external" <?php selected($link_type, 'external'); ?>><?php esc_html_e('External URL', 'feedingback'); ?></option>
                            </select>
                            <select name="footer_nav_links[<?php echo esc_attr($index); ?>][page_id]" class="fb-link-page" <?php echo $link_type === 'external' ? 'style="display:none;"' : ''; ?>>
                                <option value=""><?php esc_html_e('— Select page —', 'feedingback'); ?></option>
                                <?php foreach ($pages as $p) : ?>
                                    <option value="<?php echo esc_attr($p->ID); ?>" <?php selected($page_id, $p->ID); ?>><?php echo esc_html($p->post_title); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="footer_nav_links[<?php echo esc_attr($index); ?>][url]" value="<?php echo esc_attr($link['url'] ?? ''); ?>" class="regular-text fb-link-url" placeholder="https://" <?php echo $link_type === 'internal' ? 'style="display:none;"' : ''; ?>>
                            <button type="button" class="button-link fb-remove-link"><?php esc_html_e('Remove', 'feedingback'); ?></button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p><button type="button" class="button" id="add-footer-link"><?php esc_html_e('+ Add link', 'feedingback'); ?></button></p>
            </div>

            <div class="fb-footer-section">
                <h2><?php esc_html_e('Email subscription', 'feedingback'); ?></h2>
                <p class="description"><?php esc_html_e('Mailing list form in the grey panel. Subscribers are added via the Mailchimp API (server-side).', 'feedingback'); ?></p>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="mailing_list_intro"><?php esc_html_e('Intro text', 'feedingback'); ?></label></th>
                        <td><textarea id="mailing_list_intro" name="mailing_list_intro" rows="3" class="large-text"><?php echo esc_textarea($mailing_intro); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mailing_list_button_label"><?php esc_html_e('Subscribe button label', 'feedingback'); ?></label></th>
                        <td><input type="text" id="mailing_list_button_label" name="mailing_list_button_label" value="<?php echo esc_attr($mailing_button); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mailchimp_api_key"><?php esc_html_e('Mailchimp API key', 'feedingback'); ?></label></th>
                        <td>
                            <input type="password" id="mailchimp_api_key" name="mailchimp_api_key" value="<?php echo esc_attr($mailchimp_key); ?>" class="regular-text" autocomplete="off">
                            <p class="description"><?php esc_html_e('Format: key-datacenter (e.g. xxxxx-us1). Stored securely; never sent to the browser.', 'feedingback'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="mailchimp_list_id"><?php esc_html_e('Mailchimp audience ID', 'feedingback'); ?></label></th>
                        <td>
                            <input type="text" id="mailchimp_list_id" name="mailchimp_list_id" value="<?php echo esc_attr($mailchimp_list); ?>" class="regular-text">
                            <p class="description"><?php esc_html_e('Audience → Settings → Audience ID.', 'feedingback'); ?></p>
                        </td>
                    </tr>
                </table>
            </div>

            <?php submit_button(__('Save Footer Content', 'feedingback'), 'primary', 'submit', true, array('id' => 'feedingback-footer-submit')); ?>
        </form>
    </div>

    <style>
    .feedingback-footer-admin .fb-footer-section {
        max-width: 960px;
        margin: 24px 0;
        padding: 20px 24px;
        background: #fff;
        border: 1px solid #c3c4c7;
        box-shadow: 0 1px 1px rgba(0,0,0,.04);
    }
    .feedingback-footer-admin .fb-footer-section h2 {
        margin-top: 0;
    }
    .feedingback-footer-admin .fb-download-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px 12px;
        margin: 12px 0;
        padding: 12px;
        background: #f6f7f7;
        border-radius: 4px;
    }
    .feedingback-footer-admin .fb-download-row strong {
        min-width: 140px;
    }
    .feedingback-footer-admin .fb-file-name {
        color: #50575e;
        font-size: 13px;
    }
    .feedingback-footer-admin .fb-link-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        padding: 10px;
        background: #f6f7f7;
        border-radius: 4px;
    }
    .feedingback-footer-admin .fb-drag-handle {
        cursor: move;
        color: #646970;
        user-select: none;
    }
    .feedingback-footer-admin .fb-link-label {
        min-width: 120px;
    }
    .feedingback-footer-admin .fb-press-kit-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px 12px;
        margin-bottom: 10px;
        padding: 10px;
        background: #f6f7f7;
        border-radius: 4px;
    }
    .feedingback-footer-admin .fb-press-kit-thumb {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 2px;
    }
    </style>
    <?php
}

function custom_theme_save_footer_content() {
    if (isset($_POST['footer_panel_heading'])) {
        set_theme_mod('footer_panel_heading', sanitize_text_field(wp_unslash($_POST['footer_panel_heading'])));
    }

    foreach (array('press_artist_cv_attachment_id', 'press_prof_cv_attachment_id') as $field) {
        if (isset($_POST[$field])) {
            set_theme_mod($field, absint($_POST[$field]));
        }
    }
    if (isset($_POST['press_artist_cv_label'])) {
        set_theme_mod('press_artist_cv_label', sanitize_text_field(wp_unslash($_POST['press_artist_cv_label'])));
    }
    if (isset($_POST['press_prof_cv_label'])) {
        set_theme_mod('press_prof_cv_label', sanitize_text_field(wp_unslash($_POST['press_prof_cv_label'])));
    }

    if (!empty($_POST['press_kit_images_clear'])) {
        set_theme_mod('press_kit_images', wp_json_encode(array()));
        set_theme_mod('press_kit_attachment_id', 0);
    } elseif (isset($_POST['press_kit_images']) && is_array($_POST['press_kit_images'])) {
        $press_kit_ids = array();
        foreach ($_POST['press_kit_images'] as $id) {
            $id = absint($id);
            if ($id) {
                $press_kit_ids[] = $id;
            }
        }
        set_theme_mod('press_kit_images', wp_json_encode($press_kit_ids));
        if (!empty($press_kit_ids)) {
            set_theme_mod('press_kit_attachment_id', 0);
        }
    }

    $links = array();
    if (isset($_POST['footer_nav_links']) && is_array($_POST['footer_nav_links'])) {
        foreach ($_POST['footer_nav_links'] as $item) {
            $label = sanitize_text_field($item['label'] ?? '');
            if ($label === '') {
                continue;
            }
            $type = sanitize_text_field($item['type'] ?? 'internal');
            $page_id = absint($item['page_id'] ?? 0);
            $url = esc_url_raw($item['url'] ?? '');

            if ($type === 'internal' && $page_id) {
                $url = get_permalink($page_id) ?: $url;
            }

            if ($type === 'external' && $url === '') {
                continue;
            }
            if ($type === 'internal' && $page_id === 0 && $url === '') {
                continue;
            }

            $links[] = array(
                'label'   => $label,
                'type'    => $type,
                'url'     => $url,
                'page_id' => $page_id,
            );
        }
    }
    set_theme_mod('footer_nav_links', wp_json_encode($links));

    if (isset($_POST['mailing_list_intro'])) {
        set_theme_mod('mailing_list_intro', sanitize_textarea_field(wp_unslash($_POST['mailing_list_intro'])));
    }
    if (isset($_POST['mailing_list_button_label'])) {
        set_theme_mod('mailing_list_button_label', sanitize_text_field(wp_unslash($_POST['mailing_list_button_label'])));
    }
    if (isset($_POST['mailchimp_api_key'])) {
        set_theme_mod('mailchimp_api_key', sanitize_text_field(wp_unslash($_POST['mailchimp_api_key'])));
    }
    if (isset($_POST['mailchimp_list_id'])) {
        set_theme_mod('mailchimp_list_id', sanitize_text_field(wp_unslash($_POST['mailchimp_list_id'])));
    }

    // Keep legacy URL mods in sync for classic theme / customizer fallbacks.
    set_theme_mod('press_artist_cv_url', feedingback_attachment_url((int) get_theme_mod('press_artist_cv_attachment_id', 0)));
    set_theme_mod('press_prof_cv_url', feedingback_attachment_url((int) get_theme_mod('press_prof_cv_attachment_id', 0)));
}

function feedingback_ajax_save_footer_content() {
    if (!current_user_can('edit_theme_options')) {
        wp_send_json_error(array('message' => __('Permission denied.', 'feedingback')));
    }
    if (
        !isset($_POST['custom_theme_footer_content_nonce'])
        || !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['custom_theme_footer_content_nonce'])),
            'custom_theme_footer_content_save'
        )
    ) {
        wp_send_json_error(array('message' => __('Security check failed. Refresh the page and try again.', 'feedingback')));
    }
    custom_theme_save_footer_content();
    wp_send_json_success(array(
        'message' => __('Footer content has been saved.', 'feedingback'),
    ));
}
add_action('wp_ajax_feedingback_save_footer_content', 'feedingback_ajax_save_footer_content');
