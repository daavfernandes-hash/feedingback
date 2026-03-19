<?php
/**
 * Single Portfolio Template (Project Page)
 *
 * Uses theme helpers for data and logic; template focuses on markup.
 *
 * @package Feedingback
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id   = get_the_ID();
	$project   = feedingback_get_portfolio_project_data( $post_id );
	$adjacent  = feedingback_get_adjacent_portfolio_posts( $post_id );
	$filters   = feedingback_get_current_filters();
	$categories = feedingback_build_project_category_list(
		$project['type_slug'],
		$project['type_name'],
		$project['tags'],
		$filters['type'],
		$filters['year']
	);
	?>
	<main id="main" class="site-main single-project">
		<div class="container">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'project-post' ); ?>>
				<header class="project-header">
					<div class="project-title-row">
						<h1 class="project-title-large"><?php the_title(); ?></h1>
						<div class="project-navigation-icons">
							<?php if ( $adjacent['prev'] ) : ?>
								<a href="<?php echo esc_url( get_permalink( $adjacent['prev']->ID ) ); ?>" class="project-nav-icon project-nav-prev" aria-label="<?php esc_attr_e( 'Previous project', 'feedingback' ); ?>">
									<svg width="42" height="42" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M10 14L3 7.5L10 1" stroke="currentColor" stroke-linecap="square"/></svg>
								</a>
							<?php else : ?>
								<span class="project-nav-icon project-nav-prev" data-disabled="true" aria-label="<?php esc_attr_e( 'No previous project', 'feedingback' ); ?>">
									<svg width="42" height="42" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M10 14L3 7.5L10 1" stroke="currentColor" stroke-linecap="square"/></svg>
								</span>
							<?php endif; ?>
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="project-nav-icon project-nav-close" aria-label="<?php esc_attr_e( 'Close project', 'feedingback' ); ?>">
								<svg width="42" height="42" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.5 1.5L13.5 13.5M1.5 13.5L13.5 1.5" stroke="currentColor"/></svg>
							</a>
							<?php if ( $adjacent['next'] ) : ?>
								<a href="<?php echo esc_url( get_permalink( $adjacent['next']->ID ) ); ?>" class="project-nav-icon project-nav-next" aria-label="<?php esc_attr_e( 'Next project', 'feedingback' ); ?>">
									<svg width="42" height="42" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M5 14L12 7.5L5 1" stroke="currentColor" stroke-linecap="square"/></svg>
								</a>
							<?php else : ?>
								<span class="project-nav-icon project-nav-next" data-disabled="true" aria-label="<?php esc_attr_e( 'No next project', 'feedingback' ); ?>">
									<svg width="42" height="42" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M5 14L12 7.5L5 1" stroke="currentColor" stroke-linecap="square"/></svg>
								</span>
							<?php endif; ?>
						</div>
					</div>
					<?php if ( $project['year'] ) : ?>
						<div class="project-year-large"><?php echo esc_html( $project['year'] ); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $categories ) ) : ?>
						<div class="project-tags">
							<?php
							$last = count( $categories ) - 1;
							foreach ( $categories as $i => $cat ) {
								if ( $cat['is_link'] ) {
									echo '<a href="' . esc_url( $cat['link'] ) . '" class="project-tag project-tag-link" data-tag="' . esc_attr( $cat['slug'] ) . '" data-filter-type="type" data-filter-value="' . esc_attr( $cat['slug'] ) . '">' . esc_html( strtoupper( $cat['name'] ) ) . '</a>';
								} else {
									echo '<span class="project-tag" data-tag="' . esc_attr( strtolower( $cat['slug'] ) ) . '">' . esc_html( strtoupper( $cat['name'] ) ) . '</span>';
								}
								if ( $i < $last ) {
									echo '<span class="project-tag-separator"> • </span>';
								}
							}
							?>
						</div>
					<?php endif; ?>
				</header>
				<?php if ( get_the_content() ) : ?>
					<div class="project-description entry-content">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>
				<div class="project-main-image">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'full', array( 'class' => 'project-featured-image' ) );
					} else {
						echo '<div class="project-featured-image-placeholder"></div>';
					}
					?>
				</div>
				<?php
				set_query_var( 'args', array(
					'gallery_items' => $project['gallery_items'],
					'post_id'       => $post_id,
				) );
				get_template_part( 'template-parts/project-gallery' );
				?>
			</article>
		</div>
	</main>
	<?php
endwhile;

get_footer();
