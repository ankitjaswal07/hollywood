<?php
/**
 * City card.
 *
 * Accepts: term (WP_Term), index (int).
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$term  = isset( $args['term'] ) ? $args['term'] : null;
$index = isset( $args['index'] ) ? (int) $args['index'] : 0;

if ( ! $term ) {
	return;
}

$image = hee_term_image_url( $term );
$count = (int) $term->count;
?>
<article class="hee-card hee-card--city">
	<a class="hee-card__media hee-card__media--city" href="<?php echo esc_url( hee_term_url( $term ) ); ?>">
		<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" loading="lazy" decoding="async" width="900" height="640">
		<span class="hee-card__veil" aria-hidden="true"></span>
		<?php if ( $index > 0 ) : ?>
			<span class="hee-card__index" aria-hidden="true"><?php echo esc_html( hee_number( $index ) ); ?></span>
		<?php endif; ?>
		<span class="hee-card__city-body">
			<span class="hee-card__city-name"><?php echo esc_html( $term->name ); ?></span>
			<?php if ( $count > 0 ) : ?>
				<span class="hee-card__city-count">
					<?php
					/* translators: %d: number of companions. */
					echo esc_html( sprintf( __( '%d companions', 'hollywood-elite' ), $count ) );
					?>
				</span>
			<?php endif; ?>
			<span class="hee-card__cta hee-card__cta--light">
				<?php esc_html_e( 'Explore', 'hollywood-elite' ); ?>
				<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</span>
		</span>
	</a>
</article>
