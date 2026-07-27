<?php
/**
 * Appearance → Fonts — edit the headless site type styles.
 *
 * Saves to theme_mod `feedingback_font_styles` and exposes them at
 * GET /feedingback/v1/fonts for the Next.js frontend.
 *
 * @package Feedingback
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default type styles matching headless/app/globals.css.
 *
 * @return array<string, array<string, mixed>>
 */
function feedingback_default_font_styles() {
    return array(
        'heading' => array(
            'label'         => __('Section heading', 'feedingback'),
            'description'   => __('e.g. “Biography”, “Press kit and CV”', 'feedingback'),
            'family'        => 'sans',
            'size'          => 18,
            'sizeMobile'    => 16,
            'weight'        => 500,
            'lineHeight'    => '1.4',
            'letterSpacing' => '',
            'color'         => 'default',
        ),
        'label' => array(
            'label'         => __('Section label', 'feedingback'),
            'description'   => __('Quiet labels, e.g. “Projects”', 'feedingback'),
            'family'        => 'sans',
            'size'          => 18,
            'sizeMobile'    => 16,
            'weight'        => 400,
            'lineHeight'    => '1.4',
            'letterSpacing' => '',
            'color'         => 'muted',
        ),
        'nav' => array(
            'label'         => __('Navigation', 'feedingback'),
            'description'   => __('Header, footer and filter controls', 'feedingback'),
            'family'        => 'sans',
            'size'          => 14,
            'sizeMobile'    => 14,
            'weight'        => 400,
            'lineHeight'    => '1.4',
            'letterSpacing' => '',
            'color'         => 'default',
        ),
        'body' => array(
            'label'         => __('Body', 'feedingback'),
            'description'   => __('Short body copy', 'feedingback'),
            'family'        => 'sans',
            'size'          => 14,
            'sizeMobile'    => 14,
            'weight'        => 400,
            'lineHeight'    => '24px',
            'letterSpacing' => '',
            'color'         => 'default',
        ),
        'body-intro' => array(
            'label'         => __('Intro', 'feedingback'),
            'description'   => __('Intro paragraph under the logo', 'feedingback'),
            'family'        => 'sans',
            'size'          => 16,
            'sizeMobile'    => 16,
            'weight'        => 400,
            'lineHeight'    => '24px',
            'letterSpacing' => '',
            'color'         => 'default',
        ),
        'project-title' => array(
            'label'         => __('Project title', 'feedingback'),
            'description'   => __('Titles on project cards', 'feedingback'),
            'family'        => 'sans',
            'size'          => 22,
            'sizeMobile'    => 22,
            'weight'        => 400,
            'lineHeight'    => '22px',
            'letterSpacing' => '',
            'color'         => 'default',
        ),
        'meta' => array(
            'label'         => __('Meta', 'feedingback'),
            'description'   => __('Year and secondary meta', 'feedingback'),
            'family'        => 'sans',
            'size'          => 14,
            'sizeMobile'    => 14,
            'weight'        => 400,
            'lineHeight'    => '1.4',
            'letterSpacing' => '',
            'color'         => 'muted',
        ),
        'category' => array(
            'label'         => __('Category tags', 'feedingback'),
            'description'   => __('Project category chips (mono)', 'feedingback'),
            'family'        => 'mono',
            'size'          => 12,
            'sizeMobile'    => 12,
            'weight'        => 400,
            'lineHeight'    => '1.4',
            'letterSpacing' => '',
            'color'         => 'muted',
        ),
        'caption' => array(
            'label'         => __('Caption', 'feedingback'),
            'description'   => __('Copyright and fine print', 'feedingback'),
            'family'        => 'sans',
            'size'          => 12,
            'sizeMobile'    => 12,
            'weight'        => 400,
            'lineHeight'    => '1.4',
            'letterSpacing' => '0.02em',
            'color'         => 'default',
        ),
        'content' => array(
            'label'         => __('Page content', 'feedingback'),
            'description'   => __('Biography and project modal body HTML', 'feedingback'),
            'family'        => 'sans',
            'size'          => 16,
            'sizeMobile'    => 16,
            'weight'        => 400,
            'lineHeight'    => '1.6',
            'letterSpacing' => '',
            'color'         => 'default',
        ),
    );
}

/**
 * Allowed family keys for the admin UI / REST payload.
 *
 * @return string[]
 */
function feedingback_font_family_choices() {
    return array('sans', 'mono', 'system');
}

/**
 * Allowed weight values.
 *
 * @return int[]
 */
function feedingback_font_weight_choices() {
    return array(300, 400, 500, 600, 700);
}

/**
 * Merge saved theme_mod values onto defaults.
 *
 * @return array<string, array<string, mixed>>
 */
