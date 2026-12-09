<?php
/**
 * Core helpers: theme options, contact details, URL builders and queries.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a theme option with a fallback default.
 *
 * @param string $key     Option key.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function hee_option( $key, $default = '' ) {
	$value = get_theme_mod( 'hee_' . $key, null );
	if ( null === $value || '' === $value ) {
		return $default;
	}
	return $value;
}

/**
 * Brand display name.
 *
 * @return string
 */
function hee_brand_name() {
	$name = (string) hee_option( 'brand_name', get_bloginfo( 'name' ) );
	return $name ? $name : get_bloginfo( 'name' );
}

/**
 * Concierge phone number in display format.
 *
 * @return string
 */
function hee_phone_display() {
	return (string) hee_option( 'phone', '' );
}

/**
 * Concierge phone number as a tel: href.
 *
 * @return string
 */
function hee_phone_href() {
	$phone = hee_phone_display();
	if ( ! $phone ) {
		return '';
	}
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}

/**
 * Concierge email address.
 *
 * @return string
 */
function hee_email() {
	return (string) hee_option( 'email', '' );
}

/**
 * Read a post meta value.
 *
 * @param int|WP_Post $post    Post or ID.
 * @param string      $key     Meta key (without the hee_ prefix).
 * @param mixed       $default Fallback value.
 * @return mixed
 */
function hee_meta( $post, $key, $default = '' ) {
	$post_id = ( $post instanceof WP_Post ) ? $post->ID : (int) $post;
	$value   = get_post_meta( $post_id, 'hee_' . $key, true );
	if ( '' === $value || null === $value ) {
		return $default;
	}
	return $value;
}

/**
 * Read a term meta value.
 *
 * @param int|WP_Term $term    Term or ID.
 * @param string      $key     Meta key (without the hee_ prefix).
 * @param mixed       $default Fallback value.
 * @return mixed
 */
function hee_term_meta( $term, $key, $default = '' ) {
	$term_id = ( $term instanceof WP_Term ) ? $term->term_id : (int) $term;
	$value   = get_term_meta( $term_id, 'hee_' . $key, true );
	if ( '' === $value || null === $value ) {
		return $default;
	}
	return $value;
}

/**
 * Primary term of a taxonomy assigned to a post.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy slug.
 * @return WP_Term|null
 */
function hee_primary_term( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return null;
	}
	return $terms[0];
}

/**
 * Region slug a city belongs to (stored in city term meta).
 *
 * @param WP_Term $city City term.
 * @return string
 */
function hee_city_region_slug( $city ) {
	if ( ! $city instanceof WP_Term ) {
		return '';
	}
	return (string) hee_term_meta( $city, 'region_slug', '' );
}

/**
 * All regions, ordered by name.
 *
 * @return WP_Term[]
 */
