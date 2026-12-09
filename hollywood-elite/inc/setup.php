<?php
/**
 * Theme setup: supports, menus, image sizes, Customizer and editor styles.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports, menus and image sizes.
 */
function hee_setup() {
	load_theme_textdomain( 'hollywood-elite', HEE_DIR . 'languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'hollywood-elite' ),
		'footer'  => __( 'Footer Menu', 'hollywood-elite' ),
	) );

	// Portrait-first image sizes for the directory.
	add_image_size( 'hee-card', 720, 960, true );    // Profile cards (3:4).
	add_image_size( 'hee-thumb', 360, 480, true );   // Thumbnails (3:4).
	add_image_size( 'hee-gallery', 900, 1200, true ); // Profile gallery (3:4).
	add_image_size( 'hee-city', 900, 640, true );     // City cards (3:2-ish).
	add_image_size( 'hee-wide', 1600, 900, true );    // Heroes and bands.
}
add_action( 'after_setup_theme', 'hee_setup' );

/**
 * Set the default content width.
 */
function hee_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'hee_content_width', 1200 );
}
add_action( 'after_setup_theme', 'hee_content_width', 0 );

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function hee_customize_register( $wp_customize ) {

	$wp_customize->add_section( 'hee_brand', array(
		'title'    => __( 'Hollywood Elite — Brand & Contact', 'hollywood-elite' ),
		'priority' => 30,
	) );

	$fields = array(
		'brand_name' => array(
			'label'   => __( 'Brand name', 'hollywood-elite' ),
			'default' => 'Hollywood Elite Escorts',
			'type'    => 'text',
		),
		'brand_suffix' => array(
			'label'   => __( 'Brand suffix / tagline', 'hollywood-elite' ),
			'default' => 'Los Angeles · Orange County',
			'type'    => 'text',
		),
		'phone' => array(
			'label'   => __( 'Concierge phone (display)', 'hollywood-elite' ),
			'default' => '+1 (310) 555-0147',
			'type'    => 'text',
		),
		'email' => array(
			'label'   => __( 'Concierge email', 'hollywood-elite' ),
			'default' => 'concierge@hollywoodseliteescorts.com',
			'type'    => 'email',
		),
		'address' => array(
			'label'   => __( 'Address / service area', 'hollywood-elite' ),
			'default' => 'Beverly Hills, Los Angeles, CA',
			'type'    => 'text',
		),
		'hours' => array(
			'label'   => __( 'Hours', 'hollywood-elite' ),
			'default' => '24 hours · 7 days a week',
			'type'    => 'text',
		),
		'footer_blurb' => array(
			'label'   => __( 'Footer blurb', 'hollywood-elite' ),
			'default' => 'A discreet referral network of independent companions across Los Angeles and Orange County, available around the clock.',
			'type'    => 'textarea',
		),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting( 'hee_' . $key, array(
			'default'           => $field['default'],
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( 'hee_' . $key, array(
			'label'   => $field['label'],
			'section' => 'hee_brand',
			'type'    => $field['type'],
		) );
	}

	/* ---- Hero ---- */
	$wp_customize->add_section( 'hee_hero', array(
		'title'    => __( 'Hollywood Elite — Hero', 'hollywood-elite' ),
		'priority' => 31,
	) );

	$hero_fields = array(
		'hero_kicker' => array(
			'label'   => __( 'Hero kicker', 'hollywood-elite' ),
			'default' => 'Los Angeles · Orange County · Est. 2012',
			'type'    => 'text',
		),
		'hero_title' => array(
			'label'   => __( 'Hero title', 'hollywood-elite' ),
			'default' => 'Hollywood’s Finest, At Your Service',
			'type'    => 'text',
		),
		'hero_subtitle' => array(
			'label'   => __( 'Hero subtitle', 'hollywood-elite' ),
			'default' => 'An 18+ referral network of independent companions across Los Angeles and Orange County. Browse verified profiles and request a private introduction through our concierge desk.',
			'type'    => 'textarea',
		),
		'hero_primary_label' => array(
			'label'   => __( 'Hero primary button', 'hollywood-elite' ),
			'default' => 'Explore Profiles',
			'type'    => 'text',
		),
		'hero_secondary_label' => array(
			'label'   => __( 'Hero secondary button', 'hollywood-elite' ),
			'default' => 'Book Now',
			'type'    => 'text',
		),
	);

	foreach ( $hero_fields as $key => $field ) {
		$wp_customize->add_setting( 'hee_' . $key, array(
			'default'           => $field['default'],
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( 'hee_' . $key, array(
			'label'   => $field['label'],
			'section' => 'hee_hero',
			'type'    => $field['type'],
		) );
	}

	$wp_customize->add_setting( 'hee_hero_image', array(
		'default'           => '',
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hee_hero_image', array(
		'label'   => __( 'Hero background image', 'hollywood-elite' ),
		'section' => 'hee_hero',
	) ) );

	/* ---- Homepage sections ---- */
	$wp_customize->add_section( 'hee_sections', array(
		'title'    => __( 'Hollywood Elite — Homepage Sections', 'hollywood-elite' ),
		'priority' => 32,
	) );

	$sections = array(
		'featured' => __( 'Featured Companions', 'hollywood-elite' ),
		'premium'  => __( 'Premium Collection', 'hollywood-elite' ),
		'types'    => __( 'Browse by Type', 'hollywood-elite' ),
		'cities'   => __( 'Destinations', 'hollywood-elite' ),
		'reviews'  => __( 'Guest Reviews', 'hollywood-elite' ),
		'journal'  => __( 'Journal / Blog', 'hollywood-elite' ),
	);

	foreach ( $sections as $key => $label ) {
		$wp_customize->add_setting( 'hee_' . $key . '_enabled', array(
			'default'           => 1,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( 'hee_' . $key . '_enabled', array(
			'label'   => $label,
			'section' => 'hee_sections',
			'type'    => 'checkbox',
		) );
	}

	$counts = array(
		'featured_count' => 6,
		'premium_count'  => 6,
		'types_count'    => 8,
		'cities_count'   => 8,
		'reviews_count'  => 3,
	);
	foreach ( $counts as $key => $default ) {
		$wp_customize->add_setting( 'hee_' . $key, array(
			'default'           => $default,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( 'hee_' . $key, array(
			'label'   => sprintf( __( 'Items in "%s"', 'hollywood-elite' ), $key ),
			'section' => 'hee_sections',
			'type'    => 'number',
			'input_attrs' => array( 'min' => 1, 'max' => 24 ),
		) );
	}

	/* ---- Age gate ---- */
	$wp_customize->add_section( 'hee_age_gate', array(
		'title'    => __( 'Hollywood Elite — Age Gate', 'hollywood-elite' ),
		'priority' => 33,
	) );

	$wp_customize->add_setting( 'hee_age_gate_enabled', array(
		'default'           => 1,
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'hee_age_gate_enabled', array(
		'label'   => __( 'Enable 18+ age gate', 'hollywood-elite' ),
		'section' => 'hee_age_gate',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'hee_age_gate_text', array(
		'default'           => 'This website contains content intended for adults aged 18 and over. By entering you confirm that you are of legal age in your jurisdiction.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'hee_age_gate_text', array(
		'label'   => __( 'Age gate text', 'hollywood-elite' ),
		'section' => 'hee_age_gate',
		'type'    => 'textarea',
	) );
}
add_action( 'customize_register', 'hee_customize_register' );

/**
 * Default navigation when no menu is assigned.
 */
function hee_default_nav() {
	$items = array(
		array( 'label' => __( 'Directory', 'hollywood-elite' ), 'url' => hee_directory_url() ),
		array( 'label' => __( 'Destinations', 'hollywood-elite' ), 'url' => hee_page_url( 'cities' ) ),
		array( 'label' => __( 'Packages', 'hollywood-elite' ), 'url' => hee_page_url( 'packages' ) ),
		array( 'label' => __( 'Reviews', 'hollywood-elite' ), 'url' => hee_page_url( 'reviews' ) ),
		array( 'label' => __( 'Journal', 'hollywood-elite' ), 'url' => home_url( '/journal/' ) ),
		array( 'label' => __( 'Register', 'hollywood-elite' ), 'url' => hee_page_url( 'register' ) ),
		array( 'label' => __( 'Contact', 'hollywood-elite' ), 'url' => hee_page_url( 'contact' ) ),
	);
	echo '<ul class="hee-nav__list">';
	foreach ( $items as $item ) {
		echo '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Items for the mobile drawer (menu + fallbacks).
 *
 * @return array<int,array{label:string,url:string}>
 */
function hee_drawer_items() {
	$items = array();
	if ( has_nav_menu( 'primary' ) ) {
		$locations = get_nav_menu_locations();
		$menu      = wp_get_nav_menu_object( $locations['primary'] );
		if ( $menu ) {
			foreach ( wp_get_nav_menu_items( $menu ) as $menu_item ) {
				if ( (int) $menu_item->menu_item_parent === 0 ) {
					$items[] = array(
						'label' => $menu_item->title,
						'url'   => $menu_item->url,
					);
				}
			}
		}
	}
	if ( empty( $items ) ) {
		$items = array(
			array( 'label' => __( 'Directory', 'hollywood-elite' ), 'url' => hee_directory_url() ),
			array( 'label' => __( 'Destinations', 'hollywood-elite' ), 'url' => hee_page_url( 'cities' ) ),
			array( 'label' => __( 'Packages', 'hollywood-elite' ), 'url' => hee_page_url( 'packages' ) ),
			array( 'label' => __( 'Reviews', 'hollywood-elite' ), 'url' => hee_page_url( 'reviews' ) ),
			array( 'label' => __( 'Register', 'hollywood-elite' ), 'url' => hee_page_url( 'register' ) ),
			array( 'label' => __( 'Contact', 'hollywood-elite' ), 'url' => hee_page_url( 'contact' ) ),
		);
	}
	return $items;
}