function feedingback_get_font_styles() {
    $defaults = feedingback_default_font_styles();
    $raw      = json_decode((string) get_theme_mod('feedingback_font_styles', ''), true);

    if (!is_array($raw)) {
        return $defaults;
    }

    $merged = $defaults;
    foreach ($defaults as $key => $default) {
        if (!isset($raw[$key]) || !is_array($raw[$key])) {
            continue;
        }
        $row = $raw[$key];

        $family = isset($row['family']) ? sanitize_key((string) $row['family']) : $default['family'];
        if (!in_array($family, feedingback_font_family_choices(), true)) {
            $family = $default['family'];
        }

        $weight = isset($row['weight']) ? (int) $row['weight'] : (int) $default['weight'];
        if (!in_array($weight, feedingback_font_weight_choices(), true)) {
            $weight = (int) $default['weight'];
        }

        $color = isset($row['color']) ? sanitize_key((string) $row['color']) : $default['color'];
        if (!in_array($color, array('default', 'muted'), true)) {
            $color = $default['color'];
        }

        $size = isset($row['size']) ? (int) $row['size'] : (int) $default['size'];
        $size = max(8, min(96, $size));

        $size_mobile = isset($row['sizeMobile']) ? (int) $row['sizeMobile'] : (int) $default['sizeMobile'];
        $size_mobile = max(8, min(96, $size_mobile));

        $line_height = isset($row['lineHeight']) ? sanitize_text_field((string) $row['lineHeight']) : $default['lineHeight'];
        if ($line_height === '') {
            $line_height = $default['lineHeight'];
        }

        $letter_spacing = isset($row['letterSpacing'])
            ? sanitize_text_field((string) $row['letterSpacing'])
            : $default['letterSpacing'];

        $merged[$key] = array_merge($default, array(
            'family'        => $family,
            'size'          => $size,
            'sizeMobile'    => $size_mobile,
            'weight'        => $weight,
            'lineHeight'    => $line_height,
            'letterSpacing' => $letter_spacing,
            'color'         => $color,
        ));
    }

    return $merged;
}

/**
 * Persist font styles from a submitted form array.
 *
 * @param array $input Posted styles keyed by style id.
 * @return void
 */
function feedingback_save_font_styles_from_input($input) {
    if (!is_array($input)) {
        return;
    }

    $defaults = feedingback_default_font_styles();
    $to_store = array();

    foreach ($defaults as $key => $default) {
        $row = isset($input[$key]) && is_array($input[$key]) ? $input[$key] : array();

        $family = isset($row['family']) ? sanitize_key((string) $row['family']) : $default['family'];
        if (!in_array($family, feedingback_font_family_choices(), true)) {
            $family = $default['family'];
        }

        $weight = isset($row['weight']) ? (int) $row['weight'] : (int) $default['weight'];
        if (!in_array($weight, feedingback_font_weight_choices(), true)) {
            $weight = (int) $default['weight'];
        }

        $color = isset($row['color']) ? sanitize_key((string) $row['color']) : $default['color'];
        if (!in_array($color, array('default', 'muted'), true)) {
            $color = $default['color'];
        }

        $size = isset($row['size']) ? (int) $row['size'] : (int) $default['size'];
        $size = max(8, min(96, $size));

        $size_mobile = isset($row['sizeMobile']) ? (int) $row['sizeMobile'] : (int) $default['sizeMobile'];
        $size_mobile = max(8, min(96, $size_mobile));

        $line_height = isset($row['lineHeight']) ? sanitize_text_field((string) $row['lineHeight']) : $default['lineHeight'];
        if ($line_height === '') {
            $line_height = $default['lineHeight'];
        }

        $letter_spacing = isset($row['letterSpacing'])
            ? sanitize_text_field((string) $row['letterSpacing'])
            : $default['letterSpacing'];

        $to_store[$key] = array(
            'family'        => $family,
            'size'          => $size,
            'sizeMobile'    => $size_mobile,
            'weight'        => $weight,
            'lineHeight'    => $line_height,
            'letterSpacing' => $letter_spacing,
            'color'         => $color,
        );
    }

    set_theme_mod('feedingback_font_styles', wp_json_encode($to_store));
}

/**
 * Public REST payload (no translated labels required by Next).
 *
 * @return array{styles: array<string, array<string, mixed>>}
 */
function feedingback_get_font_styles_for_rest() {
    $styles = feedingback_get_font_styles();
    $out    = array();

    foreach ($styles as $key => $style) {
        $out[$key] = array(
            'family'        => $style['family'],
            'size'          => (int) $style['size'],
            'sizeMobile'    => (int) $style['sizeMobile'],
            'weight'        => (int) $style['weight'],
            'lineHeight'    => (string) $style['lineHeight'],
            'letterSpacing' => (string) $style['letterSpacing'],
            'color'         => $style['color'],
        );
    }

    return array('styles' => $out);
}

