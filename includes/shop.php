<?php
/**
 * The shop's site at Eats All Over: its address, checked once when the owner connects it.
 *
 * @package EatsAllOver
 */

defined( 'ABSPATH' ) || exit;

/**
 * What the owner typed as an address: "fornata", "fornata.eatsallover.page", or a link to their own domain.
 *
 * @param string $typed Free text.
 * @return string "https://host", or empty when it is not an address.
 */
function eatsallover_origin( $typed ) {
	$typed = strtolower( trim( $typed ) );
	if ( preg_match( '/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/', $typed ) ) {
		$typed .= '.eatsallover.page';
	}
	$typed = preg_replace( '#^https?://#', '', $typed );
	$host  = wp_parse_url( 'https://' . $typed, PHP_URL_HOST );
	if ( ! is_string( $host ) || ! preg_match( '/^(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z][a-z0-9-]*[a-z0-9]$/', $host ) ) {
		return '';
	}
	return 'https://' . $host;
}

/**
 * Asks the address for its menu, to know it is a shop of Eats All Over and what it is called.
 *
 * @param string $origin "https://host".
 * @return string|WP_Error The shop's name. Errors: "unreachable" (no answer) or "not_found" (not a shop).
 */
function eatsallover_find_shop( $origin ) {
	$request = array(
		'timeout'             => 7,
		'limit_response_size' => 2 * MB_IN_BYTES,
		// WordPress puts this site's address in the default one: the check does not need it.
		'user-agent'          => 'EatsAllOver-WordPress/' . EATSALLOVER_VERSION,
	);
	$response = wp_safe_remote_get( $origin . '/embed', $request );
	if ( is_wp_error( $response ) ) {
		// Once more: a lost connection is usually only that.
		$response = wp_safe_remote_get( $origin . '/embed', $request );
	}
	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'unreachable' );
	}
	$status = wp_remote_retrieve_response_code( $response );
	if ( $status >= 500 ) {
		return new WP_Error( 'unreachable' );
	}
	$html = wp_remote_retrieve_body( $response );
	if ( 200 !== $status || false === strpos( $html, 'eats:height' ) ) {
		return new WP_Error( 'not_found' );
	}
	$name = '';
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'meta' ) ) {
		if ( 'og:title' === $tags->get_attribute( 'property' ) ) {
			$name = sanitize_text_field( (string) $tags->get_attribute( 'content' ) );
			break;
		}
	}
	return '' !== $name ? $name : (string) wp_parse_url( $origin, PHP_URL_HOST );
}
