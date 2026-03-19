<?php
/**
 * Press cards strip – images only, between projects and footer (front page only).
 * 1px grey line between images, 25px padding each side, each image max 200px high, width variable.
 *
 * @package Feedingback
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_front_page() ) {
	return;
}

$items = json_decode( get_theme_mod( 'press_publications_items', '[]' ), true );
if ( ! is_array( $items ) || empty( $items ) ) {
	return;
}

// Only include items that have an image
$items_with_images = array_filter( $items, function ( $item ) {
	return ! empty( $item['image_id'] );
} );
if ( empty( $items_with_images ) ) {
	return;
}
?>
<section class="press-publications-section" aria-label="<?php esc_attr_e( 'Press and publications', 'feedingback' ); ?>">
	<div class="press-publications-section-content press-publications-section-images-only">
		<div class="press-publications-inner">
			<div class="press-publications-header-row">
				<h3 class="press-publications-heading"><?php esc_html_e( 'Press and publications', 'feedingback' ); ?></h3>
				<div class="press-publications-arrows">
					<button type="button" class="press-arrow press-arrow-left" aria-label="<?php esc_attr_e( 'Previous', 'feedingback' ); ?>">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>
					</button>
					<button type="button" class="press-arrow press-arrow-right" aria-label="<?php esc_attr_e( 'Next', 'feedingback' ); ?>">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>
					</button>
				</div>
			</div>
			<div class="press-publications-scroll-wrap" id="press-publications-scroll">
				<div class="press-publications-track">
				<?php foreach ( $items_with_images as $item ) :
					$image_id = (int) $item['image_id'];
					$url     = ! empty( $item['url'] ) ? esc_url( $item['url'] ) : '';
					$img     = wp_get_attachment_image( $image_id, 'press-card', false, array( 'class' => 'press-card-img' ) );
					if ( ! $img ) {
						continue;
					}
					$tag = $url ? 'a' : 'div';
					$attr = $url ? ' href="' . $url . '" target="_blank" rel="noopener noreferrer"' : '';
				?>
				<<?php echo $tag; ?> class="press-publication-slide press-publication-card-entry"<?php echo $attr; ?>>
					<span class="press-publication-card-entry-image">
						<?php echo $img; ?>
					</span>
				</<?php echo $tag; ?>>
				<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
<script>
(function() {
	var wrap = document.getElementById('press-publications-scroll');
	if (!wrap) return;
	var section = wrap.closest('.press-publications-section');
	var step = 320;
	section?.querySelector('.press-arrow-left')?.addEventListener('click', function() {
		wrap.scrollBy({ left: -step, behavior: 'smooth' });
	});
	section?.querySelector('.press-arrow-right')?.addEventListener('click', function() {
		wrap.scrollBy({ left: step, behavior: 'smooth' });
	});
})();
</script>
