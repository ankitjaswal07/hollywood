<?php
/**
 * Meta boxes: profile details, review rating, package pricing and term meta.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions for the companion profile meta box.
 *
 * @return array<string,array>
 */
function hee_profile_fields() {
	return array(
		'headline' => array(
			'label' => __( 'Headline', 'hollywood-elite' ),
			'type'  => 'text',
			'group' => __( 'Overview', 'hollywood-elite' ),
			'hint'  => __( 'Short tagline shown under the profile name.', 'hollywood-elite' ),
		),
		'age' => array(
			'label' => __( 'Age', 'hollywood-elite' ),
			'type'  => 'number',
			'group' => __( 'Overview', 'hollywood-elite' ),
			'attrs' => array( 'min' => 18, 'max' => 99 ),
		),
		'height_cm' => array(
			'label' => __( 'Height (cm)', 'hollywood-elite' ),
			'type'  => 'number',
			'group' => __( 'Overview', 'hollywood-elite' ),
			'attrs' => array( 'min' => 100, 'max' => 250 ),
		),
		'rate' => array(
			'label' => __( 'Hourly rate', 'hollywood-elite' ),
			'type'  => 'number',
			'group' => __( 'Rates', 'hollywood-elite' ),
			'hint'  => __( 'Leave empty to hide the rate.', 'hollywood-elite' ),
		),
		'rate_overnight' => array(
			'label' => __( 'Overnight rate', 'hollywood-elite' ),
			'type'  => 'number',
			'group' => __( 'Rates', 'hollywood-elite' ),
		),
		'rate_dinner' => array(
			'label' => __( 'Dinner date rate', 'hollywood-elite' ),
			'type'  => 'number',
			'group' => __( 'Rates', 'hollywood-elite' ),
		),
		'currency' => array(
			'label'   => __( 'Currency', 'hollywood-elite' ),
			'type'    => 'select',
			'group'   => __( 'Rates', 'hollywood-elite' ),
			'default' => 'USD',
			'options' => array(
				'USD' => 'USD — US Dollar ($)',
				'EUR' => 'EUR — Euro (€)',
				'GBP' => 'GBP — Pound Sterling (£)',
			),
		),
		'premium' => array(
			'label' => __( 'Premium companion', 'hollywood-elite' ),
			'type'  => 'checkbox',
			'group' => __( 'Visibility', 'hollywood-elite' ),
			'hint'  => __( 'Shows the Premium badge and lists the profile in the Premium Collection.', 'hollywood-elite' ),
		),
		'verified' => array(
			'label'   => __( 'Verified profile', 'hollywood-elite' ),
			'type'    => 'checkbox',
			'group'   => __( 'Visibility', 'hollywood-elite' ),
			'default' => 1,
		),
		'available' => array(
			'label'   => __( 'Availability', 'hollywood-elite' ),
			'type'    => 'select',
			'group'   => __( 'Visibility', 'hollywood-elite' ),
			'default' => 'available',
			'options' => array(
				'available' => __( 'Available now', 'hollywood-elite' ),
				'limited'   => __( 'Limited availability', 'hollywood-elite' ),
				'booked'    => __( 'Fully booked', 'hollywood-elite' ),
				'offline'   => __( 'Currently offline', 'hollywood-elite' ),
			),
		),
		'featured_order' => array(
			'label' => __( 'Featured order', 'hollywood-elite' ),
			'type'  => 'number',
			'group' => __( 'Visibility', 'hollywood-elite' ),
			'hint'  => __( 'Lower numbers appear first in the Featured rail. Leave empty to exclude.', 'hollywood-elite' ),
		),
		'phone' => array(
			'label' => __( 'Direct phone', 'hollywood-elite' ),
			'type'  => 'text',
			'group' => __( 'Contact', 'hollywood-elite' ),
			'hint'  => __( 'Shown on the profile. Falls back to the site concierge line when empty.', 'hollywood-elite' ),
		),
		'gallery' => array(
			'label' => __( 'Gallery images', 'hollywood-elite' ),
			'type'  => 'media',
			'group' => __( 'Gallery', 'hollywood-elite' ),
			'hint'  => __( 'Additional photos. The featured image is always shown first.', 'hollywood-elite' ),
		),
		'services' => array(
			'label' => __( 'Services', 'hollywood-elite' ),
			'type'  => 'textarea',
			'group' => __( 'Services', 'hollywood-elite' ),
			'hint'  => __( 'Comma separated, e.g. GFE, Dinner dates, Travel, Incalls.', 'hollywood-elite' ),
		),
		'flags' => array(
			'label' => __( 'Meeting options', 'hollywood-elite' ),
			'type'  => 'textarea',
			'group' => __( 'Services', 'hollywood-elite' ),
			'hint'  => __( 'Comma separated, e.g. Incalls, Outcalls, Hotels, Private residences.', 'hollywood-elite' ),
		),
		'seo_title' => array(
			'label' => __( 'SEO title', 'hollywood-elite' ),
			'type'  => 'text',
			'group' => __( 'SEO', 'hollywood-elite' ),
		),
		'seo_description' => array(
			'label' => __( 'SEO description', 'hollywood-elite' ),
			'type'  => 'textarea',
			'group' => __( 'SEO', 'hollywood-elite' ),
		),
	);
}

