<?php
/**
 * Directory listing: filter sidebar + profile grid + pagination.
 *
 * Used by the profile archive, taxonomy archives and the directory page
 * template. Expects the main query to be the profile listing.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="hee-directory">
	<?php get_template_part( 'template-parts/directory-filters' ); ?>

	<div class="hee-directory__main">
		<?php if ( have_posts() ) : ?>
			<p class="hee-directory__count">
				<?php
				global $wp_query;
				/* translators: %d: number of companions. */
				echo esc_html( sprintf( _n( '%d companion found', '%d companions found', (int) $wp_query->found_posts, 'hollywood-elite' ), (int) $wp_query->found_posts ) );
				?>
			</p>
			<div class="hee-grid hee-grid--profiles">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card-profile', null, array( 'profile' => get_post() ) );
				endwhile;
				?>
			</div>
			<?php hee_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/none' ); ?>
		<?php endif; ?>
	</div>
</div>
