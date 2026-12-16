<?php
/**
 * Zero-dependency CLI assertion test suite for Grand-XP Core Functionality.
 *
 * Usage:
 *   php -d zend.assertions=1 tests/run-tests.php
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

if ( '1' !== (string) ini_get( 'zend.assertions' ) ) {
	fwrite( STDERR, "Error: Run with -d zend.assertions=1 so assert() checks execute.\n" );
	exit( 1 );
}

// Minimal WordPress environment stubs for isolated CLI execution.
define( 'ABSPATH', dirname( __DIR__ ) . '/' );

$gxp_test_actions         = array();
$gxp_test_filters         = array();
$gxp_test_shortcodes      = array();
$gxp_test_registered_meta = array();
$gxp_test_queried_id      = 0;
$gxp_test_post_meta       = array();
$gxp_test_can_edit        = true;

function plugin_dir_path( $file ) {
	return rtrim( dirname( $file ), '/\\' ) . '/';
}

function add_action( $hook_name, $callback, $priority = 10, $accepted_args = 1 ) {
	global $gxp_test_actions;
	$gxp_test_actions[ $hook_name ][] = array(
		'callback'      => $callback,
		'priority'      => $priority,
		'accepted_args' => $accepted_args,
	);
	return true;
}

function add_filter( $hook_name, $callback, $priority = 10, $accepted_args = 1 ) {
	global $gxp_test_filters;
	$gxp_test_filters[ $hook_name ][] = array(
		'callback'      => $callback,
		'priority'      => $priority,
		'accepted_args' => $accepted_args,
	);
	return true;
}

function add_shortcode( $tag, $callback ) {
	global $gxp_test_shortcodes;
	$gxp_test_shortcodes[ $tag ] = $callback;
}

function wp_json_encode( $data, $flags = 0, $depth = 512 ) {
	return json_encode( $data, $flags, $depth );
}

function get_queried_object_id() {
	global $gxp_test_queried_id;
	return (int) $gxp_test_queried_id;
}

function get_post_meta( $post_id, $key = '', $single = false ) {
	global $gxp_test_post_meta;
	if ( '' === $key ) {
		return isset( $gxp_test_post_meta[ $post_id ] ) ? $gxp_test_post_meta[ $post_id ] : array();
	}
	if ( isset( $gxp_test_post_meta[ $post_id ][ $key ] ) ) {
		return $single ? $gxp_test_post_meta[ $post_id ][ $key ] : array( $gxp_test_post_meta[ $post_id ][ $key ] );
	}
	return $single ? '' : array();
}

function update_post_meta( $post_id, $key, $value ) {
	global $gxp_test_post_meta;
	$gxp_test_post_meta[ $post_id ][ $key ] = $value;
	return true;
}

function register_post_meta( $post_type, $meta_key, $args = array() ) {
	global $gxp_test_registered_meta;
	$gxp_test_registered_meta[ $post_type ][ $meta_key ] = $args;
	return true;
}

function current_user_can( $capability, $post_id = null ) {
	global $gxp_test_can_edit;
	return (bool) $gxp_test_can_edit;
}

function wp_unslash( $value ) {
	return is_string( $value ) ? stripslashes( $value ) : $value;
}

function sanitize_text_field( $str ) {
	return trim( strip_tags( (string) $str ) );
}

function sanitize_key( $key ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) );
}

function esc_url_raw( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( preg_match( '/^([a-zA-Z][a-zA-Z0-9+\-.]*):/', $url, $m ) ) {
		$scheme = strtolower( $m[1] );
		if ( ! in_array( $scheme, array( 'http', 'https', 'mailto', 'tel' ), true ) ) {
			return '';
		}
	}
	return filter_var( $url, FILTER_SANITIZE_URL );
}

function shortcode_atts( $pairs, $atts ) {
	$atts = (array) $atts;
	$out  = array();
	foreach ( $pairs as $name => $default ) {
		if ( array_key_exists( $name, $atts ) ) {
			$out[ $name ] = $atts[ $name ];
		} else {
			$out[ $name ] = $default;
		}
	}
	return $out;
}

function absint( $maybeint ) {
	return abs( (int) $maybeint );
}

function esc_js( $text ) {
	$safe_text = (string) $text;
	$safe_text = str_replace( array( '\\', "'", '"', "\r", "\n" ), array( '\\\\', "\\'", '\"', '', '\n' ), $safe_text );
	return $safe_text;
}

function esc_url( $url ) {
	return filter_var( (string) $url, FILTER_SANITIZE_URL );
}

function esc_attr( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function add_query_arg( $key, $value, $url ) {
	$separator = ( false !== strpos( $url, '?' ) ) ? '&' : '?';
	return $url . $separator . rawurlencode( (string) $key ) . '=' . rawurlencode( (string) $value );
}

function do_shortcode( $content ) {
	return (string) $content;
}

function wp_date( $format ) {
	return date( $format );
}

function sanitize_email( $email ) {
	$email = trim( (string) $email );
	return false !== filter_var( $email, FILTER_VALIDATE_EMAIL ) ? $email : '';
}

function antispambot( $email_address ) {
	$email_no_spam = '';
	$length        = strlen( $email_address );
	for ( $i = 0; $i < $length; $i++ ) {
		$char = $email_address[ $i ];
		if ( 0 === $i % 2 ) {
			$email_no_spam .= '&#' . ord( $char ) . ';';
		} else {
			$email_no_spam .= $char;
		}
	}
	return $email_no_spam;
}

// Load plugin bootstrap and all modules.
require_once dirname( __DIR__ ) . '/grand-xp-core.php';

/**
 * Reset per-test FareHarbor/post meta fixtures.
 */
