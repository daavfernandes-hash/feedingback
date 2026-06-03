<?php
/**
 * Portfolio hero (image or Vimeo) and project thumbnail (tile image).
 *
 * @package Feedingback
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @return string Vimeo player embed URL or empty string.
 */
function feedingback_vimeo_embed_url($url) {
    $url = trim((string) $url);
    if ($url === '') {
        return '';
    }

    if (preg_match('#player\.vimeo\.com/video/(\d+)#', $url, $matches)) {
        return 'https://player.vimeo.com/video/' . $matches[1];
    }
    if (preg_match('#vimeo\.com/(\d+)(?:/|\?|$)#', $url, $matches)) {
        return 'https://player.vimeo.com/video/' . $matches[1];
    }

    return esc_url_raw($url);
}

/**
 * @return string Normalized public Vimeo page URL for oEmbed.
 */
function feedingback_vimeo_canonical_url($url) {
    $embed = feedingback_vimeo_embed_url($url);
    if ($embed !== '' && preg_match('#/video/(\d+)#', $embed, $matches)) {
        return 'https://vimeo.com/' . $matches[1];
    }
    return esc_url_raw(trim((string) $url));
}

/**
 * Vimeo oEmbed dimensions for responsive embed sizing.
 *
 * @return array{width: int, height: int}|null
 */
function feedingback_vimeo_oembed_dimensions($url) {
    $canonical = feedingback_vimeo_canonical_url($url);
    if ($canonical === '') {
        return null;
    }

    $cache_key = 'feedingback_vimeo_dims_' . md5($canonical);
    $cached = get_transient($cache_key);
    if (is_array($cached) && !empty($cached['width']) && !empty($cached['height'])) {
        return array(
            'width'  => (int) $cached['width'],
            'height' => (int) $cached['height'],
        );
    }

    $endpoint = 'https://vimeo.com/api/oembed.json?url=' . rawurlencode($canonical);
    $response = wp_remote_get($endpoint, array('timeout' => 8));
    if (is_wp_error($response)) {
        return null;
    }

    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (!is_array($data) || empty($data['width']) || empty($data['height'])) {
        return null;
    }

    $dims = array(
        'width'  => max(1, (int) $data['width']),
        'height' => max(1, (int) $data['height']),
    );
    set_transient($cache_key, $dims, WEEK_IN_SECONDS);

    return $dims;
}

/**
 * @return array{type: string, url: string, embedUrl: string, alt: string, width?: int, height?: int}|null
 */
function feedingback_resolve_portfolio_hero($post_id) {
    $post_id = (int) $post_id;
    if (!$post_id) {
        return null;
    }

    $type = (string) get_post_meta($post_id, '_project_hero_type', true);
    if ($type === 'vimeo') {
        $vimeo_url = (string) get_post_meta($post_id, '_project_hero_vimeo_url', true);
        $embed_url = feedingback_vimeo_embed_url($vimeo_url);
        if ($embed_url === '') {
            return null;
        }
        $hero = array(
            'type'     => 'vimeo',
            'url'      => feedingback_vimeo_canonical_url($vimeo_url),
            'embedUrl' => $embed_url,
            'alt'      => get_the_title($post_id),
        );

        $dims = feedingback_vimeo_oembed_dimensions($vimeo_url);
        if ($dims) {
            $hero['width']  = $dims['width'];
            $hero['height'] = $dims['height'];
        }

        return $hero;
    }

    $image_id = (int) get_post_meta($post_id, '_project_hero_image_id', true);
    if (!$image_id) {
        $image_id = (int) get_post_thumbnail_id($post_id);
    }
    if (!$image_id) {
        return null;
    }

    $image_url = wp_get_attachment_image_url($image_id, 'portfolio-large');
    if (!$image_url) {
        $image_url = wp_get_attachment_url($image_id);
    }
    if (!$image_url) {
        return null;
    }

    return array(
        'type' => 'image',
        'url'  => esc_url_raw($image_url),
        'alt'  => (string) get_post_meta($image_id, '_wp_attachment_image_alt', true),
    );
}

/**
 * @return array{url: string, alt: string}|null
 */
function feedingback_resolve_portfolio_thumbnail($post_id) {
    $post_id = (int) $post_id;
    if (!$post_id) {
        return null;
    }

    $thumbnail_id = (int) get_post_meta($post_id, '_project_thumbnail_id', true);
    if (!$thumbnail_id) {
        $thumbnail_id = (int) get_post_thumbnail_id($post_id);
    }
    if (!$thumbnail_id) {
        return null;
    }

    $image_url = wp_get_attachment_image_url($thumbnail_id, 'project-thumbnail');
    if (!$image_url) {
        $image_url = wp_get_attachment_image_url($thumbnail_id, 'medium_large');
    }
    if (!$image_url) {
        $image_url = wp_get_attachment_url($thumbnail_id);
    }
    if (!$image_url) {
        return null;
    }

    return array(
        'url' => esc_url_raw($image_url),
        'alt' => (string) get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true),
    );
}

