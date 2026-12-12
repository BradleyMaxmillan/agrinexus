<?php
/**
 * Visual asset mappings for the reference-led redesign.
 *
 * Images are supplied in assets/img. Mappings are code-level defaults; they do
 * not modify page content or the Media Library. Featured images and Customizer
 * image settings continue to take precedence where they exist.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the public URL for a supplied theme image.
 *
 * @param string $file Filename inside assets/img.
 * @return string
 */
function agrinexus_visual_url( $file ) {
	$path = get_theme_file_path( 'assets/img/' . $file );

	return file_exists( $path ) ? get_theme_file_uri( 'assets/img/' . $file ) : '';
}

/**
 * Render one supplied image.
 *
 * @param string $file  Filename inside assets/img.
 * @param string $class CSS class.
 * @param string $alt   Alternative text; empty for decorative images.
 * @return string
 */
function agrinexus_visual_image( $file, $class = '', $alt = '' ) {
	$url = agrinexus_visual_url( $file );

	if ( ! $url ) {
		return '';
	}

	return sprintf(
		'<img src="%1$s" class="%2$s" alt="%3$s" loading="lazy" decoding="async" />',
		esc_url( $url ),
		esc_attr( $class ),
		esc_attr( $alt )
	);
}

/**
 * Return the page hero image: Page Featured Image first, supplied fallback
 * second. Editors can replace it from the page sidebar without touching CSS.
 *
 * @param int $page_id Page ID.
 * @return string
 */
function agrinexus_page_hero_image_url( $page_id ) {
	$featured = get_the_post_thumbnail_url( $page_id, 'full' );

	if ( $featured ) {
		return $featured;
	}

	$map = array(
		7  => 'founder_eduacating_famers_close_to_machinery_2.jpg',
		8  => 'maize-and-banana-field-in-the-countryside.webp',
		9  => 'close-up-african-farmer-hand-planting-seed-soil-sprout-grows-dirt-sun-shines-creating-shadows-sustainable-urban-385619732.webp',
		10 => 'farmers_prepairing_surgarcane.jpg',
		11 => 'image-of-wheat-field-with-blue-sky-wheat-field-under-the-sunlight-generative-ai-free-photo.webp',
		12 => 'founder_educating_farmers_on_soil_2.jpg',
		14 => 'woman-holding-fresh-rice-plants-farm-in-africa.webp',
	);

	return isset( $map[ $page_id ] ) ? agrinexus_visual_url( $map[ $page_id ] ) : '';
}

/**
 * Add the page's hero image as a CSS variable after the theme stylesheet.
 *
 * @return void
 */
