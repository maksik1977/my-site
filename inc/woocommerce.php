<?php
/**
 * WooCommerce additions
 *
 * @package Technoforge
 */

/**
 * WooCommerce setup function.
 *
 * @return void
 */
function technoforge_woocommerce_setup() {
    add_theme_support(
        'woocommerce',
        array(
            'product_grid' => array(
                'default_rows'    => 3,
                'min_rows'        => 1,
                'max_rows'        => 6,
                'default_columns' => 4,
                'min_columns'     => 1,
                'max_columns'     => 6,
            ),
        )
    );
}
add_action('after_setup_theme', 'technoforge_woocommerce_setup');

/**
 * Disable the default WooCommerce stylesheet.
 */
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

/**
 * Add 'woocommerce-active' class to the body tag.
 *
 * @param  array $css_classes
 * @return array $css_classes
 */
function technoforge_woocommerce_active_body_class($css_classes) {
    $css_classes[] = 'woocommerce-active';
    return $css_classes;
}
add_filter('body_class', 'technoforge_woocommerce_active_body_class');

/**
 * Products per page.
 */
function technoforge_woocommerce_products_per_page() {
    return 12;
}
add_filter('loop_shop_per_page', 'technoforge_woocommerce_products_per_page');

/**
 * Product gallery columns.
 */
function technoforge_woocommerce_thumbnail_columns() {
    return 4;
}
add_filter('woocommerce_product_thumbnails_columns', 'technoforge_woocommerce_thumbnail_columns');

/**
 * Default loop columns on product archives.
 */
function technoforge_woocommerce_loop_columns() {
    return 4;
}
add_filter('loop_shop_columns', 'technoforge_woocommerce_loop_columns');

/**
 * Related Products Args.
 *
 * @param array $args related products args.
 * @return array $args related products args.
 */
function technoforge_woocommerce_related_products_args($args) {
    $defaults = array(
        'posts_per_page' => 4,
        'columns'        => 4,
    );

    $args = wp_parse_args($defaults, $args);

    return $args;
}
add_filter('woocommerce_output_related_products_args', 'technoforge_woocommerce_related_products_args');

/**
 * Remove default WooCommerce wrapper.
 */
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

if (!function_exists('technoforge_woocommerce_wrapper_before')) {
    /**
     * Before Content.
     *
     * Wraps all WooCommerce content in wrappers which match the theme markup.
     *
     * @return void
     */
    function technoforge_woocommerce_wrapper_before() {
        ?>
        <main id="primary" class="site-main">
            <div class="container">
        <?php
    }
}
add_action('woocommerce_before_main_content', 'technoforge_woocommerce_wrapper_before');

if (!function_exists('technoforge_woocommerce_wrapper_after')) {
    /**
     * After Content.
     *
     * Closes the wrapping divs.
     *
     * @return void
     */
    function technoforge_woocommerce_wrapper_after() {
        ?>
            </div>
        </main><!-- #main -->
        <?php
    }
}
add_action('woocommerce_after_main_content', 'technoforge_woocommerce_wrapper_after');

/**
 * Sample implementation of the WooCommerce Mini Cart.
 *
 * You can add the WooCommerce Mini Cart to header.php like so ...
 *
    <?php
        if (function_exists('technoforge_woocommerce_header_cart')) {
            technoforge_woocommerce_header_cart();
        }
    ?>
 */

if (!function_exists('technoforge_woocommerce_cart_link_fragment')) {
    /**
     * Cart Fragments.
     *
     * Ensure cart contents update when products are added to the cart via AJAX.
     *
     * @param array $fragments Fragments to refresh via AJAX.
     * @return array Fragments to refresh via AJAX.
     */
    function technoforge_woocommerce_cart_link_fragment($fragments) {
        ob_start();
        technoforge_woocommerce_cart_link();
        $fragments['a.cart-contents'] = ob_get_clean();

        return $fragments;
    }
}

if (!function_exists('technoforge_woocommerce_cart_link')) {
    /**
     * Cart Link.
     *
     * Displayed a link to the cart including the number of items present and the cart total.
     *
     * @return void
     */
    function technoforge_woocommerce_cart_link() {
        ?>
        <a class="cart-contents" href="<?php echo esc_url(wc_get_cart_url()); ?>" title="<?php esc_attr_e('View your shopping cart', 'technoforge'); ?>">
            <?php
            $item_count_text = sprintf(
                /* translators: number of items in the mini cart. */
                _n('%d item', '%d items', WC()->cart->get_cart_contents_count(), 'technoforge'),
                WC()->cart->get_cart_contents_count()
            );
            ?>
            <span class="amount"><?php echo wp_kses_data(WC()->cart->get_cart_subtotal()); ?></span> <span class="count"><?php echo esc_html($item_count_text); ?></span>
        </a>
        <?php
    }
}

if (!function_exists('technoforge_woocommerce_header_cart')) {
    /**
     * Display Header Cart.
     *
     * @return void
     */
    function technoforge_woocommerce_header_cart() {
        if (is_cart()) {
            $class = 'current-menu-item';
        } else {
            $class = '';
        }
        ?>
        <ul id="site-header-cart" class="site-header-cart">
            <li class="<?php echo esc_attr($class); ?>">
                <?php technoforge_woocommerce_cart_link(); ?>
            </li>
            <li>
                <?php
                $instance = array(
                    'title' => '',
                );
                the_widget('WC_Widget_Cart', $instance);
                ?>
            </li>
        </ul>
        <?php
    }
}
