<?php
/**
 * Technoforge Theme Functions
 * 
 * @package Technoforge
 * @version 1.0.0
 * @author Senior WordPress Developer
 */

// Exit if accessed directly
defined('ABSPATH') || exit;

/**
 * ============================================
 * THEME SETUP
 * ============================================
 */

if (!function_exists('technoforge_setup')) {
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     */
    function technoforge_setup() {
        /**
         * Make theme available for translation.
         * Translations can be filed in the /languages/ directory.
         */
        load_theme_textdomain('technoforge', get_template_directory() . '/languages');

        /**
         * Add default posts and comments RSS feed links to head.
         */
        add_theme_support('automatic-feed-links');

        /**
         * Let WordPress manage the document title.
         */
        add_theme_support('title-tag');

        /**
         * Enable support for Post Thumbnails on posts and pages.
         */
        add_theme_support('post-thumbnails');

        /**
         * Add image sizes for products and posts
         */
        add_image_size('technoforge-product', 400, 400, true);
        add_image_size('technoforge-product-thumb', 100, 100, true);
        add_image_size('technoforge-hero', 1920, 1080, true);
        add_image_size('technoforge-blog', 800, 450, true);

        /**
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ]);

        /**
         * Set up the WordPress core custom background feature.
         */
        add_theme_support('custom-background', [
            'default-color' => '0F172A',
            'default-image' => '',
        ]);

        /**
         * Add theme support for selective refresh for widgets.
         */
        add_theme_support('customize-selective-refresh-widgets');

        /**
         * Add support for custom logo.
         */
        add_theme_support('custom-logo', [
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        ]);

        /**
         * Add support for WooCommerce.
         */
        add_theme_support('woocommerce', [
            'thumbnail_image_width' => 400,
            'single_image_width'    => 600,
            'product_grid'          => [
                'default_rows'    => 3,
                'min_rows'        => 1,
                'default_columns' => 4,
                'min_columns'     => 1,
                'max_columns'     => 6,
            ],
        ]);

        /**
         * Add support for WooCommerce features
         */
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');

        /**
         * Register navigation menus.
         */
        register_nav_menus([
            'primary' => esc_html__('Primary Menu', 'technoforge'),
            'footer'  => esc_html__('Footer Menu', 'technoforge'),
            'mobile'  => esc_html__('Mobile Menu', 'technoforge'),
        ]);
    }
}
add_action('after_setup_theme', 'technoforge_setup');

/**
 * ============================================
 * CONSTANTS
 * ============================================
 */

// Theme version
define('TECHNOFORGE_VERSION', '1.0.1');

// Paths
define('TECHNOFORGE_PATH', get_template_directory());
define('TECHNOFORGE_URI', get_template_directory_uri());

/**
 * ============================================
 * SCRIPTS & STYLES
 * ============================================
 */

if (!function_exists('technoforge_scripts')) {
    /**
     * Enqueue scripts and styles.
     */
    function technoforge_scripts() {
        // Main stylesheet
        wp_enqueue_style('technoforge-style', get_stylesheet_uri(), [], TECHNOFORGE_VERSION);
        
        // Additional styles
        wp_enqueue_style('technoforge-main', TECHNOFORGE_URI . '/assets/css/style.css', [], TECHNOFORGE_VERSION);
        
        // Google Fonts
        wp_enqueue_style('technoforge-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', [], null);
        
        // Font Awesome
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', [], null);
        
        // Main JavaScript
        wp_enqueue_script('technoforge-main', TECHNOFORGE_URI . '/assets/js/main.js', ['jquery'], TECHNOFORGE_VERSION, true);
        
        // Localize script for AJAX
        wp_localize_script('technoforge-main', 'technoforge_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('technoforge_nonce'),
            'added_to_cart' => esc_html__('Added to cart', 'technoforge'),
            'removed_from_cart' => esc_html__('Removed from cart', 'technoforge'),
        ]);
        
        // Comment reply script
        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }
}
add_action('wp_enqueue_scripts', 'technoforge_scripts');

/**
 * ============================================
 * ADMIN SCRIPTS & STYLES
 * ============================================
 */

if (!function_exists('technoforge_admin_scripts')) {
    /**
     * Enqueue admin scripts and styles.
     */
    function technoforge_admin_scripts($hook) {
        // Admin styles
        wp_enqueue_style('technoforge-admin', TECHNOFORGE_URI . '/assets/css/admin.css', [], TECHNOFORGE_VERSION);
        
        // Admin scripts
        wp_enqueue_script('technoforge-admin', TECHNOFORGE_URI . '/assets/js/admin.js', ['jquery'], TECHNOFORGE_VERSION, true);
    }
}
add_action('admin_enqueue_scripts', 'technoforge_admin_scripts');

