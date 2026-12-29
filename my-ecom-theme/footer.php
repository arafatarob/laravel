<?php
/**
 * Footer template.
 *
 * @package Lumina_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lumina_has_widgets = false;
for ( $i = 1; $i <= 4; $i++ ) {
	if ( is_active_sidebar( 'footer-' . $i ) ) {
		$lumina_has_widgets = true;
		break;
	}
}
?>
	<footer id="colophon" class="site-footer">
		<div class="container footer-grid">
			<?php if ( $lumina_has_widgets ) : ?>
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<?php if ( is_active_sidebar( 'footer-' . $i ) ) : ?>
						<div class="footer-col footer-col-<?php echo esc_attr( $i ); ?>">
							<?php dynamic_sidebar( 'footer-' . $i ); ?>
						</div>
					<?php endif; ?>
				<?php endfor; ?>
			<?php else : ?>
				<div class="footer-col footer-brand">
					<a class="site-branding" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
					<p><?php echo esc_html( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : __( 'Quality products, fast delivery and friendly support.', 'lumina-shop' ) ); ?></p>
				</div>
				<div class="footer-col">
					<h4 class="widget-title"><?php esc_html_e( 'Quick Links', 'lumina-shop' ); ?></h4>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => 'lumina_menu_fallback',
						)
					);
					?>
				</div>
				<?php if ( lumina_is_woocommerce_active() ) : ?>
					<div class="footer-col">
						<h4 class="widget-title"><?php esc_html_e( 'Customer', 'lumina-shop' ); ?></h4>
						<ul>
							<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My Account', 'lumina-shop' ); ?></a></li>
							<li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'lumina-shop' ); ?></a></li>
							<li><a href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Checkout', 'lumina-shop' ); ?></a></li>
						</ul>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<div class="footer-bottom">
			<div class="container">
				<span>
					<?php
					printf(
						/* translators: 1: year, 2: site name. */
						esc_html__( '© %1$s %2$s. All rights reserved.', 'lumina-shop' ),
						esc_html( gmdate( 'Y' ) ),
						esc_html( get_bloginfo( 'name' ) )
					);
					?>
				</span>
				<span><?php esc_html_e( 'Powered by WordPress & WooCommerce', 'lumina-shop' ); ?></span>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>