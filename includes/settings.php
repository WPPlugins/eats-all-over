<?php
/**
 * The plugin's settings: one option, always read through eatsallover_settings().
 *
 * @package EatsAllOver
 */

defined( 'ABSPATH' ) || exit;

/**
 * The settings with their defaults.
 *
 * @return array{origin:string,name:string,floating:bool,side:string,label:string,color:string,page:int}
 */
function eatsallover_settings() {
	$saved    = get_option( 'eatsallover_settings', array() );
	$defaults = array(
		'origin'   => '',      // The shop's site, "https://fornata.eatsallover.page". Empty: not connected.
		'name'     => '',      // The shop's name, as its site gives it.
		'floating' => true,    // The order button on every page.
		'side'     => 'right', // Corner of the floating button.
		'label'    => '',      // Empty: "Order online" in the language of the page.
		'color'    => '#1a1714',
		'page'     => 0,       // The menu page created from the settings.
	);
	return array_merge( $defaults, is_array( $saved ) ? $saved : array() );
}

/**
 * Saves some settings and keeps the rest.
 *
 * @param array $changes Settings to change, already sanitized.
 */
function eatsallover_update_settings( array $changes ) {
	update_option( 'eatsallover_settings', array_merge( eatsallover_settings(), $changes ) );
}

/**
 * Black or white text, whichever reads better on a color.
 *
 * @param string $color Hex color of six digits.
 * @return string
 */
function eatsallover_text_color( $color ) {
	$light = array();
	foreach ( array( 1, 3, 5 ) as $at ) {
		$channel = hexdec( substr( $color, $at, 2 ) ) / 255;
		$light[] = $channel <= 0.04045 ? $channel / 12.92 : pow( ( $channel + 0.055 ) / 1.055, 2.4 );
	}
	$luminance = 0.2126 * $light[0] + 0.7152 * $light[1] + 0.0722 * $light[2];
	return $luminance > 0.179 ? '#000000' : '#ffffff';
}