/**
 * ============================================
 * WIDGETS
 * ============================================
 */

if (!function_exists('technoforge_widgets_init')) {
    /**
     * Register widget area.
     */
    function technoforge_widgets_init() {
        register_sidebar([
            'name'          => esc_html__('Sidebar', 'technoforge'),
            'id'            => 'sidebar-1',
            'description'   => esc_html__('Add widgets here.', 'technoforge'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        ]);

        register_sidebar([
            'name'          => esc_html__('Footer Column 1', 'technoforge'),
            'id'            => 'footer-1',
            'description'   => esc_html__('Add widgets here.', 'technoforge'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ]);

        register_sidebar([
            'name'          => esc_html__('Footer Column 2', 'technoforge'),
            'id'            => 'footer-2',
            'description'   => esc_html__('Add widgets here.', 'technoforge'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ]);

        register_sidebar([
            'name'          => esc_html__('Footer Column 3', 'technoforge'),
            'id'            => 'footer-3',
            'description'   => esc_html__('Add widgets here.', 'technoforge'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ]);
    }
}
add_action('widgets_init', 'technoforge_widgets_init');

/**
 * ============================================
 * WOOCOMMERCE CUSTOMIZATIONS
 * ============================================
 */

if (class_exists('WooCommerce')) {
    
    /**
     * Remove default WooCommerce styles
     */
    add_filter('woocommerce_enqueue_styles', '__return_empty_array');
    
    /**
     * Change number of products per page
     */
    if (!function_exists('technoforge_products_per_page')) {
        function technoforge_products_per_page() {
            return 16; // 4x4 grid
        }
    }
    add_filter('loop_shop_per_page', 'technoforge_products_per_page', 20);
    
    /**
     * Change number of columns in shop
     */
    if (!function_exists('technoforge_loop_columns')) {
        function technoforge_loop_columns() {
            if (wp_is_mobile()) {
                return 2; // 2 columns on mobile
            }
            return 4; // 4 columns on desktop
        }
    }
    add_filter('loop_shop_columns', 'technoforge_loop_columns', 999);
    
    /**
     * Remove default WooCommerce breadcrumbs
     */
    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0);
    
    /**
     * Remove default WooCommerce sidebar
     */
    remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
    
    /**
     * Remove default WooCommerce shop title
     */
    add_filter('woocommerce_show_page_title', '__return_false');
    
    /**
     * Custom add to cart button text
     */
    if (!function_exists('technoforge_add_to_cart_text')) {
        function technoforge_add_to_cart_text() {
            return esc_html__('Купити', 'technoforge');
        }
    }
    add_filter('woocommerce_product_add_to_cart_text', 'technoforge_add_to_cart_text');
    add_filter('woocommerce_product_single_add_to_cart_text', 'technoforge_add_to_cart_text');
    
    /**
     * Change product placeholder image
     */
    if (!function_exists('technoforge_placeholder_image')) {
        function technoforge_placeholder_image($image) {
            // Return custom placeholder image URL
            return TECHNOFORGE_URI . '/assets/images/placeholder.png';
        }
    }
    add_filter('woocommerce_placeholder_img_src', 'technoforge_placeholder_image');
    
    /**
     * Add custom sale badge
     */
    if (!function_exists('technoforge_sale_badge')) {
        function technoforge_sale_badge($output, $post, $product) {
            if ($product->is_on_sale()) {
                $percentage = '';
                if ($product->is_type('variable')) {
                    $percentages = [];
                    $prices = $product->get_variation_prices();
                    foreach ($prices['regular_price'] as $key => $regular_price) {
                        if ($regular_price > 0) {
                            $sale_price = $prices['sale_price'][$key];
                            $percentage .= round((($regular_price - $sale_price) / $regular_price) * 100) . '%';
                            break; // Show only first percentage
                        }
                    }
                } elseif ($product->is_type('simple') || $product->is_type('external')) {
                    $regular_price = $product->get_regular_price();
                    $sale_price = $product->get_sale_price();
                    if ($regular_price > 0) {
                        $percentage = round((($regular_price - $sale_price) / $regular_price) * 100) . '%';
                    }
                }
                
                return '<span class="badge badge-sale">-' . $percentage . '</span>';
            }
            return $output;
        }
    }
    add_filter('woocommerce_sale_flash', 'technoforge_sale_badge', 10, 3);
}

/**
 * ============================================
 * AJAX HANDLERS
 * ============================================
 */

/**
 * AJAX Add to Cart
 */
if (!function_exists('technoforge_ajax_add_to_cart')) {
    function technoforge_ajax_add_to_cart() {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'technoforge_nonce')) {
            wp_send_json_error(['message' => esc_html__('Security check failed', 'technoforge')]);
        }
        
        // Get product data
        $product_id = apply_filters('woocommerce_add_to_cart_product_id', absint($_POST['product_id']));
        $quantity = empty($_POST['quantity']) ? 1 : wc_stock_amount($_POST['quantity']);
        $variation_id = isset($_POST['variation_id']) ? absint($_POST['variation_id']) : 0;
        $variations = isset($_POST['variations']) ? array_map('sanitize_text_field', $_POST['variations']) : [];
        
        // Add to cart
        if ($variation_id > 0) {
            WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variations);
        } else {
            WC()->cart->add_to_cart($product_id, $quantity);
        }
        
        // Get cart contents
        ob_start();
        woocommerce_mini_cart();
        $mini_cart = ob_get_clean();
        
        wp_send_json_success([
            'fragments' => [
                '.mini-cart-content' => $mini_cart,
                '.mini-cart-count' => '<span class="mini-cart-count">' . WC()->cart->get_cart_contents_count() . '</span>',
            ],
            'cart_hash' => WC()->cart->get_cart_hash(),
            'message' => esc_html__('Product added to cart', 'technoforge'),
        ]);
    }
}
add_action('wp_ajax_technoforge_add_to_cart', 'technoforge_ajax_add_to_cart');
add_action('wp_ajax_nopriv_technoforge_add_to_cart', 'technoforge_ajax_add_to_cart');

