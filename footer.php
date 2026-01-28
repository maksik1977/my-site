<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Technoforge
 */

?>

    <footer id="colophon" class="footer">
        <div class="footer-top">
            <div class="container">
                <div class="footer-grid">
                    <!-- Brand Column -->
                    <div class="footer-brand">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo">
                            TECHNO<span>FORGE</span>
                        </a>
                        <p>
                            <?php 
                            echo esc_html(
                                'Technoforge — ваш надійний партнер у світі електроніки. Якісні товари, швидка доставка та відмінний сервіс. Ми працюємо для вас з 2015 року.'
                            ); 
                            ?>
                        </p>
                        
                        <!-- Social Links -->
                        <div class="footer-social">
                            <?php
                            $social_links = [
                                'facebook' => ['icon' => 'fab fa-facebook-f', 'label' => 'Facebook'],
                                'instagram' => ['icon' => 'fab fa-instagram', 'label' => 'Instagram'],
                                'telegram' => ['icon' => 'fab fa-telegram-plane', 'label' => 'Telegram'],
                                'youtube' => ['icon' => 'fab fa-youtube', 'label' => 'YouTube'],
                            ];
                            
                            foreach ($social_links as $key => $social) {
                                $url = get_theme_mod('technoforge_social_' . $key, '');
                                if ($url) {
                                    echo '<a href="' . esc_url($url) . '" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr($social['label']) . '">';
                                    echo '<i class="' . esc_attr($social['icon']) . '"></i>';
                                    echo '</a>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Navigation Column -->
                    <div class="footer-nav">
                        <h4><?php esc_html_e('Каталог товарів', 'technoforge'); ?></h4>
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'footer',
                                'menu_id'        => 'footer-menu',
                                'menu_class'     => 'footer-menu-list',
                                'fallback_cb'    => false,
                                'depth'          => 1,
                            )
                        );
                        ?>
                    </div>

                    <!-- Information Column -->
                    <div class="footer-nav">
                        <h4><?php esc_html_e('Інформація', 'technoforge'); ?></h4>
                        <ul>
                            <li><a href="<?php echo esc_url(home_url('/dostavka/')); ?>"><?php esc_html_e('Доставка та оплата', 'technoforge'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/povernennya/')); ?>"><?php esc_html_e('Повернення та обмін', 'technoforge'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/politika-konfidencialnosti/')); ?>"><?php esc_html_e('Політика конфіденційності', 'technoforge'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/umovy-vykorystannya/')); ?>"><?php esc_html_e('Умови використання', 'technoforge'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/pro-kompaniyu/')); ?>"><?php esc_html_e('Про компанію', 'technoforge'); ?></a></li>
                        </ul>
                    </div>

                    <!-- Contacts Column -->
                    <div class="footer-nav">
                        <h4><?php esc_html_e('Контакти', 'technoforge'); ?></h4>
                        <ul class="footer-contacts">
                            <?php
                            $phone = get_theme_mod('technoforge_phone', '+38 (096) 000-00-00');
                            $email = get_theme_mod('technoforge_email', 'info@technoforge.com.ua');
                            $address = get_theme_mod('technoforge_address', 'Київ, Україна');
                            
                            if ($phone) {
                                echo '<li>';
                                echo '<i class="fas fa-phone"></i>';
                                echo '<a href="tel:' . esc_attr(str_replace([' ', '(', ')', '-'], '', $phone)) . '">' . esc_html($phone) . '</a>';
                                echo '</li>';
                            }
                            
                            if ($email) {
                                echo '<li>';
                                echo '<i class="fas fa-envelope"></i>';
                                echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
                                echo '</li>';
                            }
                            
                            if ($address) {
                                echo '<li>';
                                echo '<i class="fas fa-map-marker-alt"></i>';
                                echo '<span>' . esc_html($address) . '</span>';
                                echo '</li>';
                            }
                            ?>
                        </ul>
                        
                        <!-- Work Hours -->
                        <div class="footer-work-hours">
                            <h5><?php esc_html_e('Графік роботи:', 'technoforge'); ?></h5>
                            <p><?php esc_html_e('Пн-Пт: 9:00 - 18:00', 'technoforge'); ?></p>
                            <p><?php esc_html_e('Сб: 10:00 - 16:00', 'technoforge'); ?></p>
                            <p><?php esc_html_e('Нд: Вихідний', 'technoforge'); ?></p>
                        </div>
                    </div>
                </div><!-- .footer-grid -->
            </div><!-- .container -->
        </div><!-- .footer-top -->

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <p>
                    <?php
                    echo sprintf(
                        wp_kses(
                            __('&copy; %d Technoforge. Всі права захищені.', 'technoforge'),
                            array(
                                '&copy;' => array(),
                            )
                        ),
                        date('Y')
                    );
                    ?>
                </p>
            </div>
        </div><!-- .footer-bottom -->
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
