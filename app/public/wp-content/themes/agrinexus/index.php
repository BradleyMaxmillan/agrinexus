<?php
/**
 * Fallback template.
 *
 * WordPress uses this when no more specific template matches. It handles the
 * blog index, archives and search results in one place.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="agx-page-head">
	<div class="agx-container">
		<?php if ( is_home() && ! is_front_page() ) : ?>
			<h1><?php single_post_title(); ?></h1>
		<?php elseif ( is_search() ) : ?>
			<h1>
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Search results for "%s"', 'agrinexus' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
		<?php elseif ( is_archive() ) : ?>
			<h1><?php the_archive_title(); ?></h1>
			<?php the_archive_description( '<p>', '</p>' ); ?>
		<?php else : ?>
			<h1><?php esc_html_e( 'Knowledge Hub', 'agrinexus' ); ?></h1>
		<?php endif; ?>
	</div>
</div>

<section class="agx-section">
	<div class="agx-container">

		<?php
		get_template_part(
			'template-parts/loop',
			'grid',
			array(
				'empty' => __( 'Nothing found. Try a different search term.', 'agrinexus' ),
			)
		);
		?>

	</div>
</section>

<?php
get_footer();
