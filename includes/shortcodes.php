<?php
/**
 * Utility Shortcodes: [copyright] and [safe_email].
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'copyright', 'gxp_core_copyright_year_shortcode' );
function gxp_core_copyright_year_shortcode() {
	return '&copy; ' . wp_date( 'Y' );
}

add_shortcode( 'safe_email', 'gxp_core_safe_email_shortcode' );
function gxp_core_safe_email_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'address' => '',
		),
		$atts
	);

	$email = sanitize_email( $atts['address'] );
	if ( empty( $email ) ) {
		return '';
	}

	$obfuscated = antispambot( $email );
	return '<a href="mailto:' . $obfuscated . '">' . $obfuscated . '</a>';
}
