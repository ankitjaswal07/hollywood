<?php
/**
 * Empty-state message for listings with no results.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="hee-none">
	<span class="hee-none__star" aria-hidden="true">★</span>
	<h2 class="hee-none__title"><?php esc_html_e( 'No companions match your search', 'hollywood-elite' ); ?></h2>
	<p class="hee-none__text">
		<?php esc_html_e( 'Try widening your filters — or let our concierge find exactly who you are looking for. We know everyone in the network personally.', 'hollywood-elite' ); ?>
	</p>
	<div class="hee-none__actions">
		<?php if ( hee_filters_active() ) : ?>
			<a class="hee-btn hee-btn--ghost" href="<?php echo esc_url( hee_clear_filters_url() ); ?>">
				<?php esc_html_e( 'Clear Filters', 'hollywood-elite' ); ?>
			</a>
		<?php endif; ?>
		<a class="hee-btn hee-btn--gold" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
			<?php esc_html_e( 'Ask the Concierge', 'hollywood-elite' ); ?>
		</a>
	</div>
</div>
