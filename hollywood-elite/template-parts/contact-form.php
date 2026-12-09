<?php
/**
 * Contact form.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="hee-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<?php wp_nonce_field( 'hee_contact', 'hee_contact_nonce' ); ?>
	<input type="hidden" name="action" value="hee_contact">

	<?php do_action( 'hee_form_notice' ); ?>

	<div class="hee-form__row">
		<div class="hee-form__field">
			<label for="hee-contact-name"><?php esc_html_e( 'Name', 'hollywood-elite' ); ?> *</label>
			<input id="hee-contact-name" type="text" name="hee_contact_name" required autocomplete="name">
		</div>
		<div class="hee-form__field">
			<label for="hee-contact-email"><?php esc_html_e( 'Email', 'hollywood-elite' ); ?> *</label>
			<input id="hee-contact-email" type="email" name="hee_contact_email" required autocomplete="email">
		</div>
	</div>

	<div class="hee-form__field">
		<label for="hee-contact-message"><?php esc_html_e( 'How can we help?', 'hollywood-elite' ); ?> *</label>
		<textarea id="hee-contact-message" name="hee_contact_message" rows="5" required></textarea>
	</div>

	<button type="submit" class="hee-btn hee-btn--gold hee-btn--lg hee-btn--block">
		<?php esc_html_e( 'Send Message', 'hollywood-elite' ); ?>
	</button>
	<p class="hee-form__privacy">
		<?php esc_html_e( 'Discreet, confidential and answered by a real concierge.', 'hollywood-elite' ); ?>
	</p>
</form>
