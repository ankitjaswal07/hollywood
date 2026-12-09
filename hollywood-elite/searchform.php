<?php
/**
 * Search form.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$id = 'hee-search-field';
?>
<form class="hee-searchform" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
	<label class="hee-sr" for="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Search', 'hollywood-elite' ); ?></label>
	<input id="<?php echo esc_attr( $id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'hollywood-elite' ); ?>">
	<button type="submit" class="hee-btn hee-btn--gold"><?php echo hee_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="hee-sr"><?php esc_html_e( 'Search', 'hollywood-elite' ); ?></span></button>
</form>
