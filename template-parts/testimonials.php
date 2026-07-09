<?php
/**
 * Testimonials section.
 *
 * @package RamerLabs_Aurora
 */

$testimonials = array(
	array(
		'quote' => __( 'Ramer Labs built a custom WordPress plugin that completely automated our inventory syncing. What used to take our team hours every day now happens instantly in the background.', 'rammerlabs-aurora' ),
		'name'  => 'Marcus Vance',
		'role'  => 'Operations Director, SyncMedia',
		'image' => 'marcus-vance.jpg',
	),
	array(
		'quote' => __( 'We needed a highly specialized checkout feature for our WooCommerce store that generic plugins couldn\'t handle. They engineered the perfect solution from scratch.', 'rammerlabs-aurora' ),
		'name'  => 'Elena Rostova',
		'role'  => 'E-commerce Manager, Bloom & Co.',
		'image' => 'elena-rostova.jpg',
	),
	array(
		'quote' => __( 'They optimized our existing plugins, drastically reducing our site\'s loading time. Our conversion rates went up almost immediately after launch.', 'rammerlabs-aurora' ),
		'name'  => 'David Choi',
		'role'  => 'Founder, NexaDigital',
		'image' => 'david-choi.jpg',
	),
	array(
		'quote' => __( 'Ramer Labs took our complex app idea and turned it into a fully functional, sleek web application with better ways to optimize the user workflow.', 'rammerlabs-aurora' ),
		'name'  => 'Sarah Jenkins',
		'role'  => 'Product Owner, TechHive',
		'image' => 'sarah-jenkins.jpg',
	),
	array(
		'quote' => __( 'The instant license key delivery feature they implemented for our digital product site works flawlessly. Top-tier backend expertise.', 'rammerlabs-aurora' ),
		'name'  => 'Liam Fletcher',
		'role'  => 'Creator, PixelCraft Tools',
		'image' => 'liam-fletcher.jpg',
	),
	array(
		'quote' => __( 'Finding a developer who writes robust, secure code while keeping deadlines is rare. Ramer Labs delivered our custom portal ahead of schedule.', 'rammerlabs-aurora' ),
		'name'  => 'Amanda Ross',
		'role'  => 'CTO, Vanguard Solutions',
		'image' => 'amanda-ross.jpg',
	),
);
?>
<section class="rl-section rl-section--alt" id="testimonials">
	<div class="rl-container">
		<div class="rl-section-header">
			<span class="rl-badge rl-badge--muted"><?php esc_html_e( 'Stories by our customers', 'rammerlabs-aurora' ); ?></span>
			<h2 class="rl-section-header__title"><?php esc_html_e( 'Customer Testimonials', 'rammerlabs-aurora' ); ?></h2>
			<p class="rl-section-header__desc">
				<?php esc_html_e( 'See how businesses, creators, and developers scale their workflows using our custom software and WordPress solutions.', 'rammerlabs-aurora' ); ?>
			</p>
		</div>

		<div class="rl-testimonial-grid">
			<?php foreach ( $testimonials as $testimonial ) : ?>
				<blockquote class="rl-testimonial-card">
					<p class="rl-testimonial-card__quote">&ldquo;<?php echo esc_html( $testimonial['quote'] ); ?>&rdquo;</p>
					<footer class="rl-testimonial-card__author">
						<img
							class="rl-avatar rl-avatar--photo"
							src="<?php echo esc_url( RAMERLABS_AURORA_URI . '/assets/images/testimonials/' . $testimonial['image'] ); ?>"
							alt="<?php echo esc_attr( $testimonial['name'] ); ?>"
							width="48"
							height="48"
							loading="lazy"
						>
						<div>
							<cite class="rl-testimonial-card__name"><?php echo esc_html( $testimonial['name'] ); ?></cite>
							<span class="rl-testimonial-card__role"><?php echo esc_html( $testimonial['role'] ); ?></span>
						</div>
					</footer>
				</blockquote>
			<?php endforeach; ?>
		</div>
	</div>
</section>
