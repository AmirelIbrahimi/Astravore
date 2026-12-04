<?php
/**
 * Plugin Name: Astravore Moon
 * Description: Fetches the current moon phase from FreeAstroAPI.
 * Version: 0.1.0
 * Text Domain: astravore-moon
 */

// Stop direct access to this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the current moon phase.
 *
 * The API key is read from the ASTRAVORE_MOON_API_KEY constant in wp-config.php,
 * so it never ends up in Git or in the browser.
 *
 * @return array|false The decoded API response, or false when it could not be fetched.
 */
function astravore_get_moon() {
	// Use the saved answer if there is one, so we don't call the API on every visit.
	$moon = get_transient( 'astravore_moon' );
	if ( false !== $moon ) {
		return $moon;
	}

	if ( ! defined( 'ASTRAVORE_MOON_API_KEY' ) ) {
		return false;
	}

	$response = wp_remote_get( 'https://api.freeastroapi.com/api/v1/moon/phase', array(
		'headers' => array( 'x-api-key' => ASTRAVORE_MOON_API_KEY ),
	) );

	// A failed request has an empty body, so this one check covers every failure.
	$moon = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( empty( $moon['phase']['name'] ) ) {
		return false;
	}

	set_transient( 'astravore_moon', $moon, HOUR_IN_SECONDS );

	return $moon;
}
