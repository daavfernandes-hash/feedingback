<?php
/**
 * SEO and AI/crawler optimisation
 *
 * - Canonical URLs, meta description, Open Graph, Twitter Card
 * - JSON-LD structured data (WebSite, CreativeWork) for search and AI
 *
 * @package Feedingback
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get canonical URL for current request (used by canonical tag and OG url).
 *
 * @return string|null URL or null if not determined.
 */
function feedingback_seo_canonical_url() {
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_home() ) {
		return get_permalink( get_option( 'page_for_posts' ) );
	}
	if ( is_category() ) {
		return get_category_link( get_queried_object_id() );
	}
	if ( is_tag() ) {
		return get_tag_link( get_queried_object_id() );
	}
	if ( is_tax() ) {
		$term = get_queried_object();
		if ( ! $term || ! isset( $term->term_id ) ) {
			return null;
		}
		$link = get_term_link( $term );
		return is_wp_error( $link ) ? null : $link;
	}
	if ( is_author() ) {
		return get_author_posts_url( get_queried_object_id() );
	}
	if ( is_post_type_archive() ) {
		return get_post_type_archive_link( get_post_type() );
	}
	return null;
}

/**
 * Output canonical link tag.
 */
function feedingback_seo_canonical() {
	$url = feedingback_seo_canonical_url();
	if ( $url ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
}

/**
 * Get meta title and description for current context (singular, front, archive).
 *
 * @return array{title: string, description: string, image_url: string}
 */
function feedingback_seo_meta_for_context() {
	global $post;
	$title       = '';
	$description = '';
	$image_url   = '';

	if ( is_singular() && isset( $post->ID ) ) {
		$seo_title       = get_post_meta( $post->ID, '_seo_title', true );
		$seo_description = get_post_meta( $post->ID, '_seo_description', true );
		$title           = ! empty( $seo_title ) ? $seo_title : get_the_title() . ' – ' . get_bloginfo( 'name' );
		if ( ! empty( $seo_description ) ) {
			$description = $seo_description;
		} else {
			$description = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 30 );
		}
		if ( has_post_thumbnail() ) {
			$image_url = get_the_post_thumbnail_url( $post->ID, 'large' );
		}
	} elseif ( is_front_page() || is_home() ) {
		$title       = get_bloginfo( 'name' );
		if ( get_bloginfo( 'description' ) ) {
			$title .= ' – ' . get_bloginfo( 'description' );
		}
		$description = get_bloginfo( 'description' ) ?: wp_strip_all_tags( get_bloginfo( 'name' ) . ' – ' . __( 'Portfolio and projects.', 'feedingback' ) );
	} elseif ( is_post_type_archive( 'portfolio' ) ) {
		$title       = get_bloginfo( 'name' ) . ' – ' . __( 'Portfolio', 'feedingback' );
		$description = get_bloginfo( 'description' ) ?: get_bloginfo( 'name' ) . ' – ' . __( 'Portfolio projects.', 'feedingback' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		$title = $term && isset( $term->name ) ? $term->name . ' – ' . get_bloginfo( 'name' ) : get_bloginfo( 'name' );
		$description = ( $term && isset( $term->description ) && $term->description ) ? wp_strip_all_tags( $term->description ) : $title;
	} else {
		$title       = wp_get_document_title();
		$description = get_bloginfo( 'description' ) ?: get_bloginfo( 'name' );
	}

	return array(
		'title'       => $title,
		'description' => $description,
		'image_url'   => $image_url,
	);
}

/**
 * Output meta description, Open Graph, and Twitter Card tags.
 */
function feedingback_seo_meta_tags() {
	$meta = feedingback_seo_meta_for_context();
	if ( empty( $meta['title'] ) ) {
		return;
	}
	$title       = $meta['title'];
	$description = $meta['description'];
	$image_url   = $meta['image_url'];
	$url = feedingback_seo_canonical_url();
	if ( ! $url ) {
		$url = home_url( '/' );
	}
	$type = ( is_singular() && get_post_type() !== 'page' ) ? 'article' : 'website';
	$locale = get_bloginfo( 'language' ) ?: 'en_US';

	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( $locale ) . '">' . "\n";
	if ( $image_url ) {
		echo '<meta property="og:image" content="' . esc_url( $image_url ) . '">' . "\n";
		echo '<meta property="og:image:alt" content="' . esc_attr( $title ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . ( $image_url ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	if ( $image_url ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image_url ) . '">' . "\n";
	}
}

/**
 * Output JSON-LD structured data for search engines and AI.
 */
function feedingback_seo_structured_data() {
	global $post;

	// WebSite schema (homepage and globally useful for sitelinks)
	$website = array(
		'@context' => 'https://schema.org',
		'@type'    => 'WebSite',
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
	);
	if ( get_bloginfo( 'description' ) ) {
		$website['description'] = get_bloginfo( 'description' );
	}
	echo '<script type="application/ld+json">' . "\n" . wp_json_encode( $website ) . "\n" . '</script>' . "\n";

	// Single portfolio: CreativeWork for rich results and AI understanding
	if ( is_singular( 'portfolio' ) && isset( $post->ID ) ) {
		$project  = feedingback_get_portfolio_project_data( $post->ID );
		$seo_desc = get_post_meta( $post->ID, '_seo_description', true );
		$desc     = ! empty( $seo_desc ) ? $seo_desc : wp_trim_words( wp_strip_all_tags( get_the_content() ), 40 );
		$item     = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'CreativeWork',
			'name'            => get_the_title(),
			'description'     => $desc,
			'url'             => get_permalink(),
			'dateCreated'     => $project['year'] ? $project['year'] . '-01-01' : get_the_date( 'c' ),
			'author'          => array(
				'@type' => 'Person',
				'name'  => get_bloginfo( 'name' ),
			),
		);
		if ( has_post_thumbnail() ) {
			$item['image'] = get_the_post_thumbnail_url( $post->ID, 'large' );
		}
		if ( ! empty( $project['type_name'] ) ) {
			$item['genre'] = $project['type_name'];
		}
		echo '<script type="application/ld+json">' . "\n" . wp_json_encode( $item ) . "\n" . '</script>' . "\n";
	}
}

/**
 * Hook SEO output into wp_head (run after title, before other scripts).
 */
function feedingback_seo_wp_head() {
	feedingback_seo_canonical();
	feedingback_seo_meta_tags();
	feedingback_seo_structured_data();
}
add_action( 'wp_head', 'feedingback_seo_wp_head', 1 );
