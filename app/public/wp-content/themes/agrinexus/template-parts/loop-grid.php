<?php
/**
 * Shared post grid loop.
 *
 * index.php, archive.php and search.php each rendered the same grid, the same
 * pagination call and the same empty state. This is that markup in one place.
 *
 * Usage:
 *   get_template_part( 'template-parts/loop', 'grid', array( 'empty' => '...' ) );
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

$agx_args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'empty' => __( 'Nothing found.', 'agrinexus' ),
	)
);
?>

<?php if ( have_posts() ) : ?>

	<div class="agx-grid agx-grid--3">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/card', 'post' );
		endwhile;
		?>
	</div>

	<?php
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => esc_html__( 'Previous', 'agrinexus' ),
			'next_text' => esc_html__( 'Next', 'agrinexus' ),
			'class'     => 'agx-pagination',
		)
	);
	?>

<?php else : ?>

	<div class="agx-empty">
		<p><?php echo esc_html( $agx_args['empty'] ); ?></p>
		<?php get_search_form(); ?>
	</div>

<?php endif; ?>
