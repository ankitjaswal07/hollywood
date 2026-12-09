<?php
/**
 * Single guest review.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$review = get_post();
	$rating = (int) hee_meta( $review, 'rating', 5 );
	$guest  = (string) hee_meta( $review, 'guest', __( 'Verified Guest', 'hollywood-elite' ) );
	?>
	<section class="hee-page-head hee-page-head--review">
		<div class="hee-shell">
			<?php hee_breadcrumb(); ?>
			<?php hee_star_rating( $rating ); ?>
			<h1 class="hee-page-head__title"><?php the_title(); ?></h1>
			<p class="hee-page-head__text">
				<?php
				/* translators: 1: guest name, 2: date. */
				echo esc_html( sprintf( __( '%1$s · %2$s', 'hollywood-elite' ), $guest, get_the_date( __( 'F j, Y', 'hollywood-elite' ) ) ) );
				?>
			</p>
		</div>
	</section>

	<section class="hee-section hee-section--tight">
		<div class="hee-shell hee-shell--narrow">
			<div class="hee-content hee-content--article">
				<?php the_content(); ?>
			</div>

			<div class="hee-review-cta">
				<p><?php esc_html_e( 'Ready for an evening of your own?', 'hollywood-elite' ); ?></p>
				<a class="hee-btn hee-btn--gold" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
					<?php esc_html_e( 'Reserve a Companion', 'hollywood-elite' ); ?>
				</a>
				<a class="hee-btn hee-btn--ghost" href="<?php echo esc_url( hee_page_url( 'reviews' ) ); ?>">
					<?php esc_html_e( 'All Reviews', 'hollywood-elite' ); ?>
				</a>
			</div>
		</div>
	</section>

	<?php
	$more = hee_get_reviews( 3 );
	$more = array_filter( $more, function ( $item ) use ( $review ) {
		return (int) $item->ID !== (int) $review->ID;
	} );
	if ( ! empty( $more ) ) :
		?>
		<section class="hee-section hee-section--panel">
			<div class="hee-shell">
				<?php
				get_template_part( 'template-parts/section-head', null, array(
					'number'     => '★',
					'kicker'     => __( 'More Reviews', 'hollywood-elite' ),
					'title'      => __( 'What other guests', 'hollywood-elite' ),
					'accent'     => __( 'are saying', 'hollywood-elite' ),
					'action'     => __( 'All Reviews', 'hollywood-elite' ),
					'action_url' => hee_page_url( 'reviews' ),
				) );
				?>
				<div class="hee-grid hee-grid--reviews">
					<?php foreach ( array_slice( $more, 0, 3 ) as $i => $item ) : ?>
						<?php get_template_part( 'template-parts/card-review', null, array( 'review' => $item, 'index' => $i + 1 ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
