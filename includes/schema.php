<?php
/**
 * LocalBusiness (SportsActivityLocation) JSON-LD Schema.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', 'gxp_core_output_local_schema', 20 );
function gxp_core_output_local_schema() {
	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'                     => 'SportsActivityLocation',
				'@id'                       => 'https://grand-experiences.com/#organization',
				'name'                      => 'Grand Experiences',
				'url'                       => 'https://grand-experiences.com/',
				'telephone'                 => '+1-226-240-8315',
				'email'                     => 'info@grand-experiences.com',
				'address'                   => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => '109 Grand River St N',
					'addressLocality' => 'Paris',
					'addressRegion'   => 'ON',
					'postalCode'      => 'N3L 2M4',
					'addressCountry'  => 'CA',
				),
				'geo'                       => array(
					'@type'     => 'GeoCoordinates',
					'latitude'  => 43.1942,
					'longitude' => -80.3844,
				),
				'image'                     => 'https://grand-experiences.com/wp-content/uploads/2025/10/paris-to-brant-aerial-william-st-bridge-1-scaled.avif',
				'priceRange'                => '$$',
				'openingHoursSpecification' => array(
					array(
						'@type'     => 'OpeningHoursSpecification',
						'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
						'opens'     => '09:00',
						'closes'    => '17:00',
					),
				),
				'sameAs'                    => array(
					'https://www.facebook.com/GrandXperiences/',
					'https://www.instagram.com/grand_experiences',
					'https://www.youtube.com/@grand_experiences',
					'https://www.linkedin.com/company/grand-experiences/',
					'https://x.com/GrandExpCo',
					'https://www.threads.net/@grand_experiences',
					'https://en.wikipedia.org/wiki/Grand_River_(Ontario)',
					'https://en.wikipedia.org/wiki/Paris,_Ontario',
					'https://bingemans.com/grand-river-experiences/',
				),
			),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
