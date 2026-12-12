<?php
/**
 * Optional service-card images.
 *
 * The eight service cards are editable Gutenberg groups on the Our Services
 * page. Their text stays in Gutenberg; this module adds only optional Media
 * Library images, so an empty setting leaves the current card design unchanged.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the service-card slots used by the Customizer and the render filter.
 *
 * The order matches the eight `agx-services-index__item` groups in the page.
 *
 * @return array<int,string>
 */
function agrinexus_service_image_slots() {
	return array(
		1 => __( 'Technical Advisory & Project Support', 'agrinexus' ),
		2 => __( 'Research, Assessments & Market Intelligence', 'agrinexus' ),
		3 => __( 'Business Model & Enterprise Development', 'agrinexus' ),
		4 => __( 'Capacity Development, Training & Coaching', 'agrinexus' ),
		5 => __( 'Monitoring, Evaluation, Learning & Impact', 'agrinexus' ),
		6 => __( 'Project Design, Proposal Development & Technical Evaluation', 'agrinexus' ),
		7 => __( 'Organizational & Institutional Development', 'agrinexus' ),
		8 => __( 'Geomatics, GIS & Spatial Advisory', 'agrinexus' ),
	);
}

/**
 * Prepend an optional image to an Our Services overview card.
 *
 * The filter targets the existing Gutenberg group classes. It does not alter
 * the saved post content, so editors can keep moving or editing the cards.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function agrinexus_render_service_image( $block_content, $block ) {
	if ( is_admin() || ! is_page( 'our-services' ) || empty( $block['blockName'] ) || 'core/group' !== $block['blockName'] ) {
		return $block_content;
	}

	$classes = isset( $block['attrs']['className'] ) ? preg_split( '/\s+/', (string) $block['attrs']['className'] ) : array();

	if ( in_array( 'agx-services-index', $classes, true ) ) {
		$GLOBALS['agx_service_image_index'] = 0;
		return $block_content;
	}

	if ( ! in_array( 'agx-services-index__item', $classes, true ) ) {
		return $block_content;
	}

	$GLOBALS['agx_service_image_index'] = isset( $GLOBALS['agx_service_image_index'] ) ? (int) $GLOBALS['agx_service_image_index'] + 1 : 1;
	$image_id = (int) get_theme_mod( 'agrinexus_service_image_' . $GLOBALS['agx_service_image_index'], 0 );
	$image    = '';

	if ( $image_id ) {
		$image = wp_get_attachment_image(
			$image_id,
			'agx-card-wide',
			false,
			array(
				'class'    => 'agx-service-image__img',
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
	}

	if ( ! $image ) {
		$url = agrinexus_service_default_image( $GLOBALS['agx_service_image_index'] );

		if ( $url ) {
			$image = '<img src="' . esc_url( $url ) . '" class="agx-service-image__img" alt="" loading="lazy" decoding="async" />';
		}
	}

	if ( ! $image ) {
		return $block_content;
	}

	$figure   = '<figure class="agx-service-image">' . $image . '</figure>';
	$open_end = strpos( $block_content, '>' );

	if ( false === $open_end ) {
		return $block_content;
	}

	// Keep the image inside the card so it does not become a separate grid item.
	return substr( $block_content, 0, $open_end + 1 ) . $figure . substr( $block_content, $open_end + 1 );
}
add_filter( 'render_block', 'agrinexus_render_service_image', 10, 2 );
