<?php
/**
 * Template Name: Reviews
 * Template Post Type: page
 *
 * Guest review wall with aggregate rating, plus a prompt to leave a review
 * via the contact form.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$query = new WP_Query( array(
	'post_type'      => 'hee_review',
	'post_status'    => 'publish',
	'posts_per_page' => 12,
	'paged'          => max( 1, (int) get_query_var( 'paged' ) ),
) );

$rating_total = 0;
$rating_count = 0;
foreach ( $query->posts as $review_post ) {
	$rating_total += (int) hee_meta( $review_post, 'rating', 5 );
	$rating_count++;
}
$average = $rating_count > 0 ? round( $rating_total / $rating_count, 1 ) : 0;

while ( have_posts() ) :
	the_post();
	?>
	<section class="hee-page-head hee-page-head--reviews">
		<div class="hee-shell">
			<?php hee_breadcrumb(); ?>
			<p class="hee-page-head__kicker"><?php esc_html_e( 'Guest Reviews', 'hollywood-elite' ); ?></p>
			<h1 class="hee-page-head__title"><?php the_title(); ?></h1>
			<p class="hee-page-head__text">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'Every word below comes from a verified guest. We publish reviews unedited — the good, the great and the occasional note to do better.', 'hollywood-elite' );
				?>
			</p>

			<?php if ( $rating_count > 0 ) : ?>
				<div class="hee-rating-summary">
					<span class="hee-rating-summary__score"><?php echo esc_html( number_format_i18n( $average, 1 ) ); ?></span>
					<div class="hee-rating-summary__detail">
						<?php hee_star_rating( (int) round( $average ) ); ?>
						<p>
							<?php
							/* translators: %d: number of reviews. */
							echo esc_html( sprintf( _n( 'Based on %d verified review', 'Based on %d verified reviews', $rating_count, 'hollywood-elite' ), $rating_count ) );
							?>
						</p>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="hee-section hee-section--tight">
		<div class="hee-shell">
			<?php if ( trim( (string) get_the_content() ) ) : ?>
				<div class="hee-content hee-reviews-intro"><?php the_content(); ?></div>
			<?php endif; ?>

			<?php if ( $query->have_posts() ) : ?>
				<div class="hee-review-wall">
					<?php
					while ( $query->have_posts() ) :
						$query->the_post();
						get_template_part( 'template-parts/card-review', null, array( 'review' => get_post() ) );
					endwhile;
					?>
				</div>
				<?php
				echo '<nav class="hee-pagination" aria-label="' . esc_attr__( 'Pagination', 'hollywood-elite' ) . '">';
				echo paginate_links( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'current'   => max( 1, (int) get_query_var( 'paged' ) ),
					'total'     => (int) $query->max_num_pages,
					'prev_text' => esc_html__( '← Prev', 'hollywood-elite' ),
					'next_text' => esc_html__( 'Next →', 'hollywood-elite' ),
					'type'      => 'list',
				) );
				echo '</nav>';
				wp_reset_postdata();
				?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/none' ); ?>
			<?php endif; ?>
		</div>
	</section>

	<?php
endwhile;

get_template_part( 'template-parts/callband' );
get_footer();
