<?php
/**
 * Template Name: Booking
 * Template Post Type: page
 *
 * The concierge reservation page: booking form, direct contact details and
 * the steps of the booking journey.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$steps = array(
	array(
		'number' => '01',
		'title'  => __( 'Tell us who', 'hollywood-elite' ),
		'text'   => __( 'Choose a companion from the directory or leave it to the concierge — we know every profile personally.', 'hollywood-elite' ),
	),
	array(
		'number' => '02',
		'title'  => __( 'Tell us when', 'hollywood-elite' ),
		'text'   => __( 'Share your date, city and the kind of evening you have in mind. Last-minute requests are welcome.', 'hollywood-elite' ),
	),
	array(
		'number' => '03',
		'title'  => __( 'We arrange everything', 'hollywood-elite' ),
		'text'   => __( 'Within minutes our concierge confirms availability, rates and logistics — discreetly, by your preferred channel.', 'hollywood-elite' ),
	),
);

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
					: esc_html__( 'One private request is all it takes. Our concierge replies within minutes, day or night.', 'hollywood-elite' );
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
					<h2 class="hee-panel__title"><?php esc_html_e( 'Private Reservation Request', 'hollywood-elite' ); ?></h2>
					<?php get_template_part( 'template-parts/booking-form' ); ?>
				</div>
			</div>

			<aside class="hee-booking-layout__side">
				<div class="hee-panel hee-panel--gold">
					<h2 class="hee-panel__title"><?php esc_html_e( 'Speak to the Concierge', 'hollywood-elite' ); ?></h2>
					<?php if ( hee_phone_display() ) : ?>
						<a class="hee-booking-layout__phone" href="<?php echo esc_url( hee_phone_href() ); ?>">
							<?php echo hee_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo esc_html( hee_phone_display() ); ?>
						</a>
					<?php endif; ?>
					<?php if ( hee_email() ) : ?>
						<p class="hee-booking-layout__line">
							<?php echo hee_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<a href="mailto:<?php echo esc_attr( antispambot( hee_email() ) ); ?>"><?php echo esc_html( antispambot( hee_email() ) ); ?></a>
						</p>
					<?php endif; ?>
					<?php if ( hee_option( 'hours' ) ) : ?>
						<p class="hee-booking-layout__line">
							<?php echo hee_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php hee_the_option( 'hours' ); ?>
						</p>
					<?php endif; ?>
					<p class="hee-panel__note">
						<?php esc_html_e( 'Discretion is absolute. We never ask for details beyond what is needed to arrange your evening.', 'hollywood-elite' ); ?>
					</p>
				</div>

				<div class="hee-panel">
					<h2 class="hee-panel__title"><?php esc_html_e( 'How It Works', 'hollywood-elite' ); ?></h2>
					<ol class="hee-steps">
						<?php foreach ( $steps as $step ) : ?>
							<li class="hee-steps__item">
								<span class="hee-steps__number" aria-hidden="true"><?php echo esc_html( $step['number'] ); ?></span>
								<div>
									<h3 class="hee-steps__title"><?php echo esc_html( $step['title'] ); ?></h3>
									<p class="hee-steps__text"><?php echo esc_html( $step['text'] ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			</aside>

		</div>
	</section>
	<?php
endwhile;

get_footer();
