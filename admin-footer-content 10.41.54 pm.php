<?php
/**
 * Footer Content Manager Admin Page
 *
 * @package Feedingback
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add admin menu for Footer Content Manager
 */
function custom_theme_add_footer_content_menu() {
    add_theme_page(
        __('Footer Content Manager', 'custom-theme'),
        __('Footer Content', 'custom-theme'),
        'edit_theme_options',
        'footer-content-manager',
        'custom_theme_render_footer_content_page'
    );
}
add_action('admin_menu', 'custom_theme_add_footer_content_menu');

/**
 * Render Footer Content Manager page
 */
function custom_theme_render_footer_content_page() {
    // Check user capabilities
    if (!current_user_can('edit_theme_options')) {
        return;
    }
    
    // Enqueue editor so WYSIWYG (TinyMCE) works on this page
    wp_enqueue_editor();
    wp_enqueue_media();
    wp_enqueue_script('jquery-ui-sortable');
    wp_enqueue_script('wp-tinymce');
    $footer_editor_settings = array(
        'textarea_name' => 'footer_nav_items[__INDEX__][content]',
        'textarea_rows' => 14,
        'media_buttons' => false,
        'quicktags'     => array('buttons' => 'strong,em,link'),
        'tinymce'       => array(
            'toolbar1'      => 'formatselect,bold,italic,underline,link',
            'toolbar2'      => '',
            'content_style' => 'body { font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; line-height: 1.6; }',
        ),
        'teeny'         => false,
        'default_editor' => 'tinymce',
        'wpautop'       => true,
    );
    
    // Handle form submission
    if (isset($_POST['custom_theme_footer_content_nonce']) && wp_verify_nonce($_POST['custom_theme_footer_content_nonce'], 'custom_theme_footer_content_save')) {
        custom_theme_save_footer_content();
        if (isset($_POST['press_kit_attachment_id'])) {
            set_theme_mod('press_kit_attachment_id', absint($_POST['press_kit_attachment_id']));
        }
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Footer content saved successfully!', 'custom-theme') . '</p></div>';
    }

    $press_kit_id = get_theme_mod('press_kit_attachment_id', 0);
    $press_kit_url = $press_kit_id ? wp_get_attachment_url($press_kit_id) : '';
    
    // All published pages for Internal Link dropdown
    $pages = get_pages(array(
        'post_status' => 'publish',
        'sort_column' => 'menu_order,post_title',
    ));
    
    // Get current values - unified footer nav items
    $footer_nav_items = json_decode(get_theme_mod('footer_nav_items', '[]'), true);
    
    // If empty, set default items (Biography with Kusum's bio)
    if (empty($footer_nav_items)) {
        $footer_nav_items = array(
            array('type' => 'accordion', 'title' => 'Biography', 'content' => feedingback_default_biography_content(), 'expanded' => false),
            array('type' => 'external', 'title' => 'Bandcamp', 'url' => ''),
            array('type' => 'internal', 'title' => 'Press and publications', 'url' => ''),
            array('type' => 'download', 'title' => 'Download press kit', 'url' => ''),
            array('type' => 'contact', 'title' => 'Contact', 'url' => '')
        );
    }
    
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <p><?php _e('Manage the content displayed in the black footer section at the bottom of your site.', 'custom-theme'); ?></p>
        
        <form method="post" action="">
            <?php wp_nonce_field('custom_theme_footer_content_save', 'custom_theme_footer_content_nonce'); ?>

            <div style="max-width: 1000px; margin-bottom: 30px; padding: 15px; background: #f0f6fc; border-left: 4px solid #2271b1;">
                <h2 style="margin-top: 0;"><?php _e('Press kit file', 'feedingback'); ?></h2>
                <p><?php _e('Upload the file used for the "Download press kit" footer link (e.g. PDF or ZIP).', 'feedingback'); ?></p>
                <p>
                    <input type="hidden" id="press_kit_attachment_id" name="press_kit_attachment_id" value="<?php echo esc_attr($press_kit_id); ?>">
                    <button type="button" class="button" id="press_kit_upload_btn"><?php _e('Select / Upload file', 'feedingback'); ?></button>
                    <span id="press_kit_file_name" style="margin-left: 10px;"><?php echo $press_kit_url ? esc_html(basename($press_kit_url)) : ''; ?></span>
                </p>
            </div>
            
            <div style="max-width: 1000px;">
                <p><strong><?php _e('Drag items to reorder. Click "Remove" to delete an item. Click "Add Item" to add new items.', 'custom-theme'); ?></strong></p>
                
                <div id="footer-nav-items-container" style="margin-bottom: 40px;">
                    <?php foreach ($footer_nav_items as $index => $item) : 
                        $item_type = isset($item['type']) ? $item['type'] : 'accordion';
                        $border_color = '#00E5AA';
                        if ($item_type === 'internal') $border_color = '#2271b1';
                        if ($item_type === 'download') $border_color = '#2271b1';
                        if ($item_type === 'external') $border_color = '#d63638';
                        if ($item_type === 'contact') $border_color = '#8b5cf6';
                    ?>
                        <div class="footer-nav-item-row" data-index="<?php echo $index; ?>" style="background: #f9f9f9; padding: 20px; margin-bottom: 15px; border-left: 4px solid <?php echo $border_color; ?>; cursor: move;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <h3 style="margin: 0;"><?php echo esc_html($item['title'] ?: __('Item', 'custom-theme') . ' ' . ($index + 1)); ?> <span style="color: #666; font-size: 14px;">(<?php echo $item_type === 'accordion' ? esc_html__('Biography', 'feedingback') : esc_html(ucfirst($item_type)); ?>)</span></h3>
                                <div>
                                    <span style="margin-right: 10px; color: #666;">☰</span>
                                    <button type="button" class="button remove-item"><?php _e('Remove', 'custom-theme'); ?></button>
                                </div>
                            </div>
                            
                            <input type="hidden" name="footer_nav_items[<?php echo $index; ?>][type]" value="<?php echo esc_attr($item_type); ?>" class="item-type">
                            
                            <p>
                                <label><strong><?php _e('Type:', 'custom-theme'); ?></strong></label><br>
                                <select name="footer_nav_items[<?php echo $index; ?>][type]" class="item-type-select" style="width: 100%; max-width: 300px;">
                                    <option value="accordion" <?php selected($item_type, 'accordion'); ?>><?php _e('Biography', 'feedingback'); ?></option>
                                    <option value="internal" <?php selected($item_type, 'internal'); ?>><?php _e('Internal Link', 'custom-theme'); ?></option>
                                    <option value="download" <?php selected($item_type, 'download'); ?>><?php _e('Download Link', 'custom-theme'); ?></option>
                                    <option value="external" <?php selected($item_type, 'external'); ?>><?php _e('External Link', 'custom-theme'); ?></option>
                                    <option value="contact" <?php selected($item_type, 'contact'); ?>><?php _e('Contact', 'custom-theme'); ?></option>
                                </select>
                            </p>
                            
                            <p>
                                <label><strong><?php _e('Title:', 'custom-theme'); ?></strong></label><br>
                                <input type="text" name="footer_nav_items[<?php echo $index; ?>][title]" value="<?php echo esc_attr($item['title'] ?? ''); ?>" class="regular-text item-title">
                            </p>
                            
                            <?php if ($item_type === 'accordion') : ?>
                                <p class="biography-content-field">
                                    <label><strong><?php _e('Content:', 'feedingback'); ?></strong></label><br>
                                    <?php
                                    $editor_id = 'footer_biography_' . $index;
                                    $editor_name = 'footer_nav_items[' . $index . '][content]';
                                    $editor_content = isset($item['content']) ? $item['content'] : '';
                                    $editor_settings = array(
                                        'textarea_name' => $editor_name,
                                        'textarea_rows' => 14,
                                        'media_buttons' => false,
                                        'quicktags'     => array(
                                            'buttons' => 'strong,em,link',
                                        ),
                                        'tinymce'       => array(
                                            'toolbar1'      => 'formatselect,bold,italic,underline,link',
                                            'toolbar2'      => '',
                                            'content_style' => 'body { font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; line-height: 1.6; }',
                                        ),
                                        'teeny'         => false,
                                        'default_editor' => 'tinymce',
                                        'wpautop'       => true,
                                    );
                                    wp_editor( $editor_content, $editor_id, $editor_settings );
                                    ?>
                                </p>
                            <?php else : 
                                $selected_page_id = 0;
                                if ($item_type === 'internal') {
                                    $selected_page_id = isset($item['page_id']) ? (int) $item['page_id'] : 0;
                                    if (!$selected_page_id && !empty($item['url'])) {
                                        $selected_page_id = url_to_postid($item['url']);
                                    }
                                }
                                $show_internal = ($item_type === 'internal');
                            ?>
                                <p class="internal-page-field" style="<?php echo $show_internal ? '' : 'display:none;'; ?>">
                                    <label><strong><?php _e('Page:', 'feedingback'); ?></strong></label><br>
                                    <select name="footer_nav_items[<?php echo $index; ?>][page_id]" class="internal-page-select" style="width: 100%; max-width: 300px;">
                                        <option value=""><?php _e('— Select page —', 'feedingback'); ?></option>
                                        <?php foreach ($pages as $p) : ?>
                                            <option value="<?php echo esc_attr($p->ID); ?>" <?php selected($selected_page_id, $p->ID); ?>><?php echo esc_html($p->post_title); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </p>
                                <p class="url-field" style="<?php echo $show_internal ? 'display:none;' : ''; ?>">
                                    <label><strong><?php _e('URL:', 'custom-theme'); ?></strong></label><br>
                                    <input type="url" name="footer_nav_items[<?php echo $index; ?>][url]" value="<?php echo esc_url($item['url'] ?? ''); ?>" class="large-text" placeholder="<?php _e('Enter URL', 'custom-theme'); ?>">
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <button type="button" id="add-footer-item" class="button button-secondary"><?php _e('+ Add Item', 'custom-theme'); ?></button>
            </div>
            
            <?php submit_button(__('Save Footer Content', 'custom-theme')); ?>
        </form>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        // Make items sortable
        if ($.fn.sortable) {
            $('#footer-nav-items-container').sortable({
                items: '.footer-nav-item-row',
                axis: 'y',
                handle: 'h3',
                cursor: 'move',
                opacity: 0.6,
                update: function() {
                    // Update indices after sorting
                    $('#footer-nav-items-container .footer-nav-item-row').each(function(index) {
                        $(this).attr('data-index', index);
                        $(this).find('input, select, textarea').each(function() {
                            var name = $(this).attr('name');
                            if (name) {
                                name = name.replace(/\[\d+\]/, '[' + index + ']');
                                $(this).attr('name', name);
                            }
                        });
                    });
                }
            });
        }
        
        // Remove item
        $(document).on('click', '.remove-item', function() {
            if (confirm('<?php _e('Are you sure you want to remove this item?', 'custom-theme'); ?>')) {
                var row = $(this).closest('.footer-nav-item-row');
                var edId = row.find('.wp-editor-area').attr('id');
                if (edId && typeof wp !== 'undefined' && wp.editor && wp.editor.remove) {
                    wp.editor.remove(edId);
                }
                row.remove();
                // Reindex
                $('#footer-nav-items-container .footer-nav-item-row').each(function(index) {
                    $(this).attr('data-index', index);
                    $(this).find('input, select, textarea').each(function() {
                        var name = $(this).attr('name');
                        if (name) {
                            name = name.replace(/\[\d+\]/, '[' + index + ']');
                            $(this).attr('name', name);
                        }
                    });
                });
            }
        });
        
        // Change item type
        $(document).on('change', '.item-type-select', function() {
            var row = $(this).closest('.footer-nav-item-row');
            var type = $(this).val();
            var borderColor = '#00E5AA';
            if (type === 'internal') borderColor = '#2271b1';
            if (type === 'download') borderColor = '#2271b1';
            if (type === 'external') borderColor = '#d63638';
            if (type === 'contact') borderColor = '#8b5cf6';
            row.css('border-left-color', borderColor);
            
            // Update hidden type field
            row.find('.item-type').val(type);
            
            // Show/hide fields based on type
            var urlField = row.find('.url-field');
            var internalPageField = row.find('.internal-page-field');
            var contentField = row.find('.biography-content-field');
            
            if (type === 'accordion') {
                urlField.hide();
                internalPageField.hide();
                contentField.show();
            } else if (type === 'internal') {
                urlField.hide();
                internalPageField.show();
                contentField.hide();
            } else {
                urlField.show();
                internalPageField.hide();
                contentField.hide();
            }
        });
        
        // Pages list for Internal Link dropdown (new items)
        var feedingbackFooterPages = <?php echo json_encode(array_map(function($p) { return array('id' => (int) $p->ID, 'title' => $p->post_title); }, $pages)); ?>;

        // Editor settings for dynamically added Biography content (WYSIWYG)
        var feedingbackFooterEditorSettings = <?php echo json_encode($footer_editor_settings); ?>;

        // Add new item
        $('#add-footer-item').on('click', function() {
            var index = $('#footer-nav-items-container .footer-nav-item-row').length;
            var pageOptions = '<option value=""><?php echo esc_js(__('— Select page —', 'feedingback')); ?></option>';
            for (var i = 0; i < feedingbackFooterPages.length; i++) {
                pageOptions += '<option value="' + feedingbackFooterPages[i].id + '">' + feedingbackFooterPages[i].title.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</option>';
            }
            var editorId = 'footer_biography_new_' + index;
            var html = '<div class="footer-nav-item-row" data-index="' + index + '" style="background: #f9f9f9; padding: 20px; margin-bottom: 15px; border-left: 4px solid #00E5AA; cursor: move;">' +
                '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">' +
                '<h3 style="margin: 0;"><?php _e('New Item', 'custom-theme'); ?> <span style="color: #666; font-size: 14px;">(<?php _e('Biography', 'feedingback'); ?>)</span></h3>' +
                '<div><span style="margin-right: 10px; color: #666;">☰</span><button type="button" class="button remove-item"><?php _e('Remove', 'custom-theme'); ?></button></div>' +
                '</div>' +
                '<input type="hidden" name="footer_nav_items[' + index + '][type]" value="accordion" class="item-type">' +
                '<p><label><strong><?php _e('Type:', 'custom-theme'); ?></strong></label><br>' +
                '<select name="footer_nav_items[' + index + '][type]" class="item-type-select" style="width: 100%; max-width: 300px;">' +
                '<option value="accordion"><?php _e('Biography', 'feedingback'); ?></option>' +
                '<option value="internal"><?php _e('Internal Link', 'custom-theme'); ?></option>' +
                '<option value="download"><?php _e('Download Link', 'custom-theme'); ?></option>' +
                '<option value="external"><?php _e('External Link', 'custom-theme'); ?></option>' +
                '<option value="contact"><?php _e('Contact', 'custom-theme'); ?></option>' +
                '</select></p>' +
                '<p><label><strong><?php _e('Title:', 'custom-theme'); ?></strong></label><br>' +
                '<input type="text" name="footer_nav_items[' + index + '][title]" value="" class="regular-text item-title"></p>' +
                '<p class="biography-content-field"><label><strong><?php _e('Content:', 'feedingback'); ?></strong></label><br>' +
                '<textarea id="' + editorId + '" name="footer_nav_items[' + index + '][content]" rows="14" class="large-text wp-editor-area"></textarea></p>' +
                '<p class="internal-page-field" style="display:none;"><label><strong><?php _e('Page:', 'feedingback'); ?></strong></label><br>' +
                '<select name="footer_nav_items[' + index + '][page_id]" class="internal-page-select" style="width: 100%; max-width: 300px;">' + pageOptions + '</select></p>' +
                '<p class="url-field" style="display:none;"><label><strong><?php _e('URL:', 'custom-theme'); ?></strong></label><br>' +
                '<input type="url" name="footer_nav_items[' + index + '][url]" value="" class="large-text" placeholder="<?php _e('Enter URL', 'custom-theme'); ?>"></p>' +
                '</div>';
            $('#footer-nav-items-container').append(html);

            // Initialize WYSIWYG (TinyMCE) for the new Biography content field
            var settings = $.extend(true, {}, feedingbackFooterEditorSettings);
            settings.textarea_name = 'footer_nav_items[' + index + '][content]';
            if (typeof wp !== 'undefined' && wp.editor && wp.editor.initialize) {
                wp.editor.initialize(editorId, settings);
            }
        });
        
        // Initialize type-specific fields visibility
        $('.item-type-select').each(function() {
            $(this).trigger('change');
        });

        // Before submit, sync all TinyMCE editors (including dynamically added) to their textareas
        $('form').on('submit', function() {
            if (window.tinymce) {
                tinymce.triggerSave();
            }
        });

        // Press kit file upload
        var pressKitFrame;
        $('#press_kit_upload_btn').on('click', function(e) {
            e.preventDefault();
            if (pressKitFrame) {
                pressKitFrame.open();
                return;
            }
            pressKitFrame = wp.media({
                title: '<?php _e('Select press kit file', 'feedingback'); ?>',
                button: { text: '<?php _e('Use this file', 'feedingback'); ?>' },
                multiple: false,
                library: { type: '' }
            });
            pressKitFrame.on('select', function() {
                var attachment = pressKitFrame.state().get('selection').first().toJSON();
                $('#press_kit_attachment_id').val(attachment.id);
                $('#press_kit_file_name').text(attachment.filename || attachment.title || '');
            });
            pressKitFrame.open();
        });
    });
    </script>
    
    <style>
    .footer-item-row {
        position: relative;
    }
    .footer-item-row:hover {
        background: #f0f0f0 !important;
    }
    </style>
    <?php
}

