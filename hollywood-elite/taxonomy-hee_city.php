<?php
/**
 * City archive (e.g. /los-angeles-county/beverly-hills/).
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$term  = get_queried_object();
$blurb = (string) hee_term_meta( $term, 'blurb', '' );
$image = hee_term_image_url( $term, 'hee-wide' );
?>
<section class="hee-page-head hee-page-head--image">
	<?php if ( $image ) : ?>
		<div class="hee-page-head__media" aria-hidden="true">
			<img src="<?php echo esc_url( $image ); ?>" alt="" decoding="async">
			<span class="hee-hero__veil"></span>
		</div>
	<?php endif; ?>
	<div class="hee-shell">
		<?php hee_breadcrumb(); ?>
		<h1 class="hee-page-head__title"><?php echo esc_html( $term->name ); ?></h1>
		<?php if ( '' !== $blurb ) : ?>
			<p class="hee-page-head__text"><?php echo esc_html( $blurb ); ?></p>
		<?php else : ?>
			<p class="hee-page-head__text">
				<?php
				/* translators: %s: city name. */
				echo esc_html( sprintf( __( 'Browse independent companions in %s. Verified profiles, transparent rates and 24/7 concierge booking.', 'hollywood-elite' ), $term->name ) );
				?>
			</p>
		<?php endif; ?>
	</div>
</section>

<section class="hee-section hee-section--tight">
	<div class="hee-shell">
		<?php get_template_part( 'template-parts/directory-listing' ); ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/callband' );
get_footer();
