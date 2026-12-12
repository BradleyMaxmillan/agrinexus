<?php
/**
 * Editable project fields.
 *
 * Every field is registered in the REST API and edited through a native meta
 * box, so an administrator can maintain project records in the WordPress
 * dashboard. Attribution is a first-class field because the project must never
 * present a founder's previous employment as a company contract.
 *
 * @package Agrinexus_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Allowed attribution tiers.
 *
 * @return array<string,string>
 */
function agx_core_attribution_options() {
	return array(
		'company'             => __( 'Company-delivered assignment', 'agrinexus-core' ),
		'partnership'         => __( 'Partnership / team engagement', 'agrinexus-core' ),
		'founder_individual'  => __( 'Founder individual engagement', 'agrinexus-core' ),
		'previous_employment' => __( 'Previous employment / experience (not a company contract)', 'agrinexus-core' ),
	);
}

/**
 * Project field definitions used by registration, rendering and saving.
 *
 * @return array<string,array<string,mixed>>
 */
function agx_core_project_fields() {
	return array(
		'client'        => array(
			'label' => __( 'Client / partner(s)', 'agrinexus-core' ),
			'type'  => 'text',
			'help'  => __( 'Name the commissioning client and any delivery partners exactly as approved.', 'agrinexus-core' ),
		),
		'geography'     => array(
			'label' => __( 'Country / geography', 'agrinexus-core' ),
			'type'  => 'text',
			'help'  => __( 'For example: Kenya; Kenya and Rwanda.', 'agrinexus-core' ),
		),
		'role'          => array(
			'label' => __( 'Role', 'agrinexus-core' ),
			'type'  => 'text',
			'help'  => __( 'The role Agrinexus or the named expert held on the assignment.', 'agrinexus-core' ),
		),
		'period'        => array(
			'label' => __( 'Project period', 'agrinexus-core' ),
			'type'  => 'text',
			'help'  => __( 'Optional. For example: 2021–2023. Leave blank when the client has not supplied a period.', 'agrinexus-core' ),
		),
		'attribution'   => array(
			'label'   => __( 'Attribution tier', 'agrinexus-core' ),
			'type'    => 'select',
			'options' => agx_core_attribution_options(),
			'help'    => __( 'Required for publication. Never describe founder previous employment as a company contract.', 'agrinexus-core' ),
		),
		'display_order' => array(
			'label' => __( 'Display order', 'agrinexus-core' ),
			'type'  => 'number',
			'help'  => __( 'Lower numbers appear first. Leave blank to use the publication date.', 'agrinexus-core' ),
		),
		'featured'      => array(
			'label' => __( 'Feature on the homepage', 'agrinexus-core' ),
			'type'  => 'checkbox',
			'help'  => __( 'Only featured projects are eligible for the homepage selection.', 'agrinexus-core' ),
		),
		'results'       => array(
			'label' => __( 'Verified results', 'agrinexus-core' ),
			'type'  => 'textarea',
			'help'  => __( 'One result per line, two to four lines. Publish only results the client has verified.', 'agrinexus-core' ),
		),
		'case_study_url' => array(
			'label' => __( 'Case-study URL', 'agrinexus-core' ),
			'type'  => 'url',
			'help'  => __( 'Optional. Link to an approved longer case study where one exists.', 'agrinexus-core' ),
		),
	);
}

/**
 * Build the meta key for a field.
 *
 * @param string $field Field key.
 * @return string
 */
function agx_core_meta_key( $field ) {
	return '_agx_' . $field;
}

/**
 * Register project meta so it is available to the REST API and sanitised on save.
 *
 * @return void
 */
