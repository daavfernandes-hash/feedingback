<?php
/**
 * Main Template File
 *
 * @package Feedingback
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container portfolio-container">
        <?php get_template_part('template-parts/portfolio-grid'); ?>
    </div>
</main>

<?php
get_footer();
