<?php
/**
 * Custom markup for the "Follow us" menu (theme location: follow-us).
 *
 * The label is taken from the menu item's "Title Attribute" field
 * (Appearance > Menus > Screen Options > Title Attribute).
 */

function annav_is_social_menu( $args ) {
	return isset( $args->theme_location ) && 'follow-us' === $args->theme_location;
}

// <li class="foot-navlist--social_item">
add_filter( 'nav_menu_css_class', 'annav_social_menu_item_class', 10, 3 );
function annav_social_menu_item_class( $classes, $item, $args ) {
	return annav_is_social_menu( $args ) ? array( 'foot-navlist--social_item' ) : $classes;
}

add_filter( 'nav_menu_item_id', 'annav_social_menu_item_id', 10, 3 );
function annav_social_menu_item_id( $id, $item, $args ) {
	return annav_is_social_menu( $args ) ? '' : $id;
}

// <a class="foot-navlist--social_link strong">, title is printed as the label instead
add_filter( 'nav_menu_link_attributes', 'annav_social_menu_link_attributes', 10, 3 );
function annav_social_menu_link_attributes( $atts, $item, $args ) {
	if ( annav_is_social_menu( $args ) ) {
		$atts['class'] = 'foot-navlist--social_link strong';
		unset( $atts['title'] );
	}
	return $atts;
}

// <span class="foot-navlist--social_label strong"> before the link
add_filter( 'walker_nav_menu_start_el', 'annav_social_menu_label', 10, 4 );
function annav_social_menu_label( $item_output, $item, $depth, $args ) {
	if ( annav_is_social_menu( $args ) && ! empty( $item->attr_title ) ) {
		$label       = '<span class="foot-navlist--social_label strong">' . esc_html( $item->attr_title ) . '</span>';
		$item_output = $label . $item_output;
	}
	return $item_output;
}
