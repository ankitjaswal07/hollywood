<?php
/**
 * Companion registration form.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cities = hee_get_cities();
?>
<form class="hee-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<?php wp_nonce_field( 'hee_register', 'hee_register_nonce' ); ?>
	<input type="hidden" name="action" value="hee_register">

	<?php do_action( 'hee_form_notice' ); ?>

	<div class="hee-form__row">
		<div class="hee-form__field">
			<label for="hee-reg-name"><?php esc_html_e( 'Working name', 'hollywood-elite' ); ?> *</label>
			<input id="hee-reg-name" type="text" name="hee_reg_name" required autocomplete="name">
		</div>
		<div class="hee-form__field">
			<label for="hee-reg-age"><?php esc_html_e( 'Age', 'hollywood-elite' ); ?> *</label>
			<input id="hee-reg-age" type="number" name="hee_reg_age" min="18" max="99" required>
		</div>
	</div>

	<div class="hee-form__row">
		<div class="hee-form__field">
			<label for="hee-reg-email"><?php esc_html_e( 'Email', 'hollywood-elite' ); ?> *</label>
			<input id="hee-reg-email" type="email" name="hee_reg_email" required autocomplete="email">
		</div>
		<div class="hee-form__field">
			<label for="hee-reg-phone"><?php esc_html_e( 'Phone', 'hollywood-elite' ); ?></label>
			<input id="hee-reg-phone" type="tel" name="hee_reg_phone" autocomplete="tel">
		</div>
	</div>

	<div class="hee-form__field">
		<label for="hee-reg-city"><?php esc_html_e( 'Primary city', 'hollywood-elite' ); ?></label>
		<select id="hee-reg-city" name="hee_reg_city">
			<option value=""><?php esc_html_e( 'Select a city', 'hollywood-elite' ); ?></option>
			<?php foreach ( $cities as $city ) : ?>
				<option value="<?php echo esc_attr( $city->name ); ?>"><?php echo esc_html( $city->name ); ?></option>
			<?php endforeach; ?>
			<option value="<?php esc_attr_e( 'Other', 'hollywood-elite' ); ?>"><?php esc_html_e( 'Other / will travel', 'hollywood-elite' ); ?></option>
		</select>
	</div>

	<div class="hee-form__field">
		<label for="hee-reg-message"><?php esc_html_e( 'About you', 'hollywood-elite' ); ?></label>
		<textarea id="hee-reg-message" name="hee_reg_message" rows="4" placeholder="<?php esc_attr_e( 'A few lines about you, your look, and the kind of engagements you enjoy…', 'hollywood-elite' ); ?>"></textarea>
	</div>

	<label class="hee-form__check">
		<input type="checkbox" required>
		<span><?php esc_html_e( 'I confirm I am 18 or older and the information above is accurate.', 'hollywood-elite' ); ?></span>
	</label>

	<button type="submit" class="hee-btn hee-btn--gold hee-btn--lg hee-btn--block">
		<?php esc_html_e( 'Submit Application', 'hollywood-elite' ); ?>
	</button>
	<p class="hee-form__privacy">
		<?php esc_html_e( 'Applications are reviewed personally and kept strictly confidential. We never publish your details without permission.', 'hollywood-elite' ); ?>
	</p>
</form>