/**
 * Save footer content
 */
function custom_theme_save_footer_content() {
    // Sanitize and save unified footer nav items
    $footer_nav_items = array();
    if (isset($_POST['footer_nav_items']) && is_array($_POST['footer_nav_items'])) {
        foreach ($_POST['footer_nav_items'] as $item) {
            $type = sanitize_text_field($item['type'] ?? 'accordion');
            $title = sanitize_text_field($item['title'] ?? '');
            $content = isset($item['content']) ? $item['content'] : '';
            $url = isset($item['url']) ? $item['url'] : '';
            $page_id = isset($item['page_id']) ? absint($item['page_id']) : 0;

            // Skip only if item has no meaningful data (avoids dropping new items with empty title)
            if ($type === 'accordion') {
                if ($title === '' && trim(strip_tags($content)) === '') continue;
            } else {
                if ($title === '' && $url === '' && $page_id === 0) continue;
            }

            $nav_item = array(
                'type'  => $type,
                'title' => $title !== '' ? $title : ($type === 'accordion' ? __('Biography', 'feedingback') : __('Item', 'feedingback')),
            );

            if ($type === 'accordion') {
                $nav_item['content'] = wp_kses_post($content);
                $nav_item['expanded'] = !empty($item['expanded']);
            } elseif ($type === 'internal') {
                if ($page_id) {
                    $nav_item['url'] = get_permalink($page_id);
                    $nav_item['page_id'] = $page_id;
                } else {
                    $nav_item['url'] = esc_url_raw($url);
                }
            } else {
                $nav_item['url'] = esc_url_raw($url);
            }

            $footer_nav_items[] = $nav_item;
        }
    }
    set_theme_mod('footer_nav_items', json_encode($footer_nav_items));
}
