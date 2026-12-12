<?php
/**
 * Template helper functions.
 *
 * Small, single-purpose functions the templates call. Keeping them here means
 * templates stay readable and the same markup is never written twice.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the site's primary CTA data.
 *
 * The "Book a Consultation" button appears in the header, hero, several
 * sections and the footer. One function keeps the label, URL and behaviour
 * consistent everywhere, and gives the client a single place to change it.
 *
 * @return array{label:string,url:string,style:string}
 */
function agrinexus_cta_primary() {
	$page_id = (int) get_theme_mod( 'agrinexus_consultation_page_id', 0 );

	/*
	 * The consultation route lives on Our Services under the stable
	 * #consultation anchor. If an administrator selects the Our Services page
	 * in the Customizer, keep the anchor; other pages use their own permalink.
	 */
	if ( $page_id ) {
		$url = get_permalink( $page_id );
		if ( 'our-services' === get_post_field( 'post_name', $page_id ) ) {
			$url .= '#consultation';
		}
	} else {
		$url = home_url( '/our-services/#consultation' );
	}

	return array(
		'label' => get_theme_mod( 'agrinexus_cta_primary_label', __( 'Book a Consultation', 'agrinexus' ) ),
		'url'   => $url,
		'style' => 'primary',
	);
}

/**
 * Return the secondary CTA data ("Partner With Us").
 *
 * @return array{label:string,url:string,style:string}
 */
function agrinexus_cta_secondary() {
	$page_id = (int) get_theme_mod( 'agrinexus_partner_page_id', 0 );

	/*
	 * Partnership content lives on the Farmer Network page (brief §15–19 sit
	 * under the farmer network narrative). Fallback targets that page.
	 */
	$url = $page_id ? get_permalink( $page_id ) : home_url( '/farmer-network/' );

	return array(
		'label' => get_theme_mod( 'agrinexus_cta_secondary_label', __( 'Partner With Us', 'agrinexus' ) ),
		'url'   => $url,
		'style' => 'secondary',
	);
}

/**
 * Render a CTA button.
 *
 * @param array  $cta     Output of agrinexus_cta_primary() or _secondary().
 * @param string $variant Visual variant: 'primary', 'secondary', 'ghost', 'lime'.
 * @param string $extra   Additional CSS classes.
 * @return void
 */
function agrinexus_button( $cta, $variant = '', $extra = '' ) {
	$variant = $variant ? $variant : $cta['style'];

	$classes = array( 'agx-btn', 'agx-btn--' . sanitize_html_class( $variant ) );

	if ( $extra ) {
		foreach ( explode( ' ', $extra ) as $class ) {
			$classes[] = sanitize_html_class( $class );
		}
	}

	printf(
		'<a class="%1$s" href="%2$s">%3$s<span class="agx-btn__arrow" aria-hidden="true">&rarr;</span></a>',
		esc_attr( implode( ' ', $classes ) ),
		esc_url( $cta['url'] ),
		esc_html( $cta['label'] )
	);
}

/**
 * Print a section eyebrow label ("Our Focus Areas").
 *
 * @param string $text Label text.
 * @return void
 */
function agrinexus_eyebrow( $text ) {
	if ( ! $text ) {
		return;
	}

	printf(
		'<p class="agx-eyebrow"><span class="agx-eyebrow__rule" aria-hidden="true"></span>%s</p>',
		esc_html( $text )
	);
}

/**
 * Print the site logo, falling back to the company name.
 *
 * Uses the Customizer logo when one is set, otherwise renders a text lockup so
 * the header never collapses before the client uploads artwork.
 *
 * @param bool $is_front   Whether this instance is on the front page.
 * @param bool $use_custom Whether to use the Custom Logo when one is set.
 * @return void
 */
function agrinexus_logo( $is_front = false, $use_custom = true ) {
	if ( $use_custom && has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		$logo    = wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class'    => 'agx-logo__img',
				'alt'      => get_bloginfo( 'name' ),
				'loading'  => 'eager',
				'decoding' => 'async',
			)
		);

		printf(
			'<a class="agx-logo" href="%1$s" rel="home">%2$s</a>',
			esc_url( home_url( '/' ) ),
			$logo // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image returns escaped markup.
		);

		return;
	}

	/*
	 * Text fallback. The tagline is deliberately hidden from screen readers on
	 * repeat instances: it is decorative in the header lockup and would be
	 * announced twice otherwise.
	 */
	?>
	<a class="agx-logo agx-logo--text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<span class="agx-logo__mark" aria-hidden="true">
			<?php echo esc_html( 'A' ); ?>
		</span>
		<span class="agx-logo__type" aria-hidden="true">
			<span class="agx-logo__name"><?php echo esc_html( get_theme_mod( 'agrinexus_logo_name', 'Agrinexus' ) ); ?></span>
			<span class="agx-logo__tagline"><?php echo esc_html( get_theme_mod( 'agrinexus_logo_suffix', __( 'Resilience Limited', 'agrinexus' ) ) ); ?></span>
		</span>
	</a>
	<?php
}

/**
 * Return the six strategic service areas.
 *
 * Stage 1 keeps these in code because they are structural to the design and
 * the client has not yet decided whether they become a custom post type. The
 * array is filtered so a later stage can swap the source without touching
 * templates.
 *
 * @return array<int,array{slug:string,title:string,summary:string,icon:string}>
 */
