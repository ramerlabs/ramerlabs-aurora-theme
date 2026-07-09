<?php
/**
 * Main template.
 *
 * @package RamerLabs_Aurora
 */

get_header();
?>

<section class="rl-page-header">
	<div class="rl-container">
		<h1 class="rl-page-header__title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_archive() ) {
				the_archive_title();
			} elseif ( is_search() ) {
				printf( esc_html__( 'Search: %s', 'rammerlabs-aurora' ), esc_html( get_search_query() ) );
			} else {
				esc_html_e( 'Blog', 'rammerlabs-aurora' );
			}
			?>
		</h1>
		<?php if ( is_archive() ) : ?>
			<div class="rl-page-header__desc"><?php the_archive_description(); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="rl-section">
	<div class="rl-container">
		<?php if ( have_posts() ) : ?>
			<div class="rl-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'rl-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="rl-post-card__image">
								<?php the_post_thumbnail( 'medium_large' ); ?>
							</a>
						<?php endif; ?>
						<div class="rl-post-card__body">
							<div class="rl-post-card__meta"><?php echo esc_html( get_the_date() ); ?></div>
							<h2 class="rl-post-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="rl-post-card__excerpt"><?php the_excerpt(); ?></p>
							<a href="<?php the_permalink(); ?>" class="rl-link"><?php esc_html_e( 'Read more', 'rammerlabs-aurora' ); ?> &rarr;</a>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>

			<div class="rl-pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p class="rl-empty"><?php esc_html_e( 'No posts found.', 'rammerlabs-aurora' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
