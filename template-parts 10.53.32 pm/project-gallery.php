<?php
/**
 * Template part for displaying project gallery (single portfolio)
 *
 * Expects $args['gallery_items'] (array of item with type, value, caption).
 *
 * @package Feedingback
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = get_query_var( 'args', array() );
$gallery_items = isset( $args['gallery_items'] ) && is_array( $args['gallery_items'] ) ? $args['gallery_items'] : array();
$gallery_post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
// Fallback: load from post meta when args empty or not passed
if ( empty( $gallery_items ) && $gallery_post_id ) {
	$gallery_items = get_post_meta( $gallery_post_id, '_gallery_items', true );
	$gallery_items = is_array( $gallery_items ) ? $gallery_items : array();
}
if ( empty( $gallery_items ) ) {
	return;
}
?>
<section class="project-gallery">
	<h2 class="gallery-heading"><?php esc_html_e( 'Gallery', 'feedingback' ); ?></h2>
	<div class="gallery-grid">
		<?php
		foreach ( $gallery_items as $index => $item ) {
			$item_type   = isset( $item['type'] ) ? $item['type'] : 'image';
			$item_value  = isset( $item['value'] ) ? $item['value'] : '';
			$item_caption = isset( $item['caption'] ) ? $item['caption'] : '';
			if ( empty( $item_value ) ) {
				continue;
			}
			?>
			<div class="gallery-item" data-type="<?php echo esc_attr( $item_type ); ?>" data-index="<?php echo esc_attr( $index ); ?>" data-caption="<?php echo esc_attr( $item_caption ); ?>">
				<?php
				if ( 'image' === $item_type ) {
					$image_id  = absint( $item_value );
					$image_url = wp_get_attachment_image_url( $image_id, 'large' );
					$thumb_url = wp_get_attachment_image_url( $image_id, 'medium' );
					if ( $image_url && $thumb_url ) {
						echo '<img src="' . esc_url( $thumb_url ) . '" alt="' . esc_attr( $item_caption ) . '" class="gallery-thumb">';
						echo '<div class="gallery-item-data" data-url="' . esc_url( $image_url ) . '"></div>';
					}
				} elseif ( 'video' === $item_type ) {
					$video_url  = esc_url( $item_value );
					$embed_code = feedingback_get_video_embed_code( $video_url );
					if ( $embed_code ) {
						$thumb_url = feedingback_get_video_thumbnail_url( $video_url );
						if ( $thumb_url ) {
							echo '<img src="' . esc_url( $thumb_url ) . '" alt="' . esc_attr( $item_caption ) . '" class="gallery-thumb">';
						} else {
							echo '<div class="gallery-video-placeholder"><i class="ti ti-play"></i></div>';
						}
						echo '<div class="gallery-item-data" data-embed="' . esc_attr( $embed_code ) . '"></div>';
					}
				} elseif ( 'embed' === $item_type ) {
					$embed_url  = esc_url( $item_value );
					$embed_code = '<iframe src="' . esc_url( $embed_url ) . '" frameborder="0" allowfullscreen></iframe>';
					echo '<div class="gallery-embed-placeholder"><i class="ti ti-external-link"></i></div>';
					echo '<div class="gallery-item-data" data-embed="' . esc_attr( $embed_code ) . '"></div>';
				}
				if ( $item_caption ) {
					echo '<div class="gallery-item-caption">' . esc_html( $item_caption ) . '</div>';
				}
				?>
			</div>
			<?php
		}
		?>
	</div>
</section>
