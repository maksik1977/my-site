/**
 * Technoforge Admin JavaScript
 *
 * @package Technoforge
 */

(function ($) {
    'use strict';

    /**
     * Initialize admin functionality
     */
    $(document).ready(function () {
        // Image upload functionality for customizer
        $('.technoforge-image-upload').on('click', function (e) {
            e.preventDefault();

            var $button = $(this);
            var $input = $button.siblings('input[type="hidden"]');
            var $preview = $button.siblings('.image-preview');

            // Create media frame if it doesn't exist
            if (!window.technoforge_media_frame) {
                window.technoforge_media_frame = wp.media({
                    title: 'Select Image',
                    button: {
                        text: 'Use this image'
                    },
                    multiple: false
                });
            }

            // Open media frame
            window.technoforge_media_frame.open();

            // Handle selection
            window.technoforge_media_frame.on('select', function () {
                var attachment = window.technoforge_media_frame.state().get('selection').first().toJSON();
                
                $input.val(attachment.id);
                $preview.html('<img src="' + attachment.url + '" style="max-width: 100%; height: auto;">');
                $button.text('Change Image');
            });
        });

        // Color picker initialization
        if ($('.technoforge-color-picker').length) {
            $('.technoforge-color-picker').wpColorPicker();
        }
    });

})(jQuery);
