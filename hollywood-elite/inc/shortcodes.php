<?php
/**
 * Shortcodes for embedding directory content anywhere.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * [hee_profiles] — grid of companion cards.
 *
 * Attributes: count, premium, verified, city, type, region, sort.
 *
 * @param array|string $atts Attributes.
 * @return string
 */
function hee_shortcode_profiles( $atts ) {
	$atts = shortcode_atts( array(
		'count'    => 6,
		'premium'  => '',
		'verified' => '',
		'city'     => '',
		'type'     => '',
		'region'   => '',
		'sort'     => 'date',
	), $atts, 'hee_profiles' );

	$args = array(
		'post_type'      => 'hee_profile',
		'posts_per_page' => max( 1, (int) $atts['count'] ),
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	$tax_query = array();
	foreach ( array( 'city' => 'hee_city', 'type' => 'hee_type', 'region' => 'hee_region' ) as $attr => $taxonomy ) {
		if ( '' !== $atts[ $attr ] ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_title', explode( ',', $atts[ $attr ] ) ),
			);
		}
	}
	if ( ! empty( $tax_query ) ) {
		$args['tax_query'] = $tax_query;
	}

	$meta_query = array();
	if ( '1' === $atts['premium'] ) {
		$meta_query[] = array( 'key' => 'hee_premium', 'value' => '1', 'compare' => '=' );
	}
	if ( '1' === $atts['verified'] ) {
		$meta_query[] = array( 'key' => 'hee_verified', 'value' => '1', 'compare' => '=' );
	}
	if ( ! empty( $meta_query ) ) {
		$args['meta_query'] = $meta_query;
	}

	if ( 'rate-asc' === $atts['sort'] || 'rate-desc' === $atts['sort'] ) {
		$args['meta_key'] = 'hee_rate';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = ( 'rate-asc' === $atts['sort'] ) ? 'ASC' : 'DESC';
	}

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return '';
	}

	ob_start();
	echo '<div class="hee-grid hee-grid--profiles">';
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'template-parts/card-profile', null, array( 'profile' => get_post() ) );
	}
	echo '</div>';
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'hee_profiles', 'hee_shortcode_profiles' );

/**
 * [hee_reviews] — grid of review cards.
 *
 * @param array|string $atts Attributes.
 * @return string
 */
function hee_shortcode_reviews( $atts ) {
	$atts  = shortcode_atts( array( 'count' => 3 ), $atts, 'hee_reviews' );
	$reviews = hee_get_reviews( (int) $atts['count'] );
	if ( empty( $reviews ) ) {
		return '';
	}
	ob_start();
	echo '<div class="hee-grid hee-grid--reviews">';
	foreach ( $reviews as $review ) {
		get_template_part( 'template-parts/card-review', null, array( 'review' => $review ) );
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'hee_reviews', 'hee_shortcode_reviews' );

/**
 * [hee_packages] — grid of package cards.
 *
 * @param array|string $atts Attributes.
 * @return string
 */
function hee_shortcode_packages( $atts ) {
	$atts     = shortcode_atts( array( 'count' => 3 ), $atts, 'hee_packages' );
	$packages = array_slice( hee_get_packages(), 0, max( 1, (int) $atts['count'] ) );
	if ( empty( $packages ) ) {
		return '';
	}
	ob_start();
	echo '<div class="hee-grid hee-grid--packages">';
	foreach ( $packages as $package ) {
		get_template_part( 'template-parts/card-package', null, array( 'package' => $package ) );
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'hee_packages', 'hee_shortcode_packages' );

/**
 * [hee_cities] — grid of city cards.
 *
 * @param array|string $atts Attributes.
 * @return string
 */
function hee_shortcode_cities( $atts ) {
	$atts   = shortcode_atts( array( 'count' => 8 ), $atts, 'hee_cities' );
	$cities = hee_get_featured_cities( (int) $atts['count'] );
	if ( empty( $cities ) ) {
		return '';
	}
	ob_start();
	echo '<div class="hee-grid hee-grid--cities">';
	foreach ( $cities as $i => $city ) {
		get_template_part( 'template-parts/card-city', null, array( 'term' => $city, 'index' => $i + 1 ) );
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'hee_cities', 'hee_shortcode_cities' );

/**
 * [hee_booking_form] — booking form.
 *
 * @param array|string $atts Attributes.
 * @return string
 */
function hee_shortcode_booking_form( $atts ) {
	$atts    = shortcode_atts( array( 'profile' => 0 ), $atts, 'hee_booking_form' );
	$profile = (int) $atts['profile'];
	ob_start();
	get_template_part( 'template-parts/booking-form', null, array( 'profile_id' => $profile ) );
	return ob_get_clean();
}
add_shortcode( 'hee_booking_form', 'hee_shortcode_booking_form' );
