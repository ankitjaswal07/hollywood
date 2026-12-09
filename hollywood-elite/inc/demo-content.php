<?php
/**
 * Demo content importer.
 *
 * Tools → Hollywood Elite Demo Import creates the sample regions, cities,
 * profile types, companions, reviews, packages and pages that the theme is
 * designed around. Safe to run more than once: existing items are skipped.
 *
 * @package HollywoodElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the demo import tool page.
 */
function hee_register_demo_tool() {
	add_management_page(
		__( 'Hollywood Elite Demo Import', 'hollywood-elite' ),
		__( 'Hollywood Elite Demo', 'hollywood-elite' ),
		'manage_options',
		'hee-demo-import',
		'hee_render_demo_tool'
	);
}
add_action( 'admin_menu', 'hee_register_demo_tool' );

/**
 * Render the demo import tool page.
 */
function hee_render_demo_tool() {
	$done = isset( $_GET['hee_demo_done'] ) && '1' === $_GET['hee_demo_done']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hollywood Elite — Demo Import', 'hollywood-elite' ); ?></h1>
		<p><?php esc_html_e( 'This creates sample regions, cities, companions, reviews, packages and pages so you can see the theme in action. Existing content is never overwritten.', 'hollywood-elite' ); ?></p>
		<?php if ( $done ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo content imported successfully.', 'hollywood-elite' ); ?></p></div>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'hee_demo_import' ); ?>
			<input type="hidden" name="hee_demo_import" value="1">
			<?php submit_button( __( 'Import Demo Content', 'hollywood-elite' ), 'primary large' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Run the demo import.
 */
function hee_run_demo_import() {
	if ( ! isset( $_POST['hee_demo_import'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'hee_demo_import' ) ) {
		return;
	}

	hee_demo_regions();
	hee_demo_cities();
	hee_demo_types();
	hee_demo_nationalities();
	hee_demo_profiles();
	hee_demo_reviews();
	hee_demo_packages();
	hee_demo_pages();
	hee_demo_menus();

	hee_demo_blog();
	hee_demo_hero();

	flush_rewrite_rules();
	update_option( HEE_DEMO_OPTION, array( 'imported_at' => time() ) );

	wp_safe_redirect( admin_url( 'tools.php?page=hee-demo-import&hee_demo_done=1' ) );
	exit;
}
add_action( 'admin_init', 'hee_run_demo_import' );

/**
 * Sideload a bundled demo image into the media library.
 *
 * @param string $filename File name inside assets/images/demo/.
 * @return int Attachment ID or 0.
 */
function hee_demo_image( $filename ) {
	$path = HEE_DIR . 'assets/images/demo/' . $filename;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$existing = get_posts( array(
		'post_type'   => 'attachment',
		'meta_key'    => 'hee_demo_file',
		'meta_value'  => $filename,
		'numberposts' => 1,
		'fields'      => 'ids',
	) );
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$attachment_id = media_handle_sideload( array(
		'name'     => $filename,
		'tmp_name' => $path,
	), 0 );
	if ( is_wp_error( $attachment_id ) ) {
		return 0;
	}
	update_post_meta( $attachment_id, 'hee_demo_file', $filename );
	return (int) $attachment_id;
}

/**
 * Find or create a term.
 *
 * @param string $taxonomy Taxonomy slug.
 * @param string $name     Term name.
 * @param string $slug     Term slug.
 * @return WP_Term|null
 */
function hee_demo_term( $taxonomy, $name, $slug ) {
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( $term ) {
		return $term;
	}
	$result = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
	if ( is_wp_error( $result ) ) {
		return null;
	}
	return get_term( $result['term_id'], $taxonomy );
}

/**
 * Create demo regions.
 */
function hee_demo_regions() {
	$regions = array(
		array( 'name' => 'Los Angeles County', 'slug' => 'los-angeles-county', 'blurb' => 'From Beverly Hills to the Valley — the heart of the Hollywood Elite network.' ),
		array( 'name' => 'Orange County', 'slug' => 'orange-county', 'blurb' => 'Coastal luxury from Newport Beach to Laguna Beach.' ),
	);
	foreach ( $regions as $region ) {
		$term = hee_demo_term( 'hee_region', $region['name'], $region['slug'] );
		if ( $term ) {
			update_term_meta( $term->term_id, 'hee_blurb', $region['blurb'] );
		}
	}
}

/**
 * Create demo cities.
 */
function hee_demo_cities() {
	$cities = array(
		array( 'name' => 'Beverly Hills', 'slug' => 'beverly-hills', 'region' => 'los-angeles-county', 'image' => 'city-beverly-hills.jpg', 'featured' => 1, 'blurb' => 'Rodeo Drive elegance and the most requested companions in Los Angeles.' ),
		array( 'name' => 'Hollywood', 'slug' => 'hollywood', 'region' => 'los-angeles-county', 'image' => 'city-hollywood.jpg', 'featured' => 1, 'blurb' => 'The original star-studded neighbourhood, minutes from the Hills.' ),
		array( 'name' => 'West Hollywood', 'slug' => 'west-hollywood', 'region' => 'los-angeles-county', 'image' => '', 'featured' => 1, 'blurb' => 'Sunset Strip nights and boutique hotel suites.' ),
		array( 'name' => 'Santa Monica', 'slug' => 'santa-monica', 'region' => 'los-angeles-county', 'image' => 'city-santa-monica.jpg', 'featured' => 1, 'blurb' => 'Oceanfront calm with five-star hotel discretion.' ),
		array( 'name' => 'Downtown Los Angeles', 'slug' => 'downtown-los-angeles', 'region' => 'los-angeles-county', 'image' => 'city-downtown.jpg', 'featured' => 1, 'blurb' => 'Skyline suites and late-night penthouse meetings.' ),
		array( 'name' => 'Malibu', 'slug' => 'malibu', 'region' => 'los-angeles-county', 'image' => '', 'featured' => 1, 'blurb' => 'Private beach houses and sunset escapes.' ),
		array( 'name' => 'Newport Beach', 'slug' => 'newport-beach', 'region' => 'orange-county', 'image' => 'city-newport.jpg', 'featured' => 1, 'blurb' => 'Harbour views and yacht-club elegance in Orange County.' ),
		array( 'name' => 'Irvine', 'slug' => 'irvine', 'region' => 'orange-county', 'image' => '', 'featured' => 1, 'blurb' => 'Quiet luxury in the heart of Orange County.' ),
	);
	foreach ( $cities as $city ) {
		$term = hee_demo_term( 'hee_city', $city['name'], $city['slug'] );
		if ( ! $term ) {
			continue;
		}
		update_term_meta( $term->term_id, 'hee_region_slug', $city['region'] );
		update_term_meta( $term->term_id, 'hee_blurb', $city['blurb'] );
		update_term_meta( $term->term_id, 'hee_featured', $city['featured'] );
		if ( '' !== $city['image'] ) {
			$image_id = hee_demo_image( $city['image'] );
			if ( $image_id ) {
				update_term_meta( $term->term_id, 'hee_image', $image_id );
			}
		}
	}
}

/**
 * Create demo profile types.
 */
function hee_demo_types() {
	$types = array(
		array( 'name' => 'Independent', 'slug' => 'independent', 'featured' => 1, 'blurb' => 'Independent companions, personally vetted and verified.' ),
		array( 'name' => 'VIP', 'slug' => 'vip', 'featured' => 1, 'blurb' => 'Our most exclusive companions for discerning guests.' ),
		array( 'name' => 'Couples', 'slug' => 'couples', 'featured' => 1, 'blurb' => 'Companions who welcome couples and threesomes.' ),
		array( 'name' => 'Dinner Dates', 'slug' => 'dinner-dates', 'featured' => 1, 'blurb' => 'Elegant dinner companions for evenings out.' ),
		array( 'name' => 'Travel', 'slug' => 'travel', 'featured' => 1, 'blurb' => 'Companions available for travel and overnight trips.' ),
		array( 'name' => 'Newcomers', 'slug' => 'newcomers', 'featured' => 1, 'blurb' => 'Fresh faces newly added to the network.' ),
	);
	foreach ( $types as $type ) {
		$term = hee_demo_term( 'hee_type', $type['name'], $type['slug'] );
		if ( $term ) {
			update_term_meta( $term->term_id, 'hee_blurb', $type['blurb'] );
			update_term_meta( $term->term_id, 'hee_featured', $type['featured'] );
		}
	}
}

/**
 * Create demo nationalities.
 */
function hee_demo_nationalities() {
	foreach ( array( 'American', 'British', 'Brazilian', 'Russian', 'French', 'Italian', 'Spanish', 'Japanese', 'Australian', 'Canadian' ) as $name ) {
		hee_demo_term( 'hee_nationality', $name, sanitize_title( $name ) );
	}
}

/**
 * Create demo companion profiles.
 */
function hee_demo_profiles() {
	$profiles = array(
		array(
			'name' => 'Scarlett', 'slug' => 'scarlett', 'image' => 'portrait-01.jpg',
			'headline' => 'Old-Hollywood glamour, modern discretion.',
			'age' => 26, 'height' => 170, 'rate' => 800, 'overnight' => 3500, 'dinner' => 1200,
			'city' => 'beverly-hills', 'region' => 'los-angeles-county', 'type' => 'vip', 'nat' => 'American',
			'premium' => 1, 'verified' => 1, 'available' => 'available', 'order' => 1,
			'services' => 'GFE, Dinner dates, Travel, Overnights',
			'flags' => 'Incalls, Outcalls, Hotels, Private residences',
			'body' => 'Scarlett is the companion guests ask for by name. A former runway model with a film-school education, she is equally at home at a premiere after-party or a quiet evening in a Beverly Hills suite. Conversational, warm and impeccably discreet.',
		),
		array(
			'name' => 'Vivienne', 'slug' => 'vivienne', 'image' => 'portrait-02.jpg',
			'headline' => 'Parisian polish with a West Coast smile.',
			'age' => 24, 'height' => 168, 'rate' => 700, 'overnight' => 3000, 'dinner' => 1000,
			'city' => 'west-hollywood', 'region' => 'los-angeles-county', 'type' => 'independent', 'nat' => 'French',
			'premium' => 1, 'verified' => 1, 'available' => 'available', 'order' => 2,
			'services' => 'GFE, Dinner dates, Couples',
			'flags' => 'Incalls, Outcalls, Hotels',
			'body' => 'Vivienne brings a European sensibility to Los Angeles — effortless style, dry wit and a genuine love of good food and great conversation. Based in West Hollywood, she is a favourite for dinner dates that turn into evenings to remember.',
		),
		array(
			'name' => 'Ruby', 'slug' => 'ruby', 'image' => 'portrait-03.jpg',
			'headline' => 'A redhead with a reputation to keep.',
			'age' => 27, 'height' => 172, 'rate' => 650, 'overnight' => 2800, 'dinner' => 900,
			'city' => 'hollywood', 'region' => 'los-angeles-county', 'type' => 'independent', 'nat' => 'British',
			'premium' => 0, 'verified' => 1, 'available' => 'limited', 'order' => 3,
			'services' => 'GFE, Travel, Overnights',
			'flags' => 'Incalls, Outcalls, Private residences',
			'body' => 'Ruby has been with the network for three years and her diary is famously full. Quick-witted and down-to-earth, she specialises in relaxed evenings that feel like catching up with your favourite person.',
		),
		array(
			'name' => 'Isabella', 'slug' => 'isabella', 'image' => 'portrait-04.jpg',
			'headline' => 'Mediterranean warmth, five-star manners.',
			'age' => 25, 'height' => 166, 'rate' => 750, 'overnight' => 3200, 'dinner' => 1100,
			'city' => 'santa-monica', 'region' => 'los-angeles-county', 'type' => 'dinner-dates', 'nat' => 'Italian',
			'premium' => 1, 'verified' => 1, 'available' => 'available', 'order' => 4,
			'services' => 'Dinner dates, GFE, Travel',
			'flags' => 'Incalls, Outcalls, Hotels',
			'body' => 'Isabella is our go-to for elegant evenings out. Fluent in Italian and English, she knows every fine-dining room from Santa Monica to Beverly Hills and dresses the part beautifully.',
		),
		array(
			'name' => 'Coco', 'slug' => 'coco', 'image' => 'portrait-05.jpg',
			'headline' => 'Downtown energy, penthouse polish.',
			'age' => 23, 'height' => 165, 'rate' => 600, 'overnight' => 2500, 'dinner' => 850,
			'city' => 'downtown-los-angeles', 'region' => 'los-angeles-county', 'type' => 'newcomers', 'nat' => 'Brazilian',
			'premium' => 0, 'verified' => 1, 'available' => 'available', 'order' => 5,
			'services' => 'GFE, Couples, Dinner dates',
			'flags' => 'Incalls, Outcalls, Hotels',
			'body' => 'Coco joined the network this year and has already built a loyal following. Bright, playful and completely unpretentious, she is the perfect choice for a spontaneous night in the city.',
		),
		array(
			'name' => 'Marina', 'slug' => 'marina', 'image' => 'portrait-06.jpg',
			'headline' => 'Harbour views and yacht-club elegance.',
			'age' => 28, 'height' => 174, 'rate' => 900, 'overnight' => 4000, 'dinner' => 1400,
			'city' => 'newport-beach', 'region' => 'orange-county', 'type' => 'vip', 'nat' => 'Russian',
			'premium' => 1, 'verified' => 1, 'available' => 'available', 'order' => 6,
			'services' => 'GFE, Travel, Overnights, Dinner dates',
			'flags' => 'Incalls, Outcalls, Hotels, Private residences',
			'body' => 'Marina is Newport Beach royalty — poised, multilingual and utterly professional. She is the companion of choice for yachting weekends, charity galas and quiet evenings at home.',
		),
		array(
			'name' => 'Daisy', 'slug' => 'daisy', 'image' => 'portrait-07.jpg',
			'headline' => 'Sunshine and sincerity, Malibu style.',
			'age' => 22, 'height' => 167, 'rate' => 550, 'overnight' => 2200, 'dinner' => 800,
			'city' => 'malibu', 'region' => 'los-angeles-county', 'type' => 'travel', 'nat' => 'Australian',
			'premium' => 0, 'verified' => 1, 'available' => 'available', 'order' => 7,
			'services' => 'GFE, Travel, Dinner dates',
			'flags' => 'Incalls, Outcalls, Private residences',
			'body' => 'Daisy is Malibu through and through — barefoot luxury, ocean air and an easy laugh. She loves travel dates and beach-house evenings that stretch into the night.',
		),
		array(
			'name' => 'Elena', 'slug' => 'elena', 'image' => 'portrait-08.jpg',
			'headline' => 'Quiet confidence, impeccable taste.',
			'age' => 29, 'height' => 171, 'rate' => 850, 'overnight' => 3600, 'dinner' => 1250,
			'city' => 'irvine', 'region' => 'orange-county', 'type' => 'independent', 'nat' => 'Spanish',
			'premium' => 1, 'verified' => 1, 'available' => 'limited', 'order' => 8,
			'services' => 'GFE, Dinner dates, Overnights',
			'flags' => 'Incalls, Outcalls, Hotels',
			'body' => 'Elena is the network\'s quiet secret in Orange County. A former art dealer, she is fascinating company — thoughtful, elegant and always a step ahead of the evening.',
		),
	);

	foreach ( $profiles as $profile ) {
		if ( get_page_by_path( $profile['slug'], OBJECT, 'hee_profile' ) ) {
			continue;
		}

		$image_id = hee_demo_image( $profile['image'] );
		$gallery_ids = array();
		foreach ( array( 'gallery-01.jpg', 'gallery-02.jpg', 'gallery-03.jpg' ) as $gallery_file ) {
			$gallery_id = hee_demo_image( $gallery_file );
			if ( $gallery_id ) {
				$gallery_ids[] = $gallery_id;
			}
		}

		$post_id = wp_insert_post( array(
			'post_type'    => 'hee_profile',
			'post_status'  => 'publish',
			'post_name'    => $profile['slug'],
			'post_title'   => $profile['name'],
			'post_content' => $profile['body'],
			'post_excerpt' => $profile['headline'],
		), true );
		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		if ( $image_id ) {
			set_post_thumbnail( $post_id, $image_id );
		}

		$meta = array(
			'headline'       => $profile['headline'],
			'age'            => $profile['age'],
			'height_cm'      => $profile['height'],
			'rate'           => $profile['rate'],
			'rate_overnight' => $profile['overnight'],
			'rate_dinner'    => $profile['dinner'],
			'currency'       => 'USD',
			'premium'        => $profile['premium'],
			'verified'       => $profile['verified'],
			'available'      => $profile['available'],
			'featured_order' => $profile['order'],
			'services'       => $profile['services'],
			'flags'          => $profile['flags'],
			'gallery'        => $gallery_ids,
		);
		foreach ( $meta as $key => $value ) {
			update_post_meta( $post_id, 'hee_' . $key, $value );
		}

		foreach ( array(
			'hee_city'        => $profile['city'],
			'hee_region'      => $profile['region'],
			'hee_type'        => $profile['type'],
			'hee_nationality' => sanitize_title( $profile['nat'] ),
		) as $taxonomy => $slug ) {
			$term = get_term_by( 'slug', $slug, $taxonomy );
			if ( $term ) {
				wp_set_object_terms( $post_id, $term->term_id, $taxonomy, false );
			}
		}
	}
}

/**
 * Create demo reviews.
 */
function hee_demo_reviews() {
	$reviews = array(
		array( 'title' => 'Flawless from first call to final goodbye', 'rating' => 5, 'guest' => 'J.M.', 'body' => 'Booked through the concierge on a Friday evening and everything was handled with total professionalism. The companion was exactly as described — elegant, punctual and a joy to spend time with. The best-run network in Los Angeles, without question.' ),
		array( 'title' => 'Discretion you can trust', 'rating' => 5, 'guest' => 'R.K.', 'body' => 'I travel to LA for business and discretion matters more than anything. Hollywood Elite understood that immediately. Verification was quick, communication was instant, and the evening itself was perfect. I will not book with anyone else.' ),
		array( 'title' => 'Worth every penny', 'rating' => 5, 'guest' => 'A.D.', 'body' => 'The premium collection is on another level. Beautiful companions, transparent rates and a concierge who actually answers the phone at 2am. My dinner date in Beverly Hills was the highlight of my trip.' ),
	);
	foreach ( $reviews as $review ) {
		if ( get_page_by_path( sanitize_title( $review['title'] ), OBJECT, 'hee_review' ) ) {
			continue;
		}
		$post_id = wp_insert_post( array(
			'post_type'    => 'hee_review',
			'post_status'  => 'publish',
			'post_title'   => $review['title'],
			'post_content' => $review['body'],
		), true );
		if ( is_wp_error( $post_id ) ) {
			continue;
		}
		update_post_meta( $post_id, 'hee_rating', $review['rating'] );
		update_post_meta( $post_id, 'hee_guest', $review['guest'] );
	}
}

/**
 * Create demo packages.
 */
function hee_demo_packages() {
	$packages = array(
		array( 'name' => 'The Premiere', 'slug' => 'the-premiere', 'price' => 1500, 'duration' => '3 hours', 'body' => 'Our signature introduction. Three unhurried hours with a premium companion — dinner, drinks or simply great company in your suite.' ),
		array( 'name' => 'The After-Party', 'slug' => 'the-after-party', 'price' => 2800, 'duration' => '5 hours', 'body' => 'For evenings that refuse to end. Five hours with a VIP companion, perfect after a premiere, a gala or a long night in the city.' ),
		array( 'name' => 'The Weekend', 'slug' => 'the-weekend', 'price' => 6500, 'duration' => 'Overnight', 'body' => 'A full overnight escape. Dinner, an evening out and breakfast in bed — arranged entirely by our concierge, down to the last detail.' ),
	);
	foreach ( $packages as $package ) {
		if ( get_page_by_path( $package['slug'], OBJECT, 'hee_package' ) ) {
			continue;
		}
		$post_id = wp_insert_post( array(
			'post_type'    => 'hee_package',
			'post_status'  => 'publish',
			'post_name'    => $package['slug'],
			'post_title'   => $package['name'],
			'post_content' => $package['body'],
		), true );
		if ( is_wp_error( $post_id ) ) {
			continue;
		}
		update_post_meta( $post_id, 'hee_price', $package['price'] );
		update_post_meta( $post_id, 'hee_duration', $package['duration'] );
	}
}

/**
 * Find or create a page.
 *
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Page content.
 * @param string $template Page template.
 * @return int Page ID or 0.
 */
function hee_demo_page( $slug, $title, $content, $template = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return $page->ID;
	}
	$post_id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
	), true );
	if ( is_wp_error( $post_id ) ) {
		return 0;
	}
	if ( '' !== $template ) {
		update_post_meta( $post_id, '_wp_page_template', $template );
	}
	return (int) $post_id;
}

/**
 * Create demo pages.
 */
function hee_demo_pages() {
	hee_demo_page( 'booking', 'Booking', '<p>Request a private introduction through our concierge desk. Tell us who you would like to meet, when, and where — we handle the rest, discreetly and around the clock.</p>', 'page-templates/booking.php' );
	hee_demo_page( 'cities', 'Destinations', '<p>Browse companions by destination across Los Angeles County and Orange County.</p>', 'page-templates/cities.php' );
	hee_demo_page( 'packages', 'Packages', '<p>Curated packages for evenings that deserve something special.</p>', 'page-templates/packages.php' );
	hee_demo_page( 'register', 'Register', '<p>Companions: apply to join the Hollywood Elite network. All applications are reviewed personally and kept strictly confidential.</p>', 'page-templates/register.php' );
	hee_demo_page( 'about', 'About Us', '<p>Hollywood Elite Escorts is a discreet referral network of independent companions serving Los Angeles and Orange County since 2012. Every profile is personally verified, every booking is handled by a real concierge, and every guest is treated like a guest of honour.</p><p>We believe the finest evenings are built on trust, discretion and genuine company — and we have built our reputation on exactly that.</p>' );
	hee_demo_page( 'contact', 'Contact', '<p>Reach the concierge desk any time, day or night.</p>' );
	hee_demo_page( 'directory', 'The Full Directory', '<p>Every companion in the Hollywood Elite network is personally met, verified and photographed by our team. Use the filters to narrow the edit by neighbourhood, profile type, availability and rate.</p>', 'page-templates/directory.php' );
	hee_demo_page( 'reviews', 'Guest Reviews', '<p>Kind words from guests who have trusted us with their evenings.</p>', 'page-templates/reviews.php' );
	hee_demo_page( 'journal', 'Journal', '<p>Concierge notes, city guides and the occasional well-kept secret — published once a month.</p>' );

	// Static front page.
	$front = hee_demo_page( 'home', 'Home', '' );
	if ( $front ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front );
	}
	// Blog page.
	$journal = get_page_by_path( 'journal' );
	if ( $journal ) {
		update_option( 'page_for_posts', $journal->ID );
	}
}

