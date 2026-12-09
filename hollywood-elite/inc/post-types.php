<?php
/**
 * Custom post types, taxonomies and the nested permalink structure.
 *
 * URL shape:
 *   /los-angeles-county/                       region archive
 *   /los-angeles-county/beverly-hills/         city archive
 *   /los-angeles-county/beverly-hills/nicky/   single profile
 *   /browse/vip/                               profile type archive
 *   /nationality/british/                     nationality archive
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types.
 */
function hee_register_post_types() {

	register_post_type( 'hee_profile', array(
		'labels'          => array(
			'name'               => __( 'Companions', 'hollywood-elite' ),
			'singular_name'      => __( 'Companion', 'hollywood-elite' ),
			'add_new'            => __( 'Add Companion', 'hollywood-elite' ),
			'add_new_item'       => __( 'Add New Companion', 'hollywood-elite' ),
			'edit_item'          => __( 'Edit Companion', 'hollywood-elite' ),
			'new_item'           => __( 'New Companion', 'hollywood-elite' ),
			'view_item'          => __( 'View Companion', 'hollywood-elite' ),
			'search_items'       => __( 'Search Companions', 'hollywood-elite' ),
			'not_found'          => __( 'No companions found', 'hollywood-elite' ),
			'not_found_in_trash' => __( 'No companions found in Trash', 'hollywood-elite' ),
			'all_items'          => __( 'All Companions', 'hollywood-elite' ),
			'menu_name'          => __( 'Companions', 'hollywood-elite' ),
		),
		'public'          => true,
		'has_archive'     => true,
		'menu_position'   => 21,
		'menu_icon'       => 'dashicons-id-alt',
		'rewrite'         => array( 'slug' => 'profiles', 'with_front' => false ),
		'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields' ),
		'taxonomies'      => array( 'hee_region', 'hee_city', 'hee_type', 'hee_nationality' ),
		'show_in_rest'    => true,
		'rest_base'       => 'companions',
	) );

	register_post_type( 'hee_review', array(
		'labels'          => array(
			'name'          => __( 'Guest Reviews', 'hollywood-elite' ),
			'singular_name' => __( 'Guest Review', 'hollywood-elite' ),
			'add_new_item'  => __( 'Add New Review', 'hollywood-elite' ),
			'edit_item'     => __( 'Edit Review', 'hollywood-elite' ),
			'all_items'     => __( 'All Reviews', 'hollywood-elite' ),
			'menu_name'     => __( 'Reviews', 'hollywood-elite' ),
		),
		'public'          => true,
		'has_archive'     => false, // The Reviews page template owns /reviews/.
		'menu_position'   => 22,
		'menu_icon'       => 'dashicons-star-filled',
		'rewrite'         => array( 'slug' => 'guest-review', 'with_front' => false ),
		'supports'        => array( 'title', 'editor', 'page-attributes' ),
		'show_in_rest'    => true,
	) );

	register_post_type( 'hee_package', array(
		'labels'          => array(
			'name'          => __( 'Packages', 'hollywood-elite' ),
			'singular_name' => __( 'Package', 'hollywood-elite' ),
			'add_new_item'  => __( 'Add New Package', 'hollywood-elite' ),
			'edit_item'     => __( 'Edit Package', 'hollywood-elite' ),
			'all_items'     => __( 'All Packages', 'hollywood-elite' ),
			'menu_name'     => __( 'Packages', 'hollywood-elite' ),
		),
		'public'          => true,
		'has_archive'     => false,
		'menu_position'   => 23,
		'menu_icon'       => 'dashicons-awards',
		'rewrite'         => array( 'slug' => 'package', 'with_front' => false ),
		'supports'        => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'show_in_rest'    => true,
	) );

	register_post_type( 'hee_enquiry', array(
		'labels'          => array(
			'name'          => __( 'Enquiries', 'hollywood-elite' ),
			'singular_name' => __( 'Enquiry', 'hollywood-elite' ),
			'all_items'     => __( 'All Enquiries', 'hollywood-elite' ),
			'menu_name'     => __( 'Enquiries', 'hollywood-elite' ),
			'not_found'     => __( 'No enquiries yet', 'hollywood-elite' ),
		),
		'public'             => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'menu_position'      => 24,
		'menu_icon'          => 'dashicons-email-alt',
		'supports'           => array( 'title', 'editor', 'custom-fields' ),
		'show_in_rest'       => false,
		'publicly_queryable' => false,
		'exclude_from_search' => true,
		'capability_type'    => 'post',
		'capabilities'       => array_fill_keys(
			array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts', 'edit_private_posts', 'edit_published_posts', 'create_posts' ),
			'manage_options'
		),
		'map_meta_cap' => false,
	) );
}
add_action( 'init', 'hee_register_post_types', 5 );

