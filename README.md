# Kintlora — Lightweight WordPress & WooCommerce Theme

A fast, zero-bloat classic WordPress & WooCommerce theme built on Kintlora's *The Journey* design system (bright `#FFFFFF` canvas, soft `#F5F8FF` surfaces, Sky Blue `#096FEE`, Sunny Yellow `#FFD23F`, crisp `#111827` ink, pill controls, buoyant colored ambient shadows, and `Plus Jakarta Sans` + `JetBrains Mono`).

The theme styles the tracking, returns and EU withdrawal pages from **[Kintlora for WooCommerce](https://wordpress.org/plugins/kintlora-for-woocommerce/)**. Merchants can offer store credit and choose a bonus for eligible returns.

The [demo store](https://wp-demo.kintlora.com/) also runs [Postlora for WooCommerce](https://wordpress.org/plugins/postlora-for-woocommerce/) for verified order questions and in-chat returns. Both plugins are optional. The theme works on its own.

## Highlights

- **Zero build step & ultra-lightweight** — Plain semantic HTML5, modern CSS custom properties, and < 20 lines of vanilla JS. No jQuery bloat, no page-builder lock-in.
- **Full WooCommerce support** — 3-column responsive product grid, clean 2-column single product gallery + summary, live AJAX header cart badge (`Bag`), and crisp Cart, Checkout, and My Account templates.
- **Native styling for Kintlora for WooCommerce** — Harmonizes `[kintlora_portal]`, `[kintlora_eu_withdrawal]`, and styles the EU Directive 2023/2673 footer withdrawal bar with a high-visibility Sunny Yellow compliance button.
- **WordPress Customizer ready** — Upload your Custom Logo, configure optional announcement strip, header CTA button, homepage hero copy, shop archive kicker/subtitle, footer tagline, and native WordPress menus/widgets.
- **Complete WordPress templates** — `front-page.php`, `woocommerce.php`, `page.php`, `single.php`, `archive.php`, `search.php`, `index.php`, and `404.php`.
- **Extensible via hooks** — Built with clean action and filter hooks for child themes and store customizations.

## Installation

### Option 1: WordPress Admin Upload (Recommended)
1. Download `kintlora-theme-<version>.zip` from [GitHub Releases](https://github.com/kintlora/wp-theme/releases).
2. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload the ZIP file and click **Activate**.

### Option 2: WP-CLI
```bash
wp theme install https://github.com/kintlora/wp-theme/releases/latest/download/kintlora-theme-2.0.0.zip --activate
```

## Customization & Extension Hooks

Configure store branding under **Appearance → Customize → Kintlora Storefront** and **Site Identity** (Custom Logo).

For developers and child themes, Kintlora exposes clean hooks:

| Hook | Type | Purpose |
| :--- | :--- | :--- |
| `kintlora_before_header` | Action | Render a custom announcement or status strip above the sticky header |
| `kintlora_brand_html` | Filter | Override brand logo markup in header and footer |
| `kintlora_after_brand` | Action | Insert an optional badge next to the brand mark |
| `kintlora_header_cta` | Filter | Customize the header right CTA button (`label`, `url`, `target`) |
| `kintlora_front_page_override` | Filter | Return `true` and hook `kintlora_render_front_page` to supply a custom front page |
| `kintlora_page_header_meta` | Filter | Customize editorial `kicker` and `subtitle` on standard pages |
| `kintlora_shop_hero_meta` | Filter | Customize editorial `kicker` and `subtitle` on WooCommerce archive pages |
| `kintlora_footer_tagline` | Filter | Override footer brand tagline |
| `kintlora_footer_columns` | Filter | Supply structured footer link columns programmatically |
| `kintlora_footer_bottom_right` | Filter | Customize the right-hand footer colophon text |
| `kintlora_load_google_fonts` | Filter | Return `false` to disable Google Fonts loading (e.g., for strict local-font GDPR setups) |

## Requirements

- WordPress 6.4+
- PHP 8.0+
- WooCommerce 8.0+ (optional; theme works cleanly with or without WooCommerce)

## License

GPL-2.0-or-later — see [LICENSE](LICENSE).
