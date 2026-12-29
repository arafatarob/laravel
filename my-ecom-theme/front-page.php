<?php
/**
 * Front page template.
 *
 * @package Lumina_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$lumina_woo      = lumina_is_woocommerce_active();
$lumina_shop_url = $lumina_woo ? wc_get_page_permalink( 'shop' ) : home_url( '/' );

$lumina_latest = null;
$lumina_cats   = array();

if ( $lumina_woo ) {
	// Latest products (hidden-from-catalog items excluded).
	$lumina_latest = new WP_Query(
		array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'posts_per_page'      => 8,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'product_visibility',
					'field'    => 'name',
					'terms'    => array( 'exclude-from-catalog' ),
					'operator' => 'NOT IN',
				),
			),
		)
	);

	$lumina_terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'number'     => 6,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( ! is_wp_error( $lumina_terms ) ) {
		$lumina_cats = $lumina_terms;
	}
}

$lumina_hero_product = ( $lumina_latest && $lumina_latest->have_posts() ) ? wc_get_product( $lumina_latest->posts[0]->ID ) : null;
?>
<main id="primary" class="site-main">

	<!-- Hero -->
	<section class="hero">
		<div class="container hero-grid">
			<div class="hero-copy">
				<h1><?php esc_html_e( 'Everyday essentials, picked with care.', 'lumina-shop' ); ?></h1>
				<p class="hero-lead"><?php esc_html_e( 'Browse the newest arrivals, enjoy fast delivery and easy returns on every order.', 'lumina-shop' ); ?></p>
				<div class="hero-actions">
					<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $lumina_shop_url ); ?>"><?php esc_html_e( 'Shop the collection', 'lumina-shop' ); ?></a>
					<a class="btn btn-ghost btn-lg" href="#categories"><?php esc_html_e( 'Browse categories', 'lumina-shop' ); ?></a>
				</div>
			</div>

			<div class="hero-visual">
				<?php if ( $lumina_hero_product ) : ?>
					<a class="hero-card" href="<?php echo esc_url( $lumina_hero_product->get_permalink() ); ?>">
						<div class="hero-card-media">
							<?php echo wp_kses_post( $lumina_hero_product->get_image( 'large' ) ); ?>
						</div>
						<div class="hero-card-body">
							<span class="hero-card-title"><?php echo esc_html( $lumina_hero_product->get_name() ); ?></span>
							<span class="hero-card-price"><?php echo wp_kses_post( $lumina_hero_product->get_price_html() ); ?></span>
						</div>
					</a>
				<?php else : ?>
					<div class="hero-card">
						<div class="hero-card-media"></div>
						<div class="hero-card-body">
							<span class="hero-card-title"><?php esc_html_e( 'Your newest product appears here', 'lumina-shop' ); ?></span>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Trust strip -->
	<section class="trust" aria-label="<?php esc_attr_e( 'Store benefits', 'lumina-shop' ); ?>">
		<div class="container trust-grid">
			<div class="trust-item">
				<?php echo lumina_icon( 'truck' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div><strong><?php esc_html_e( 'Fast delivery', 'lumina-shop' ); ?></strong><span><?php esc_html_e( 'Tracked shipping on every order', 'lumina-shop' ); ?></span></div>
			</div>
			<div class="trust-item">
				<?php echo lumina_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div><strong><?php esc_html_e( 'Secure payment', 'lumina-shop' ); ?></strong><span><?php esc_html_e( 'Encrypted checkout', 'lumina-shop' ); ?></span></div>
			</div>
			<div class="trust-item">
				<?php echo lumina_icon( 'refresh' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div><strong><?php esc_html_e( 'Easy returns', 'lumina-shop' ); ?></strong><span><?php esc_html_e( 'Simple, no-fuss process', 'lumina-shop' ); ?></span></div>
			</div>
			<div class="trust-item">
				<?php echo lumina_icon( 'headset' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div><strong><?php esc_html_e( 'Friendly support', 'lumina-shop' ); ?></strong><span><?php esc_html_e( 'We reply within a day', 'lumina-shop' ); ?></span></div>
			</div>
		</div>
	</section>

	<!-- Featured categories -->
	<section class="section" id="categories">
		<div class="container">
			<div class="section-head">
				<div>
					<h2><?php esc_html_e( 'Shop by category', 'lumina-shop' ); ?></h2>
					<p><?php esc_html_e( 'Find what you need faster.', 'lumina-shop' ); ?></p>
				</div>
				<a class="link-more" href="<?php echo esc_url( $lumina_shop_url ); ?>"><?php esc_html_e( 'View all products', 'lumina-shop' ); ?></a>
			</div>

			<?php if ( ! empty( $lumina_cats ) ) : ?>
				<div class="cat-grid">
					<?php foreach ( $lumina_cats as $lumina_cat ) : ?>
						<?php
						$lumina_thumb_id = (int) get_term_meta( $lumina_cat->term_id, 'thumbnail_id', true );
						?>
						<a class="cat-card" href="<?php echo esc_url( get_term_link( $lumina_cat ) ); ?>">
							<?php if ( $lumina_thumb_id ) : ?>
								<?php echo wp_get_attachment_image( $lumina_thumb_id, 'medium_large', false, array( 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<img src="<?php echo esc_url( wc_placeholder_img_src( 'medium_large' ) ); ?>" alt="" loading="lazy">
							<?php endif; ?>
							<div class="cat-card-info">
								<h3><?php echo esc_html( $lumina_cat->name ); ?></h3>
								<span>
									<?php
									printf(
										/* translators: %s: number of products. */
										esc_html( _n( '%s product', '%s products', (int) $lumina_cat->count, 'lumina-shop' ) ),
										esc_html( number_format_i18n( (int) $lumina_cat->count ) )
									);
									?>
								</span>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="notice-box">
					<?php esc_html_e( 'Add products to categories and they will show up here.', 'lumina-shop' ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Latest products -->
	<section class="section" id="latest" style="padding-top:0;">
		<div class="container">
			<div class="section-head">
				<div>
					<h2><?php esc_html_e( 'New arrivals', 'lumina-shop' ); ?></h2>
					<p><?php esc_html_e( 'Fresh in the store this week.', 'lumina-shop' ); ?></p>
				</div>
				<a class="link-more" href="<?php echo esc_url( $lumina_shop_url ); ?>"><?php esc_html_e( 'See everything', 'lumina-shop' ); ?></a>
			</div>

			<?php if ( $lumina_latest && $lumina_latest->have_posts() ) : ?>
				<?php
				wc_set_loop_prop( 'columns', 4 );
				woocommerce_product_loop_start();
				while ( $lumina_latest->have_posts() ) {
					$lumina_latest->the_post();
					wc_get_template_part( 'content', 'product' ); // Includes AJAX Add to Cart.
				}
				woocommerce_product_loop_end();
				wp_reset_postdata();
				?>
			<?php else : ?>
				<div class="notice-box">
					<?php
					if ( ! $lumina_woo ) {
						esc_html_e( 'Install and activate WooCommerce to display your products.', 'lumina-shop' );
					} elseif ( current_user_can( 'manage_woocommerce' ) ) {
						printf(
							'<a href="%1$s">%2$s</a>',
							esc_url( admin_url( 'post-new.php?post_type=product' ) ),
							esc_html__( 'Add your first product', 'lumina-shop' )
						);
					} else {
						esc_html_e( 'New products are coming soon.', 'lumina-shop' );
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Promotional banner -->
	<section class="section" style="padding-top:0;">
		<div class="container">
			<div class="promo">
				<div>
					<h2><?php esc_html_e( 'Get 15% off your first order', 'lumina-shop' ); ?></h2>
					<p><?php esc_html_e( 'Use the code at checkout. Valid on all products while the offer lasts.', 'lumina-shop' ); ?></p>
				</div>
				<div class="promo-cta">
					<?php // BACKEND: create a matching coupon in WooCommerce > Marketing > Coupons and keep this code in sync. ?>
					<span class="promo-code">WELCOME15</span>
					<a class="btn btn-lg" href="<?php echo esc_url( $lumina_shop_url ); ?>"><?php esc_html_e( 'Start shopping', 'lumina-shop' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<?php
	// Optional: content written in the editor for the front page.
	while ( have_posts() ) :
		the_post();
		if ( '' !== trim( get_the_content() ) ) :
			?>
			<section class="section" style="padding-top:0;">
				<div class="container entry-content"><?php the_content(); ?></div>
			</section>
			<?php
		endif;
	endwhile;
	?>

</main>
<?php
get_footer();