/**
 * Create demo menus.
 */
function hee_demo_menus() {
	$menu = wp_get_nav_menu_object( 'Primary' );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( 'Primary' );
	} else {
		$menu_id = $menu->term_id;
	}

	$items = array(
		array( 'title' => 'Directory', 'url' => hee_directory_url() ),
		array( 'title' => 'Destinations', 'url' => hee_page_url( 'cities' ) ),
		array( 'title' => 'Packages', 'url' => hee_page_url( 'packages' ) ),
		array( 'title' => 'Reviews', 'url' => hee_page_url( 'reviews' ) ),
		array( 'title' => 'Journal', 'url' => home_url( '/journal/' ) ),
		array( 'title' => 'Register', 'url' => hee_page_url( 'register' ) ),
		array( 'title' => 'Contact', 'url' => hee_page_url( 'contact' ) ),
	);

	$existing = array();
	if ( $menu_id ) {
		foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
			$existing[ $item->title ] = $item->ID;
		}
	}

	foreach ( $items as $item ) {
		if ( isset( $existing[ $item['title'] ] ) ) {
			continue;
		}
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'  => $item['title'],
			'menu-item-url'    => $item['url'],
			'menu-item-status' => 'publish',
			'menu-item-type'   => 'custom',
		) );
	}

	$locations = get_nav_menu_locations();
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Set the demo hero image and homepage section counts.
 */
