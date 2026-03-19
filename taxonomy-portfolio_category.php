<?php
/**
 * Template for displaying portfolio category archives
 *
 * @package Feedingback
 */

get_header();

$term = get_queried_object();
?>

<main id="main" class="site-main">
    <div class="container">
        <!-- Category Header -->
        <div class="archive-header" style="margin-bottom: 3rem;">
            <h1 class="archive-title"><?php single_cat_title(); ?></h1>
            <?php if ($term->description) : ?>
                <div class="archive-description" style="color: #cccccc; margin-top: 1rem; max-width: 800px;">
                    <?php echo wpautop($term->description); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Portfolio Grid -->
        <?php if (have_posts()) : ?>
            <div class="projects-grid">
                <?php while (have_posts()) : the_post(); 
                    $year = get_post_meta(get_the_ID(), '_year', true);
                    $tags = get_the_terms(get_the_ID(), 'portfolio_tag');
                ?>
                    <article class="project-card">
                        <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit;">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('portfolio-medium', array('class' => 'project-image'));
                            } else {
                                echo '<div class="project-image" style="background-color: #1a1a1a;"></div>';
                            }
                            ?>
                            <h2 class="project-title"><?php the_title(); ?></h2>
                            <?php if ($year) : ?>
                                <div class="project-year"><?php echo esc_html($year); ?></div>
                            <?php endif; ?>
                            <?php if ($tags && !is_wp_error($tags)) : ?>
                            <div class="project-tags">
                                <?php foreach ($tags as $tag) : ?>
                                    <span class="project-tag"><?php echo esc_html(strtoupper($tag->name)); ?></span>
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
                    'mid_size' => 2,
                    'prev_text' => __('Previous', 'custom-theme'),
                    'next_text' => __('Next', 'custom-theme'),
                ));
                ?>
            </div>

        <?php else : ?>
            <div style="text-align: center; padding: 3rem 0;">
                <p style="color: #999999;"><?php _e('No projects found in this category.', 'custom-theme'); ?></p>
                <a href="<?php echo home_url('/'); ?>" style="color: #00ff00; text-decoration: none; margin-top: 1rem; display: inline-block;">
                    <?php _e('← Back to all projects', 'custom-theme'); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>

