<?php
/**
 * Dark-mode bootstrap and assets.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Apply the stored/system theme before the stylesheet paints, avoiding a
 * flash of light UI for dark-mode visitors.
 *
 * @return void
 */
function agrinexus_dark_mode_head() {
	?>
	<script>
		(function () {
			try {
				var key = 'agx-theme';
				var stored = window.localStorage.getItem(key);
				var theme = stored === 'dark' || stored === 'light'
					? stored
					: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
				document.documentElement.setAttribute('data-theme', theme);
			} catch (error) {
				document.documentElement.setAttribute('data-theme', 'light');
			}
		})();
	</script>
	<?php
}
add_action( 'wp_head', 'agrinexus_dark_mode_head', 1 );

/**
 * Load the dark-mode stylesheet and the small toggle controller.
 *
 * @return void
 */
function agrinexus_dark_mode_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	$css = $dir . '/assets/css/theme/dark-mode.css';

	wp_enqueue_style(
		'agrinexus-dark-mode',
		$uri . '/assets/css/theme/dark-mode.css',
		array( 'agrinexus-site-bento' ),
		file_exists( $css ) ? (string) filemtime( $css ) : agrinexus_version()
	);

	wp_enqueue_script(
		'agrinexus-dark-mode',
		$uri . '/assets/js/dark-mode.js',
		array(),
		agrinexus_version(),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'agrinexus_dark_mode_assets', 20 );