function gxp_test_reset_state() {
	global $gxp_test_queried_id, $gxp_test_post_meta, $post;
	$gxp_test_queried_id = 0;
	$gxp_test_post_meta  = array();
	$post                = null;
}

/**
 * 1. Verify plugin version synchronization and header description.
 */
function gxp_test_version_synchronization() {
	$plugin_source = file_get_contents( dirname( __DIR__ ) . '/grand-xp-core.php' );
	assert( false !== $plugin_source, 'Failed to read grand-xp-core.php' );

	assert( defined( 'GXP_CORE_VERSION' ), 'GXP_CORE_VERSION must be defined' );
	assert( '1.1.1' === GXP_CORE_VERSION, 'GXP_CORE_VERSION must equal 1.1.1' );

	$matched = preg_match( '/^\s*\*\s*Version:\s*([^\s]+)/m', $plugin_source, $matches );
	assert( 1 === $matched, 'Plugin header Version line must exist' );
	assert( GXP_CORE_VERSION === $matches[1], 'Plugin header Version must match GXP_CORE_VERSION' );

	$desc_matched = preg_match( '/^\s*\*\s*Description:\s*(.+)$/m', $plugin_source, $desc_matches );
	assert( 1 === $desc_matched, 'Plugin header Description line must exist' );
	assert( false !== stripos( $desc_matches[1], 'performance' ), 'Description must include performance module' );
	assert( false !== stripos( $desc_matches[1], 'accessibility' ), 'Description must include accessibility module' );
}

/**
 * 2. Verify LocalBusiness (SportsActivityLocation) 2027 Bingemans JSON-LD schema.
 */
