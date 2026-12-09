<?php
/**
 * Journal (latest posts) section.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$journal = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

if ( ! $journal->have_posts() ) {
	return;
}
?>
<section class="hee-journal">
	<div class="hee-shell">
		<?php
		get_template_part( 'template-parts/section-head', null, array(
			'number'     => '06',
			'kicker'     => __( 'The Journal', 'hollywood-elite' ),
			'title'      => __( 'Notes from the', 'hollywood-elite' ),
			'accent'     => __( 'inner circle', 'hollywood-elite' ),
			'action'     => __( 'All Articles', 'hollywood-elite' ),
			'action_url' => home_url( '/journal/' ),
		) );
		?>
		<div class="hee-grid hee-grid--journal">
			<?php
			while ( $journal->have_posts() ) :
				$journal->the_post();
				?>
				<article class="hee-card hee-card--post">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="hee-card__media hee-card__media--post" href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'hee-city', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
							<span class="hee-card__veil" aria-hidden="true"></span>
						</a>
					<?php endif; ?>
					<div class="hee-card__body">
						<p class="hee-card__post-meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( __( 'F j, Y', 'hollywood-elite' ) ) ); ?></time>
							<?php
							$cats = get_the_category();
							if ( ! empty( $cats ) ) :
								?>
								<span> · <?php echo esc_html( $cats[0]->name ); ?></span>
							<?php endif; ?>
						</p>
						<h3 class="hee-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>
						<p class="hee-card__post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
						<a class="hee-card__cta" href="<?php the_permalink(); ?>">
							<?php esc_html_e( 'Read Article', 'hollywood-elite' ); ?>
							<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
