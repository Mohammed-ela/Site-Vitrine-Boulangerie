<?php
/**
 * Boulangerie Artisanale - functions.php
 *
 * @package boulangerie-artisanale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup
 */
function boulangerie_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'boulangerie_setup' );

/**
 * Enqueue Google Fonts (Playfair Display + Lato)
 */
function boulangerie_enqueue_fonts() {
	wp_enqueue_style(
		'boulangerie-google-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;600;700&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'boulangerie_enqueue_fonts' );
add_action( 'enqueue_block_editor_assets', 'boulangerie_enqueue_fonts' );

/**
 * Register custom block pattern category
 */
function boulangerie_register_pattern_categories() {
	register_block_pattern_category( 'boulangerie', array(
		'label' => __( 'Boulangerie', 'boulangerie-artisanale' ),
	) );
}
add_action( 'init', 'boulangerie_register_pattern_categories' );

/**
 * JSON-LD Schema : LocalBusiness (Bakery)
 * Injecte automatiquement sur la page d'accueil.
 */
function boulangerie_schema_jsonld() {
	if ( ! is_front_page() ) {
		return;
	}

	$schema = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => 'Bakery',
		'name'                      => 'Boulangerie Dupont',
		'image'                     => '',
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '12 Rue Exemple',
			'addressLocality' => 'Paris',
			'postalCode'      => '75000',
			'addressCountry'  => 'FR',
		),
		'telephone'                 => '+33102030405',
		'url'                       => home_url( '/' ),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
				'opens'     => '07:00',
				'closes'    => '19:00',
			),
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => 'Saturday',
				'opens'     => '07:00',
				'closes'    => '13:00',
			),
		),
		'priceRange'                => '€',
		'servesCuisine'             => 'Boulangerie artisanale francaise',
		'geo'                       => array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => 48.8566,
			'longitude' => 2.3522,
		),
	);

	echo '<script type="application/ld+json">' . "\n";
	echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
	echo "\n" . '</script>' . "\n";
}
add_action( 'wp_head', 'boulangerie_schema_jsonld' );

/**
 * Longueur des extraits
 */
function boulangerie_excerpt_length( $length ) {
	return 25;
}
add_filter( 'excerpt_length', 'boulangerie_excerpt_length' );
