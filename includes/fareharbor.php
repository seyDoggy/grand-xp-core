<?php
/**
 * FareHarbor Integration:
 * 1. Lazy-loads FareHarbor API v1 on first user interaction.
 * 2. Provides [fareharbor] and [lightframe] shortcode shims.
 * 3. Provides shared helper for per-page Header CTA resolution.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_footer', 'gxp_core_lazy_load_fh_api' );
function gxp_core_lazy_load_fh_api() {
	?>
	<script>
	(function() {
		var fhLoaded = false;
		var loadFH = function() {
			if (fhLoaded) return;
			fhLoaded = true;
			var script = document.createElement('script');
			script.src = 'https://fareharbor.com/embeds/api/v1/?autolightframe=yes';
			script.async = true;
			document.body.appendChild(script);

			window.removeEventListener('scroll', loadFH);
			window.removeEventListener('mousemove', loadFH);
			window.removeEventListener('touchstart', loadFH);
			window.removeEventListener('keydown', loadFH);
		};

		window.addEventListener('scroll', loadFH, {passive: true, once: true});
		window.addEventListener('mousemove', loadFH, {passive: true, once: true});
		window.addEventListener('touchstart', loadFH, {passive: true, once: true});
		window.addEventListener('keydown', loadFH, {passive: true, once: true});
	})();
	</script>
	<?php
}

/**
 * Resolve current post/page ID safely.
 */
function gxp_core_get_current_id() {
	$id = get_queried_object_id();
	if ( empty( $id ) ) {
		global $post;
		if ( isset( $post ) && isset( $post->ID ) ) {
			$id = $post->ID;
		}
	}
	return (int) $id;
}

/**
 * Determine whether the Header CTA should display on the current request.
 */
function gxp_core_should_show_header_cta() {
	$current_id = gxp_core_get_current_id();

	if ( $current_id ) {
		$custom_url = esc_url_raw( trim( (string) get_post_meta( $current_id, 'ge_header_cta_url', true ) ) );
		$item_id    = get_post_meta( $current_id, 'fh_item_id', true );
		$flow_id    = get_post_meta( $current_id, 'fh_flow_id', true );
		if ( ! empty( $custom_url ) || ! empty( $item_id ) || ! empty( $flow_id ) ) {
			return true;
		}
		if ( get_post_meta( $current_id, 'ge_hide_header_cta', true ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Return resolved Header CTA link, optional FareHarbor onclick handler, and label.
 */
function gxp_core_get_header_cta_config() {
	if ( ! gxp_core_should_show_header_cta() ) {
		return null;
	}

	$current_id  = gxp_core_get_current_id();
	$custom_url  = $current_id ? esc_url_raw( trim( (string) get_post_meta( $current_id, 'ge_header_cta_url', true ) ) ) : '';
	$item_id     = $current_id ? get_post_meta( $current_id, 'fh_item_id', true ) : '';
	$flow_id     = $current_id ? get_post_meta( $current_id, 'fh_flow_id', true ) : '';
	$custom_text = $current_id ? get_post_meta( $current_id, 'fh_cta_text', true ) : '';

	$cta_text = 'Book Your Adventure';
	$fh_url   = 'https://fareharbor.com/embeds/book/grand-experiences/?full-items=yes&flow=1495255';
	$fh_click = "return !(window.FH && FH.open({ shortname: 'grand-experiences', fallback: 'simple', fullItems: 'yes', flow: 1495255, view: 'items' }));";

	if ( ! empty( $custom_url ) ) {
		$fh_url   = $custom_url;
		$fh_click = '';
	} elseif ( ! empty( $item_id ) ) {
		$cta_text = 'Book This Trip';
		$fh_url   = 'https://fareharbor.com/embeds/book/grand-experiences/items/' . rawurlencode( $item_id ) . '/?full-items=yes';
		$fh_click = "return !(window.FH && FH.open({ shortname: 'grand-experiences', fallback: 'simple', fullItems: 'yes', view: { item: " . absint( $item_id ) . " } }));";
	} elseif ( ! empty( $flow_id ) ) {
		$fh_url   = 'https://fareharbor.com/embeds/book/grand-experiences/?full-items=yes&flow=' . rawurlencode( $flow_id );
		$fh_click = "return !(window.FH && FH.open({ shortname: 'grand-experiences', fallback: 'simple', fullItems: 'yes', flow: " . absint( $flow_id ) . ", view: 'items' }));";
	}

	if ( ! empty( $custom_text ) ) {
		$cta_text = $custom_text;
	}

	return array(
		'text'    => $cta_text,
		'url'     => $fh_url,
		'onclick' => $fh_click,
	);
}

add_shortcode( 'fareharbor', 'gxp_core_fh_shortcode_shim' );
add_shortcode( 'lightframe', 'gxp_core_fh_shortcode_shim' );
function gxp_core_fh_shortcode_shim( $atts, $content = 'Book Now' ) {
	$atts = shortcode_atts(
		array(
			'shortname'  => 'grand-experiences',
			'item'       => '',
			'view_item'  => '',
			'flow'       => '',
			'full_items' => 'no',
			'fallback'   => 'simple',
			'class'      => 'button',
		),
		$atts
	);

	$item_id = ! empty( $atts['item'] ) ? $atts['item'] : $atts['view_item'];

	$url       = 'https://fareharbor.com/embeds/book/' . rawurlencode( $atts['shortname'] ) . '/';
	$js_config = "shortname: '" . esc_js( $atts['shortname'] ) . "'";

	if ( ! empty( $item_id ) ) {
		$url       .= 'items/' . rawurlencode( $item_id ) . '/';
		$js_config .= ', view: { item: ' . absint( $item_id ) . ' }';
	} elseif ( ! empty( $atts['flow'] ) ) {
		$url       .= '?flow=' . rawurlencode( $atts['flow'] );
		$js_config .= ', flow: ' . absint( $atts['flow'] ) . ", view: 'items'";
	} else {
		$js_config .= ", view: 'items'";
	}

	if ( 'yes' === $atts['full_items'] ) {
		$url        = add_query_arg( 'full-items', 'yes', $url );
		$js_config .= ", fullItems: 'yes'";
	}

	$js_config .= ", fallback: '" . esc_js( $atts['fallback'] ) . "'";
	$onclick    = 'return !(window.FH && FH.open({ ' . $js_config . ' }));';

	return '<a href="' . esc_url( $url ) . '" onclick="' . esc_attr( $onclick ) . '" class="' . esc_attr( $atts['class'] ) . '">' . do_shortcode( $content ) . '</a>';
}
