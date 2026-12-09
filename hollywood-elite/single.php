<?php
/**
 * Single blog post.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$categories = get_the_category();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'hee-article' ); ?>>

		<header class="hee-article__head">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="hee-article__media" aria-hidden="true">
					<?php the_post_thumbnail( 'hee-wide', array( 'decoding' => 'async' ) ); ?>
					<span class="hee-hero__veil"></span>
				</div>
			<?php endif; ?>
			<div class="hee-shell">
				<?php hee_breadcrumb(); ?>
				<p class="hee-article__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( __( 'F j, Y', 'hollywood-elite' ) ) ); ?></time>
					<?php if ( ! empty( $categories ) ) : ?>
						<span aria-hidden="true">·</span>
						<span><?php echo esc_html( $categories[0]->name ); ?></span>
					<?php endif; ?>
					<span aria-hidden="true">·</span>
					<span>
						<?php
						/* translators: %s: author name. */
						echo esc_html( sprintf( __( 'By %s', 'hollywood-elite' ), get_the_author() ) );
						?>
					</span>
				</p>
				<h1 class="hee-article__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="hee-article__standfirst"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<section class="hee-section hee-section--tight">
			<div class="hee-shell hee-layout">
				<div class="hee-layout__main">
					<div class="hee-content hee-content--article">
						<?php
						the_content();
						wp_link_pages( array(
							'before' => '<nav class="hee-pagination">',
							'after'  => '</nav>',
						) );
						?>
					</div>

					<?php if ( has_tag() ) : ?>
						<div class="hee-article__tags">
							<?php the_tags( '<span class="hee-sr">' . esc_html__( 'Tags', 'hollywood-elite' ) . '</span>', '', '' ); ?>
						</div>
					<?php endif; ?>

					<nav class="hee-article__nav" aria-label="<?php esc_attr_e( 'Article navigation', 'hollywood-elite' ); ?>">
						<?php
						$prev = get_previous_post();
						$next = get_next_post();
						if ( $prev ) :
							?>
							<a class="hee-article__nav-link" href="<?php echo esc_url( get_permalink( $prev ) ); ?>">
								<span class="hee-article__nav-label"><?php esc_html_e( 'Previous', 'hollywood-elite' ); ?></span>
								<span class="hee-article__nav-title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
							</a>
						<?php endif; ?>
						<?php if ( $next ) : ?>
							<a class="hee-article__nav-link hee-article__nav-link--next" href="<?php echo esc_url( get_permalink( $next ) ); ?>">
								<span class="hee-article__nav-label"><?php esc_html_e( 'Next', 'hollywood-elite' ); ?></span>
								<span class="hee-article__nav-title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
							</a>
						<?php endif; ?>
					</nav>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
				<?php get_sidebar(); ?>
			</div>
		</section>

	</article>
	<?php
endwhile;

get_template_part( 'template-parts/callband' );
get_footer();
