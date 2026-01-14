<?php

/**
 * Front Page Template
 *
 * @package KMC_Metro_Theme
 */

get_header();
?>

<!-- Hero Slider Section -->
<?php get_template_part('template-parts/homepage/hero', 'slider'); ?>

<!-- Officials Section -->
<?php get_template_part('template-parts/homepage/officials', 'section'); ?>

<!-- Citizen Zone (Services) Section -->
<?php get_template_part('template-parts/homepage/citizen', 'zone'); ?>

<!-- Notices Section -->
<?php get_template_part('template-parts/homepage/notices', 'section'); ?>

<!-- Mobile Apps Section -->
<?php get_template_part('template-parts/homepage/mobile', 'apps'); ?>

<!-- Gallery Section -->
<?php get_template_part('template-parts/homepage/gallery', 'section'); ?>

<?php
get_footer();