function gxp_test_local_business_schema() {
	ob_start();
	gxp_core_output_local_schema();
	$output = ob_get_clean();

	assert( 1 === preg_match( '/^<script type="application\/ld\+json">(.+)<\/script>\n$/s', $output, $m ), 'Schema must output valid ld+json script tag' );

	$json = $m[1];
	$data = json_decode( $json, true );
	assert( JSON_ERROR_NONE === json_last_error(), 'Schema JSON must decode cleanly' );
	assert( 'https://schema.org' === $data['@context'], 'Schema @context must be https://schema.org' );
	assert( isset( $data['@graph'][0] ) && is_array( $data['@graph'][0] ), 'Schema @graph[0] must be present' );

	$org = $data['@graph'][0];
	assert( 'SportsActivityLocation' === $org['@type'], '@type must remain SportsActivityLocation' );
	assert( 'https://grand-experiences.com/#organization' === $org['@id'], '@id must remain unchanged' );
	assert( 'Grand Experiences' === $org['name'], 'name must remain Grand Experiences' );
	assert( 'https://grand-experiences.com/' === $org['url'], 'url must remain unchanged' );
	assert( '+1-226-240-8315' === $org['telephone'], 'telephone must remain unchanged' );
	assert( 'info@grand-experiences.com' === $org['email'], 'email must remain unchanged' );

	// Kitchener / Bingemans address.
	assert( 'PostalAddress' === $org['address']['@type'], 'address @type must be PostalAddress' );
	assert( '425 Bingemans Centre Dr' === $org['address']['streetAddress'], 'streetAddress must be 425 Bingemans Centre Dr' );
	assert( 'Kitchener' === $org['address']['addressLocality'], 'addressLocality must be Kitchener' );
	assert( 'ON' === $org['address']['addressRegion'], 'addressRegion must be ON' );
	assert( 'N2B 3X7' === $org['address']['postalCode'], 'postalCode must be N2B 3X7' );
	assert( 'CA' === $org['address']['addressCountry'], 'addressCountry must be CA' );

	// Geo coordinates.
	assert( 'GeoCoordinates' === $org['geo']['@type'], 'geo @type must be GeoCoordinates' );
	assert( 43.4760178 === $org['geo']['latitude'], 'latitude must be 43.4760178' );
	assert( -80.4501085 === $org['geo']['longitude'], 'longitude must be -80.4501085' );

	// sameAs links.
	assert( in_array( 'https://en.wikipedia.org/wiki/Kitchener,_Ontario', $org['sameAs'], true ), 'sameAs must include Kitchener Wikipedia URL' );
	assert( in_array( 'https://en.wikipedia.org/wiki/Grand_River_(Ontario)', $org['sameAs'], true ), 'sameAs must include Grand River Wikipedia URL' );
	assert( in_array( 'https://bingemans.com/grand-river-experiences/', $org['sameAs'], true ), 'sameAs must include Bingemans URL' );
	assert( ! in_array( 'https://en.wikipedia.org/wiki/Paris,_Ontario', $org['sameAs'], true ), 'sameAs must not include Paris Wikipedia URL' );

	// areaServed prioritizing Waterloo Region.
	$area_names = array_column( $org['areaServed'], 'name' );
	$expected_areas = array(
		'Regional Municipality of Waterloo',
		'Kitchener',
		'Waterloo',
		'Cambridge',
		'Guelph',
		'Greater Toronto Area',
	);
	assert( $expected_areas === $area_names, 'areaServed must list Waterloo Region and target markets in priority order' );

	// amenityFeature entries.
	$amenity_names = array_column( $org['amenityFeature'], 'name' );
	$expected_amenities = array(
		'Designated Paddler Parking (Embassy Room)',
		'Resort Change Facilities and Restrooms',
		'Licensed Food and Beverage Outlets',
		'On-Site Resort Camping and Cabins',
	);
	assert( $expected_amenities === $amenity_names, 'amenityFeature must list all 4 Bingemans amenities' );
	foreach ( $org['amenityFeature'] as $amenity ) {
		assert( 'LocationFeatureSpecification' === $amenity['@type'], 'Each amenityFeature must be a LocationFeatureSpecification' );
		assert( true === $amenity['value'], 'Each amenityFeature value must be true' );
	}

	// makesOffer entries (and confirm no tubing under corporate/school offerings).
	$offer_names = array();
	foreach ( $org['makesOffer'] as $offer ) {
		assert( 'Offer' === $offer['@type'], 'Each makesOffer item must be an Offer' );
		assert( 'Service' === $offer['itemOffered']['@type'], 'Each itemOffered must be a Service' );
		$name          = $offer['itemOffered']['name'];
		$offer_names[] = $name;
		if ( false !== stripos( $name, 'corporate' ) || false !== stripos( $name, 'school' ) ) {
			assert( false === stripos( $name, 'tubing' ), 'Corporate/school offers must not include river tubing' );
		}
	}
	$expected_offers = array(
		'Canoe & Kayak Rentals and Day Trips',
		'Grand River Tubing: The Bingemans Loop',
		'Paddling Instruction & Safety Clinics',
		'Corporate & School Voyageur Canoe Outings',
	);
	assert( $expected_offers === $offer_names, 'makesOffer must list all 4 active 2027 Bingemans operations' );

	// Verify live image URL is preserved.
	assert( 'https://grand-experiences.com/wp-content/uploads/2025/10/paris-to-brant-aerial-william-st-bridge-1-scaled.avif' === $org['image'], 'Schema image must match existing live media URL' );

	// Confirm legacy Paris headquarters address strings are absent.
	assert( false === strpos( $json, '109 Grand River' ), 'Schema output must not contain 109 Grand River' );
	assert( false === strpos( $json, 'N3L 2M4' ), 'Schema output must not contain N3L 2M4' );
}

