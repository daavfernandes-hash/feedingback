<?php
/**
 * Theme helper functions – business logic used by templates
 *
 * Keeps templates focused on markup; no heavy logic in template files.
 *
 * @package Feedingback
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get project data for a portfolio post (year, type, tags, gallery).
 *
 * @param int $post_id Portfolio post ID.
 * @return array Keys: year, type_slug, type_name, tags, gallery_items.
 */
function feedingback_get_portfolio_project_data( $post_id ) {
	$year   = get_post_meta( $post_id, '_year', true );
	$cat    = get_post_meta( $post_id, '_category', true );
	$tags   = get_the_terms( $post_id, 'portfolio_tag' );
	$terms  = get_the_terms( $post_id, 'portfolio_category' );
	$type_slug = '';
	$type_name = '';

	if ( $terms && ! is_wp_error( $terms ) ) {
		$first   = reset( $terms );
		$type_slug = $first->slug;
		$type_name = $first->name;
	} elseif ( $cat ) {
		$type_slug = sanitize_title( $cat );
		$type_name = $cat;
	}

	$gallery = get_post_meta( $post_id, '_gallery_items', true );
	if ( ! is_array( $gallery ) ) {
		$gallery = array();
	}

	return array(
		'year'           => $year,
		'type_slug'      => $type_slug,
		'type_name'      => $type_name,
		'tags'           => $tags && ! is_wp_error( $tags ) ? $tags : array(),
		'gallery_items'  => $gallery,
	);
}

/**
 * Get previous and next portfolio posts in the same order as the homepage.
 *
 * @param int $current_id Current portfolio post ID.
 * @return array Keys: 'prev' => WP_Post|null, 'next' => WP_Post|null.
 */
function feedingback_get_adjacent_portfolio_posts( $current_id ) {
	$order = get_theme_mod( 'portfolio_order', 'date_desc' );
	$args  = array(
		'post_type'      => 'portfolio',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'fields'         => 'ids',
	);
	switch ( $order ) {
		case 'date_asc':
			$args['orderby'] = 'date';
			$args['order']   = 'ASC';
			break;
		case 'title_asc':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		case 'title_desc':
			$args['orderby'] = 'title';
			$args['order']   = 'DESC';
			break;
		case 'menu_order':
			$args['orderby'] = 'menu_order';
			$args['order']   = 'ASC';
			break;
		case 'date_desc':
		default:
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
	}
	$query = new WP_Query( $args );
	$ids   = $query->posts;
	wp_reset_postdata();
	$idx = array_search( (int) $current_id, array_map( 'intval', $ids ), true );
	$prev = null;
	$next = null;
	if ( false !== $idx ) {
		if ( $idx > 0 ) {
			$prev = get_post( $ids[ $idx - 1 ] );
		}
		if ( $idx < count( $ids ) - 1 && $idx >= 0 ) {
			$next = get_post( $ids[ $idx + 1 ] );
		}
	}
	return array( 'prev' => $prev, 'next' => $next );
}

/**
 * Get current type/year filter values from request (sanitized).
 *
 * @return array Keys: 'type' => string[], 'year' => string[].
 */
function feedingback_get_current_filters() {
	$types = array();
	$years = array();
	if ( ! empty( $_GET['type'] ) ) {
		$types = is_array( $_GET['type'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_GET['type'] ) ) : array( sanitize_text_field( wp_unslash( $_GET['type'] ) ) );
	}
	if ( ! empty( $_GET['year'] ) ) {
		$years = is_array( $_GET['year'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_GET['year'] ) ) : array( sanitize_text_field( wp_unslash( $_GET['year'] ) ) );
	}
	return array( 'type' => $types, 'year' => $years );
}

/**
 * Build homepage filter URL with toggled type and preserved year filters.
 *
 * @param string   $type_slug Type slug.
 * @param string   $type_name Type display name.
 * @param string[] $current_types Current type slugs from request.
 * @param string[] $current_years Current year values from request.
 * @return string URL.
 */
function feedingback_build_type_filter_url( $type_slug, $type_name, $current_types, $current_years ) {
	$base = home_url( '/' );
	$new_types = $current_types;
	if ( in_array( $type_slug, $current_types, true ) ) {
		$new_types = array_diff( $current_types, array( $type_slug ) );
	} else {
		$new_types[] = $type_slug;
	}
	$params = array();
	foreach ( $current_years as $y ) {
		$params['year[]'][] = $y;
	}
	foreach ( array_values( $new_types ) as $t ) {
		$params['type[]'][] = $t;
	}
	$parts = array();
	foreach ( $params as $key => $values ) {
		foreach ( (array) $values as $v ) {
			$parts[] = rawurlencode( $key ) . '=' . rawurlencode( $v );
		}
	}
	return empty( $parts ) ? $base : $base . '?' . implode( '&', $parts );
}

