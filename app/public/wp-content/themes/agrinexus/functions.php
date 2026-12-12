<?php
/**
 * Agrinexus theme bootstrap.
 *
 * This file does one thing: load the modules in /inc. Every real behaviour
 * lives in a module so this file stays readable as the theme grows.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme version, used to bust asset caches.
 *
 * Reads the Version header from style.css so there is exactly one place to
 * bump a release. Falls back to filemtime during development so CSS changes
 * show up without a hard refresh dance.
 *
 * @return string
 */
function agrinexus_version() {
	static $version = null;

	if ( null !== $version ) {
		return $version;
	}

	$theme = wp_get_theme( get_template() );
	$base  = $theme->get( 'Version' );

	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		$mtime = filemtime( get_template_directory() . '/style.css' );
		if ( $mtime ) {
			$base .= '.' . $mtime;
		}
	}

	$version = $base ? $base : '0.1.0';

	return $version;
}

/**
 * Load a theme module from /inc.
 *
 * @param string $name Module filename without the .php extension.
 * @return void
 */
function agrinexus_require( $name ) {
	$path = get_template_directory() . '/inc/' . $name . '.php';

	if ( is_readable( $path ) ) {
		require_once $path;
	}
}

/*
 * Module load order matters:
 * setup    -> theme supports, menus, image sizes (must run first)
 * enqueue  -> depends on agrinexus_version()
 * template-tags -> helpers used by templates
 * visual-assets -> supplied image mappings and page-section images
 * service-images -> service-card Media Library settings/render filter
 * home-visuals   -> front-page icon treatment
 * dark-mode      -> persisted light/dark theme and toggle
 * nav-walker    -> class used by wp_nav_menu args
 */
agrinexus_require( 'setup' );
agrinexus_require( 'enqueue' );
agrinexus_require( 'template-tags' );
agrinexus_require( 'visual-assets' );
agrinexus_require( 'service-images' );
agrinexus_require( 'home-visuals' );
agrinexus_require( 'dark-mode' );
agrinexus_require( 'seo' );
agrinexus_require( 'nav-walker' );
agrinexus_require( 'customizer' );
agrinexus_require( 'contact' );
agrinexus_require( 'block-patterns' );
agrinexus_require( 'home-projects' );
agrinexus_require( 'projects' );
agrinexus_require( 'knowledge-hub' );
