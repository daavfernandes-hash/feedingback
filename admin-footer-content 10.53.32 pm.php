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
    // Visual-only WYSIWYG: no Code tab; toolbar = Paragraph dropdown + Bold, Italic, Underline, Link
    $footer_editor_settings = array(
        'textarea_name' => 'footer_nav_items[__INDEX__][content]',
        'textarea_rows' => 14,
        'media_buttons' => false,
        'quicktags'     => false,
        'tinymce'       => array(
            'toolbar1'      => 'formatselect | bold italic underline link',
            'toolbar2'      => '',
            'block_formats' => 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
            'content_style' => 'body { font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 16px; line-height: 26px; color: #000; } body p { margin-bottom: 1.5rem; } body h2 { font-size: 32px; font-weight: 300; margin-top: 2rem; margin-bottom: 1rem; } body h3 { font-size: 24px; font-weight: 300; margin-top: 2rem; margin-bottom: 1rem; } body h4 { font-size: 20px; font-weight: 300; margin-top: 2rem; margin-bottom: 1rem; } body a { color: #00E5AA; text-decoration: underline; }',
        ),
        'teeny'         => false,
        'default_editor' => 'tinymce',
        'wpautop'       => true,
    );
    
    // Handle form submission when JS is disabled (normal POST to this page)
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
        
        <div id="feedingback-footer-notice" class="notice notice-success is-dismissible" style="display:none; max-width: 1000px;"><p><?php _e('Footer content saved successfully. The site footer has been updated.', 'feedingback'); ?></p></div>
        <form id="feedingback-footer-form" method="post" action="">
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
                <p><strong><?php _e('Each section can show different content. Use the dropdown to choose what goes in each section. Drag to reorder, or click "Remove" to delete. Click "Add Section" to add more.', 'feedingback'); ?></strong></p>
                
                <div id="footer-nav-items-container" style="margin-bottom: 40px;">
                    <?php foreach ($footer_nav_items as $index => $item) : 
                        $item_type = isset($item['type']) ? $item['type'] : 'accordion';
                        $border_color = '#00E5AA';
                        if ($item_type === 'internal') $border_color = '#2271b1';
                        if ($item_type === 'download') $border_color = '#2271b1';
                        if ($item_type === 'external') $border_color = '#d63638';
                        if ($item_type === 'contact') $border_color = '#8b5cf6';
                        $section_label = $item_type === 'accordion' ? __('Biography', 'feedingback') : esc_html(ucfirst($item_type));
                    ?>
                        <div class="footer-nav-item-row" data-index="<?php echo $index; ?>" style="background: #f9f9f9; padding: 20px; margin-bottom: 15px; border-left: 4px solid <?php echo $border_color; ?>;">
                            <div class="footer-item-row-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; cursor: move;">
                                <h3 style="margin: 0;"><?php echo esc_html(sprintf(__('Section %d', 'feedingback'), $index + 1)); ?> <span style="color: #666; font-size: 14px;">— <?php echo $section_label; ?></span></h3>
                                <div>
                                    <span class="footer-drag-handle" style="margin-right: 10px; color: #666;" title="<?php esc_attr_e('Drag to reorder', 'feedingback'); ?>">☰</span>
                                    <button type="button" class="button remove-item"><?php _e('Remove', 'feedingback'); ?></button>
                                </div>
                            </div>
                            
                            <input type="hidden" name="footer_nav_items[<?php echo $index; ?>][type]" value="<?php echo esc_attr($item_type); ?>" class="item-type">
                            
                            <p>
                                <label><strong><?php _e('This section shows:', 'feedingback'); ?></strong></label><br>
                                <select name="footer_nav_items[<?php echo $index; ?>][type]" class="item-type-select" style="width: 100%; max-width: 300px;">
                                    <option value="accordion" <?php selected($item_type, 'accordion'); ?>><?php _e('Biography', 'feedingback'); ?></option>
                                    <option value="internal" <?php selected($item_type, 'internal'); ?>><?php _e('Internal Link', 'feedingback'); ?></option>
                                    <option value="download" <?php selected($item_type, 'download'); ?>><?php _e('Download Link', 'feedingback'); ?></option>
                                    <option value="external" <?php selected($item_type, 'external'); ?>><?php _e('External Link', 'feedingback'); ?></option>
                                    <option value="contact" <?php selected($item_type, 'contact'); ?>><?php _e('Contact', 'feedingback'); ?></option>
                                </select>
                            </p>
                            
                            <p>
                                <label><strong><?php _e('Title (label on the site):', 'feedingback'); ?></strong></label><br>
                                <input type="text" name="footer_nav_items[<?php echo $index; ?>][title]" value="<?php echo esc_attr($item['title'] ?? ''); ?>" class="regular-text item-title" placeholder="<?php echo esc_attr($section_label); ?>">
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
                                        'quicktags'     => false,
                                        'tinymce'       => array(
                                            'toolbar1'      => 'formatselect | bold italic underline link',
                                            'toolbar2'      => '',
                                            'block_formats' => 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
                                            'content_style' => 'body { font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 16px; line-height: 26px; color: #000; } body p { margin-bottom: 1.5rem; } body h2 { font-size: 32px; font-weight: 300; margin-top: 2rem; margin-bottom: 1rem; } body h3 { font-size: 24px; font-weight: 300; margin-top: 2rem; margin-bottom: 1rem; } body h4 { font-size: 20px; font-weight: 300; margin-top: 2rem; margin-bottom: 1rem; } body a { color: #00E5AA; text-decoration: underline; }',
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
                                $biography_content = isset($item['content']) ? $item['content'] : '';
                            ?>
                                <p class="biography-content-field" style="display:none;">
                                    <label><strong><?php _e('Content:', 'feedingback'); ?></strong></label><br>
                                    <textarea id="footer_biography_<?php echo $index; ?>" name="footer_nav_items[<?php echo $index; ?>][content]" rows="14" class="large-text wp-editor-area"><?php echo esc_textarea($biography_content); ?></textarea>
                                </p>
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
                
                <button type="button" id="add-footer-item" class="button button-secondary"><?php _e('+ Add Section', 'feedingback'); ?></button>
            </div>
            
            <?php submit_button(__('Save Footer Content', 'custom-theme'), 'primary', 'submit', true, array('id' => 'feedingback-footer-submit')); ?>
        </form>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        var sectionTypeLabels = { accordion: '<?php echo esc_js(__('Biography', 'feedingback')); ?>', internal: '<?php echo esc_js(__('Internal Link', 'feedingback')); ?>', download: '<?php echo esc_js(__('Download Link', 'feedingback')); ?>', external: '<?php echo esc_js(__('External Link', 'feedingback')); ?>', contact: '<?php echo esc_js(__('Contact', 'feedingback')); ?>' };
        function feedingbackReindexFooterRows() {
            $('#footer-nav-items-container .footer-nav-item-row').each(function(index) {
                var row = $(this);
                row.attr('data-index', index);
                var type = row.find('.item-type-select').val() || 'accordion';
                var label = sectionTypeLabels[type] || type;
                row.find('.footer-item-row-header h3').html('<?php echo esc_js(__('Section', 'feedingback')); ?> ' + (index + 1) + ' <span style="color: #666; font-size: 14px;">— ' + label + '</span>');
                row.find('[name^="footer_nav_items["]').each(function() {
                    var name = $(this).attr('name');
                    if (name) {
                        $(this).attr('name', name.replace(/\[\d+\]/, '[' + index + ']'));
                    }
                });
            });
        }

        // Make items sortable – drag by header or handle; order is saved and reflected on the site
        if ($.fn.sortable) {
            $('#footer-nav-items-container').sortable({
                items: '.footer-nav-item-row',
                axis: 'y',
                handle: '.footer-item-row-header, .footer-drag-handle',
                cursor: 'move',
                opacity: 0.6,
                placeholder: 'footer-nav-item-placeholder',
                update: function() {
                    feedingbackReindexFooterRows();
                }
            });
        }
        
        // Remove item
        $(document).on('click', '.remove-item', function() {
            if (confirm('<?php _e('Are you sure you want to remove this section?', 'feedingback'); ?>')) {
                var row = $(this).closest('.footer-nav-item-row');
                var edId = row.find('.wp-editor-area').attr('id');
                if (edId && typeof wp !== 'undefined' && wp.editor && wp.editor.remove) {
                    wp.editor.remove(edId);
                }
                row.remove();
                feedingbackReindexFooterRows();
            }
        });
        
        // Change section type (dropdown) – update header label, border, and which fields show
        $(document).on('change', '.item-type-select', function() {
            var row = $(this).closest('.footer-nav-item-row');
            var type = $(this).val();
            var borderColor = '#00E5AA';
            if (type === 'internal') borderColor = '#2271b1';
            if (type === 'download') borderColor = '#2271b1';
            if (type === 'external') borderColor = '#d63638';
            if (type === 'contact') borderColor = '#8b5cf6';
            row.css('border-left-color', borderColor);
            
            row.find('.item-type').val(type);
            var sectionNum = row.attr('data-index') !== undefined ? (parseInt(row.attr('data-index'), 10) + 1) : '';
            var sectionLabel = sectionTypeLabels[type] || type;
            row.find('.footer-item-row-header h3').html('<?php echo esc_js(__('Section', 'feedingback')); ?> ' + sectionNum + ' <span style="color: #666; font-size: 14px;">— ' + sectionLabel + '</span>');
            
            var urlField = row.find('.url-field');
            var internalPageField = row.find('.internal-page-field');
            var contentField = row.find('.biography-content-field');
            
            if (type === 'accordion') {
                urlField.hide();
                internalPageField.hide();
                contentField.show();
                // Initialize basic editor if this section has a plain textarea (e.g. switched from another type or added dynamically)
                var textarea = contentField.find('textarea.wp-editor-area, textarea.large-text');
                if (textarea.length) {
                    var editorId = textarea.attr('id');
                    if (editorId && typeof wp !== 'undefined' && wp.editor && wp.editor.initialize && (typeof tinymce === 'undefined' || !tinymce.get(editorId))) {
                        var idx = row.attr('data-index');
                        var settings = $.extend(true, {}, feedingbackFooterEditorSettings);
                        settings.textarea_name = 'footer_nav_items[' + idx + '][content]';
                        wp.editor.initialize(editorId, settings);
                    }
                }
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
            var sectionNum = index + 1;
            var html = '<div class="footer-nav-item-row" data-index="' + index + '" style="background: #f9f9f9; padding: 20px; margin-bottom: 15px; border-left: 4px solid #00E5AA;">' +
                '<div class="footer-item-row-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; cursor: move;">' +
                '<h3 style="margin: 0;"><?php echo esc_js(__('Section', 'feedingback')); ?> ' + sectionNum + ' <span style="color: #666; font-size: 14px;">— <?php echo esc_js(__('Biography', 'feedingback')); ?></span></h3>' +
                '<div><span class="footer-drag-handle" style="margin-right: 10px; color: #666;">☰</span><button type="button" class="button remove-item"><?php _e('Remove', 'custom-theme'); ?></button></div>' +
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

        // Save via AJAX so the page does not reload – editor stays visible and functioning
        $('#feedingback-footer-form').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var submitBtn = form.find('#feedingback-footer-submit');
            var notice = $('#feedingback-footer-notice');
            feedingbackReindexFooterRows();
            if (window.tinymce) {
                tinymce.triggerSave();
            }
            submitBtn.prop('disabled', true);
            var data = form.serialize() + '&action=feedingback_save_footer_content';
            $.post(typeof ajaxurl !== 'undefined' ? ajaxurl : '<?php echo esc_url(admin_url("admin-ajax.php")); ?>', data)
                .done(function(r) {
                    if (r && r.success) {
                        notice.removeClass('notice-error').addClass('notice-success').find('p').text('<?php echo esc_js(__('Footer content saved successfully. The site footer has been updated.', 'feedingback')); ?>');
                        notice.show();
                        if (notice.length && notice[0].scrollIntoView) notice[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    } else {
                        notice.removeClass('notice-success').addClass('notice-error').find('p').text(r && r.data && r.data.message ? r.data.message : '<?php echo esc_js(__('Save failed. Please try again.', 'feedingback')); ?>');
                        notice.show();
                    }
                })
                .fail(function() {
                    notice.removeClass('notice-success').addClass('notice-error').find('p').text('<?php echo esc_js(__('Save failed. Please try again.', 'feedingback')); ?>');
                    notice.show();
                })
                .always(function() {
                    submitBtn.prop('disabled', false);
                });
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
    /* Hide Code/Text tab – Visual WYSIWYG only */
    .wp-editor-wrap .wp-editor-tabs button[data-wp-editor-tab="html"],
    .wp-editor-wrap .wp-editor-tabs .wp-editor-tab[data-wp-editor-tab="html"] {
        display: none !important;
    }
    .footer-item-row {
        position: relative;
    }
    .footer-item-row:hover {
        background: #f0f0f0 !important;
    }
    .footer-item-row-header:hover {
        background: rgba(0,0,0,0.04);
        margin: -4px -4px 11px -4px;
        padding: 4px;
        border-radius: 4px;
    }
    .footer-nav-item-placeholder {
        background: #e7f5ff;
        border: 2px dashed #2271b1;
        margin-bottom: 15px;
        height: 60px;
        border-radius: 4px;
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
                'title' => $title !== '' ? $title : ($type === 'accordion' ? __('Biography', 'feedingback') : __('Section', 'feedingback')),
            );

            if ($type === 'accordion') {
                $content = feedingback_strip_tinymce_bookmarks($content);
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

/**
 * Strip TinyMCE bookmark spans from content so stored HTML is clean and editor displays correctly.
 *
 * @param string $content Raw content from the editor.
 * @return string Content with bookmark spans removed.
 */
function feedingback_strip_tinymce_bookmarks($content) {
    if (!is_string($content) || $content === '') {
        return $content;
    }
    return preg_replace('/<span[^>]*\sdata-mce-type=["\']bookmark["\'][^>]*>.*?<\/span>/is', '', $content);
}

/**
 * AJAX handler: save footer content without reloading the page so the editor stays visible.
 */
function feedingback_ajax_save_footer_content() {
    if (!current_user_can('edit_theme_options')) {
        wp_send_json_error(array('message' => __('Permission denied.', 'feedingback')));
    }
    if (!isset($_POST['custom_theme_footer_content_nonce']) || !wp_verify_nonce($_POST['custom_theme_footer_content_nonce'], 'custom_theme_footer_content_save')) {
        wp_send_json_error(array('message' => __('Security check failed. Please refresh and try again.', 'feedingback')));
    }
    custom_theme_save_footer_content();
    if (isset($_POST['press_kit_attachment_id'])) {
        set_theme_mod('press_kit_attachment_id', absint($_POST['press_kit_attachment_id']));
    }
    wp_send_json_success();
}
add_action('wp_ajax_feedingback_save_footer_content', 'feedingback_ajax_save_footer_content');
