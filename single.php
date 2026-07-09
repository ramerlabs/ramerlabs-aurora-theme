<?php
/**
 * Single post template.
 *
 * @package RamerLabs_Aurora
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<article <?php post_class( 'rl-single' ); ?>>
		<section class="rl-page-header">
			<div class="rl-container">
				<div class="rl-post-card__meta"><?php echo esc_html( get_the_date() ); ?></div>
				<h1 class="rl-page-header__title"><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="rl-section">
			<div class="rl-container rl-content">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="rl-single__featured"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<?php the_content(); ?>
			</div>
		</section>
	</article>
<?php endwhile; ?>

<?php
get_footer();
