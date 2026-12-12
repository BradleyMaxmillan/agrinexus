<?php
/**
 * Knowledge Hub category helpers and landing-page shortcode.
 *
 * The eight approved categories are the only categories presented in the Hub.
 * Category names, descriptions and article counts come from WordPress, so
 * editors can maintain them without code changes.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Approved Knowledge Hub category slugs in display order.
 *
 * @return array<int,string>
 */
function agrinexus_knowledge_category_slugs() {
	return array(
		'farmer-guides',
		'soil-health-regenerative-agriculture',
		'markets-agribusiness',
		'sustainable-mechanization',
		'gis-spatial-agriculture',
		'research-publications',
		'training-resources',
		'agrinexus-insights',
	);
}

/**
 * Return the approved category terms in display order.
 *
 * @return array<int,WP_Term>
 */
function agrinexus_knowledge_category_terms() {
	$terms = array();

	foreach ( agrinexus_knowledge_category_slugs() as $slug ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( $term instanceof WP_Term ) {
			$terms[] = $term;
		}
	}

	return $terms;
}

/**
 * Return the Knowledge Hub landing URL.
 *
 * @return string
 */
function agrinexus_knowledge_hub_url() {
	return home_url( '/knowledge-hub/' );
}

/**
 * Render the category navigation used on category archives.
 *
 * @param int $current_id Current category ID.
 * @return string
 */
function agrinexus_knowledge_category_nav( $current_id = 0 ) {
	$links = '<a class="agx-category-nav__link' . ( ! $current_id ? ' is-current' : '' ) . '" href="' . esc_url( agrinexus_knowledge_hub_url() ) . '"' . ( ! $current_id ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'All', 'agrinexus' ) . '</a>';

	foreach ( agrinexus_knowledge_category_terms() as $term ) {
		$url = get_term_link( $term );
		if ( is_wp_error( $url ) ) {
			continue;
		}

		$current = (int) $current_id === (int) $term->term_id;
		$links  .= '<a class="agx-category-nav__link' . ( $current ? ' is-current' : '' ) . '" href="' . esc_url( $url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $term->name ) . '</a>';
	}

	return '<nav class="agx-category-nav" aria-label="' . esc_attr__( 'Knowledge Hub categories', 'agrinexus' ) . '">' . $links . '</nav>';
}

/**
 * Render the eight Knowledge Hub category cards.
 *
 * @return string
 */
function agrinexus_knowledge_categories_shortcode() {
	$terms = agrinexus_knowledge_category_terms();

	if ( ! $terms ) {
		return '';
	}

	ob_start();
	?>
	<div class="agx-knowledge-grid">
		<?php foreach ( $terms as $term ) : ?>
			<?php
			$url   = get_term_link( $term );
			$count = (int) $term->count;

			if ( is_wp_error( $url ) ) {
				continue;
			}
			?>
			<article class="agx-knowledge-card">
				<?php $category_image = agrinexus_knowledge_category_image( $term->slug ); ?>
				<?php if ( $category_image ) : ?>
					<figure class="agx-knowledge-card__media">
						<img src="<?php echo esc_url( $category_image ); ?>" alt="" loading="lazy" decoding="async" />
					</figure>
				<?php endif; ?>

				<p class="agx-knowledge-card__count">
					<?php
					if ( 0 === $count ) {
						esc_html_e( 'No articles yet', 'agrinexus' );
					} else {
						printf(
							/* translators: %s: article count. */
							esc_html( _n( '%s article', '%s articles', $count, 'agrinexus' ) ),
							esc_html( number_format_i18n( $count ) )
						);
					}
					?>
				</p>

				<h3 class="agx-knowledge-card__title">
					<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $term->name ); ?></a>
				</h3>

				<?php if ( $term->description ) : ?>
					<p class="agx-knowledge-card__description"><?php echo esc_html( $term->description ); ?></p>
				<?php endif; ?>

				<div class="agx-knowledge-card__footer">
					<a class="agx-knowledge-card__link" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Explore category: %s', 'agrinexus' ), $term->name ) ); ?>">
						<?php esc_html_e( 'Explore category', 'agrinexus' ); ?>
						<span aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php

	return (string) ob_get_clean();
}
add_shortcode( 'agrinexus_knowledge_categories', 'agrinexus_knowledge_categories_shortcode' );
