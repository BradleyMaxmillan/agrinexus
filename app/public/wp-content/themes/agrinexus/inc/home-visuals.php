<?php
/**
 * Homepage visual enhancements.
 *
 * Adds the icon treatment used by the reference-led homepage design to the
 * existing Gutenberg focus cards. No card copy or links are changed.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prepend a brand icon to each homepage focus card.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function agrinexus_render_focus_icon( $block_content, $block ) {
	if ( is_admin() || ! is_front_page() || empty( $block['blockName'] ) || 'core/group' !== $block['blockName'] ) {
		return $block_content;
	}

	$classes = isset( $block['attrs']['className'] ) ? preg_split( '/\s+/', (string) $block['attrs']['className'] ) : array();

	if ( in_array( 'agx-focus-grid', $classes, true ) ) {
		$GLOBALS['agx_focus_icon_index'] = 0;
		return $block_content;
	}

	if ( ! in_array( 'agx-focus-tile', $classes, true ) ) {
		return $block_content;
	}

	$icons = array( 'globe-leaf', 'sprout', 'chart', 'tractor', 'people', 'map' );
	$index = isset( $GLOBALS['agx_focus_icon_index'] ) ? (int) $GLOBALS['agx_focus_icon_index'] : 0;
	$icon  = $icons[ $index % count( $icons ) ];
	$GLOBALS['agx_focus_icon_index'] = $index + 1;

	ob_start();
	agrinexus_icon( $icon, 26 );
	$svg = trim( (string) ob_get_clean() );

	if ( '' === $svg ) {
		return $block_content;
	}

	$image_url  = agrinexus_expertise_image( $index + 1 );
	$icon_html  = '<span class="agx-focus-tile__icon" aria-hidden="true">' . $svg . '</span>';
	$image_html = '';

	if ( $image_url ) {
		$image_html = '<figure class="agx-focus-tile__media">'
			. '<img src="' . esc_url( $image_url ) . '" alt="" loading="lazy" decoding="async" />'
			. '</figure>';
	}

	$open_end = strpos( $block_content, '>' );

	if ( false === $open_end ) {
		return $block_content;
	}

	// Keep image and icon inside the card so they do not become grid items.
	return substr( $block_content, 0, $open_end + 1 ) . $image_html . $icon_html . substr( $block_content, $open_end + 1 );
}
add_filter( 'render_block', 'agrinexus_render_focus_icon', 10, 2 );
