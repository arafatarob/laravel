<?php
/**
 * Lumina Shop functions and definitions.
 *
 * @package Lumina_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUMINA_VERSION', '1.0.0' );

/**
 * Set to false to let WooCommerce load its own default stylesheets as well.
 */
if ( ! defined( 'LUMINA_DISABLE_WC_STYLES' ) ) {
	define( 'LUMINA_DISABLE_WC_STYLES', true );
}

/**
 * Is WooCommerce active?
 *
 * @return bool
 */
function lumina_is_woocommerce_active() {
	return class_exists( 'WooCommerce' );
}

/**
 * Theme setup.
 */
function lumina_setup() {
	load_theme_textdomain( 'lumina-shop', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// WooCommerce.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 480,
			'single_image_width'    => 800,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 5,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'lumina-shop' ),
			'footer'  => esc_html__( 'Footer Menu', 'lumina-shop' ),
		)
	);

	add_image_size( 'lumina-card', 640, 640, true );
}
add_action( 'after_setup_theme', 'lumina_setup' );

/**
 * Content width.
 */
function lumina_content_width() {
	$GLOBALS['content_width'] = 1240;
}
add_action( 'after_setup_theme', 'lumina_content_width', 0 );

/**
 * Enqueue styles and scripts.
 */
function lumina_scripts() {
	wp_enqueue_style( 'lumina-style', get_stylesheet_uri(), array(), LUMINA_VERSION );

	$deps = lumina_is_woocommerce_active() ? array( 'jquery' ) : array();
	wp_enqueue_script(
		'lumina-main',
		get_template_directory_uri() . '/assets/js/main.js',
		$deps,
		LUMINA_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'lumina_scripts' );

/**
 * Apply saved colour scheme before first paint (prevents a flash).
 */
function lumina_theme_init_script() {
	?>
	<script>
	(function(){try{var d=document.documentElement,t=localStorage.getItem('lumina-theme');if(!t){t=window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}d.setAttribute('data-theme',t);}catch(e){}})();
	</script>
	<?php
}
add_action( 'wp_head', 'lumina_theme_init_script', 0 );

/**
 * Widget areas.
 */
function lumina_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Shop Sidebar', 'lumina-shop' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Shown beside the shop and category pages. Great for price and attribute filters.', 'lumina-shop' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number. */
				'name'          => sprintf( esc_html__( 'Footer Column %d', 'lumina-shop' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => esc_html__( 'Appears in the site footer.', 'lumina-shop' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			)
		);
	}
}
add_action( 'widgets_init', 'lumina_widgets_init' );

/**
 * Light-weight head clean-up.
 */
function lumina_cleanup_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'lumina_cleanup_head' );

/**
 * Inline SVG icon helper. Output is static, trusted markup.
 *
 * @param string $name Icon name.
 * @return string
 */
function lumina_icon( $name ) {
	$icons = array(
		'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
		'cart'    => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h8.1a2 2 0 0 0 2-1.5L21.5 8H6"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'sun'     => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
		'moon'    => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
		'truck'   => '<path d="M1 6h12v10H1zM13 10h5l4 3v3h-9z"/><circle cx="6" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>',
		'shield'  => '<path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'headset' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/>',
		'refresh' => '<path d="M20 11a8 8 0 0 0-14.5-4M4 4v4h4M4 13a8 8 0 0 0 14.5 4M20 20v-4h-4"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return '<svg class="icon icon-' . esc_attr( $name ) . '" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Fallback menu when no primary menu is assigned.
 */
function lumina_menu_fallback() {
	echo '<ul class="menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'lumina-shop' ) . '</a></li>';
	if ( lumina_is_woocommerce_active() ) {
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Shop', 'lumina-shop' ) . '</a></li>';
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">' . esc_html__( 'My Account', 'lumina-shop' ) . '</a></li>';
	}
	echo '</ul>';
}

/* ==========================================================================
   WooCommerce integration
   ========================================================================== */

/**
 * Number of items in the cart.
 *
 * @return int
 */
function lumina_get_cart_count() {
	if ( lumina_is_woocommerce_active() && function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Cart badge markup (safe: only an integer is printed).
 *
 * @return string
 */
function lumina_cart_count_html() {
	$count = lumina_get_cart_count();
	return sprintf( '<span class="lumina-cart-count" data-count="%1$d">%1$d</span>', $count );
}

/**
 * Keep the header badge live via WooCommerce AJAX cart fragments.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function lumina_cart_count_fragment( $fragments ) {
	$fragments['span.lumina-cart-count'] = lumina_cart_count_html();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'lumina_cart_count_fragment' );

/**
 * Remove default WooCommerce wrappers/sidebar: the theme provides its own.
 */
function lumina_woocommerce_hooks() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'init', 'lumina_woocommerce_hooks', 20 );

/**
 * Use only the theme's stylesheet for WooCommerce (lighter and consistent).
 *
 * @param array $styles Default WooCommerce styles.
 * @return array
 */
function lumina_wc_styles( $styles ) {
	return LUMINA_DISABLE_WC_STYLES ? array() : $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'lumina_wc_styles' );

/**
 * Shop columns / products per page.
 */
function lumina_loop_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'lumina_loop_columns', 999 );

function lumina_products_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'lumina_products_per_page', 20 );

/**
 * Related / upsell product layout.
 *
 * @param array $args Query args.
 * @return array
 */
function lumina_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'lumina_related_args' );