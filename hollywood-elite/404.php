<?php
/**
 * 404 — not found.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="hee-404">
	<div class="hee-shell hee-404__inner">
		<p class="hee-404__code" aria-hidden="true">404</p>
		<h1 class="hee-404__title"><?php esc_html_e( 'This scene was cut', 'hollywood-elite' ); ?></h1>
		<p class="hee-404__text">
			<?php esc_html_e( 'The page you are looking for has moved, wrapped, or never made the final edit. Let us point you somewhere far more interesting.', 'hollywood-elite' ); ?>
		</p>
		<div class="hee-404__actions">
			<a class="hee-btn hee-btn--gold hee-btn--lg" href="<?php echo esc_url( hee_directory_url() ); ?>">
				<?php esc_html_e( 'Browse Companions', 'hollywood-elite' ); ?>
			</a>
			<a class="hee-btn hee-btn--ghost hee-btn--lg" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to Home', 'hollywood-elite' ); ?>
			</a>
		</div>

		<form class="hee-404__search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
			<label class="hee-sr" for="hee-404-s"><?php esc_html_e( 'Search', 'hollywood-elite' ); ?></label>
			<input id="hee-404-s" type="search" name="s" placeholder="<?php esc_attr_e( 'Search companions, cities, articles…', 'hollywood-elite' ); ?>">
			<button type="submit" class="hee-btn hee-btn--gold"><?php esc_html_e( 'Search', 'hollywood-elite' ); ?></button>
		</form>

		<?php $cities = hee_get_featured_cities( 6 ); ?>
		<?php if ( ! empty( $cities ) ) : ?>
			<div class="hee-404__cities">
				<span><?php esc_html_e( 'Popular destinations:', 'hollywood-elite' ); ?></span>
				<?php foreach ( $cities as $city ) : ?>
					<a href="<?php echo esc_url( hee_term_url( $city ) ); ?>"><?php echo esc_html( $city->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
