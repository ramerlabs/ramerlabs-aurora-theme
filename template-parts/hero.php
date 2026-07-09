<?php
/**
 * Hero section.
 *
 * @package RamerLabs_Aurora
 */
?>
<section class="rl-hero">
	<div class="rl-hero__bg" aria-hidden="true"></div>
	<div class="rl-container rl-hero__inner">
		<div class="rl-hero__content">
			<span class="rl-badge"><?php echo esc_html( get_theme_mod( 'rl_hero_badge', __( 'Custom Software Development', 'rammerlabs-aurora' ) ) ); ?></span>
			<h1 class="rl-hero__title">
				<?php echo esc_html( get_theme_mod( 'rl_hero_title', __( 'We Build Software That Empowers Your Business', 'rammerlabs-aurora' ) ) ); ?>
			</h1>
			<p class="rl-hero__subtitle">
				<?php echo esc_html( get_theme_mod( 'rl_hero_subtitle', __( 'From powerful WordPress plugins to tailored web and mobile applications, we transform your unique ideas into robust, scalable digital solutions.', 'rammerlabs-aurora' ) ) ); ?>
			</p>
			<div class="rl-hero__actions">
				<a href="<?php echo esc_url( get_theme_mod( 'rl_hero_cta_primary_url', '#contact' ) ); ?>" class="rl-btn rl-btn--primary rl-btn--lg">
					<?php echo esc_html( get_theme_mod( 'rl_hero_cta_primary_text', __( 'Get a Quote', 'rammerlabs-aurora' ) ) ); ?>
				</a>
				<a href="<?php echo esc_url( get_theme_mod( 'rl_hero_cta_secondary_url', '/shop' ) ); ?>" class="rl-btn rl-btn--ghost rl-btn--lg">
					<?php echo esc_html( get_theme_mod( 'rl_hero_cta_secondary_text', __( 'Shop', 'rammerlabs-aurora' ) ) ); ?>
				</a>
			</div>
		</div>

		<div class="rl-hero__visual">
			<div class="rl-dashboard-card">
				<div class="rl-dashboard-card__header">
					<span class="rl-dot rl-dot--red"></span>
					<span class="rl-dot rl-dot--yellow"></span>
					<span class="rl-dot rl-dot--green"></span>
					<span class="rl-dashboard-card__title"><?php esc_html_e( 'RamerLabs Dashboard', 'rammerlabs-aurora' ); ?></span>
				</div>
				<div class="rl-dashboard-card__body">
					<div class="rl-metric">
						<span class="rl-metric__label"><?php esc_html_e( 'Active Licenses', 'rammerlabs-aurora' ); ?></span>
						<span class="rl-metric__value">2,847</span>
					</div>
					<div class="rl-metric">
						<span class="rl-metric__label"><?php esc_html_e( 'Deployments', 'rammerlabs-aurora' ); ?></span>
						<span class="rl-metric__value">156</span>
					</div>
					<div class="rl-chart" aria-hidden="true">
						<div class="rl-chart__bar" style="height:40%"></div>
						<div class="rl-chart__bar" style="height:65%"></div>
						<div class="rl-chart__bar" style="height:45%"></div>
						<div class="rl-chart__bar" style="height:80%"></div>
						<div class="rl-chart__bar" style="height:55%"></div>
						<div class="rl-chart__bar" style="height:90%"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
