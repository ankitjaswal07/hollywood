<?php
/**
 * Main template (fallback for archives, blog index and search).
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
		<?php if ( is_search() ) : ?>
			<h1 class="hee-page-head__title">
				<?php
				/* translators: %s: search query. */
				echo esc_html( sprintf( __( 'Results for “%s”', 'hollywood-elite' ), get_search_query() ) );
				?>
			</h1>
		<?php elseif ( is_home() ) : ?>
			<h1 class="hee-page-head__title"><?php esc_html_e( 'The Journal', 'hollywood-elite' ); ?></h1>
		<?php elseif ( is_category() ) : ?>
			<h1 class="hee-page-head__title"><?php echo esc_html( single_cat_title( '', false ) ); ?></h1>
		<?php elseif ( is_tag() ) : ?>
			<h1 class="hee-page-head__title"><?php echo esc_html( single_tag_title( '', false ) ); ?></h1>
		<?php elseif ( is_author() ) : ?>
			<h1 class="hee-page-head__title">
				<?php
				/* translators: %s: author name. */
				echo esc_html( sprintf( __( 'Articles by %s', 'hollywood-elite' ), get_the_author() ) );
				?>
			</h1>
		<?php elseif ( is_archive() ) : ?>
			<h1 class="hee-page-head__title"><?php the_archive_title(); ?></h1>
		<?php else : ?>
			<h1 class="hee-page-head__title"><?php esc_html_e( 'Journal', 'hollywood-elite' ); ?></h1>
		<?php endif; ?>
	</div>
</section>

<section class="hee-section hee-section--tight">
	<div class="hee-shell hee-layout">
		<div class="hee-layout__main">
			<?php if ( have_posts() ) : ?>
				<div class="hee-grid hee-grid--journal">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article class="hee-card hee-card--post">
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="hee-card__media hee-card__media--post" href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'hee-city', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
									<span class="hee-card__veil" aria-hidden="true"></span>
								</a>
							<?php endif; ?>
							<div class="hee-card__body">
								<p class="hee-card__post-meta">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( __( 'F j, Y', 'hollywood-elite' ) ) ); ?></time>
								</p>
								<h2 class="hee-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="hee-card__post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
								<a class="hee-card__cta" href="<?php the_permalink(); ?>">
									<?php esc_html_e( 'Read Article', 'hollywood-elite' ); ?>
									<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php hee_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/none' ); ?>
			<?php endif; ?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</section>
<?php
get_footer();
