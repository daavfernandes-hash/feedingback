<?php
/**
 * Template Name: Press
 * Template for Press and publications – same position/layout as project template, with Email / CV / Instagram buttons.
 *
 * @package Feedingback
 */

get_header();

while ( have_posts() ) :
	the_post();
	$press_email         = get_theme_mod( 'press_email', get_option( 'admin_email' ) );
	$press_artist_cv_url = get_theme_mod( 'press_artist_cv_url', '' );
	$press_prof_cv_url   = get_theme_mod( 'press_prof_cv_url', '' );
	$press_instagram_url = get_theme_mod( 'press_instagram_url', '' );
	?>
	<main id="main" class="site-main single-project press-page">
		<div class="container">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'project-post' ); ?>>
				<header class="project-header">
					<div class="project-title-row">
						<h1 class="project-title-large"><?php the_title(); ?></h1>
						<div class="project-navigation-icons">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="project-nav-icon project-nav-close" aria-label="<?php esc_attr_e( 'Close', 'feedingback' ); ?>">
								<svg width="42" height="42" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.5 1.5L13.5 13.5M1.5 13.5L13.5 1.5" stroke="currentColor"/></svg>
							</a>
						</div>
					</div>
				</header>

				<div class="press-buttons">
					<a href="<?php echo esc_url( 'mailto:' . $press_email ); ?>" class="press-button press-button-email">
						<span class="press-button-icon"><?php echo feedingback_press_icon_email(); ?></span>
						<span class="press-button-label"><?php esc_html_e( 'Email', 'feedingback' ); ?></span>
					</a>
					<a href="<?php echo esc_url( $press_artist_cv_url ?: '#' ); ?>" class="press-button press-button-cv" <?php echo $press_artist_cv_url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<span class="press-button-icon"><?php echo feedingback_press_icon_cv(); ?></span>
						<span class="press-button-label"><?php esc_html_e( 'Artist CV', 'feedingback' ); ?></span>
					</a>
					<a href="<?php echo esc_url( $press_prof_cv_url ?: '#' ); ?>" class="press-button press-button-cv" <?php echo $press_prof_cv_url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<span class="press-button-icon"><?php echo feedingback_press_icon_cv(); ?></span>
						<span class="press-button-label"><?php esc_html_e( 'Professional CV', 'feedingback' ); ?></span>
					</a>
					<a href="<?php echo esc_url( $press_instagram_url ?: '#' ); ?>" class="press-button press-button-instagram" <?php echo $press_instagram_url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<span class="press-button-icon"><?php echo feedingback_press_icon_instagram(); ?></span>
						<span class="press-button-label"><?php esc_html_e( 'Instagram', 'feedingback' ); ?></span>
					</a>
				</div>

				<?php if ( ! post_password_required() && get_the_content() ) : ?>
					<div class="press-content entry-content">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>
			</article>
		</div>
	</main>
	<?php
endwhile;

get_footer();
