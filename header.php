<?php
/**
 * Header template.
 *
 * @package RamerLabs_Aurora
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>
		(function () {
			try {
				var theme = localStorage.getItem('rl-theme');
				if (theme === 'dark') {
					document.documentElement.setAttribute('data-theme', 'dark');
				}
			} catch (e) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="rl-header" id="rl-header">
	<div class="rl-container rl-header__inner">
		<div class="rl-header__brand">
			<?php rammerlabs_aurora_the_logo(); ?>
		</div>

		<nav class="rl-nav" id="rl-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'rammerlabs-aurora' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'rl-nav__list',
					'fallback_cb'    => 'rammerlabs_aurora_fallback_menu',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="rl-header__actions">
			<?php rammerlabs_aurora_theme_toggle(); ?>
			<?php if ( function_exists( 'rammerlabs_aurora_header_cart' ) ) { rammerlabs_aurora_header_cart(); } ?>
			<a href="<?php echo esc_url( get_theme_mod( 'rl_cta_url', '#contact' ) ); ?>" class="rl-btn rl-btn--primary rl-btn--sm">
				<?php echo esc_html( get_theme_mod( 'rl_cta_text', __( 'Get a Quote', 'rammerlabs-aurora' ) ) ); ?>
			</a>
			<button class="rl-nav-toggle" id="rl-nav-toggle" aria-label="<?php esc_attr_e( 'Toggle menu', 'rammerlabs-aurora' ); ?>" aria-expanded="false">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</div>
</header>

<main class="rl-main" id="rl-main">
