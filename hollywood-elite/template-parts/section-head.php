<?php
/**
 * Section heading with act number, kicker, title and action link.
 *
 * Accepts: number, kicker, title, accent, action, action_url.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$number     = isset( $args['number'] ) ? (string) $args['number'] : '';
$kicker     = isset( $args['kicker'] ) ? (string) $args['kicker'] : '';
$title      = isset( $args['title'] ) ? (string) $args['title'] : '';
$accent     = isset( $args['accent'] ) ? (string) $args['accent'] : '';
$action     = isset( $args['action'] ) ? (string) $args['action'] : '';
$action_url = isset( $args['action_url'] ) ? (string) $args['action_url'] : '';

if ( '' === $title ) {
	return;
}
?>
<div class="hee-section-head">
	<div class="hee-section-head__main">
		<?php if ( '' !== $number ) : ?>
			<span class="hee-section-head__number" aria-hidden="true"><?php echo esc_html( $number ); ?></span>
		<?php endif; ?>
		<div>
			<?php if ( '' !== $kicker ) : ?>
				<p class="hee-section-head__kicker"><?php echo esc_html( $kicker ); ?></p>
			<?php endif; ?>
			<h2 class="hee-section-head__title">
				<?php echo esc_html( $title ); ?>
				<?php if ( '' !== $accent ) : ?>
					<em><?php echo esc_html( $accent ); ?></em>
				<?php endif; ?>
			</h2>
		</div>
	</div>
	<?php if ( '' !== $action && '' !== $action_url ) : ?>
		<a class="hee-section-head__action" href="<?php echo esc_url( $action_url ); ?>">
			<?php echo esc_html( $action ); ?>
			<?php echo hee_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	<?php endif; ?>
</div>
