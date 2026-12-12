<?php
/**
 * Lightweight SEO output.
 *
 * WordPress already provides the document title, canonical URL and robots
 * handling. This module adds a page-specific description and social preview
 * metadata from the editable excerpt. No structured data is invented.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the best available description for the current request.
 *
 * @return string
 */
function agrinexus_seo_description() {
	$description = '';

	if ( is_singular() || is_front_page() ) {
		$id = (int) get_queried_object_id();

		if ( 13 === $id ) {
			$description = 'Meet Patrick Owino Okello, Founder and Director of Agrinexus Resilience Limited, with more than 15 years of experience in agricultural development and climate resilience.';
		} else {
			$description = (string) get_post_field( 'post_excerpt', $id );
		}
	} elseif ( is_category() ) {
		$description = term_description();
	}

	if ( ! $description ) {
		$description = (string) get_bloginfo( 'description' );
	}

	$description = trim( wp_strip_all_tags( $description ) );

	if ( function_exists( 'mb_substr' ) && mb_strlen( $description ) > 158 ) {
		$description = rtrim( mb_substr( $description, 0, 155 ) ) . '…';
	}

	return $description;
}

/**
 * Print description and social preview metadata.
 *
 * @return void
 */
function agrinexus_seo_meta() {
	$description = agrinexus_seo_description();

	if ( $description ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
	}

	if ( ! is_singular() && ! is_front_page() ) {
		return;
	}

	$id    = (int) get_queried_object_id();
	$title = is_front_page() ? get_bloginfo( 'name' ) : get_the_title( $id );
	$url   = is_front_page() ? home_url( '/' ) : get_permalink( $id );
	$type  = is_single() ? 'article' : 'website';

	printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:type" content="%s" />' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $url ) );

	if ( $description ) {
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $description ) );
		printf( '<meta name="twitter:description" content="%s" />' . "\n", esc_attr( $description ) );
	}

	printf( '<meta name="twitter:card" content="summary" />' . "\n" );
	printf( '<meta name="twitter:title" content="%s" />' . "\n", esc_attr( $title ) );

	if ( has_post_thumbnail( $id ) ) {
		$image = get_the_post_thumbnail_url( $id, 'agx-hero' );
		if ( $image ) {
			printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image ) );
		}
	}
}
add_action( 'wp_head', 'agrinexus_seo_meta', 2 );
