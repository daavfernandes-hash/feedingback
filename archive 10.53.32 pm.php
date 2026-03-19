<?php
/**
 * The template for displaying archive pages (News/Blog)
 *
 * @package Feedingback
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container">
        <!-- Page Header -->
        <div class="archive-header" style="margin-bottom: 3rem;">
            <h1 class="archive-title">
                <?php 
                if (is_category()) {
                    single_cat_title();
                } elseif (is_tag()) {
                    single_tag_title();
                } elseif (is_author()) {
                    the_author();
                } elseif (is_date()) {
                    echo get_the_date('F Y');
                } else {
                    _e('News', 'custom-theme');
                }
                ?>
            </h1>
            <?php if (is_category() || is_tag()) : ?>
                <p class="archive-count" style="color: #999999; margin-top: 0.5rem;">
                    <?php echo $wp_query->found_posts; ?> 
                    <?php echo $wp_query->found_posts === 1 ? __('post', 'custom-theme') : __('posts', 'custom-theme'); ?>
                </p>
            <?php endif; ?>
        </div>

        <?php if (have_posts()) : ?>
            <!-- Posts Grid -->
            <div class="projects-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article <?php post_class('project-card'); ?>>
                        <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit;">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('portfolio-medium', array('class' => 'project-image'));
                            } else {
                                echo '<div class="project-image" style="background-color: #1a1a1a;"></div>';
                            }
                            ?>
                            <h2 class="project-title"><?php the_title(); ?></h2>
                            <div class="project-year"><?php echo get_the_date('F j, Y'); ?></div>
                            <?php 
                            $tags = get_the_tags();
                            if ($tags && !is_wp_error($tags)) :
                            ?>
                            <div class="project-tags">
                                <?php foreach ($tags as $tag) : ?>
                                    <span class="project-tag">
                                        <?php echo esc_html(strtoupper($tag->name)); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper" style="margin-top: 3rem;">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('Previous', 'custom-theme'),
                    'next_text' => __('Next', 'custom-theme'),
                ));
                ?>
            </div>

        <?php else : ?>
            <div style="text-align: center; padding: 3rem 0;">
                <p style="color: #999999;"><?php _e('No posts found.', 'custom-theme'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>

