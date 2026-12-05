<?php
/**
 * Font Awesome 6.5.1 loader (Frontend + Block Editor) and [fa] shortcode.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'gxp_core_load_font_awesome' );
function gxp_core_load_font_awesome() {
	wp_enqueue_style(
		'font-awesome-6',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);
}

// Enqueue inside the iframe-based Block Editor canvas (WP 6.3+ / WP 7).
add_action( 'enqueue_block_assets', 'gxp_core_load_font_awesome_editor' );
function gxp_core_load_font_awesome_editor() {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_style(
		'font-awesome-6',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);
}

/**
 * [fa i="gift"] or [fa i="facebook" s="brands"]
 */
add_shortcode( 'fa', 'gxp_core_fa_shortcode' );
function gxp_core_fa_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'i' => '',
			's' => 'solid',
		),
		$atts
	);

	if ( empty( $atts['i'] ) ) {
		return '';
	}

	$prefix = 'fa-solid';
	if ( 'regular' === $atts['s'] ) {
		$prefix = 'fa-regular';
	} elseif ( 'brands' === $atts['s'] ) {
		$prefix = 'fa-brands';
	}

	return '<i class="' . esc_attr( $prefix ) . ' fa-' . esc_attr( $atts['i'] ) . '"></i>';
}
