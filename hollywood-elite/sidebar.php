<?php
/**
 * Sidebar: journal rail with popular destinations, top companions, packages
 * and newsletter. Rendered on the blog, article and page templates.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cities   = hee_get_featured_cities( 6 );
$profiles = hee_get_featured_profiles( 3 );
$packages = array_slice( hee_get_packages(), 0, 3 );
?>
<aside class="hee-sidebar">

	<div class="hee-sidebar__widget">
		<h2 class="hee-sidebar__title"><?php esc_html_e( 'The Journal', 'hollywood-elite' ); ?></h2>
		<p class="hee-sidebar__text"><?php esc_html_e( 'Concierge notes, city guides and the occasional well-kept secret — published once a month.', 'hollywood-elite' ); ?></p>
		<?php
		$recent = new WP_Query( array(
			'post_type'      => 'post',
			'posts_per_page' => 4,
			'no_found_rows'  => true,
		) );
		if ( $recent->have_posts() ) :
			?>
			<ul class="hee-sidebar__posts">
				<?php
				while ( $recent->have_posts() ) :
					$recent->the_post();
					?>
					<li>
						<a href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<span class="hee-sidebar__thumb">
									<?php the_post_thumbnail( 'hee-thumb', array( 'loading' => 'lazy' ) ); ?>
								</span>
							<?php endif; ?>
							<span class="hee-sidebar__post-body">
								<span class="hee-sidebar__post-title"><?php the_title(); ?></span>
								<span class="hee-sidebar__post-date"><?php echo esc_html( get_the_date( __( 'M j, Y', 'hollywood-elite' ) ) ); ?></span>
							</span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php
			wp_reset_postdata();
		endif;
		?>
	</div>

	<?php if ( ! empty( $profiles ) ) : ?>
		<div class="hee-sidebar__widget">
			<h2 class="hee-sidebar__title"><?php esc_html_e( 'Featured Companions', 'hollywood-elite' ); ?></h2>
			<ul class="hee-sidebar__profiles">
				<?php foreach ( $profiles as $profile ) : ?>
					<li>
						<a href="<?php echo esc_url( get_permalink( $profile ) ); ?>">
							<span class="hee-sidebar__thumb hee-sidebar__thumb--portrait">
								<img src="<?php echo esc_url( hee_profile_image_url( $profile, 'hee-thumb' ) ); ?>" alt="" loading="lazy" decoding="async" width="120" height="160">
							</span>
							<span class="hee-sidebar__post-body">
								<span class="hee-sidebar__post-title"><?php echo esc_html( get_the_title( $profile ) ); ?></span>
								<span class="hee-sidebar__post-date"><?php echo esc_html( hee_profile_location_line( $profile ) ); ?></span>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<a class="hee-sidebar__more" href="<?php echo esc_url( hee_directory_url() ); ?>">
				<?php esc_html_e( 'View Full Directory', 'hollywood-elite' ); ?>
				<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $cities ) ) : ?>
		<div class="hee-sidebar__widget">
			<h2 class="hee-sidebar__title"><?php esc_html_e( 'Destinations', 'hollywood-elite' ); ?></h2>
			<ul class="hee-sidebar__cities">
				<?php foreach ( $cities as $city ) : ?>
					<li>
						<a href="<?php echo esc_url( hee_term_url( $city ) ); ?>">
							<span><?php echo esc_html( $city->name ); ?></span>
							<span class="hee-sidebar__count"><?php echo esc_html( hee_number( (int) $city->count ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $packages ) ) : ?>
		<div class="hee-sidebar__widget hee-sidebar__widget--gold">
			<h2 class="hee-sidebar__title"><?php esc_html_e( 'Packages', 'hollywood-elite' ); ?></h2>
			<ul class="hee-sidebar__cities">
				<?php foreach ( $packages as $package ) : ?>
					<li>
						<a href="<?php echo esc_url( get_permalink( $package ) ); ?>">
							<span><?php echo esc_html( get_the_title( $package ) ); ?></span>
							<?php $price = (int) hee_meta( $package, 'price', 0 ); ?>
							<?php if ( $price > 0 ) : ?>
								<span class="hee-sidebar__count">$<?php echo esc_html( number_format_i18n( $price ) ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<a class="hee-btn hee-btn--gold hee-btn--block" href="<?php echo esc_url( hee_page_url( 'packages' ) ); ?>">
				<?php esc_html_e( 'Explore Packages', 'hollywood-elite' ); ?>
			</a>
		</div>
	<?php endif; ?>

</aside>
