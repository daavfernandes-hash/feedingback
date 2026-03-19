<?php
/**
 * Template for displaying portfolio tag archives
 *
 * @package Feedingback
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container">
        <?php
        $current_tag = get_queried_object();
        
        // Get portfolio items with this tag
        $portfolio_args = array(
            'post_type'      => 'portfolio',
            'posts_per_page' => -1,
            'tax_query'      => array(
                array(
                    'taxonomy' => 'portfolio_tag',
                    'field'    => 'term_id',
                    'terms'    => $current_tag->term_id,
                )
            )
        );
        $portfolio_query = new WP_Query($portfolio_args);
        
        // Get regular posts with this tag name
        $posts_args = array(
            'post_type'      => 'post',
            'posts_per_page' => -1,
            'tag'            => $current_tag->slug,
        );
        $posts_query = new WP_Query($posts_args);
        
        $total_results = $portfolio_query->found_posts + $posts_query->found_posts;
        ?>
        
        <!-- Page Header -->
        <div class="archive-header" style="margin-bottom: 3rem;">
            <h1 class="archive-title">
                <?php _e('Tagged:', 'custom-theme'); ?> <?php echo esc_html($current_tag->name); ?>
            </h1>
            <p class="archive-count" style="color: #999999; margin-top: 0.5rem;">
                <?php echo $total_results; ?> 
                <?php echo $total_results === 1 ? __('result found', 'custom-theme') : __('results found', 'custom-theme'); ?>
            </p>
        </div>

        <!-- Portfolio Items -->
        <?php if ($portfolio_query->have_posts()) : ?>
            <div style="margin-bottom: 4rem;">
                <h2 style="font-size: 1.5rem; font-weight: 300; color: #cccccc; margin-bottom: 2rem; text-transform: uppercase; letter-spacing: 0.05em;">
                    <?php _e('Portfolio', 'custom-theme'); ?>
                </h2>
                <div class="projects-grid">
                    <?php while ($portfolio_query->have_posts()) : $portfolio_query->the_post(); 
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
                    <?php wp_reset_postdata(); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- News Posts -->
        <?php if ($posts_query->have_posts()) : ?>
            <div style="margin-bottom: 4rem;">
                <h2 style="font-size: 1.5rem; font-weight: 300; color: #cccccc; margin-bottom: 2rem; text-transform: uppercase; letter-spacing: 0.05em;">
                    <?php _e('News', 'custom-theme'); ?>
                </h2>
                <div class="projects-grid">
                    <?php while ($posts_query->have_posts()) : $posts_query->the_post(); ?>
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
                                <div class="project-year"><?php echo get_the_date('F j, Y'); ?></div>
                                <?php 
                                $tags = get_the_tags();
                                if ($tags && !is_wp_error($tags)) :
                                ?>
                                <div class="project-tags">
                                    <?php foreach ($tags as $tag) : ?>
                                        <span class="project-tag"><?php echo esc_html(strtoupper($tag->name)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </a>
                        </article>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- No Results -->
        <?php if ($total_results === 0) : ?>
            <div style="text-align: center; padding: 3rem 0;">
                <p style="color: #999999;"><?php _e('No results found for this tag.', 'custom-theme'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>

