<?php
/**
 * Single post template.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

		<div class="agx-page-head">
			<div class="agx-container agx-container--narrow">
				<div class="agx-meta agx-mb-4">
					<?php agrinexus_category_pill(); ?>
					<?php agrinexus_post_date(); ?>
				</div>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<section class="agx-section">
			<div class="agx-container">
				<div class="agx-prose">

					<?php if ( has_post_thumbnail() ) : ?>
						<figure>
							<?php the_post_thumbnail( 'agx-card-wide', array( 'loading' => 'eager' ) ); ?>
						</figure>
					<?php endif; ?>

					<?php the_content(); ?>

					<?php
					wp_link_pages(
						array(
							'before' => '<nav class="agx-pagination">',
							'after'  => '</nav>',
						)
					);
					?>

					<?php
					$tags = get_the_tags();
					if ( $tags ) :
						?>
						<div class="agx-meta agx-mt-8">
							<?php foreach ( $tags as $tag ) : ?>
								<a class="agx-pill" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">
									<?php echo esc_html( $tag->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

				</div>

				<?php
				the_post_navigation(
					array(
						'prev_text' => '<span class="agx-meta">' . esc_html__( 'Previous', 'agrinexus' ) . '</span><br>%title',
						'next_text' => '<span class="agx-meta">' . esc_html__( 'Next', 'agrinexus' ) . '</span><br>%title',
						'class'     => 'agx-post-nav',
					)
				);
				?>
			</div>
		</section>

	</article>

	<?php
endwhile;

get_footer();
