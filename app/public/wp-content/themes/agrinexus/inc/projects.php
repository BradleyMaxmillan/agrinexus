<?php
/**
 * Project archive rendering and attribution helpers.
 *
 * The Projects & Impact page uses a shortcode so the project cards are always
 * queried from published `agx_project` records. No project content is
 * hardcoded in a template.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Short attribution label for cards.
 *
 * @param string $tier Attribution key.
 * @return string
 */
function agrinexus_project_attribution_short( $tier ) {
	$labels = array(
		'company'             => __( 'Company-delivered', 'agrinexus' ),
		'partnership'         => __( 'Partnership / team', 'agrinexus' ),
		'founder_individual'  => __( 'Founder individual', 'agrinexus' ),
		'previous_employment' => __( 'Previous employment', 'agrinexus' ),
	);

	return isset( $labels[ $tier ] ) ? $labels[ $tier ] : '';
}

/**
 * Long, respectful attribution note for a single project.
 *
 * @param string $tier Attribution key.
 * @return string
 */
function agrinexus_project_attribution_note( $tier ) {
	$notes = array(
		'company'             => __( 'Company-delivered assignment. This work was delivered by Agrinexus Resilience Limited.', 'agrinexus' ),
		'partnership'         => __( 'Partnership / team engagement. This work was delivered with the named partner or team; it is not presented as a sole company contract.', 'agrinexus' ),
		'founder_individual'  => __( 'Founder individual engagement. This work was delivered by the founder individually, not as an Agrinexus company contract.', 'agrinexus' ),
		'previous_employment' => __( 'Previous employment / experience. This work predates or sits outside an Agrinexus company contract and is not presented as a current client relationship.', 'agrinexus' ),
	);

	return isset( $notes[ $tier ] ) ? $notes[ $tier ] : '';
}

/**
 * Return up to four non-empty verified results.
 *
 * @param int $post_id Project ID.
 * @return array<int,string>
 */
function agrinexus_project_results( $post_id ) {
	$raw = (string) get_post_meta( $post_id, '_agx_results', true );
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	$lines = array_filter( array_map( 'trim', (array) $lines ) );

	return array_slice( array_values( array_unique( $lines ) ), 0, 4 );
}

/**
 * Return the non-empty structured project fields.
 *
 * @param int $post_id Project ID.
 * @return array<string,string>
 */
function agrinexus_project_meta_rows( $post_id ) {
	$map = array(
		'client'     => __( 'Client / partner', 'agrinexus' ),
		'geography'  => __( 'Geography', 'agrinexus' ),
		'role'       => __( 'Role', 'agrinexus' ),
		'period'     => __( 'Period', 'agrinexus' ),
	);

	$rows = array();

	foreach ( $map as $field => $label ) {
		$value = trim( (string) get_post_meta( $post_id, '_agx_' . $field, true ) );
		if ( '' !== $value ) {
			$rows[ $field ] = array(
				'label' => $label,
				'value' => $value,
			);
		}
	}

	return $rows;
}

/**
 * Render the dynamic Projects & Impact archive.
 *
 * @return string
 */
function agrinexus_project_archive_shortcode() {
	$query = new WP_Query(
		array(
			'post_type'           => 'agx_project',
			'post_status'         => 'publish',
			'posts_per_page'      => -1,
			'ignore_sticky_posts' => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		)
	);

	if ( ! $query->have_posts() ) {
		return '<p class="agx-project-empty">' . esc_html__( 'Project records are being prepared.', 'agrinexus' ) . '</p>';
	}

	$projects = $query->posts;

	usort(
		$projects,
		static function ( $a, $b ) {
			$order_a = (int) get_post_meta( $a->ID, '_agx_display_order', true );
			$order_b = (int) get_post_meta( $b->ID, '_agx_display_order', true );

			if ( $order_a === $order_b ) {
				return strcmp( $b->post_date, $a->post_date );
			}

			return $order_a <=> $order_b;
		}
	);

	ob_start();
	?>
	<div class="agx-project-archive">
		<div class="agx-project-grid agx-project-grid--archive">
			<?php foreach ( $projects as $project ) : ?>
				<?php
				$id          = (int) $project->ID;
				$attribution = (string) get_post_meta( $id, '_agx_attribution', true );
				$short       = agrinexus_project_attribution_short( $attribution );
				$meta        = agrinexus_project_meta_rows( $id );
				$results     = agrinexus_project_results( $id );
				$permalink   = get_permalink( $id );
				?>
				<article id="project-<?php echo esc_attr( (string) $id ); ?>" class="agx-project-card agx-project-card--archive">
					<div class="agx-project-card__media">
						<?php if ( has_post_thumbnail( $id ) ) : ?>
							<a href="<?php echo esc_url( $permalink ); ?>" tabindex="-1" aria-hidden="true">
								<?php
								echo get_the_post_thumbnail(
									$id,
									'agx-card',
									array(
										'class'    => 'agx-project-card__img',
										'loading'  => 'lazy',
										'decoding' => 'async',
										'alt'      => '',
									)
								);
								?>
							</a>
						<?php else : ?>
							<?php $default_image = agrinexus_project_default_image( $id ); ?>
							<?php if ( $default_image ) : ?>
								<img src="<?php echo esc_url( $default_image ); ?>" class="agx-project-card__img" alt="" loading="lazy" decoding="async" />
							<?php else : ?>
								<div class="agx-project-card__placeholder" aria-hidden="true">
									<span><?php esc_html_e( 'Project photograph not supplied', 'agrinexus' ); ?></span>
								</div>
							<?php endif; ?>
						<?php endif; ?>
					</div>

					<div class="agx-project-card__body">
						<?php if ( $short ) : ?>
							<p class="agx-pill agx-pill--<?php echo esc_attr( $attribution ); ?>"><?php echo esc_html( $short ); ?></p>
						<?php endif; ?>

						<h3 class="agx-project-card__title">
							<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a>
						</h3>

						<?php if ( has_excerpt( $id ) ) : ?>
							<p class="agx-project-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $id ), 24 ) ); ?></p>
						<?php endif; ?>

						<?php if ( $meta ) : ?>
							<ul class="agx-project-card__meta">
								<?php foreach ( $meta as $row ) : ?>
									<li><span><?php echo esc_html( $row['label'] ); ?></span> <?php echo esc_html( $row['value'] ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ( $results ) : ?>
							<ul class="agx-project-card__results" aria-label="<?php esc_attr_e( 'Verified results', 'agrinexus' ); ?>">
								<?php foreach ( array_slice( $results, 0, 2 ) as $result ) : ?>
									<li><?php echo esc_html( $result ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<div class="agx-project-card__footer">
							<a class="agx-project-card__link" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View project: %s', 'agrinexus' ), get_the_title( $id ) ) ); ?>">
								<?php esc_html_e( 'View project', 'agrinexus' ); ?>
								<span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	wp_reset_postdata();

	return (string) ob_get_clean();
}
add_shortcode( 'agrinexus_project_archive', 'agrinexus_project_archive_shortcode' );
