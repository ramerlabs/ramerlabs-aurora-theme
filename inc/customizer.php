<?php
/**
 * Theme customizer settings.
 *
 * @package RamerLabs_Aurora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function rammerlabs_aurora_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'rl_hero',
		array(
			'title'    => __( 'Hero Section', 'rammerlabs-aurora' ),
			'priority' => 30,
		)
	);

	$hero_fields = array(
		'rl_hero_badge'               => __( 'Badge Text', 'rammerlabs-aurora' ),
		'rl_hero_title'               => __( 'Headline', 'rammerlabs-aurora' ),
		'rl_hero_subtitle'            => __( 'Subtitle', 'rammerlabs-aurora' ),
		'rl_hero_cta_primary_text'    => __( 'Primary Button Text', 'rammerlabs-aurora' ),
		'rl_hero_cta_primary_url'     => __( 'Primary Button URL', 'rammerlabs-aurora' ),
		'rl_hero_cta_secondary_text'  => __( 'Secondary Button Text', 'rammerlabs-aurora' ),
		'rl_hero_cta_secondary_url'   => __( 'Secondary Button URL', 'rammerlabs-aurora' ),
	);

	foreach ( $hero_fields as $id => $label ) {
		$wp_customize->add_setting( $id, array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => 'rl_hero',
			'type'    => 'text',
		) );
	}

	$wp_customize->add_section(
		'rl_cta',
		array(
			'title'    => __( 'Call to Action', 'rammerlabs-aurora' ),
			'priority' => 35,
		)
	);

	$cta_fields = array(
		'rl_cta_text'         => __( 'Button Text', 'rammerlabs-aurora' ),
		'rl_cta_url'          => __( 'Button URL', 'rammerlabs-aurora' ),
		'rl_cta_section_title'=> __( 'Section Title', 'rammerlabs-aurora' ),
		'rl_cta_section_desc' => __( 'Section Description', 'rammerlabs-aurora' ),
	);

	foreach ( $cta_fields as $id => $label ) {
		$wp_customize->add_setting( $id, array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => 'rl_cta',
			'type'    => 'rl_cta_section_desc' === $id ? 'textarea' : 'text',
		) );
	}

	$wp_customize->add_section(
		'rl_contact',
		array(
			'title'    => __( 'Contact & Footer', 'rammerlabs-aurora' ),
			'priority' => 40,
		)
	);

	$wp_customize->add_setting( 'rl_contact_email', array(
		'default'           => 'hello@ramerlabs.com',
		'sanitize_callback' => 'sanitize_email',
	) );
	$wp_customize->add_control( 'rl_contact_email', array(
		'label'   => __( 'Contact Email', 'rammerlabs-aurora' ),
		'section' => 'rl_contact',
		'type'    => 'email',
	) );

	$wp_customize->add_setting( 'rl_footer_tagline', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'rl_footer_tagline', array(
		'label'   => __( 'Footer Tagline', 'rammerlabs-aurora' ),
		'section' => 'rl_contact',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'rl_license_form_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'rl_license_form_url', array(
		'label'   => __( 'License Form URL', 'rammerlabs-aurora' ),
		'section' => 'rl_contact',
		'type'    => 'url',
	) );
}
add_action( 'customize_register', 'rammerlabs_aurora_customize_register' );

/**
 * Fallback primary menu.
 */
function rammerlabs_aurora_fallback_menu() {
	echo '<ul class="rl-nav__list">';
	echo '<li><a href="' . esc_url( home_url( '/#features' ) ) . '">' . esc_html__( 'Features', 'rammerlabs-aurora' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/#services' ) ) . '">' . esc_html__( 'Services', 'rammerlabs-aurora' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/#testimonials' ) ) . '">' . esc_html__( 'Testimonials', 'rammerlabs-aurora' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/shop' ) ) . '">' . esc_html__( 'Shop', 'rammerlabs-aurora' ) . '</a></li>';
	echo '</ul>';
}

/**
 * Fallback footer menu.
 */
function rammerlabs_aurora_footer_fallback_menu() {
	echo '<ul class="rl-footer__menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'rammerlabs-aurora' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/privacy-policy' ) ) . '">' . esc_html__( 'Privacy Policy', 'rammerlabs-aurora' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/#contact' ) ) . '">' . esc_html__( 'Contact', 'rammerlabs-aurora' ) . '</a></li>';
	echo '</ul>';
}
