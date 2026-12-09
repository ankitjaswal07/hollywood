<?php
/**
 * Static page template.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="hee-page-head">
		<div class="hee-shell">
			<?php hee_breadcrumb(); ?>
			<h1 class="hee-page-head__title"><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="hee-section hee-section--tight">
		<div class="hee-shell hee-layout">
			<div class="hee-layout__main">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'hee-page' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="hee-page__media">
							<?php the_post_thumbnail( 'hee-wide', array( 'decoding' => 'async' ) ); ?>
						</div>
					<?php endif; ?>
					<div class="hee-content">
						<?php
						the_content();
						wp_link_pages( array(
							'before' => '<nav class="hee-pagination">',
							'after'  => '</nav>',
						) );
						?>
					</div>
					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</article>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/callband' );
get_footer();
