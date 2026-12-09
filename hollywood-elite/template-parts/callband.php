<?php
/**
 * Concierge call band.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="hee-callband">
	<div class="hee-shell hee-callband__inner">
		<div class="hee-callband__copy">
			<span class="hee-callband__kicker"><?php esc_html_e( 'The Concierge Desk', 'hollywood-elite' ); ?></span>
			<h2 class="hee-callband__title"><?php esc_html_e( 'One call. Zero fuss. Total discretion.', 'hollywood-elite' ); ?></h2>
			<p class="hee-callband__text">
				<?php esc_html_e( 'Our concierge answers around the clock — tell us who you would like to meet and we will arrange everything, from the suite to the champagne.', 'hollywood-elite' ); ?>
			</p>
		</div>
		<div class="hee-callband__actions">
			<?php if ( hee_phone_display() ) : ?>
				<a class="hee-btn hee-btn--gold hee-btn--lg" href="<?php echo esc_url( hee_phone_href() ); ?>">
					<?php echo hee_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo esc_html( hee_phone_display() ); ?>
				</a>
			<?php endif; ?>
			<a class="hee-btn hee-btn--ghost hee-btn--lg" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
				<?php esc_html_e( 'Reservation Form', 'hollywood-elite' ); ?>
			</a>
		</div>
	</div>
</section>