function agrinexus_page_hero_css() {
	if ( ! is_page() ) {
		return;
	}

	$page_id = (int) get_queried_object_id();
	$url     = agrinexus_page_hero_image_url( $page_id );

	if ( $url ) {
		wp_add_inline_style(
			'agrinexus-theme',
			sprintf( 'body.page-id-%1$d{--agx-page-hero:url("%2$s");}', $page_id, esc_url( $url ) )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'agrinexus_page_hero_css', 20 );

/**
 * Return a section image: Media Library setting first, supplied fallback second.
 *
 * @param string $setting  Theme mod key.
 * @param string $fallback Filename inside assets/img.
 * @return string
 */
function agrinexus_section_image_url( $setting, $fallback ) {
	$image_id = (int) get_theme_mod( $setting, 0 );

	if ( $image_id ) {
		$url = wp_get_attachment_image_url( $image_id, 'full' );

		if ( $url ) {
			return $url;
		}
	}

	return agrinexus_visual_url( $fallback );
}

/**
 * Add selected section images as CSS variables for the photographic panels.
 *
 * @return void
 */
function agrinexus_section_image_css() {
	$css = '';

	if ( is_front_page() ) {
		$network = agrinexus_section_image_url( 'agrinexus_section_home_network', 'founder_holding_maize_plant_educating_mass_people.jpg' );
		$cta     = agrinexus_section_image_url( 'agrinexus_section_home_cta', 'grow-plants-for-a-better-tomorrow.webp' );

		if ( $network ) {
			$css .= sprintf( 'body{--agx-network-image:url("%s");}', esc_url( $network ) );
		}

		if ( $cta ) {
			$css .= sprintf( 'body{--agx-home-cta-image:url("%s");}', esc_url( $cta ) );
		}
	}

	if ( is_page( 'farmer-network' ) ) {
		$cta = agrinexus_section_image_url( 'agrinexus_section_farmer_cta', 'founder_famers_engagment_2.jpg' );

		if ( $cta ) {
			$css .= sprintf( 'body{--agx-farmer-cta-image:url("%s");}', esc_url( $cta ) );
		}
	}

	if ( $css ) {
		wp_add_inline_style( 'agrinexus-theme', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'agrinexus_section_image_css', 20 );

/**
 * Default illustrative image for a project card.
 *
 * @param int $project_id Project ID.
 * @return string
 */
function agrinexus_project_default_image( $project_id ) {
	$slug = (string) get_post_field( 'post_name', $project_id );

	$map = array(
		'machinery-ring-kenya-rwanda'             => 'founder_mechinery_workshop_with_farmers.jpg',
		'giz-ndume-sustainable-mechanization'     => 'founder_eduacating_famers_close_to_machinery.jpg',
		'eu-streaming-innovation-programme'        => 'founder_educating_farmers_on_soil_and_grass.jpg',
		'ggaif-climate-smart-agriculture-cohort'  => 'maize-and-banana-field-in-the-countryside.webp',
		'streaming-digital-curriculum-validation' => 'founder_educating_farmers_on_soil.jpg',
		'ilo-accel-africa'                        => 'farmers_prepairing_surgarcane.jpg',
		'giz-agrijobs-for-youth'                  => 'founder_holding_maize_plant_educating_mass_people.jpg',
		'stihl-east-africa-market-expansion'      => 'corn-cob-with-green-leaves-growth-in-agriculture-field-outdoor.webp',
		'ministry-of-agriculture-kenya'           => 'image-of-wheat-field-with-blue-sky-wheat-field-under-the-sunlight-generative-ai-free-photo.webp',
	);

	return isset( $map[ $slug ] ) ? agrinexus_visual_url( $map[ $slug ] ) : '';
}

/**
 * Default image for a Knowledge Hub category.
 *
 * @param string $slug Category slug.
 * @return string
 */
function agrinexus_knowledge_category_image( $slug ) {
	$map = array(
		'farmer-guides'                        => 'close-up-african-farmer-hand-planting-seed-soil-sprout-grows-dirt-sun-shines-creating-shadows-sustainable-urban-385619732.webp',
		'soil-health-regenerative-agriculture' => 'founder_educating_farmers_on_soil.jpg',
		'markets-agribusiness'                 => 'corn-cob-with-green-leaves-growth-in-agriculture-field-outdoor.webp',
		'sustainable-mechanization'            => 'founder_educating_farmers_on_using_tractors_heavy_machinery.jpg',
		'gis-spatial-agriculture'              => 'maize-and-banana-field-in-the-countryside.webp',
		'research-publications'                => 'image-of-wheat-field-with-blue-sky-wheat-field-under-the-sunlight-generative-ai-free-photo.webp',
		'training-resources'                   => 'founder_educating_farmers_on_soil_2.jpg',
		'agrinexus-insights'                   => 'woman-holding-fresh-rice-plants-farm-in-africa.webp',
	);

	return isset( $map[ $slug ] )
		? agrinexus_section_image_url( 'agrinexus_knowledge_image_' . $slug, $map[ $slug ] )
		: '';
}

/**
 * Default image for a service card slot.
 *
 * @param int $slot 1-based service slot.
 * @return string
 */
function agrinexus_service_default_image( $slot ) {
	$map = array(
		1 => 'founder_eduacating_famers_close_to_machinery_2.jpg',
		2 => 'close-up-agriculture-scenery-field-wheat-field-farming-background_179935-62846.webp',
		3 => 'corn-cob-with-green-leaves-growth-in-agriculture-field-outdoor.webp',
		4 => 'founder_educating_farmers_on_soil_2.jpg',
		5 => 'founder_educating_farmers_on_soil.jpg',
		6 => 'founder_mechinery_workshop_with_farmers.jpg',
		7 => 'founder_educating_farmers_on_soil_and_grass.jpg',
		8 => 'maize-and-banana-field-in-the-countryside.webp',
	);

	return isset( $map[ $slot ] ) ? agrinexus_visual_url( $map[ $slot ] ) : '';
}

/**
 * Default image for one of the six What We Do expertise blocks.
 *
 * @param int $index 1-based block index.
 * @return string
 */
function agrinexus_expertise_image( $index ) {
	$map = array(
		1 => 'close-up-agriculture-scenery-field-wheat-field-farming-background_179935-62846.webp',
		2 => 'founder_educating_farmers_on_soil.jpg',
		3 => 'corn-cob-with-green-leaves-growth-in-agriculture-field-outdoor.webp',
		4 => 'founder_educating_farmers_on_using_tractors_heavy_machinery.jpg',
		5 => 'founder_educating_farmers_on_soil_and_grass.jpg',
		6 => 'maize-and-banana-field-in-the-countryside.webp',
	);

	return isset( $map[ $index ] )
		? agrinexus_section_image_url( 'agrinexus_expertise_image_' . $index, $map[ $index ] )
		: '';
}

/**
 * Insert a photo into each What We Do expertise introduction.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function agrinexus_render_expertise_image( $content, $block ) {
	if ( is_admin() || ! is_page( 'what-we-do' ) || empty( $block['blockName'] ) || 'core/group' !== $block['blockName'] ) {
		return $content;
	}

	$classes = isset( $block['attrs']['className'] ) ? preg_split( '/\s+/', (string) $block['attrs']['className'] ) : array();

	if ( ! in_array( 'agx-expertise__intro', $classes, true ) ) {
		return $content;
	}

	$GLOBALS['agx_expertise_image_index'] = isset( $GLOBALS['agx_expertise_image_index'] ) ? (int) $GLOBALS['agx_expertise_image_index'] + 1 : 1;
	$url = agrinexus_expertise_image( $GLOBALS['agx_expertise_image_index'] );

	if ( ! $url ) {
		return $content;
	}

	$figure    = '<figure class="agx-expertise__image"><img src="' . esc_url( $url ) . '" alt="" loading="lazy" decoding="async" /></figure>';
	$close_pos = strrpos( $content, '</div>' );

	if ( false === $close_pos ) {
		return $content;
	}

	return substr( $content, 0, $close_pos ) . $figure . substr( $content, $close_pos );
}
add_filter( 'render_block', 'agrinexus_render_expertise_image', 10, 2 );

/**
 * Add a story photograph to the About page's Story section.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function agrinexus_render_about_story_image( $content, $block ) {
	if ( is_admin() || ! is_page( 'about' ) || empty( $block['blockName'] ) || 'core/group' !== $block['blockName'] ) {
		return $content;
	}

	$classes = isset( $block['attrs']['className'] ) ? preg_split( '/\s+/', (string) $block['attrs']['className'] ) : array();

	if ( ! in_array( 'agx-about-story', $classes, true ) ) {
		return $content;
	}

	$url = agrinexus_section_image_url( 'agrinexus_section_about_story', 'founder_educating_farmers_on_soil_and_grass.jpg' );

	return $url ? '<figure class="agx-about-story-image"><img src="' . esc_url( $url ) . '" alt="" loading="lazy" decoding="async" /></figure>' . $content : $content;
}
add_filter( 'render_block', 'agrinexus_render_about_story_image', 10, 2 );

/**
 * Wrap founder content sections in Bento cards without changing their HTML
 * content. The CTA group is kept outside the card grid.
 *
 * @param string $content Rendered page content.
 * @return string
 */
function agrinexus_founder_bento_sections( $content ) {
	if ( is_admin() || ! is_page( 'founder' ) ) {
		return $content;
	}

	$cta_marker = '<div class="wp-block-group agx-founder-cta"';
	$cta_pos    = strpos( $content, $cta_marker );
	$cta        = '';

	if ( false !== $cta_pos ) {
		$cta     = substr( $content, $cta_pos );
		$content = substr( $content, 0, $cta_pos );
	}

	$parts = preg_split( '/(?=<h2\b)/i', $content );
	$cards = '';

	foreach ( $parts as $part ) {
		if ( '' === trim( $part ) ) {
			continue;
		}

		if ( preg_match( '/^\s*<h2\b/i', $part ) ) {
			$cards .= '<section class="agx-founder-bento__card">' . $part . '</section>';
		} else {
			$cards .= $part;
		}
	}

	return '<div class="agx-founder-bento">' . $cards . '</div>' . $cta;
}
add_filter( 'the_content', 'agrinexus_founder_bento_sections', 20 );
