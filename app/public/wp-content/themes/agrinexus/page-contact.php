<?php
/**
 * Contact page template.
 *
 * Contact details, enquiry routes and the Contact Form 7 shortcode are page
 * content. The consultation form lives only on Our Services.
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
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'agx-prose agx-prose--wide' ); ?>>
				<?php the_content(); ?>
			</article>
		</div>
	</section>

	<?php
endwhile;

get_footer();
