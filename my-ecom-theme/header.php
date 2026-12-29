<?php
/**
 * Header template.
 *
 * @package Lumina_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lumina_woo = lumina_is_woocommerce_active();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'lumina-shop' ); ?></a>

<div id="page" class="site">
	<header id="site-header" class="site-header">
		<div class="container header-inner">

			<button type="button" class="icon-btn menu-toggle" aria-controls="primary-nav" aria-expanded="false">
				<?php echo lumina_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Toggle menu', 'lumina-shop' ); ?></span>
			</button>

			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				<?php endif; ?>
			</div>

			<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'lumina-shop' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'menu',
						'fallback_cb'    => 'lumina_menu_fallback',
						'depth'          => 2,
					)
				);
				?>
			</nav>

			<form role="search" method="get" class="header-search" id="header-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="header-search-field"><?php esc_html_e( 'Search products', 'lumina-shop' ); ?></label>
				<input type="search" id="header-search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products…', 'lumina-shop' ); ?>">
				<?php if ( $lumina_woo ) : ?>
					<input type="hidden" name="post_type" value="product">
				<?php endif; ?>
				<button type="submit">
					<?php echo lumina_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Search', 'lumina-shop' ); ?></span>
				</button>
			</form>

			<div class="header-actions">
				<button type="button" class="icon-btn search-toggle" aria-controls="header-search" aria-expanded="false">
					<?php echo lumina_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Toggle search', 'lumina-shop' ); ?></span>
				</button>

				<button type="button" class="icon-btn theme-toggle" aria-label="<?php esc_attr_e( 'Switch light/dark mode', 'lumina-shop' ); ?>">
					<?php echo lumina_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo lumina_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>

				<?php if ( $lumina_woo ) : ?>
					<a class="icon-btn account-link" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
						<?php echo lumina_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="screen-reader-text"><?php esc_html_e( 'My account', 'lumina-shop' ); ?></span>
					</a>

					<a class="icon-btn cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
						<?php echo lumina_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo lumina_cart_count_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="screen-reader-text"><?php esc_html_e( 'View cart', 'lumina-shop' ); ?></span>
					</a>
				<?php endif; ?>
			</div>

		</div>
	</header>