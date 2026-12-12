<?php
/**
 * Static page template.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<div class="agx-page-head">
		<div class="agx-container">
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<section class="agx-section">
		<div class="agx-container">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'agx-prose' ); ?>>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure>
						<?php the_post_thumbnail( 'agx-card-wide', array( 'loading' => 'eager' ) ); ?>
					</figure>
				<?php endif; ?>

				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<nav class="agx-pagination">',
						'after'  => '</nav>',
					)
				);
				?>

			</article>

		</div>
	</section>

	<?php
endwhile;

get_footer();
