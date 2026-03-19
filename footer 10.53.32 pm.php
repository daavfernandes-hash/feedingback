</div><!-- #content -->

<?php get_template_part('template-parts/press-publications'); ?>

<!-- Secondary Footer (Black Section) -->
<footer id="colophon" class="secondary-footer">
    <div class="container">
        <?php
        // Get unified footer nav items
        $footer_nav_items = json_decode(get_theme_mod('footer_nav_items', '[]'), true);
        $contact_email = get_theme_mod('contact_email', '');
        
        // If empty, use defaults (Biography opens as expand with Kusum's bio)
        if (empty($footer_nav_items)) {
            $footer_nav_items = array(
                array('type' => 'accordion', 'title' => 'Biography', 'content' => feedingback_default_biography_content(), 'expanded' => false),
                array('type' => 'external', 'title' => 'Bandcamp', 'url' => ''),
                array('type' => 'internal', 'title' => 'Press and publications', 'url' => ''),
                array('type' => 'download', 'title' => 'Download press kit', 'url' => ''),
                array('type' => 'contact', 'title' => 'Contact', 'url' => '')
            );
        }
        
        // Move Biography to the top (first position)
        $biography_items = array();
        $other_items = array();
        foreach ($footer_nav_items as $item) {
            $is_biography = ($item['type'] ?? '') === 'accordion' && stripos($item['title'] ?? '', 'Biography') !== false;
            if ($is_biography) {
                $biography_items[] = $item;
            } else {
                $other_items[] = $item;
            }
        }
        $footer_nav_items = array_merge($biography_items, $other_items);
        
        // Render footer nav items
        foreach ($footer_nav_items as $index => $item) :
            $item_type = isset($item['type']) ? $item['type'] : 'accordion';
            $item_title = isset($item['title']) ? $item['title'] : '';
            
            if ($item_type === 'accordion') :
                $is_biography = (stripos($item_title, 'Biography') !== false);
                if ($is_biography) :
                    /* Biography: static block (no expand, no arrow) – always show text, use default if empty */
                    $biography_content = !empty($item['content']) ? $item['content'] : feedingback_default_biography_content();
        ?>
                <div class="footer-section biography-section biography-static" data-section="<?php echo $index; ?>">
                    <span class="footer-section-title"><?php echo esc_html($item_title); ?></span>
                    <div class="footer-section-content">
                        <div class="footer-content-text">
                            <?php echo wp_kses_post($biography_content); ?>
                        </div>
                    </div>
                </div>
            <?php else :
                    $is_expanded = !empty($item['expanded']);
            ?>
                <div class="footer-section <?php echo $is_expanded ? 'expanded' : ''; ?>" data-section="<?php echo $index; ?>">
                    <button class="footer-section-button" onclick="toggleAccordion(<?php echo $index; ?>)">
                        <span class="footer-section-title"><?php echo esc_html($item_title); ?></span>
                        <span class="footer-section-icon footer-accordion-icon">
                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.5 1V14M1 7.5H14" stroke="currentColor"/>
                            </svg>
                        </span>
                    </button>
                    <div class="footer-section-content">
                        <?php if (!empty($item['content'])) : ?>
                            <div class="footer-content-text">
                                <?php echo wp_kses_post($item['content']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif;
            elseif ($item_type === 'internal') : 
                $link_url = esc_url($item['url'] ?? '');
                $is_external = !empty($item['url']) && (strpos($item['url'], home_url()) === false && strpos($item['url'], 'http') === 0);
            ?>
                <div class="footer-section">
                    <a href="<?php echo $link_url; ?>" class="footer-internal-link" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                        <span class="footer-section-title"><?php echo esc_html($item_title); ?></span>
                        <span class="footer-link-icon footer-internal-icon">
                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.5 1V14M1 7.5H14" stroke="currentColor"/>
                            </svg>
                        </span>
                    </a>
                </div>
            <?php elseif ($item_type === 'download') :
                $link_url = isset($item['url']) && $item['url'] !== '' ? esc_url($item['url']) : '';
                if ($link_url === '' && stripos($item_title, 'press kit') !== false) {
                    $press_kit_id = get_theme_mod('press_kit_attachment_id', 0);
                    if ($press_kit_id) {
                        $link_url = esc_url(wp_get_attachment_url($press_kit_id));
                    }
                }
                if ($link_url !== '') :
            ?>
                <div class="footer-section">
                    <a href="<?php echo $link_url; ?>" class="footer-download-link" download>
                        <span class="footer-section-title"><?php echo esc_html($item_title); ?></span>
                        <span class="footer-download-icon">
                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.5 1V14M1 7.5H14" stroke="currentColor"/>
                            </svg>
                        </span>
                    </a>
                </div>
            <?php endif;
            elseif ($item_type === 'external') : 
                $link_url = esc_url($item['url'] ?? '');
            ?>
                <div class="footer-section">
                    <a href="<?php echo $link_url; ?>" class="footer-external-link" target="_blank" rel="noopener noreferrer">
                        <span class="footer-section-title"><?php echo esc_html($item_title); ?></span>
                        <span class="footer-external-icon">
                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.5 1V14M1 7.5H14" stroke="currentColor"/>
                            </svg>
                        </span>
                    </a>
                </div>
            <?php elseif ($item_type === 'contact') : ?>
                <div class="footer-section contact-section">
                    <button class="footer-section-button" onclick="openContactPanel()">
                        <span class="footer-section-title"><?php echo esc_html($item_title); ?></span>
                        <span class="footer-section-icon footer-contact-icon">
                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.5 1V14M1 7.5H14" stroke="currentColor"/>
                            </svg>
                        </span>
                    </button>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
        
        <!-- Copyright -->
        <div class="footer-copyright">
            <p>&copy; <?php echo strtoupper(get_bloginfo('name')); ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Contact Panel (Side Panel) -->
<div id="contactBackdrop" class="contact-backdrop" onclick="closeContactPanel()"></div>
<div id="contactPanel" class="contact-panel">
    <button class="contact-close-btn" onclick="closeContactPanel()"><i class="ti ti-x"></i></button>
    <h2>Contact</h2>
    <?php
    $contact_form_shortcode = get_theme_mod('contact_form_shortcode', '');
    if ($contact_form_shortcode) {
        echo do_shortcode($contact_form_shortcode);
    } else {
        // Default contact form
        ?>
        <form class="contact-form" id="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
            <?php wp_nonce_field('custom_theme_contact_form', 'contact_nonce'); ?>
            <input type="hidden" name="action" value="custom_theme_contact_form">
            
            <div class="form-field">
                <input type="text" name="contact_name" class="contact-input" placeholder="Name" required>
            </div>
            <div class="form-field">
                <input type="email" name="contact_email" class="contact-input" placeholder="Email" required>
            </div>
            <div class="form-field">
                <textarea name="contact_message" class="contact-textarea" placeholder="Message" rows="5" required></textarea>
            </div>
            <div class="form-field form-buttons">
                <button type="submit" class="contact-submit-button">Send</button>
                <button type="button" class="contact-cancel-button" onclick="closeContactPanel()">Cancel</button>
            </div>
        </form>
        <?php
    }
    ?>
</div>

<script>
function toggleAccordion(index) {
    const section = document.querySelector(`.footer-section[data-section="${index}"]`);
    if (section) {
        section.classList.toggle('expanded');
    }
}

function openContactPanel() {
    document.getElementById('contactPanel').classList.add('active');
    document.getElementById('contactBackdrop').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeContactPanel() {
    document.getElementById('contactPanel').classList.remove('active');
    document.getElementById('contactBackdrop').classList.remove('active');
    document.body.style.overflow = '';
}
</script>

<?php wp_footer(); ?>
</body>
</html>
