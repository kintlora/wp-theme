<?php
/**
 * Kintlora Theme Archive Template.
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
			<div class="kl-kicker"><?php echo esc_html__( 'Archive', 'kintlora' ); ?></div>
			<h1><?php the_archive_title(); ?></h1>
			<?php
			$desc = get_the_archive_description();
			if ( $desc ) :
				?>
				<div class="kl-page-hero__sub"><?php echo wp_kses_post( $desc ); ?></div>
			<?php endif; ?>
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
				<p><?php echo esc_html__( 'No posts found in this archive.', 'kintlora' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