/**
 * Build list of category/tag items for single project (type links + tags).
 *
 * @param string    $type_slug  First type slug (backward compat).
 * @param string    $type_name  First type name (backward compat).
 * @param WP_Term[] $tags       Portfolio tags.
 * @param string[]  $current_types Current type filter.
 * @param string[]  $current_years Current year filter.
 * @param array[]   $type_terms Optional. Array of array( 'slug', 'name' ) for all types.
 * @return array List of items: array( 'name', 'slug', 'link', 'is_link' ).
 */
function feedingback_build_project_category_list( $type_slug, $type_name, $tags, $current_types, $current_years, $type_terms = array() ) {
	$list = array();
	if ( ! empty( $type_terms ) ) {
		foreach ( $type_terms as $t ) {
			$list[] = array(
				'name'    => $t['name'],
				'slug'    => $t['slug'],
				'link'    => feedingback_build_type_filter_url( $t['slug'], $t['name'], $current_types, $current_years ),
				'is_link' => true,
			);
		}
	} elseif ( $type_name ) {
		$list[] = array(
			'name'    => $type_name,
			'slug'    => $type_slug,
			'link'    => feedingback_build_type_filter_url( $type_slug, $type_name, $current_types, $current_years ),
			'is_link' => true,
		);
	}
	foreach ( $tags as $tag ) {
		$list[] = array(
			'name'    => $tag->name,
			'slug'    => $tag->slug,
			'link'    => '',
			'is_link' => false,
		);
	}
	return $list;
}

/**
 * Get oEmbed iframe HTML for a video URL (YouTube/Vimeo).
 *
 * @param string $video_url Video URL.
 * @return string Empty string if not supported, else iframe HTML.
 */
function feedingback_get_video_embed_code( $video_url ) {
	if ( preg_match( '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_url, $m ) ) {
		return '<iframe src="https://www.youtube.com/embed/' . esc_attr( $m[1] ) . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
	}
	if ( preg_match( '/vimeo\.com\/(?:.*\/)?(\d+)/', $video_url, $m ) ) {
		return '<iframe src="https://player.vimeo.com/video/' . esc_attr( $m[1] ) . '" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>';
	}
	return '';
}

/**
 * Get thumbnail URL for a video (YouTube only; Vimeo returns empty).
 *
 * @param string $video_url Video URL.
 * @return string URL or empty.
 */
function feedingback_get_video_thumbnail_url( $video_url ) {
	if ( preg_match( '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_url, $m ) ) {
		return 'https://img.youtube.com/vi/' . $m[1] . '/maxresdefault.jpg';
	}
	return '';
}

/**
 * Press page button icons (outline, use currentColor for stroke/fill).
 */

/** CV icon (Artist CV, Professional CV) */
function feedingback_press_icon_cv() {
	return '<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4.5 7H4V8H4.5V7ZM10.5 8H11V7H10.5V8ZM8.5 10H8V11H8.5V10ZM10.5 11H11V10H10.5V11ZM4.5 4H4V5H4.5V4ZM6.5 5H7V4H6.5V5ZM10.5 0.5L10.8536 0.146447L10.7071 0H10.5V0.5ZM13.5 3.5H14V3.29289L13.8536 3.14645L13.5 3.5ZM4.5 8H10.5V7H4.5V8ZM8.5 11H10.5V10H8.5V11ZM4.5 5H6.5V4H4.5V5ZM12.5 14H2.5V15H12.5V14ZM2 13.5V1.5H1V13.5H2ZM2.5 1H10.5V0H2.5V1ZM13 3.5V13.5H14V3.5H13ZM10.1464 0.853553L13.1464 3.85355L13.8536 3.14645L10.8536 0.146447L10.1464 0.853553ZM2.5 14C2.22386 14 2 13.7761 2 13.5H1C1 14.3284 1.67157 15 2.5 15V14ZM12.5 15C13.3284 15 14 14.3284 14 13.5H13C13 13.7761 12.7761 14 12.5 14V15ZM2 1.5C2 1.22386 2.22386 1 2.5 1V0C1.67157 0 1 0.671574 1 1.5H2Z" fill="currentColor"/></svg>';
}

/** Instagram icon */
function feedingback_press_icon_instagram() {
	return '<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M11 3.5H12M4.5 0.5H10.5C12.7091 0.5 14.5 2.29086 14.5 4.5V10.5C14.5 12.7091 12.7091 14.5 10.5 14.5H4.5C2.29086 14.5 0.5 12.7091 0.5 10.5V4.5C0.5 2.29086 2.29086 0.5 4.5 0.5ZM7.5 10.5C5.84315 10.5 4.5 9.15685 4.5 7.5C4.5 5.84315 5.84315 4.5 7.5 4.5C9.15685 4.5 10.5 5.84315 10.5 7.5C10.5 9.15685 9.15685 10.5 7.5 10.5Z" stroke="currentColor"/></svg>';
}

/** Email icon */
function feedingback_press_icon_email() {
	return '<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M14.5 1.5L0.5 6.5L4.5 8.5L10.5 4.5L6.5 9.5L12.5 13.5L14.5 1.5Z" stroke="currentColor" stroke-linejoin="round"/></svg>';
}
