<?php
/**
 * License verification section (static UI only — no plugin integration).
 *
 * @package RamerLabs_Aurora
 */

$license_url = get_theme_mod( 'rl_license_form_url', home_url( '/license-verify/' ) );
?>
<section class="rl-section" id="license">
	<div class="rl-container">
		<div class="rl-license-card">
			<div class="rl-license-card__info">
				<span class="rl-badge rl-badge--muted"><?php esc_html_e( 'RamerLabs', 'rammerlabs-aurora' ); ?></span>
				<h2 class="rl-license-card__title"><?php esc_html_e( 'License Verification', 'rammerlabs-aurora' ); ?></h2>
				<p class="rl-license-card__desc">
					<?php esc_html_e( 'Enter your license key and purchase email to view status and activation details.', 'rammerlabs-aurora' ); ?>
				</p>
			</div>

			<div class="rl-license-fallback">
				<p><?php esc_html_e( 'Verify your software license on our dedicated license page.', 'rammerlabs-aurora' ); ?></p>
				<a href="<?php echo esc_url( $license_url ); ?>" class="rl-btn rl-btn--primary rl-btn--full">
					<?php esc_html_e( 'Verify License', 'rammerlabs-aurora' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