function feedingback_portfolio_media_meta_boxes() {
    remove_meta_box('postimagediv', 'portfolio', 'side');

    add_meta_box(
        'portfolio_hero_media',
        __('Featured image', 'feedingback'),
        'feedingback_portfolio_hero_meta_box',
        'portfolio',
        'side',
        'low'
    );

    add_meta_box(
        'portfolio_project_thumbnail',
        __('Project thumbnail', 'feedingback'),
        'feedingback_portfolio_thumbnail_meta_box',
        'portfolio',
        'side',
        'low'
    );
}
add_action('add_meta_boxes_portfolio', 'feedingback_portfolio_media_meta_boxes', 20);

function feedingback_portfolio_hero_meta_box($post) {
    wp_nonce_field('feedingback_portfolio_media', 'feedingback_portfolio_media_nonce');

    $type = (string) get_post_meta($post->ID, '_project_hero_type', true);
    if ($type !== 'vimeo') {
        $type = 'image';
    }

    $image_id = (int) get_post_meta($post->ID, '_project_hero_image_id', true);
    if (!$image_id) {
        $image_id = (int) get_post_thumbnail_id($post->ID);
    }

    $vimeo_url = (string) get_post_meta($post->ID, '_project_hero_vimeo_url', true);
    $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : '';
    ?>
    <p class="description">
        <?php esc_html_e('Main media on the project page — image or Vimeo embed.', 'feedingback'); ?>
    </p>
    <p>
        <label for="project_hero_type"><strong><?php esc_html_e('Type', 'feedingback'); ?></strong></label><br>
        <select name="project_hero_type" id="project_hero_type" class="widefat feedingback-hero-type">
            <option value="image" <?php selected($type, 'image'); ?>><?php esc_html_e('Image', 'feedingback'); ?></option>
            <option value="vimeo" <?php selected($type, 'vimeo'); ?>><?php esc_html_e('Vimeo embed', 'feedingback'); ?></option>
        </select>
    </p>
    <div class="feedingback-hero-image-field" <?php echo $type === 'vimeo' ? 'style="display:none;"' : ''; ?>>
        <input type="hidden" name="project_hero_image_id" id="project_hero_image_id" value="<?php echo esc_attr($image_id); ?>">
        <p>
            <button type="button" class="button feedingback-hero-set-image"><?php esc_html_e('Select image', 'feedingback'); ?></button>
            <button type="button" class="button-link feedingback-hero-remove-image" <?php echo $image_id ? '' : 'style="display:none;"'; ?>><?php esc_html_e('Remove', 'feedingback'); ?></button>
        </p>
        <div class="feedingback-hero-image-preview" <?php echo $image_url ? '' : 'style="display:none;"'; ?>>
            <?php if ($image_url) : ?>
                <img src="<?php echo esc_url($image_url); ?>" alt="" style="max-width:100%;height:auto;display:block;">
            <?php endif; ?>
        </div>
    </div>
    <div class="feedingback-hero-vimeo-field" <?php echo $type === 'vimeo' ? '' : 'style="display:none;"'; ?>>
        <p>
            <label for="project_hero_vimeo_url"><strong><?php esc_html_e('Vimeo URL', 'feedingback'); ?></strong></label>
            <input type="url" name="project_hero_vimeo_url" id="project_hero_vimeo_url" class="widefat" value="<?php echo esc_attr($vimeo_url); ?>" placeholder="https://vimeo.com/123456789">
        </p>
        <p class="description"><?php esc_html_e('Paste a vimeo.com or player.vimeo.com link.', 'feedingback'); ?></p>
    </div>
    <?php
    feedingback_portfolio_media_admin_script();
}

function feedingback_portfolio_thumbnail_meta_box($post) {
    $thumbnail_id = (int) get_post_meta($post->ID, '_project_thumbnail_id', true);
    if (!$thumbnail_id) {
        $thumbnail_id = (int) get_post_thumbnail_id($post->ID);
    }
    $thumbnail_url = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'project-thumbnail') : '';
    if (!$thumbnail_url && $thumbnail_id) {
        $thumbnail_url = wp_get_attachment_image_url($thumbnail_id, 'medium');
    }
    ?>
    <p class="description">
        <?php esc_html_e('Image shown on the project tile on the homepage.', 'feedingback'); ?>
    </p>
    <input type="hidden" name="project_thumbnail_id" id="project_thumbnail_id" value="<?php echo esc_attr($thumbnail_id); ?>">
    <p>
        <button type="button" class="button feedingback-thumbnail-set-image"><?php esc_html_e('Select image', 'feedingback'); ?></button>
        <button type="button" class="button-link feedingback-thumbnail-remove-image" <?php echo $thumbnail_id ? '' : 'style="display:none;"'; ?>><?php esc_html_e('Remove', 'feedingback'); ?></button>
    </p>
    <div class="feedingback-thumbnail-image-preview" <?php echo $thumbnail_url ? '' : 'style="display:none;"'; ?>>
        <?php if ($thumbnail_url) : ?>
            <img src="<?php echo esc_url($thumbnail_url); ?>" alt="" style="max-width:100%;height:auto;display:block;">
        <?php endif; ?>
    </div>
    <?php
}

