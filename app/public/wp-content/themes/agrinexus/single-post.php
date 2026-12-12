<?php
/**
 * Single Knowledge Hub article.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<div class="agx-section agx-article-wrap">
		<div class="agx-container">
			<a class="agx-article-back" href="<?php echo esc_url( agrinexus_knowledge_hub_url() ); ?>">
				<span aria-hidden="true">&larr;</span>
				<?php esc_html_e( 'Knowledge Hub', 'agrinexus' ); ?>
			</a>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'agx-article' ); ?>>
				<header class="agx-article__head">
					<div class="agx-meta">
						<?php agrinexus_category_pill(); ?>
						<?php agrinexus_post_date(); ?>
					</div>

					<h1><?php the_title(); ?></h1>

					<?php if ( has_excerpt() ) : ?>
						<p class="agx-article__summary"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="agx-article__media">
						<?php the_post_thumbnail( 'agx-card-wide', array( 'loading' => 'eager' ) ); ?>
					</figure>
				<?php endif; ?>

				<div class="agx-prose agx-article__content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="agx-pagination">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php
				$tags = get_the_tags();
				if ( $tags ) :
					?>
					<div class="agx-meta agx-article__tags">
						<?php foreach ( $tags as $tag ) : ?>
							<a class="agx-pill" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">
								<?php echo esc_html( $tag->name ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php
				the_post_navigation(
					array(
						'prev_text' => '<span class="agx-meta">' . esc_html__( 'Previous', 'agrinexus' ) . '</span><br>%title',
						'next_text' => '<span class="agx-meta">' . esc_html__( 'Next', 'agrinexus' ) . '</span><br>%title',
						'class'     => 'agx-post-nav',
					)
				);
				?>
			</article>
		</div>
	</div>

	<?php
endwhile;

get_footer();