/**
 * 3. Verify FareHarbor Header CTA resolver and shortcode shim behavior + absint() hardening.
 */
function gxp_test_fareharbor_header_cta_and_shortcodes() {
	global $gxp_test_queried_id, $gxp_test_post_meta;

	// Case A: Default flow fallback when no meta is set.
	gxp_test_reset_state();
	$gxp_test_queried_id = 10;
	$cta                 = gxp_core_get_header_cta_config();
	assert( is_array( $cta ), 'Default CTA config must return an array' );
	assert( 'Book Your Adventure' === $cta['text'], 'Default CTA text must be Book Your Adventure' );
	assert( false !== strpos( $cta['url'], 'flow=1495255' ), 'Default CTA URL must include flow=1495255' );
	assert( false !== strpos( $cta['onclick'], 'flow: 1495255' ), 'Default CTA onclick must include flow: 1495255' );

	// Case B: ge_hide_header_cta hides CTA when no item/flow meta exists.
	gxp_test_reset_state();
	$gxp_test_queried_id           = 11;
	$gxp_test_post_meta[11]        = array( 'ge_hide_header_cta' => '1' );
	assert( false === gxp_core_should_show_header_cta(), 'CTA must be hidden when ge_hide_header_cta is truthy' );
	assert( null === gxp_core_get_header_cta_config(), 'Hidden CTA config must return null' );

	// Case C: Custom fh_item_id overrides ge_hide_header_cta and switches label to Book This Trip.
	gxp_test_reset_state();
	$gxp_test_queried_id    = 12;
	$gxp_test_post_meta[12] = array(
		'ge_hide_header_cta' => '1',
		'fh_item_id'         => '54321',
	);
	$cta                    = gxp_core_get_header_cta_config();
	assert( 'Book This Trip' === $cta['text'], 'Item CTA default label must be Book This Trip' );
	assert( false !== strpos( $cta['url'], '/items/54321/?full-items=yes' ), 'Item CTA URL must target item 54321' );
	assert( false !== strpos( $cta['onclick'], 'view: { item: 54321 }' ), 'Item CTA onclick must interpolate item 54321' );

	// Case D: Custom fh_flow_id and fh_cta_text override.
	gxp_test_reset_state();
	$gxp_test_queried_id    = 13;
	$gxp_test_post_meta[13] = array(
		'fh_flow_id'  => '998877',
		'fh_cta_text' => 'Book Bingemans Loop',
	);
	$cta                    = gxp_core_get_header_cta_config();
	assert( 'Book Bingemans Loop' === $cta['text'], 'fh_cta_text must override default CTA label' );
	assert( false !== strpos( $cta['url'], 'flow=998877' ), 'Flow CTA URL must target flow 998877' );
	assert( false !== strpos( $cta['onclick'], 'flow: 998877' ), 'Flow CTA onclick must interpolate flow 998877' );

	// Case D2: Custom ge_header_cta_url bypasses FareHarbor onclick and takes precedence over item/flow/hide.
	gxp_test_reset_state();
	$gxp_test_queried_id    = 16;
	$gxp_test_post_meta[16] = array(
		'ge_header_cta_url' => '/schools-and-groups/',
	);
	$cta                    = gxp_core_get_header_cta_config();
	assert( 'Book Your Adventure' === $cta['text'], 'Custom URL CTA must use default label when fh_cta_text is unset' );
	assert( '/schools-and-groups/' === $cta['url'], 'Custom URL CTA must use ge_header_cta_url' );
	assert( '' === $cta['onclick'], 'Custom URL CTA must return empty onclick to bypass FareHarbor' );

	gxp_test_reset_state();
	$gxp_test_queried_id    = 17;
	$gxp_test_post_meta[17] = array(
		'ge_hide_header_cta' => '1',
		'fh_item_id'         => '54321',
		'fh_flow_id'         => '998877',
		'ge_header_cta_url'  => 'https://grand-experiences.com/contact-us/',
		'fh_cta_text'        => 'Inquire Now',
	);
	assert( true === gxp_core_should_show_header_cta(), 'ge_header_cta_url must override ge_hide_header_cta' );
	$cta = gxp_core_get_header_cta_config();
	assert( 'Inquire Now' === $cta['text'], 'Custom URL CTA must honor fh_cta_text override' );
	assert( 'https://grand-experiences.com/contact-us/' === $cta['url'], 'ge_header_cta_url must take precedence over fh_item_id and fh_flow_id' );
	assert( '' === $cta['onclick'], 'ge_header_cta_url must bypass FareHarbor onclick even when fh_item_id/fh_flow_id exist' );

	// Case D3: Disallowed scheme in ge_header_cta_url is rejected cleanly.
	gxp_test_reset_state();
	$gxp_test_queried_id    = 18;
	$gxp_test_post_meta[18] = array(
		'ge_hide_header_cta' => '1',
		'ge_header_cta_url'  => 'javascript:alert(1)',
	);
	assert( false === gxp_core_should_show_header_cta(), 'Disallowed URL scheme must not override ge_hide_header_cta' );
	assert( null === gxp_core_get_header_cta_config(), 'Disallowed URL scheme with ge_hide_header_cta must hide CTA' );

	gxp_test_reset_state();
	$gxp_test_queried_id    = 19;
	$gxp_test_post_meta[19] = array(
		'ge_header_cta_url' => 'javascript:alert(1)',
	);
	$cta = gxp_core_get_header_cta_config();
	assert( false !== strpos( $cta['url'], 'flow=1495255' ), 'Disallowed URL scheme must fall back to default FareHarbor CTA' );
	assert( false !== strpos( $cta['onclick'], 'flow: 1495255' ), 'Disallowed URL scheme fallback must restore FareHarbor onclick' );

	// Case E: Non-numeric / injection payloads in post meta are safely coerced via absint().
	gxp_test_reset_state();
	$gxp_test_queried_id    = 14;
	$gxp_test_post_meta[14] = array( 'fh_item_id' => '123});alert(1);//' );
	$cta                    = gxp_core_get_header_cta_config();
	assert( false !== strpos( $cta['onclick'], 'view: { item: 123 }' ), 'Non-numeric item meta must coerce leading integer via absint()' );
	assert( false === strpos( $cta['onclick'], 'alert' ), 'Injected JS must not appear in Header CTA item onclick' );

	gxp_test_reset_state();
	$gxp_test_queried_id    = 15;
	$gxp_test_post_meta[15] = array( 'fh_flow_id' => 'not-a-number' );
	$cta                    = gxp_core_get_header_cta_config();
	assert( false !== strpos( $cta['onclick'], 'flow: 0,' ), 'Non-numeric flow meta must coerce to 0 via absint()' );
	assert( false === strpos( $cta['onclick'], 'not-a-number' ), 'Non-numeric flow string must not appear in onclick' );

	// Case F: Shortcode shim behavior ([fareharbor] / [lightframe]).
	$default_html = gxp_core_fh_shortcode_shim( array(), 'Reserve Today' );
	assert( false !== strpos( $default_html, 'https://fareharbor.com/embeds/book/grand-experiences/' ), 'Shortcode default URL must use grand-experiences shortname' );
	assert( false !== strpos( $default_html, 'class="button"' ), 'Shortcode default class must be button' );
	assert( false !== strpos( $default_html, '>Reserve Today</a>' ), 'Shortcode must preserve inner text' );

	$item_html = gxp_core_fh_shortcode_shim(
		array(
			'item'       => '321',
			'full_items' => 'yes',
			'class'      => 'btn-primary',
		),
		'Book Canoe'
	);
	assert( false !== strpos( $item_html, '/items/321/?full-items=yes' ), 'Shortcode item URL must include full-items=yes' );
	assert( false !== strpos( $item_html, 'view: { item: 321 }' ), 'Shortcode item onclick must include item 321' );
	assert( false !== strpos( $item_html, 'class="btn-primary"' ), 'Shortcode must honor custom class attribute' );

	$view_item_html = gxp_core_fh_shortcode_shim( array( 'view_item' => '654' ), 'Book Kayak' );
	assert( false !== strpos( $view_item_html, 'view: { item: 654 }' ), 'Shortcode must fall back to view_item attribute' );

	$flow_html = gxp_core_fh_shortcode_shim( array( 'flow' => '777' ), 'Book Flow' );
	assert( false !== strpos( $flow_html, '?flow=777' ), 'Shortcode flow URL must include flow=777' );
	assert( false !== strpos( $flow_html, 'flow: 777' ), 'Shortcode flow onclick must include flow: 777' );

	// Case G: Non-numeric / injection payloads in shortcode attributes are safely coerced via absint().
	$bad_item_html = gxp_core_fh_shortcode_shim( array( 'item' => '42});alert(1)//' ), 'Safe Item' );
	assert( 1 === preg_match( '/onclick="([^"]+)"/', $bad_item_html, $bad_item_onclick ), 'Shortcode item must render an onclick attribute' );
	assert( false !== strpos( $bad_item_onclick[1], 'view: { item: 42 }' ), 'Shortcode item onclick must coerce via absint()' );
	assert( false === strpos( $bad_item_onclick[1], 'alert' ), 'Shortcode item onclick must not contain injected JS' );

	$bad_flow_html = gxp_core_fh_shortcode_shim( array( 'flow' => 'evil_payload' ), 'Safe Flow' );
	assert( 1 === preg_match( '/onclick="([^"]+)"/', $bad_flow_html, $bad_flow_onclick ), 'Shortcode flow must render an onclick attribute' );
	assert( false !== strpos( $bad_flow_onclick[1], 'flow: 0,' ), 'Shortcode flow onclick must coerce non-numeric input to 0 via absint()' );
	assert( false === strpos( $bad_flow_onclick[1], 'evil_payload' ), 'Shortcode flow onclick must not contain raw payload' );
}

