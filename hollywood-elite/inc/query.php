<?php
/**
 * Directory query logic: filterable profile listings.
 *
 * Supports region / city / type taxonomies plus premium, verified,
 * availability, age range, maximum rate, keyword search and sorting — all
 * driven by query vars so the same listing powers the archive, taxonomy
 * pages, search and the directory page template.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build WP_Query arguments from the current directory filter query vars.
 *
 * @param array $args Base query arguments to merge into.
 * @return array
 */
function hee_directory_query_args( $args = array() ) {
	$args = wp_parse_args( $args, array(
		'post_type'      => 'hee_profile',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'hee_page' ) ),
	) );

	$tax_query  = array( 'relation' => 'AND' );
	$meta_query = array( 'relation' => 'AND' );

	// Taxonomy filters: region, city and profile type.
	foreach ( array(
		'hee_region' => 'hee_region',
		'hee_city'   => 'hee_city',
		'hee_type'   => 'hee_type',
	) as $var => $taxonomy ) {
		$slug = sanitize_title( (string) get_query_var( $var ) );
		if ( '' === $slug ) {
			continue;
		}
		$term = get_term_by( 'slug', $slug, $taxonomy );
		if ( ! $term ) {
			continue;
		}
		$tax_query[] = array(
			'taxonomy' => $taxonomy,
			'field'    => 'term_id',
			'terms'    => array( $term->term_id ),
		);
	}

	if ( count( $tax_query ) > 1 ) {
		$args['tax_query'] = $tax_query;
	}

	// Premium.
	if ( get_query_var( 'hee_premium' ) ) {
		$meta_query[] = array(
			'key'     => 'hee_premium',
			'value'   => '1',
			'compare' => '=',
		);
	}

	// Verified.
	if ( get_query_var( 'hee_verified' ) ) {
		$meta_query[] = array(
			'key'     => 'hee_verified',
			'value'   => '1',
			'compare' => '=',
		);
	}

	// Availability.
	$available = sanitize_text_field( (string) get_query_var( 'hee_available' ) );
	if ( '' !== $available ) {
		if ( 'available' === $available ) {
			// "Available now" includes companions with limited availability.
			$meta_query[] = array(
				'key'     => 'hee_available',
				'value'   => array( 'available', 'limited' ),
				'compare' => 'IN',
			);
		} elseif ( in_array( $available, array( 'limited', 'booked', 'offline' ), true ) ) {
			$meta_query[] = array(
				'key'     => 'hee_available',
				'value'   => $available,
				'compare' => '=',
			);
		}
	}

	// Age range.
	$min_age = (int) get_query_var( 'hee_min_age' );
	if ( $min_age > 0 ) {
		$meta_query[] = array(
			'key'     => 'hee_age',
			'value'   => $min_age,
			'type'    => 'NUMERIC',
			'compare' => '>=',
		);
	}

	$max_age = (int) get_query_var( 'hee_max_age' );
	if ( $max_age > 0 ) {
		$meta_query[] = array(
			'key'     => 'hee_age',
			'value'   => $max_age,
			'type'    => 'NUMERIC',
			'compare' => '<=',
		);
	}

	// Maximum hourly rate.
	$max_rate = (int) get_query_var( 'hee_max_rate' );
	if ( $max_rate > 0 ) {
		$meta_query[] = array(
			'key'     => 'hee_rate',
			'value'   => $max_rate,
			'type'    => 'NUMERIC',
			'compare' => '<=',
		);
	}

	// Custom pagination var used by the directory page template.
	$page_var = (int) get_query_var( 'hee_page' );
	if ( $page_var > 1 ) {
		$args['paged'] = $page_var;
	}

	if ( count( $meta_query ) > 1 ) {
		$args['meta_query'] = $meta_query;
	}

	// Keyword search across title, content and excerpt.
	$keyword = sanitize_text_field( (string) get_query_var( 'hee_s' ) );
	if ( '' !== $keyword ) {
		$args['hee_keyword'] = $keyword;
	}

	// Sorting.
	$sort = sanitize_text_field( (string) get_query_var( 'hee_sort' ) );
	switch ( $sort ) {
		case 'rate-asc':
		case 'rate-desc':
			$args['meta_key'] = 'hee_rate';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = ( 'rate-asc' === $sort ) ? 'ASC' : 'DESC';
			break;
		case 'age-asc':
		case 'age-desc':
			$args['meta_key'] = 'hee_age';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = ( 'age-asc' === $sort ) ? 'ASC' : 'DESC';
			break;
		case 'name':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		default:
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
	}

	return $args;
}

/**
 * Search the whole profile for a keyword (title, content, excerpt).
 *
 * WP_Query's `s` parameter already covers title/content/excerpt, so we simply
 * map the custom `hee_s` var onto it.
 *
 * @param array $args Query args.
 * @return array
 */
function hee_directory_apply_keyword( $args ) {
	if ( ! empty( $args['hee_keyword'] ) ) {
		$args['s'] = $args['hee_keyword'];
		unset( $args['hee_keyword'] );
	}
	return $args;
}
add_filter( 'hee_directory_query_args', 'hee_directory_apply_keyword' );

/**
 * Run a profile query with the active directory filters.
 *
 * @param array $args Overrides.
 * @return WP_Query
 */
