<?php
/**
 * Kintlora Theme Front Page Template.
 *
 * Clean, general-purpose Nordic editorial storefront for WooCommerce stores.
 * Child themes or extensions can override the front page layout via `kintlora_front_page_override`.
 *
 * @package Kintlora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( apply_filters( 'kintlora_front_page_override', false ) ) {
	do_action( 'kintlora_render_front_page' );
	get_footer();
	return;
}

$hero_kicker = trim( (string) get_theme_mod( 'kintlora_hero_kicker', __( 'Everyday Essentials · Direct to You', 'kintlora' ) ) );
$hero_title  = trim( (string) get_theme_mod( 'kintlora_hero_title', '' ) );
if ( '' === $hero_title ) {
	$hero_title = (string) get_bloginfo( 'name' );
}
$hero_lead = trim( (string) get_theme_mod( 'kintlora_hero_lead', '' ) );
if ( '' === $hero_lead ) {
	$hero_lead = (string) get_bloginfo( 'description' );
}

$has_wc      = class_exists( 'WooCommerce' );
$shop_url    = ( $has_wc && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$returns_url = kintlora_theme_returns_url();
?>

<main id="primary">
	<section class="kl-dark-band kl-hero">
		<div class="kl-container">
			<div style="max-width:48rem;">
				<?php if ( '' !== $hero_kicker ) : ?>
					<div class="kl-kicker"><?php echo esc_html( $hero_kicker ); ?></div>
				<?php endif; ?>
				<h1><?php echo esc_html( $hero_title ); ?></h1>
				<?php if ( '' !== $hero_lead ) : ?>
					<p class="kl-hero__lead"><?php echo esc_html( $hero_lead ); ?></p>
				<?php endif; ?>
				<div class="kl-hero__actions">
					<?php if ( $has_wc ) : ?>
						<a class="kl-btn kl-btn--sun" href="<?php echo esc_url( $shop_url ); ?>">
							<?php echo esc_html__( 'Browse Catalog', 'kintlora' ); ?> &rarr;
						</a>
					<?php endif; ?>
					<?php if ( '' !== $returns_url ) : ?>
						<a class="kl-btn kl-btn--dark-outline" href="<?php echo esc_url( $returns_url ); ?>">
							<?php echo esc_html__( 'Track Order & Returns', 'kintlora' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php if ( $has_wc ) : ?>
		<section class="kl-band kl-band--surface" id="catalog">
			<div class="kl-container">
				<div class="kl-section-heading">
					<div>
						<div class="kl-kicker"><?php echo esc_html__( 'Featured Goods', 'kintlora' ); ?></div>
						<h2><?php echo esc_html__( 'Latest from the shop.', 'kintlora' ); ?></h2>
					</div>
					<p class="kl-section-lead">
						<a class="kl-btn kl-btn--outline kl-btn--sm" href="<?php echo esc_url( $shop_url ); ?>">
							<?php echo esc_html__( 'View all products', 'kintlora' ); ?> &rarr;
						</a>
					</p>
				</div>

				<?php echo do_shortcode( '[products limit="6" columns="3" orderby="date" order="DESC"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			$content = trim( (string) get_the_content() );
			if ( '' !== $content ) :
				?>
				<section class="kl-band">
					<div class="kl-container">
						<?php the_content(); ?>
					</div>
				</section>
				<?php
			endif;
		endwhile;
	endif;
	?>
</main>

<?php
get_footer();
