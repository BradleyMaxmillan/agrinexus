<?php
/**
 * Plugin Name:       Agrinexus Core
 * Description:       Site-specific content architecture for Agrinexus Resilience Limited: the Projects custom post type and its editable fields. Kept in a plugin so project records survive a theme change.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            Anthony Maxmillan
 * Author URI:        https://portfolio-kohl-iota-53.vercel.app/
 * Text Domain:       agrinexus-core
 * Domain Path:       /languages
 *
 * @package Agrinexus_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'AGX_CORE_VERSION', '1.0.0' );
define( 'AGX_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'AGX_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once AGX_CORE_PATH . 'includes/post-types.php';
require_once AGX_CORE_PATH . 'includes/project-meta.php';
require_once AGX_CORE_PATH . 'includes/forms.php';

/**
 * Register content types and flush rewrite rules on activation.
 *
 * @return void
 */
function agx_core_activate() {
	agx_core_register_post_types();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'agx_core_activate' );

/**
 * Flush rewrite rules on deactivation so project URLs stop resolving.
 *
 * @return void
 */
function agx_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'agx_core_deactivate' );