function agx_core_register_project_meta() {
	foreach ( agx_core_project_fields() as $field => $config ) {
		$type = 'string';

		if ( 'number' === $config['type'] ) {
			$type = 'integer';
		} elseif ( 'checkbox' === $config['type'] ) {
			$type = 'boolean';
		}

		register_post_meta(
			'agx_project',
			agx_core_meta_key( $field ),
			array(
				'type'              => $type,
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => static function ( $value ) use ( $config ) {
					if ( 'number' === $config['type'] ) {
						return absint( $value );
					}

					if ( 'checkbox' === $config['type'] ) {
						return (bool) $value;
					}

					if ( 'select' === $config['type'] ) {
						$value = sanitize_key( $value );
						if ( 'founder' === $value ) {
							$value = 'founder_individual';
						}
						return array_key_exists( $value, $config['options'] ) ? $value : '';
					}

					if ( 'textarea' === $config['type'] ) {
						return sanitize_textarea_field( $value );
					}

					if ( 'url' === $config['type'] ) {
						return esc_url_raw( $value );
					}

					return sanitize_text_field( $value );
				},
				'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'agx_core_register_project_meta' );

/**
 * Register the project details meta box.
 *
 * @return void
 */
function agx_core_add_project_meta_boxes() {
	add_meta_box(
		'agx-core-project-details',
		__( 'Project details', 'agrinexus-core' ),
		'agx_core_render_project_details_box',
		'agx_project',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_agx_project', 'agx_core_add_project_meta_boxes' );

/**
 * Render the project details meta box.
 *
 * @param WP_Post $post Current project.
 * @return void
 */
function agx_core_render_project_details_box( $post ) {
	wp_nonce_field( 'agx_core_project_meta', 'agx_core_project_meta_nonce' );

	$fields = agx_core_project_fields();

	foreach ( $fields as $field => $config ) {
		$key   = agx_core_meta_key( $field );
		$value = get_post_meta( $post->ID, $key, true );

		echo '<p class="agx-core-field">';

		if ( 'checkbox' === $config['type'] ) {
			printf(
				'<label><input type="checkbox" name="%1$s" value="1" %2$s /> %3$s</label>',
				esc_attr( $key ),
				checked( (bool) $value, true, false ),
				esc_html( $config['label'] )
			);
		} else {
			printf(
				'<label for="%1$s"><strong>%2$s</strong></label><br />',
				esc_attr( $key ),
				esc_html( $config['label'] )
			);

			if ( 'select' === $config['type'] ) {
				printf( '<select id="%1$s" name="%1$s">', esc_attr( $key ) );
				printf( '<option value="">%s</option>', esc_html__( '— Select attribution —', 'agrinexus-core' ) );
				foreach ( $config['options'] as $option_value => $option_label ) {
					printf(
						'<option value="%1$s" %2$s>%3$s</option>',
						esc_attr( $option_value ),
						selected( $value, $option_value, false ),
						esc_html( $option_label )
					);
				}
				echo '</select>';
			} elseif ( 'textarea' === $config['type'] ) {
				printf(
					'<textarea id="%1$s" name="%1$s" rows="6" class="large-text code">%2$s</textarea>',
					esc_attr( $key ),
					esc_textarea( $value )
				);
			} elseif ( 'number' === $config['type'] ) {
				printf(
					'<input type="number" id="%1$s" name="%1$s" value="%2$s" min="0" step="1" class="small-text" />',
					esc_attr( $key ),
					esc_attr( '' === $value ? '' : (string) $value )
				);
			} elseif ( 'url' === $config['type'] ) {
				printf(
					'<input type="url" id="%1$s" name="%1$s" value="%2$s" class="large-text" placeholder="https://" />',
					esc_attr( $key ),
					esc_attr( $value )
				);
			} else {
				printf(
					'<input type="text" id="%1$s" name="%1$s" value="%2$s" class="large-text" />',
					esc_attr( $key ),
					esc_attr( $value )
				);
			}
		}

		if ( ! empty( $config['help'] ) ) {
			printf( '<br /><span class="description">%s</span>', esc_html( $config['help'] ) );
		}

		echo '</p>';
	}
}

/**
 * Save project meta from the meta box.
 *
 * @param int $post_id Project ID.
 * @return void
 */
function agx_core_save_project_meta( $post_id ) {
	if ( ! isset( $_POST['agx_core_project_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['agx_core_project_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'agx_core_project_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( 'agx_project' !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = agx_core_project_fields();

	foreach ( $fields as $field => $config ) {
		$key = agx_core_meta_key( $field );

		if ( 'checkbox' === $config['type'] ) {
			if ( isset( $_POST[ $key ] ) && '1' === sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ) {
				update_post_meta( $post_id, $key, '1' );
			} else {
				delete_post_meta( $post_id, $key );
			}
			continue;
		}

		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';

		if ( 'number' === $config['type'] ) {
			if ( '' === $raw ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, absint( $raw ) );
			}
			continue;
		}

		if ( 'textarea' === $config['type'] ) {
			$value = trim( sanitize_textarea_field( $raw ) );
		} elseif ( 'select' === $config['type'] ) {
			$value = sanitize_key( $raw );
			if ( 'founder' === $value ) {
				$value = 'founder_individual';
			}
			if ( '' !== $value && ! array_key_exists( $value, $config['options'] ) ) {
				$value = '';
			}
		} elseif ( 'url' === $config['type'] ) {
			$value = esc_url_raw( $raw );
		} else {
			$value = sanitize_text_field( $raw );
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_agx_project', 'agx_core_save_project_meta' );

/**
 * Add attribution and featured columns to the Projects list.
 *
 * @param array<string,string> $columns Existing columns.
 * @return array<string,string>
 */
function agx_core_project_columns( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['agx_attribution'] = __( 'Attribution', 'agrinexus-core' );
			$new['agx_featured']    = __( 'Featured', 'agrinexus-core' );
		}
	}

	return $new;
}
add_filter( 'manage_agx_project_posts_columns', 'agx_core_project_columns' );

/**
 * Render custom project columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Project ID.
 * @return void
 */
function agx_core_render_project_column( $column, $post_id ) {
	if ( 'agx_attribution' === $column ) {
		$tier    = get_post_meta( $post_id, '_agx_attribution', true );
		$options = agx_core_attribution_options();

		if ( isset( $options[ $tier ] ) ) {
			echo esc_html( $options[ $tier ] );
		} else {
			echo '<em>' . esc_html__( 'Not set', 'agrinexus-core' ) . '</em>';
		}
	}

	if ( 'agx_featured' === $column ) {
		echo get_post_meta( $post_id, '_agx_featured', true ) ? esc_html__( 'Yes', 'agrinexus-core' ) : '—';
	}
}
add_action( 'manage_agx_project_posts_custom_column', 'agx_core_render_project_column', 10, 2 );
