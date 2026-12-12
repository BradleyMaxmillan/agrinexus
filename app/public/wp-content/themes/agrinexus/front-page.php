<?php
/**
 * Front page template.
 *
 * Architecture (Module 02):
 * - The hero is a small, presentation-owned section whose copy and image are
 *   stored in the Customizer, so they are editable in the dashboard and the
 *   image is a Media Library attachment ID.
 * - Everything below the hero is the Home page's Gutenberg content, rendered
 *   through the_content(). There is no hardcoded homepage body copy and no
 *   hardcoded statistics array.
 * - Page design for the body is a later module; this template deliberately
 *   does not rebuild the visual system here.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hero_id         = (int) get_theme_mod( 'agrinexus_hero_image_id', 0 );
$cta_primary     = agrinexus_cta_primary();
$secondary_label = get_theme_mod( 'agrinexus_hero_secondary_label', __( 'Explore Our Services', 'agrinexus' ) );
$secondary_url   = get_theme_mod( 'agrinexus_hero_secondary_url', home_url( '/our-services/' ) );
$hero_title      = get_theme_mod( 'agrinexus_hero_title', __( 'Building Resilient Agrifood Systems', 'agrinexus' ) );
$hero_words      = preg_split( '/\s+/', trim( (string) $hero_title ), -1, PREG_SPLIT_NO_EMPTY );

while ( have_posts() ) :
	the_post();
	?>

	<section class="agx-hero" aria-labelledby="agx-hero-title">

		<div class="agx-hero__media<?php echo $hero_id ? '' : ' agx-hero__media--placeholder'; ?>">
			<?php
			if ( $hero_id ) {
				echo wp_get_attachment_image(
					$hero_id,
					'agx-hero',
					false,
					array(
						'loading'       => 'eager',
						'fetchpriority' => 'high',
						'decoding'      => 'async',
					)
				);
			}
			?>
		</div>
		<div class="agx-hero__scrim" aria-hidden="true"></div>

		<div class="agx-container agx-hero__inner">
			<div class="agx-hero__content">

				<p class="agx-hero__badge">
					<?php echo esc_html( get_theme_mod( 'agrinexus_hero_badge', __( 'Agrifood Systems Consulting', 'agrinexus' ) ) ); ?>
				</p>

				<h1 class="agx-hero__title agx-hero__title--words" id="agx-hero-title" aria-label="<?php echo esc_attr( $hero_title ); ?>">
					<span class="agx-hero__words" aria-hidden="true">
						<?php foreach ( $hero_words as $word_index => $hero_word ) : ?>
							<span class="agx-hero__word" style="--agx-word-index: <?php echo (int) $word_index; ?>;"><span class="agx-hero__word-inner"><?php echo esc_html( $hero_word ); ?></span></span>
						<?php endforeach; ?>
					</span>
				</h1>

				<p class="agx-hero__lede">
					<?php
					echo esc_html(
						get_theme_mod(
							'agrinexus_hero_lede',
							__( 'Practical, market-oriented solutions for climate resilience, healthy soils, sustainable mechanization, agricultural innovation and profitable agribusiness.', 'agrinexus' )
						)
					);
					?>
				</p>

				<div class="agx-hero__actions">
					<?php agrinexus_button( $cta_primary, 'lime', 'agx-btn--lg' ); ?>

					<?php if ( $secondary_label && $secondary_url ) : ?>
						<a class="agx-btn agx-btn--ghost agx-btn--lg" href="<?php echo esc_url( $secondary_url ); ?>">
							<?php echo esc_html( $secondary_label ); ?>
							<span class="agx-btn__arrow" aria-hidden="true">&rarr;</span>
						</a>
					<?php endif; ?>
				</div>

			</div>
		</div>

		<a class="agx-hero__scroll" href="#agx-home-content" aria-label="<?php esc_attr_e( 'Scroll down to explore the page', 'agrinexus' ); ?>">
			<span class="agx-hero__scroll-label"><span class="agx-hero__scroll-text"><?php esc_html_e( 'Scroll to explore', 'agrinexus' ); ?></span></span>
			<span class="agx-hero__scroll-ring" aria-hidden="true">
				<span class="agx-hero__scroll-dot"></span>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
			</span>
		</a>
	</section>

	<section class="agx-section agx-home-content" id="agx-home-content">
		<div class="agx-container">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'agx-prose agx-prose--wide' ); ?>>
				<?php the_content(); ?>
			</article>
		</div>
	</section>

	<?php
endwhile;

get_footer();
