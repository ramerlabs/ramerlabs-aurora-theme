<?php
/**
 * 404 template.
 *
 * @package RamerLabs_Aurora
 */

get_header();
?>

<section class="rl-section rl-section--404">
	<div class="rl-container rl-empty-state">
		<div class="rl-empty-state__code">404</div>
		<h1><?php esc_html_e( 'Page not found', 'rammerlabs-aurora' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for might have been moved or no longer exists.', 'rammerlabs-aurora' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="rl-btn rl-btn--primary">
			<?php esc_html_e( 'Back to Home', 'rammerlabs-aurora' ); ?>
		</a>
	</div>
</section>

<?php
get_footer();
