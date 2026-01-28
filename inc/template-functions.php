<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Technoforge
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function technoforge_body_classes($classes) {
    // Adds a class of hfeed to non-singular pages.
    if (!is_singular()) {
        $classes[] = 'hfeed';
    }

    // Adds a class of no-sidebar when there is no sidebar present.
    if (!is_active_sidebar('sidebar-1')) {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter('body_class', 'technoforge_body_classes');

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function technoforge_pingback_header() {
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'technoforge_pingback_header');

/**
 * Remove WooCommerce breadcrumbs
 */
function technoforge_remove_wc_breadcrumbs() {
    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0);
}
add_action('init', 'technoforge_remove_wc_breadcrumbs');

/**
 * Custom excerpt length
 */
function technoforge_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'technoforge_excerpt_length', 999);

/**
 * Custom excerpt more
 */
function technoforge_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'technoforge_excerpt_more');

/**
 * Add login/logout link to menu
 */
function technoforge_add_login_logout_link($items, $args) {
    if ($args->theme_location == 'primary') {
        if (is_user_logged_in()) {
            $items .= '<li><a href="' . esc_url(wp_logout_url(home_url())) . '">' . esc_html__('Вийти', 'technoforge') . '</a></li>';
        } else {
            $items .= '<li><a href="' . esc_url(wp_login_url()) . '">' . esc_html__('Увійти', 'technoforge') . '</a></li>';
        }
    }
    return $items;
}
add_filter('wp_nav_menu_items', 'technoforge_add_login_logout_link', 10, 2);

/**
 * Disable emoji
 */
function technoforge_disable_emoji() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'technoforge_disable_emoji');

/**
 * Remove WordPress version from scripts and styles
 */
function technoforge_remove_version($src) {
    if (strpos($src, 'ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'technoforge_remove_version', 9999);
add_filter('script_loader_src', 'technoforge_remove_version', 9999);

/**
 * Remove recent comments style
 */
function technoforge_remove_recent_comments_style() {
    global $wp_widget_factory;
    remove_action('wp_head', array($wp_widget_factory->widgets['WP_Widget_Recent_Comments'], 'recent_comments_style'));
}
add_action('widgets_init', 'technoforge_remove_recent_comments_style');

/**
 * Remove WordPress default gallery style
 */
add_filter('use_default_gallery_style', '__return_false');

/**
 * Add async/defer attributes to scripts
 */
function technoforge_add_async_defer($tag, $handle) {
    if ('technoforge-main' === $handle) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'technoforge_add_async_defer', 10, 2);

/**
 * Remove jQuery Migrate
 */
function technoforge_remove_jquery_migrate($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];
        if ($script->deps) {
            $script->deps = array_diff($script->deps, array('jquery-migrate'));
        }
    }
}
add_action('wp_default_scripts', 'technoforge_remove_jquery_migrate');
