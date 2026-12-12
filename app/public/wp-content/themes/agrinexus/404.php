<?php
/**
 * 404 template.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="agx-section">
	<div class="agx-container agx-container--narrow agx-text-center">

		<?php agrinexus_eyebrow( __( 'Error 404', 'agrinexus' ) ); ?>

		<h1><?php esc_html_e( 'This page could not be found', 'agrinexus' ); ?></h1>

		<p class="agx-text-muted">
			<?php esc_html_e( 'The page may have moved, or the address may be incorrect. Try the links below, or search the Knowledge Hub.', 'agrinexus' ); ?>
		</p>

		<div class="agx-my-6">
			<?php get_search_form(); ?>
		</div>

		<div class="agx-hero__actions agx-justify-center">
			<a class="agx-btn agx-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to Home', 'agrinexus' ); ?>
			</a>
			<?php agrinexus_button( agrinexus_cta_primary(), 'secondary' ); ?>
		</div>

	</div>
</section>

<?php
get_footer();
