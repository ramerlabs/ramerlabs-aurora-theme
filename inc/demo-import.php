<?php
/**
 * One-click demo content importer.
 *
 * @package RamerLabs_Aurora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add demo import admin page.
 */
function rammerlabs_aurora_demo_import_menu() {
	add_theme_page(
		__( 'Import Demo Content', 'rammerlabs-aurora' ),
		__( 'Import Demo', 'rammerlabs-aurora' ),
		'manage_options',
		'ramerlabs-demo-import',
		'rammerlabs_aurora_demo_import_page'
	);
}
add_action( 'admin_menu', 'rammerlabs_aurora_demo_import_menu' );

/**
 * Render demo import page.
 */
function rammerlabs_aurora_demo_import_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$imported = false;
	$error    = '';

	if ( isset( $_POST['rl_import_demo'] ) && check_admin_referer( 'rl_import_demo_action' ) ) {
		$result = rammerlabs_aurora_run_demo_import();
		if ( is_wp_error( $result ) ) {
			$error = $result->get_error_message();
		} else {
			$imported = true;
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'RamerLabs Aurora — Import Demo Content', 'rammerlabs-aurora' ); ?></h1>

		<?php if ( $imported ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo content imported successfully! Visit your site to see the result.', 'rammerlabs-aurora' ); ?></p></div>
		<?php endif; ?>

		<?php if ( $error ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $error ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:680px;padding:20px;margin-top:20px;">
			<h2><?php esc_html_e( 'One-Click Demo Import', 'rammerlabs-aurora' ); ?></h2>
			<p><?php esc_html_e( 'This will create demo pages, blog posts, navigation menus, and configure your homepage to match the RamerLabs Aurora design.', 'rammerlabs-aurora' ); ?></p>
			<ul style="list-style:disc;margin-left:20px;">
				<li><?php esc_html_e( 'Homepage with SaaS layout', 'rammerlabs-aurora' ); ?></li>
				<li><?php esc_html_e( 'About, Services, Contact, Shop, License Verification pages', 'rammerlabs-aurora' ); ?></li>
				<li><?php esc_html_e( 'Sample blog posts', 'rammerlabs-aurora' ); ?></li>
				<li><?php esc_html_e( 'Primary & footer navigation menus', 'rammerlabs-aurora' ); ?></li>
				<li><?php esc_html_e( 'WooCommerce shop page assignment (if WooCommerce is active)', 'rammerlabs-aurora' ); ?></li>
			</ul>
			<form method="post">
				<?php wp_nonce_field( 'rl_import_demo_action' ); ?>
				<p>
					<button type="submit" name="rl_import_demo" class="button button-primary button-hero">
						<?php esc_html_e( 'Import Demo Content', 'rammerlabs-aurora' ); ?>
					</button>
				</p>
			</form>
		</div>

		<div class="card" style="max-width:680px;padding:20px;margin-top:20px;">
			<h2><?php esc_html_e( 'Manual XML Import', 'rammerlabs-aurora' ); ?></h2>
			<p>
				<?php
				printf(
					/* translators: %s: path to demo XML file */
					esc_html__( 'Alternatively, use Tools → Import → WordPress and upload: %s', 'rammerlabs-aurora' ),
					'<code>demo-content/demo-content.xml</code>'
				);
				?>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Run the full demo import.
 *
 * @return true|WP_Error
 */
function rammerlabs_aurora_run_demo_import() {
	$home_id = rammerlabs_aurora_get_or_create_page(
		'home',
		__( 'Home', 'rammerlabs-aurora' ),
		''
	);

	if ( ! $home_id ) {
		return new WP_Error( 'rl_import_fail', __( 'Could not create homepage.', 'rammerlabs-aurora' ) );
	}

	$pages = array(
		'about' => array(
			'title'   => __( 'About Us', 'rammerlabs-aurora' ),
			'content' => rammerlabs_aurora_about_content(),
		),
		'services' => array(
			'title'   => __( 'Services', 'rammerlabs-aurora' ),
			'content' => rammerlabs_aurora_services_content(),
		),
		'contact' => array(
			'title'   => __( 'Contact', 'rammerlabs-aurora' ),
			'content' => rammerlabs_aurora_contact_content(),
		),
		'privacy-policy' => array(
			'title'   => __( 'Privacy Policy', 'rammerlabs-aurora' ),
			'content' => rammerlabs_aurora_privacy_content(),
		),
		'shop' => array(
			'title'   => __( 'Shop', 'rammerlabs-aurora' ),
			'content' => rammerlabs_aurora_shop_page_content(),
		),
		'license-verify' => array(
			'title'    => __( 'License Verification', 'rammerlabs-aurora' ),
			'content'  => rammerlabs_aurora_license_page_content(),
			'template' => 'page-templates/license-verify.php',
		),
	);

	$page_ids = array( 'home' => $home_id );

	foreach ( $pages as $slug => $page ) {
		$template = isset( $page['template'] ) ? $page['template'] : '';
		$id       = rammerlabs_aurora_get_or_create_page( $slug, $page['title'], $page['content'], $template );
		if ( $id ) {
			$page_ids[ $slug ] = $id;
		}
	}

	rammerlabs_aurora_configure_woocommerce( $page_ids );

	rammerlabs_aurora_create_demo_posts();
	rammerlabs_aurora_setup_menus( $page_ids );
	rammerlabs_aurora_configure_reading( $home_id );
	rammerlabs_aurora_set_demo_customizer();

	return true;
}

/**
 * Get existing page by slug or create new.
 *
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Page content.
 * @return int|false
 */
function rammerlabs_aurora_get_or_create_page( $slug, $title, $content, $template = '' ) {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		if ( $template ) {
			update_post_meta( $existing->ID, '_wp_page_template', $template );
		}
		return $existing->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
			'post_status'  => 'publish',
			'post_type'    => 'page',
		)
	);

	if ( $page_id && $template ) {
		update_post_meta( $page_id, '_wp_page_template', $template );
	}

	return $page_id;
}

/**
 * Check whether a post or page exists by title.
 *
 * @param string $title Post title.
 * @param string $type  Post type.
 * @return bool
 */
function rammerlabs_aurora_post_exists_by_title( $title, $type = 'post' ) {
	$existing = get_posts(
		array(
			'post_type'              => $type,
			'title'                  => $title,
			'post_status'            => 'any',
			'posts_per_page'         => 1,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	return ! empty( $existing );
}

/**
 * Create demo blog posts.
 */
function rammerlabs_aurora_create_demo_posts() {
	$posts = array(
		array(
			'title'   => __( 'How Custom WordPress Plugins Accelerate E-Commerce Growth', 'rammerlabs-aurora' ),
			'content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Discover how tailored WooCommerce extensions can automate inventory, licensing, and checkout flows — saving hours of manual work every week.', 'rammerlabs-aurora' ) . '</p><!-- /wp:paragraph -->',
		),
		array(
			'title'   => __( 'Building Scalable License Management Systems', 'rammerlabs-aurora' ),
			'content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Learn the architecture behind secure, instant license key delivery for digital product stores.', 'rammerlabs-aurora' ) . '</p><!-- /wp:paragraph -->',
		),
		array(
			'title'   => __( '5 Signs Your Business Needs Custom Software', 'rammerlabs-aurora' ),
			'content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Off-the-shelf tools have limits. Here are the telltale signs it is time to invest in a bespoke solution.', 'rammerlabs-aurora' ) . '</p><!-- /wp:paragraph -->',
		),
	);

	foreach ( $posts as $post ) {
		if ( rammerlabs_aurora_post_exists_by_title( $post['title'], 'post' ) ) {
			continue;
		}

		wp_insert_post(
			array(
				'post_title'   => $post['title'],
				'post_content' => $post['content'],
				'post_status'  => 'publish',
				'post_type'    => 'post',
			)
		);
	}
}