function feedingback_add_fonts_menu() {
    add_theme_page(
        __('Fonts', 'feedingback'),
        __('Fonts', 'feedingback'),
        'edit_theme_options',
        'feedingback-fonts',
        'feedingback_render_fonts_page'
    );
}
add_action('admin_menu', 'feedingback_add_fonts_menu');

/**
 * Handle Appearance → Fonts form save.
 */
function feedingback_handle_fonts_form_post() {
    if (defined('DOING_AJAX') && DOING_AJAX) {
        return;
    }
    if (!is_admin() || !current_user_can('edit_theme_options')) {
        return;
    }
    if (empty($_POST['feedingback_fonts_save'])) {
        return;
    }

    $page = isset($_REQUEST['page']) ? sanitize_text_field(wp_unslash($_REQUEST['page'])) : '';
    if ($page !== 'feedingback-fonts') {
        return;
    }

    if (
        !isset($_POST['feedingback_fonts_nonce'])
        || !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['feedingback_fonts_nonce'])),
            'feedingback_fonts_save'
        )
    ) {
        wp_safe_redirect(admin_url('themes.php?page=feedingback-fonts&fonts-save-error=nonce'));
        exit;
    }

    $input = isset($_POST['font_styles']) && is_array($_POST['font_styles'])
        ? wp_unslash($_POST['font_styles'])
        : array();

    feedingback_save_font_styles_from_input($input);

    wp_safe_redirect(admin_url('themes.php?page=feedingback-fonts&fonts-saved=1'));
    exit;
}
add_action('admin_init', 'feedingback_handle_fonts_form_post');

/**
 * Lightweight admin styles for the Fonts screen.
 *
 * @param string $hook_suffix Admin screen hook.
 */
