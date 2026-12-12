<?php
/**
 * Custom post types owned by the site, independent of the theme.
 *
 * @package Agrinexus_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Projects custom post type.
 *
 * Projects are ordinary WordPress records so an administrator can create,
 * edit, draft, publish and delete them without touching code. The archive is
 * disabled: the "Projects & Impact" page presents the records.
 *
 * @return void
 */
function agx_core_register_post_types() {
	$labels = array(
		'name'                  => _x( 'Projects', 'Post type general name', 'agrinexus-core' ),
		'singular_name'         => _x( 'Project', 'Post type singular name', 'agrinexus-core' ),
		'menu_name'             => _x( 'Projects', 'Admin menu text', 'agrinexus-core' ),
		'name_admin_bar'        => _x( 'Project', 'Add new on toolbar', 'agrinexus-core' ),
		'add_new'               => __( 'Add New', 'agrinexus-core' ),
		'add_new_item'          => __( 'Add New Project', 'agrinexus-core' ),
		'new_item'              => __( 'New Project', 'agrinexus-core' ),
		'edit_item'             => __( 'Edit Project', 'agrinexus-core' ),
		'view_item'             => __( 'View Project', 'agrinexus-core' ),
		'all_items'             => __( 'All Projects', 'agrinexus-core' ),
		'search_items'          => __( 'Search Projects', 'agrinexus-core' ),
		'not_found'             => __( 'No projects found.', 'agrinexus-core' ),
		'not_found_in_trash'    => __( 'No projects found in Trash.', 'agrinexus-core' ),
		'featured_image'        => __( 'Project photograph', 'agrinexus-core' ),
		'set_featured_image'    => __( 'Set project photograph', 'agrinexus-core' ),
		'remove_featured_image' => __( 'Remove project photograph', 'agrinexus-core' ),
		'use_featured_image'    => __( 'Use as project photograph', 'agrinexus-core' ),
		'archives'              => __( 'Project archives', 'agrinexus-core' ),
		'item_published'        => __( 'Project published.', 'agrinexus-core' ),
		'item_updated'          => __( 'Project updated.', 'agrinexus-core' ),
	);

	register_post_type(
		'agx_project',
		array(
			'labels'             => $labels,
			'description'        => __( 'Company, partnership and founder-engagement project records.', 'agrinexus-core' ),
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_admin_bar'  => true,
			'show_in_rest'       => true,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-portfolio',
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
			'hierarchical'       => false,
			'has_archive'        => false,
			'rewrite'            => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'query_var'          => true,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);
}
add_action( 'init', 'agx_core_register_post_types' );