/**
 * AJAX Remove from Cart
 */
if (!function_exists('technoforge_ajax_remove_from_cart')) {
    function technoforge_ajax_remove_from_cart() {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'technoforge_nonce')) {
            wp_send_json_error(['message' => esc_html__('Security check failed', 'technoforge')]);
        }
        
        // Get cart item key
        $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
        
        // Remove from cart
        WC()->cart->remove_cart_item($cart_item_key);
        
        // Get cart contents
        ob_start();
        woocommerce_mini_cart();
        $mini_cart = ob_get_clean();
        
        wp_send_json_success([
            'fragments' => [
                '.mini-cart-content' => $mini_cart,
                '.mini-cart-count' => '<span class="mini-cart-count">' . WC()->cart->get_cart_contents_count() . '</span>',
            ],
            'cart_hash' => WC()->cart->get_cart_hash(),
            'message' => esc_html__('Product removed from cart', 'technoforge'),
        ]);
    }
}
add_action('wp_ajax_technoforge_remove_from_cart', 'technoforge_ajax_remove_from_cart');
add_action('wp_ajax_nopriv_technoforge_remove_from_cart', 'technoforge_ajax_remove_from_cart');

/**
 * AJAX Update Cart Quantity
 */
if (!function_exists('technoforge_ajax_update_cart_quantity')) {
    function technoforge_ajax_update_cart_quantity() {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'technoforge_nonce')) {
            wp_send_json_error(['message' => esc_html__('Security check failed', 'technoforge')]);
        }
        
        // Get cart data
        $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
        $quantity = absint($_POST['quantity']);
        
        // Update quantity
        WC()->cart->set_quantity($cart_item_key, $quantity);
        
        // Get cart contents
        ob_start();
        woocommerce_mini_cart();
        $mini_cart = ob_get_clean();
        
        wp_send_json_success([
            'fragments' => [
                '.mini-cart-content' => $mini_cart,
                '.mini-cart-count' => '<span class="mini-cart-count">' . WC()->cart->get_cart_contents_count() . '</span>',
            ],
            'cart_hash' => WC()->cart->get_cart_hash(),
            'message' => esc_html__('Cart updated', 'technoforge'),
        ]);
    }
}
add_action('wp_ajax_technoforge_update_cart_quantity', 'technoforge_ajax_update_cart_quantity');
add_action('wp_ajax_nopriv_technoforge_update_cart_quantity', 'technoforge_ajax_update_cart_quantity');

/**
 * AJAX Load More Products
 */