function agrinexus_service_areas() {
	$areas = array(
		array(
			'slug'    => 'climate-resilience',
			'title'   => __( 'Climate Resilience', 'agrinexus' ),
			'summary' => __( 'Climate-smart agriculture, adaptation planning and resilience for a changing climate.', 'agrinexus' ),
			'icon'    => 'globe-leaf',
		),
		array(
			'slug'    => 'soil-health',
			'title'   => __( 'Soil Health', 'agrinexus' ),
			'summary' => __( 'Soil assessment, fertility management, regenerative practice and land restoration.', 'agrinexus' ),
			'icon'    => 'sprout',
		),
		array(
			'slug'    => 'market-systems',
			'title'   => __( 'Market Systems', 'agrinexus' ),
			'summary' => __( 'Market research, value chain analysis and linkages that connect farmers to buyers.', 'agrinexus' ),
			'icon'    => 'chart',
		),
		array(
			'slug'    => 'mechanization',
			'title'   => __( 'Mechanization', 'agrinexus' ),
			'summary' => __( 'Sustainable mechanization models, shared machinery services and service enterprises.', 'agrinexus' ),
			'icon'    => 'tractor',
		),
		array(
			'slug'    => 'farmer-organizations',
			'title'   => __( 'Farmer Organizations', 'agrinexus' ),
			'summary' => __( 'Stronger cooperatives, governance systems and commercially oriented farmer groups.', 'agrinexus' ),
			'icon'    => 'people',
		),
		array(
			'slug'    => 'gis-geomatics',
			'title'   => __( 'GIS & Geomatics', 'agrinexus' ),
			'summary' => __( 'Land evaluation, suitability mapping and spatial intelligence for better decisions.', 'agrinexus' ),
			'icon'    => 'map',
		),
	);

	/**
	 * Filter the service area list.
	 *
	 * @param array $areas Service area definitions.
	 */
	return apply_filters( 'agrinexus_service_areas', $areas );
}

/**
 * Print an inline SVG icon from the theme's sprite set.
 *
 * Icons are inlined rather than loaded as a sprite file so they inherit
 * currentColor and need no extra HTTP request.
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size for both dimensions.
 * @return void
 */
function agrinexus_icon( $name, $size = 28 ) {
	$paths = array(
		'globe-leaf' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18a15 15 0 0 1 0-18"/><path d="M15.5 8.5c1.5 1.5 1.5 4 0 5.5s-4 1.5-5.5 0"/>',
		'sprout'     => '<path d="M12 21v-7"/><path d="M12 14c0-3.3-2.7-6-6-6 0 3.3 2.7 6 6 6Z"/><path d="M12 14c0-3.9 3.1-7 7-7 0 3.9-3.1 7-7 7Z"/>',
		'chart'      => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
		'tractor'    => '<path d="M4 17a3 3 0 1 0 6 0 3 3 0 0 0-6 0Z"/><path d="M15 18a2.5 2.5 0 1 0 5 0 2.5 2.5 0 0 0-5 0Z"/><path d="M10 17h5M13 17V9h4l2 4"/><path d="M4 14V8h5v6"/>',
		'people'     => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5.6"/><path d="M18 14.2c2 .8 3.4 2.9 3.4 5.3"/>',
		'map'        => '<path d="M9 3 3 5.5v15L9 18l6 3 6-2.5v-15L15 6 9 3Z"/><path d="M9 3v15M15 6v15"/>',
		'check'      => '<path d="m4 12.5 5 5L20 6.5"/>',
		'arrow'      => '<path d="M4 12h15M13 6l6 6-6 6"/>',
		'phone'      => '<path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 5.5 5.5l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4.5 5.2 2 2 0 0 1 6.5 3Z"/>',
		'mail'       => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6 8.5-6"/>',
		'pin'        => '<path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/>',
		'clock'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
		'whatsapp'   => '<path d="M20.5 11.6a8.5 8.5 0 0 1-12.6 7.5L3.5 20.5l1.4-4.3a8.5 8.5 0 1 1 15.6-4.6Z"/><path d="M8.8 8.4c.3-.6.5-.6.8-.6h.6c.2 0 .4 0 .6.5l.8 1.8c.1.3 0 .5-.1.7l-.5.6c-.1.2-.2.4 0 .7a6 6 0 0 0 2.8 2.4c.3.1.5.1.7-.1l.6-.7c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.4.5v.6c0 .6-.5 1.3-1.1 1.5-.6.2-1.4.3-2.3 0a10 10 0 0 1-4.3-2.6 9 9 0 0 1-2-3.4c-.2-.8-.1-1.5.1-2Z"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return;
	}

	printf(
		'<svg class="agx-icon agx-icon--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		(int) $size,
		$paths[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG path data defined above.
	);
}

/**
 * Print a post's primary category as a pill.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function agrinexus_category_pill( $post_id = 0 ) {
	$post_id    = $post_id ? $post_id : get_the_ID();
	$categories = get_the_category( $post_id );

	if ( empty( $categories ) ) {
		return;
	}

	printf(
		'<a class="agx-pill" href="%1$s">%2$s</a>',
		esc_url( get_category_link( $categories[0]->term_id ) ),
		esc_html( $categories[0]->name )
	);
}

/**
 * Print a formatted post date.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function agrinexus_post_date( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	printf(
		'<time class="agx-meta__date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C, $post_id ) ),
		esc_html( get_the_date( '', $post_id ) )
	);
}

/**
 * Print a post thumbnail or a neutral placeholder.
 *
 * The placeholder keeps card grids from collapsing when an editor forgets a
 * featured image, which is a common real-world failure.
 *
 * @param string $size Image size slug.
 * @return void
 */
function agrinexus_thumbnail( $size = 'agx-card' ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			$size,
			array(
				'class'   => 'agx-card__img',
				'loading' => 'lazy',
			)
		);

		return;
	}

	echo '<span class="agx-card__img agx-card__img--placeholder" aria-hidden="true"></span>';
}
