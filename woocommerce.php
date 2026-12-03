<?php
/**
 * Kintlora Theme WooCommerce Wrapper Template.
 *
 * @package Kintlora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$shop_meta = kintlora_theme_shop_hero_meta();
?>

<main id="primary">
	<?php if ( is_shop() || is_product_category() || is_product_tag() ) : ?>
		<section class="kl-page-hero">
			<div class="kl-container">
				<?php if ( ! empty( $shop_meta['kicker'] ) ) : ?>
					<div class="kl-kicker"><?php echo esc_html( (string) $shop_meta['kicker'] ); ?></div>
				<?php endif; ?>
				<h1><?php woocommerce_page_title(); ?></h1>
				<?php if ( ! empty( $shop_meta['subtitle'] ) ) : ?>
					<p class="kl-page-hero__sub"><?php echo wp_kses_post( (string) $shop_meta['subtitle'] ); ?></p>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="kl-page-main">
		<div class="kl-container">
			<?php
			if ( function_exists( 'woocommerce_content' ) ) {
				woocommerce_content();
			}
			?>
		</div>
	</section>
</main>

<?php
get_footer();
