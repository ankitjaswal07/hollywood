<?php
/**
 * Booking form.
 *
 * Accepts: profile_id (int) — preselects a companion.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$profile_id = isset( $args['profile_id'] ) ? (int) $args['profile_id'] : 0;
$profiles   = new WP_Query( array(
	'post_type'      => 'hee_profile',
	'posts_per_page' => 100,
	'post_status'    => 'publish',
	'orderby'        => 'title',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );
$cities = hee_get_cities();
?>
<form class="hee-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<?php wp_nonce_field( 'hee_booking', 'hee_booking_nonce' ); ?>
	<input type="hidden" name="action" value="hee_booking">

	<?php do_action( 'hee_form_notice' ); ?>

	<div class="hee-form__row">
		<div class="hee-form__field">
			<label for="hee-book-name"><?php esc_html_e( 'Your name', 'hollywood-elite' ); ?> *</label>
			<input id="hee-book-name" type="text" name="hee_book_name" required autocomplete="name">
		</div>
		<div class="hee-form__field">
			<label for="hee-book-email"><?php esc_html_e( 'Email', 'hollywood-elite' ); ?> *</label>
			<input id="hee-book-email" type="email" name="hee_book_email" required autocomplete="email">
		</div>
	</div>

	<div class="hee-form__row">
		<div class="hee-form__field">
			<label for="hee-book-phone"><?php esc_html_e( 'Phone', 'hollywood-elite' ); ?></label>
			<input id="hee-book-phone" type="tel" name="hee_book_phone" autocomplete="tel">
		</div>
		<div class="hee-form__field">
			<label for="hee-book-profile"><?php esc_html_e( 'Companion', 'hollywood-elite' ); ?></label>
			<select id="hee-book-profile" name="hee_book_profile">
				<option value="0"><?php esc_html_e( 'No preference — concierge to advise', 'hollywood-elite' ); ?></option>
				<?php
				while ( $profiles->have_posts() ) :
					$profiles->the_post();
					?>
					<option value="<?php the_ID(); ?>"<?php selected( get_the_ID(), $profile_id ); ?>><?php the_title(); ?></option>
				<?php endwhile; ?>
			</select>
		</div>
	</div>

	<div class="hee-form__row">
		<div class="hee-form__field">
			<label for="hee-book-date"><?php esc_html_e( 'Preferred date', 'hollywood-elite' ); ?></label>
			<input id="hee-book-date" type="date" name="hee_book_date">
		</div>
		<div class="hee-form__field">
			<label for="hee-book-city"><?php esc_html_e( 'City', 'hollywood-elite' ); ?></label>
			<select id="hee-book-city" name="hee_book_city">
				<option value=""><?php esc_html_e( 'Select a city', 'hollywood-elite' ); ?></option>
				<?php foreach ( $cities as $city ) : ?>
					<option value="<?php echo esc_attr( $city->name ); ?>"><?php echo esc_html( $city->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>

	<div class="hee-form__field">
		<label for="hee-book-message"><?php esc_html_e( 'Message', 'hollywood-elite' ); ?></label>
		<textarea id="hee-book-message" name="hee_book_message" rows="4" placeholder="<?php esc_attr_e( 'Tell us about the evening you have in mind…', 'hollywood-elite' ); ?>"></textarea>
	</div>

	<button type="submit" class="hee-btn hee-btn--gold hee-btn--lg hee-btn--block">
		<?php esc_html_e( 'Request This Introduction', 'hollywood-elite' ); ?>
	</button>
	<p class="hee-form__privacy">
		<?php esc_html_e( 'Your details are used only to arrange your booking and are never shared. 18+ only.', 'hollywood-elite' ); ?>
	</p>
</form>
<?php
wp_reset_postdata();
