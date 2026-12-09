<?php
/**
 * Directory filter sidebar.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$regions = hee_get_regions();
$cities  = hee_get_cities();
$types   = hee_get_types();

$get = function ( $var ) {
	return sanitize_text_field( (string) get_query_var( $var ) );
};
?>
<aside class="hee-filters" data-hee-filters>
	<button type="button" class="hee-filters__toggle" data-hee-filters-toggle aria-expanded="false">
		<?php echo hee_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php esc_html_e( 'Filters', 'hollywood-elite' ); ?>
	</button>

	<form class="hee-filters__form" method="get" action="<?php echo esc_url( hee_directory_url() ); ?>" data-hee-filters-form>
		<div class="hee-filters__group">
			<h3 class="hee-filters__title"><?php esc_html_e( 'Keyword', 'hollywood-elite' ); ?></h3>
			<input type="search" name="hee_s" value="<?php echo esc_attr( $get( 'hee_s' ) ); ?>" placeholder="<?php esc_attr_e( 'Name or service…', 'hollywood-elite' ); ?>">
		</div>

		<div class="hee-filters__group">
			<h3 class="hee-filters__title"><?php esc_html_e( 'Region', 'hollywood-elite' ); ?></h3>
			<select name="hee_region" data-hee-region-select>
				<option value=""><?php esc_html_e( 'All Regions', 'hollywood-elite' ); ?></option>
				<?php foreach ( $regions as $region ) : ?>
					<option value="<?php echo esc_attr( $region->slug ); ?>" data-url="<?php echo esc_url( hee_term_url( $region ) ); ?>"<?php selected( $get( 'hee_region' ), $region->slug ); ?>><?php echo esc_html( $region->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="hee-filters__group">
			<h3 class="hee-filters__title"><?php esc_html_e( 'City', 'hollywood-elite' ); ?></h3>
			<select name="hee_city" data-hee-city-select>
				<option value=""><?php esc_html_e( 'All Cities', 'hollywood-elite' ); ?></option>
				<?php foreach ( $cities as $city ) : ?>
					<option value="<?php echo esc_attr( $city->slug ); ?>" data-region="<?php echo esc_attr( hee_city_region_slug( $city ) ); ?>" data-url="<?php echo esc_url( hee_term_url( $city ) ); ?>"<?php selected( $get( 'hee_city' ), $city->slug ); ?>><?php echo esc_html( $city->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="hee-filters__group">
			<h3 class="hee-filters__title"><?php esc_html_e( 'Profile Type', 'hollywood-elite' ); ?></h3>
			<select name="hee_type">
				<option value=""><?php esc_html_e( 'All Types', 'hollywood-elite' ); ?></option>
				<?php foreach ( $types as $type ) : ?>
					<option value="<?php echo esc_attr( $type->slug ); ?>" data-url="<?php echo esc_url( hee_term_url( $type ) ); ?>"<?php selected( $get( 'hee_type' ), $type->slug ); ?>><?php echo esc_html( $type->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="hee-filters__group">
			<h3 class="hee-filters__title"><?php esc_html_e( 'Availability', 'hollywood-elite' ); ?></h3>
			<label class="hee-filters__check">
				<input type="checkbox" name="hee_premium" value="1"<?php checked( $get( 'hee_premium' ), '1' ); ?>>
				<span><?php esc_html_e( 'Premium only', 'hollywood-elite' ); ?></span>
			</label>
			<label class="hee-filters__check">
				<input type="checkbox" name="hee_verified" value="1"<?php checked( $get( 'hee_verified' ), '1' ); ?>>
				<span><?php esc_html_e( 'Verified only', 'hollywood-elite' ); ?></span>
			</label>
			<label class="hee-filters__check">
				<input type="checkbox" name="hee_available" value="available"<?php checked( $get( 'hee_available' ), 'available' ); ?>>
				<span><?php esc_html_e( 'Available now', 'hollywood-elite' ); ?></span>
			</label>
		</div>

		<div class="hee-filters__group">
			<h3 class="hee-filters__title"><?php esc_html_e( 'Age', 'hollywood-elite' ); ?></h3>
			<div class="hee-filters__row">
				<input type="number" name="hee_min_age" min="18" max="99" placeholder="<?php esc_attr_e( 'Min', 'hollywood-elite' ); ?>" value="<?php echo esc_attr( $get( 'hee_min_age' ) ); ?>">
				<input type="number" name="hee_max_age" min="18" max="99" placeholder="<?php esc_attr_e( 'Max', 'hollywood-elite' ); ?>" value="<?php echo esc_attr( $get( 'hee_max_age' ) ); ?>">
			</div>
		</div>

		<div class="hee-filters__group">
			<h3 class="hee-filters__title"><?php esc_html_e( 'Max hourly rate ($)', 'hollywood-elite' ); ?></h3>
			<input type="number" name="hee_max_rate" min="0" step="50" placeholder="1000" value="<?php echo esc_attr( $get( 'hee_max_rate' ) ); ?>">
		</div>

		<div class="hee-filters__group">
			<h3 class="hee-filters__title"><?php esc_html_e( 'Sort by', 'hollywood-elite' ); ?></h3>
			<select name="hee_sort">
				<?php
				$sorts = array(
					''          => __( 'Newest first', 'hollywood-elite' ),
					'name'      => __( 'Name (A–Z)', 'hollywood-elite' ),
					'rate-asc'  => __( 'Rate: low to high', 'hollywood-elite' ),
					'rate-desc' => __( 'Rate: high to low', 'hollywood-elite' ),
					'age-asc'   => __( 'Age: youngest first', 'hollywood-elite' ),
					'age-desc'  => __( 'Age: oldest first', 'hollywood-elite' ),
				);
				foreach ( $sorts as $value => $label ) :
					?>
					<option value="<?php echo esc_attr( $value ); ?>"<?php selected( $get( 'hee_sort' ), $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="hee-filters__actions">
			<button type="submit" class="hee-btn hee-btn--gold hee-btn--block"><?php esc_html_e( 'Apply Filters', 'hollywood-elite' ); ?></button>
			<?php if ( hee_filters_active() ) : ?>
				<a class="hee-btn hee-btn--ghost hee-btn--block" href="<?php echo esc_url( hee_clear_filters_url() ); ?>"><?php esc_html_e( 'Clear All', 'hollywood-elite' ); ?></a>
			<?php endif; ?>
		</div>
	</form>
</aside>
