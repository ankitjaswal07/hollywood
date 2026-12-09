<?php
/**
 * Package card.
 *
 * Accepts: package (WP_Post), index (int).
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$package = isset( $args['package'] ) ? $args['package'] : get_post();
$index   = isset( $args['index'] ) ? (int) $args['index'] : 0;

if ( ! $package ) {
	return;
}

$price    = (int) hee_meta( $package, 'price', 0 );
$duration = (string) hee_meta( $package, 'duration', '' );
?>
<article class="hee-card hee-card--package">
	<?php if ( has_post_thumbnail( $package ) ) : ?>
		<a class="hee-card__media hee-card__media--package" href="<?php echo esc_url( get_permalink( $package ) ); ?>">
			<?php echo get_the_post_thumbnail( $package, 'hee-city', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
			<span class="hee-card__veil" aria-hidden="true"></span>
		</a>
	<?php endif; ?>
	<div class="hee-card__body">
		<?php if ( $index > 0 ) : ?>
			<span class="hee-card__package-index" aria-hidden="true"><?php echo esc_html( hee_number( $index ) ); ?></span>
		<?php endif; ?>
		<h3 class="hee-card__title">
			<a href="<?php echo esc_url( get_permalink( $package ) ); ?>"><?php echo esc_html( get_the_title( $package ) ); ?></a>
		</h3>
		<div class="hee-card__package-body">
			<?php echo wp_kses_post( wpautop( $package->post_content ) ); ?>
		</div>
		<div class="hee-card__package-foot">
			<?php if ( $price > 0 ) : ?>
				<span class="hee-card__package-price">$<?php echo esc_html( number_format_i18n( $price ) ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $duration ) : ?>
				<span class="hee-card__package-duration"><?php echo esc_html( $duration ); ?></span>
			<?php endif; ?>
		</div>
		<a class="hee-btn hee-btn--gold hee-btn--block" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
			<?php esc_html_e( 'Reserve This Package', 'hollywood-elite' ); ?>
		</a>
	</div>
</article>
