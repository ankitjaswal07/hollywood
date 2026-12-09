<?php
/**
 * Template tags: breadcrumbs, badges, icons, phone links, ratings, pagination.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline SVG icons used across the theme.
 *
 * @param string $name Icon name.
 * @return string
 */
function hee_icon( $name ) {
	$icons = array(
		'star'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2l2.9 6.26 6.6.57-5 4.36 1.5 6.45L12 16.9 5.99 19.64 7.5 13.19l-5-4.36 6.6-.57z"/></svg>',
		'crown'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 8l4.5 4L12 5l4.5 7L21 8l-1.6 10H4.6L3 8zm1.8 12h14.4v1.6H4.8z"/></svg>',
		'check'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9.2 16.2L4.8 11.8l-1.4 1.4 5.8 5.8L20.6 7.6l-1.4-1.4z"/></svg>',
		'phone'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>',
		'pin'      => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>',
		'clock'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.2 14.2L11 13V7h1.5v5.2l4.5 2.7-.8 1.3z"/></svg>',
		'arrow'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M13.2 5.8L20.4 13l-7.2 7.2-1.4-1.4 4.6-4.6H3v-2h13.4l-4.6-4.6z"/></svg>',
		'arrow-l'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M10.8 5.8L3.6 13l7.2 7.2 1.4-1.4-4.6-4.6H21v-2H7.6l4.6-4.6z"/></svg>',
		'search'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15.5 14h-.8l-.3-.3a6.5 6.5 0 1 0-.7.7l.3.3v.8l5 5 1.5-1.5-5-5zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9z"/></svg>',
		'mail'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>',
		'shield'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2l8 3v6c0 5-3.4 9.7-8 11-4.6-1.3-8-6-8-11V5l8-3z"/></svg>',
		'expand'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 4h6v2H6v4H4V4zm10 0h6v6h-2V6h-4V4zM4 14h2v4h4v2H4v-6zm14 0h2v6h-6v-2h4v-4z"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Output a breadcrumb trail for the current page.
 */
function hee_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}
	$items = array(
		array( 'label' => __( 'Home', 'hollywood-elite' ), 'url' => home_url( '/' ) ),
	);

	if ( is_singular( 'hee_profile' ) ) {
		$post   = get_queried_object();
		$city   = hee_primary_term( $post->ID, 'hee_city' );
		$region = hee_primary_term( $post->ID, 'hee_region' );
		if ( ! $region && $city ) {
			$region_slug = hee_city_region_slug( $city );
			if ( $region_slug ) {
				$region = get_term_by( 'slug', $region_slug, 'hee_region' );
			}
		}
		if ( $region ) {
			$items[] = array( 'label' => $region->name, 'url' => hee_term_url( $region ) );
		}
		if ( $city ) {
			$items[] = array( 'label' => $city->name, 'url' => hee_term_url( $city ) );
		}
		$items[] = array( 'label' => get_the_title( $post ), 'url' => '' );
	} elseif ( is_tax( 'hee_city' ) ) {
		$term   = get_queried_object();
		$region = hee_city_region_slug( $term );
		if ( $region ) {
			$region_term = get_term_by( 'slug', $region, 'hee_region' );
			if ( $region_term ) {
				$items[] = array( 'label' => $region_term->name, 'url' => hee_term_url( $region_term ) );
			}
		}
		$items[] = array( 'label' => $term->name, 'url' => '' );
	} elseif ( is_tax( 'hee_region' ) ) {
		$items[] = array( 'label' => get_queried_object()->name, 'url' => '' );
	} elseif ( is_tax( 'hee_type' ) ) {
		$items[] = array( 'label' => __( 'Browse', 'hollywood-elite' ), 'url' => hee_directory_url() );
		$items[] = array( 'label' => get_queried_object()->name, 'url' => '' );
	} elseif ( is_tax( 'hee_nationality' ) ) {
		$items[] = array( 'label' => __( 'Nationalities', 'hollywood-elite' ), 'url' => hee_directory_url() );
		$items[] = array( 'label' => get_queried_object()->name, 'url' => '' );
	} elseif ( is_post_type_archive( 'hee_profile' ) ) {
		$items[] = array( 'label' => __( 'Companions', 'hollywood-elite' ), 'url' => '' );
	} elseif ( is_page( 'reviews' ) ) {
		$items[] = array( 'label' => __( 'Guest Reviews', 'hollywood-elite' ), 'url' => '' );
	} elseif ( is_singular() ) {
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_page() ) {
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_search() ) {
		$items[] = array( 'label' => __( 'Search', 'hollywood-elite' ), 'url' => '' );
	} elseif ( is_home() ) {
		$items[] = array( 'label' => __( 'Journal', 'hollywood-elite' ), 'url' => '' );
	} elseif ( is_category() || is_tag() ) {
		$items[] = array( 'label' => __( 'Journal', 'hollywood-elite' ), 'url' => home_url( '/journal/' ) );
		$items[] = array( 'label' => single_term_title( '', false ), 'url' => '' );
	}

	echo '<nav class="hee-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'hollywood-elite' ) . '"><ol>';
	foreach ( $items as $i => $item ) {
		$last = ( $i === count( $items ) - 1 );
		echo '<li>';
		if ( $item['url'] && ! $last ) {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
		} else {
			echo '<span aria-current="page">' . esc_html( $item['label'] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/**
 * Output the phone link.
 *
 * @param string $class Extra class.
 */
function hee_phone_link( $class = '' ) {
	$display = hee_phone_display();
	if ( ! $display ) {
		return;
	}
	echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( hee_phone_href() ) . '">' . esc_html( $display ) . '</a>';
}

/**
 * Output star rating markup for a review.
 *
 * @param int $rating Rating 1-5.
 */
function hee_star_rating( $rating ) {
	$rating = max( 1, min( 5, (int) $rating ) );
	echo '<span class="hee-stars" role="img" aria-label="' . esc_attr( sprintf( __( '%d out of 5 stars', 'hollywood-elite' ), $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		echo '<span class="hee-stars__star' . ( $i <= $rating ? ' is-on' : '' ) . '">' . hee_icon( 'star' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</span>';
}

/**
 * Output pagination links.
 */
function hee_pagination() {
	$links = paginate_links( array(
		'prev_text' => hee_icon( 'arrow-l' ) . '<span>' . esc_html__( 'Prev', 'hollywood-elite' ) . '</span>',
		'next_text' => '<span>' . esc_html__( 'Next', 'hollywood-elite' ) . '</span>' . hee_icon( 'arrow' ),
		'type'      => 'list',
	) );
	if ( $links ) {
		echo '<nav class="hee-pagination" aria-label="' . esc_attr__( 'Pagination', 'hollywood-elite' ) . '">' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Output the availability dot + label.
 *
 * @param WP_Post $post Profile post.
 */
function hee_availability_badge( $post ) {
	$availability = hee_profile_availability( $post );
	echo '<span class="hee-dot hee-dot--' . esc_attr( $availability['slug'] ) . '"><span class="hee-dot__pip" aria-hidden="true"></span>' . esc_html( $availability['label'] ) . '</span>';
}

/**
 * Output premium / verified badges for a profile.
 *
 * @param WP_Post $post Profile post.
 */
function hee_profile_badges( $post ) {
	if ( (bool) hee_meta( $post, 'premium', 0 ) ) {
		echo '<span class="hee-badge hee-badge--premium">' . hee_icon( 'crown' ) . '<span>' . esc_html__( 'Premium', 'hollywood-elite' ) . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( (bool) hee_meta( $post, 'verified', 0 ) ) {
		echo '<span class="hee-badge hee-badge--verified">' . hee_icon( 'check' ) . '<span>' . esc_html__( 'Verified', 'hollywood-elite' ) . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Image URL for a term (term meta image, with placeholder fallback).
 *
 * @param WP_Term $term Term object.
 * @param string  $size Image size.
 * @return string
 */
function hee_term_image_url( $term, $size = 'hee-city' ) {
	$image_id = (int) hee_term_meta( $term, 'image', 0 );
	if ( $image_id > 0 ) {
		$url = wp_get_attachment_image_url( $image_id, $size );
		if ( $url ) {
			return $url;
		}
	}
	return HEE_URI . 'assets/images/placeholder-city.svg';
}

/**
 * Profile card image URL (featured image or placeholder).
 *
 * @param WP_Post $post Profile post.
 * @param string  $size Image size.
 * @return string
 */
function hee_profile_image_url( $post, $size = 'hee-card' ) {
	if ( has_post_thumbnail( $post ) ) {
		$url = get_the_post_thumbnail_url( $post, $size );
		if ( $url ) {
			return $url;
		}
	}
	return HEE_URI . 'assets/images/placeholder-profile.svg';
}

/**
 * Number formatted with leading zero (01, 02...).
 *
 * @param int $number Number.
 * @return string
 */
function hee_number( $number ) {
	return str_pad( (string) $number, 2, '0', STR_PAD_LEFT );
}
