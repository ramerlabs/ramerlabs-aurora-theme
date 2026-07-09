<?php
/**
 * Footer template.
 *
 * @package RamerLabs_Aurora
 */
?>
</main>

<footer class="rl-footer">
	<div class="rl-container">
		<div class="rl-footer__grid">
			<div class="rl-footer__brand">
				<?php rammerlabs_aurora_the_logo( 'rl-logo--footer' ); ?>
				<p class="rl-footer__tagline">
					<?php echo esc_html( get_theme_mod( 'rl_footer_tagline', __( 'Next-generation digital solutions for modern businesses.', 'rammerlabs-aurora' ) ) ); ?>
				</p>
			</div>

			<div class="rl-footer__links">
				<h4><?php esc_html_e( 'Company', 'rammerlabs-aurora' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'rl-footer__menu',
						'fallback_cb'    => 'rammerlabs_aurora_footer_fallback_menu',
						'depth'          => 1,
					)
				);
				?>
			</div>

			<div class="rl-footer__contact">
				<h4><?php esc_html_e( 'Get in Touch', 'rammerlabs-aurora' ); ?></h4>
				<p>
					<a href="mailto:<?php echo esc_attr( get_theme_mod( 'rl_contact_email', 'hello@ramerlabs.com' ) ); ?>">
						<?php echo esc_html( get_theme_mod( 'rl_contact_email', 'hello@ramerlabs.com' ) ); ?>
					</a>
				</p>
			</div>
		</div>

		<div class="rl-footer__bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'rammerlabs-aurora' ); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
