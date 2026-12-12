<?php
/**
 * Navigation walker.
 *
 * Extends Walker_Nav_Menu to produce accessible markup for a two-level menu:
 * a button that toggles the submenu, aria-expanded state, and a chevron that
 * is decorative only. WordPress's default walker outputs a plain <ul> with no
 * toggle, which is unusable by keyboard and screen readers on mobile.
 *
 * @package Agrinexus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Accessible two-level navigation walker.
 */
class Agrinexus_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Start a submenu level.
	 *
	 * @param string   $output Passed by reference.
	 * @param int      $depth  Current depth.
	 * @param stdClass $args   Menu arguments.
	 * @return void
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent = str_repeat( "\t", $depth );

		$output .= "\n{$indent}<ul class=\"agx-submenu\" data-depth=\"" . ( (int) $depth + 1 ) . "\">\n";
	}

	/**
	 * End a submenu level.
	 *
	 * @param string   $output Passed by reference.
	 * @param int      $depth  Current depth.
	 * @param stdClass $args   Menu arguments.
	 * @return void
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "{$indent}</ul>\n";
	}

	/**
	 * Start a menu item.
	 *
	 * @param string   $output Passed by reference.
	 * @param WP_Post  $item   Menu item object.
	 * @param int      $depth  Current depth.
	 * @param stdClass $args   Menu arguments.
	 * @param int      $id     Current item ID.
	 * @return void
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$indent = $depth ? str_repeat( "\t", $depth ) : '';

		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'agx-menu__item';
		$classes[] = 'menu-item-' . $item->ID;

		$has_children = in_array( 'menu-item-has-children', $classes, true );

		if ( $has_children ) {
			$classes[] = 'agx-menu__item--parent';
		}

		$class_names = implode( ' ', array_map( 'sanitize_html_class', array_filter( $classes ) ) );

		$output .= $indent . '<li class="' . esc_attr( $class_names ) . '">';

		/*
		 * Build the link. esc_url on the href, esc_html on the label: the menu
		 * label is editor-supplied content and must never be trusted as markup.
		 */
		$atts = array(
			'href'  => ! empty( $item->url ) ? $item->url : '',
			'class' => 'agx-menu__link',
		);

		if ( ! empty( $item->attr_title ) ) {
			$atts['title'] = $item->attr_title;
		}

		if ( ! empty( $item->target ) ) {
			$atts['target'] = $item->target;
		}

		if ( '_blank' === $item->target && empty( $item->xfn ) ) {
			$atts['rel'] = 'noopener noreferrer';
		} elseif ( ! empty( $item->xfn ) ) {
			$atts['rel'] = $item->xfn;
		}

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' === $value ) {
				continue;
			}
			$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
			$attributes .= ' ' . $attr . '="' . $value . '"';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$item_output  = isset( $args->before ) ? $args->before : '';
		$item_output .= '<a' . $attributes . '>';
		$item_output .= ( isset( $args->link_before ) ? $args->link_before : '' );
		$item_output .= esc_html( $title );
		$item_output .= ( isset( $args->link_after ) ? $args->link_after : '' );
		$item_output .= '</a>';

		/*
		 * The toggle is a real <button>, not a link with a click handler. That
		 * gives us native keyboard activation and correct screen reader
		 * semantics. aria-expanded is kept in sync by navigation.js.
		 */
		if ( $has_children ) {
			$item_output .= sprintf(
				'<button class="agx-submenu-toggle" type="button" aria-expanded="false" aria-label="%1$s"><span class="agx-chevron" aria-hidden="true"></span></button>',
				esc_attr(
					sprintf(
						/* translators: %s: menu item title. */
						__( 'Expand submenu for %s', 'agrinexus' ),
						wp_strip_all_tags( $title )
					)
				)
			);
		}

		$item_output .= isset( $args->after ) ? $args->after : '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}

	/**
	 * End a menu item.
	 *
	 * @param string   $output Passed by reference.
	 * @param WP_Post  $item   Menu item object.
	 * @param int      $depth  Current depth.
	 * @param stdClass $args   Menu arguments.
	 * @return void
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= "</li>\n";
	}
}
