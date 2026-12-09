<?php
/**
 * Homepage hero.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kicker    = (string) hee_option( 'hero_kicker', 'Los Angeles · Orange County · Est. 2012' );
$title     = (string) hee_option( 'hero_title', 'Hollywood’s Finest, At Your Service' );
$subtitle  = (string) hee_option( 'hero_subtitle', 'An 18+ referral network of independent companions across Los Angeles and Orange County.' );
$primary   = (string) hee_option( 'hero_primary_label', 'Explore Profiles' );
$secondary = (string) hee_option( 'hero_secondary_label', 'Book Now' );
$hero_id   = (int) hee_option( 'hero_image', 0 );
$hero_url  = $hero_id > 0 ? wp_get_attachment_image_url( $hero_id, 'hee-wide' ) : HEE_URI . 'assets/images/placeholder-hero.svg';
$profiles  = hee_profile_count();
$cities    = hee_city_count();
?>
<section class="hee-hero">
	<div class="hee-hero__media" aria-hidden="true">
		<img src="<?php echo esc_url( $hero_url ); ?>" alt="" fetchpriority="high" decoding="async">
		<span class="hee-hero__veil"></span>
	</div>

	<div class="hee-shell hee-hero__inner">
		<p class="hee-hero__kicker"><span class="hee-hero__star" aria-hidden="true">★</span> <?php echo esc_html( $kicker ); ?></p>
		<h1 class="hee-hero__title"><?php echo esc_html( $title ); ?></h1>
		<p class="hee-hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>

		<div class="hee-hero__actions">
			<a class="hee-btn hee-btn--gold hee-btn--lg" href="<?php echo esc_url( hee_directory_url() ); ?>">
				<?php echo esc_html( $primary ); ?>
				<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<a class="hee-btn hee-btn--ghost hee-btn--lg" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
				<?php echo esc_html( $secondary ); ?>
			</a>
		</div>

		<dl class="hee-hero__stats">
			<div>
				<dt><?php echo esc_html( hee_number( max( 1, $profiles ) ) ); ?>+</dt>
				<dd><?php esc_html_e( 'Verified Profiles', 'hollywood-elite' ); ?></dd>
			</div>
			<div>
				<dt><?php echo esc_html( hee_number( max( 1, $cities ) ) ); ?>+</dt>
				<dd><?php esc_html_e( 'Cities Covered', 'hollywood-elite' ); ?></dd>
			</div>
			<div>
				<dt>24/7</dt>
				<dd><?php esc_html_e( 'Concierge Desk', 'hollywood-elite' ); ?></dd>
			</div>
			<div>
				<dt>Est. 2012</dt>
				<dd><?php esc_html_e( 'A Decade of Trust', 'hollywood-elite' ); ?></dd>
			</div>
		</dl>
	</div>

	<span class="hee-hero__scroll" aria-hidden="true"></span>
</section>