if (!function_exists('technoforge_ajax_load_more')) {
    function technoforge_ajax_load_more() {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'technoforge_nonce')) {
            wp_send_json_error(['message' => esc_html__('Security check failed', 'technoforge')]);
        }
        
        $page = absint($_POST['page']);
        $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : '';
        
        $args = [
            'post_type' => 'product',
            'posts_per_page' => 12,
            'paged' => $page,
            'post_status' => 'publish',
        ];
        
        if ($category) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'product_cat',
                    'field' => 'slug',
                    'terms' => $category,
                ],
            ];
        }
        
        $query = new WP_Query($args);
        
        if ($query->have_posts()) {
            ob_start();
            while ($query->have_posts()) {
                $query->the_post();
                wc_get_template_part('content', 'product');
            }
            $html = ob_get_clean();
            
            wp_send_json_success([
                'html' => $html,
                'has_more' => $query->max_num_pages > $page,
            ]);
        } else {
            wp_send_json_success([
                'html' => '',
                'has_more' => false,
            ]);
        }
        
        wp_reset_postdata();
    }
}
add_action('wp_ajax_technoforge_load_more', 'technoforge_ajax_load_more');
add_action('wp_ajax_nopriv_technoforge_load_more', 'technoforge_ajax_load_more');

/**
 * ============================================
 * MINI CART FRAGMENTS
 * ============================================
 */

if (!function_exists('technoforge_cart_fragments')) {
    /**
     * Add cart fragments for AJAX updates
     */
    function technoforge_cart_fragments($fragments) {
        ob_start();
        ?>
        <span class="mini-cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
        <?php
        $fragments['.mini-cart-count'] = ob_get_clean();
        
        ob_start();
        woocommerce_mini_cart();
        $fragments['.mini-cart-content'] = ob_get_clean();
        
        return $fragments;
    }
}
add_filter('woocommerce_add_to_cart_fragments', 'technoforge_cart_fragments');

/**
 * ============================================
 * CUSTOM FUNCTIONS
 * ============================================
 */

if (!function_exists('technoforge_get_svg_icon')) {
    /**
     * Get SVG icon
     */
    function technoforge_get_svg_icon($icon, $class = '', $size = 24) {
        $icons = [
            'cart' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>',
            'search' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
            'menu' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>',
            'close' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
            'phone' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>',
            'email' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>',
            'location' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>',
            'delivery' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16,8 20,8 23,11 23,16 16,16 16,8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>',
            'warranty' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M12 8v4l3 3"></path></svg>',
            'payment' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>',
            'support' => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr($class) . '"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>',
        ];
        
        return isset($icons[$icon]) ? $icons[$icon] : '';
    }
}

/**
 * ============================================
 * SECURITY & SANITIZATION
 * ============================================
 */

if (!function_exists('technoforge_sanitize_input')) {
    /**
     * Sanitize input data
     */
    function technoforge_sanitize_input($input, $type = 'text') {
        switch ($type) {
            case 'email':
                return sanitize_email($input);
            case 'url':
                return esc_url_raw($input);
            case 'number':
                return absint($input);
            case 'float':
                return floatval($input);
            case 'textarea':
                return sanitize_textarea_field($input);
            default:
                return sanitize_text_field($input);
        }
    }
}

/**
 * ============================================
 * THEME CUSTOMIZER
 * ============================================
 */

