<?php
/**
 * Companion profile card.
 *
 * Accepts: profile (WP_Post), index (int), variant (string).
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$profile = isset( $args['profile'] ) ? $args['profile'] : get_post();
$index   = isset( $args['index'] ) ? (int) $args['index'] : 0;
$variant = isset( $args['variant'] ) ? (string) $args['variant'] : '';

if ( ! $profile ) {
	return;
}

$location = hee_profile_location_line( $profile );
$stats    = hee_profile_stats_line( $profile );
$image    = hee_profile_image_url( $profile );
?>
<article class="hee-card hee-card--profile<?php echo $variant ? ' hee-card--' . esc_attr( $variant ) : ''; ?>">
	<a class="hee-card__media" href="<?php echo esc_url( get_permalink( $profile ) ); ?>">
		<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title( $profile ) ); ?>" loading="lazy" decoding="async" width="720" height="960">
		<span class="hee-card__veil" aria-hidden="true"></span>
		<?php if ( $index > 0 ) : ?>
			<span class="hee-card__index" aria-hidden="true"><?php echo esc_html( hee_number( $index ) ); ?></span>
		<?php endif; ?>
		<span class="hee-card__badges">
			<?php hee_profile_badges( $profile ); ?>
		</span>
		<span class="hee-card__availability">
			<?php hee_availability_badge( $profile ); ?>
		</span>
	</a>

	<div class="hee-card__body">
		<h3 class="hee-card__title">
			<a href="<?php echo esc_url( get_permalink( $profile ) ); ?>"><?php echo esc_html( get_the_title( $profile ) ); ?></a>
		</h3>
		<?php if ( $location ) : ?>
			<p class="hee-card__location"><?php echo esc_html( $location ); ?></p>
		<?php endif; ?>
		<?php if ( $stats ) : ?>
			<p class="hee-card__stats"><?php echo esc_html( $stats ); ?></p>
		<?php endif; ?>
		<a class="hee-card__cta" href="<?php echo esc_url( get_permalink( $profile ) ); ?>">
			<?php esc_html_e( 'View Profile', 'hollywood-elite' ); ?>
			<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
</article>
