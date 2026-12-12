<?php
/**
 * Single project view.
 *
 * Renders only the fields that exist. Empty client, geography, role, period,
 * results or featured-image values do not produce empty labels or broken
 * layouts.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$id          = get_the_ID();
	$attribution = (string) get_post_meta( $id, '_agx_attribution', true );
	$short       = function_exists( 'agrinexus_project_attribution_short' ) ? agrinexus_project_attribution_short( $attribution ) : '';
	$note        = function_exists( 'agrinexus_project_attribution_note' ) ? agrinexus_project_attribution_note( $attribution ) : '';
	$meta        = function_exists( 'agrinexus_project_meta_rows' ) ? agrinexus_project_meta_rows( $id ) : array();
	$results     = function_exists( 'agrinexus_project_results' ) ? agrinexus_project_results( $id ) : array();
	$case_study  = (string) get_post_meta( $id, '_agx_case_study_url', true );
	?>

	<div class="agx-section agx-project-single-wrap">
		<div class="agx-container">
			<a class="agx-project-single__back" href="<?php echo esc_url( home_url( '/projects-impact/' ) ); ?>">
				<span aria-hidden="true">&larr;</span>
				<?php esc_html_e( 'Projects & Impact', 'agrinexus' ); ?>
			</a>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'agx-project-single' ); ?>>
				<header class="agx-project-single__head">
					<?php if ( $short ) : ?>
						<p class="agx-pill agx-pill--<?php echo esc_attr( $attribution ); ?>"><?php echo esc_html( $short ); ?></p>
					<?php endif; ?>

					<h1><?php the_title(); ?></h1>

					<?php if ( has_excerpt() ) : ?>
						<p class="agx-project-single__summary"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="agx-project-single__media">
						<?php the_post_thumbnail( 'agx-hero', array( 'loading' => 'lazy' ) ); ?>
					</figure>
				<?php endif; ?>

				<?php if ( $meta ) : ?>
					<dl class="agx-project-single__meta">
						<?php foreach ( $meta as $row ) : ?>
							<div>
								<dt><?php echo esc_html( $row['label'] ); ?></dt>
								<dd><?php echo esc_html( $row['value'] ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>

				<?php if ( $results ) : ?>
					<section class="agx-project-single__results" aria-labelledby="agx-project-results-title">
						<h2 id="agx-project-results-title"><?php esc_html_e( 'Verified results', 'agrinexus' ); ?></h2>
						<ul>
							<?php foreach ( $results as $result ) : ?>
								<li><?php echo esc_html( $result ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>

				<?php if ( trim( (string) get_the_content() ) ) : ?>
					<section class="agx-project-single__overview" aria-labelledby="agx-project-overview-title">
						<h2 id="agx-project-overview-title"><?php esc_html_e( 'Project overview', 'agrinexus' ); ?></h2>
						<div class="agx-prose">
							<?php the_content(); ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $note ) : ?>
					<p class="agx-project-single__attribution-note"><?php echo esc_html( $note ); ?></p>
				<?php endif; ?>

				<?php if ( $case_study ) : ?>
					<p class="agx-project-single__case-study">
						<a class="agx-btn agx-btn--primary" href="<?php echo esc_url( $case_study ); ?>" rel="noopener">
							<?php esc_html_e( 'Read the case study', 'agrinexus' ); ?>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</p>
				<?php endif; ?>
			</article>
		</div>
	</div>

	<?php
endwhile;

get_footer();
