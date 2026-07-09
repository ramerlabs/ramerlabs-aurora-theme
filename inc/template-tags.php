<?php

/**

 * Theme template helpers.

 *

 * @package RamerLabs_Aurora

 */



if ( ! defined( 'ABSPATH' ) ) {

	exit;

}



/**

 * Output the site logo markup.

 *

 * @param string $class_extra Optional extra class names.

 */

function rammerlabs_aurora_the_logo( $class_extra = '' ) {

	$classes = trim( 'rl-logo ' . $class_extra );

	$name    = get_bloginfo( 'name' );

	?>

	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo esc_attr( $classes ); ?>" aria-label="<?php echo esc_attr( $name ); ?>">

		<span class="rl-logo__mark" aria-hidden="true">RL</span>

		<span class="rl-logo__text"><?php echo esc_html( $name ); ?></span>

	</a>

	<?php

}



/**

 * Output the light/dark theme toggle button.

 */

function rammerlabs_aurora_theme_toggle() {

	?>

	<button class="rl-theme-toggle" id="rl-theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Switch to dark mode', 'rammerlabs-aurora' ); ?>" title="<?php esc_attr_e( 'Dark mode', 'rammerlabs-aurora' ); ?>">

		<svg class="rl-theme-toggle__icon rl-theme-toggle__icon--moon" viewBox="0 0 24 24" aria-hidden="true">

			<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>

		</svg>

		<svg class="rl-theme-toggle__icon rl-theme-toggle__icon--sun" viewBox="0 0 24 24" aria-hidden="true">

			<circle cx="12" cy="12" r="5"></circle>

			<line x1="12" y1="1" x2="12" y2="3"></line>

			<line x1="12" y1="21" x2="12" y2="23"></line>

			<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>

			<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>

			<line x1="1" y1="12" x2="3" y2="12"></line>

			<line x1="21" y1="12" x2="23" y2="12"></line>

			<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>

			<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>

		</svg>

	</button>

	<?php

}


