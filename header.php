<?php
/**
 * Kintlora Theme Header.
 *
 * @package Kintlora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$announcement = trim( (string) get_theme_mod( 'kintlora_announcement_text', '' ) );
$header_cta   = apply_filters(
	'kintlora_header_cta',
	array(
		'label'  => trim( (string) get_theme_mod( 'kintlora_header_cta_label', '' ) ),
		'url'    => trim( (string) get_theme_mod( 'kintlora_header_cta_url', '' ) ),
		'target' => '_self',
	)
);
$has_wc       = class_exists( 'WooCommerce' );
$cart_url     = ( $has_wc && function_exists( 'wc_get_cart_url' ) ) ? wc_get_cart_url() : '';
$cart_count   = ( $has_wc && function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
$has_menu     = has_nav_menu( 'primary' );
$fallback_nav = $has_menu ? array() : kintlora_theme_fallback_nav_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php do_action( 'kintlora_before_header' ); ?>

<?php if ( '' !== $announcement && ! has_action( 'kintlora_before_header' ) ) : ?>
	<div class="kl-sandbox-ribbon" role="region" aria-label="<?php echo esc_attr__( 'Store Announcement', 'kintlora' ); ?>">
		<div class="kl-container kl-sandbox-ribbon__inner" style="justify-content:center;">
			<span class="kl-sandbox-ribbon__note"><?php echo esc_html( $announcement ); ?></span>
		</div>
	</div>
<?php endif; ?>

<header class="kl-header" id="kl-site-header">
	<div class="kl-container kl-header__inner">
		<div class="kl-brand">
			<a class="kl-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php kintlora_theme_render_brand(); ?>
			</a>
			<?php do_action( 'kintlora_after_brand' ); ?>
		</div>

		<nav class="kl-nav" aria-label="<?php echo esc_attr__( 'Primary Navigation', 'kintlora' ); ?>">
			<?php
			if ( $has_menu ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'kl-nav__list',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
			} else {
				foreach ( $fallback_nav as $item ) :
					?>
					<a
						class="kl-nav__link<?php echo ! empty( $item['active'] ) ? ' is-active' : ''; ?>"
						href="<?php echo esc_url( $item['url'] ); ?>"
						<?php echo ! empty( $item['active'] ) ? 'aria-current="page"' : ''; ?>
					>
						<?php echo esc_html( $item['label'] ); ?>
					</a>
					<?php
				endforeach;
			}
			?>
		</nav>

		<div class="kl-header__actions">
			<?php if ( $has_wc && '' !== $cart_url ) : ?>
				<a class="kl-cart-pill" href="<?php echo esc_url( $cart_url ); ?>" aria-label="<?php echo esc_attr__( 'View shopping bag', 'kintlora' ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
						<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
					</svg>
					<span class="kl-cart-pill__label"><?php echo esc_html__( 'Bag', 'kintlora' ); ?></span>
					<span class="kl-cart-pill__count" id="kl-header-cart-count"><?php echo esc_html( (string) $cart_count ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( ! empty( $header_cta['label'] ) && ! empty( $header_cta['url'] ) ) : ?>
				<a
					class="kl-header__cta"
					href="<?php echo esc_url( $header_cta['url'] ); ?>"
					<?php echo '_blank' === ( $header_cta['target'] ?? '_self' ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
				>
					<span><?php echo esc_html( $header_cta['label'] ); ?></span>
					<svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
						<path d="M8.22 2.97a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.751.751 0 0 1-1.042-.018.751.751 0 0 1-.018-1.042l2.97-2.97H3.75a.75.75 0 0 1 0-1.5h7.44L8.22 4.03a.75.75 0 0 1 0-1.06Z"/>
					</svg>
				</a>
			<?php endif; ?>

			<button class="kl-mobile-toggle" id="kl-mobile-toggle" type="button" aria-expanded="false" aria-controls="kl-mobile-drawer" aria-label="<?php echo esc_attr__( 'Toggle navigation menu', 'kintlora' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
					<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
				</svg>
			</button>
		</div>
	</div>

	<div class="kl-mobile-drawer" id="kl-mobile-drawer">
		<?php
		if ( $has_menu ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'kl-mobile-drawer__list',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
		} else {
			echo '<div class="kl-mobile-drawer__links">';
			foreach ( $fallback_nav as $item ) {
				printf(
					'<a class="%s" href="%s">%s</a>',
					! empty( $item['active'] ) ? 'is-active' : '',
					esc_url( $item['url'] ),
					esc_html( $item['label'] )
				);
			}
			echo '</div>';
		}
		if ( ! empty( $header_cta['label'] ) && ! empty( $header_cta['url'] ) ) {
			printf(
				'<div class="kl-mobile-drawer__cta"><a class="kl-btn kl-btn--accent kl-btn--sm" href="%s"%s>%s &rarr;</a></div>',
				esc_url( $header_cta['url'] ),
				'_blank' === ( $header_cta['target'] ?? '_self' ) ? ' target="_blank" rel="noopener noreferrer"' : '',
				esc_html( $header_cta['label'] )
			);
		}
		?>
	</div>
</header>
