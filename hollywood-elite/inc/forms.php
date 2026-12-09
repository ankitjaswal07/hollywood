<?php
/**
 * Form handling: booking enquiries, companion registration and newsletter.
 *
 * Submissions are stored as private `hee_enquiry` posts and emailed to the
 * concierge address. All handlers verify nonces and sanitize input.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create an enquiry post.
 *
 * @param string $type    Enquiry type (booking / register / contact).
 * @param string $title   Post title.
 * @param string $body    Post content.
 * @param array  $meta    Extra meta key/value pairs.
 * @return int|false
 */
function hee_create_enquiry( $type, $title, $body, $meta = array() ) {
	$post_id = wp_insert_post( array(
		'post_type'    => 'hee_enquiry',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_content' => $body,
		'post_author'  => 0,
	), true );

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return false;
	}

	update_post_meta( $post_id, 'hee_enquiry_type', $type );
	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, 'hee_' . $key, $value );
	}
	return $post_id;
}

/**
 * Email the concierge about a new enquiry.
 *
 * @param string $subject Subject line.
 * @param string $body    Message body.
 */
function hee_notify_concierge( $subject, $body ) {
	$to = hee_email();
	if ( ! $to ) {
		$to = get_option( 'admin_email' );
	}
	if ( ! $to ) {
		return;
	}
	wp_mail( $to, $subject, $body, array( 'Content-Type: text/plain; charset=UTF-8' ) );
}

/**
 * Handle the booking form.
 */
