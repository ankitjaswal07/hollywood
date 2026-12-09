<?php
/**
 * Directory search panel: cascading region → city + keyword.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$regions = hee_get_regions();
$cities  = hee_get_cities();
$types   = hee_get_types();
?>
<section class="hee-search" id="hee-search">
	<div class="hee-shell">
		<div class="hee-search__card">
			<div class="hee-search__head">
				<span class="hee-search__kicker"><?php esc_html_e( 'Find Your Companion', 'hollywood-elite' ); ?></span>
				<h2 class="hee-search__title"><?php esc_html_e( 'Where are you looking?', 'hollywood-elite' ); ?></h2>
			</div>

			<form class="hee-search__form" method="get" action="<?php echo esc_url( hee_directory_url() ); ?>" data-hee-search>
				<div class="hee-search__field">
					<label for="hee-search-region"><?php esc_html_e( 'Region', 'hollywood-elite' ); ?></label>
					<select id="hee-search-region" name="hee_region" data-hee-region-select>
						<option value=""><?php esc_html_e( 'All Regions', 'hollywood-elite' ); ?></option>
						<?php foreach ( $regions as $region ) : ?>
							<option value="<?php echo esc_attr( $region->slug ); ?>"><?php echo esc_html( $region->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="hee-search__field">
					<label for="hee-search-city"><?php esc_html_e( 'City', 'hollywood-elite' ); ?></label>
					<select id="hee-search-city" name="hee_city" data-hee-city-select>
						<option value=""><?php esc_html_e( 'All Cities', 'hollywood-elite' ); ?></option>
						<?php foreach ( $cities as $city ) : ?>
							<option value="<?php echo esc_attr( $city->slug ); ?>" data-region="<?php echo esc_attr( hee_city_region_slug( $city ) ); ?>"><?php echo esc_html( $city->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="hee-search__field">
					<label for="hee-search-type"><?php esc_html_e( 'Profile Type', 'hollywood-elite' ); ?></label>
					<select id="hee-search-type" name="hee_type">
						<option value=""><?php esc_html_e( 'All Types', 'hollywood-elite' ); ?></option>
						<?php foreach ( $types as $type ) : ?>
							<option value="<?php echo esc_attr( $type->slug ); ?>"><?php echo esc_html( $type->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="hee-search__field hee-search__field--grow">
					<label for="hee-search-keyword"><?php esc_html_e( 'Keyword', 'hollywood-elite' ); ?></label>
					<input id="hee-search-keyword" type="search" name="hee_s" placeholder="<?php esc_attr_e( 'Name, service, vibe…', 'hollywood-elite' ); ?>">
				</div>

				<button type="submit" class="hee-btn hee-btn--gold hee-btn--lg">
					<?php echo hee_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php esc_html_e( 'Search', 'hollywood-elite' ); ?>
				</button>
			</form>

			<?php
			$popular = array(
				array( 'label' => __( 'VIP', 'hollywood-elite' ), 'url' => hee_term_url( get_term_by( 'slug', 'vip', 'hee_type' ) ) ),
				array( 'label' => __( 'Premium', 'hollywood-elite' ), 'url' => hee_directory_url( array( 'hee_premium' => 1 ) ) ),
				array( 'label' => __( 'Available Now', 'hollywood-elite' ), 'url' => hee_directory_url( array( 'hee_available' => 'available' ) ) ),
				array( 'label' => __( 'Dinner Dates', 'hollywood-elite' ), 'url' => hee_term_url( get_term_by( 'slug', 'dinner-dates', 'hee_type' ) ) ),
			);
			?>
			<p class="hee-search__popular">
				<span><?php esc_html_e( 'Popular:', 'hollywood-elite' ); ?></span>
				<?php foreach ( $popular as $link ) : if ( $link['url'] ) : ?>
					<a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a>
				<?php endif; endforeach; ?>
			</p>
		</div>
	</div>
</section>
