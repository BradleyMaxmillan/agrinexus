<?php
/**
 * Theme setup: supports, menus, image sizes, content widths.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 *
 * Runs on after_setup_theme so it fires before any template renders.
 *
 * @return void
 */
function agrinexus_setup() {
	/*
	 * Let WordPress manage the document <title>. Without this the theme would
	 * have to print its own <title> tag in header.php, which breaks SEO plugins.
	 */
	add_theme_support( 'title-tag' );

	/*
	 * Featured images. Required for Knowledge Hub cards, project cards and the
	 * homepage insight teaser.
	 */
	add_theme_support( 'post-thumbnails' );

	/*
	 * Page excerpts give each destination a short editable summary that the
	 * page template and search results can use without opening the editor.
	 * Pages do not support excerpts by default.
	 */
	add_post_type_support( 'page', 'excerpt' );

	/*
	 * Output valid HTML5 markup for core-generated elements: search forms,
	 * comment forms, galleries, captions. Prevents invalid <div> wrappers
	 * inside <figure>.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	/*
	 * Custom logo. The client's logo is horizontal, so constrain the height
	 * rather than the width — a wide logo must not stretch the header.
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 56,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	/*
	 * Automatic feed links for posts and comments.
	 */
	add_theme_support( 'automatic-feed-links' );

	/*
	 * Selective refresh for widgets keeps the customizer from reloading the
	 * whole preview on every widget change.
	 */
	add_theme_support( 'customize-selective-refresh-widgets' );

	/*
	 * Block editor: load our stylesheet inside the editor canvas so the
	 * editing experience matches the front end. add_editor_style() takes a
	 * path relative to the theme root.
	 */
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	/*
	 * Wide and full-width block alignments. The theme's container is 76rem,
	 * so wide blocks get a wider measure without breaking the grid.
	 */
	add_theme_support( 'align-wide' );

	/*
	 * Responsive embeds (YouTube, Vimeo) get intrinsic aspect ratios instead
	 * of fixed pixel dimensions.
	 */
	add_theme_support( 'responsive-embeds' );

	/*
	 * Navigation menus. Three locations:
	 * - primary : the main header menu
	 * - footer_quick : footer "Quick Links" column
	 * - footer_expertise : footer "Our Expertise" column
	 *
	 * The footer columns are separate menus because they hold different link
	 * sets and the client will want to edit them independently.
	 */
	register_nav_menus(
		array(
			'primary'          => __( 'Primary Menu', 'agrinexus' ),
			'footer_quick'     => __( 'Footer — Quick Links', 'agrinexus' ),
			'footer_expertise' => __( 'Footer — Our Expertise', 'agrinexus' ),
			'footer_legal'     => __( 'Footer — Legal', 'agrinexus' ),
		)
	);

	/*
	 * Image sizes tuned to the actual layout, so WordPress does not serve a
	 * 1500px file into a 380px card.
	 *
	 * hero      : full-bleed homepage hero background
	 * card      : Knowledge Hub / project card thumbnails (3-up grid)
	 * card-wide : 2-up editorial cards and the homepage insight teaser
	 */
	add_image_size( 'agx-hero', 1920, 1080, true );
	add_image_size( 'agx-card', 720, 450, true );
	add_image_size( 'agx-card-wide', 1080, 675, true );
	add_image_size( 'agx-portrait', 800, 1000, true );

	/*
	 * Translation readiness. Language files live in /languages.
	 */
	load_theme_textdomain( 'agrinexus', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'agrinexus_setup' );

/**
 * Set the content width used by oEmbeds and wide images.
 *
 * @return void
 */
function agrinexus_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'agrinexus_content_width', 1216 );
}
add_action( 'after_setup_theme', 'agrinexus_content_width', 0 );

/**
 * Add a body class describing the current section.
 *
 * Useful for scoping CSS per template without repeating selectors.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function agrinexus_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'agx-is-front';
	}

	if ( is_singular() ) {
		$classes[] = 'agx-is-singular';
	}

	return $classes;
}
add_filter( 'body_class', 'agrinexus_body_classes' );

/**
 * Remove the WordPress version from the head and from asset URLs.
 *
 * Minor hardening: an exact version number tells an attacker which known
 * vulnerabilities to try first.
 *
 * @return void
 */
function agrinexus_remove_version_fingerprint() {
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'agrinexus_remove_version_fingerprint' );

/**
 * Strip the ?ver= query string WordPress appends to core assets.
 *
 * The theme's own assets are versioned explicitly in inc/enqueue.php, so the
 * core query strings only hurt cache hit rates on CDN and cPanel setups.
 *
 * @param string $src Asset URL.
 * @return string
 */
function agrinexus_remove_core_asset_version( $src ) {
	if ( str_contains( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
		$src = remove_query_arg( 'ver', $src );
	}

	return $src;
}
add_filter( 'style_loader_src', 'agrinexus_remove_core_asset_version', 9999 );
add_filter( 'script_loader_src', 'agrinexus_remove_core_asset_version', 9999 );
