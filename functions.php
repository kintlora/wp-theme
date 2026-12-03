<?php
/**
 * Kintlora Theme functions and definitions.
 *
 * @package Kintlora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KINTLORA_THEME_VERSION', '1.0.0' );

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'kintlora', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Full WooCommerce support.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 800,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 1,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'  => __( 'Primary Navigation', 'kintlora' ),
			'footer-1' => __( 'Footer Column 1', 'kintlora' ),
			'footer-2' => __( 'Footer Column 2', 'kintlora' ),
			'footer-3' => __( 'Footer Column 3', 'kintlora' ),
		)
	);
} );

add_action( 'widgets_init', function () {
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf( __( 'Footer Column %d', 'kintlora' ), $i ),
				'id'            => 'footer-' . $i,
				'before_widget' => '<div class="kl-footer__widget">',
				'after_widget'  => '</div>',
				'before_title'  => '<div class="kl-footer__col-title">',
				'after_title'   => '</div>',
			)
		);
	}
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( apply_filters( 'kintlora_load_google_fonts', true ) ) {
		wp_enqueue_style(
			'kintlora-google-fonts',
			'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
			array(),
			null
		);
	}

	$deps = apply_filters( 'kintlora_load_google_fonts', true ) ? array( 'kintlora-google-fonts' ) : array();
	wp_enqueue_style(
		'kintlora-theme',
		get_stylesheet_uri(),
		$deps,
		KINTLORA_THEME_VERSION
	);

	wp_enqueue_script(
		'kintlora-theme-js',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		KINTLORA_THEME_VERSION,
		true
	);
} );

/**
 * WordPress Customizer settings for store owners.
 */
add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section(
		'kintlora_storefront',
		array(
			'title'       => __( 'Kintlora Storefront', 'kintlora' ),
			'description' => __( 'Configure optional announcement strip, header CTA, storefront hero copy, and footer tagline.', 'kintlora' ),
			'priority'    => 35,
		)
	);

	$fields = array(
		'kintlora_announcement_text'  => array(
			'label'   => __( 'Top Announcement Strip Text (optional)', 'kintlora' ),
			'default' => '',
			'type'    => 'text',
		),
		'kintlora_header_cta_label'   => array(
			'label'   => __( 'Header CTA Button Label (optional)', 'kintlora' ),
			'default' => '',
			'type'    => 'text',
		),
		'kintlora_header_cta_url'     => array(
			'label'   => __( 'Header CTA Button URL', 'kintlora' ),
			'default' => '',
			'type'    => 'url',
		),
		'kintlora_hero_kicker'        => array(
			'label'   => __( 'Homepage Hero Kicker', 'kintlora' ),
			'default' => __( 'Everyday Essentials · Direct to You', 'kintlora' ),
			'type'    => 'text',
		),
		'kintlora_hero_title'         => array(
			'label'   => __( 'Homepage Hero Headline', 'kintlora' ),
			'default' => '',
			'type'    => 'text',
		),
		'kintlora_hero_lead'          => array(
			'label'   => __( 'Homepage Hero Subheading', 'kintlora' ),
			'default' => '',
			'type'    => 'textarea',
		),
		'kintlora_shop_kicker'        => array(
			'label'   => __( 'Shop Archive Kicker', 'kintlora' ),
			'default' => __( 'Store Catalog', 'kintlora' ),
			'type'    => 'text',
		),
		'kintlora_shop_subtitle'      => array(
			'label'   => __( 'Shop Archive Subtitle', 'kintlora' ),
			'default' => '',
			'type'    => 'textarea',
		),
		'kintlora_footer_tagline'     => array(
			'label'   => __( 'Footer Brand Tagline', 'kintlora' ),
			'default' => '',
			'type'    => 'textarea',
		),
	);

	foreach ( $fields as $key => $cfg ) {
		$sanitize = 'url' === $cfg['type'] ? 'esc_url_raw' : 'sanitize_text_field';
		if ( 'textarea' === $cfg['type'] ) {
			$sanitize = 'sanitize_textarea_field';
		}
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $cfg['label'],
				'section' => 'kintlora_storefront',
				'type'    => $cfg['type'],
			)
		);
	}
} );

// Keep the header cart badge synchronized on WooCommerce AJAX add-to-cart.
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	ob_start();
	?>
	<span class="kl-cart-pill__count" id="kl-header-cart-count"><?php echo esc_html( (string) $count ); ?></span>
	<?php
	$fragments['#kl-header-cart-count'] = ob_get_clean();
	return $fragments;
} );

// 3 products per row on Shop & Category archives, and suppress duplicate default archive H1 (rendered in .kl-page-hero).
add_filter( 'loop_shop_columns', function () {
	return 3;
} );
add_filter( 'woocommerce_show_page_title', '__return_false' );

/**
 * Helper: Resolve EU Withdrawal page URL if Kintlora for WooCommerce has configured one.
 */