function hee_handle_booking() {
	if ( ! isset( $_POST['hee_booking_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hee_booking_nonce'] ) ), 'hee_booking' ) ) {
		return;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['hee_book_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['hee_book_email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['hee_book_phone'] ?? '' ) );
	$profile = isset( $_POST['hee_book_profile'] ) ? (int) $_POST['hee_book_profile'] : 0;
	$date    = sanitize_text_field( wp_unslash( $_POST['hee_book_date'] ?? '' ) );
	$city    = sanitize_text_field( wp_unslash( $_POST['hee_book_city'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['hee_book_message'] ?? '' ) );

	if ( '' === $name || '' === $email || ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'hee_notice', 'invalid', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}

	$profile_name = $profile > 0 ? get_the_title( $profile ) : __( 'General booking', 'hollywood-elite' );

	$body = sprintf(
		/* translators: 1: guest name, 2: email, 3: phone, 4: profile, 5: date, 6: city, 7: message. */
		__( "New booking request\n\nName: %1\$s\nEmail: %2\$s\nPhone: %3\$s\nCompanion: %4\$s\nPreferred date: %5\$s\nCity: %6\$s\n\nMessage:\n%7\$s", 'hollywood-elite' ),
		$name, $email, $phone, $profile_name, $date, $city, $message
	);

	hee_create_enquiry( 'booking', sprintf( __( 'Booking — %s', 'hollywood-elite' ), $name ), $body, array(
		'guest_name'  => $name,
		'guest_email' => $email,
		'guest_phone' => $phone,
		'profile_id'  => $profile,
		'date'        => $date,
		'city'        => $city,
	) );

	hee_notify_concierge(
		sprintf( __( '[%s] New booking request from %s', 'hollywood-elite' ), get_bloginfo( 'name' ), $name ),
		$body
	);

	wp_safe_redirect( add_query_arg( 'hee_notice', 'booking-sent', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
	exit;
}
add_action( 'admin_post_hee_booking', 'hee_handle_booking' );
add_action( 'admin_post_nopriv_hee_booking', 'hee_handle_booking' );

/**
 * Handle the companion registration form.
 */
function hee_handle_register() {
	if ( ! isset( $_POST['hee_register_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hee_register_nonce'] ) ), 'hee_register' ) ) {
		return;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['hee_reg_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['hee_reg_email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['hee_reg_phone'] ?? '' ) );
	$city    = sanitize_text_field( wp_unslash( $_POST['hee_reg_city'] ?? '' ) );
	$age     = isset( $_POST['hee_reg_age'] ) ? (int) $_POST['hee_reg_age'] : 0;
	$message = sanitize_textarea_field( wp_unslash( $_POST['hee_reg_message'] ?? '' ) );

	if ( '' === $name || '' === $email || ! is_email( $email ) || $age < 18 ) {
		wp_safe_redirect( add_query_arg( 'hee_notice', 'invalid', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}

	$body = sprintf(
		/* translators: 1: name, 2: email, 3: phone, 4: city, 5: age, 6: message. */
		__( "New companion application\n\nName: %1\$s\nEmail: %2\$s\nPhone: %3\$s\nCity: %4\$s\nAge: %5\$d\n\nMessage:\n%6\$s", 'hollywood-elite' ),
		$name, $email, $phone, $city, $age, $message
	);

	hee_create_enquiry( 'register', sprintf( __( 'Application — %s', 'hollywood-elite' ), $name ), $body, array(
		'guest_name'  => $name,
		'guest_email' => $email,
		'guest_phone' => $phone,
		'city'        => $city,
		'age'         => $age,
	) );

	hee_notify_concierge(
		sprintf( __( '[%s] New companion application from %s', 'hollywood-elite' ), get_bloginfo( 'name' ), $name ),
		$body
	);

	wp_safe_redirect( add_query_arg( 'hee_notice', 'register-sent', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
	exit;
}
add_action( 'admin_post_hee_register', 'hee_handle_register' );
add_action( 'admin_post_nopriv_hee_register', 'hee_handle_register' );

/**
 * Handle the contact form.
 */
function hee_handle_contact() {
	if ( ! isset( $_POST['hee_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hee_contact_nonce'] ) ), 'hee_contact' ) ) {
		return;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['hee_contact_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['hee_contact_email'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['hee_contact_message'] ?? '' ) );

	if ( '' === $name || '' === $email || ! is_email( $email ) || '' === $message ) {
		wp_safe_redirect( add_query_arg( 'hee_notice', 'invalid', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}

	$body = sprintf(
		/* translators: 1: name, 2: email, 3: message. */
		__( "New contact message\n\nName: %1\$s\nEmail: %2\$s\n\nMessage:\n%3\$s", 'hollywood-elite' ),
		$name, $email, $message
	);

	hee_create_enquiry( 'contact', sprintf( __( 'Contact — %s', 'hollywood-elite' ), $name ), $body, array(
		'guest_name'  => $name,
		'guest_email' => $email,
	) );

	hee_notify_concierge(
		sprintf( __( '[%s] New contact message from %s', 'hollywood-elite' ), get_bloginfo( 'name' ), $name ),
		$body
	);

	wp_safe_redirect( add_query_arg( 'hee_notice', 'contact-sent', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
	exit;
}
add_action( 'admin_post_hee_contact', 'hee_handle_contact' );
add_action( 'admin_post_nopriv_hee_contact', 'hee_handle_contact' );

/**
 * Handle the newsletter signup (stored as an enquiry).
 */
function hee_handle_newsletter() {
	if ( ! isset( $_POST['hee_newsletter_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hee_newsletter_nonce'] ) ), 'hee_newsletter' ) ) {
		return;
	}

	$email = sanitize_email( wp_unslash( $_POST['hee_newsletter_email'] ?? '' ) );
	if ( '' === $email || ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'hee_notice', 'invalid', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}

	hee_create_enquiry( 'newsletter', sprintf( __( 'Newsletter — %s', 'hollywood-elite' ), $email ), __( 'Newsletter signup.', 'hollywood-elite' ), array(
		'guest_email' => $email,
	) );

	wp_safe_redirect( add_query_arg( 'hee_notice', 'newsletter-sent', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
	exit;
}
add_action( 'admin_post_hee_newsletter', 'hee_handle_newsletter' );
add_action( 'admin_post_nopriv_hee_newsletter', 'hee_handle_newsletter' );

/**
 * Render a form notice from the ?hee_notice= query var.
 */
function hee_form_notice() {
	$notice = isset( $_GET['hee_notice'] ) ? sanitize_text_field( wp_unslash( $_GET['hee_notice'] ) ) : '';
	if ( '' === $notice ) {
		return;
	}
	$messages = array(
		'booking-sent'    => __( 'Thank you — your booking request has been received. Our concierge will reply shortly.', 'hollywood-elite' ),
		'register-sent'   => __( 'Thank you — your application has been received. Our team will be in touch.', 'hollywood-elite' ),
		'contact-sent'    => __( 'Thank you — your message has been sent.', 'hollywood-elite' ),
		'newsletter-sent' => __( 'You have been added to the list. Welcome to the inner circle.', 'hollywood-elite' ),
		'invalid'         => __( 'Please complete all required fields with a valid email address.', 'hollywood-elite' ),
	);
	if ( ! isset( $messages[ $notice ] ) ) {
		return;
	}
	$class = ( 'invalid' === $notice ) ? 'hee-notice hee-notice--error' : 'hee-notice hee-notice--success';
	echo '<p class="' . esc_attr( $class ) . '" role="status">' . esc_html( $messages[ $notice ] ) . '</p>';
}
add_action( 'hee_form_notice', 'hee_form_notice' );
