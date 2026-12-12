<?php
/**
 * Homepage selected-projects section.
 *
 * The section is rendered from published `agx_project` records. It prints
 * nothing when no project exists, so the homepage never shows an empty shell.
 * Its heading, introduction and count are Customizer settings so the client
 * can edit the section without touching PHP.
 *
 * The shortcode is placed in the Home page content, which lets an administrator
 * move it within the homepage sequence.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the homepage selected-projects section.
 *
 * @return string
 */
function agrinexus_home_projects_shortcode() {
	$count = (int) get_theme_mod( 'agrinexus_home_projects_count', 3 );
	$count = max( 1, min( 6, $count ) );

	$args = array(
		'post_type'           => 'agx_project',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
	);

	$featured = new WP_Query(
		array_merge(
			$args,
			array(
				'meta_key'   => '_agx_featured',
				'meta_value' => '1',
			)
		)
	);

	$projects = $featured->have_posts() ? $featured : new WP_Query( $args );

	if ( ! $projects->have_posts() ) {
		return '';
	}

	$heading = get_theme_mod( 'agrinexus_home_projects_heading', __( 'Selected Projects', 'agrinexus' ) );
	$intro   = get_theme_mod(
		'agrinexus_home_projects_intro',
		__( 'Selected work and results in sustainable mechanization, climate-smart agriculture, agribusiness, farmer organizations and agricultural innovation.', 'agrinexus' )
	);

	$attribution_options = function_exists( 'agx_core_attribution_options' ) ? agx_core_attribution_options() : array();

	ob_start();
	?>
	<section class="agx-home-projects" aria-labelledby="agx-home-projects-title">
		<header class="agx-home-projects__head">
			<?php if ( $heading ) : ?>
				<h2 id="agx-home-projects-title"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $intro ) : ?>
				<p class="agx-home-projects__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</header>

		<div class="agx-project-grid">
			<?php
			while ( $projects->have_posts() ) :
				$projects->the_post();
				$attribution = get_post_meta( get_the_ID(), '_agx_attribution', true );
				$case_study  = get_post_meta( get_the_ID(), '_agx_case_study_url', true );
				$link        = $case_study ? $case_study : get_permalink();
				$pill_label  = function_exists( 'agrinexus_project_attribution_short' )
					? agrinexus_project_attribution_short( $attribution )
					: ( isset( $attribution_options[ $attribution ] ) ? $attribution_options[ $attribution ] : '' );
				?>
				<article <?php post_class( 'agx-card agx-project-card' ); ?>>
					<div class="agx-card__media">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php
							echo get_the_post_thumbnail(
								get_the_ID(),
								'agx-card',
								array(
									'class'    => 'agx-card__img',
									'loading'  => 'lazy',
									'decoding' => 'async',
								)
							);
							?>
						<?php else : ?>
							<?php $default_image = agrinexus_project_default_image( get_the_ID() ); ?>
							<?php if ( $default_image ) : ?>
								<img src="<?php echo esc_url( $default_image ); ?>" class="agx-card__img" alt="" loading="lazy" decoding="async" />
							<?php else : ?>
								<div class="agx-card__img agx-card__img--placeholder" aria-hidden="true"></div>
							<?php endif; ?>
						<?php endif; ?>
					</div>

					<div class="agx-card__body">
						<?php if ( $pill_label ) : ?>
							<p class="agx-pill"><?php echo esc_html( $pill_label ); ?></p>
						<?php endif; ?>

						<h3 class="agx-card__title">
							<a href="<?php echo esc_url( $link ); ?>"><?php the_title(); ?></a>
						</h3>

						<?php if ( has_excerpt() ) : ?>
							<p class="agx-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
						<?php endif; ?>

						<div class="agx-card__footer">
							<a class="agx-card__link" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View project: %s', 'agrinexus' ), get_the_title() ) ); ?>">
								<?php esc_html_e( 'View project', 'agrinexus' ); ?>
								<span class="agx-btn__arrow" aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>
	</section>
	<?php
	wp_reset_postdata();

	return (string) ob_get_clean();
}
add_shortcode( 'agrinexus_projects', 'agrinexus_home_projects_shortcode' );
