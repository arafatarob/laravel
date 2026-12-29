<?php
/**
 * Main fallback template (blog, archives, search, 404).
 *
 * @package Lumina_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="site-main">
	<div class="container page-wrap">

		<?php if ( is_home() && ! is_front_page() ) : ?>
			<h1 class="page-title"><?php single_post_title(); ?></h1>
		<?php elseif ( is_search() ) : ?>
			<h1 class="page-title">
				<?php
				/* translators: %s: search query. */
				printf( esc_html__( 'Search results for: %s', 'lumina-shop' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
				?>
			</h1>
		<?php elseif ( is_archive() ) : ?>
			<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="post-card-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a>
						<?php endif; ?>
						<div class="post-card-body">
							<div class="post-meta"><?php echo esc_html( get_the_date() ); ?></div>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'prev_text' => esc_html__( 'Previous', 'lumina-shop' ),
					'next_text' => esc_html__( 'Next', 'lumina-shop' ),
				)
			);
			?>
		<?php else : ?>
			<div class="notice-box">
				<h2><?php esc_html_e( 'Nothing found', 'lumina-shop' ); ?></h2>
				<p><?php esc_html_e( 'Try a different search, or head back to the shop.', 'lumina-shop' ); ?></p>
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'lumina-shop' ); ?></a>
			</div>
		<?php endif; ?>

	</div>
</main>
<?php
get_footer();