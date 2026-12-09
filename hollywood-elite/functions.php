<?php
/**
 * Hollywood Elite theme bootstrap.
 *
 * A complete directory theme for Hollywood Elite Escorts: companion profiles,
 * nested region/city browsing, guest reviews, packages and booking enquiries.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HEE_VERSION', '1.0.0' );
define( 'HEE_DIR', trailingslashit( get_template_directory() ) );
define( 'HEE_URI', trailingslashit( get_template_directory_uri() ) );
define( 'HEE_DEMO_OPTION', 'hee_demo_manifest' );

/**
 * Load a theme include if it exists.
 *
 * @param string $file File name relative to /inc.
 */
function hee_require( $file ) {
	$path = HEE_DIR . 'inc/' . $file;
	if ( is_readable( $path ) ) {
		require_once $path;
	}
}

/* Core modules, in dependency order. */
hee_require( 'helpers.php' );
hee_require( 'setup.php' );
hee_require( 'post-types.php' );
hee_require( 'meta.php' );
hee_require( 'template-tags.php' );
hee_require( 'query.php' );
hee_require( 'forms.php' );
hee_require( 'age-gate.php' );
hee_require( 'seo.php' );
hee_require( 'shortcodes.php' );
hee_require( 'assets.php' );
hee_require( 'demo-content.php' );

if ( is_admin() ) {
	hee_require( 'admin.php' );
}

/**
 * Fire an action once every Hollywood Elite module has been loaded.
 */
do_action( 'hee_loaded' );
