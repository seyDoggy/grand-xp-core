<?php
/**
 * Frontend Performance Optimizations:
 * 1. Disables MailPoet's ~60 frontend Google Fonts.
 * 2. Loads non-above-the-fold plugin & icon CSS asynchronously (eliminates render blocking).
 * 3. Preloads above-the-fold .ge-product-header / Cover hero images with fetchpriority="high".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. DISABLE MAILPOET FRONTEND GOOGLE FONTS
 */
add_filter( 'mailpoet_display_custom_fonts', '__return_false' );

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

/**
 * 2. DEFER NON-CRITICAL EXTERNAL & BELOW-THE-FOLD STYLESHEETS
 * Keeps theme CSS, core navigation, and cookie banner synchronous (zero FOUC/CLS).
 */
add_filter( 'style_loader_tag', 'gxp_core_defer_non_critical_styles', 20, 4 );
function gxp_core_defer_non_critical_styles( $html, $handle, $href, $media ) {
	if ( is_admin() ) {
		return $html;
	}

	$defer_handles = array(
		'font-awesome-6',
		'grw-public-main-css',
		'mailpoet_public',
		'popup-maker-site',
		'pgc-simply-gallery-plugin-lightbox-style',
		'cmplz-general',
	);

	if ( ! in_array( $handle, $defer_handles, true ) ) {
		return $html;
	}

	// Avoid double-transforming if another optimizer already made it async.
	if ( false !== strpos( $html, 'onload=' ) ) {
		return $html;
	}

	$async = sprintf(
		"<link rel='stylesheet' id='%s-css' href='%s' media='print' onload=\"this.onload=null;this.media='all'\" />\n<noscript>%s</noscript>\n",
		esc_attr( $handle ),
		esc_url( $href ),
		trim( $html )
	);

	return $async;
}

/**
 * 3. AUTO-PRELOAD HERO LCP IMAGES (.ge-product-header & leading core/cover)
 * Discovers background-image heroes from parsed Gutenberg blocks and emits responsive
 * <link rel="preload" as="image" fetchpriority="high"> in <head>.
 */
add_action( 'wp_head', 'gxp_core_preload_hero_images', 2 );
function gxp_core_preload_hero_images() {
	if ( is_admin() || ! is_singular( array( 'page', 'post' ) ) ) {
		return;
	}

	$post = get_queried_object();
	if ( ! ( $post instanceof WP_Post ) || empty( $post->post_content ) ) {
		return;
	}

	$blocks   = parse_blocks( $post->post_content );
	$preloads = array();
	$checked  = 0;

	foreach ( $blocks as $block ) {
		if ( empty( $block['blockName'] ) ) {
			continue;
		}
		++$checked;
		// Only inspect the first 3 top-level blocks (above-the-fold hero candidates).
		if ( $checked > 3 ) {
			break;
		}

		$attrs      = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
		$class_name = isset( $attrs['className'] ) ? (string) $attrs['className'] : '';
		$url        = '';

		// Case A: Group block with .ge-product-header background image.
		if ( 'core/group' === $block['blockName'] && false !== strpos( $class_name, 'ge-product-header' ) ) {
			if ( ! empty( $attrs['style']['background']['backgroundImage']['url'] ) ) {
				$url = $attrs['style']['background']['backgroundImage']['url'];
			} elseif ( ! empty( $attrs['style']['background']['backgroundImage']['id'] ) ) {
				$url = (string) wp_get_attachment_image_url( (int) $attrs['style']['background']['backgroundImage']['id'], 'full' );
			} elseif ( ! empty( $block['innerHTML'] ) && preg_match( '/background-image\s*:\s*url\((?:&apos;|&#039;|["\'])?([^"\')&]+)/i', $block['innerHTML'], $m ) ) {
				$url = $m[1];
			}
		}

		// Case B: Leading Cover block hero (common on newer blog posts).
		if ( empty( $url ) && 1 === $checked && 'core/cover' === $block['blockName'] && ! empty( $attrs['url'] ) ) {
			$url = $attrs['url'];
		}

		if ( empty( $url ) ) {
			continue;
		}

		$media = '';
		if ( false !== strpos( $class_name, 'hide-on-desktop' ) ) {
			$media = '(max-width: 781px)';
		} elseif ( false !== strpos( $class_name, 'hide-on-mobile' ) ) {
			$media = '(min-width: 782px)';
		}

		$preloads[ $url ] = $media;
	}

	foreach ( $preloads as $url => $media ) {
		if ( '' !== $media ) {
			printf(
				"<link rel=\"preload\" as=\"image\" href=\"%s\" media=\"%s\" fetchpriority=\"high\" />\n",
				esc_url( $url ),
				esc_attr( $media )
			);
		} else {
			printf(
				"<link rel=\"preload\" as=\"image\" href=\"%s\" fetchpriority=\"high\" />\n",
				esc_url( $url )
			);
		}
	}
}
