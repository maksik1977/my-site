/**
 * Technoforge Theme JavaScript
 *
 * @package Technoforge
 */

(function ($) {
    'use strict';

    // Theme namespace
    window.Technoforge = window.Technoforge || {};

    /**
     * Initialize theme functionality
     */
    Technoforge.init = function () {
        this.mobileMenu.init();
        this.header.init();
        this.cart.init();
        this.products.init();
        this.checkout.init();
    };

    /**
     * Mobile Menu functionality
     */
    Technoforge.mobileMenu = {
        init: function () {
            this.bindEvents();
        },

        bindEvents: function () {
            var self = this;

            // Open mobile menu
            $('.mobile-menu-btn').on('click', function (e) {
                e.preventDefault();
                self.open();
            });

            // Close mobile menu
            $('.mobile-menu-close, .mobile-menu-overlay').on('click', function (e) {
                e.preventDefault();
                self.close();
            });

            // Close on escape key
            $(document).on('keydown', function (e) {
                if (e.keyCode === 27) {
                    self.close();
                }
            });
        },

        open: function () {
            $('.mobile-menu').addClass('active');
            $('.mobile-menu-overlay').addClass('active');
            $('body').addClass('mobile-menu-open');
        },

        close: function () {
            $('.mobile-menu').removeClass('active');
            $('.mobile-menu-overlay').removeClass('active');
            $('body').removeClass('mobile-menu-open');
        }
    };

    /**
     * Header functionality
     */
    Technoforge.header = {
        init: function () {
            this.stickyHeader();
        },

        stickyHeader: function () {
            var header = $('.header');
            var scrollTop = $(window).scrollTop();

            // Check on load
            if (scrollTop > 50) {
                header.addClass('scrolled');
            }

            // Check on scroll
            $(window).on('scroll', function () {
                scrollTop = $(window).scrollTop();

                if (scrollTop > 50) {
                    header.addClass('scrolled');
                } else {
                    header.removeClass('scrolled');
                }
            });
        }
    };

    /**
     * Cart functionality
     */
    Technoforge.cart = {
        init: function () {
            this.ajaxAddToCart();
            this.ajaxRemoveFromCart();
            this.ajaxUpdateQuantity();
        },

        /**
         * AJAX Add to Cart
         */
        ajaxAddToCart: function () {
            $(document).on('click', '.ajax_add_to_cart', function (e) {
                e.preventDefault();

                var $this = $(this);
                var product_id = $this.data('product_id');
                var quantity = $this.data('quantity') || 1;
                var variation_id = $this.data('variation_id') || 0;
                var variations = $this.data('variations') || {};

                // Show loading state
                $this.addClass('loading');

                $.ajax({
                    type: 'POST',
                    url: technoforge_ajax.ajax_url,
                    data: {
                        action: 'technoforge_add_to_cart',
                        nonce: technoforge_ajax.nonce,
                        product_id: product_id,
                        quantity: quantity,
                        variation_id: variation_id,
                        variations: variations
                    },
                    success: function (response) {
                        if (response.success) {
                            // Update mini cart
                            if (response.data.fragments) {
                                $.each(response.data.fragments, function (key, value) {
                                    $(key).replaceWith(value);
                                });
                            }

                            // Show success message
                            Technoforge.showNotice(response.data.message, 'success');

                            // Update cart hash
                            if (response.data.cart_hash) {
                                $('.woocommerce-cart-form').attr('data-cart-hash', response.data.cart_hash);
                            }
                        } else {
                            Technoforge.showNotice(response.data.message, 'error');
                        }
                    },
                    error: function () {
                        Technoforge.showNotice(technoforge_ajax.error_message || 'Error adding to cart', 'error');
                    },
                    complete: function () {
                        $this.removeClass('loading');
                    }
                });
            });
        },

        /**
         * AJAX Remove from Cart
         */
        ajaxRemoveFromCart: function () {
            $(document).on('click', '.mini-cart-item-remove', function (e) {
                e.preventDefault();

                var $this = $(this);
                var cart_item_key = $this.data('cart_item_key');

                $.ajax({
                    type: 'POST',
                    url: technoforge_ajax.ajax_url,
                    data: {
                        action: 'technoforge_remove_from_cart',
                        nonce: technoforge_ajax.nonce,
                        cart_item_key: cart_item_key
                    },
                    success: function (response) {
                        if (response.success) {
                            // Update mini cart
                            if (response.data.fragments) {
                                $.each(response.data.fragments, function (key, value) {
                                    $(key).replaceWith(value);
                                });
                            }

                            // Show success message
                            Technoforge.showNotice(response.data.message, 'success');
                        } else {
                            Technoforge.showNotice(response.data.message, 'error');
                        }
                    },
                    error: function () {
                        Technoforge.showNotice(technoforge_ajax.error_message || 'Error removing from cart', 'error');
                    }
                });
            });
        },

        /**
         * AJAX Update Quantity
         */
        ajaxUpdateQuantity: function () {
            $(document).on('change', '.mini-cart-item-quantity', function (e) {
                e.preventDefault();

                var $this = $(this);
                var cart_item_key = $this.data('cart_item_key');
                var quantity = parseInt($this.val(), 10);

                if (quantity < 1) {
                    quantity = 1;
                    $this.val(1);
                }

                $.ajax({
                    type: 'POST',
                    url: technoforge_ajax.ajax_url,
                    data: {
                        action: 'technoforge_update_cart_quantity',
                        nonce: technoforge_ajax.nonce,
                        cart_item_key: cart_item_key,
                        quantity: quantity
                    },
                    success: function (response) {
                        if (response.success) {
                            // Update mini cart
                            if (response.data.fragments) {
                                $.each(response.data.fragments, function (key, value) {
                                    $(key).replaceWith(value);
                                });
                            }
                        } else {
                            Technoforge.showNotice(response.data.message, 'error');
                        }
                    },
                    error: function () {
                        Technoforge.showNotice(technoforge_ajax.error_message || 'Error updating quantity', 'error');
                    }
                });
            });
        }
    };

    /**
     * Products functionality
     */
    Technoforge.products = {
        init: function () {
            this.loadMore();
        },

        /**
         * Load More Products
         */
        loadMore: function () {
            var page = 2;
            var loading = false;

            $(document).on('click', '.load-more-btn', function (e) {
                e.preventDefault();

                if (loading) return;

                var $this = $(this);
                var category = $this.data('category') || '';

                loading = true;
                $this.addClass('loading').text('Loading...');

                $.ajax({
                    type: 'POST',
                    url: technoforge_ajax.ajax_url,
                    data: {
                        action: 'technoforge_load_more',
                        nonce: technoforge_ajax.nonce,
                        page: page,
                        category: category
                    },
                    success: function (response) {
                        if (response.success && response.data.html) {
                            $('.products-grid').append(response.data.html);
                            page++;

                            if (!response.data.has_more) {
                                $this.hide();
                            } else {
                                $this.removeClass('loading').text('Load More');
                            }
                        } else {
                            $this.hide();
                        }
                    },
                    error: function () {
                        $this.removeClass('loading').text('Load More');
                        Technoforge.showNotice('Error loading products', 'error');
                    },
                    complete: function () {
                        loading = false;
                    }
                });
            });
        }
    };

    /**
     * Checkout functionality
     */
    Technoforge.checkout = {
        init: function () {
            this.validateCheckout();
        },

        /**
         * Checkout validation
         */
        validateCheckout: function () {
            if (!$('form.checkout').length) return;

            // Custom validation can be added here
            $(document.body).on('checkout_error', function () {
                // Scroll to first error
                var $error = $('.woocommerce-error').first();
                if ($error.length) {
                    $('html, body').animate({
                        scrollTop: $error.offset().top - 100
                    }, 500);
                }
            });
        }
    };

    /**
     * Show notice/message
     */
    Technoforge.showNotice = function (message, type) {
        var noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
        var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

        var notice = '<div class="technoforge-notice ' + noticeClass + '">' +
            '<i class="fas ' + icon + '"></i>' +
            '<span>' + message + '</span>' +
            '<button class="notice-close">&times;</button>' +
            '</div>';

        // Remove existing notices
        $('.technoforge-notice').remove();

        // Add new notice
        $('body').append(notice);

        // Auto remove after 5 seconds
        setTimeout(function () {
            $('.technoforge-notice').fadeOut(function () {
                $(this).remove();
            });
        }, 5000);

        // Manual close
        $(document).on('click', '.notice-close', function () {
            $(this).closest('.technoforge-notice').fadeOut(function () {
                $(this).remove();
            });
        });
    };

    /**
     * Initialize on document ready
     */
    $(document).ready(function () {
        Technoforge.init();
    });

    /**
     * Initialize on window load
     */
    $(window).on('load', function () {
        // Add loaded class for animations
        $('body').addClass('loaded');
    });

})(jQuery);
