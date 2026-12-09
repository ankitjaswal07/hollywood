<?php
/**
 * Site footer: concierge bar, directory columns, newsletter and legal.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brand    = hee_brand_name();
$cities   = hee_get_featured_cities( 8 );
$types    = hee_get_types();
$year     = gmdate( 'Y' );
$hours    = (string) hee_option( 'hours', __( '24 hours · 7 days a week', 'hollywood-elite' ) );
$regions  = hee_get_regions();
?>
</main><!-- #hee-main -->

<footer class="hee-footer" role="contentinfo">
	<div class="hee-shell">

		<!-- Concierge bar -->
		<div class="hee-footer__concierge">
			<div class="hee-footer__concierge-copy">
				<span class="hee-footer__concierge-kicker">
					<?php echo hee_icon( 'crown' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php esc_html_e( '24/7 Private Concierge Desk', 'hollywood-elite' ); ?>
				</span>
				<p class="hee-footer__concierge-lead">
					<?php esc_html_e( 'Immediate introductions across Los Angeles County and Orange County — hotels, suites and private residences.', 'hollywood-elite' ); ?>
				</p>
			</div>
			<div class="hee-footer__concierge-actions">
				<?php if ( hee_phone_display() ) : ?>
					<a class="hee-btn hee-btn--gold" href="<?php echo esc_url( hee_phone_href() ); ?>">
						<?php echo esc_html( hee_phone_display() ); ?>
					</a>
				<?php endif; ?>
				<a class="hee-btn hee-btn--ghost" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
					<?php esc_html_e( 'Private Reservation', 'hollywood-elite' ); ?>
				</a>
			</div>
		</div>

		<!-- Directory columns -->
		<div class="hee-footer__grid">

			<div class="hee-footer__brand">
				<a class="hee-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="hee-brand__star" aria-hidden="true">★</span>
					<span class="hee-brand__name"><?php echo esc_html( $brand ); ?></span>
				</a>
				<?php if ( hee_option( 'footer_blurb' ) ) : ?>
					<p class="hee-footer__blurb"><?php echo esc_html( (string) hee_option( 'footer_blurb' ) ); ?></p>
				<?php endif; ?>
				<div class="hee-footer__contact">
					<?php if ( hee_phone_display() ) : ?>
						<p>
							<span class="hee-footer__contact-label"><?php esc_html_e( 'Direct Line', 'hollywood-elite' ); ?></span>
							<?php hee_phone_link(); ?>
						</p>
					<?php endif; ?>
					<?php if ( hee_email() ) : ?>
						<p>
							<span class="hee-footer__contact-label"><?php esc_html_e( 'Concierge Email', 'hollywood-elite' ); ?></span>
							<a href="mailto:<?php echo esc_attr( antispambot( hee_email() ) ); ?>"><?php echo esc_html( antispambot( hee_email() ) ); ?></a>
						</p>
					<?php endif; ?>
					<?php if ( hee_option( 'address' ) || $hours ) : ?>
						<p class="hee-footer__address">
							<?php echo esc_html( (string) hee_option( 'address', '' ) ); ?>
							<?php if ( $hours ) : ?> · <?php echo esc_html( $hours ); ?><?php endif; ?>
						</p>
					<?php endif; ?>
				</div>
			</div>

			<nav class="hee-footer__col" aria-label="<?php esc_attr_e( 'Destinations', 'hollywood-elite' ); ?>">
				<h3 class="hee-footer__title"><?php esc_html_e( 'Destinations', 'hollywood-elite' ); ?></h3>
				<ul class="hee-footer__list">
					<?php foreach ( $cities as $city ) : ?>
						<li><a href="<?php echo esc_url( hee_term_url( $city ) ); ?>"><?php echo esc_html( $city->name ); ?></a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( hee_page_url( 'cities' ) ); ?>"><?php esc_html_e( 'All Destinations', 'hollywood-elite' ); ?></a></li>
				</ul>
			</nav>

			<nav class="hee-footer__col" aria-label="<?php esc_attr_e( 'Profile types', 'hollywood-elite' ); ?>">
				<h3 class="hee-footer__title"><?php esc_html_e( 'Profile Types', 'hollywood-elite' ); ?></h3>
				<ul class="hee-footer__list">
					<?php foreach ( $types as $type ) : ?>
						<li><a href="<?php echo esc_url( hee_term_url( $type ) ); ?>"><?php echo esc_html( $type->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<nav class="hee-footer__col" aria-label="<?php esc_attr_e( 'Explore', 'hollywood-elite' ); ?>">
				<h3 class="hee-footer__title"><?php esc_html_e( 'Explore', 'hollywood-elite' ); ?></h3>
				<ul class="hee-footer__list">
					<li><a href="<?php echo esc_url( hee_directory_url() ); ?>"><?php esc_html_e( 'Companion Directory', 'hollywood-elite' ); ?></a></li>
					<li><a href="<?php echo esc_url( hee_page_url( 'packages' ) ); ?>"><?php esc_html_e( 'Packages', 'hollywood-elite' ); ?></a></li>
					<li><a href="<?php echo esc_url( hee_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'Guest Reviews', 'hollywood-elite' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/journal/' ) ); ?>"><?php esc_html_e( 'Journal', 'hollywood-elite' ); ?></a></li>
					<li><a href="<?php echo esc_url( hee_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About Us', 'hollywood-elite' ); ?></a></li>
					<li><a href="<?php echo esc_url( hee_page_url( 'register' ) ); ?>"><?php esc_html_e( 'Register as a Companion', 'hollywood-elite' ); ?></a></li>
					<li><a href="<?php echo esc_url( hee_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'hollywood-elite' ); ?></a></li>
				</ul>
			</nav>

			<div class="hee-footer__col">
				<h3 class="hee-footer__title"><?php esc_html_e( 'The Inner Circle', 'hollywood-elite' ); ?></h3>
				<p class="hee-footer__newsletter-text"><?php esc_html_e( 'New profiles, private events and concierge notes — once a month, never more.', 'hollywood-elite' ); ?></p>
				<form class="hee-newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'hee_newsletter', 'hee_newsletter_nonce' ); ?>
					<input type="hidden" name="action" value="hee_newsletter">
					<label class="hee-sr" for="hee-newsletter-email"><?php esc_html_e( 'Email address', 'hollywood-elite' ); ?></label>
					<input id="hee-newsletter-email" type="email" name="hee_newsletter_email" placeholder="<?php esc_attr_e( 'Your email address', 'hollywood-elite' ); ?>" required>
					<button type="submit" class="hee-btn hee-btn--gold"><?php esc_html_e( 'Join', 'hollywood-elite' ); ?></button>
				</form>
				<?php do_action( 'hee_form_notice' ); ?>
			</div>

		</div>

		<!-- Regions strip -->
		<?php if ( ! empty( $regions ) ) : ?>
			<div class="hee-footer__regions">
				<?php foreach ( $regions as $region ) : ?>
					<a href="<?php echo esc_url( hee_term_url( $region ) ); ?>"><?php echo esc_html( $region->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<!-- Legal -->
		<div class="hee-footer__legal">
			<p>
				<?php
				/* translators: 1: year, 2: brand name. */
				echo esc_html( sprintf( __( '© %1$d %2$s. All rights reserved.', 'hollywood-elite' ), $year, $brand ) );
				?>
			</p>
			<p class="hee-footer__legal-note">
				<?php esc_html_e( '18+ only. All companions are independent contractors. This website is a referral service and does not provide sexual services.', 'hollywood-elite' ); ?>
			</p>
			<nav aria-label="<?php esc_attr_e( 'Legal', 'hollywood-elite' ); ?>">
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'hee-footer__legal-menu',
						'depth'          => 1,
					) );
				} else {
					echo '<ul class="hee-footer__legal-menu"><li><a href="' . esc_url( hee_page_url( 'about' ) ) . '">' . esc_html__( 'About', 'hollywood-elite' ) . '</a></li><li><a href="' . esc_url( hee_page_url( 'contact' ) ) . '">' . esc_html__( 'Contact', 'hollywood-elite' ) . '</a></li></ul>';
				}
				?>
			</nav>
		</div>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
