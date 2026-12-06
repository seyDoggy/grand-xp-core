<?php
/**
 * Frontend Performance Tweaks:
 * Prevents MailPoet from loading ~60 external Google Fonts on frontend pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Official MailPoet filter to disable third-party Google Fonts loading.
add_filter( 'mailpoet_display_custom_fonts', '__return_false' );

// Defensive dequeue for any mailpoet_custom_fonts_* handles on the frontend.
add_action( 'wp_enqueue_scripts', 'gxp_core_dequeue_mailpoet_fonts', 999 );
add_action( 'wp_print_styles', 'gxp_core_dequeue_mailpoet_fonts', 999 );
function gxp_core_dequeue_mailpoet_fonts() {
	if ( is_admin() ) {
		return;
	}

	global $wp_styles;
	if ( ! ( $wp_styles instanceof WP_Styles ) ) {
		return;
	}

	foreach ( (array) $wp_styles->queue as $handle ) {
		if ( 0 === strpos( $handle, 'mailpoet_custom_fonts' ) ) {
			wp_dequeue_style( $handle );
			wp_deregister_style( $handle );
		}
	}
}
