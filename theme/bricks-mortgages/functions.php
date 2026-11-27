<?php
/**
 * Theme setup and assets.
 *
 * @package Bricks_Mortgages
 */

function bricks_mortgages_setup() {
	add_editor_style( 'style.css' );

	register_block_pattern_category(
		'bricks-mortgages',
		array( 'label' => __( 'Bricks & Mortgages', 'bricks-mortgages' ) )
	);
}
add_action( 'after_setup_theme', 'bricks_mortgages_setup' );

function bricks_mortgages_enqueue_styles() {
	wp_enqueue_style(
		'bricks-mortgages',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'bricks_mortgages_enqueue_styles' );

function bricks_mortgages_enqueue_navigation() {
	wp_enqueue_script(
		'bricks-mortgages-navigation',
		get_theme_file_uri( 'assets/js/navigation.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'bricks_mortgages_enqueue_navigation' );

function bricks_mortgages_enqueue_home_motion() {
	if ( ! is_front_page() && ! is_page( 'first-home-advice' ) ) {
		return;
	}

	wp_enqueue_script(
		'bricks-mortgages-home',
		get_theme_file_uri( 'assets/js/home.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'bricks_mortgages_enqueue_home_motion' );

/**
 * Add dimensions and responsive sources to the assets bundled with the theme.
 * Media Library images use WordPress's own responsive-image handling.
 */
function bricks_mortgages_bundled_image_markup( $html ) {
	$processor = new WP_HTML_Tag_Processor( $html );
	if ( ! $processor->next_tag( 'IMG' ) ) {
		return $html;
	}

	$images = get_theme_file_uri( 'assets/images/' );
	switch ( $processor->get_attribute( 'src' ) ) {
		case $images . 'current-logo.png':
			$processor->set_attribute( 'width', '460' );
			$processor->set_attribute( 'height', '253' );
			$processor->set_attribute( 'fetchpriority', 'auto' );
			break;
		case $images . 'portrait-960.webp':
			$processor->set_attribute( 'width', '960' );
			$processor->set_attribute( 'height', '1200' );
			$processor->set_attribute( 'loading', 'eager' );
			$processor->set_attribute( 'fetchpriority', 'high' );
			$processor->set_attribute( 'sizes', '(max-width: 768px) 90vw, 520px' );
			$processor->set_attribute( 'srcset', $images . 'portrait-520.webp 520w, ' . $images . 'portrait-960.webp 960w' );
			break;
		case $images . 'portrait-520.webp':
			$processor->set_attribute( 'width', '520' );
			$processor->set_attribute( 'height', '650' );
			$processor->set_attribute( 'loading', 'lazy' );
			$processor->set_attribute( 'sizes', '(max-width: 624px) 90vw, 500px' );
			$processor->set_attribute( 'srcset', $images . 'portrait-520.webp 520w, ' . $images . 'portrait-960.webp 960w' );
			break;
		default:
			return $html;
	}

	$processor->set_attribute( 'decoding', 'async' );
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/image', 'bricks_mortgages_bundled_image_markup' );
