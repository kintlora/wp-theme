<?php
/**
 * Kintlora Theme 404 Template.
 *
 * @package Kintlora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$shop_url = ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : '';
?>

<main id="primary" class="kl-page-main">
	<div class="kl-container" style="max-width:44rem;text-align:center;padding-block:3.5rem;">
		<div class="kl-kicker" style="justify-content:center;"><?php echo esc_html__( '404 · Page Not Found', 'kintlora' ); ?></div>
		<h1 style="font-size:clamp(2rem,4vw,3rem);margin-bottom:0.85rem;"><?php echo esc_html__( 'We couldn’t find that page.', 'kintlora' ); ?></h1>
		<p style="color:var(--ink-2);margin:0 auto 1.75rem;max-width:46ch;">
			<?php echo esc_html__( 'The link may have moved or expired. Return to the homepage or browse the store.', 'kintlora' ); ?>
		</p>
		<div style="display:flex;gap:0.75rem;justify-content:center;flex-wrap:wrap;">
			<a class="kl-btn kl-btn--accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Back to Home', 'kintlora' ); ?></a>
			<?php if ( $shop_url ) : ?>
				<a class="kl-btn kl-btn--outline" href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html__( 'Browse Shop', 'kintlora' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
