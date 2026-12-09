<?php
/**
 * Template Name: Destinations
 * Template Post Type: page
 *
 * Full destination index, grouped by region. Each city links to its nested
 * city archive with the companions who work there.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$regions = hee_get_regions();

while ( have_posts() ) :
	the_post();
	?>
	<section class="hee-page-head">
		<div class="hee-shell">
			<?php hee_breadcrumb(); ?>
			<h1 class="hee-page-head__title"><?php the_title(); ?></h1>
			<p class="hee-page-head__text">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'From the Hills to the coast, explore the neighbourhoods where our companions live and work.', 'hollywood-elite' );
				?>
			</p>
			<?php if ( trim( (string) get_the_content() ) ) : ?>
				<div class="hee-page-head__content hee-content"><?php the_content(); ?></div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( ! empty( $regions ) ) : ?>
		<?php foreach ( $regions as $region ) : ?>
			<?php
			$cities = hee_get_cities( $region->slug );
			if ( empty( $cities ) ) {
				continue;
			}
			$region_blurb = (string) hee_term_meta( $region, 'blurb', '' );
			?>
			<section class="hee-section hee-section--tight">
				<div class="hee-shell">
					<div class="hee-region-head">
						<div>
							<p class="hee-region-head__kicker"><?php esc_html_e( 'Region', 'hollywood-elite' ); ?></p>
							<h2 class="hee-region-head__title">
								<a href="<?php echo esc_url( hee_term_url( $region ) ); ?>"><?php echo esc_html( $region->name ); ?></a>
							</h2>
							<?php if ( '' !== $region_blurb ) : ?>
								<p class="hee-region-head__text"><?php echo esc_html( $region_blurb ); ?></p>
							<?php endif; ?>
						</div>
						<a class="hee-section-head__action" href="<?php echo esc_url( hee_term_url( $region ) ); ?>">
							<?php esc_html_e( 'Explore Region', 'hollywood-elite' ); ?>
							<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>

					<div class="hee-grid hee-grid--cities">
						<?php foreach ( $cities as $i => $city ) : ?>
							<?php get_template_part( 'template-parts/card-city', null, array( 'term' => $city, 'index' => $i + 1 ) ); ?>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endforeach; ?>
	<?php else : ?>
		<section class="hee-section hee-section--tight">
			<div class="hee-shell">
				<?php get_template_part( 'template-parts/none' ); ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_template_part( 'template-parts/callband' );
get_footer();
