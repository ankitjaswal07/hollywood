<?php
/**
 * Region archive (e.g. /los-angeles-county/).
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$term  = get_queried_object();
$blurb = (string) hee_term_meta( $term, 'blurb', '' );
$cities = hee_get_cities( $term->slug );
?>
<section class="hee-page-head">
	<div class="hee-shell">
		<?php hee_breadcrumb(); ?>
		<h1 class="hee-page-head__title"><?php echo esc_html( $term->name ); ?></h1>
		<?php if ( '' !== $blurb ) : ?>
			<p class="hee-page-head__text"><?php echo esc_html( $blurb ); ?></p>
		<?php else : ?>
			<p class="hee-page-head__text">
				<?php
				/* translators: %s: region name. */
				echo esc_html( sprintf( __( 'Browse independent companions across %s, from the Hills to the coast.', 'hollywood-elite' ), $term->name ) );
				?>
			</p>
		<?php endif; ?>
	</div>
</section>

<?php if ( ! empty( $cities ) ) : ?>
	<section class="hee-section hee-section--tight">
		<div class="hee-shell">
			<h2 class="hee-subhead"><?php esc_html_e( 'Cities in this region', 'hollywood-elite' ); ?></h2>
			<div class="hee-grid hee-grid--cities">
				<?php foreach ( $cities as $i => $city ) : ?>
					<?php get_template_part( 'template-parts/card-city', null, array( 'term' => $city, 'index' => $i + 1 ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="hee-section hee-section--panel">
	<div class="hee-shell">
		<h2 class="hee-subhead"><?php esc_html_e( 'Companions in this region', 'hollywood-elite' ); ?></h2>
		<?php get_template_part( 'template-parts/directory-listing' ); ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/callband' );
get_footer();
