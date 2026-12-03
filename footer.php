<?php
/**
 * Kintlora Theme Footer.
 *
 * @package Kintlora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$default_tagline = trim( (string) get_theme_mod( 'kintlora_footer_tagline', '' ) );
if ( '' === $default_tagline ) {
	$default_tagline = (string) get_bloginfo( 'description' );
}
$tagline = (string) apply_filters( 'kintlora_footer_tagline', $default_tagline );

// Build sensible default footer columns when no widgets/menus/filter override are set.
$default_columns = array();
$shop_links      = array();
if ( function_exists( 'wc_get_page_permalink' ) ) {
	$shop_links[] = array( 'label' => __( 'Shop', 'kintlora' ), 'url' => wc_get_page_permalink( 'shop' ) );
	$shop_links[] = array( 'label' => __( 'Cart', 'kintlora' ), 'url' => wc_get_cart_url() );
	$shop_links[] = array( 'label' => __( 'Checkout', 'kintlora' ), 'url' => wc_get_checkout_url() );
	$account_url  = wc_get_page_permalink( 'myaccount' );
	if ( $account_url ) {
		$shop_links[] = array( 'label' => __( 'My Account', 'kintlora' ), 'url' => $account_url );
	}
}
$default_columns[] = array(
	'title' => __( 'Store', 'kintlora' ),
	'links' => ! empty( $shop_links ) ? $shop_links : array(
		array( 'label' => __( 'Home', 'kintlora' ), 'url' => home_url( '/' ) ),
	),
);

$support_links = array();
$returns_url   = kintlora_theme_returns_url();
if ( $returns_url ) {
	$support_links[] = array( 'label' => __( 'Returns & Tracking', 'kintlora' ), 'url' => $returns_url );
}
$eu_url = kintlora_theme_eu_url();
if ( $eu_url ) {
	$support_links[] = array( 'label' => __( 'EU Contract Withdrawal', 'kintlora' ), 'url' => $eu_url );
}
$policy_id = absint( get_option( 'woocommerce_refund_returns_page_id', 0 ) );
if ( $policy_id > 0 && 'publish' === get_post_status( $policy_id ) ) {
	$support_links[] = array( 'label' => __( 'Refund & Returns Policy', 'kintlora' ), 'url' => get_permalink( $policy_id ) );
}
$privacy_url = get_privacy_policy_url();
if ( $privacy_url ) {
	$support_links[] = array( 'label' => __( 'Privacy Policy', 'kintlora' ), 'url' => $privacy_url );
}
if ( ! empty( $support_links ) ) {
	$default_columns[] = array(
		'title' => __( 'Customer Care', 'kintlora' ),
		'links' => $support_links,
	);
}

$footer_columns = apply_filters( 'kintlora_footer_columns', $default_columns );
$bottom_right   = (string) apply_filters(
	'kintlora_footer_bottom_right',
	sprintf(
		/* translators: %s: Theme version. */
		__( 'Theme Kintlora v%s', 'kintlora' ),
		KINTLORA_THEME_VERSION
	)
);
?>

<footer class="kl-footer">
	<div class="kl-container">
		<div class="kl-footer__grid">
			<div>
				<a class="kl-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php kintlora_theme_render_brand(); ?>
				</a>
				<?php if ( '' !== $tagline ) : ?>
					<p class="kl-footer__tagline"><?php echo esc_html( $tagline ); ?></p>
				<?php endif; ?>
			</div>

			<?php
			$has_custom_widgets_or_menus = is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' )
				|| has_nav_menu( 'footer-1' ) || has_nav_menu( 'footer-2' ) || has_nav_menu( 'footer-3' );

			if ( $has_custom_widgets_or_menus && ! has_filter( 'kintlora_footer_columns' ) ) :
				for ( $i = 1; $i <= 3; $i++ ) :
					echo '<div class="kl-footer__col">';
					if ( is_active_sidebar( 'footer-' . $i ) ) {
						dynamic_sidebar( 'footer-' . $i );
					} elseif ( has_nav_menu( 'footer-' . $i ) ) {
						$menu_obj = wp_get_nav_menu_object( get_nav_menu_locations()[ 'footer-' . $i ] ?? 0 );
						if ( $menu_obj ) {
							echo '<div class="kl-footer__col-title">' . esc_html( $menu_obj->name ) . '</div>';
						}
						wp_nav_menu(
							array(
								'theme_location' => 'footer-' . $i,
								'container'      => false,
								'menu_class'     => 'kl-footer__menu',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
					}
					echo '</div>';
				endfor;
			elseif ( is_array( $footer_columns ) ) :
				foreach ( $footer_columns as $col ) :
					?>
					<div class="kl-footer__col">
						<?php if ( ! empty( $col['title'] ) ) : ?>
							<div class="kl-footer__col-title"><?php echo esc_html( (string) $col['title'] ); ?></div>
						<?php endif; ?>
						<?php
						if ( ! empty( $col['links'] ) && is_array( $col['links'] ) ) :
							foreach ( $col['links'] as $link ) :
								if ( empty( $link['label'] ) || empty( $link['url'] ) ) {
									continue;
								}
								$ext = ! empty( $link['external'] );
								?>
								<a href="<?php echo esc_url( (string) $link['url'] ); ?>"<?php echo $ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<?php echo esc_html( (string) $link['label'] ); ?><?php echo $ext ? ' &nearr;' : ''; ?>
								</a>
								<?php
							endforeach;
						endif;
						?>
					</div>
					<?php
				endforeach;
			endif;
			?>
		</div>

		<div class="kl-footer__bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<?php if ( '' !== $bottom_right ) : ?>
				<span><?php echo wp_kses_post( $bottom_right ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