function feedingback_portfolio_media_admin_script() {
    static $printed = false;
    if ($printed) {
        return;
    }
    $printed = true;
    ?>
    <script>
    jQuery(function($) {
        function toggleHeroFields() {
            var type = $('#project_hero_type').val();
            $('.feedingback-hero-image-field').toggle(type === 'image');
            $('.feedingback-hero-vimeo-field').toggle(type === 'vimeo');
        }
        $('#project_hero_type').on('change', toggleHeroFields);

        function bindMediaButton(buttonSelector, inputSelector, previewSelector, removeSelector) {
            $(document).on('click', buttonSelector, function(e) {
                e.preventDefault();
                var $input = $(inputSelector);
                var $preview = $(previewSelector);
                var $remove = $(removeSelector);
                var frame = wp.media({
                    title: '<?php echo esc_js(__('Select image', 'feedingback')); ?>',
                    button: { text: '<?php echo esc_js(__('Use this image', 'feedingback')); ?>' },
                    multiple: false,
                    library: { type: 'image' }
                });
                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();
                    $input.val(attachment.id);
                    var url = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
                    $preview.html('<img src="' + url + '" alt="" style="max-width:100%;height:auto;display:block;">').show();
                    $remove.show();
                });
                frame.open();
            });
            $(document).on('click', removeSelector, function(e) {
                e.preventDefault();
                $(inputSelector).val('');
                $(previewSelector).empty().hide();
                $(removeSelector).hide();
            });
        }

        bindMediaButton('.feedingback-hero-set-image', '#project_hero_image_id', '.feedingback-hero-image-preview', '.feedingback-hero-remove-image');
        bindMediaButton('.feedingback-thumbnail-set-image', '#project_thumbnail_id', '.feedingback-thumbnail-image-preview', '.feedingback-thumbnail-remove-image');
    });
    </script>
    <?php
}

function feedingback_save_portfolio_media($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (get_post_type($post_id) !== 'portfolio') {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (
        !isset($_POST['feedingback_portfolio_media_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['feedingback_portfolio_media_nonce'])), 'feedingback_portfolio_media')
    ) {
        return;
    }

    $hero_type = isset($_POST['project_hero_type']) && $_POST['project_hero_type'] === 'vimeo' ? 'vimeo' : 'image';
    update_post_meta($post_id, '_project_hero_type', $hero_type);

    if ($hero_type === 'vimeo') {
        $vimeo_url = isset($_POST['project_hero_vimeo_url'])
            ? esc_url_raw(wp_unslash($_POST['project_hero_vimeo_url']))
            : '';
        update_post_meta($post_id, '_project_hero_vimeo_url', $vimeo_url);
        delete_post_meta($post_id, '_project_hero_image_id');
    } else {
        $image_id = isset($_POST['project_hero_image_id']) ? absint($_POST['project_hero_image_id']) : 0;
        if ($image_id && wp_get_attachment_url($image_id)) {
            update_post_meta($post_id, '_project_hero_image_id', $image_id);
        } else {
            delete_post_meta($post_id, '_project_hero_image_id');
        }
        delete_post_meta($post_id, '_project_hero_vimeo_url');
    }

    $thumbnail_id = isset($_POST['project_thumbnail_id']) ? absint($_POST['project_thumbnail_id']) : 0;
    if ($thumbnail_id && wp_get_attachment_url($thumbnail_id)) {
        update_post_meta($post_id, '_project_thumbnail_id', $thumbnail_id);
    } else {
        delete_post_meta($post_id, '_project_thumbnail_id');
    }
}
add_action('save_post_portfolio', 'feedingback_save_portfolio_media', 15);

function feedingback_register_portfolio_media_rest_fields() {
    register_rest_field(
        'portfolio',
        'hero',
        array(
            'get_callback' => function ($post) {
                return feedingback_resolve_portfolio_hero($post['id']);
            },
            'schema'       => array(
                'description' => 'Project hero media (image or Vimeo)',
                'type'        => 'object',
                'context'     => array('view', 'edit'),
                'nullable'    => true,
            ),
        )
    );

    register_rest_field(
        'portfolio',
        'thumbnail',
        array(
            'get_callback' => function ($post) {
                return feedingback_resolve_portfolio_thumbnail($post['id']);
            },
            'schema'       => array(
                'description' => 'Project tile thumbnail image',
                'type'        => 'object',
                'context'     => array('view', 'edit'),
                'nullable'    => true,
            ),
        )
    );
}
add_action('rest_api_init', 'feedingback_register_portfolio_media_rest_fields', 20);