/**
 * 4. Verify [copyright] and [safe_email] utility shortcodes.
 */
function gxp_test_utility_shortcodes() {
	$expected_copyright = '&copy; ' . date( 'Y' );
	assert( $expected_copyright === gxp_core_copyright_year_shortcode(), '[copyright] must return current year with HTML copyright entity' );

	assert( '' === gxp_core_safe_email_shortcode( array() ), '[safe_email] with missing address must return empty string' );
	assert( '' === gxp_core_safe_email_shortcode( array( 'address' => 'not-an-email' ) ), '[safe_email] with invalid email must return empty string' );

	$email_html = gxp_core_safe_email_shortcode( array( 'address' => 'info@grand-experiences.com' ) );
	assert( 0 === strpos( $email_html, '<a href="mailto:' ), '[safe_email] must return a mailto anchor tag' );
	assert( false === strpos( $email_html, 'info@grand-experiences.com' ), '[safe_email] raw output must be obfuscated' );
	assert( '<a href="mailto:info@grand-experiences.com">info@grand-experiences.com</a>' === html_entity_decode( $email_html, ENT_QUOTES, 'UTF-8' ), '[safe_email] decoded HTML must match the email link' );
}

/**
 * 5. Verify Quick & Bulk Edit registration, columns, and save behavior for ge_header_cta_url.
 */
