<?php
/**
 * Asset enqueuing: front-end styles/scripts and admin assets.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue front-end assets.
 */
function hee_enqueue_assets() {
	$css_file = HEE_DIR . 'assets/css/main.css';
	$js_file  = HEE_DIR . 'assets/js/main.js';
	$css_ver  = file_exists( $css_file ) ? filemtime( $css_file ) : HEE_VERSION;
	$js_ver   = file_exists( $js_file ) ? filemtime( $js_file ) : HEE_VERSION;

	// Fonts: Playfair Display (display serif) + Jost (geometric sans).
	wp_enqueue_style(
		'hee-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&family=Jost:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'hee-main', HEE_URI . 'assets/css/main.css', array( 'hee-fonts' ), $css_ver );

	wp_enqueue_script( 'hee-main', HEE_URI . 'assets/js/main.js', array(), $js_ver, true );

	wp_localize_script( 'hee-main', 'heeData', array(
		'homeUrl'   => home_url( '/' ),
		'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
		'nonce'     => wp_create_nonce( 'hee_frontend' ),
		'phone'     => hee_phone_display(),
	) );
}
add_action( 'wp_enqueue_scripts', 'hee_enqueue_assets' );

/**
 * Enqueue admin assets (meta box media picker).
 */
function hee_enqueue_admin_assets( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'hee_profile' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'hee-admin', HEE_URI . 'assets/js/admin.js', array( 'jquery' ), HEE_VERSION, true );
	wp_enqueue_style( 'hee-admin', HEE_URI . 'assets/css/admin.css', array(), HEE_VERSION );
}
add_action( 'admin_enqueue_scripts', 'hee_enqueue_admin_assets' );

/**
 * Preload the hero image on the front page.
 */
function hee_preload_hero() {
	if ( ! is_front_page() ) {
		return;
	}
	$hero_image = (int) hee_option( 'hero_image', 0 );
	if ( $hero_image > 0 ) {
		$url = wp_get_attachment_image_url( $hero_image, 'hee-wide' );
		if ( $url ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $url ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'hee_preload_hero', 2 );
