<?php
/**
 * Kintlora Theme Page Template.
 *
 * @package Kintlora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$meta     = kintlora_theme_page_meta();
$is_prose = is_page( 'refund-returns-policy' ) || is_privacy_policy();
?>

<main id="primary">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="kl-page-hero">
			<div class="kl-container">
				<?php if ( ! empty( $meta['kicker'] ) ) : ?>
					<div class="kl-kicker"><?php echo esc_html( (string) $meta['kicker'] ); ?></div>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( ! empty( $meta['subtitle'] ) ) : ?>
					<p class="kl-page-hero__sub"><?php echo esc_html( (string) $meta['subtitle'] ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="kl-page-main">
			<div class="kl-container">
				<div class="<?php echo $is_prose ? 'kl-prose' : 'kl-page-content'; ?>">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
