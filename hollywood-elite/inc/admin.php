<?php
/**
 * Admin tweaks: list columns, enquiry meta box, dashboard notice.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add columns to the companion list table.
 *
 * @param array $columns Columns.
 * @return array
 */
function hee_profile_columns( $columns ) {
	$columns['hee_city']     = __( 'City', 'hollywood-elite' );
	$columns['hee_rate']     = __( 'Rate', 'hollywood-elite' );
	$columns['hee_premium']  = __( 'Premium', 'hollywood-elite' );
	$columns['hee_verified'] = __( 'Verified', 'hollywood-elite' );
	$columns['hee_status']   = __( 'Availability', 'hollywood-elite' );
	return $columns;
}
add_filter( 'manage_hee_profile_posts_columns', 'hee_profile_columns' );

/**
 * Render companion list columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function hee_profile_column_content( $column, $post_id ) {
	$post = get_post( $post_id );
	switch ( $column ) {
		case 'hee_city':
			$city = hee_primary_term( $post_id, 'hee_city' );
			echo $city ? esc_html( $city->name ) : '—';
			break;
		case 'hee_rate':
			$rate = (int) hee_meta( $post, 'rate', 0 );
			echo $rate > 0 ? esc_html( hee_format_rate( $rate, $post ) ) : '—';
			break;
		case 'hee_premium':
			echo (bool) hee_meta( $post, 'premium', 0 ) ? '★' : '—';
			break;
		case 'hee_verified':
			echo (bool) hee_meta( $post, 'verified', 0 ) ? '✓' : '—';
			break;
		case 'hee_status':
			echo esc_html( hee_profile_availability( $post )['label'] );
			break;
	}
}
add_action( 'manage_hee_profile_posts_custom_column', 'hee_profile_column_content', 10, 2 );

/**
 * Add columns to the enquiry list table.
 *
 * @param array $columns Columns.
 * @return array
 */
function hee_enquiry_columns( $columns ) {
	$columns['hee_type']  = __( 'Type', 'hollywood-elite' );
	$columns['hee_email'] = __( 'Email', 'hollywood-elite' );
	$columns['hee_date']  = __( 'Received', 'hollywood-elite' );
	return $columns;
}
add_filter( 'manage_hee_enquiry_posts_columns', 'hee_enquiry_columns' );

/**
 * Render enquiry list columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function hee_enquiry_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'hee_type':
			echo esc_html( (string) get_post_meta( $post_id, 'hee_enquiry_type', true ) );
			break;
		case 'hee_email':
			echo esc_html( (string) get_post_meta( $post_id, 'hee_guest_email', true ) );
			break;
		case 'hee_date':
			echo esc_html( get_the_date( __( 'Y-m-d H:i', 'hollywood-elite' ), $post_id ) );
			break;
	}
}
add_action( 'manage_hee_enquiry_posts_custom_column', 'hee_enquiry_column_content', 10, 2 );

/**
 * Show enquiry details in a read-only meta box.
 */
function hee_add_enquiry_meta_box() {
	add_meta_box(
		'hee_enquiry_details',
		__( 'Enquiry Details', 'hollywood-elite' ),
		'hee_render_enquiry_meta_box',
		'hee_enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'hee_add_enquiry_meta_box' );

/**
 * Render the enquiry meta box.
 *
 * @param WP_Post $post Post object.
 */
function hee_render_enquiry_meta_box( $post ) {
	$fields = array(
		'type'  => __( 'Type', 'hollywood-elite' ),
		'name'  => __( 'Name', 'hollywood-elite' ),
		'email' => __( 'Email', 'hollywood-elite' ),
		'phone' => __( 'Phone', 'hollywood-elite' ),
		'city'  => __( 'City', 'hollywood-elite' ),
		'date'  => __( 'Preferred date', 'hollywood-elite' ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, 'hee_' . ( 'type' === $key ? 'enquiry_type' : 'guest_' . $key ), true );
		if ( 'date' === $key ) {
			$value = get_post_meta( $post->ID, 'hee_date', true );
		}
		if ( '' === (string) $value ) {
			continue;
		}
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( (string) $value ) . '</td></tr>';
	}
	$profile_id = (int) get_post_meta( $post->ID, 'hee_profile_id', true );
	if ( $profile_id > 0 ) {
		echo '<tr><th>' . esc_html__( 'Companion', 'hollywood-elite' ) . '</th><td>' . esc_html( get_the_title( $profile_id ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Remove the "Posts" menu for non-admins is intentionally not done — the
 * theme keeps the standard WordPress structure.
 */
