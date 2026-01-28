/**
 * Technoforge Theme Customizer JavaScript
 *
 * @package Technoforge
 */

(function ($) {
    'use strict';

    /**
     * Live preview for theme customizer
     */
    wp.customize('technoforge_hero_title', function (value) {
        value.bind(function (newval) {
            $('.hero h1').text(newval);
        });
    });

    wp.customize('technoforge_hero_subtitle', function (value) {
        value.bind(function (newval) {
            $('.hero p').text(newval);
        });
    });

    wp.customize('technoforge_hero_button_text', function (value) {
        value.bind(function (newval) {
            $('.hero-actions .btn-primary').contents().first().replaceWith(newval);
        });
    });

    wp.customize('technoforge_phone', function (value) {
        value.bind(function (newval) {
            $('.footer-contacts .fa-phone').siblings('a').text(newval);
        });
    });

    wp.customize('technoforge_email', function (value) {
        value.bind(function (newval) {
            $('.footer-contacts .fa-envelope').siblings('a').text(newval);
        });
    });

    wp.customize('technoforge_address', function (value) {
        value.bind(function (newval) {
            $('.footer-contacts .fa-map-marker-alt').siblings('span').text(newval);
        });
    });

})(jQuery);
