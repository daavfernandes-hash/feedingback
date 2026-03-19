<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header">
    <div class="container">
        <div class="site-branding">
            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="site-logo">
                <?php
                // Site name: always in markup for SEO/indexing, visually hidden via CSS
                echo '<span class="site-title visually-hidden">' . esc_html(get_bloginfo('name')) . '</span>';
                $logo_id = get_theme_mod('site_logo');
                if ($logo_id) {
                    $logo = wp_get_attachment_image($logo_id, 'full', false, array('class' => 'site-logo-image'));
                    if ($logo) {
                        echo $logo;
                    }
                }
                ?>
            </a>
        </div>
        
        <?php if (is_front_page() || is_home()) : ?>
            <!-- Filters (Homepage only) -->
            <?php get_template_part('header-filters'); ?>
        <?php endif; ?>
    </div>
</header>

<div id="content" class="site-content">
