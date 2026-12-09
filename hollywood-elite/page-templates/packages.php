<?php
/**
 * Template Name: Packages
 * Template Post Type: page
 *
 * Curated package tiers with an optional shortcode region for the page
 * content (e.g. [hee_packages count="3"]).
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$packages = hee_get_packages();

$included = array(
	__( 'A personally selected companion', 'hollywood-elite' ),
	__( 'Concierge planning from first call to final goodbye', 'hollywood-elite' ),
	__( 'Hotel, suite and private residence arrangements', 'hollywood-elite' ),
	__( 'Discreet billing under a neutral name', 'hollywood-elite' ),
	__( 'Priority rescheduling and 24/7 support', 'hollywood-elite' ),
);

while ( have_posts() ) :
	the_post();
	?>
	<section class="hee-page-head hee-page-head--packages">
		<div class="hee-shell">
			<?php hee_breadcrumb(); ?>
			<p class="hee-page-head__kicker"><?php esc_html_e( 'The Collections', 'hollywood-elite' ); ?></p>
			<h1 class="hee-page-head__title"><?php the_title(); ?></h1>
			<p class="hee-page-head__text">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'Curated evenings for guests who prefer the details handled. Every package is arranged personally by the concierge.', 'hollywood-elite' );
				?>
			</p>
		</div>
	</section>

	<section class="hee-section hee-section--tight">
		<div class="hee-shell">
			<?php if ( trim( (string) get_the_content() ) ) : ?>
				<div class="hee-content hee-packages-intro"><?php the_content(); ?></div>
			<?php endif; ?>

			<?php if ( ! empty( $packages ) ) : ?>
				<div class="hee-grid hee-grid--packages">
					<?php foreach ( $packages as $i => $package ) : ?>
						<?php get_template_part( 'template-parts/card-package', null, array( 'package' => $package, 'index' => $i + 1 ) ); ?>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="hee-directory__count"><?php esc_html_e( 'Packages are being prepared — call the concierge for current options.', 'hollywood-elite' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="hee-section hee-section--panel">
		<div class="hee-shell hee-packages-included">
			<div class="hee-packages-included__col">
				<h2 class="hee-subhead"><?php esc_html_e( 'Every Package Includes', 'hollywood-elite' ); ?></h2>
				<ul class="hee-checklist">
					<?php foreach ( $included as $item ) : ?>
						<li>
							<?php echo hee_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $item ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="hee-packages-included__note">
				<h2 class="hee-subhead"><?php esc_html_e( 'Something Bespoke?', 'hollywood-elite' ); ?></h2>
				<p>
					<?php esc_html_e( 'Travel, multi-day arrangements, events and fully bespoke itineraries are quoted individually. Tell the concierge what you have in mind and we will design the evening around you.', 'hollywood-elite' ); ?>
				</p>
				<a class="hee-btn hee-btn--gold" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
					<?php esc_html_e( 'Request a Bespoke Evening', 'hollywood-elite' ); ?>
				</a>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/callband' );
get_footer();
