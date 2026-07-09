<?php
/**
 * RamerLabs Aurora theme functions.
 *
 * @package RamerLabs_Aurora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'RAMERLABS_AURORA_VERSION' ) ) {
	define( 'RAMERLABS_AURORA_VERSION', '1.0.0' );
}

if ( ! defined( 'RAMERLABS_AURORA_DIR' ) ) {
	define( 'RAMERLABS_AURORA_DIR', get_template_directory() );
}

if ( ! defined( 'RAMERLABS_AURORA_URI' ) ) {
	define( 'RAMERLABS_AURORA_URI', get_template_directory_uri() );
}

/**
 * Safely load theme include files.
 */
function rammerlabs_aurora_load_includes() {
	$files = array(
		'/inc/template-tags.php',
		'/inc/customizer.php',
		'/inc/integrations.php',
	);

	if ( is_admin() ) {
		$files[] = '/inc/demo-import.php';
	}

	foreach ( $files as $file ) {
		$path = RAMERLABS_AURORA_DIR . $file;
		if ( is_readable( $path ) ) {
			require_once $path;
		}
	}
}
rammerlabs_aurora_load_includes();

/**
 * Theme setup.
 */
function rammerlabs_aurora_setup() {
	load_theme_textdomain( 'rammerlabs-aurora', RAMERLABS_AURORA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'rammerlabs-aurora' ),
		'footer'  => __( 'Footer Menu', 'rammerlabs-aurora' ),
	) );
}
add_action( 'after_setup_theme', 'rammerlabs_aurora_setup' );

/**
 * Enqueue scripts and styles.
 */
function rammerlabs_aurora_scripts() {
	wp_enqueue_style(
		'rammerlabs-aurora-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'rammerlabs-aurora-main',
		RAMERLABS_AURORA_URI . '/assets/css/main.css',
		array( 'rammerlabs-aurora-fonts' ),
		RAMERLABS_AURORA_VERSION
	);

	wp_enqueue_script(
		'rammerlabs-aurora-main',
		RAMERLABS_AURORA_URI . '/assets/js/main.js',
		array(),
		RAMERLABS_AURORA_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'rammerlabs_aurora_scripts' );

/**
 * Register block pattern category.
 */
function rammerlabs_aurora_register_pattern_category() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	if ( class_exists( 'WP_Block_Pattern_Categories_Registry' ) ) {
		$registry = WP_Block_Pattern_Categories_Registry::get_instance();
		if ( ! $registry->is_registered( 'ramerlabs-aurora' ) ) {
			register_block_pattern_category(
				'ramerlabs-aurora',
				array( 'label' => __( 'RamerLabs Aurora', 'rammerlabs-aurora' ) )
			);
		}
	} else {
		register_block_pattern_category(
			'ramerlabs-aurora',
			array( 'label' => __( 'RamerLabs Aurora', 'rammerlabs-aurora' ) )
		);
	}
}
add_action( 'init', 'rammerlabs_aurora_register_pattern_category' );

/**
 * Body classes.
 */
function rammerlabs_aurora_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'rl-front-page';
	}

	$classes[] = 'rl-theme-aurora';

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$classes[] = 'rl-account-page';
	}
	return $classes;
}
add_filter( 'body_class', 'rammerlabs_aurora_body_classes' );

/**
 * Custom excerpt length.
 */
function rammerlabs_aurora_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'rammerlabs_aurora_excerpt_length' );

/**
 * Output theme favicon tags matching the RamerLabs logo.
 */
function rammerlabs_aurora_favicon_tags() {
	$icon_uri = RAMERLABS_AURORA_URI . '/assets/images/';

	echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( $icon_uri . 'favicon.svg' ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $icon_uri . 'favicon-32.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $icon_uri . 'apple-touch-icon.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'rammerlabs_aurora_favicon_tags', 5 );

/**
 * Use theme favicon for WordPress site icon when none is set.
 *
 * @param string $url     Site icon URL.
 * @param int    $size    Icon size.
 * @param int    $blog_id Blog ID.
 * @return string
 */
function rammerlabs_aurora_default_site_icon_url( $url, $size, $blog_id ) {
	if ( ! empty( $url ) ) {
		return $url;
	}

	$map = array(
		180 => 'apple-touch-icon.png',
		32  => 'favicon-32.png',
	);

	$file = isset( $map[ $size ] ) ? $map[ $size ] : 'favicon-32.png';

	return RAMERLABS_AURORA_URI . '/assets/images/' . $file;
}
add_filter( 'get_site_icon_url', 'rammerlabs_aurora_default_site_icon_url', 10, 3 );

/**
 * Add "Edit Homepage" to the admin bar on the static front page.
 *
 * WordPress hides the default "Edit Page" link on the homepage.
 *
 * @param WP_Admin_Bar $wp_admin_bar Admin bar instance.
 */
function rammerlabs_aurora_admin_bar_homepage_links( $wp_admin_bar ) {
	if ( ! is_admin_bar_showing() || ! is_front_page() || ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$page_id = (int) get_option( 'page_on_front' );
	if ( $page_id ) {
		$edit_link = get_edit_post_link( $page_id, 'raw' );
		if ( $edit_link ) {
			$wp_admin_bar->add_node(
				array(
					'id'    => 'edit-homepage',
					'title' => __( 'Edit Homepage', 'rammerlabs-aurora' ),
					'href'  => $edit_link,
					'meta'  => array( 'class' => 'ab-item' ),
				)
			);
		}
	}

	$wp_admin_bar->add_node(
		array(
			'id'    => 'customize-homepage',
			'title' => __( 'Customize Homepage', 'rammerlabs-aurora' ),
			'href'  => admin_url( 'customize.php?autofocus[section]=rl_hero' ),
		)
	);
}
add_action( 'admin_bar_menu', 'rammerlabs_aurora_admin_bar_homepage_links', 81 );
