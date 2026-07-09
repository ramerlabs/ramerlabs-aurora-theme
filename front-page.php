<?php
/**
 * Front page template.
 *
 * @package RamerLabs_Aurora
 */

get_header();
?>

<?php get_template_part( 'template-parts/hero' ); ?>
<?php get_template_part( 'template-parts/stats' ); ?>
<?php get_template_part( 'template-parts/features' ); ?>
<?php get_template_part( 'template-parts/services' ); ?>
<?php get_template_part( 'template-parts/license-verify' ); ?>
<?php get_template_part( 'template-parts/testimonials' ); ?>
<?php get_template_part( 'template-parts/cta' ); ?>

<?php
get_footer();
