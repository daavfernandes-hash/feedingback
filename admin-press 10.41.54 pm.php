<?php
/**
 * Press and publications admin – add, order, remove items for the section above the footer.
 *
 * @package Feedingback
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Press cards submenu under Portfolio
 */
function feedingback_add_press_menu() {
    add_submenu_page(
        'edit.php?post_type=portfolio',
        __('Press cards', 'feedingback'),
        __('Press cards', 'feedingback'),
        'edit_posts',
        'feedingback-press',
        'feedingback_render_press_page'
    );
}
add_action('admin_menu', 'feedingback_add_press_menu');

/**
 * Render Press admin page
 */
function feedingback_render_press_page() {
    if (!current_user_can('edit_posts')) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script('jquery-ui-sortable');

    if (isset($_POST['feedingback_press_nonce']) && wp_verify_nonce($_POST['feedingback_press_nonce'], 'feedingback_press_save')) {
        feedingback_save_press_items();
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Press items saved.', 'feedingback') . '</p></div>';
    }

    $items = json_decode(get_theme_mod('press_publications_items', '[]'), true);
    if (!is_array($items)) {
        $items = array();
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Press cards', 'feedingback'); ?></h1>
        <p><?php esc_html_e('Manage the cards on the "Press and publications" strip above the footer. Drag to reorder.', 'feedingback'); ?></p>

        <form method="post" action="">
            <?php wp_nonce_field('feedingback_press_save', 'feedingback_press_nonce'); ?>
            <div id="press-items-container" style="max-width: 900px;">
                <?php foreach ($items as $index => $item) : ?>
                    <div class="press-item-row" data-index="<?php echo (int) $index; ?>" style="background: #f9f9f9; padding: 16px; margin-bottom: 12px; border-left: 4px solid #00E5AA; cursor: move;">
                        <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                            <div style="flex: 0 0 140px;">
                                <label style="display: block; margin-bottom: 4px; font-weight: 600;"><?php esc_html_e('Image', 'feedingback'); ?></label>
                                <?php
                                $img_id = isset($item['image_id']) ? (int) $item['image_id'] : 0;
                                $img_url = $img_id ? wp_get_attachment_image_url($img_id, 'thumbnail') : '';
                                ?>
                                <div class="press-item-image-wrap" style="width: 120px; height: 90px; background: #e5e5e5; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                                    <?php if ($img_url) : ?>
                                        <img src="<?php echo esc_url($img_url); ?>" alt="" style="max-width: 100%; max-height: 100%; object-fit: cover;">
                                    <?php else : ?>
                                        <span style="color: #666;"><?php esc_html_e('No image', 'feedingback'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <input type="hidden" name="press_publications_items[<?php echo (int) $index; ?>][image_id]" class="press-item-image-id" value="<?php echo (int) $img_id; ?>">
                                <button type="button" class="button press-item-upload"><?php esc_html_e('Select image', 'feedingback'); ?></button>
                            </div>
                            <div style="flex: 1; min-width: 200px;">
                                <p style="margin: 0 0 8px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 4px;"><?php esc_html_e('Title', 'feedingback'); ?></label>
                                    <input type="text" name="press_publications_items[<?php echo (int) $index; ?>][title]" value="<?php echo esc_attr($item['title'] ?? ''); ?>" class="widefat" placeholder="<?php esc_attr_e('e.g. Article title', 'feedingback'); ?>">
                                </p>
                                <p style="margin: 0 0 8px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 4px;"><?php esc_html_e('URL', 'feedingback'); ?></label>
                                    <input type="url" name="press_publications_items[<?php echo (int) $index; ?>][url]" value="<?php echo esc_attr($item['url'] ?? ''); ?>" class="widefat" placeholder="https://">
                                </p>
                                <p style="margin: 0 0 8px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 4px;"><?php esc_html_e('Image position', 'feedingback'); ?></label>
                                    <select name="press_publications_items[<?php echo (int) $index; ?>][image_position]" class="widefat">
                                        <option value="top" <?php selected(($item['image_position'] ?? 'top'), 'top'); ?>><?php esc_html_e('Top', 'feedingback'); ?></option>
                                        <option value="bottom" <?php selected(($item['image_position'] ?? ''), 'bottom'); ?>><?php esc_html_e('Bottom', 'feedingback'); ?></option>
                                    </select>
                                </p>
                                <p style="margin: 0 0 8px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 4px;"><?php esc_html_e('Description (optional)', 'feedingback'); ?></label>
                                    <textarea name="press_publications_items[<?php echo (int) $index; ?>][description]" rows="2" class="widefat" placeholder="<?php esc_attr_e('Short summary or excerpt', 'feedingback'); ?>"><?php echo esc_textarea($item['description'] ?? ''); ?></textarea>
                                </p>
                                <p style="margin: 0 0 8px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 4px;"><?php esc_html_e('Publication (optional)', 'feedingback'); ?></label>
                                    <input type="text" name="press_publications_items[<?php echo (int) $index; ?>][publication]" value="<?php echo esc_attr($item['publication'] ?? ''); ?>" class="widefat" placeholder="<?php esc_attr_e('e.g. The Quarterly', 'feedingback'); ?>">
                                </p>
                                <p style="margin: 0;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 4px;"><?php esc_html_e('Date (optional)', 'feedingback'); ?></label>
                                    <input type="text" name="press_publications_items[<?php echo (int) $index; ?>][date]" value="<?php echo esc_attr($item['date'] ?? ''); ?>" class="widefat" placeholder="<?php esc_attr_e('e.g. 2024', 'feedingback'); ?>">
                                </p>
                            </div>
                            <div style="flex: 0 0 auto; align-self: flex-end;">
                                <button type="button" class="button button-link-delete press-item-remove"><?php esc_html_e('Remove', 'feedingback'); ?></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p>
                <button type="button" id="press-add-item" class="button button-secondary"><?php esc_html_e('+ Add item', 'feedingback'); ?></button>
            </p>
            <p class="submit">
                <input type="submit" name="submit" id="submit" class="button button-primary" value="<?php esc_attr_e('Save press items', 'feedingback'); ?>">
            </p>
        </form>
    </div>

    <script>
    jQuery(function($) {
        var itemIndex = <?php echo (int) count($items); ?>;

        $('#press-items-container').sortable({
            items: '.press-item-row',
            handle: '.press-item-row',
            placeholder: 'press-item-placeholder',
            update: function() {
                $(this).find('.press-item-row').each(function(i) {
                    $(this).attr('data-index', i);
                    $(this).find('input, select').each(function() {
                        var name = $(this).attr('name');
                        if (name) {
                            name = name.replace(/press_publications_items\[\d+\]/, 'press_publications_items[' + i + ']');
                            $(this).attr('name', name);
                        }
                    });
                });
            }
        });

        $(document).on('click', '.press-item-upload', function(e) {
            e.preventDefault();
            var row = $(this).closest('.press-item-row');
            var wrap = row.find('.press-item-image-wrap');
            var input = row.find('.press-item-image-id');
            var frame = wp.media({
                library: { type: 'image' },
                multiple: false
            });
            frame.on('select', function() {
                var att = frame.state().get('selection').first().toJSON();
                input.val(att.id);
                wrap.html('<img src="' + (att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url) + '" alt="" style="max-width:100%;max-height:100%;object-fit:cover;">');
            });
            frame.open();
        });

        $(document).on('click', '.press-item-remove', function(e) {
            e.preventDefault();
            $(this).closest('.press-item-row').fadeOut(200, function() {
                $(this).remove();
            });
        });

        $('#press-add-item').on('click', function() {
            var html = '<div class="press-item-row" data-index="' + itemIndex + '" style="background:#f9f9f9;padding:16px;margin-bottom:12px;border-left:4px solid #00E5AA;cursor:move;">' +
                '<div style="display:flex;gap:16px;flex-wrap:wrap;">' +
                '<div style="flex:0 0 140px;">' +
                '<label style="display:block;margin-bottom:4px;font-weight:600;"><?php echo esc_js(__('Image', 'feedingback')); ?></label>' +
                '<div class="press-item-image-wrap" style="width:120px;height:90px;background:#e5e5e5;display:flex;align-items:center;justify-content:center;margin-bottom:8px;"><span style="color:#666;"><?php echo esc_js(__('No image', 'feedingback')); ?></span></div>' +
                '<input type="hidden" name="press_publications_items[' + itemIndex + '][image_id]" class="press-item-image-id" value="0">' +
                '<button type="button" class="button press-item-upload"><?php echo esc_js(__('Select image', 'feedingback')); ?></button>' +
                '</div>' +
                '<div style="flex:1;min-width:200px;">' +
                '<p style="margin:0 0 8px;"><label style="display:block;font-weight:600;margin-bottom:4px;"><?php echo esc_js(__('Title', 'feedingback')); ?></label>' +
                '<input type="text" name="press_publications_items[' + itemIndex + '][title]" value="" class="widefat" placeholder="<?php echo esc_js(__('e.g. Article title', 'feedingback')); ?>"></p>' +
                '<p style="margin:0 0 8px;"><label style="display:block;font-weight:600;margin-bottom:4px;"><?php echo esc_js(__('URL', 'feedingback')); ?></label>' +
                '<input type="url" name="press_publications_items[' + itemIndex + '][url]" value="" class="widefat" placeholder="https://"></p>' +
                '<p style="margin:0 0 8px;"><label style="display:block;font-weight:600;margin-bottom:4px;"><?php echo esc_js(__('Image position', 'feedingback')); ?></label>' +
                '<select name="press_publications_items[' + itemIndex + '][image_position]" class="widefat">' +
                '<option value="top"><?php echo esc_js(__('Top', 'feedingback')); ?></option><option value="bottom"><?php echo esc_js(__('Bottom', 'feedingback')); ?></option></select></p>' +
                '<p style="margin:0 0 8px;"><label style="display:block;font-weight:600;margin-bottom:4px;"><?php echo esc_js(__('Description (optional)', 'feedingback')); ?></label>' +
                '<textarea name="press_publications_items[' + itemIndex + '][description]" rows="2" class="widefat" placeholder="<?php echo esc_js(__('Short summary or excerpt', 'feedingback')); ?>"></textarea></p>' +
                '<p style="margin:0 0 8px;"><label style="display:block;font-weight:600;margin-bottom:4px;"><?php echo esc_js(__('Publication (optional)', 'feedingback')); ?></label>' +
                '<input type="text" name="press_publications_items[' + itemIndex + '][publication]" value="" class="widefat" placeholder="<?php echo esc_js(__('e.g. The Quarterly', 'feedingback')); ?>"></p>' +
                '<p style="margin:0;"><label style="display:block;font-weight:600;margin-bottom:4px;"><?php echo esc_js(__('Date (optional)', 'feedingback')); ?></label>' +
                '<input type="text" name="press_publications_items[' + itemIndex + '][date]" value="" class="widefat" placeholder="<?php echo esc_js(__('e.g. 2024', 'feedingback')); ?>"></p>' +
                '</div>' +
                '<div style="flex:0 0 auto;align-self:flex-end;">' +
                '<button type="button" class="button button-link-delete press-item-remove"><?php echo esc_js(__('Remove', 'feedingback')); ?></button>' +
                '</div></div></div>';
            $('#press-items-container').append(html);
            itemIndex++;
        });
    });
    </script>
    <?php
}

/**
 * Save press items from POST
 */
function feedingback_save_press_items() {
    $items = array();
    if (isset($_POST['press_publications_items']) && is_array($_POST['press_publications_items'])) {
        foreach ($_POST['press_publications_items'] as $item) {
            $title = sanitize_text_field($item['title'] ?? '');
            $url = esc_url_raw($item['url'] ?? '');
            $image_id = isset($item['image_id']) ? absint($item['image_id']) : 0;
            $description = sanitize_textarea_field($item['description'] ?? '');
            $publication = sanitize_text_field($item['publication'] ?? '');
            $date = sanitize_text_field($item['date'] ?? '');
            if ($title === '' && $url === '' && $image_id === 0) {
                continue;
            }
            $image_position = isset($item['image_position']) && $item['image_position'] === 'bottom' ? 'bottom' : 'top';
            $items[] = array(
                'title'          => $title,
                'url'            => $url,
                'image_id'       => $image_id,
                'image_position' => $image_position,
                'description'    => $description,
                'publication'     => $publication,
                'date'           => $date,
            );
        }
    }
    set_theme_mod('press_publications_items', json_encode($items));
}
