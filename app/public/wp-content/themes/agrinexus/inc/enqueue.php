<?php
/**
 * Asset loading.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue front-end styles and scripts.
 *
 * @return void
 */
function agrinexus_enqueue_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	$ver = agrinexus_version();

	/*
	 * style.css carries the theme header and the design tokens. It must load
	 * first because every other stylesheet depends on those custom properties.
	 */
	$tokens_css = $dir . '/style.css';
	wp_enqueue_style(
		'agrinexus-tokens',
		get_stylesheet_uri(),
		array(),
		file_exists( $tokens_css ) ? (string) filemtime( $tokens_css ) : $ver
	);

	/*
	 * Base layer: reset, typography, layout primitives, utilities.
	 */
	wp_enqueue_style(
		'agrinexus-base',
		$uri . '/assets/css/core/base.css',
		array( 'agrinexus-tokens' ),
		$ver
	);

	/*
	 * Components: header, nav, buttons, cards, sections, footer.
	 */
	wp_enqueue_style(
		'agrinexus-components',
		$uri . '/assets/css/core/components.css',
		array( 'agrinexus-base' ),
		$ver
	);

	/*
	 * Page composition manifest. Each file loads only on the views that use it,
	 * so inner pages do not download homepage or service-page CSS.
	 *
	 * Add a page stylesheet here rather than duplicating another enqueue block.
	 */
	$page_styles = array(
		'home'            => array( 'file' => 'home.css', 'load' => is_front_page() ),
		'about'           => array( 'file' => 'about.css', 'load' => is_page( 'about' ) ),
		'what-we-do'      => array( 'file' => 'what-we-do.css', 'load' => is_page( 'what-we-do' ) ),
		'our-services'    => array( 'file' => 'our-services.css', 'load' => is_page( 'our-services' ) ),
		'farmer-network'  => array( 'file' => 'farmer-network.css', 'load' => is_page( 'farmer-network' ) ),
		'projects-impact' => array( 'file' => 'projects-impact.css', 'load' => is_page( 'projects-impact' ) || is_singular( 'agx_project' ) ),
		'knowledge-hub'   => array( 'file' => 'knowledge-hub.css', 'load' => is_page( 'knowledge-hub' ) || is_category() || is_singular( 'post' ) ),
		'founder'         => array( 'file' => 'founder.css', 'load' => is_page( 'founder' ) ),
		'contact'         => array( 'file' => 'contact.css', 'load' => is_page( 'contact' ) || is_page( 'our-services' ), 'mtime' => true ),
	);

	foreach ( $page_styles as $handle => $style ) {
		if ( empty( $style['load'] ) ) {
			continue;
		}

		$style_path = $dir . '/assets/css/pages/' . $style['file'];
		$style_ver  = ! empty( $style['mtime'] ) && file_exists( $style_path )
			? (string) filemtime( $style_path )
			: $ver;

		wp_enqueue_style(
			'agrinexus-' . $handle,
			$uri . '/assets/css/pages/' . $style['file'],
			array( 'agrinexus-components' ),
			$style_ver
		);
	}
	/*
	 * Theme visual layer: loaded last so it can compose the page-level files.
	 */
	$theme_css = $dir . '/assets/css/theme/theme.css';
	wp_enqueue_style(
		'agrinexus-theme',
		$uri . '/assets/css/theme/theme.css',
		array( 'agrinexus-components' ),
		file_exists( $theme_css ) ? (string) filemtime( $theme_css ) : $ver
	);

	/*
	 * Editorial Bento layer: long-form paragraph groups, at-a-glance metrics
	 * and the two live forms. Content remains untouched Gutenberg markup.
	 */
	$bento_css = $dir . '/assets/css/theme/editorial-bento.css';
	wp_enqueue_style(
		'agrinexus-editorial-bento',
		$uri . '/assets/css/theme/editorial-bento.css',
		array( 'agrinexus-theme' ),
		file_exists( $bento_css ) ? (string) filemtime( $bento_css ) : $ver
	);

	/*
	 * Site-wide green-led Bento identity: heading voice, card palette, rounded
	 * geometry, hover states and the quiet page-head circular accent.
	 */
	$site_bento_css = $dir . '/assets/css/theme/site-bento.css';
	wp_enqueue_style(
		'agrinexus-site-bento',
		$uri . '/assets/css/theme/site-bento.css',
		array( 'agrinexus-editorial-bento' ),
		file_exists( $site_bento_css ) ? (string) filemtime( $site_bento_css ) : $ver
	);

	/*
	 * Navigation script: mobile menu toggle, dropdown keyboard behaviour,
	 * sticky header state. Deferred so it never blocks first paint.
	 */
	wp_enqueue_script(
		'agrinexus-nav',
		$uri . '/assets/js/navigation.js',
		array(),
		$ver,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	/*
	 * Pass server-side values the script needs instead of hardcoding them in
	 * JS. wp_localize_script escapes correctly and keeps the breakpoint in one
	 * place (the CSS media query and this value must agree).
	 */
	wp_localize_script(
		'agrinexus-nav',
		'agrinexusNav',
		array(
			'mobileBreakpoint' => 1024,
			'labels'           => array(
				'openMenu'  => __( 'Open menu', 'agrinexus' ),
				'closeMenu' => __( 'Close menu', 'agrinexus' ),
				'expand'    => __( 'Expand submenu', 'agrinexus' ),
				'collapse'  => __( 'Collapse submenu', 'agrinexus' ),
			),
		)
	);

	/*
	 * Motion is progressive enhancement: ribbons, reveals, hero cue alignment
	 * and counters only. Filemtime busts caches whenever the interaction layer
	 * changes. It is separate from navigation so a failure cannot block the menu.
	 */
	$motion_js = $dir . '/assets/js/motion.js';
	wp_enqueue_script(
		'agrinexus-motion',
		$uri . '/assets/js/motion.js',
		array(),
		file_exists( $motion_js ) ? (string) filemtime( $motion_js ) : $ver,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	/*
	 * Comment reply script was removed with the comments system. The brief does
	 * not ask for comments on Knowledge Hub articles, and an unmoderated comment
	 * form on a corporate site is a spam liability the client did not request.
	 */
}
add_action( 'wp_enqueue_scripts', 'agrinexus_enqueue_assets' );

/**
 * Remove Contact Form 7 assets from pages without a form.
 *
 * CF7 enqueues its stylesheet and scripts site-wide. They are only needed on
 * Contact and Our Services, which contain the two live forms.
 *
 * @return void
 */
function agrinexus_dequeue_form_assets() {
	if ( is_page( 'contact' ) || is_page( 'our-services' ) ) {
		return;
	}

	wp_dequeue_style( 'contact-form-7' );
	wp_dequeue_script( 'contact-form-7' );
	wp_dequeue_script( 'swv' );
}
add_action( 'wp_enqueue_scripts', 'agrinexus_dequeue_form_assets', 20 );

/**
 * Exclude form pages from full-page caching.
 *
 * The forms carry a short-lived CSRF nonce; a cached copy would eventually
 * serve an expired token. Page-cache plugins and CDNs should not cache the
 * Contact or Our Services pages.
 *
 * @return void
 */
function agrinexus_form_pages_nocache() {
	if ( ! is_page( 'contact' ) && ! is_page( 'our-services' ) ) {
		return;
	}

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}

	nocache_headers();
}
add_action( 'template_redirect', 'agrinexus_form_pages_nocache' );

/**
 * Preconnect and preload the hero image on the front page.
 *
 * The hero is the largest contentful paint element, so fetching it early
 * measurably improves perceived load time.
 *
 * @return void
 */
function agrinexus_preload_hero() {
	if ( ! is_front_page() ) {
		return;
	}

	$hero_id = get_theme_mod( 'agrinexus_hero_image_id' );

	if ( ! $hero_id ) {
		return;
	}

	$src = wp_get_attachment_image_src( $hero_id, 'agx-hero' );

	if ( ! $src ) {
		return;
	}

	printf(
		'<link rel="preload" as="image" href="%s" fetchpriority="high" />' . "\n",
		esc_url( $src[0] )
	);
}
add_action( 'wp_head', 'agrinexus_preload_hero', 1 );
