<?php
/**
 * Single companion profile.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$post_id      = get_the_ID();
	$availability = hee_profile_availability( get_post() );
	$is_premium   = (bool) hee_meta( get_post(), 'premium', 0 );
	$is_verified  = (bool) hee_meta( get_post(), 'verified', 0 );
	$headline     = (string) hee_meta( get_post(), 'headline', '' );
	$city         = hee_primary_term( $post_id, 'hee_city' );
	$region       = hee_primary_term( $post_id, 'hee_region' );
	$type         = hee_primary_term( $post_id, 'hee_type' );
	$gallery      = hee_profile_gallery( get_post() );
	$services     = hee_profile_list( get_post(), 'services' );
	$flags        = hee_profile_list( get_post(), 'flags' );
	$phone        = (string) hee_meta( get_post(), 'phone', '' );
	if ( '' === $phone ) {
		$phone = hee_phone_display();
	}
	$currency = (string) hee_meta( get_post(), 'currency', 'USD' );
	$symbol   = ( 'EUR' === $currency ) ? '€' : ( ( 'GBP' === $currency ) ? '£' : '$' );

	// Spec list.
	$specs = array();
	$age   = (int) hee_meta( get_post(), 'age', 0 );
	if ( $age > 0 ) {
		$specs[ __( 'Age', 'hollywood-elite' ) ] = $age;
	}
	$height = (int) hee_meta( get_post(), 'height_cm', 0 );
	if ( $height > 0 ) {
		$specs[ __( 'Height', 'hollywood-elite' ) ] = $height . ' cm';
	}
	if ( $city ) {
		$specs[ __( 'Based in', 'hollywood-elite' ) ] = $city->name;
	}
	if ( $type ) {
		$specs[ __( 'Profile type', 'hollywood-elite' ) ] = $type->name;
	}
	$nat = hee_primary_term( $post_id, 'hee_nationality' );
	if ( $nat ) {
		$specs[ __( 'Nationality', 'hollywood-elite' ) ] = $nat->name;
	}

	// Rates.
	$rates = array();
	foreach ( array(
		'rate'           => __( 'Hourly', 'hollywood-elite' ),
		'rate_dinner'    => __( 'Dinner date', 'hollywood-elite' ),
		'rate_overnight' => __( 'Overnight', 'hollywood-elite' ),
	) as $key => $label ) {
		$value = (int) hee_meta( get_post(), $key, 0 );
		if ( $value > 0 ) {
			$rates[ $label ] = $symbol . number_format_i18n( $value );
		}
	}
	?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'hee-profile' ); ?>>

		<header class="hee-profile-hero">
			<div class="hee-shell">
				<?php hee_breadcrumb(); ?>

				<div class="hee-profile-head">
					<div class="hee-profile-head__main">
						<h1 class="hee-profile-head__title"><?php the_title(); ?></h1>
						<?php if ( '' !== $headline ) : ?>
							<p class="hee-profile-head__headline"><?php echo esc_html( $headline ); ?></p>
						<?php endif; ?>
						<div class="hee-profile-head__sub">
							<?php if ( hee_profile_location_line( get_post() ) ) : ?>
								<span><?php echo esc_html( hee_profile_location_line( get_post() ) ); ?></span>
							<?php endif; ?>
							<?php if ( hee_profile_stats_line( get_post() ) ) : ?>
								<span aria-hidden="true">★</span>
								<span><?php echo esc_html( hee_profile_stats_line( get_post() ) ); ?></span>
							<?php endif; ?>
						</div>
					</div>

					<div class="hee-profile-head__badges">
						<?php if ( $is_premium ) : ?>
							<span class="hee-badge hee-badge--premium">
								<?php echo hee_icon( 'crown' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php esc_html_e( 'Premium Companion', 'hollywood-elite' ); ?></span>
							</span>
						<?php endif; ?>
						<?php if ( $is_verified ) : ?>
							<span class="hee-badge hee-badge--verified">
								<?php echo hee_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php esc_html_e( 'Verified Profile', 'hollywood-elite' ); ?></span>
							</span>
						<?php endif; ?>
						<?php hee_availability_badge( get_post() ); ?>
					</div>
				</div>
			</div>
		</header>

		<div class="hee-shell">
			<div class="hee-profile-layout">

				<div class="hee-profile-main">

					<?php if ( ! empty( $gallery ) ) : ?>
						<div class="hee-gallery" data-hee-gallery tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Profile gallery', 'hollywood-elite' ); ?>">
							<div class="hee-gallery__main" data-hee-gallery-main>
								<?php
								$first = $gallery[0];
								$first_full = wp_get_attachment_image_url( $first, 'hee-gallery' );
								$first_zoom = wp_get_attachment_image_url( $first, 'full' );
								?>
								<img
									class="hee-gallery__stage-img"
									data-hee-gallery-stage
									src="<?php echo esc_url( $first_full ? $first_full : hee_profile_image_url( get_post(), 'hee-gallery' ) ); ?>"
									data-zoom="<?php echo esc_url( $first_zoom ? $first_zoom : '' ); ?>"
									alt="<?php echo esc_attr( get_the_title() ); ?>"
									width="900"
									height="1200"
									decoding="async">
								<?php if ( count( $gallery ) > 1 ) : ?>
									<button type="button" class="hee-gallery__nav hee-gallery__nav--prev" data-hee-gallery-prev aria-label="<?php esc_attr_e( 'Previous image', 'hollywood-elite' ); ?>"><?php echo hee_icon( 'arrow-l' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
									<button type="button" class="hee-gallery__nav hee-gallery__nav--next" data-hee-gallery-next aria-label="<?php esc_attr_e( 'Next image', 'hollywood-elite' ); ?>"><?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
								<?php endif; ?>
								<button type="button" class="hee-gallery__zoom" data-hee-gallery-zoom aria-label="<?php esc_attr_e( 'View fullscreen photo', 'hollywood-elite' ); ?>">
									<?php echo hee_icon( 'expand' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php esc_html_e( 'Enlarge', 'hollywood-elite' ); ?></span>
								</button>
							</div>

							<?php if ( count( $gallery ) > 1 ) : ?>
								<div class="hee-gallery__thumbs">
									<?php foreach ( $gallery as $i => $att_id ) : ?>
										<?php
										$thumb_url = wp_get_attachment_image_url( $att_id, 'hee-thumb' );
										$full_url  = wp_get_attachment_image_url( $att_id, 'hee-gallery' );
										$zoom_url  = wp_get_attachment_image_url( $att_id, 'full' );
										if ( ! $thumb_url ) {
											continue;
										}
										?>
										<button
											type="button"
											class="hee-gallery__thumb<?php echo 0 === $i ? ' is-active' : ''; ?>"
											data-hee-gallery-thumb
											data-full="<?php echo esc_url( $full_url ); ?>"
											data-zoom="<?php echo esc_url( $zoom_url ); ?>"
											aria-label="<?php echo esc_attr( sprintf( __( 'Photo %d', 'hollywood-elite' ), $i + 1 ) ); ?>">
											<img src="<?php echo esc_url( $thumb_url ); ?>" alt="" loading="lazy" decoding="async" width="120" height="160">
										</button>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( trim( (string) get_the_content() ) ) : ?>
						<section class="hee-profile-section">
							<h2 class="hee-profile-section__title"><?php esc_html_e( 'About', 'hollywood-elite' ); ?></h2>
							<div class="hee-content">
								<?php the_content(); ?>
								<?php
								wp_link_pages( array(
									'before' => '<nav class="hee-pagination">',
									'after'  => '</nav>',
								) );
								?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( ! empty( $services ) ) : ?>
						<section class="hee-profile-section">
							<h2 class="hee-profile-section__title"><?php esc_html_e( 'Services', 'hollywood-elite' ); ?></h2>
							<ul class="hee-tags">
								<?php foreach ( $services as $service ) : ?>
									<li><?php echo esc_html( $service ); ?></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( ! empty( $flags ) ) : ?>
						<section class="hee-profile-section">
							<h2 class="hee-profile-section__title"><?php esc_html_e( 'Meeting Options', 'hollywood-elite' ); ?></h2>
							<ul class="hee-tags hee-tags--alt">
								<?php foreach ( $flags as $flag ) : ?>
									<li><?php echo esc_html( $flag ); ?></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( ! empty( $rates ) ) : ?>
						<section class="hee-profile-section">
							<h2 class="hee-profile-section__title"><?php esc_html_e( 'Rates', 'hollywood-elite' ); ?></h2>
							<table class="hee-rates">
								<tbody>
									<?php foreach ( $rates as $label => $value ) : ?>
										<tr>
											<th scope="row"><?php echo esc_html( $label ); ?></th>
											<td><?php echo esc_html( $value ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
							<p class="hee-rates__note">
								<?php esc_html_e( 'Rates are confirmed by the concierge at the time of booking. Travel and extended arrangements available on request.', 'hollywood-elite' ); ?>
							</p>
						</section>
					<?php endif; ?>

					<section class="hee-profile-section hee-profile-section--booking" id="hee-book">
						<h2 class="hee-profile-section__title"><?php esc_html_e( 'Book', 'hollywood-elite' ); ?></h2>
						<p class="hee-profile-section__text">
							<?php
							/* translators: %s: companion name. */
							echo esc_html( sprintf( __( 'Request an introduction with %s through our concierge desk. We reply within minutes, day or night.', 'hollywood-elite' ), get_the_title() ) );
							?>
						</p>
						<?php get_template_part( 'template-parts/booking-form', null, array( 'profile_id' => $post_id ) ); ?>
					</section>

				</div>

				<aside class="hee-profile-side">
					<div class="hee-profile-side__card">
						<h2 class="hee-profile-side__title"><?php esc_html_e( 'At a Glance', 'hollywood-elite' ); ?></h2>
						<?php if ( ! empty( $specs ) ) : ?>
							<dl class="hee-specs">
								<?php foreach ( $specs as $label => $value ) : ?>
									<div>
										<dt><?php echo esc_html( $label ); ?></dt>
										<dd><?php echo esc_html( $value ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>

						<div class="hee-profile-side__actions">
							<?php if ( '' !== $phone ) : ?>
								<a class="hee-btn hee-btn--gold hee-btn--block" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">
									<?php echo hee_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo esc_html( $phone ); ?>
								</a>
							<?php endif; ?>
							<a class="hee-btn hee-btn--ghost hee-btn--block" href="#hee-book">
								<?php esc_html_e( 'Reservation Form', 'hollywood-elite' ); ?>
							</a>
						</div>

						<p class="hee-profile-side__note">
							<?php echo hee_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php esc_html_e( 'Verified in person by the Hollywood Elite team. 18+ only.', 'hollywood-elite' ); ?>
						</p>
					</div>

					<?php if ( $city ) : ?>
						<div class="hee-profile-side__card">
							<h2 class="hee-profile-side__title"><?php echo esc_html( $city->name ); ?></h2>
							<?php $blurb = (string) hee_term_meta( $city, 'blurb', '' ); ?>
							<?php if ( '' !== $blurb ) : ?>
								<p class="hee-profile-side__text"><?php echo esc_html( $blurb ); ?></p>
							<?php endif; ?>
							<a class="hee-btn hee-btn--ghost hee-btn--block" href="<?php echo esc_url( hee_term_url( $city ) ); ?>">
								<?php esc_html_e( 'More Companions Here', 'hollywood-elite' ); ?>
							</a>
						</div>
					<?php endif; ?>
				</aside>

			</div>
		</div>

		<?php
		$related = hee_get_related_profiles( get_post(), 3 );
		if ( ! empty( $related ) ) :
			?>
			<section class="hee-section hee-section--panel">
				<div class="hee-shell">
					<?php
					get_template_part( 'template-parts/section-head', null, array(
						'number'     => '★',
						'kicker'     => __( 'Keep Exploring', 'hollywood-elite' ),
						'title'      => __( 'You may also', 'hollywood-elite' ),
						'accent'     => __( 'enjoy', 'hollywood-elite' ),
						'action'     => __( 'Full Directory', 'hollywood-elite' ),
						'action_url' => hee_directory_url(),
					) );
					?>
					<div class="hee-grid hee-grid--profiles">
						<?php foreach ( $related as $i => $related_profile ) : ?>
							<?php get_template_part( 'template-parts/card-profile', null, array( 'profile' => $related_profile, 'index' => $i + 1 ) ); ?>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- Mobile sticky booking bar -->
		<div class="hee-sticky-bar">
			<?php if ( '' !== $phone ) : ?>
				<a class="hee-btn hee-btn--gold" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">
					<?php echo hee_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo esc_html( $phone ); ?>
				</a>
			<?php endif; ?>
			<a class="hee-btn hee-btn--ghost" href="#hee-book">
				<?php esc_html_e( 'Book Now', 'hollywood-elite' ); ?>
			</a>
		</div>

	</article>

	<?php
endwhile;

get_footer();
