<?php
/**
 * Front page.
 *
 * Section order:
 *   hero → ticker → search → Act I Featured → Act II Premium →
 *   Act III Profile Types → Act IV Destinations → call band → about →
 *   Act V Reviews → journal → register.
 *
 * Every section is individually switchable from
 * Appearance → Customize → Hollywood Elite — Homepage Sections.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/ticker' );

/* Static front page content (if any) sits between the ticker and search. */
while ( have_posts() ) :
	the_post();
	if ( trim( (string) get_the_content() ) ) :
		?>
		<section class="hee-section hee-section--tight">
			<div class="hee-shell">
				<div class="hee-content">
					<?php
					the_content();
					wp_link_pages( array(
						'before' => '<nav class="hee-pagination">',
						'after'  => '</nav>',
					) );
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_template_part( 'template-parts/search-panel' );

/* Act I — Featured Companions. */
if ( (bool) hee_option( 'featured_enabled', 1 ) ) :
	$featured = hee_get_featured_profiles( (int) hee_option( 'featured_count', 6 ) );
	if ( ! empty( $featured ) ) :
		?>
		<section class="hee-section hee-section--panel" id="hee-featured">
			<div class="hee-shell">
				<?php
				get_template_part( 'template-parts/section-head', null, array(
					'number'     => '01',
					'kicker'     => __( 'The Featured Edit', 'hollywood-elite' ),
					'title'      => __( 'This week’s', 'hollywood-elite' ),
					'accent'     => __( 'leading ladies', 'hollywood-elite' ),
					'action'     => __( 'View All Companions', 'hollywood-elite' ),
					'action_url' => hee_directory_url(),
				) );
				?>
				<div class="hee-grid hee-grid--profiles">
					<?php foreach ( $featured as $i => $profile ) : ?>
						<?php get_template_part( 'template-parts/card-profile', null, array( 'profile' => $profile, 'index' => $i + 1 ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;

/* Act II — Premium Collection. */
if ( (bool) hee_option( 'premium_enabled', 1 ) ) :
	$premium = hee_get_premium_profiles( (int) hee_option( 'premium_count', 6 ) );
	if ( ! empty( $premium ) ) :
		?>
		<section class="hee-section" id="hee-premium">
			<div class="hee-shell">
				<?php
				get_template_part( 'template-parts/section-head', null, array(
					'number'     => '02',
					'kicker'     => __( 'The Premium Collection', 'hollywood-elite' ),
					'title'      => __( 'Our most', 'hollywood-elite' ),
					'accent'     => __( 'exclusive companions', 'hollywood-elite' ),
					'action'     => __( 'Premium Only', 'hollywood-elite' ),
					'action_url' => hee_directory_url( array( 'hee_premium' => 1 ) ),
				) );
				?>
				<div class="hee-grid hee-grid--profiles">
					<?php foreach ( $premium as $i => $profile ) : ?>
						<?php get_template_part( 'template-parts/card-profile', null, array( 'profile' => $profile, 'index' => 0, 'variant' => 'premium' ) ); ?>
					<?php endforeach; ?>
				</div>
				<div class="hee-premium-note">
					<blockquote>
						<?php esc_html_e( '“The premium collection is where Los Angeles keeps its best-kept secrets.”', 'hollywood-elite' ); ?>
					</blockquote>
					<a class="hee-btn hee-btn--ghost" href="<?php echo esc_url( hee_page_url( 'packages' ) ); ?>">
						<?php esc_html_e( 'View Premium Packages', 'hollywood-elite' ); ?>
					</a>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;

/* Act III — Browse by Profile Type. */
if ( (bool) hee_option( 'types_enabled', 1 ) ) :
	$types = hee_get_featured_types( (int) hee_option( 'types_count', 8 ) );
	if ( ! empty( $types ) ) :
		?>
		<section class="hee-section hee-section--panel" id="hee-types">
			<div class="hee-shell">
				<?php
				get_template_part( 'template-parts/section-head', null, array(
					'number'     => '03',
					'kicker'     => __( 'Browse by Type', 'hollywood-elite' ),
					'title'      => __( 'Find your', 'hollywood-elite' ),
					'accent'     => __( 'perfect match', 'hollywood-elite' ),
					'action'     => __( 'Full Directory', 'hollywood-elite' ),
					'action_url' => hee_directory_url(),
				) );
				?>
				<div class="hee-grid hee-grid--types">
					<?php foreach ( $types as $i => $term ) : ?>
						<?php get_template_part( 'template-parts/card-type', null, array( 'term' => $term, 'index' => $i + 1 ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;

/* Act IV — Destinations. */
if ( (bool) hee_option( 'cities_enabled', 1 ) ) :
	$cities = hee_get_featured_cities( (int) hee_option( 'cities_count', 8 ) );
	if ( ! empty( $cities ) ) :
		?>
		<section class="hee-section" id="hee-destinations">
			<div class="hee-shell">
				<?php
				get_template_part( 'template-parts/section-head', null, array(
					'number'     => '04',
					'kicker'     => __( 'Destinations', 'hollywood-elite' ),
					'title'      => __( 'Where will the', 'hollywood-elite' ),
					'accent'     => __( 'evening take you?', 'hollywood-elite' ),
					'action'     => __( 'All Destinations', 'hollywood-elite' ),
					'action_url' => hee_page_url( 'cities' ),
				) );
				?>
				<div class="hee-grid hee-grid--cities">
					<?php foreach ( $cities as $i => $term ) : ?>
						<?php get_template_part( 'template-parts/card-city', null, array( 'term' => $term, 'index' => $i + 1 ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;

get_template_part( 'template-parts/callband' );
get_template_part( 'template-parts/about' );

/* Act V — Guest Reviews. */
if ( (bool) hee_option( 'reviews_enabled', 1 ) ) :
	$reviews = hee_get_reviews( (int) hee_option( 'reviews_count', 3 ) );
	if ( ! empty( $reviews ) ) :
		?>
		<section class="hee-section hee-section--panel" id="hee-reviews">
			<div class="hee-shell">
				<?php
				get_template_part( 'template-parts/section-head', null, array(
					'number'     => '05',
					'kicker'     => __( 'Guest Reviews', 'hollywood-elite' ),
					'title'      => __( 'Word on the', 'hollywood-elite' ),
					'accent'     => __( 'red carpet', 'hollywood-elite' ),
					'action'     => __( 'All Reviews', 'hollywood-elite' ),
					'action_url' => hee_page_url( 'reviews' ),
				) );
				?>
				<div class="hee-grid hee-grid--reviews">
					<?php foreach ( $reviews as $i => $review ) : ?>
						<?php get_template_part( 'template-parts/card-review', null, array( 'review' => $review, 'index' => $i + 1 ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;

if ( (bool) hee_option( 'journal_enabled', 1 ) ) {
	get_template_part( 'template-parts/journal' );
}

get_template_part( 'template-parts/advertisers' );

get_footer();
