<?php
/**
 * Template Name: Register
 * Template Post Type: page
 *
 * Companion recruitment page: the pitch, what the network offers and the
 * application form.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$benefits = array(
	array(
		'icon'  => 'shield',
		'title' => __( 'Total Discretion', 'hollywood-elite' ),
		'text'  => __( 'Your privacy is protected at every step. We never publish contact details or share client lists.', 'hollywood-elite' ),
	),
	array(
		'icon'  => 'star',
		'title' => __( 'A Curated Audience', 'hollywood-elite' ),
		'text'  => __( 'Verified, respectful guests — professionals, travellers and industry insiders who value discretion.', 'hollywood-elite' ),
	),
	array(
		'icon'  => 'crown',
		'title' => __( 'Personal Promotion', 'hollywood-elite' ),
		'text'  => __( 'Professional photography, editorial profile copy and placement in the featured and premium collections.', 'hollywood-elite' ),
	),
	array(
		'icon'  => 'phone',
		'title' => __( 'A Real Concierge', 'hollywood-elite' ),
		'text'  => __( 'We handle enquiries, screening and scheduling so you can focus on the engagements you want.', 'hollywood-elite' ),
	),
);

while ( have_posts() ) :
	the_post();
	?>
	<section class="hee-page-head hee-page-head--register">
		<div class="hee-shell">
			<?php hee_breadcrumb(); ?>
			<p class="hee-page-head__kicker"><?php esc_html_e( 'Join the Network', 'hollywood-elite' ); ?></p>
			<h1 class="hee-page-head__title"><?php the_title(); ?></h1>
			<p class="hee-page-head__text">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'Hollywood Elite represents a small, select roster of independent companions. Applications are reviewed personally — never by algorithm.', 'hollywood-elite' );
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
					<h2 class="hee-panel__title"><?php esc_html_e( 'Application Form', 'hollywood-elite' ); ?></h2>
					<?php get_template_part( 'template-parts/register-form' ); ?>
				</div>
			</div>

			<aside class="hee-booking-layout__side">
				<div class="hee-panel hee-panel--gold">
					<h2 class="hee-panel__title"><?php esc_html_e( 'What You Receive', 'hollywood-elite' ); ?></h2>
					<ul class="hee-benefits">
						<?php foreach ( $benefits as $benefit ) : ?>
							<li class="hee-benefits__item">
								<span class="hee-benefits__icon"><?php echo hee_icon( $benefit['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<div>
									<h3 class="hee-benefits__title"><?php echo esc_html( $benefit['title'] ); ?></h3>
									<p class="hee-benefits__text"><?php echo esc_html( $benefit['text'] ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="hee-panel">
					<h2 class="hee-panel__title"><?php esc_html_e( 'Requirements', 'hollywood-elite' ); ?></h2>
					<ul class="hee-checklist">
						<li><?php echo hee_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( '18 or older, with valid ID', 'hollywood-elite' ); ?></span></li>
						<li><?php echo hee_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Based in or frequently visiting Los Angeles / Orange County', 'hollywood-elite' ); ?></span></li>
						<li><?php echo hee_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Professional presentation and genuine conversation', 'hollywood-elite' ); ?></span></li>
						<li><?php echo hee_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Commitment to discretion for yourself and your guests', 'hollywood-elite' ); ?></span></li>
					</ul>
				</div>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_footer();