/**
 * Setup navigation menus.
 *
 * @param array $page_ids Map of slug => page ID.
 */
function rammerlabs_aurora_setup_menus( $page_ids ) {
	$primary_menu_id = wp_create_nav_menu( 'Primary Menu' );
	$footer_menu_id  = wp_create_nav_menu( 'Footer Menu' );

	if ( is_wp_error( $primary_menu_id ) ) {
		$menus = wp_get_nav_menus();
		foreach ( $menus as $menu ) {
			if ( 'Primary Menu' === $menu->name ) {
				$primary_menu_id = $menu->term_id;
			}
			if ( 'Footer Menu' === $menu->name ) {
				$footer_menu_id = $menu->term_id;
			}
		}
	}

	$primary_items = array(
		array( 'title' => __( 'Features', 'rammerlabs-aurora' ), 'url' => home_url( '/#features' ) ),
		array( 'title' => __( 'Services', 'rammerlabs-aurora' ), 'url' => get_permalink( isset( $page_ids['services'] ) ? $page_ids['services'] : 0 ) ),
		array( 'title' => __( 'Testimonials', 'rammerlabs-aurora' ), 'url' => home_url( '/#testimonials' ) ),
		array( 'title' => __( 'Shop', 'rammerlabs-aurora' ), 'url' => get_permalink( isset( $page_ids['shop'] ) ? $page_ids['shop'] : 0 ) ),
		array( 'title' => __( 'Contact', 'rammerlabs-aurora' ), 'url' => get_permalink( isset( $page_ids['contact'] ) ? $page_ids['contact'] : 0 ) ),
	);

	foreach ( $primary_items as $item ) {
		if ( ! $item['url'] ) {
			continue;
		}
		wp_update_nav_menu_item(
			$primary_menu_id,
			0,
			array(
				'menu-item-title'  => $item['title'],
				'menu-item-url'    => $item['url'],
				'menu-item-status' => 'publish',
			)
		);
	}

	$footer_items = array(
		array( 'title' => __( 'Home', 'rammerlabs-aurora' ), 'url' => home_url( '/' ) ),
		array( 'title' => __( 'About', 'rammerlabs-aurora' ), 'url' => get_permalink( isset( $page_ids['about'] ) ? $page_ids['about'] : 0 ) ),
		array( 'title' => __( 'Privacy Policy', 'rammerlabs-aurora' ), 'url' => get_permalink( isset( $page_ids['privacy-policy'] ) ? $page_ids['privacy-policy'] : 0 ) ),
		array( 'title' => __( 'Contact', 'rammerlabs-aurora' ), 'url' => get_permalink( isset( $page_ids['contact'] ) ? $page_ids['contact'] : 0 ) ),
	);

	foreach ( $footer_items as $item ) {
		if ( ! $item['url'] ) {
			continue;
		}
		wp_update_nav_menu_item(
			$footer_menu_id,
			0,
			array(
				'menu-item-title'  => $item['title'],
				'menu-item-url'    => $item['url'],
				'menu-item-status' => 'publish',
			)
		);
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = (int) $primary_menu_id;
	$locations['footer']  = (int) $footer_menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Configure reading settings.
 *
 * @param int $home_id Homepage ID.
 */
function rammerlabs_aurora_configure_reading( $home_id ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );

	$blog_page = get_page_by_path( 'blog' );
	if ( ! $blog_page ) {
		$blog_id = wp_insert_post(
			array(
				'post_title'  => __( 'Blog', 'rammerlabs-aurora' ),
				'post_name'   => 'blog',
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);
		update_option( 'page_for_posts', $blog_id );
	} else {
		update_option( 'page_for_posts', $blog_page->ID );
	}
}

/**
 * Set default customizer values.
 */
function rammerlabs_aurora_set_demo_customizer() {
	$defaults = array(
		'rl_hero_badge'              => 'Custom Software Development',
		'rl_hero_title'              => 'We Build Software That Empowers Your Business',
		'rl_hero_subtitle'           => 'From powerful WordPress plugins to tailored web and mobile applications, we transform your unique ideas into robust, scalable digital solutions.',
		'rl_hero_cta_primary_text'   => 'Get a Quote',
		'rl_hero_cta_primary_url'    => home_url( '/contact/' ),
		'rl_hero_cta_secondary_text' => 'Shop',
		'rl_hero_cta_secondary_url'  => home_url( '/shop/' ),
		'rl_cta_text'                => 'Get a Quote',
		'rl_cta_url'                 => 'mailto:hello@ramerlabs.com',
		'rl_cta_section_title'       => 'Ready to Build Your Custom Solution?',
		'rl_cta_section_desc'        => 'Let\'s turn your technical challenges into clean, high-performance code. Whether you need a specialized WordPress plugin or a complete web application, Ramer Labs is here to build it.',
		'rl_contact_email'           => 'hello@ramerlabs.com',
		'rl_footer_tagline'          => 'Next-generation digital solutions for modern businesses.',
		'rl_license_form_url'        => home_url( '/license-verify/' ),
	);

	foreach ( $defaults as $key => $value ) {
		if ( ! get_theme_mod( $key ) ) {
			set_theme_mod( $key, $value );
		}
	}
}

/**
 * About page content.
 */
function rammerlabs_aurora_about_content() {
	return '<!-- wp:heading --><h2>About Ramer Labs</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Ramer Labs is a software development company specializing in custom WordPress plugins, web applications, and digital solutions that help businesses scale.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>We combine deep technical expertise with a client-centric approach to deliver production-ready software on time and on budget.</p><!-- /wp:paragraph -->';
}

/**
 * Services page content.
 */
function rammerlabs_aurora_services_content() {
	return '<!-- wp:heading --><h2>Our Services</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li>Custom WordPress Plugin Development</li><li>WooCommerce Extensions &amp; Payment Gateways</li><li>License Management Systems</li><li>Full-Stack Web Applications</li><li>Performance Optimization &amp; Code Audits</li></ul><!-- /wp:list -->';
}

/**
 * Contact page content.
 */
function rammerlabs_aurora_contact_content() {
	return '<!-- wp:heading --><h2>Get in Touch</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Ready to discuss your project? Email us at <a href="mailto:hello@ramerlabs.com">hello@ramerlabs.com</a> and we\'ll get back to you within 24 hours.</p><!-- /wp:paragraph -->';
}

/**
 * Privacy policy content.
 */
function rammerlabs_aurora_privacy_content() {
	return '<!-- wp:heading --><h2>Privacy Policy</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Your privacy is important to us. This policy outlines how Ramer Labs collects, uses, and protects your personal information.</p><!-- /wp:paragraph -->';
}

/**
 * License verification page content.
 */
function rammerlabs_aurora_license_page_content() {
	return '<!-- wp:paragraph --><p>' . esc_html__( 'Enter your license key and purchase email to check your license status. For assistance, contact hello@ramerlabs.com.', 'rammerlabs-aurora' ) . '</p><!-- /wp:paragraph -->';
}

/**
 * Shop page content.
 */
function rammerlabs_aurora_shop_page_content() {
	if ( class_exists( 'WooCommerce' ) ) {
		return '';
	}

	return '<!-- wp:paragraph --><p>' . esc_html__( 'Browse our WordPress plugins and software products. Install WooCommerce to enable the product catalog.', 'rammerlabs-aurora' ) . '</p><!-- /wp:paragraph -->';
}

/**
 * Configure WooCommerce pages after demo import.
 *
 * @param array $page_ids Map of slug => page ID.
 */
function rammerlabs_aurora_configure_woocommerce( $page_ids ) {
	if ( ! class_exists( 'WooCommerce' ) || empty( $page_ids['shop'] ) ) {
		return;
	}

	update_option( 'woocommerce_shop_page_id', $page_ids['shop'] );
}
