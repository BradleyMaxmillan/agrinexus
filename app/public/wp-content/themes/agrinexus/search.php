<?php
/**
 * Search results template.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="agx-page-head">
	<div class="agx-container">
		<h1>
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Search results for "%s"', 'agrinexus' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<p>
			<?php
			printf(
				/* translators: %d: number of results. */
				esc_html( _n( '%d result found.', '%d results found.', (int) $GLOBALS['wp_query']->found_posts, 'agrinexus' ) ),
				(int) $GLOBALS['wp_query']->found_posts
			);
			?>
		</p>
	</div>
</div>

<section class="agx-section">
	<div class="agx-container">

		<?php
		get_template_part(
			'template-parts/loop',
			'grid',
			array(
				'empty' => __( 'Nothing matched that search. Try a broader term.', 'agrinexus' ),
			)
		);
		?>

	</div>
</section>

<?php
get_footer();
