<?php
/**
 * Kintlora Theme Single Post Template.
 *
 * @package Kintlora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<section class="kl-page-hero">
				<div class="kl-container">
					<?php
					$cats = get_the_category();
					if ( ! empty( $cats ) ) :
						?>
						<div class="kl-kicker"><?php echo esc_html( $cats[0]->name ); ?></div>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
					<div class="kl-post-meta">
						<span><?php echo esc_html( get_the_date() ); ?></span>
						<span>&middot;</span>
						<span><?php echo esc_html( get_the_author() ); ?></span>
					</div>
				</div>
			</section>

			<section class="kl-page-main">
				<div class="kl-container">
					<div class="kl-prose">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="kl-post-cover">
								<?php the_post_thumbnail( 'large' ); ?>
							</div>
						<?php endif; ?>

						<?php the_content(); ?>

						<?php
						wp_link_pages(
							array(
								'before' => '<div class="kl-pagination">',
								'after'  => '</div>',
							)
						);
						?>
					</div>
				</div>
			</section>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
