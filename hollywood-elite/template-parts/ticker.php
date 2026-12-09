<?php
/**
 * Star ticker strip.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = array(
	__( 'Independent Companions', 'hollywood-elite' ),
	__( 'Personally Verified', 'hollywood-elite' ),
	__( 'Discreet by Design', 'hollywood-elite' ),
	__( '24/7 Concierge Desk', 'hollywood-elite' ),
	__( 'Los Angeles & Orange County', 'hollywood-elite' ),
	__( '18+ Referral Service', 'hollywood-elite' ),
);
?>
<div class="hee-ticker" aria-hidden="true">
	<div class="hee-ticker__track">
		<?php for ( $repeat = 0; $repeat < 2; $repeat++ ) : ?>
			<span class="hee-ticker__group">
				<?php foreach ( $items as $item ) : ?>
					<span class="hee-ticker__item"><?php echo esc_html( $item ); ?><span class="hee-ticker__star">★</span></span>
				<?php endforeach; ?>
			</span>
		<?php endfor; ?>
	</div>
</div>