function hee_get_regions() {
	$terms = get_terms( array(
		'taxonomy'   => 'hee_region',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	) );
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * All cities, optionally limited to one region.
 *
 * @param string $region_slug Region slug, or empty for all cities.
 * @return WP_Term[]
 */
function hee_get_cities( $region_slug = '' ) {
	$terms = get_terms( array(
		'taxonomy'   => 'hee_city',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	if ( '' === $region_slug ) {
		return $terms;
	}
	$out = array();
	foreach ( $terms as $term ) {
		if ( hee_city_region_slug( $term ) === $region_slug ) {
			$out[] = $term;
		}
	}
	return $out;
}

/**
 * Featured cities (term meta flag), falling back to the first cities.
 *
 * @param int $count Maximum number to return.
 * @return WP_Term[]
 */
function hee_get_featured_cities( $count = 8 ) {
	$all      = hee_get_cities();
	$featured = array();
	foreach ( $all as $term ) {
		if ( (bool) hee_term_meta( $term, 'featured', 0 ) ) {
			$featured[] = $term;
		}
	}
	$list = ! empty( $featured ) ? $featured : $all;
	return array_slice( $list, 0, max( 1, (int) $count ) );
}

/**
 * All profile types.
 *
 * @return WP_Term[]
 */
function hee_get_types() {
	$terms = get_terms( array(
		'taxonomy'   => 'hee_type',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	) );
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Featured profile types.
 *
 * @param int $count Maximum number to return.
 * @return WP_Term[]
 */
function hee_get_featured_types( $count = 8 ) {
	$all      = hee_get_types();
	$featured = array();
	foreach ( $all as $term ) {
		if ( (bool) hee_term_meta( $term, 'featured', 0 ) ) {
			$featured[] = $term;
		}
	}
	$list = ! empty( $featured ) ? $featured : $all;
	return array_slice( $list, 0, max( 1, (int) $count ) );
}

/**
 * All nationalities.
 *
 * @return WP_Term[]
 */
function hee_get_nationalities() {
	$terms = get_terms( array(
		'taxonomy'   => 'hee_nationality',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	) );
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Build a URL for a term, honouring the nested region/city structure.
 *
 * @param WP_Term $term Term object.
 * @return string
 */
function hee_term_url( $term ) {
	if ( ! $term instanceof WP_Term ) {
		return home_url( '/' );
	}
	$base = trailingslashit( home_url( '/' ) );
	switch ( $term->taxonomy ) {
		case 'hee_region':
			return $base . $term->slug . '/';
		case 'hee_city':
			$region = hee_city_region_slug( $term );
			if ( $region ) {
				return $base . $region . '/' . $term->slug . '/';
			}
			return $base . 'city/' . $term->slug . '/';
		case 'hee_type':
			return $base . 'browse/' . $term->slug . '/';
		case 'hee_nationality':
			return $base . 'nationality/' . $term->slug . '/';
	}
	return get_term_link( $term );
}

/**
 * URL of the profile directory (archive), with optional filter args.
 *
 * @param array $args Query args to append.
 * @return string
 */
function hee_directory_url( $args = array() ) {
	$url = get_post_type_archive_link( 'hee_profile' );
	if ( ! $url ) {
		$url = home_url( '/profiles/' );
	}
	if ( ! empty( $args ) ) {
		$url = add_query_arg( $args, $url );
	}
	return $url;
}

/**
 * URL of a utility page by slug (booking, cities, packages, register...).
 *
 * @param string $slug Page slug.
 * @return string
 */
function hee_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	$map = array(
		'booking'   => '/booking/',
		'cities'    => '/cities/',
		'packages'  => '/packages/',
		'register'  => '/register/',
		'directory' => '/profiles/',
		'reviews'   => '/reviews/',
		'about'     => '/about/',
		'contact'   => '/contact/',
	);
	return home_url( isset( $map[ $slug ] ) ? $map[ $slug ] : '/' . $slug . '/' );
}

/**
 * Availability state for a profile.
 *
 * @param WP_Post $post Profile post.
 * @return array{slug:string,label:string}
 */
function hee_profile_availability( $post ) {
	$states = array(
		'available' => __( 'Available Now', 'hollywood-elite' ),
		'limited'   => __( 'Limited Availability', 'hollywood-elite' ),
		'booked'    => __( 'Fully Booked', 'hollywood-elite' ),
		'offline'   => __( 'Currently Offline', 'hollywood-elite' ),
	);
	$state = (string) hee_meta( $post, 'available', 'available' );
	if ( ! isset( $states[ $state ] ) ) {
		$state = 'available';
	}
	return array(
		'slug'  => $state,
		'label' => $states[ $state ],
	);
}

/**
 * Human readable "location line" for a profile (City · Nationality).
 *
 * @param WP_Post $post Profile post.
 * @return string
 */
function hee_profile_location_line( $post ) {
	$parts = array();
	$city  = hee_primary_term( $post->ID, 'hee_city' );
	if ( $city ) {
		$parts[] = $city->name;
	}
	$nat = hee_primary_term( $post->ID, 'hee_nationality' );
	if ( $nat ) {
		$parts[] = $nat->name;
	}
	return implode( ' · ', $parts );
}

/**
 * Human readable stats line for a profile (age · height · rate).
 *
 * @param WP_Post $post Profile post.
 * @return string
 */
function hee_profile_stats_line( $post ) {
	$parts = array();
	$age   = (int) hee_meta( $post, 'age', 0 );
	if ( $age > 0 ) {
		/* translators: %d: age in years. */
		$parts[] = sprintf( __( '%d yrs', 'hollywood-elite' ), $age );
	}
	$height = (int) hee_meta( $post, 'height_cm', 0 );
	if ( $height > 0 ) {
		/* translators: %d: height in centimetres. */
		$parts[] = sprintf( __( '%d cm', 'hollywood-elite' ), $height );
	}
	$rate = (int) hee_meta( $post, 'rate', 0 );
	if ( $rate > 0 ) {
		$parts[] = hee_format_rate( $rate, $post );
	}
	return implode( ' · ', $parts );
}

/**
 * Format an hourly rate with currency symbol.
 *
 * @param int     $amount Amount.
 * @param WP_Post $post   Profile post (for currency meta).
 * @return string
 */
function hee_format_rate( $amount, $post = null ) {
	$currency = $post ? (string) hee_meta( $post, 'currency', 'USD' ) : 'USD';
	$symbol   = ( 'EUR' === $currency ) ? '€' : ( ( 'GBP' === $currency ) ? '£' : '$' );
	/* translators: %1$s: currency symbol, %2$s: amount. */
	return sprintf( __( 'from %1$s%2$s/hr', 'hollywood-elite' ), $symbol, number_format_i18n( (int) $amount ) );
}

/**
 * Gallery attachment IDs for a profile (featured image first).
 *
 * @param WP_Post $post Profile post.
 * @return int[]
 */
function hee_profile_gallery( $post ) {
	$ids = array();
	$featured = get_post_thumbnail_id( $post );
	if ( $featured ) {
		$ids[] = $featured;
	}
	$gallery = hee_meta( $post, 'gallery', array() );
	if ( is_array( $gallery ) ) {
		foreach ( $gallery as $id ) {
			$id = (int) $id;
			if ( $id > 0 && ! in_array( $id, $ids, true ) ) {
				$ids[] = $id;
			}
		}
	}
	return $ids;
}

/**
 * Split a comma separated meta string into a clean list.
 *
 * @param WP_Post $post Profile post.
 * @param string  $key  Meta key.
 * @return string[]
 */
function hee_profile_list( $post, $key ) {
	$raw = (string) hee_meta( $post, $key, '' );
	if ( '' === trim( $raw ) ) {
		return array();
	}
	$items = array_map( 'trim', explode( ',', $raw ) );
	return array_values( array_filter( $items ) );
}

/**
 * Featured profiles for the homepage "Featured" rail.
 *
 * @param int $count Maximum number to return.
 * @return WP_Post[]
 */
function hee_get_featured_profiles( $count = 6 ) {
	$query = new WP_Query( array(
		'post_type'      => 'hee_profile',
		'posts_per_page' => max( 1, (int) $count ),
		'post_status'    => 'publish',
		'meta_key'       => 'hee_featured_order',
		'orderby'        => array( 'meta_value_num' => 'ASC', 'date' => 'DESC' ),
		'no_found_rows'  => true,
	) );
	return $query->posts;
}

/**
 * Premium profiles for the homepage "Premium" rail.
 *
 * @param int $count Maximum number to return.
 * @return WP_Post[]
 */
function hee_get_premium_profiles( $count = 6 ) {
	$query = new WP_Query( array(
		'post_type'      => 'hee_profile',
		'posts_per_page' => max( 1, (int) $count ),
		'post_status'    => 'publish',
		'meta_query'     => array(
			array(
				'key'     => 'hee_premium',
				'value'   => '1',
				'compare' => '=',
			),
		),
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
	return $query->posts;
}

/**
 * Latest guest reviews.
 *
 * @param int $count Maximum number to return.
 * @return WP_Post[]
 */
function hee_get_reviews( $count = 3 ) {
	$query = new WP_Query( array(
		'post_type'      => 'hee_review',
		'posts_per_page' => max( 1, (int) $count ),
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
	return $query->posts;
}

/**
 * All published packages.
 *
 * @return WP_Post[]
 */
function hee_get_packages() {
	$query = new WP_Query( array(
		'post_type'      => 'hee_package',
		'posts_per_page' => 24,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	) );
	return $query->posts;
}

/**
 * Related profiles (same city first, then same type).
 *
 * @param WP_Post $post    Current profile.
 * @param int     $count   Maximum number to return.
 * @return WP_Post[]
 */
function hee_get_related_profiles( $post, $count = 3 ) {
	$tax_query = array( 'relation' => 'OR' );
	foreach ( array( 'hee_city', 'hee_type', 'hee_region' ) as $taxonomy ) {
		$terms = get_the_terms( $post->ID, $taxonomy );
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'term_id',
				'terms'    => wp_list_pluck( $terms, 'term_id' ),
			);
		}
	}
	$query = new WP_Query( array(
		'post_type'      => 'hee_profile',
		'posts_per_page' => max( 1, (int) $count ) + 1,
		'post_status'    => 'publish',
		'post__not_in'   => array( $post->ID ),
		'tax_query'      => $tax_query,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
	return array_slice( $query->posts, 0, max( 1, (int) $count ) );
}

/**
 * Count of published profiles (for stats).
 *
 * @return int
 */
function hee_profile_count() {
	$counts = wp_count_posts( 'hee_profile' );
	return isset( $counts->publish ) ? (int) $counts->publish : 0;
}

/**
 * Count of cities that have at least one profile.
 *
 * @return int
 */
function hee_city_count() {
	$count = 0;
	foreach ( hee_get_cities() as $city ) {
		if ( $city->count > 0 ) {
			$count++;
		}
	}
	return $count;
}

/**
 * Escape and output a theme option.
 *
 * @param string $key     Option key.
 * @param string $default Fallback value.
 */
function hee_the_option( $key, $default = '' ) {
	echo esc_html( (string) hee_option( $key, $default ) );
}
