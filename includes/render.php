<?php
/**
 * What visitors see: the order button (a link to the shop's site) and the menu (its page in a frame).
 * Nothing is loaded from Eats All Over until a page shows the menu.
 *
 * @package EatsAllOver
 */

defined( 'ABSPATH' ) || exit;

/**
 * A page of the shop's site, in the language of the page that links to it. The site falls back to its own
 * language when it does not have that one.
 *
 * @param string $path "/" or "/embed".
 * @return string
 */
function eatsallover_shop_url( $path ) {
	$language = strtolower( substr( determine_locale(), 0, 2 ) );
	return add_query_arg( 'lang', $language, eatsallover_settings()['origin'] . $path );
}

/**
 * The order button.
 *
 * @param string $label Text, or empty for the one in the settings.
 * @param string $extra Extra class.
 * @return string HTML, empty when no shop is connected.
 */
function eatsallover_button_html( $label = '', $extra = '' ) {
	$settings = eatsallover_settings();
	if ( '' === $settings['origin'] ) {
		return '';
	}
	wp_enqueue_style( 'eatsallover' );
	$label = '' !== $label ? $label : $settings['label'];
	$label = '' !== $label ? $label : __( 'Order online', 'eats-all-over' );
	return sprintf(
		'<a class="%1$s" href="%2$s" target="_blank" rel="noopener" style="%3$s">%4$s</a>',
		esc_attr( trim( 'eatsallover-button ' . $extra ) ),
		esc_url( eatsallover_shop_url( '/' ) ),
		esc_attr( '--eatsallover-bg:' . $settings['color'] . ';--eatsallover-text:' . eatsallover_text_color( $settings['color'] ) ),
		esc_html( $label )
	);
}

/**
 * The menu, as tall as it is (assets/menu.js). Without JavaScript it scrolls inside its frame.
 *
 * @return string HTML, empty when no shop is connected.
 */
function eatsallover_menu_html() {
	$settings = eatsallover_settings();
	if ( '' === $settings['origin'] ) {
		return '';
	}
	wp_enqueue_style( 'eatsallover' );
	wp_enqueue_script( 'eatsallover-menu' );
	/* translators: %s: name of the shop. */
	$title = sprintf( __( 'Menu of %s', 'eats-all-over' ), $settings['name'] );
	return sprintf(
		'<iframe class="eatsallover-menu" src="%1$s" title="%2$s" loading="lazy"></iframe>',
		esc_url( eatsallover_shop_url( '/embed' ) ),
		esc_attr( $title )
	);
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_register_style( 'eatsallover', EATSALLOVER_URL . 'assets/front.css', array(), EATSALLOVER_VERSION );
		wp_register_script( 'eatsallover-menu', EATSALLOVER_URL . 'assets/menu.js', array(), EATSALLOVER_VERSION, true );
		$settings = eatsallover_settings();
		if ( $settings['floating'] && '' !== $settings['origin'] ) {
			wp_enqueue_style( 'eatsallover' );
		}
	}
);

add_action(
	'wp_footer',
	function () {
		$settings = eatsallover_settings();
		if ( ! $settings['floating'] ) {
			return;
		}
		// Escaped where it is built.
		echo eatsallover_button_html( '', 'eatsallover-floating is-' . $settings['side'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	},
	5
);

add_shortcode(
	'eatsallover_button',
	function ( $attributes ) {
		$attributes = shortcode_atts( array( 'text' => '' ), $attributes, 'eatsallover_button' );
		return eatsallover_button_html( sanitize_text_field( $attributes['text'] ) );
	}
);

add_shortcode( 'eatsallover_menu', 'eatsallover_menu_html' );
