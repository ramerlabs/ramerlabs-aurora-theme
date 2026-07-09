<?php
/**
 * Services section.
 *
 * @package RamerLabs_Aurora
 */

$services = array(
	array(
		'title' => __( 'WordPress Plugins', 'rammerlabs-aurora' ),
		'desc'  => __( 'Custom plugins for WooCommerce, membership sites, license management, and payment gateways.', 'rammerlabs-aurora' ),
		'tags'  => array( 'WooCommerce', 'Licensing', 'Payments' ),
	),
	array(
		'title' => __( 'Web Applications', 'rammerlabs-aurora' ),
		'desc'  => __( 'Full-stack web apps with modern frameworks, APIs, and cloud-native architecture.', 'rammerlabs-aurora' ),
		'tags'  => array( 'React', 'Node.js', 'API' ),
	),
	array(
		'title' => __( 'Mobile Solutions', 'rammerlabs-aurora' ),
		'desc'  => __( 'Cross-platform mobile apps that connect seamlessly with your existing systems.', 'rammerlabs-aurora' ),
		'tags'  => array( 'iOS', 'Android', 'PWA' ),
	),
	array(
		'title' => __( 'Performance Optimization', 'rammerlabs-aurora' ),
		'desc'  => __( 'Speed audits, code refactoring, and infrastructure tuning for peak performance.', 'rammerlabs-aurora' ),
		'tags'  => array( 'CDN', 'Caching', 'Core Web Vitals' ),
	),
);
?>
<section class="rl-section rl-section--alt" id="services">
	<div class="rl-container">
		<div class="rl-section-header">
			<span class="rl-badge rl-badge--muted"><?php esc_html_e( 'Our Services', 'rammerlabs-aurora' ); ?></span>
			<h2 class="rl-section-header__title"><?php esc_html_e( 'End-to-End Software Solutions', 'rammerlabs-aurora' ); ?></h2>
		</div>

		<div class="rl-service-grid">
			<?php foreach ( $services as $service ) : ?>
				<div class="rl-service-card">
					<h3 class="rl-service-card__title"><?php echo esc_html( $service['title'] ); ?></h3>
					<p class="rl-service-card__desc"><?php echo esc_html( $service['desc'] ); ?></p>
					<div class="rl-service-card__tags">
						<?php foreach ( $service['tags'] as $tag ) : ?>
							<span class="rl-tag"><?php echo esc_html( $tag ); ?></span>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
