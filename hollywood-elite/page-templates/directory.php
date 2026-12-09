<?php
/**
 * Template Name: Directory
 * Template Post Type: page
 *
 * A filterable directory page that can be placed anywhere on the site. Uses
 * the same filters, cards and pagination as the companion archive; page
 * content is shown above the listing.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$query = hee_directory_query_run();

while ( have_posts() ) :
	the_post();
	?>
	<section class="hee-page-head">
		<div class="hee-shell">
			<?php hee_breadcrumb(); ?>
			<h1 class="hee-page-head__title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="hee-page-head__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php else : ?>
				<p class="hee-page-head__text">
					<?php esc_html_e( 'Filter the network by destination, profile type and availability — or let the concierge make the introduction for you.', 'hollywood-elite' ); ?>
				</p>
			<?php endif; ?>

			<?php if ( trim( (string) get_the_content() ) ) : ?>
				<div class="hee-page-head__content hee-content"><?php the_content(); ?></div>
			<?php endif; ?>
		</div>
	</section>

	<section class="hee-section hee-section--tight">
		<div class="hee-shell">
			<div class="hee-directory">
				<?php get_template_part( 'template-parts/directory-filters' ); ?>

				<div class="hee-directory__main">
					<?php if ( $query->have_posts() ) : ?>
						<p class="hee-directory__count">
							<?php
							/* translators: %d: number of companions. */
							echo esc_html( sprintf( _n( '%d companion found', '%d companions found', (int) $query->found_posts, 'hollywood-elite' ), (int) $query->found_posts ) );
							?>
						</p>
						<div class="hee-grid hee-grid--profiles">
							<?php
							while ( $query->have_posts() ) :
								$query->the_post();
								get_template_part( 'template-parts/card-profile', null, array( 'profile' => get_post() ) );
							endwhile;
							?>
						</div>
						<?php
						echo '<nav class="hee-pagination" aria-label="' . esc_attr__( 'Pagination', 'hollywood-elite' ) . '">';
						echo paginate_links( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							'base'      => add_query_arg( 'hee_page', '%#%', hee_filter_form_action() ),
							'format'    => '',
							'current'   => max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'hee_page' ) ),
							'total'     => (int) $query->max_num_pages,
							'prev_text' => esc_html__( '← Prev', 'hollywood-elite' ),
							'next_text' => esc_html__( 'Next →', 'hollywood-elite' ),
							'type'      => 'list',
						) );
						echo '</nav>';
						wp_reset_postdata();
						?>
					<?php else : ?>
						<?php get_template_part( 'template-parts/none' ); ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/callband' );
get_footer();
