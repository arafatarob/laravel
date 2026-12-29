<?php
/**
 * WooCommerce wrapper template: Shop, categories, single product.
 * (Cart, Checkout and My Account are normal pages and render via page.php,
 * both styled by the same WooCommerce rules in style.css.)
 *
 * @package Lumina_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$lumina_has_sidebar = is_active_sidebar( 'sidebar-1' )
	&& function_exists( 'is_shop' )
	&& ( is_shop() || is_product_taxonomy() );
?>
<main id="primary" class="site-main">
	<div class="container page-wrap">
		<div class="shop-layout<?php echo $lumina_has_sidebar ? ' has-sidebar' : ''; ?>">

			<?php if ( $lumina_has_sidebar ) : ?>
				<aside class="shop-sidebar widget-area" aria-label="<?php esc_attr_e( 'Shop sidebar', 'lumina-shop' ); ?>">
					<?php dynamic_sidebar( 'sidebar-1' ); ?>
				</aside>
			<?php endif; ?>

			<div class="shop-content">
				<?php woocommerce_content(); ?>
			</div>

		</div>
	</div>
</main>
<?php
get_footer();