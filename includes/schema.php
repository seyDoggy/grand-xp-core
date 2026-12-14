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
					'streetAddress'   => '425 Bingemans Centre Dr',
					'addressLocality' => 'Kitchener',
					'addressRegion'   => 'ON',
					'postalCode'      => 'N2B 3X7',
					'addressCountry'  => 'CA',
				),
				'geo'                       => array(
					'@type'     => 'GeoCoordinates',
					'latitude'  => 43.4760178,
					'longitude' => -80.4501085,
				),
				// TODO: Replace placeholder image URL with finalized 2027 Kitchener/Bingemans HQ media upload URL.
				'image'                     => 'https://grand-experiences.com/wp-content/uploads/2027/01/grand-experiences-bingemans-kitchener-hq.avif',
				'priceRange'                => '$$',
				'openingHoursSpecification' => array(
					array(
						'@type'     => 'OpeningHoursSpecification',
						'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
						'opens'     => '09:00',
						'closes'    => '17:00',
					),
				),
				'areaServed'                => array(
					array(
						'@type' => 'AdministrativeArea',
						'name'  => 'Regional Municipality of Waterloo',
					),
					array(
						'@type' => 'City',
						'name'  => 'Kitchener',
					),
					array(
						'@type' => 'City',
						'name'  => 'Waterloo',
					),
					array(
						'@type' => 'City',
						'name'  => 'Cambridge',
					),
					array(
						'@type' => 'City',
						'name'  => 'Guelph',
					),
					array(
						'@type' => 'AdministrativeArea',
						'name'  => 'Greater Toronto Area',
					),
				),
				'amenityFeature'            => array(
					array(
						'@type' => 'LocationFeatureSpecification',
						'name'  => 'Designated Paddler Parking (Embassy Room)',
						'value' => true,
					),
					array(
						'@type' => 'LocationFeatureSpecification',
						'name'  => 'Resort Change Facilities and Restrooms',
						'value' => true,
					),
					array(
						'@type' => 'LocationFeatureSpecification',
						'name'  => 'Licensed Food and Beverage Outlets',
						'value' => true,
					),
					array(
						'@type' => 'LocationFeatureSpecification',
						'name'  => 'On-Site Resort Camping and Cabins',
						'value' => true,
					),
				),
				'makesOffer'                => array(
					array(
						'@type'       => 'Offer',
						'itemOffered' => array(
							'@type' => 'Service',
							'name'  => 'Canoe & Kayak Rentals and Day Trips',
						),
					),
					array(
						'@type'       => 'Offer',
						'itemOffered' => array(
							'@type' => 'Service',
							'name'  => 'Grand River Tubing: The Bingemans Loop',
						),
					),
					array(
						'@type'       => 'Offer',
						'itemOffered' => array(
							'@type' => 'Service',
							'name'  => 'Paddling Instruction & Safety Clinics',
						),
					),
					array(
						'@type'       => 'Offer',
						'itemOffered' => array(
							'@type' => 'Service',
							'name'  => 'Corporate & School Voyageur Canoe Outings',
						),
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
					'https://en.wikipedia.org/wiki/Kitchener,_Ontario',
					'https://bingemans.com/grand-river-experiences/',
				),
			),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
