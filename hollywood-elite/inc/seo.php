<?php
/**
 * SEO: meta titles, descriptions and Open Graph output.
 *
 * Per-profile SEO fields (hee_seo_title / hee_seo_description) take priority;
 * sensible defaults are generated from the profile name, city and region.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build the meta title for the current page.
 *
 * @param string $title Default title.
 * @return string
 */
function hee_meta_title( $title ) {
	if ( is_singular( 'hee_profile' ) ) {
		$post  = get_queried_object();
		$custom = (string) hee_meta( $post, 'seo_title', '' );
		if ( '' !== $custom ) {
			return $custom;
		}
		$city   = hee_primary_term( $post->ID, 'hee_city' );
		$region = hee_primary_term( $post->ID, 'hee_region' );
		$place  = $city ? $city->name : ( $region ? $region->name : '' );
		/* translators: 1: companion name, 2: city/region. */
		return $place
			? sprintf( __( '%1$s — %2$s | %3$s', 'hollywood-elite' ), get_the_title( $post ), $place, hee_brand_name() )
			: sprintf( __( '%1$s | %2$s', 'hollywood-elite' ), get_the_title( $post ), hee_brand_name() );
	}

	if ( is_tax( 'hee_city' ) ) {
		$term = get_queried_object();
		/* translators: 1: city name, 2: brand name. */
		return sprintf( __( '%1$s Companions | %2$s', 'hollywood-elite' ), $term->name, hee_brand_name() );
	}

	if ( is_tax( 'hee_region' ) ) {
		$term = get_queried_object();
		/* translators: 1: region name, 2: brand name. */
		return sprintf( __( '%1$s Companions | %2$s', 'hollywood-elite' ), $term->name, hee_brand_name() );
	}

	if ( is_tax( 'hee_type' ) ) {
		$term = get_queried_object();
		/* translators: 1: type name, 2: brand name. */
		return sprintf( __( '%1$s | %2$s', 'hollywood-elite' ), $term->name, hee_brand_name() );
	}

	if ( is_post_type_archive( 'hee_profile' ) ) {
		/* translators: %s: brand name. */
		return sprintf( __( 'Companion Directory | %s', 'hollywood-elite' ), hee_brand_name() );
	}

	if ( is_front_page() ) {
		$tagline = get_bloginfo( 'description' );
		return $tagline ? get_bloginfo( 'name' ) . ' — ' . $tagline : get_bloginfo( 'name' );
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'hee_meta_title', 20 );

/**
 * Build the meta description for the current page.
 *
 * @return string
 */
function hee_meta_description() {
	if ( is_singular( 'hee_profile' ) ) {
		$post   = get_queried_object();
		$custom = (string) hee_meta( $post, 'seo_description', '' );
		if ( '' !== $custom ) {
			return $custom;
		}
		$headline = (string) hee_meta( $post, 'headline', '' );
		if ( '' !== $headline ) {
			return $headline;
		}
		$excerpt = get_the_excerpt( $post );
		if ( $excerpt ) {
			return wp_trim_words( wp_strip_all_tags( $excerpt ), 30, '…' );
		}
		$city = hee_primary_term( $post->ID, 'hee_city' );
		/* translators: 1: companion name, 2: city. */
		return sprintf( __( 'Meet %1$s, an independent companion in %2$s. View photos, rates and availability, and book through the Hollywood Elite concierge.', 'hollywood-elite' ), get_the_title( $post ), $city ? $city->name : __( 'Los Angeles', 'hollywood-elite' ) );
	}

	if ( is_tax( 'hee_city' ) ) {
		$term = get_queried_object();
		$blurb = (string) hee_term_meta( $term, 'blurb', '' );
		if ( '' !== $blurb ) {
			return $blurb;
		}
		/* translators: %s: city name. */
		return sprintf( __( 'Browse independent companions in %s. Verified profiles, transparent rates and 24/7 concierge booking.', 'hollywood-elite' ), $term->name );
	}

	if ( is_tax( 'hee_region' ) ) {
		$term = get_queried_object();
		$blurb = (string) hee_term_meta( $term, 'blurb', '' );
		if ( '' !== $blurb ) {
			return $blurb;
		}
		/* translators: %s: region name. */
		return sprintf( __( 'Browse independent companions across %s. Verified profiles, transparent rates and 24/7 concierge booking.', 'hollywood-elite' ), $term->name );
	}

	if ( is_post_type_archive( 'hee_profile' ) ) {
		return __( 'Browse verified independent companions across Los Angeles and Orange County. Filter by city, type, availability and rate.', 'hollywood-elite' );
	}

	if ( is_front_page() ) {
		return __( 'Hollywood Elite Escorts — a discreet referral network of independent companions across Los Angeles and Orange County. Browse verified profiles and book through our 24/7 concierge.', 'hollywood-elite' );
	}

	if ( is_singular() || is_page() ) {
		$excerpt = get_the_excerpt();
		if ( $excerpt ) {
			return wp_trim_words( wp_strip_all_tags( $excerpt ), 30, '…' );
		}
	}

	return get_bloginfo( 'description' );
}

/**
 * Output meta description + Open Graph tags.
 */
function hee_seo_head() {
	$description = hee_meta_description();
	$title       = wp_get_document_title();
	$request     = isset( $GLOBALS['wp']->request ) ? (string) $GLOBALS['wp']->request : '';
	$url         = $request ? home_url( '/' . ltrim( $request, '/' ) . '/' ) : home_url( '/' );
	$image       = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_queried_object_id(), 'hee-wide' );
	}
	if ( ! $image ) {
		$hero_image = (int) hee_option( 'hero_image', 0 );
		if ( $hero_image > 0 ) {
			$image = wp_get_attachment_image_url( $hero_image, 'hee-wide' );
		}
	}

	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( is_singular() ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'hee_seo_head', 5 );

/**
 * Canonical URL.
 */
function hee_canonical() {
	global $wp;
	$request = isset( $wp->request ) ? $wp->request : '';
	echo '<link rel="canonical" href="' . esc_url( home_url( '/' . $request . '/' ) ) . '">' . "\n";
}
add_action( 'wp_head', 'hee_canonical', 4 );
