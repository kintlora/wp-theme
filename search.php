<?php
/**
 * Kintlora Theme Search Results Template.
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
			<div class="kl-kicker"><?php echo esc_html__( 'Search Results', 'kintlora' ); ?></div>
			<h1>
				<?php
				printf(
					/* translators: %s: Search query. */
					esc_html__( 'Results for “%s”', 'kintlora' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
			<form class="kl-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="kl-sr-only" for="kl-search-input"><?php echo esc_html__( 'Search', 'kintlora' ); ?></label>
				<input id="kl-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr__( 'Search products or articles…', 'kintlora' ); ?>">
				<button class="kl-btn kl-btn--accent kl-btn--sm" type="submit"><?php echo esc_html__( 'Search', 'kintlora' ); ?></button>
			</form>
		</div>
	</section>

	<section class="kl-page-main">
		<div class="kl-container">
			<?php if ( have_posts() ) : ?>
				<div class="kl-posts-grid">
					<?php while ( have_posts() ) : the_post(); ?>
						<article <?php post_class( 'kl-post-card' ); ?>>
							<div class="kl-post-card__body">
								<div class="kl-post-card__meta"><?php echo esc_html( ucfirst( get_post_type() ) ); ?> &middot; <?php echo esc_html( get_the_date() ); ?></div>
								<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="kl-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
								<a class="kl-post-card__more" href="<?php the_permalink(); ?>"><?php echo esc_html__( 'View', 'kintlora' ); ?> &rarr;</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<nav class="kl-pagination" aria-label="<?php echo esc_attr__( 'Pagination', 'kintlora' ); ?>">
					<?php echo wp_kses_post( (string) paginate_links() ); ?>
				</nav>
			<?php else : ?>
				<p><?php echo esc_html__( 'No matching items found. Try another search term.', 'kintlora' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
