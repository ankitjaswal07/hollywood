<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * Concierge contact page.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="hee-page-head">
		<div class="hee-shell">
			<?php hee_breadcrumb(); ?>
			<h1 class="hee-page-head__title"><?php the_title(); ?></h1>
			<p class="hee-page-head__text">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'A real person answers every message. Discreet, prompt and available around the clock.', 'hollywood-elite' );
				?>
			</p>
		</div>
	</section>

	<section class="hee-section hee-section--tight">
		<div class="hee-shell hee-booking-layout">
			<div class="hee-booking-layout__form">
				<?php if ( trim( (string) get_the_content() ) ) : ?>
					<div class="hee-content hee-booking-layout__intro"><?php the_content(); ?></div>
				<?php endif; ?>
				<div class="hee-panel">
					<h2 class="hee-panel__title"><?php esc_html_e( 'Send a Message', 'hollywood-elite' ); ?></h2>
					<?php get_template_part( 'template-parts/contact-form' ); ?>
				</div>
			</div>

			<aside class="hee-booking-layout__side">
				<div class="hee-panel hee-panel--gold">
					<h2 class="hee-panel__title"><?php esc_html_e( 'Direct Contact', 'hollywood-elite' ); ?></h2>
					<ul class="hee-contact-details">
						<?php if ( hee_phone_display() ) : ?>
							<li>
								<span class="hee-contact-details__label"><?php esc_html_e( 'Concierge line', 'hollywood-elite' ); ?></span>
								<a class="hee-contact-details__value" href="<?php echo esc_url( hee_phone_href() ); ?>"><?php echo esc_html( hee_phone_display() ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( hee_email() ) : ?>
							<li>
								<span class="hee-contact-details__label"><?php esc_html_e( 'Email', 'hollywood-elite' ); ?></span>
								<a class="hee-contact-details__value" href="mailto:<?php echo esc_attr( antispambot( hee_email() ) ); ?>"><?php echo esc_html( antispambot( hee_email() ) ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( hee_option( 'hours' ) ) : ?>
							<li>
								<span class="hee-contact-details__label"><?php esc_html_e( 'Hours', 'hollywood-elite' ); ?></span>
								<span class="hee-contact-details__value"><?php hee_the_option( 'hours' ); ?></span>
							</li>
						<?php endif; ?>
						<?php if ( hee_option( 'address' ) ) : ?>
							<li>
								<span class="hee-contact-details__label"><?php esc_html_e( 'Service area', 'hollywood-elite' ); ?></span>
								<span class="hee-contact-details__value"><?php hee_the_option( 'address' ); ?></span>
							</li>
						<?php endif; ?>
					</ul>
				</div>

				<div class="hee-panel">
					<h2 class="hee-panel__title"><?php esc_html_e( 'Booking Instead?', 'hollywood-elite' ); ?></h2>
					<p class="hee-panel__note"><?php esc_html_e( 'If you already know who you would like to meet, use the reservation form for the fastest response.', 'hollywood-elite' ); ?></p>
					<a class="hee-btn hee-btn--ghost hee-btn--block" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
						<?php esc_html_e( 'Reservation Form', 'hollywood-elite' ); ?>
					</a>
				</div>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_footer();
