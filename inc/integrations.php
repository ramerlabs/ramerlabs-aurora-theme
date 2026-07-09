<?php
/**
 * WooCommerce integration for RamerLabs Aurora theme.
 *
 * @package RamerLabs_Aurora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if WooCommerce is active.
 *
 * @return bool
 */
function rammerlabs_aurora_has_woocommerce() {
	return class_exists( 'WooCommerce' ) && function_exists( 'WC' );
}

/**
 * Add WooCommerce theme support.
 */
function rammerlabs_aurora_woocommerce_setup() {
	if ( ! rammerlabs_aurora_has_woocommerce() ) {
		return;
	}

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'rammerlabs_aurora_woocommerce_setup', 20 );

/**
 * Enqueue WooCommerce styles.
 */
function rammerlabs_aurora_integration_assets() {
	if ( ! rammerlabs_aurora_has_woocommerce() ) {
		return;
	}

	$deps = array( 'ramerlabs-saas-main' );
	if ( wp_style_is( 'woocommerce-general', 'registered' ) ) {
		$deps[] = 'woocommerce-general';
	}

	wp_enqueue_style(
		'ramerlabs-saas-woocommerce',
		RAMERLABS_AURORA_URI . '/assets/css/woocommerce.css',
		$deps,
		RAMERLABS_AURORA_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'rammerlabs_aurora_integration_assets', 25 );

/**
 * Add shop cart link to header.
 */
function rammerlabs_aurora_header_cart() {
	if ( ! rammerlabs_aurora_has_woocommerce() || ! function_exists( 'wc_get_cart_url' ) ) {
		return;
	}

	$cart_count = 0;
	$wc         = WC();

	if ( $wc && isset( $wc->cart ) && is_object( $wc->cart ) && method_exists( $wc->cart, 'get_cart_contents_count' ) ) {
		$cart_count = (int) $wc->cart->get_cart_contents_count();
	}
	?>
	<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="rl-cart-link" aria-label="<?php esc_attr_e( 'View cart', 'rammerlabs-aurora' ); ?>">
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
			<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
			<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
		</svg>
		<?php if ( $cart_count > 0 ) : ?>
			<span class="rl-cart-count"><?php echo esc_html( (string) $cart_count ); ?></span>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * Declare HPOS compatibility when WooCommerce is available.
 */
function rammerlabs_aurora_wc_hpos_compatibility() {
	if ( ! class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		return;
	}

	$theme_file = RAMERLABS_AURORA_DIR . '/style.css';
	if ( ! is_readable( $theme_file ) ) {
		return;
	}

	\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
		'custom_order_tables',
		$theme_file,
		true
	);
}
add_action( 'before_woocommerce_init', 'rammerlabs_aurora_wc_hpos_compatibility' );