function feedingback_enqueue_fonts_admin_assets($hook_suffix) {
    if ($hook_suffix !== 'appearance_page_feedingback-fonts') {
        return;
    }

    $css = '
.feedingback-fonts-admin .fb-fonts-table { width: 100%; max-width: 1100px; border-collapse: collapse; margin-top: 12px; background: #fff; }
.feedingback-fonts-admin .fb-fonts-table th,
.feedingback-fonts-admin .fb-fonts-table td { padding: 12px 10px; border-bottom: 1px solid #e2e4e7; vertical-align: top; text-align: left; }
.feedingback-fonts-admin .fb-fonts-table th { font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; color: #646970; background: #f6f7f7; }
.feedingback-fonts-admin .fb-fonts-style-name { font-weight: 600; color: #1d2327; }
.feedingback-fonts-admin .fb-fonts-style-desc { margin: 4px 0 0; color: #646970; font-size: 12px; }
.feedingback-fonts-admin .fb-fonts-preview { margin-top: 8px; color: #1d2327; }
.feedingback-fonts-admin .fb-fonts-table input[type="number"],
.feedingback-fonts-admin .fb-fonts-table input[type="text"],
.feedingback-fonts-admin .fb-fonts-table select { width: 100%; max-width: 110px; }
.feedingback-fonts-admin .fb-fonts-table input.fb-fonts-wide { max-width: 90px; }
.feedingback-fonts-admin .fb-fonts-actions { margin-top: 18px; display: flex; gap: 10px; align-items: center; }
.feedingback-fonts-admin .fb-fonts-note { max-width: 720px; }
';
    wp_add_inline_style('wp-admin', $css);
}
add_action('admin_enqueue_scripts', 'feedingback_enqueue_fonts_admin_assets');

function feedingback_render_fonts_page() {
    if (!current_user_can('edit_theme_options')) {
        return;
    }

    if (isset($_GET['fonts-saved']) && $_GET['fonts-saved'] === '1') {
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Fonts saved. The headless site will refresh shortly.', 'feedingback') . '</p></div>';
    }
    if (isset($_GET['fonts-save-error']) && sanitize_key(wp_unslash($_GET['fonts-save-error'])) === 'nonce') {
        echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__('Save failed: your session expired. Refresh and try again.', 'feedingback') . '</p></div>';
    }

    $styles  = feedingback_get_font_styles();
    $weights = feedingback_font_weight_choices();
    ?>
    <div class="wrap feedingback-fonts-admin">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <p class="fb-fonts-note">
            <?php esc_html_e('These styles power the live site typography (headings, nav, project cards, captions, and page content). Save to update them across the site.', 'feedingback'); ?>
        </p>

        <form method="post" action="<?php echo esc_url(admin_url('themes.php?page=feedingback-fonts')); ?>">
            <?php wp_nonce_field('feedingback_fonts_save', 'feedingback_fonts_nonce'); ?>
            <input type="hidden" name="feedingback_fonts_save" value="1">
            <input type="hidden" name="page" value="feedingback-fonts">

            <table class="fb-fonts-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Style', 'feedingback'); ?></th>
                        <th><?php esc_html_e('Family', 'feedingback'); ?></th>
                        <th><?php esc_html_e('Size', 'feedingback'); ?></th>
                        <th><?php esc_html_e('Mobile', 'feedingback'); ?></th>
                        <th><?php esc_html_e('Weight', 'feedingback'); ?></th>
                        <th><?php esc_html_e('Line height', 'feedingback'); ?></th>
                        <th><?php esc_html_e('Tracking', 'feedingback'); ?></th>
                        <th><?php esc_html_e('Color', 'feedingback'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($styles as $key => $style) : ?>
                        <?php
                        $base = 'font_styles[' . esc_attr($key) . ']';
                        $preview_family = $style['family'] === 'mono'
                            ? 'ui-monospace, SFMono-Regular, Menlo, monospace'
                            : ($style['family'] === 'system'
                                ? 'system-ui, -apple-system, Segoe UI, sans-serif'
                                : 'Inter, system-ui, sans-serif');
                        $preview_color = $style['color'] === 'muted' ? '#999999' : '#1d2327';
                        $preview_ls    = $style['letterSpacing'] !== '' ? $style['letterSpacing'] : 'normal';
                        ?>
                        <tr>
                            <td>
                                <div class="fb-fonts-style-name"><?php echo esc_html($style['label']); ?></div>
                                <p class="fb-fonts-style-desc"><?php echo esc_html($style['description']); ?></p>
                                <div
                                    class="fb-fonts-preview"
                                    style="font-family: <?php echo esc_attr($preview_family); ?>; font-size: <?php echo esc_attr((string) $style['size']); ?>px; font-weight: <?php echo esc_attr((string) $style['weight']); ?>; line-height: <?php echo esc_attr((string) $style['lineHeight']); ?>; letter-spacing: <?php echo esc_attr($preview_ls); ?>; color: <?php echo esc_attr($preview_color); ?>;"
                                >
                                    <?php echo esc_html($style['label']); ?>
                                </div>
                            </td>
                            <td>
                                <select name="<?php echo esc_attr($base); ?>[family]">
                                    <option value="sans" <?php selected($style['family'], 'sans'); ?>><?php esc_html_e('Sans (Inter)', 'feedingback'); ?></option>
                                    <option value="mono" <?php selected($style['family'], 'mono'); ?>><?php esc_html_e('Mono (DM Mono)', 'feedingback'); ?></option>
                                    <option value="system" <?php selected($style['family'], 'system'); ?>><?php esc_html_e('System', 'feedingback'); ?></option>
                                </select>
                            </td>
                            <td>
                                <input class="fb-fonts-wide" type="number" min="8" max="96" step="1" name="<?php echo esc_attr($base); ?>[size]" value="<?php echo esc_attr((string) $style['size']); ?>">
                                <span class="description">px</span>
                            </td>
                            <td>
                                <input class="fb-fonts-wide" type="number" min="8" max="96" step="1" name="<?php echo esc_attr($base); ?>[sizeMobile]" value="<?php echo esc_attr((string) $style['sizeMobile']); ?>">
                                <span class="description">px</span>
                            </td>
                            <td>
                                <select name="<?php echo esc_attr($base); ?>[weight]">
                                    <?php foreach ($weights as $weight) : ?>
                                        <option value="<?php echo esc_attr((string) $weight); ?>" <?php selected((int) $style['weight'], $weight); ?>><?php echo esc_html((string) $weight); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="<?php echo esc_attr($base); ?>[lineHeight]" value="<?php echo esc_attr((string) $style['lineHeight']); ?>" placeholder="1.4">
                            </td>
                            <td>
                                <input type="text" name="<?php echo esc_attr($base); ?>[letterSpacing]" value="<?php echo esc_attr((string) $style['letterSpacing']); ?>" placeholder="0.02em">
                            </td>
                            <td>
                                <select name="<?php echo esc_attr($base); ?>[color]">
                                    <option value="default" <?php selected($style['color'], 'default'); ?>><?php esc_html_e('Default', 'feedingback'); ?></option>
                                    <option value="muted" <?php selected($style['color'], 'muted'); ?>><?php esc_html_e('Muted', 'feedingback'); ?></option>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="fb-fonts-actions">
                <?php submit_button(__('Save fonts', 'feedingback'), 'primary', 'submit', false); ?>
                <span class="description"><?php esc_html_e('Updates the live site via on-demand revalidation.', 'feedingback'); ?></span>
            </div>
        </form>
    </div>
    <?php
}

/**
 * REST: GET /feedingback/v1/fonts
 */
function feedingback_register_fonts_route() {
    register_rest_route('feedingback/v1', '/fonts', array(
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function () {
            return rest_ensure_response(feedingback_get_font_styles_for_rest());
        },
    ));
}
add_action('rest_api_init', 'feedingback_register_fonts_route');
