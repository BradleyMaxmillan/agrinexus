<?php
/**
 * Reusable block patterns for the client's repeated content layouts.
 *
 * Patterns give an administrator a consistent starting point in the block
 * editor without turning the site into a page builder. The content inside a
 * pattern is ordinary Gutenberg blocks and stays fully editable after insert.
 *
 * Page-specific copy lives in the page, not in these patterns. The placeholder
 * wording here is intentionally generic.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Agrinexus pattern category and patterns.
 *
 * @return void
 */
function agrinexus_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern_category(
		'agrinexus',
		array(
			'label' => __( 'Agrinexus', 'agrinexus' ),
		)
	);

	$placeholder_image = esc_url( get_theme_file_uri( 'assets/img/placeholder-4x3.svg' ) );

	register_block_pattern(
		'agrinexus/expertise-area',
		array(
			'title'       => __( 'Expertise area', 'agrinexus' ),
			'description' => __( 'A strategic expertise area: heading, strapline, summary and a list of technical expertise. Use once per area on What We Do, and set an anchor in the block settings so footer links can target it.', 'agrinexus' ),
			'categories'  => array( 'agrinexus' ),
			'content'     => '<!-- wp:group {"className":"agx-expertise"} -->
<div class="wp-block-group agx-expertise"><!-- wp:group {"className":"agx-expertise__intro"} -->
<div class="wp-block-group agx-expertise__intro"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Expertise area title</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"agx-expertise__strapline"} -->
<p class="agx-expertise__strapline">One-sentence strapline for this area.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"agx-expertise__detail"} -->
<div class="wp-block-group agx-expertise__detail"><!-- wp:paragraph -->
<p>Short paragraph explaining the area, who it helps and the practical value it delivers.</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Technical expertise</h3>
<!-- /wp:heading --><!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item --><li>First area of technical expertise</li><!-- /wp:list-item --><!-- wp:list-item --><li>Second area of technical expertise</li><!-- /wp:list-item --><!-- wp:list-item --><li>Third area of technical expertise</li><!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'agrinexus/service-category',
		array(
			'title'       => __( 'Service category', 'agrinexus' ),
			'description' => __( 'A service category: heading and strapline on the left, a Services list on the right. Use once per category on Our Services, and set an anchor in the block settings where footer links need to target it.', 'agrinexus' ),
			'categories'  => array( 'agrinexus' ),
			'content'     => '<!-- wp:group {"className":"agx-service-detail"} -->
<div class="wp-block-group agx-service-detail"><!-- wp:group {"className":"agx-service-detail__intro"} -->
<div class="wp-block-group agx-service-detail__intro"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Service category title</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"agx-service__strapline"} -->
<p class="agx-service__strapline">One-sentence strapline for this service category.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"agx-service-detail__list"} -->
<div class="wp-block-group agx-service-detail__list"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Services</h3>
<!-- /wp:heading --><!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item --><li>First service</li><!-- /wp:list-item --><!-- wp:list-item --><li>Second service</li><!-- /wp:list-item --><!-- wp:list-item --><li>Third service</li><!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'agrinexus/cta-band',
		array(
			'title'       => __( 'Call-to-action band', 'agrinexus' ),
			'description' => __( 'A closing call to action with a heading, short paragraph and two buttons.', 'agrinexus' ),
			'categories'  => array( 'agrinexus' ),
			'content'     => '<!-- wp:group {"className":"agx-cta-inline"} -->
<div class="wp-block-group agx-cta-inline"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Let\'s work together</h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p>Describe the next step you want the reader to take.</p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/our-services/#consultation">Book a Consultation</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/farmer-network/">Partner With Us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'agrinexus/section-heading',
		array(
			'title'       => __( 'Section heading', 'agrinexus' ),
			'description' => __( 'An eyebrow label, section heading and short introduction. Use at the start of a major page section.', 'agrinexus' ),
			'categories'  => array( 'agrinexus' ),
			'content'     => '<!-- wp:group {"className":"agx-section-head"} -->
<div class="wp-block-group agx-section-head"><!-- wp:paragraph {"className":"agx-eyebrow"} -->
<p class="agx-eyebrow"><span class="agx-eyebrow__rule" aria-hidden="true"></span>Section label</p>
<!-- /wp:paragraph --><!-- wp:heading -->
<h2 class="wp-block-heading">Section heading</h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p>One or two sentences that introduce this section and explain why it matters.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'agrinexus/image-text',
		array(
			'title'       => __( 'Image and text', 'agrinexus' ),
			'description' => __( 'A two-column image and text block. Replace the neutral placeholder with an approved photograph and edit the copy.', 'agrinexus' ),
			'categories'  => array( 'agrinexus' ),
			'content'     => '<!-- wp:group {"className":"agx-split"} -->
<div class="wp-block-group agx-split"><!-- wp:image {"className":"agx-split__media"} -->
<figure class="wp-block-image agx-split__media"><img src="' . $placeholder_image . '" alt="Placeholder image. Replace with an approved photograph."/></figure>
<!-- /wp:image --><!-- wp:group {"className":"agx-split__body"} -->
<div class="wp-block-group agx-split__body"><!-- wp:heading -->
<h2 class="wp-block-heading">Image and text heading</h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p>Explain the work, approach or result shown in the image. Keep the paragraph short and concrete.</p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/about/">Learn more</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'agrinexus/metric-row',
		array(
			'title'       => __( 'Metric row', 'agrinexus' ),
			'description' => __( 'Three editable metrics with labels. Use only verified figures.', 'agrinexus' ),
			'categories'  => array( 'agrinexus' ),
			'content'     => '<!-- wp:group {"className":"agx-metrics"} -->
<div class="wp-block-group agx-metrics"><!-- wp:group {"className":"agx-metric"} -->
<div class="wp-block-group agx-metric"><!-- wp:paragraph {"className":"agx-metric__value"} -->
<p class="agx-metric__value">00</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"agx-metric__label"} -->
<p class="agx-metric__label">Metric label</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"agx-metric"} -->
<div class="wp-block-group agx-metric"><!-- wp:paragraph {"className":"agx-metric__value"} -->
<p class="agx-metric__value">00</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"agx-metric__label"} -->
<p class="agx-metric__label">Metric label</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"agx-metric"} -->
<div class="wp-block-group agx-metric"><!-- wp:paragraph {"className":"agx-metric__value"} -->
<p class="agx-metric__value">00</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"agx-metric__label"} -->
<p class="agx-metric__label">Metric label</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'agrinexus_register_block_patterns' );
