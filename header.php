<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Technoforge
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'technoforge'); ?></a>

    <header id="masthead" class="header">
        <div class="container">
            <div class="header-inner">
                <!-- Logo -->
                <div class="site-branding">
                    <?php
                    the_custom_logo();
                    if (is_front_page() && is_home()) :
                        ?>
                        <h1 class="site-title">
                            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="logo">
                                TECHNO<span>FORGE</span>
                            </a>
                        </h1>
                        <?php
                    else :
                        ?>
                        <p class="site-title">
                            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="logo">
                                TECHNO<span>FORGE</span>
                            </a>
                        </p>
                        <?php
                    endif;
                    ?>
                </div><!-- .site-branding -->

                <!-- Primary Navigation -->
                <nav id="site-navigation" class="header-nav main-navigation">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'menu_class'     => 'nav-menu',
                            'fallback_cb'    => false,
                        )
                    );
                    ?>
                </nav><!-- #site-navigation -->

                <!-- Header Actions -->
                <div class="header-actions">
                    <!-- Search Form -->
                    <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                        <input type="search" class="form-control" placeholder="<?php echo esc_attr_x('Пошук товарів...', 'placeholder', 'technoforge'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                        <button type="submit" aria-label="<?php esc_attr_e('Search', 'technoforge'); ?>">
                            <i class="fas fa-search"></i>
                        </button>
                        <input type="hidden" name="post_type" value="product" />
                    </form>

                    <!-- Mini Cart -->
                    <?php if (class_exists('WooCommerce')) : ?>
                    <div class="mini-cart">
                        <button class="mini-cart-btn" aria-label="<?php esc_attr_e('Cart', 'technoforge'); ?>">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="mini-cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                        </button>
                        
                        <div class="mini-cart-dropdown">
                            <div class="mini-cart-header">
                                <h4><?php esc_html_e('Кошик', 'technoforge'); ?></h4>
                                <span class="mini-cart-count">(<?php echo WC()->cart->get_cart_contents_count(); ?>)</span>
                            </div>
                            
                            <div class="mini-cart-content">
                                <?php woocommerce_mini_cart(); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Mobile Menu Button -->
                    <button class="mobile-menu-btn" aria-label="<?php esc_attr_e('Open menu', 'technoforge'); ?>">
                        <i class="fas fa-bars"></i>
                    </button>
                </div><!-- .header-actions -->
            </div><!-- .header-inner -->
        </div><!-- .container -->

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobile-menu">
            <button class="mobile-menu-close" aria-label="<?php esc_attr_e('Close menu', 'technoforge'); ?>">
                <i class="fas fa-times"></i>
            </button>
            
            <nav class="mobile-menu-nav">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'mobile',
                        'menu_id'        => 'mobile-primary-menu',
                        'menu_class'     => 'mobile-nav-menu',
                        'fallback_cb'    => 'wp_page_menu',
                    )
                );
                ?>
            </nav>
            
            <form role="search" method="get" class="mobile-menu-search" action="<?php echo esc_url(home_url('/')); ?>">
                <input type="search" class="form-control" placeholder="<?php echo esc_attr_x('Пошук товарів...', 'placeholder', 'technoforge'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                <button type="submit" class="btn btn-primary w-100"><?php esc_html_e('Шукати', 'technoforge'); ?></button>
                <input type="hidden" name="post_type" value="product" />
            </form>
        </div><!-- .mobile-menu -->
    </header><!-- #masthead -->

    <!-- Overlay for mobile menu -->
    <div class="mobile-menu-overlay" id="mobile-menu-overlay"></div>

