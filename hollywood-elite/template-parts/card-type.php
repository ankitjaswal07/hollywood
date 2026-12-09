<?php
/**
 * Profile type card.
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

$blurb = (string) hee_term_meta( $term, 'blurb', '' );
$count = (int) $term->count;
?>
<article class="hee-card hee-card--type">
	<a class="hee-card__type-link" href="<?php echo esc_url( hee_term_url( $term ) ); ?>">
		<span class="hee-card__type-index" aria-hidden="true"><?php echo esc_html( hee_number( $index ) ); ?></span>
		<span class="hee-card__type-main">
			<span class="hee-card__type-name"><?php echo esc_html( $term->name ); ?></span>
			<?php if ( '' !== $blurb ) : ?>
				<span class="hee-card__type-blurb"><?php echo esc_html( $blurb ); ?></span>
			<?php endif; ?>
		</span>
		<span class="hee-card__type-meta">
			<?php if ( $count > 0 ) : ?>
				<span><?php echo esc_html( hee_number( $count ) ); ?></span>
			<?php endif; ?>
			<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</span>
	</a>
</article>
