<?php
/**
 * Companion directory archive.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="hee-page-head">
	<div class="hee-shell">
		<?php hee_breadcrumb(); ?>
		<h1 class="hee-page-head__title"><?php esc_html_e( 'Companion Directory', 'hollywood-elite' ); ?></h1>
		<p class="hee-page-head__text">
			<?php esc_html_e( 'Every profile below is personally verified by our team. Filter by city, type, availability and rate — or ask the concierge to find your perfect match.', 'hollywood-elite' ); ?>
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