if (!function_exists('technoforge_customize_register')) {
    /**
     * Add theme customizer options
     */
    function technoforge_customize_register($wp_customize) {
        // Remove default sections
        $wp_customize->remove_section('colors');
        $wp_customize->remove_section('background_image');
        
        // Add custom sections
        $wp_customize->add_section('technoforge_hero', [
            'title' => esc_html__('Hero Section', 'technoforge'),
            'priority' => 30,
        ]);
        
        $wp_customize->add_section('technoforge_contacts', [
            'title' => esc_html__('Contact Information', 'technoforge'),
            'priority' => 40,
        ]);
        
        $wp_customize->add_section('technoforge_social', [
            'title' => esc_html__('Social Links', 'technoforge'),
            'priority' => 50,
        ]);
        
        // Hero settings
        $wp_customize->add_setting('technoforge_hero_title', [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        
        $wp_customize->add_control('technoforge_hero_title', [
            'label' => esc_html__('Hero Title', 'technoforge'),
            'section' => 'technoforge_hero',
            'type' => 'text',
        ]);
        
        $wp_customize->add_setting('technoforge_hero_subtitle', [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        
        $wp_customize->add_control('technoforge_hero_subtitle', [
            'label' => esc_html__('Hero Subtitle', 'technoforge'),
            'section' => 'technoforge_hero',
            'type' => 'text',
        ]);
        
        $wp_customize->add_setting('technoforge_hero_button_text', [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        
        $wp_customize->add_control('technoforge_hero_button_text', [
            'label' => esc_html__('Button Text', 'technoforge'),
            'section' => 'technoforge_hero',
            'type' => 'text',
        ]);
        
        $wp_customize->add_setting('technoforge_hero_button_link', [
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        
        $wp_customize->add_control('technoforge_hero_button_link', [
            'label' => esc_html__('Button Link', 'technoforge'),
            'section' => 'technoforge_hero',
            'type' => 'url',
        ]);
        
        $wp_customize->add_setting('technoforge_hero_background', [
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'technoforge_hero_background', [
            'label' => esc_html__('Background Image', 'technoforge'),
            'section' => 'technoforge_hero',
        ]));
        
        // Contact settings
        $wp_customize->add_setting('technoforge_phone', [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        
        $wp_customize->add_control('technoforge_phone', [
            'label' => esc_html__('Phone Number', 'technoforge'),
            'section' => 'technoforge_contacts',
            'type' => 'text',
        ]);
        
        $wp_customize->add_setting('technoforge_email', [
            'default' => '',
            'sanitize_callback' => 'sanitize_email',
        ]);
        
        $wp_customize->add_control('technoforge_email', [
            'label' => esc_html__('Email Address', 'technoforge'),
            'section' => 'technoforge_contacts',
            'type' => 'email',
        ]);
        
        $wp_customize->add_setting('technoforge_address', [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        
        $wp_customize->add_control('technoforge_address', [
            'label' => esc_html__('Address', 'technoforge'),
            'section' => 'technoforge_contacts',
            'type' => 'text',
        ]);
        
        // Social links
        $social_networks = [
            'facebook' => 'Facebook',
            'instagram' => 'Instagram',
            'twitter' => 'Twitter',
            'youtube' => 'YouTube',
            'telegram' => 'Telegram',
        ];
        
        foreach ($social_networks as $key => $label) {
            $wp_customize->add_setting('technoforge_social_' . $key, [
                'default' => '',
                'sanitize_callback' => 'esc_url_raw',
            ]);
            
            $wp_customize->add_control('technoforge_social_' . $key, [
                'label' => $label,
                'section' => 'technoforge_social',
                'type' => 'url',
            ]);
        }
    }
}
add_action('customize_register', 'technoforge_customize_register');

/**
 * ============================================
 * THEME SUPPORT
 * ============================================
 */

/**
 * Add theme support for responsive embeds
 */
add_theme_support('responsive-embeds');

/**
 * Add theme support for custom header
 */
add_theme_support('custom-header', [
    'default-image' => '',
    'width' => 1920,
    'height' => 1080,
    'flex-width' => true,
    'flex-height' => true,
    'header-text' => false,
]);

/**
 * ============================================
 * EXTRAS
 * ============================================
 */

/**
 * Remove WordPress version from head
 */
remove_action('wp_head', 'wp_generator');

/**
 * Remove WordPress version from RSS
 */
add_filter('the_generator', '__return_empty_string');

/**
 * Disable XML-RPC
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Hide admin bar for subscribers
 */
if (!current_user_can('edit_posts')) {
    show_admin_bar(false);
}

/**
 * Remove unnecessary menu items from admin
 */
if (!function_exists('technoforge_remove_menu_pages')) {
    function technoforge_remove_menu_pages() {
        if (!current_user_can('administrator')) {
            remove_menu_page('tools.php');
        }
    }
}
add_action('admin_menu', 'technoforge_remove_menu_pages', 999);

/**
 * ============================================
 * REQUIRE ONCE
 * ============================================
 */

/**
 * Custom template tags for this theme.
 */
require_once TECHNOFORGE_PATH . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require_once TECHNOFORGE_PATH . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require_once TECHNOFORGE_PATH . '/inc/customizer.php';

/**
 * WooCommerce additions.
 */
if (class_exists('WooCommerce')) {
    require_once TECHNOFORGE_PATH . '/inc/woocommerce.php';
}

/**
 * ============================================
 * DEBUG & DEVELOPMENT
 * ============================================
 */

if (WP_DEBUG) {
    /**
     * Show template name in source code (development only)
     */
    if (!function_exists('technoforge_show_template')) {
        function technoforge_show_template($template) {
            echo '<!-- Template: ' . basename($template) . ' -->';
            return $template;
        }
    }
    // add_filter('template_include', 'technoforge_show_template');
}
