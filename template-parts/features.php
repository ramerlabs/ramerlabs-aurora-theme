<?php
/**
 * Features section.
 *
 * @package RamerLabs_Aurora
 */

$features = array(
	array(
		'icon'  => '⚡',
		'title' => __( 'Instant Key Delivery', 'rammerlabs-aurora' ),
		'desc'  => __( 'Purchase your software or plugin license and receive activation keys in your inbox immediately after checkout.', 'rammerlabs-aurora' ),
	),
	array(
		'icon'  => '🎯',
		'title' => __( 'Client-Centric Approach', 'rammerlabs-aurora' ),
		'desc'  => __( 'We work closely with you from concept to launch, ensuring your technical vision is flawlessly executed.', 'rammerlabs-aurora' ),
	),
	array(
		'icon'  => '🚀',
		'title' => __( 'Ready to Launch', 'rammerlabs-aurora' ),
		'desc'  => __( 'Get fully functional, production-ready software delivered on time, built to scale as your business grows.', 'rammerlabs-aurora' ),
	),
);
?>
<section class="rl-section" id="features">
	<div class="rl-container">
		<div class="rl-section-header">
			<span class="rl-badge rl-badge--muted"><?php esc_html_e( 'Why RamerLabs', 'rammerlabs-aurora' ); ?></span>
			<h2 class="rl-section-header__title"><?php esc_html_e( 'Built for Scale, Designed for You', 'rammerlabs-aurora' ); ?></h2>
			<p class="rl-section-header__desc"><?php esc_html_e( 'Enterprise-grade software development with the agility of a boutique studio.', 'rammerlabs-aurora' ); ?></p>
		</div>

		<div class="rl-feature-grid">
			<?php foreach ( $features as $feature ) : ?>
				<div class="rl-feature-card">
					<div class="rl-feature-card__icon"><?php echo esc_html( $feature['icon'] ); ?></div>
					<h3 class="rl-feature-card__title"><?php echo esc_html( $feature['title'] ); ?></h3>
					<p class="rl-feature-card__desc"><?php echo esc_html( $feature['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
