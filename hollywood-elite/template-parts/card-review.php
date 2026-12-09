<?php
/**
 * Guest review card.
 *
 * Accepts: review (WP_Post), index (int).
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$review = isset( $args['review'] ) ? $args['review'] : get_post();
$index  = isset( $args['index'] ) ? (int) $args['index'] : 0;

if ( ! $review ) {
	return;
}

$rating = (int) hee_meta( $review, 'rating', 5 );
$guest  = (string) hee_meta( $review, 'guest', __( 'Verified Guest', 'hollywood-elite' ) );
?>
<article class="hee-card hee-card--review">
	<span class="hee-card__review-mark" aria-hidden="true">“</span>
	<?php hee_star_rating( $rating ); ?>
	<h3 class="hee-card__review-title"><?php echo esc_html( get_the_title( $review ) ); ?></h3>
	<div class="hee-card__review-body">
		<?php echo wp_kses_post( wpautop( $review->post_content ) ); ?>
	</div>
	<footer class="hee-card__review-foot">
		<span class="hee-card__review-guest"><?php echo esc_html( $guest ); ?></span>
		<span class="hee-card__review-date"><?php echo esc_html( get_the_date( __( 'F j, Y', 'hollywood-elite' ), $review ) ); ?></span>
	</footer>
</article>
