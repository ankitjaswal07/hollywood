<?php
/**
 * 18+ age gate.
 *
 * Visitors must confirm they are of legal age before the site content is
 * shown. Verification is stored in a cookie for 30 days. The gate can be
 * disabled from Appearance → Customize → Hollywood Elite — Age Gate.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the age gate is enabled.
 *
 * @return bool
 */
function hee_age_gate_enabled() {
	return (bool) hee_option( 'age_gate_enabled', 1 );
}

/**
 * Whether the current visitor has verified their age.
 *
 * @return bool
 */
function hee_age_verified() {
	return isset( $_COOKIE['hee_age_verified'] ) && '1' === $_COOKIE['hee_age_verified'];
}

/**
 * Handle the age gate confirmation.
 */
function hee_age_gate_confirm() {
	if ( ! isset( $_POST['hee_age_gate_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hee_age_gate_nonce'] ) ), 'hee_age_gate' ) ) {
		return;
	}
	setcookie( 'hee_age_verified', '1', time() + 30 * DAY_IN_SECONDS, '/' );
	wp_safe_redirect( home_url( '/' ) );
	exit;
}
add_action( 'admin_post_hee_age_gate', 'hee_age_gate_confirm' );
add_action( 'admin_post_nopriv_hee_age_gate', 'hee_age_gate_confirm' );

/**
 * Render the age gate overlay in the footer when required.
 */
function hee_age_gate_overlay() {
	if ( ! hee_age_gate_enabled() || hee_age_verified() || is_admin() ) {
		return;
	}
	$text = (string) hee_option( 'age_gate_text', 'This website contains content intended for adults aged 18 and over. By entering you confirm that you are of legal age in your jurisdiction.' );
	?>
	<div class="hee-age-gate" id="hee-age-gate" role="dialog" aria-modal="true" aria-labelledby="hee-age-gate-title">
		<div class="hee-age-gate__card">
			<span class="hee-age-gate__star" aria-hidden="true">★</span>
			<h2 class="hee-age-gate__title" id="hee-age-gate-title"><?php esc_html_e( 'Are you 18 or older?', 'hollywood-elite' ); ?></h2>
			<p class="hee-age-gate__text"><?php echo esc_html( $text ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'hee_age_gate', 'hee_age_gate_nonce' ); ?>
				<input type="hidden" name="action" value="hee_age_gate">
				<button type="submit" class="hee-btn hee-btn--gold hee-btn--block"><?php esc_html_e( 'Yes, I am 18 or older', 'hollywood-elite' ); ?></button>
			</form>
			<p class="hee-age-gate__exit">
				<a href="https://www.google.com/"><?php esc_html_e( 'No, take me back', 'hollywood-elite' ); ?></a>
			</p>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'hee_age_gate_overlay', 99 );

/**
 * Lock body scroll while the gate is visible.
 */
function hee_age_gate_body_class( $classes ) {
	if ( hee_age_gate_enabled() && ! hee_age_verified() && ! is_admin() ) {
		$classes[] = 'hee-age-gate-locked';
	}
	return $classes;
}
add_filter( 'body_class', 'hee_age_gate_body_class' );
