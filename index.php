<?php
/**
 * Kintlora Theme Blog Index / Fallback Template.
 *
 * @package Kintlora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary">
	<section class="kl-page-hero">
		<div class="kl-container">
			<div class="kl-kicker"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></div>
			<h1><?php echo is_home() && ! is_front_page() ? esc_html( single_post_title( '', false ) ) : esc_html__( 'Latest Articles', 'kintlora' ); ?></h1>
		</div>
	</section>

	<section class="kl-page-main">
		<div class="kl-container">
			<?php if ( have_posts() ) : ?>
				<div class="kl-posts-grid">
					<?php while ( have_posts() ) : the_post(); ?>
						<article <?php post_class( 'kl-post-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="kl-post-card__thumb" href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'medium_large' ); ?>
								</a>
							<?php endif; ?>
							<div class="kl-post-card__body">
								<div class="kl-post-card__meta"><?php echo esc_html( get_the_date() ); ?></div>
								<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="kl-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
								<a class="kl-post-card__more" href="<?php the_permalink(); ?>"><?php echo esc_html__( 'Read article', 'kintlora' ); ?> &rarr;</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<nav class="kl-pagination" aria-label="<?php echo esc_attr__( 'Pagination', 'kintlora' ); ?>">
					<?php echo wp_kses_post( (string) paginate_links() ); ?>
				</nav>
			<?php else : ?>
				<p><?php echo esc_html__( 'Nothing published yet.', 'kintlora' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
