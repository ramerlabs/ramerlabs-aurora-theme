<?php
/**
 * CTA section.
 *
 * @package RamerLabs_Aurora
 */
?>
<section class="rl-cta" id="contact">
	<div class="rl-container">
		<div class="rl-cta__inner">
			<h2 class="rl-cta__title">
				<?php echo esc_html( get_theme_mod( 'rl_cta_section_title', __( 'Ready to Build Your Custom Solution?', 'rammerlabs-aurora' ) ) ); ?>
			</h2>
			<p class="rl-cta__desc">
				<?php echo esc_html( get_theme_mod( 'rl_cta_section_desc', __( 'Let\'s turn your technical challenges into clean, high-performance code. Whether you need a specialized WordPress plugin or a complete web application, Ramer Labs is here to build it.', 'rammerlabs-aurora' ) ) ); ?>
			</p>
			<a href="<?php echo esc_url( get_theme_mod( 'rl_cta_url', 'mailto:hello@ramerlabs.com' ) ); ?>" class="rl-btn rl-btn--white rl-btn--lg">
				<?php echo esc_html( get_theme_mod( 'rl_cta_text', __( 'Get a Quote', 'rammerlabs-aurora' ) ) ); ?>
			</a>
		</div>
	</div>
</section>
