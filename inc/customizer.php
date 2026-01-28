<?php
/**
 * Customizer additions
 *
 * @package Technoforge
 */

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function technoforge_customize_partial_blogname() {
    bloginfo('name');
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function technoforge_customize_partial_blogdescription() {
    bloginfo('description');
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function technoforge_customize_preview_js() {
    wp_enqueue_script('technoforge-customizer', get_template_directory_uri() . '/assets/js/customizer.js', array('customize-preview'), TECHNOFORGE_VERSION, true);
}
add_action('customize_preview_init', 'technoforge_customize_preview_js');
