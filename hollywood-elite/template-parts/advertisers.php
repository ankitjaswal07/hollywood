<?php
/**
 * Register / advertisers call to action.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="hee-advertisers">
	<div class="hee-shell hee-advertisers__inner">
		<div class="hee-advertisers__copy">
			<span class="hee-advertisers__kicker"><?php esc_html_e( 'For Companions', 'hollywood-elite' ); ?></span>
			<h2 class="hee-advertisers__title"><?php esc_html_e( 'Join the network behind the marquee', 'hollywood-elite' ); ?></h2>
			<p class="hee-advertisers__text">
				<?php esc_html_e( 'Independent companions enjoy a curated audience, a real concierge who promotes them, and a reputation that opens doors across Los Angeles and Orange County. Applications are reviewed personally and kept strictly confidential.', 'hollywood-elite' ); ?>
			</p>
		</div>
		<div class="hee-advertisers__actions">
			<a class="hee-btn hee-btn--gold hee-btn--lg" href="<?php echo esc_url( hee_page_url( 'register' ) ); ?>">
				<?php esc_html_e( 'Apply to Register', 'hollywood-elite' ); ?>
				<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<?php if ( hee_email() ) : ?>
				<a class="hee-btn hee-btn--ghost hee-btn--lg" href="mailto:<?php echo esc_attr( antispambot( hee_email() ) ); ?>">
					<?php echo esc_html( antispambot( hee_email() ) ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