function hee_directory_query_run( $args = array() ) {
	$args = apply_filters( 'hee_directory_query_args', hee_directory_query_args( $args ) );
	return new WP_Query( $args );
}

/**
 * Apply directory filters to the main query on archive/taxonomy listings.
 *
 * @param WP_Query $query Main query.
 */
function hee_directory_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$is_listing = is_post_type_archive( 'hee_profile' )
		|| is_tax( array( 'hee_region', 'hee_city', 'hee_type', 'hee_nationality' ) );

	if ( ! $is_listing ) {
		return;
	}

	$post_types = (array) $query->get( 'post_type' );
	if ( ! empty( $post_types ) && ! in_array( 'hee_profile', $post_types, true ) ) {
		return;
	}

	$query->set( 'post_type', 'hee_profile' );

	$existing_tax = $query->get( 'tax_query' );

	foreach ( hee_directory_query_args( array( 'posts_per_page' => (int) get_option( 'posts_per_page', 12 ) ) ) as $key => $value ) {
		if ( in_array( $key, array( 'post_type', 'post_status', 'paged', 'posts_per_page', 'hee_keyword' ), true ) ) {
			continue;
		}
		$query->set( $key, $value );
	}

	// Preserve the taxonomy constraint of the archive being viewed so that
	// filters never widen the listing beyond the current city / region / type.
	if ( ! empty( $existing_tax ) && $query->get( 'tax_query' ) ) {
		$existing = (array) $existing_tax;
		$ours     = (array) $query->get( 'tax_query' );
		unset( $existing['relation'], $ours['relation'] );
		$merged = array_merge( array_values( $existing ), array_values( $ours ) );
		$merged['relation'] = 'AND';
		$query->set( 'tax_query', $merged );
	}

	// Keyword search.
	$keyword = sanitize_text_field( (string) get_query_var( 'hee_s' ) );
	if ( '' !== $keyword ) {
		$query->set( 's', $keyword );
	}

	// Sorting defaults.
	$sort = sanitize_text_field( (string) get_query_var( 'hee_sort' ) );
	if ( '' === $sort ) {
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'hee_directory_query' );

/**
 * Keep the directory listing free of the sticky-posts behaviour.
 *
 * @param WP_Query $query Main query.
 */
function hee_directory_no_sticky( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( is_post_type_archive( 'hee_profile' ) || is_tax( array( 'hee_region', 'hee_city', 'hee_type', 'hee_nationality' ) ) ) {
		$query->set( 'ignore_sticky_posts', true );
	}
}
add_action( 'pre_get_posts', 'hee_directory_no_sticky' );

/**
 * Build the filter form action URL (current listing, filters preserved).
 *
 * @param string $base Optional explicit base URL.
 * @return string
 */
function hee_filter_form_action( $base = '' ) {
	if ( '' !== $base ) {
		return $base;
	}
	if ( is_tax() ) {
		$link = get_term_link( get_queried_object() );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	if ( is_post_type_archive( 'hee_profile' ) ) {
		return (string) get_post_type_archive_link( 'hee_profile' );
	}
	if ( is_singular() ) {
		return (string) get_permalink();
	}
	return hee_directory_url();
}

/**
 * Whether any directory filter is active.
 *
 * @return bool
 */
function hee_filters_active() {
	foreach ( array( 'hee_region', 'hee_city', 'hee_type', 'hee_premium', 'hee_verified', 'hee_available', 'hee_min_age', 'hee_max_age', 'hee_max_rate', 'hee_sort', 'hee_s' ) as $var ) {
		if ( '' !== (string) get_query_var( $var ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Clear-filters URL for the current listing.
 *
 * @return string
 */
function hee_clear_filters_url() {
	return hee_filter_form_action();
}

/**
 * Canonical listing URL for the active filters.
 *
 * Region and city filters navigate to their nested term archives (which are
 * the SEO-correct pages for those listings); every other filter is passed as
 * a query argument on the directory.
 *
 * @return string
 */
function hee_filtered_url() {
	$region = sanitize_title( (string) get_query_var( 'hee_region' ) );
	$city   = sanitize_title( (string) get_query_var( 'hee_city' ) );
	$type   = sanitize_title( (string) get_query_var( 'hee_type' ) );

	$passed = array();
	foreach ( array( 'hee_premium', 'hee_verified', 'hee_available', 'hee_min_age', 'hee_max_age', 'hee_max_rate', 'hee_sort', 'hee_s' ) as $var ) {
		$value = get_query_var( $var );
		if ( '' !== (string) $value ) {
			$passed[ $var ] = sanitize_text_field( (string) $value );
		}
	}

	if ( $city ) {
		$term = get_term_by( 'slug', $city, 'hee_city' );
		if ( $term ) {
			return add_query_arg( $passed, hee_term_url( $term ) );
		}
	}

	if ( $region ) {
		$term = get_term_by( 'slug', $region, 'hee_region' );
		if ( $term ) {
			return add_query_arg( $passed, hee_term_url( $term ) );
		}
	}

	if ( $type ) {
		$term = get_term_by( 'slug', $type, 'hee_type' );
		if ( $term ) {
			return add_query_arg( $passed, hee_term_url( $term ) );
		}
	}

	return add_query_arg( $passed, hee_directory_url() );
}
add_filter( 'hee_filter_action', 'hee_filtered_url' );
