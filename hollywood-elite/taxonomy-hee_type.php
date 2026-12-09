<?php
/**
 * Profile type archive (e.g. /browse/vip/).
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$term  = get_queried_object();
$blurb = (string) hee_term_meta( $term, 'blurb', '' );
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
				/* translators: %s: type name. */
				echo esc_html( sprintf( __( 'Browse companions in the %s category. Every profile is personally verified.', 'hollywood-elite' ), $term->name ) );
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
