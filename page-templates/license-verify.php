<?php
/**
 * Template Name: License Verification
 * Description: Static license verification page layout.
 *
 * @package RamerLabs_Aurora
 */

get_header();
?>

<section class="rl-page-header">
	<div class="rl-container">
		<span class="rl-badge rl-badge--muted"><?php esc_html_e( 'RamerLabs', 'rammerlabs-aurora' ); ?></span>
		<h1 class="rl-page-header__title"><?php esc_html_e( 'License Verification', 'rammerlabs-aurora' ); ?></h1>
		<p class="rl-page-header__desc">
			<?php esc_html_e( 'Check your license status, activation count, and registered sites.', 'rammerlabs-aurora' ); ?>
		</p>
	</div>
</section>

<section class="rl-section rl-section--license-page">
	<div class="rl-container">
		<div class="rl-license-card">
			<div class="rl-license-card__info">
				<p class="rl-license-card__desc">
					<?php esc_html_e( 'Use the form below or contact support if you need help with your license.', 'rammerlabs-aurora' ); ?>
				</p>
			</div>

			<div class="rl-content">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
