<?php
/**
 * Archive template (categories, tags, dates, custom taxonomies).
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="agx-page-head">
	<div class="agx-container">
		<?php agrinexus_eyebrow( __( 'Knowledge Hub', 'agrinexus' ) ); ?>
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<p>', '</p>' ); ?>
	</div>
</div>

<section class="agx-section">
	<div class="agx-container">

		<?php
		get_template_part(
			'template-parts/loop',
			'grid',
			array(
				'empty' => __( 'No articles in this collection yet.', 'agrinexus' ),
			)
		);
		?>

	</div>
</section>

<?php
get_footer();
