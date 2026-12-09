<?php
/**
 * Search results.
 *
 * Searches across every public post type and groups results by type:
 * companions, destinations and journal articles.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$term = get_search_query();
?>
<section class="hee-page-head">
	<div class="hee-shell">
		<?php hee_breadcrumb(); ?>
		<h1 class="hee-page-head__title">
			<?php
			/* translators: %s: search query. */
			echo esc_html( sprintf( __( 'Results for “%s”', 'hollywood-elite' ), $term ) );
			?>
		</h1>
		<form class="hee-search-inline" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
			<label class="hee-sr" for="hee-search-refine"><?php esc_html_e( 'Refine search', 'hollywood-elite' ); ?></label>
			<input id="hee-search-refine" type="search" name="s" value="<?php echo esc_attr( $term ); ?>">
			<button type="submit" class="hee-btn hee-btn--gold"><?php esc_html_e( 'Search', 'hollywood-elite' ); ?></button>
		</form>
	</div>
</section>

<section class="hee-section hee-section--tight">
	<div class="hee-shell">

		<?php
		// Companions matching the search.
		$has_articles = false;
		$has_profiles = false;
		$profiles = new WP_Query( array(
			'post_type'      => 'hee_profile',
			'posts_per_page' => 8,
			'post_status'    => 'publish',
			's'              => $term,
			'no_found_rows'  => true,
		) );

		$has_profiles = $profiles->have_posts();
		if ( $has_profiles ) :
			?>
			<div class="hee-search-group">
				<div class="hee-search-group__head">
					<h2 class="hee-subhead"><?php esc_html_e( 'Companions', 'hollywood-elite' ); ?></h2>
					<a class="hee-section-head__action" href="<?php echo esc_url( add_query_arg( 'hee_s', $term, hee_directory_url() ) ); ?>">
						<?php esc_html_e( 'Search the Directory', 'hollywood-elite' ); ?>
						<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</div>
				<div class="hee-grid hee-grid--profiles">
					<?php
					while ( $profiles->have_posts() ) :
						$profiles->the_post();
						get_template_part( 'template-parts/card-profile', null, array( 'profile' => get_post() ) );
					endwhile;
					?>
				</div>
			</div>
			<?php
			wp_reset_postdata();
		endif;

		// Cities matching the search.
		$matching_cities = array();
		foreach ( hee_get_cities() as $city ) {
			if ( false !== stripos( $city->name, $term ) ) {
				$matching_cities[] = $city;
			}
		}
		if ( ! empty( $matching_cities ) ) :
			?>
			<div class="hee-search-group">
				<h2 class="hee-subhead"><?php esc_html_e( 'Destinations', 'hollywood-elite' ); ?></h2>
				<div class="hee-grid hee-grid--cities">
					<?php foreach ( array_slice( $matching_cities, 0, 4 ) as $i => $city ) : ?>
						<?php get_template_part( 'template-parts/card-city', null, array( 'term' => $city, 'index' => $i + 1 ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php
		// Journal articles.
		$articles = new WP_Query( array(
			'post_type'      => 'post',
			'posts_per_page' => 6,
			'post_status'    => 'publish',
			's'              => $term,
			'no_found_rows'  => true,
		) );
		$has_articles = $articles->have_posts();
		if ( $has_articles ) :
			?>
			<div class="hee-search-group">
				<h2 class="hee-subhead"><?php esc_html_e( 'From the Journal', 'hollywood-elite' ); ?></h2>
				<div class="hee-grid hee-grid--journal">
					<?php
					while ( $articles->have_posts() ) :
						$articles->the_post();
						?>
						<article class="hee-card hee-card--post">
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="hee-card__media hee-card__media--post" href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'hee-city', array( 'loading' => 'lazy' ) ); ?>
									<span class="hee-card__veil" aria-hidden="true"></span>
								</a>
							<?php endif; ?>
							<div class="hee-card__body">
								<h3 class="hee-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="hee-card__post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '…' ) ); ?></p>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			</div>
			<?php
			wp_reset_postdata();
		endif;

		// Nothing at all.
		if ( ! $has_profiles && empty( $matching_cities ) && ! $has_articles ) {
			get_template_part( 'template-parts/none' );
		}
		?>

		<div class="hee-search-cta">
			<p><?php esc_html_e( 'Not finding them? The concierge knows every companion in the network by name.', 'hollywood-elite' ); ?></p>
			<a class="hee-btn hee-btn--gold" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Ask the Concierge', 'hollywood-elite' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
