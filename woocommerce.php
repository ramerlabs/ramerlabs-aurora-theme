<?php
/**
 * WooCommerce wrapper template.
 *
 * @package RamerLabs_Aurora
 */

get_header();
?>

<section class="rl-page-header rl-page-header--shop">
	<div class="rl-container">
		<?php if ( is_shop() ) : ?>
			<h1 class="rl-page-header__title"><?php woocommerce_page_title(); ?></h1>
			<p class="rl-page-header__desc"><?php esc_html_e( 'WordPress plugins and software products by Ramer Labs.', 'rammerlabs-aurora' ); ?></p>
		<?php elseif ( is_product() ) : ?>
			<?php /* Title rendered in single product template. */ ?>
		<?php elseif ( is_account_page() ) : ?>
			<h1 class="rl-page-header__title"><?php esc_html_e( 'My Account', 'rammerlabs-aurora' ); ?></h1>
			<p class="rl-page-header__desc"><?php esc_html_e( 'Manage your orders, downloads, licenses, and account settings.', 'rammerlabs-aurora' ); ?></p>
		<?php else : ?>
			<h1 class="rl-page-header__title"><?php woocommerce_page_title(); ?></h1>
		<?php endif; ?>
	</div>
</section>

<section class="rl-section rl-section--woocommerce">
	<div class="rl-container rl-woocommerce-wrap">
		<?php woocommerce_content(); ?>
	</div>
</section>

<?php
get_footer();
