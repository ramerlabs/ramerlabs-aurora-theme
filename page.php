<?php
/**
 * Page template.
 *
 * @package RamerLabs_Aurora
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<section class="rl-page-header">
		<div class="rl-container">
			<h1 class="rl-page-header__title"><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="rl-section rl-section--page">
		<div class="rl-container rl-content">
			<?php the_content(); ?>
		</div>
	</section>
<?php endwhile; ?>

<?php
get_footer();
