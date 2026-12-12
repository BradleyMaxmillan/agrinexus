<?php
/**
 * Post card used in grids (Knowledge Hub, archives, search).
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'agx-card' ); ?>>

	<a class="agx-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php agrinexus_thumbnail( 'agx-card' ); ?>
	</a>

	<div class="agx-card__body">

		<?php if ( 'post' === get_post_type() ) : ?>
			<div class="agx-meta">
				<?php agrinexus_category_pill(); ?>
				<?php agrinexus_post_date(); ?>
			</div>
		<?php endif; ?>

		<h3 class="agx-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<p class="agx-card__excerpt">
			<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
		</p>

		<div class="agx-card__footer">
			<a class="agx-card__link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read more: %s', 'agrinexus' ), get_the_title() ) ); ?>">
				<?php esc_html_e( 'Read more', 'agrinexus' ); ?>
				<span class="agx-btn__arrow" aria-hidden="true">&rarr;</span>
			</a>
		</div>

	</div>
</article>