/**
 * Register taxonomies.
 */
function hee_register_taxonomies() {

	register_taxonomy( 'hee_region', array( 'hee_profile' ), array(
		'labels'            => array(
			'name'          => __( 'Regions', 'hollywood-elite' ),
			'singular_name' => __( 'Region', 'hollywood-elite' ),
			'all_items'     => __( 'All Regions', 'hollywood-elite' ),
			'edit_item'     => __( 'Edit Region', 'hollywood-elite' ),
			'menu_name'     => __( 'Regions', 'hollywood-elite' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => false, // Handled by hee_add_nested_rules().
	) );

	register_taxonomy( 'hee_city', array( 'hee_profile' ), array(
		'labels'            => array(
			'name'          => __( 'Cities', 'hollywood-elite' ),
			'singular_name' => __( 'City', 'hollywood-elite' ),
			'all_items'     => __( 'All Cities', 'hollywood-elite' ),
			'search_items'  => __( 'Search Cities', 'hollywood-elite' ),
			'edit_item'     => __( 'Edit City', 'hollywood-elite' ),
			'menu_name'     => __( 'Cities', 'hollywood-elite' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => false, // Handled by hee_add_nested_rules().
	) );

	register_taxonomy( 'hee_type', array( 'hee_profile' ), array(
		'labels'            => array(
			'name'          => __( 'Profile Types', 'hollywood-elite' ),
			'singular_name' => __( 'Profile Type', 'hollywood-elite' ),
			'all_items'     => __( 'All Profile Types', 'hollywood-elite' ),
			'edit_item'     => __( 'Edit Profile Type', 'hollywood-elite' ),
			'menu_name'     => __( 'Profile Types', 'hollywood-elite' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'browse', 'with_front' => false ),
	) );

	register_taxonomy( 'hee_nationality', array( 'hee_profile' ), array(
		'labels'            => array(
			'name'          => __( 'Nationalities', 'hollywood-elite' ),
			'singular_name' => __( 'Nationality', 'hollywood-elite' ),
			'all_items'     => __( 'All Nationalities', 'hollywood-elite' ),
			'menu_name'     => __( 'Nationalities', 'hollywood-elite' ),
		),
		'public'            => true,
		'hierarchical'      => false,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'nationality', 'with_front' => false ),
	) );
}
add_action( 'init', 'hee_register_taxonomies', 6 );

/* -------------------------------------------------------------------------
 * Nested permalinks: /{region}/{city}/{profile}/
 * ---------------------------------------------------------------------- */

/**
 * Region term links live at the site root.
 *
 * @param string  $link Default link.
 * @param WP_Term $term Term object.
 * @return string
 */
function hee_region_link( $link, $term ) {
	if ( 'hee_region' !== $term->taxonomy ) {
		return $link;
	}
	return trailingslashit( home_url( '/' ) ) . $term->slug . '/';
}
add_filter( 'term_link', 'hee_region_link', 10, 2 );

/**
 * City term links nest under their region.
 *
 * @param string  $link Default link.
 * @param WP_Term $term Term object.
 * @return string
 */
function hee_city_link( $link, $term ) {
	if ( 'hee_city' !== $term->taxonomy ) {
		return $link;
	}
	$region = hee_city_region_slug( $term );
	$base   = trailingslashit( home_url( '/' ) );
	if ( $region ) {
		return $base . $region . '/' . $term->slug . '/';
	}
	return $base . 'city/' . $term->slug . '/';
}
add_filter( 'term_link', 'hee_city_link', 11, 2 );

/**
 * Profile permalinks nest under region and city.
 *
 * @param string  $post_link Default permalink.
 * @param WP_Post $post      Post object.
 * @return string
 */
function hee_profile_link( $post_link, $post ) {
	if ( 'hee_profile' !== $post->post_type ) {
		return $post_link;
	}

	$city   = hee_primary_term( $post->ID, 'hee_city' );
	$region = hee_primary_term( $post->ID, 'hee_region' );

	if ( $region ) {
		$region_slug = $region->slug;
	} elseif ( $city ) {
		$region_slug = hee_city_region_slug( $city );
	} else {
		$region_slug = '';
	}

	$base = trailingslashit( home_url( '/' ) );

	if ( $region_slug && $city ) {
		return $base . $region_slug . '/' . $city->slug . '/' . $post->post_name . '/';
	}
	if ( $region_slug ) {
		return $base . $region_slug . '/' . $post->post_name . '/';
	}
	return $post_link; // Falls back to /profiles/{slug}/.
}
add_filter( 'post_type_link', 'hee_profile_link', 10, 2 );

/**
 * Register rewrite rules for the nested structure.
 *
 * Rules are generated from real region slugs so they are anchored and cannot
 * swallow ordinary page URLs.
 */
function hee_add_nested_rules() {
	$regions = get_terms( array(
		'taxonomy'   => 'hee_region',
		'hide_empty' => false,
		'fields'     => 'slugs',
	) );

	if ( is_wp_error( $regions ) || empty( $regions ) ) {
		return;
	}

	foreach ( $regions as $region ) {
		$region = preg_quote( $region, '#' );

		// /{region}/{city}/{profile}/
		add_rewrite_rule(
			'^' . $region . '/([^/]+)/([^/]+)/?$',
			'index.php?hee_profile=$matches[2]&hee_city=$matches[1]&hee_region=' . $region,
			'top'
		);

		// /{region}/{city}/
		add_rewrite_rule(
			'^' . $region . '/([^/]+)/?$',
			'index.php?hee_city=$matches[1]&hee_region=' . $region,
			'top'
		);

		// /{region}/
		add_rewrite_rule(
			'^' . $region . '/?$',
			'index.php?hee_region=' . $region,
			'top'
		);
	}

	// Fallback for cities with no region assignment.
	add_rewrite_rule( '^city/([^/]+)/?$', 'index.php?hee_city=$matches[1]', 'top' );
}
add_action( 'init', 'hee_add_nested_rules', 20 );

/**
 * Flush rewrite rules once after the theme is switched on.
 */
function hee_flush_rules_once() {
	if ( get_option( 'hee_rewrite_flushed_' . HEE_VERSION ) ) {
		return;
	}
	hee_add_nested_rules();
	flush_rewrite_rules();
	update_option( 'hee_rewrite_flushed_' . HEE_VERSION, 1 );
}
add_action( 'after_switch_theme', 'hee_flush_rules_once' );
add_action( 'init', 'hee_flush_rules_once', 99 );

/**
 * Flush permalinks when a region is created, renamed or deleted.
 *
 * @param int $term_id Term ID.
 */
function hee_maybe_flush_on_region_change( $term_id ) {
	$term = get_term( $term_id, 'hee_region' );
	if ( $term && ! is_wp_error( $term ) ) {
		hee_add_nested_rules();
		flush_rewrite_rules( false );
	}
}
add_action( 'created_hee_region', 'hee_maybe_flush_on_region_change' );
add_action( 'edited_hee_region', 'hee_maybe_flush_on_region_change' );
add_action( 'delete_hee_region', 'hee_maybe_flush_on_region_change' );

/**
 * Register extra query vars used by the directory filters.
 *
 * @param array $vars Query vars.
 * @return array
 */
function hee_query_vars( $vars ) {
	$vars[] = 'hee_premium';
	$vars[] = 'hee_verified';
	$vars[] = 'hee_available';
	$vars[] = 'hee_min_age';
	$vars[] = 'hee_max_age';
	$vars[] = 'hee_max_rate';
	$vars[] = 'hee_sort';
	$vars[] = 'hee_s';
	$vars[] = 'hee_page';
	return $vars;
}
add_filter( 'query_vars', 'hee_query_vars' );
