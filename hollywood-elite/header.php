<?php
/**
 * Site header.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brand   = hee_brand_name();
$suffix  = (string) hee_option( 'brand_suffix', '' );
$logo_id = get_theme_mod( 'custom_logo' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" href="<?php echo esc_url( HEE_URI . 'assets/images/favicon.svg' ); ?>" type="image/svg+xml">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="hee-skip hee-sr" href="#hee-main"><?php esc_html_e( 'Skip to content', 'hollywood-elite' ); ?></a>

<div class="hee-topbar">
	<div class="hee-shell hee-topbar__inner">
		<span class="hee-topbar__area"><?php echo esc_html( $suffix ? $suffix : 'Los Angeles · Orange County' ); ?></span>
		<span class="hee-topbar__links">
			<?php if ( hee_phone_display() ) : ?>
				<a href="<?php echo esc_url( hee_phone_href() ); ?>"><?php echo esc_html( hee_phone_display() ); ?></a>
			<?php endif; ?>
			<a href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Reservation Form', 'hollywood-elite' ); ?></a>
			<a href="<?php echo esc_url( hee_directory_url() ); ?>"><?php esc_html_e( 'Browse Directory', 'hollywood-elite' ); ?></a>
		</span>
	</div>
</div>

<header class="hee-header" data-hee-header role="banner">
	<div class="hee-shell hee-header__inner">

		<a class="hee-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( $logo_id ) : ?>
				<?php echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'hee-brand__logo', 'alt' => esc_attr( $brand ) ) ); ?>
			<?php else : ?>
				<span class="hee-brand__star" aria-hidden="true">★</span>
				<span class="hee-brand__name"><?php echo esc_html( $brand ); ?></span>
			<?php endif; ?>
		</a>

		<nav class="hee-nav" aria-label="<?php esc_attr_e( 'Primary', 'hollywood-elite' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'hee-nav__list',
					'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
					'depth'          => 2,
					'fallback_cb'    => 'hee_default_nav',
				) );
			} else {
				hee_default_nav();
			}
			?>
		</nav>

		<div class="hee-header__actions">
			<?php if ( hee_phone_display() ) : ?>
				<a class="hee-header__phone" href="<?php echo esc_url( hee_phone_href() ); ?>">
					<?php echo hee_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( hee_phone_display() ); ?></span>
				</a>
			<?php endif; ?>
			<a class="hee-btn hee-btn--gold hee-btn--sm" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
				<?php esc_html_e( 'Reserve', 'hollywood-elite' ); ?>
			</a>
			<button
				type="button"
				class="hee-burger"
				data-hee-burger
				aria-expanded="false"
				aria-controls="hee-drawer"
				aria-label="<?php esc_attr_e( 'Open menu', 'hollywood-elite' ); ?>">
				<span></span><span></span><span></span>
			</button>
		</div>

	</div>
</header>

<div class="hee-drawer" id="hee-drawer" data-hee-drawer aria-hidden="true">
	<nav aria-label="<?php esc_attr_e( 'Mobile', 'hollywood-elite' ); ?>">
		<ul class="hee-drawer__list">
			<?php foreach ( hee_drawer_items() as $i => $item ) : ?>
				<li>
					<a href="<?php echo esc_url( $item['url'] ); ?>" data-num="<?php echo esc_attr( hee_number( $i + 1 ) ); ?>">
						<?php echo esc_html( $item['label'] ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<div class="hee-drawer__foot">
		<?php if ( hee_phone_display() ) : ?>
			<a class="hee-btn hee-btn--gold hee-btn--block" href="<?php echo esc_url( hee_phone_href() ); ?>">
				<?php echo esc_html( hee_phone_display() ); ?>
			</a>
		<?php endif; ?>
		<a class="hee-btn hee-btn--ghost hee-btn--block" href="<?php echo esc_url( hee_page_url( 'booking' ) ); ?>">
			<?php esc_html_e( 'Reservation Form', 'hollywood-elite' ); ?>
		</a>
		<a class="hee-btn hee-btn--ghost hee-btn--block" href="<?php echo esc_url( hee_directory_url() ); ?>">
			<?php esc_html_e( 'Browse Directory', 'hollywood-elite' ); ?>
		</a>
	</div>
</div>

<main id="hee-main" class="hee-main" role="main">
