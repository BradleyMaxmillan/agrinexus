<?php
/**
 * Knowledge Hub category archive.
 *
 * Uses the eight approved category taxonomy; the category name, description
 * and article count are editable in WordPress.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();

$term  = get_queried_object();
$count = ( $term instanceof WP_Term ) ? (int) $term->count : 0;
?>

<div class="agx-page-head">
	<div class="agx-container">
		<?php agrinexus_eyebrow( __( 'Knowledge Hub', 'agrinexus' ) ); ?>
		<h1><?php echo esc_html( single_cat_title( '', false ) ); ?></h1>
		<?php if ( $term instanceof WP_Term && $term->description ) : ?>
			<p><?php echo esc_html( $term->description ); ?></p>
		<?php endif; ?>
		<p class="agx-category-count">
			<?php
			if ( 0 === $count ) {
				esc_html_e( 'No articles in this category yet.', 'agrinexus' );
			} else {
				printf(
					/* translators: %s: article count. */
					esc_html( _n( '%s article', '%s articles', $count, 'agrinexus' ) ),
					esc_html( number_format_i18n( $count ) )
				);
			}
			?>
		</p>
	</div>
</div>

<section class="agx-section">
	<div class="agx-container">
		<div class="agx-category-toolbar">
			<a class="agx-article-back" href="<?php echo esc_url( agrinexus_knowledge_hub_url() ); ?>">
				<span aria-hidden="true">&larr;</span>
				<?php esc_html_e( 'All Knowledge Hub categories', 'agrinexus' ); ?>
			</a>
			<?php echo wp_kses_post( agrinexus_knowledge_category_nav( $term instanceof WP_Term ? (int) $term->term_id : 0 ) ); ?>
		</div>

		<?php
		get_template_part(
			'template-parts/loop',
			'grid',
			array(
				'empty' => __( 'No articles have been published in this category yet. Explore another Knowledge Hub category or check back soon.', 'agrinexus' ),
			)
		);
		?>
	</div>
</section>

<?php
get_footer();