function kintlora_theme_eu_url() {
	$eu_page_id = absint( get_option( 'kintlora_eu_page_id', 0 ) );
	if ( $eu_page_id > 0 && 'publish' === get_post_status( $eu_page_id ) ) {
		$url = get_permalink( $eu_page_id );
		if ( $url ) {
			return (string) $url;
		}
	}
	$fallback = get_page_by_path( 'withdraw-from-contract' );
	if ( $fallback instanceof WP_Post && 'publish' === $fallback->post_status ) {
		return (string) get_permalink( $fallback->ID );
	}
	return '';
}

/**
 * Helper: Resolve Returns portal page URL if a /returns/ page exists.
 */
function kintlora_theme_returns_url() {
	$page = get_page_by_path( 'returns' );
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return (string) get_permalink( $page->ID );
	}
	return '';
}

/**
 * Helper: Render brand identity (filterable, custom logo, or crisp typographic site title).
 */
function kintlora_theme_render_brand() {
	$custom_html = apply_filters( 'kintlora_brand_html', '' );
	if ( is_string( $custom_html ) && '' !== $custom_html ) {
		echo wp_kses(
			$custom_html,
			array(
				'img'  => array(
					'class'  => true,
					'src'    => true,
					'alt'    => true,
					'width'  => true,
					'height' => true,
				),
				'span' => array( 'class' => true ),
			)
		);
		return;
	}

	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		$logo    = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( ! empty( $logo[0] ) ) {
			printf(
				'<img class="kl-brand__custom-logo" src="%s" alt="%s">',
				esc_url( $logo[0] ),
				esc_attr( get_bloginfo( 'name' ) )
			);
			return;
		}
	}

	printf( '<span class="kl-brand__wordmark">%s</span>', esc_html( get_bloginfo( 'name' ) ) );
}

/**
 * Helper: Fallback primary nav items when no WordPress menu is assigned to 'primary'.
 */
function kintlora_theme_fallback_nav_items() {
	$items = array(
		array(
			'label'  => __( 'Home', 'kintlora' ),
			'url'    => home_url( '/' ),
			'active' => is_front_page(),
		),
	);

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			$items[] = array(
				'label'  => __( 'Shop', 'kintlora' ),
				'url'    => $shop_url,
				'active' => function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_category() || is_product() ),
			);
		}
	}

	$returns_url = kintlora_theme_returns_url();
	if ( $returns_url ) {
		$items[] = array(
			'label'  => __( 'Returns', 'kintlora' ),
			'url'    => $returns_url,
			'active' => is_page( 'returns' ),
		);
	}

	$eu_url = kintlora_theme_eu_url();
	if ( $eu_url ) {
		$items[] = array(
			'label'  => __( 'EU Withdrawal', 'kintlora' ),
			'url'    => $eu_url,
			'active' => is_page( 'withdraw-from-contract' ),
		);
	}

	return apply_filters( 'kintlora_fallback_nav_items', $items );
}

/**
 * Helper: Contextual editorial kicker & subtitle for inner pages (filterable).
 */
function kintlora_theme_page_meta() {
	$meta = array(
		'kicker'   => get_bloginfo( 'name' ),
		'subtitle' => '',
	);

	if ( is_page( 'returns' ) ) {
		$meta = array(
			'kicker'   => __( 'Self-Service Returns & Tracking', 'kintlora' ),
			'subtitle' => __( 'Track shipment status, request full or partial returns, and view available refund or store credit options.', 'kintlora' ),
		);
	} elseif ( is_page( 'withdraw-from-contract' ) ) {
		$meta = array(
			'kicker'   => __( 'EU Directive (EU) 2023/2673 · Art. 11a', 'kintlora' ),
			'subtitle' => __( 'Two-step electronic withdrawal with no account login required and instant durable-medium confirmation.', 'kintlora' ),
		);
	} elseif ( function_exists( 'is_cart' ) && is_cart() ) {
		$meta = array(
			'kicker'   => __( 'Shopping Bag', 'kintlora' ),
			'subtitle' => __( 'Review your items and proceed to checkout.', 'kintlora' ),
		);
	} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
		$meta = array(
			'kicker'   => __( 'Checkout', 'kintlora' ),
			'subtitle' => __( 'Complete your order securely.', 'kintlora' ),
		);
	} elseif ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$meta = array(
			'kicker'   => __( 'Customer Account', 'kintlora' ),
			'subtitle' => __( 'Manage your orders, addresses, and account details.', 'kintlora' ),
		);
	}

	return apply_filters( 'kintlora_page_header_meta', $meta );
}

/**
 * Helper: Shop archive hero kicker & subtitle (filterable).
 */
function kintlora_theme_shop_hero_meta() {
	$kicker   = trim( (string) get_theme_mod( 'kintlora_shop_kicker', __( 'Store Catalog', 'kintlora' ) ) );
	$subtitle = trim( (string) get_theme_mod( 'kintlora_shop_subtitle', '' ) );

	if ( '' === $subtitle && is_product_category() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term && ! empty( $term->description ) ) {
			$subtitle = wp_strip_all_tags( $term->description );
		}
	}

	return apply_filters(
		'kintlora_shop_hero_meta',
		array(
			'kicker'   => '' !== $kicker ? $kicker : __( 'Store Catalog', 'kintlora' ),
			'subtitle' => $subtitle,
		)
	);
}
