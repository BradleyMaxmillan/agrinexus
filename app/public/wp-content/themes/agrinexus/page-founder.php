<?php
/**
 * Founder page template.
 *
 * The page head uses the featured image when supplied; otherwise it shows a
 * neutral initials placeholder. All biography, qualifications, experience,
 * achievements, philosophy and CTA copy are Gutenberg content.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<div class="agx-founder-head">
		<div class="agx-container">
			<div class="agx-founder-head__grid">
				<figure class="agx-founder-portrait">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'agx-portrait', array( 'loading' => 'eager' ) ); ?>
					<?php elseif ( agrinexus_visual_url( 'founder_and_famers_engament.jpg' ) ) : ?>
						<img src="<?php echo esc_url( agrinexus_visual_url( 'founder_and_famers_engament.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Agrinexus founder working with farmers', 'agrinexus' ); ?>" loading="eager" decoding="async" />
					<?php else : ?>
						<div class="agx-founder-portrait__placeholder">
							<span aria-hidden="true">PO</span>
							<small><?php esc_html_e( 'Portrait to be supplied', 'agrinexus' ); ?></small>
						</div>
					<?php endif; ?>
				</figure>

				<div class="agx-founder-head__copy">
					<?php if ( has_excerpt() ) : ?>
						<p class="agx-founder-head__role"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
				</div>
			</div>
		</div>
	</div>

	<section class="agx-section">
		<div class="agx-container">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'agx-prose agx-founder-content' ); ?>>
				<?php the_content(); ?>
			</article>
		</div>
	</section>

	<?php
endwhile;

get_footer();
