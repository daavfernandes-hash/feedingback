<?php
/**
 * Template Name: Biography Page
 * Template for displaying the biography page
 *
 * @package Feedingback
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('biography-page'); ?>>
                
                <!-- Page Header -->
                <div class="biography-page-header" style="margin-bottom: 3rem;">
                    <h1 class="biography-title"><?php the_title(); ?></h1>
                </div>

                <?php if (post_password_required()) : ?>
                    <!-- Password Protected Content -->
                    <div class="password-protected-content">
                        <div class="password-form-container">
                            <?php echo get_the_password_form(); ?>
                        </div>
                    </div>
                <?php else : ?>
                    <!-- Hero Image -->
                    <?php if (has_post_thumbnail()) : ?>
                    <div class="biography-hero-image" style="margin-bottom: 3rem;">
                        <?php the_post_thumbnail('full', array('class' => 'project-featured-image')); ?>
                    </div>
                    <?php endif; ?>

                    <!-- Biography Content -->
                    <div class="biography-content">
                        <?php the_content(); ?>
                    </div>
                <?php endif; ?>

            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>

