<?php
/**
 * Customizer: theme options.
 *
 * Registers every get_theme_mod() key the templates read, plus the site-wide
 * contact and social settings.
 *
 * Two rules govern this file:
 *
 * 1. Nothing is invented. Text fields default to the approved copy from the
 *    client brief, and every contact or social field defaults to an empty
 *    string. The front end hides a detail until the client supplies it.
 * 2. One key, one owner. If a template calls get_theme_mod( 'x' ), the setting
 *    for 'x' is registered here. No template may depend on an unregistered key.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Agrinexus Customizer panel, sections and settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @return void
 */
function agrinexus_customize_register( $wp_customize ) {

	/*
	 * One panel groups every theme option. Core sections (Site Identity, Menus,
	 * Widgets) stay where WordPress puts them.
	 */
	$wp_customize->add_panel(
		'agrinexus_panel',
		array(
			'title'       => __( 'Agrinexus Settings', 'agrinexus' ),
			'description' => __( 'Homepage content, CTA labels and links, contact details, social profiles and footer wording. For small CSS adjustments use Appearance → Customize → Additional CSS.', 'agrinexus' ),
			'priority'    => 25,
		)
	);

	/* =====================================================================
	 * HOMEPAGE HERO
	 * ===================================================================== */

	$wp_customize->add_section(
		'agrinexus_section_hero',
		array(
			'title'       => __( 'Homepage Hero', 'agrinexus' ),
			'description' => __( 'The headline block at the top of the front page.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 10,
		)
	);

	agrinexus_add_image_setting(
		$wp_customize,
		'agrinexus_hero_image_id',
		__( 'Hero background image', 'agrinexus' ),
		'agrinexus_section_hero',
		__( 'Landscape image, at least 1920×1080. Leave empty to show the theme illustration.', 'agrinexus' )
	);

	agrinexus_add_text_setting(
		$wp_customize,
		'agrinexus_hero_badge',
		__( 'Hero badge label', 'agrinexus' ),
		'agrinexus_section_hero',
		__( 'Agrifood Systems Consulting', 'agrinexus' ),
		__( 'The small label above the headline.', 'agrinexus' )
	);

	agrinexus_add_text_setting(
		$wp_customize,
		'agrinexus_hero_title',
		__( 'Hero headline', 'agrinexus' ),
		'agrinexus_section_hero',
		__( 'Building Resilient Agrifood Systems', 'agrinexus' )
	);

	agrinexus_add_textarea_setting(
		$wp_customize,
		'agrinexus_hero_lede',
		__( 'Hero introduction', 'agrinexus' ),
		'agrinexus_section_hero',
		__( 'Practical, market-oriented solutions for climate resilience, healthy soils, sustainable mechanization, agricultural innovation and profitable agribusiness.', 'agrinexus' )
	);

	agrinexus_add_text_setting(
		$wp_customize,
		'agrinexus_hero_secondary_label',
		__( 'Secondary button label', 'agrinexus' ),
		'agrinexus_section_hero',
		__( 'Explore Our Services', 'agrinexus' ),
		__( 'Leave empty to hide the secondary hero button.', 'agrinexus' )
	);

	$wp_customize->add_setting(
		'agrinexus_hero_secondary_url',
		array(
			'default'           => home_url( '/our-services/' ),
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'agrinexus_hero_secondary_url',
		array(
			'label'       => __( 'Secondary button URL', 'agrinexus' ),
			'description' => __( 'Destination of the secondary hero button, for example /our-services/.', 'agrinexus' ),
			'section'     => 'agrinexus_section_hero',
			'type'        => 'url',
		)
	);

	/* =====================================================================
	 * SERVICE CARD IMAGES
	 *
	 * Optional images for the eight editable service cards on Our Services.
	 * The card titles/descriptions remain Gutenberg content.
	 * ===================================================================== */

	$wp_customize->add_section(
		'agrinexus_section_service_images',
		array(
			'title'       => __( 'Service Card Images', 'agrinexus' ),
			'description' => __( 'Optional images for the eight cards on Our Services. Leave a card empty to keep its current text-only design.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 15,
		)
	);

	foreach ( agrinexus_service_image_slots() as $slot => $service_label ) {
		agrinexus_add_image_setting(
			$wp_customize,
			'agrinexus_service_image_' . $slot,
			/* translators: %d: service card number. */
			sprintf( __( 'Card %d image', 'agrinexus' ), $slot ),
			'agrinexus_section_service_images',
			$service_label
		);
	}

	/* =====================================================================
	 * PAGE AND SECTION IMAGES
	 *
	 * Page heroes use the native Page Featured Image. These controls cover the
	 * photographic section panels and the six What We Do introductions.
	 * ===================================================================== */

	$wp_customize->add_section(
		'agrinexus_section_images',
		array(
			'title'       => __( 'Section Images', 'agrinexus' ),
			'description' => __( 'Replace the photographic panels on Home, About, Farmer Network and What We Do. Page heroes are set separately with each page’s Featured Image.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 16,
		)
	);

	$section_image_controls = array(
		'agrinexus_section_home_network' => array( __( 'Home — Farmer Network image', 'agrinexus' ), __( 'Photo beside “Connecting Partners to Organized Farming Communities”.', 'agrinexus' ) ),
		'agrinexus_section_home_cta'     => array( __( 'Home — final CTA image', 'agrinexus' ), __( 'Photo inside the split “Let’s Build Resilient Agrifood Systems Together” panel.', 'agrinexus' ) ),
		'agrinexus_section_about_story'  => array( __( 'About — Story image', 'agrinexus' ), __( 'Photo at the top of Our Story.', 'agrinexus' ) ),
		'agrinexus_section_farmer_cta'   => array( __( 'Farmer Network — Partner CTA image', 'agrinexus' ), __( 'Photo in the Partner With Agrinexus panel.', 'agrinexus' ) ),
	);

	$expertise_labels = array(
		1 => __( 'Climate Resilience & Sustainable Agriculture', 'agrinexus' ),
		2 => __( 'Soil Health & Regenerative Agriculture', 'agrinexus' ),
		3 => __( 'Market Systems, Market Research & Agribusiness', 'agrinexus' ),
		4 => __( 'Sustainable & Inclusive Agricultural Mechanization', 'agrinexus' ),
		5 => __( 'Farmer Organizations & Institutional Development', 'agrinexus' ),
		6 => __( 'Geomatics, GIS, Land Evaluation & Spatial Intelligence', 'agrinexus' ),
	);

	foreach ( $expertise_labels as $index => $label ) {
		$section_image_controls[ 'agrinexus_expertise_image_' . $index ] = array(
			/* translators: %d: expertise block number. */
			sprintf( __( 'What We Do — area %d image', 'agrinexus' ), $index ),
			$label,
		);
	}

	foreach ( $section_image_controls as $key => $control ) {
		agrinexus_add_image_setting(
			$wp_customize,
			$key,
			$control[0],
			'agrinexus_section_images',
			$control[1]
		);
	}

	/* Knowledge Hub category imagery. */
	$wp_customize->add_section(
		'agrinexus_section_knowledge_images',
		array(
			'title'       => __( 'Knowledge Hub Images', 'agrinexus' ),
			'description' => __( 'Category images for the Knowledge Hub cards. Articles use their own Featured Image.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 17,
		)
	);

	$knowledge_images = array(
		'farmer-guides'                        => __( 'Farmer Guides', 'agrinexus' ),
		'soil-health-regenerative-agriculture' => __( 'Soil Health & Regenerative Agriculture', 'agrinexus' ),
		'markets-agribusiness'                 => __( 'Markets & Agribusiness', 'agrinexus' ),
		'sustainable-mechanization'            => __( 'Sustainable Mechanization', 'agrinexus' ),
		'gis-spatial-agriculture'              => __( 'GIS & Spatial Agriculture', 'agrinexus' ),
		'research-publications'                => __( 'Research & Publications', 'agrinexus' ),
		'training-resources'                   => __( 'Training Resources', 'agrinexus' ),
		'agrinexus-insights'                   => __( 'Agrinexus Insights', 'agrinexus' ),
	);

	foreach ( $knowledge_images as $slug => $label ) {
		agrinexus_add_image_setting(
			$wp_customize,
			'agrinexus_knowledge_image_' . $slug,
			$label,
			'agrinexus_section_knowledge_images',
			__( 'Optional category-card photograph.', 'agrinexus' )
		);
	}

	/* =====================================================================
	 * HOMEPAGE CTA BAND
	 * ===================================================================== */

	$wp_customize->add_section(
		'agrinexus_section_cta',
		array(
			'title'       => __( 'Homepage CTA Band', 'agrinexus' ),
			'description' => __( 'The dark partnership band on the front page.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 20,
		)
	);

	agrinexus_add_image_setting(
		$wp_customize,
		'agrinexus_cta_image_id',
		__( 'CTA band image', 'agrinexus' ),
		'agrinexus_section_cta',
		__( 'Optional. Leave empty to show the solid brand colour.', 'agrinexus' )
	);

	/* =====================================================================
	 * PAGE LINKS
	 *
	 * The header button, hero button, footer links and every in-page CTA read
	 * their destination from here. Point them at the real pages once created.
	 * ===================================================================== */

	$wp_customize->add_section(
		'agrinexus_section_links',
		array(
			'title'       => __( 'Call-to-Action Links', 'agrinexus' ),
			'description' => __( 'Button labels and the pages they point to. Until a page is chosen, the buttons fall back to a sensible URL.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 30,
		)
	);

	agrinexus_add_text_setting(
		$wp_customize,
		'agrinexus_cta_primary_label',
		__( 'Primary button label', 'agrinexus' ),
		'agrinexus_section_links',
		__( 'Book a Consultation', 'agrinexus' ),
		__( 'Used by the header, hero and footer primary buttons.', 'agrinexus' )
	);

	agrinexus_add_text_setting(
		$wp_customize,
		'agrinexus_cta_secondary_label',
		__( 'Secondary button label', 'agrinexus' ),
		'agrinexus_section_links',
		__( 'Partner With Us', 'agrinexus' ),
		__( 'Used by the secondary partnership buttons.', 'agrinexus' )
	);

	$wp_customize->add_setting(
		'agrinexus_consultation_page_id',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'agrinexus_consultation_page_id',
		array(
			'label'       => __( 'Consultation page', 'agrinexus' ),
			'description' => __( 'Destination of every primary button. Until a page is chosen, the button falls back to Our Services.', 'agrinexus' ),
			'section'     => 'agrinexus_section_links',
			'type'        => 'dropdown-pages',
		)
	);

	$wp_customize->add_setting(
		'agrinexus_partner_page_id',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'agrinexus_partner_page_id',
		array(
			'label'       => __( 'Partnership page', 'agrinexus' ),
			'description' => __( 'Target of every "Partner With Us" button. The partnership content lives on the Farmer Network page.', 'agrinexus' ),
			'section'     => 'agrinexus_section_links',
			'type'        => 'dropdown-pages',
		)
	);

	/* =====================================================================
	 * CONTACT DETAILS
	 *
	 * Every field defaults to empty. The front end renders only the details
	 * that have been filled in, so an unfilled field is invisible rather than
	 * broken. Nothing here is pre-populated: the brief supplies no contact
	 * information, and inventing a phone number or address is not acceptable.
	 * ===================================================================== */

	$wp_customize->add_section(
		'agrinexus_section_contact',
		array(
			'title'       => __( 'Contact Details', 'agrinexus' ),
			'description' => __( 'Leave a field empty and it is hidden from the website. Fill in only what the client has confirmed.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 40,
		)
	);

	$contact_fields = array(
		'agrinexus_contact_phone'    => array(
			'label'       => __( 'Telephone', 'agrinexus' ),
			'description' => __( 'Shown as a clickable call link. International format, e.g. +254 700 000 000.', 'agrinexus' ),
			'callback'    => 'agrinexus_sanitize_phone',
		),
		'agrinexus_contact_email'    => array(
			'label'       => __( 'Email address', 'agrinexus' ),
			'description' => __( 'Shown as a clickable mail link.', 'agrinexus' ),
			'callback'    => 'sanitize_email',
		),
		'agrinexus_contact_whatsapp' => array(
			'label'       => __( 'WhatsApp number', 'agrinexus' ),
			'description' => __( 'Digits with country code, e.g. +254 700 000 000. Creates a wa.me link.', 'agrinexus' ),
			'callback'    => 'agrinexus_sanitize_phone',
		),
		'agrinexus_contact_address'  => array(
			'label'       => __( 'Physical address', 'agrinexus' ),
			'description' => __( 'Street, town, country. Line breaks are preserved.', 'agrinexus' ),
			'callback'    => 'sanitize_textarea_field',
		),
		'agrinexus_contact_hours'    => array(
			'label'       => __( 'Business hours', 'agrinexus' ),
			'description' => __( 'Optional, e.g. Monday to Friday, 8am to 5pm EAT.', 'agrinexus' ),
			'callback'    => 'sanitize_text_field',
		),
	);

	foreach ( $contact_fields as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => '',
				'sanitize_callback' => $field['callback'],
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'       => $field['label'],
				'description' => $field['description'],
				'section'     => 'agrinexus_section_contact',
				'type'        => 'text',
			)
		);
	}

	/* =====================================================================
	 * SOCIAL PROFILES
	 *
	 * Brief §41 lists LinkedIn, Facebook, YouTube and WhatsApp. A profile with
	 * no URL is not rendered at all.
	 * ===================================================================== */

	$wp_customize->add_section(
		'agrinexus_section_social',
		array(
			'title'       => __( 'Social Profiles', 'agrinexus' ),
			'description' => __( 'Paste the full profile URL. An empty field hides that icon from the footer.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 50,
		)
	);

	$social_fields = array(
		'agrinexus_social_linkedin' => __( 'LinkedIn URL', 'agrinexus' ),
		'agrinexus_social_facebook' => __( 'Facebook URL', 'agrinexus' ),
		'agrinexus_social_youtube'  => __( 'YouTube URL', 'agrinexus' ),
	);

	foreach ( $social_fields as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'   => $label,
				'section' => 'agrinexus_section_social',
				'type'    => 'url',
			)
		);
	}

	/* =====================================================================
	 * HOMEPAGE PROJECTS
	 *
	 * The section is rendered by the [agrinexus_projects] shortcode placed in
	 * the Home page content. It appears only when at least one project is
	 * published. These settings hold its visible heading and introduction.
	 * ===================================================================== */

	$wp_customize->add_section(
		'agrinexus_section_home_projects',
		array(
			'title'       => __( 'Homepage Projects', 'agrinexus' ),
			'description' => __( 'Heading and introduction for the selected-projects section. The section appears only after at least one project is published under Projects.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 55,
		)
	);

	agrinexus_add_text_setting(
		$wp_customize,
		'agrinexus_home_projects_heading',
		__( 'Projects section heading', 'agrinexus' ),
		'agrinexus_section_home_projects',
		__( 'Selected Projects', 'agrinexus' )
	);

	agrinexus_add_textarea_setting(
		$wp_customize,
		'agrinexus_home_projects_intro',
		__( 'Projects section introduction', 'agrinexus' ),
		'agrinexus_section_home_projects',
		__( 'Selected work and results in sustainable mechanization, climate-smart agriculture, agribusiness, farmer organizations and agricultural innovation.', 'agrinexus' )
	);

	$wp_customize->add_setting(
		'agrinexus_home_projects_count',
		array(
			'default'           => 3,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'agrinexus_home_projects_count',
		array(
			'label'       => __( 'Number of projects', 'agrinexus' ),
			'description' => __( 'Between 1 and 6. Featured projects are shown first; otherwise the latest published projects are used.', 'agrinexus' ),
			'section'     => 'agrinexus_section_home_projects',
			'type'        => 'number',
			'input_attrs' => array(
				'min' => 1,
				'max' => 6,
			),
		)
	);

	/* =====================================================================
	 * FOOTER
	 *
	 * Tagline and motto are global wording, not page content, so they live in
	 * the Customizer. Menus and contact details are edited in their own
	 * WordPress screens and are read by the footer template directly.
	 * ===================================================================== */

	$wp_customize->add_section(
		'agrinexus_section_footer',
		array(
			'title'       => __( 'Footer', 'agrinexus' ),
			'description' => __( 'The tagline and motto shown beside the logo. Quick links, expertise links and legal links are managed in Appearance → Menus. Contact details come from the Contact Details section.', 'agrinexus' ),
			'panel'       => 'agrinexus_panel',
			'priority'    => 60,
		)
	);

	agrinexus_add_text_setting(
		$wp_customize,
		'agrinexus_logo_name',
		__( 'Fallback logo text — line 1', 'agrinexus' ),
		'agrinexus_section_footer',
		__( 'Agrinexus', 'agrinexus' ),
		__( 'Used only when no Custom Logo is set.', 'agrinexus' )
	);

	agrinexus_add_text_setting(
		$wp_customize,
		'agrinexus_logo_suffix',
		__( 'Fallback logo text — line 2', 'agrinexus' ),
		'agrinexus_section_footer',
		__( 'Resilience Limited', 'agrinexus' ),
		__( 'Used only when no Custom Logo is set.', 'agrinexus' )
	);

	agrinexus_add_textarea_setting(
		$wp_customize,
		'agrinexus_footer_tagline',
		__( 'Footer tagline', 'agrinexus' ),
		'agrinexus_section_footer',
		__( 'Building Resilient, Market-Oriented & Sustainable Agrifood Systems.', 'agrinexus' )
	);

	agrinexus_add_text_setting(
		$wp_customize,
		'agrinexus_footer_motto',
		__( 'Footer motto', 'agrinexus' ),
		'agrinexus_section_footer',
		__( 'Empowering the Boss of the Food Basket.', 'agrinexus' )
	);
}
add_action( 'customize_register', 'agrinexus_customize_register' );

/* =========================================================================
 * SETTING HELPERS
 * ========================================================================= */

/**
 * Register a single-line text setting and control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $key          Setting id.
 * @param string               $label        Control label.
 * @param string               $section      Section id.
 * @param string               $default      Default value.
 * @param string               $description  Optional control description.
 * @return void
 */
function agrinexus_add_text_setting( $wp_customize, $key, $label, $section, $default = '', $description = '' ) {
	$wp_customize->add_setting(
		$key,
		array(
			'default'           => $default,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		$key,
		array(
			'label'       => $label,
			'description' => $description,
			'section'     => $section,
			'type'        => 'text',
		)
	);
}

/**
 * Register a multi-line text setting and control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $key          Setting id.
 * @param string               $label        Control label.
 * @param string               $section      Section id.
 * @param string               $default      Default value.
 * @return void
 */
function agrinexus_add_textarea_setting( $wp_customize, $key, $label, $section, $default = '' ) {
	$wp_customize->add_setting(
		$key,
		array(
			'default'           => $default,
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);

	$wp_customize->add_control(
		$key,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => 'textarea',
		)
	);
}

/**
 * Register an image setting and control.
 *
 * Stores the attachment ID, which is what wp_get_attachment_image() needs for
 * srcset and lazy loading.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @param string               $key          Setting id.
 * @param string               $label        Control label.
 * @param string               $section      Section id.
 * @param string               $description  Optional control description.
 * @return void
 */
function agrinexus_add_image_setting( $wp_customize, $key, $label, $section, $description = '' ) {
	$wp_customize->add_setting(
		$key,
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			$key,
			array(
				'label'       => $label,
				'description' => $description,
				'section'     => $section,
				'mime_type'   => 'image',
			)
		)
	);
}

/* =========================================================================
 * SANITIZERS
 * ========================================================================= */

/**
 * Sanitize a phone or WhatsApp number.
 *
 * Keeps digits, a leading plus, spaces, hyphens, dots and parentheses so the
 * number displays the way the client wrote it. Everything else is stripped.
 *
 * @param string $value Raw input.
 * @return string
 */
function agrinexus_sanitize_phone( $value ) {
	$value = sanitize_text_field( (string) $value );

	return preg_replace( '/[^0-9+\s().-]/', '', $value );
}
