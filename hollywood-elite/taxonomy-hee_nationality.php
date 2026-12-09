<?php
/**
 * Nationality archive (e.g. /nationality/british/).
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$term = get_queried_object();
?>
<section class="hee-page-head">
	<div class="hee-shell">
		<?php hee_breadcrumb(); ?>
		<h1 class="hee-page-head__title"><?php echo esc_html( $term->name ); ?></h1>
		<p class="hee-page-head__text">
			<?php
			/* translators: %s: nationality name. */
			echo esc_html( sprintf( __( 'Browse %s companions in the Hollywood Elite network.', 'hollywood-elite' ), $term->name ) );
			?>
		</p>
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