/**
 * Add the profile meta box.
 */
function hee_add_profile_meta_box() {
	add_meta_box(
		'hee_profile_details',
		__( 'Companion Details', 'hollywood-elite' ),
		'hee_render_profile_meta_box',
		'hee_profile',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'hee_add_profile_meta_box' );

/**
 * Render the profile meta box.
 *
 * @param WP_Post $post Post object.
 */
function hee_render_profile_meta_box( $post ) {
	wp_nonce_field( 'hee_profile_meta', 'hee_profile_meta_nonce' );
	$fields = hee_profile_fields();
	$groups = array();
	foreach ( $fields as $key => $field ) {
		$groups[ $field['group'] ][] = $key;
	}

	echo '<div class="hee-meta-groups">';
	foreach ( $groups as $group => $keys ) {
		echo '<fieldset class="hee-meta-group"><legend>' . esc_html( $group ) . '</legend>';
		foreach ( $keys as $key ) {
			$field = $fields[ $key ];
			$value = hee_meta( $post, $key, isset( $field['default'] ) ? $field['default'] : '' );
			echo '<p class="hee-meta-field">';
			echo '<label for="hee_' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label>';
			switch ( $field['type'] ) {
				case 'number':
					$attrs = isset( $field['attrs'] ) ? $field['attrs'] : array();
					echo '<input type="number" id="hee_' . esc_attr( $key ) . '" name="hee_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" class="regular-text" ' . hee_attrs_string( $attrs ) . '>';
					break;
				case 'select':
					echo '<select id="hee_' . esc_attr( $key ) . '" name="hee_' . esc_attr( $key ) . '">';
					foreach ( $field['options'] as $option_value => $option_label ) {
						echo '<option value="' . esc_attr( $option_value ) . '"' . selected( $value, $option_value, false ) . '>' . esc_html( $option_label ) . '</option>';
					}
					echo '</select>';
					break;
				case 'checkbox':
					echo '<input type="checkbox" id="hee_' . esc_attr( $key ) . '" name="hee_' . esc_attr( $key ) . '" value="1"' . checked( $value, 1, false ) . '>';
					break;
				case 'textarea':
					echo '<textarea id="hee_' . esc_attr( $key ) . '" name="hee_' . esc_attr( $key ) . '" rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>';
					break;
				case 'media':
					$ids = is_array( $value ) ? $value : array();
					echo '<input type="hidden" id="hee_' . esc_attr( $key ) . '" name="hee_' . esc_attr( $key ) . '" value="' . esc_attr( implode( ',', $ids ) ) . '">';
					echo '<button type="button" class="button hee-media-button" data-target="hee_' . esc_attr( $key ) . '">' . esc_html__( 'Select Images', 'hollywood-elite' ) . '</button>';
					echo '<span class="hee-media-count">' . esc_html( sprintf( __( '%d selected', 'hollywood-elite' ), count( $ids ) ) ) . '</span>';
					break;
				default:
					echo '<input type="text" id="hee_' . esc_attr( $key ) . '" name="hee_' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" class="regular-text">';
			}
			if ( ! empty( $field['hint'] ) ) {
				echo '<span class="description">' . esc_html( $field['hint'] ) . '</span>';
			}
			echo '</p>';
		}
		echo '</fieldset>';
	}
	echo '</div>';
}

/**
 * Build an attributes string for a number input.
 *
 * @param array $attrs Attributes.
 * @return string
 */
function hee_attrs_string( $attrs ) {
	$parts = array();
	foreach ( $attrs as $key => $value ) {
		$parts[] = $key . '="' . esc_attr( $value ) . '"';
	}
	return implode( ' ', $parts );
}

/**
 * Save the profile meta box.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function hee_save_profile_meta( $post_id, $post ) {
	if ( ! isset( $_POST['hee_profile_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hee_profile_meta_nonce'] ) ), 'hee_profile_meta' ) ) {
		return;
	}
	if ( 'hee_profile' !== $post->post_type || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( hee_profile_fields() as $key => $field ) {
		$meta_key = 'hee_' . $key;
		if ( 'checkbox' === $field['type'] ) {
			update_post_meta( $post_id, $meta_key, isset( $_POST[ $meta_key ] ) ? 1 : 0 );
			continue;
		}
		if ( ! isset( $_POST[ $meta_key ] ) ) {
			continue;
		}
		$raw = sanitize_text_field( wp_unslash( $_POST[ $meta_key ] ) );
		switch ( $field['type'] ) {
			case 'number':
				$value = '' === $raw ? '' : (int) $raw;
				break;
			case 'media':
				$value = array_values( array_filter( array_map( 'intval', explode( ',', $raw ) ) ) );
				break;
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			default:
				$value = $raw;
		}
		update_post_meta( $post_id, $meta_key, $value );
	}
}
add_action( 'save_post', 'hee_save_profile_meta', 10, 2 );

/* -------------------------------------------------------------------------
 * Review meta: rating + companion link.
 * ---------------------------------------------------------------------- */

/**
 * Add the review meta box.
 */
function hee_add_review_meta_box() {
	add_meta_box(
		'hee_review_details',
		__( 'Review Details', 'hollywood-elite' ),
		'hee_render_review_meta_box',
		'hee_review',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'hee_add_review_meta_box' );

/**
 * Render the review meta box.
 *
 * @param WP_Post $post Post object.
 */
function hee_render_review_meta_box( $post ) {
	wp_nonce_field( 'hee_review_meta', 'hee_review_meta_nonce' );
	$rating = (int) hee_meta( $post, 'rating', 5 );
	$guest  = (string) hee_meta( $post, 'guest', '' );

	echo '<p><label for="hee_rating">' . esc_html__( 'Rating (1–5)', 'hollywood-elite' ) . '</label>';
	echo '<input type="number" id="hee_rating" name="hee_rating" value="' . esc_attr( $rating ) . '" min="1" max="5" class="small-text"></p>';

	echo '<p><label for="hee_guest">' . esc_html__( 'Guest name / initials', 'hollywood-elite' ) . '</label>';
	echo '<input type="text" id="hee_guest" name="hee_guest" value="' . esc_attr( $guest ) . '" class="regular-text">';
	echo '<span class="description">' . esc_html__( 'Shown on the review. Use initials to keep guests anonymous.', 'hollywood-elite' ) . '</span></p>';
}

/**
 * Save the review meta box.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function hee_save_review_meta( $post_id, $post ) {
	if ( ! isset( $_POST['hee_review_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hee_review_meta_nonce'] ) ), 'hee_review_meta' ) ) {
		return;
	}
	if ( 'hee_review' !== $post->post_type || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['hee_rating'] ) ) {
		update_post_meta( $post_id, 'hee_rating', max( 1, min( 5, (int) $_POST['hee_rating'] ) ) );
	}
	if ( isset( $_POST['hee_guest'] ) ) {
		update_post_meta( $post_id, 'hee_guest', sanitize_text_field( wp_unslash( $_POST['hee_guest'] ) ) );
	}
}
add_action( 'save_post', 'hee_save_review_meta', 10, 2 );

/* -------------------------------------------------------------------------
 * Package meta: price + duration.
 * ---------------------------------------------------------------------- */

/**
 * Add the package meta box.
 */
function hee_add_package_meta_box() {
	add_meta_box(
		'hee_package_details',
		__( 'Package Details', 'hollywood-elite' ),
		'hee_render_package_meta_box',
		'hee_package',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'hee_add_package_meta_box' );

/**
 * Render the package meta box.
 *
 * @param WP_Post $post Post object.
 */
function hee_render_package_meta_box( $post ) {
	wp_nonce_field( 'hee_package_meta', 'hee_package_meta_nonce' );
	$price    = (string) hee_meta( $post, 'price', '' );
	$duration = (string) hee_meta( $post, 'duration', '' );

	echo '<p><label for="hee_price">' . esc_html__( 'Price (number, USD)', 'hollywood-elite' ) . '</label>';
	echo '<input type="number" id="hee_price" name="hee_price" value="' . esc_attr( $price ) . '" min="0" class="regular-text"></p>';

	echo '<p><label for="hee_duration">' . esc_html__( 'Duration label', 'hollywood-elite' ) . '</label>';
	echo '<input type="text" id="hee_duration" name="hee_duration" value="' . esc_attr( $duration ) . '" class="regular-text" placeholder="3 hours">';
	echo '<span class="description">' . esc_html__( 'Shown on the package card, e.g. "3 hours" or "Overnight".', 'hollywood-elite' ) . '</span></p>';
}

/**
 * Save the package meta box.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function hee_save_package_meta( $post_id, $post ) {
	if ( ! isset( $_POST['hee_package_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hee_package_meta_nonce'] ) ), 'hee_package_meta' ) ) {
		return;
	}
	if ( 'hee_package' !== $post->post_type || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['hee_price'] ) ) {
		update_post_meta( $post_id, 'hee_price', max( 0, (int) $_POST['hee_price'] ) );
	}
	if ( isset( $_POST['hee_duration'] ) ) {
		update_post_meta( $post_id, 'hee_duration', sanitize_text_field( wp_unslash( $_POST['hee_duration'] ) ) );
	}
}
add_action( 'save_post', 'hee_save_package_meta', 10, 2 );

/* -------------------------------------------------------------------------
 * Term meta: region / city / type extras.
 * ---------------------------------------------------------------------- */

/**
 * Term meta fields per taxonomy.
 *
 * @return array<string,array>
 */
function hee_term_meta_fields() {
	return array(
		'hee_region' => array(
			'blurb' => __( 'Short description', 'hollywood-elite' ),
			'image' => __( 'Image (attachment ID)', 'hollywood-elite' ),
		),
		'hee_city' => array(
			'region_slug' => __( 'Region slug (e.g. los-angeles-county)', 'hollywood-elite' ),
			'blurb'       => __( 'Short description', 'hollywood-elite' ),
			'image'       => __( 'Image (attachment ID)', 'hollywood-elite' ),
			'featured'    => __( 'Featured on homepage (1/0)', 'hollywood-elite' ),
		),
		'hee_type' => array(
			'blurb'    => __( 'Short description', 'hollywood-elite' ),
			'image'    => __( 'Image (attachment ID)', 'hollywood-elite' ),
			'featured' => __( 'Featured on homepage (1/0)', 'hollywood-elite' ),
		),
	);
}

/**
 * Add term meta fields to the taxonomy screens.
 *
 * @param string $taxonomy Taxonomy slug.
 */
function hee_add_term_meta_fields( $taxonomy ) {
	$fields = hee_term_meta_fields();
	if ( ! isset( $fields[ $taxonomy ] ) ) {
		return;
	}
	foreach ( $fields[ $taxonomy ] as $key => $label ) {
		?>
		<div class="form-field">
			<label for="hee_term_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<input type="text" name="hee_term_<?php echo esc_attr( $key ); ?>" id="hee_term_<?php echo esc_attr( $key ); ?>" value="">
		</div>
		<?php
	}
}
add_action( 'hee_region_add_form_fields', 'hee_add_term_meta_fields' );
add_action( 'hee_city_add_form_fields', 'hee_add_term_meta_fields' );
add_action( 'hee_type_add_form_fields', 'hee_add_term_meta_fields' );

/**
 * Add term meta fields to the edit screens.
 *
 * @param WP_Term $term Term object.
 */
function hee_edit_term_meta_fields( $term ) {
	$fields = hee_term_meta_fields();
	if ( ! isset( $fields[ $term->taxonomy ] ) ) {
		return;
	}
	foreach ( $fields[ $term->taxonomy ] as $key => $label ) {
		$value = hee_term_meta( $term, $key, '' );
		?>
		<tr class="form-field">
			<th scope="row"><label for="hee_term_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
			<td><input type="text" name="hee_term_<?php echo esc_attr( $key ); ?>" id="hee_term_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>"></td>
		</tr>
		<?php
	}
}
add_action( 'hee_region_edit_form_fields', 'hee_edit_term_meta_fields' );
add_action( 'hee_city_edit_form_fields', 'hee_edit_term_meta_fields' );
add_action( 'hee_type_edit_form_fields', 'hee_edit_term_meta_fields' );

/**
 * Save term meta.
 *
 * @param int    $term_id  Term ID.
 * @param string $taxonomy Taxonomy slug.
 */
function hee_save_term_meta( $term_id, $taxonomy ) {
	$fields = hee_term_meta_fields();
	if ( ! isset( $fields[ $taxonomy ] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	foreach ( $fields[ $taxonomy ] as $key => $label ) {
		$field = 'hee_term_' . $key;
		if ( isset( $_POST[ $field ] ) ) {
			update_term_meta( $term_id, 'hee_' . $key, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
}
add_action( 'created_hee_region', 'hee_save_term_meta', 10, 2 );
add_action( 'edited_hee_region', 'hee_save_term_meta', 10, 2 );
add_action( 'created_hee_city', 'hee_save_term_meta', 10, 2 );
add_action( 'edited_hee_city', 'hee_save_term_meta', 10, 2 );
add_action( 'created_hee_type', 'hee_save_term_meta', 10, 2 );
add_action( 'edited_hee_type', 'hee_save_term_meta', 10, 2 );
