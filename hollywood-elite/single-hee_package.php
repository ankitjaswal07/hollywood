<?php
/**
 * Single package.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$package  = get_post();
	$price    = (int) hee_meta( $package, 'price', 0 );
	$duration = (string) hee_meta( $package, 'duration', '' );
	?>
	<section class="hee-page-head hee-page-head--package">
		<div class="hee-shell">
			<?php hee_breadcrumb(); ?>
			<p class="hee-page-head__kicker"><?php esc_html_e( 'The Collections', 'hollywood-elite' ); ?></p>
			<h1 class="hee-page-head__title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="hee-page-head__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<div class="hee-package-meta">
				<?php if ( $price > 0 ) : ?>
					<span class="hee-package-meta__price">$<?php echo esc_html( number_format_i18n( $price ) ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $duration ) : ?>
					<span class="hee-package-meta__duration"><?php echo esc_html( $duration ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="hee-section hee-section--tight">
		<div class="hee-shell hee-layout">
			<div class="hee-layout__main">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="hee-package-hero">
						<?php the_post_thumbnail( 'hee-wide', array( 'decoding' => 'async' ) ); ?>
					</div>
				<?php endif; ?>
				<div class="hee-content hee-content--article">
					<?php
					the_content();
					wp_link_pages( array(
						'before' => '<nav class="hee-pagination">',
						'after'  => '</nav>',
					) );
					?>
				</div>
			</div>

			<aside class="hee-layout__side">
				<div class="hee-panel hee-panel--gold">
					<h2 class="hee-panel__title"><?php esc_html_e( 'Reserve This Package', 'hollywood-elite' ); ?></h2>
					<p class="hee-panel__note"><?php esc_html_e( 'Tell the concierge your dates and we will confirm every detail within minutes.', 'hollywood-elite' ); ?></p>
					<a class="hee-btn hee-btn--gold hee-btn--block" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
						<?php esc_html_e( 'Request Reservation', 'hollywood-elite' ); ?>
					</a>
					<?php if ( hee_phone_display() ) : ?>
						<a class="hee-btn hee-btn--ghost hee-btn--block" href="<?php echo esc_url( hee_phone_href() ); ?>">
							<?php echo esc_html( hee_phone_display() ); ?>
						</a>
					<?php endif; ?>
				</div>

				<?php
				$others = array_filter( hee_get_packages(), function ( $item ) use ( $package ) {
					return (int) $item->ID !== (int) $package->ID;
				} );
				if ( ! empty( $others ) ) :
					?>
					<div class="hee-panel">
						<h2 class="hee-panel__title"><?php esc_html_e( 'Other Collections', 'hollywood-elite' ); ?></h2>
						<ul class="hee-linklist">
							<?php foreach ( array_slice( $others, 0, 4 ) as $item ) : ?>
								<li>
									<a href="<?php echo esc_url( get_permalink( $item ) ); ?>">
										<span><?php echo esc_html( get_the_title( $item ) ); ?></span>
										<?php
										$item_price = (int) hee_meta( $item, 'price', 0 );
										if ( $item_price > 0 ) :
											?>
											<span>$<?php echo esc_html( number_format_i18n( $item_price ) ); ?></span>
										<?php endif; ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_footer();
