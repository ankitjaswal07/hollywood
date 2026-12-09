<?php
/**
 * About / why-us section.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$points = array(
	array(
		'icon'  => 'shield',
		'title' => __( 'Personally Verified', 'hollywood-elite' ),
		'text'  => __( 'Every companion is met, vetted and verified in person before a single profile goes live.', 'hollywood-elite' ),
	),
	array(
		'icon'  => 'clock',
		'title' => __( 'Around the Clock', 'hollywood-elite' ),
		'text'  => __( 'A real concierge answers the phone 24 hours a day, 7 days a week — no call centres, no bots.', 'hollywood-elite' ),
	),
	array(
		'icon'  => 'star',
		'title' => __( 'Transparent Rates', 'hollywood-elite' ),
		'text'  => __( 'Rates are published on every profile. No surprises, no hidden fees, ever.', 'hollywood-elite' ),
	),
	array(
		'icon'  => 'check',
		'title' => __( 'Discreet by Design', 'hollywood-elite' ),
		'text'  => __( 'Billing is discreet, communication is private, and your privacy is protected at every step.', 'hollywood-elite' ),
	),
);
?>
<section class="hee-about">
	<div class="hee-shell">
		<div class="hee-about__intro">
			<p class="hee-about__kicker"><?php esc_html_e( 'Why Hollywood Elite', 'hollywood-elite' ); ?></p>
			<h2 class="hee-about__title"><?php esc_html_e( 'A decade of trust, one introduction at a time', 'hollywood-elite' ); ?></h2>
			<p class="hee-about__text">
				<?php esc_html_e( 'Since 2012 we have connected discerning guests with the finest independent companions in Los Angeles and Orange County. We are not a directory of strangers — we are a small, personally-run network where every profile is verified and every booking is handled by someone who knows the companions by name.', 'hollywood-elite' ); ?>
			</p>
			<a class="hee-btn hee-btn--ghost" href="<?php echo esc_url( hee_page_url( 'about' ) ); ?>">
				<?php esc_html_e( 'Our Story', 'hollywood-elite' ); ?>
				<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<div class="hee-about__grid">
			<?php foreach ( $points as $point ) : ?>
				<div class="hee-about__point">
					<span class="hee-about__icon"><?php echo hee_icon( $point['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php echo esc_html( $point['title'] ); ?></h3>
					<p><?php echo esc_html( $point['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
