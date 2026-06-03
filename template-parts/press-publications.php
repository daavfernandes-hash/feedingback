<?php
/**
 * Upcoming and press strip – images only, between projects and footer (front page only).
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
<section class="press-publications-section" aria-label="<?php esc_attr_e( 'Upcoming and press', 'feedingback' ); ?>">
	<div class="press-publications-section-content press-publications-section-images-only">
		<div class="press-publications-inner">
			<div class="press-publications-header-row">
				<h3 class="press-publications-heading"><?php esc_html_e( 'Upcoming and press', 'feedingback' ); ?></h3>
				<div class="press-publications-arrows">
					<button type="button" class="press-arrow press-arrow-left" aria-label="<?php esc_attr_e( 'Previous', 'feedingback' ); ?>">
						<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M6.14645 9.85355L6.5 10.2071L7.20711 9.5L6.85355 9.14645L6.14645 9.85355ZM4.5 7.5L4.14645 7.14645L3.79289 7.5L4.14645 7.85355L4.5 7.5ZM6.85355 5.85355L7.20711 5.5L6.5 4.79289L6.14645 5.14645L6.85355 5.85355ZM6.85355 9.14645L4.85355 7.14645L4.14645 7.85355L6.14645 9.85355L6.85355 9.14645ZM4.85355 7.85355L6.85355 5.85355L6.14645 5.14645L4.14645 7.14645L4.85355 7.85355ZM4.5 8H11V7H4.5V8Z" fill="currentColor"/></svg>
					</button>
					<button type="button" class="press-arrow press-arrow-right" aria-label="<?php esc_attr_e( 'Next', 'feedingback' ); ?>">
						<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8.14645 9.14645L7.79289 9.5L8.5 10.2071L8.85355 9.85355L8.14645 9.14645ZM10.5 7.5L10.8536 7.85355L11.2071 7.5L10.8536 7.14645L10.5 7.5ZM8.85355 5.14645L8.5 4.79289L7.79289 5.5L8.14645 5.85355L8.85355 5.14645ZM8.85355 9.85355L10.8536 7.85355L10.1464 7.14645L8.14645 9.14645L8.85355 9.85355ZM10.8536 7.14645L8.85355 5.14645L8.14645 5.85355L10.1464 7.85355L10.8536 7.14645ZM10.5 7H4V8H10.5V7Z" fill="currentColor"/></svg>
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
