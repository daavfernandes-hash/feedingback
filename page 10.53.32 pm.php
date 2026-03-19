<?php
/**
 * Default Page Template
 * Handles all pages including password-protected pages
 *
 * @package Feedingback
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('content-page'); ?>>
                <!-- Page Header -->
                <header class="content-page-header">
                    <h1 class="content-page-title"><?php the_title(); ?></h1>
                </header>
                
                <?php if (post_password_required()) : ?>
                    <!-- Password Protected Content -->
                    <div class="password-protected-content">
                        <div class="password-form-container">
                            <?php echo get_the_password_form(); ?>
                        </div>
                    </div>
                <?php else : ?>
                    <!-- Page Content -->
                    <div class="content-page-content">
                        <?php the_content(); ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php
get_footer();
?>

