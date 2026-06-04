<?php
/**
 * Theme functions.
 *
 * @package Hilite
 */

if ( ! function_exists( 'hilite_setup' ) ) {
	/**
	 * Sets up theme defaults and editor features.
	 */
	function hilite_setup() {
		load_theme_textdomain( 'hilite', get_template_directory() . '/languages' );

		add_theme_support( 'wp-block-styles' );
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'hilite_setup' );