function hee_demo_hero() {
	$hero_id = hee_demo_image( 'hero.jpg' );
	if ( $hero_id ) {
		set_theme_mod( 'hee_hero_image', $hero_id );
	}
	set_theme_mod( 'hee_featured_count', 6 );
	set_theme_mod( 'hee_premium_count', 6 );
	set_theme_mod( 'hee_cities_count', 8 );
	set_theme_mod( 'hee_reviews_count', 3 );
}

/**
 * Create demo journal articles with categories and images.
 */
function hee_demo_blog() {
	$categories = array(
		'city-guides'   => __( 'City Guides', 'hollywood-elite' ),
		'concierge'     => __( 'Concierge Notes', 'hollywood-elite' ),
		'etiquette'     => __( 'Etiquette', 'hollywood-elite' ),
	);
	$cat_ids = array();
	foreach ( $categories as $slug => $name ) {
		$term = get_category_by_slug( $slug );
		if ( ! $term ) {
			$created = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			$cat_ids[ $slug ] = is_wp_error( $created ) ? 0 : (int) $created['term_id'];
		} else {
			$cat_ids[ $slug ] = (int) $term->term_id;
		}
	}

	$posts = array(
		array(
			'title'   => 'A Concierge’s Guide to a Perfect Beverly Hills Evening',
			'slug'    => 'beverly-hills-evening-guide',
			'image'   => 'city-beverly-hills.jpg',
			'cat'     => 'city-guides',
			'excerpt' => 'Where to dine, where to drink and how to end the night on Rodeo Drive — planned by the people who do it every week.',
			'body'    => "Beverly Hills rewards guests who plan ahead — but only slightly. The best evenings here are never over-scheduled; they simply start in the right room, with the right company.\n\nBegin with a late reservation at a terrace table, somewhere the service is quiet and the lighting is kind. Order something you can share. The point of the first hour is conversation, not cuisine.\n\nAfter dinner, the city offers two directions: a jazz room with velvet booths, or a hotel bar where the bartender remembers your name. Choose based on the mood you want to end the night in.\n\nOur concierge keeps standing arrangements at both. Tell us the evening you have in mind and we will build the rest around it.",
		),
		array(
			'title'   => 'How Discreet Bookings Actually Work',
			'slug'    => 'how-discreet-bookings-work',
			'image'   => 'city-downtown.jpg',
			'cat'     => 'concierge',
			'excerpt' => 'Neutral billing, private communication and a team that never asks more than it needs to. A look inside the concierge desk.',
			'body'    => "Discretion is not a feature you bolt on at checkout. It is a series of small decisions made on your behalf, long before you arrive.\n\nIt begins with communication. Our concierge team uses a single private channel, never shares guest details between clients, and keeps no marketing lists. When an evening is arranged, the details live in one place and nowhere else.\n\nBilling is equally considered. Charges appear under a neutral trading name, and receipts are available on request in whatever format your accountant prefers.\n\nFinally, there is the part guests rarely see: the brief. Companions are told exactly what you have asked for and nothing more. Everything else is left to the evening.",
		),
		array(
			'title'   => 'The Art of the Dinner Date',
			'slug'    => 'art-of-the-dinner-date',
			'image'   => 'city-santa-monica.jpg',
			'cat'     => 'etiquette',
			'excerpt' => 'Chemistry on a first meeting is built in the small things: timing, attention and knowing when to let the evening breathe.',
			'body'    => "A great dinner date is not about the restaurant. It is about the rhythm — the way a conversation finds its footing somewhere between the first glass and the main course.\n\nThe companions who excel at dinner dates share one quality: genuine curiosity. They ask questions they actually want answered, and they remember the answers.\n\nFor guests, the advice is simple. Arrive on time. Put the phone away. Let the evening unfold without a timetable.\n\nIf the connection is right, it will be obvious by dessert. If it is not, our concierge will always help you find someone better suited — without embarrassment, and without a second thought.",
		),
	);

	foreach ( $posts as $post ) {
		if ( get_page_by_path( $post['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$post_id = wp_insert_post( array(
			'post_type'    => 'post',
			'post_status'  => 'publish',
			'post_name'    => $post['slug'],
			'post_title'   => $post['title'],
			'post_excerpt' => $post['excerpt'],
			'post_content' => $post['body'],
		), true );
		if ( is_wp_error( $post_id ) ) {
			continue;
		}
		if ( ! empty( $cat_ids[ $post['cat'] ] ) ) {
			wp_set_post_categories( $post_id, array( $cat_ids[ $post['cat'] ] ) );
		}
		$image_id = hee_demo_image( $post['image'] );
		if ( $image_id ) {
			set_post_thumbnail( $post_id, $image_id );
		}
	}
}