function gxp_test_quick_bulk_edit_header_cta_url() {
	global $gxp_test_registered_meta, $gxp_test_post_meta;

	gxp_test_reset_state();
	$gxp_test_registered_meta = array();

	$fields = gxp_core_get_quick_edit_fields();
	assert( array_key_exists( 'ge_header_cta_url', $fields ), 'Quick/Bulk Edit fields must include ge_header_cta_url' );
	assert( 'Header CTA URL' === $fields['ge_header_cta_url'], 'ge_header_cta_url label must be Header CTA URL' );

	$columns = gxp_core_add_columns( array( 'title' => 'Title' ) );
	assert( isset( $columns['ge_header_cta_url'] ) && 'Header CTA URL' === $columns['ge_header_cta_url'], 'Admin columns must include ge_header_cta_url' );

	gxp_core_register_custom_meta();
	foreach ( array( 'post', 'page' ) as $post_type ) {
		assert( isset( $gxp_test_registered_meta[ $post_type ]['ge_header_cta_url'] ), "ge_header_cta_url meta must be registered for {$post_type}" );
		$meta_args = $gxp_test_registered_meta[ $post_type ]['ge_header_cta_url'];
		assert( true === $meta_args['show_in_rest'], 'ge_header_cta_url must be exposed in REST API' );
		assert( 'esc_url_raw' === $meta_args['sanitize_callback'], 'ge_header_cta_url must sanitize with esc_url_raw' );
	}

	// Quick Edit save stores valid URLs and sanitizes disallowed schemes.
	$_REQUEST = array(
		'action'            => 'inline-save',
		'ge_header_cta_url' => 'https://grand-experiences.com/schools-and-groups/',
	);
	gxp_core_save_quick_edit( 42 );
	assert( 'https://grand-experiences.com/schools-and-groups/' === get_post_meta( 42, 'ge_header_cta_url', true ), 'Quick Edit must persist valid ge_header_cta_url' );

	// Bulk Edit with blank field preserves existing value.
	$_REQUEST = array(
		'action'            => 'edit',
		'ge_header_cta_url' => '',
	);
	gxp_core_save_quick_edit( 42 );
	assert( 'https://grand-experiences.com/schools-and-groups/' === get_post_meta( 42, 'ge_header_cta_url', true ), 'Bulk Edit blank value must preserve existing ge_header_cta_url' );

	// Bulk Edit with non-empty relative path updates existing value.
	$_REQUEST = array(
		'action'            => 'edit',
		'ge_header_cta_url' => '/contact-us/',
	);
	gxp_core_save_quick_edit( 42 );
	assert( '/contact-us/' === get_post_meta( 42, 'ge_header_cta_url', true ), 'Bulk Edit non-empty value must update ge_header_cta_url' );

	// Quick Edit with disallowed scheme stores empty string.
	$_REQUEST = array(
		'action'            => 'inline-save',
		'ge_header_cta_url' => 'javascript:alert(1)',
	);
	gxp_core_save_quick_edit( 42 );
	assert( '' === get_post_meta( 42, 'ge_header_cta_url', true ), 'Quick Edit must strip disallowed URL scheme to empty string' );

	$_REQUEST = array();
}

$tests = array(
	'gxp_test_version_synchronization',
	'gxp_test_local_business_schema',
	'gxp_test_fareharbor_header_cta_and_shortcodes',
	'gxp_test_utility_shortcodes',
	'gxp_test_quick_bulk_edit_header_cta_url',
);

$passed = 0;
$failed = 0;

foreach ( $tests as $test_fn ) {
	try {
		$test_fn();
		echo "[PASS] {$test_fn}\n";
		++$passed;
	} catch ( Throwable $e ) {
		fwrite( STDERR, "[FAIL] {$test_fn}: {$e->getMessage()}\n" );
		++$failed;
	}
}

echo "\nTotal: {$passed} passed, {$failed} failed.\n";
exit( $failed > 0 ? 1 : 0 );
