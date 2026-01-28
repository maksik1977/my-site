<?php
/**
 * The main template file for front page
 *
 * @package Technoforge
 */

get_header();

// Get hero settings from customizer
$hero_title = get_theme_mod('technoforge_hero_title', __('Техніка для життя', 'technoforge'));
$hero_subtitle = get_theme_mod('technoforge_hero_subtitle', __('Technoforge — ваш надійний партнер у світі електроніки. Якісні товари, офіційна гарантія, швидка доставка по всій Україні.', 'technoforge'));
$hero_button_text = get_theme_mod('technoforge_hero_button_text', __('Перейти до каталогу', 'technoforge'));
$hero_button_link = get_theme_mod('technoforge_hero_button_link', esc_url(home_url('/shop/')));
$hero_background = get_theme_mod('technoforge_hero_background', '');
?>

    <!-- Hero Section -->
    <section class="hero" <?php if ($hero_background) echo 'style="background-image: url(' . esc_url($hero_background) . '); background-size: cover; background-position: center;"'; ?>>
        <div class="hero-bg"></div>
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-bolt"></i>
                <span><?php esc_html_e('Офіційна гарантія', 'technoforge'); ?></span>
            </div>
            <h1><?php echo esc_html($hero_title); ?> <span>Technoforge</span></h1>
            <p><?php echo esc_html($hero_subtitle); ?></p>
            <div class="hero-actions">
                <a href="<?php echo esc_url($hero_button_link); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i>
                    <?php echo esc_html($hero_button_text); ?>
                </a>
                <a href="#about" class="btn btn-outline btn-lg">
                    <i class="fas fa-info-circle"></i>
                    <?php esc_html_e('Про компанію', 'technoforge'); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section categories" id="categories">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Популярні категорії', 'technoforge'); ?></h2>
                <p><?php esc_html_e('Оберіть потрібну категорію товарів', 'technoforge'); ?></p>
            </div>

            <div class="categories-grid">
                <?php
                $categories = [
                    [
                        'name' => __('Автотримачі', 'technoforge'),
                        'icon' => 'fas fa-car',
                        'link' => home_url('/product-category/avtotrymachy/'),
                        'count' => '45',
                    ],
                    [
                        'name' => __('Зарядки', 'technoforge'),
                        'icon' => 'fas fa-bolt',
                        'link' => home_url('/product-category/zaryadky/'),
                        'count' => '67',
                    ],
                    [
                        'name' => __('Павербанки', 'technoforge'),
                        'icon' => 'fas fa-battery-full',
                        'link' => home_url('/product-category/paverbanky/'),
                        'count' => '34',
                    ],
                    [
                        'name' => __('Смарт-годинники', 'technoforge'),
                        'icon' => 'fas fa-clock',
                        'link' => home_url('/product-category/smart-godynnyky/'),
                        'count' => '52',
                    ],
                    [
                        'name' => __('Аксесуари', 'technoforge'),
                        'icon' => 'fas fa-headphones',
                        'link' => home_url('/product-category/aksesuary/'),
                        'count' => '128',
                    ],
                    [
                        'name' => __('Ноутбуки', 'technoforge'),
                        'icon' => 'fas fa-laptop',
                        'link' => home_url('/product-category/noutbuky/'),
                        'count' => '23',
                    ],
                ];

                foreach ($categories as $category) {
                    ?>
                    <a href="<?php echo esc_url($category['link']); ?>" class="category-card">
                        <div class="category-icon">
                            <i class="<?php echo esc_attr($category['icon']); ?>"></i>
                        </div>
                        <h3><?php echo esc_html($category['name']); ?></h3>
                        <p><?php echo sprintf(esc_html__('%s товарів', 'technoforge'), $category['count']); ?></p>
                    </a>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Popular Products Section -->
    <section class="section products" id="products">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Популярні товари', 'technoforge'); ?></h2>
                <p><?php esc_html_e('Найпопулярніші товари цього місяця', 'technoforge'); ?></p>
            </div>

            <?php
            // Get popular products
            $args = [
                'post_type' => 'product',
                'posts_per_page' => 8,
                'post_status' => 'publish',
                'meta_key' => 'total_sales',
                'orderby' => 'meta_value_num',
                'order' => 'DESC',
            ];

            $products = new WP_Query($args);

            if ($products->have_posts()) {
                echo '<div class="products-grid">';
                while ($products->have_posts()) {
                    $products->the_post();
                    wc_get_template_part('content', 'product');
                }
                echo '</div>';
                
                // View all button
                echo '<div class="text-center mt-4">';
                echo '<a href="' . esc_url(home_url('/shop/')) . '" class="btn btn-outline btn-lg">';
                echo esc_html__('Всі товари', 'technoforge');
                echo ' <i class="fas fa-arrow-right"></i>';
                echo '</a>';
                echo '</div>';
                
                wp_reset_postdata();
            } else {
                echo '<p class="text-center">' . esc_html__('Товари не знайдено', 'technoforge') . '</p>';
            }
            ?>
        </div>
    </section>

    <!-- About Company Section -->
    <section class="section" id="about" style="background: var(--light-secondary);">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Про компанію Technoforge', 'technoforge'); ?></h2>
                <p><?php esc_html_e('Ваш надійний партнер у світі електроніки', 'technoforge'); ?></p>
            </div>

            <div style="max-width: 900px; margin: 0 auto; text-align: center;">
                <p style="font-size: 1.125rem; color: var(--text-secondary); line-height: 1.8; margin-bottom: 2rem;">
                    <?php esc_html_e('Technoforge — це сучасний інтернет-магазин електроніки, який пропонує широкий асортимент якісних товарів від провідних світових брендів. Ми спеціалізуємося на смартфонах, ноутбуках, павербанках, зарядках, автотримачах та аксесуарах.', 'technoforge'); ?>
                </p>
                
                <p style="font-size: 1.125rem; color: var(--text-secondary); line-height: 1.8; margin-bottom: 3rem;">
                    <?php esc_html_e('Наша мета — зробити сучасні технології доступними для кожного. Ми працюємо тільки з офіційними постачальниками, тому всі товари мають офіційну гарантію від виробника. Швидка доставка по всій Україні, зручна оплата та професійна підтримка — це те, що робить Technoforge надійним партнером для тисяч клієнтів.', 'technoforge'); ?>
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-top: 3rem;">
                    <div style="text-align: center; padding: 2rem; background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--light-tertiary);">
                        <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4 style="color: var(--dark-text); margin-bottom: 0.5rem;"><?php esc_html_e('Офіційна гарантія', 'technoforge'); ?></h4>
                        <p style="color: var(--text-secondary); margin: 0;"><?php esc_html_e('Всі товари з гарантією від виробника', 'technoforge'); ?></p>
                    </div>
                    
                    <div style="text-align: center; padding: 2rem; background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--light-tertiary);">
                        <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h4 style="color: var(--dark-text); margin-bottom: 0.5rem;"><?php esc_html_e('Швидка доставка', 'technoforge'); ?></h4>
                        <p style="color: var(--text-secondary); margin: 0;"><?php esc_html_e('По всій Україні 1-3 дні', 'technoforge'); ?></p>
                    </div>
                    
                    <div style="text-align: center; padding: 2rem; background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--light-tertiary);">
                        <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h4 style="color: var(--dark-text); margin-bottom: 0.5rem;"><?php esc_html_e('Оплата при отриманні', 'technoforge'); ?></h4>
                        <p style="color: var(--text-secondary); margin: 0;"><?php esc_html_e('Перевірка перед оплатою', 'technoforge'); ?></p>
                    </div>
                    
                    <div style="text-align: center; padding: 2rem; background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--light-tertiary);">
                        <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 style="color: var(--dark-text); margin-bottom: 0.5rem;"><?php esc_html_e('Професійна підтримка', 'technoforge'); ?></h4>
                        <p style="color: var(--text-secondary); margin: 0;"><?php esc_html_e('Консультації експертів', 'technoforge'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section features" id="features">
        <div class="container">
            <div class="section-title">
                <h2><?php esc_html_e('Чому обирають нас', 'technoforge'); ?></h2>
                <p><?php esc_html_e('Ми піклуємося про наших клієнтів', 'technoforge'); ?></p>
            </div>

            <div class="features-grid">
                <?php
                $features = [
                    [
                        'title' => __('Швидка доставка', 'technoforge'),
                        'description' => __('Доставка по всій Україні за 1-3 дні. Новою Поштою, Укрпоштою, кур\'єром.', 'technoforge'),
                        'icon' => 'fas fa-shipping-fast',
                    ],
                    [
                        'title' => __('Офіційна гарантія', 'technoforge'),
                        'description' => __('Всі товари мають офіційну гарантію від виробника від 12 до 24 місяців.', 'technoforge'),
                        'icon' => 'fas fa-shield-alt',
                    ],
                    [
                        'title' => __('Оплата при отриманні', 'technoforge'),
                        'description' => __('Перевірте товар перед оплатою. Приймаємо готівку, карти, перекази.', 'technoforge'),
                        'icon' => 'fas fa-hand-holding-usd',
                    ],
                    [
                        'title' => __('Професійна підтримка', 'technoforge'),
                        'description' => __('Консультації експертів. Допоможемо обрати саме те, що вам потрібно.', 'technoforge'),
                        'icon' => 'fas fa-headset',
                    ],
                ];

                foreach ($features as $feature) {
                    ?>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="<?php echo esc_attr($feature['icon']); ?>"></i>
                        </div>
                        <h3><?php echo esc_html($feature['title']); ?></h3>
                        <p><?php echo esc_html($feature['description']); ?></p>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta" style="background: var(--gradient-primary); padding: 80px 0;">
        <div class="container">
            <div class="text-center" style="max-width: 700px; margin: 0 auto;">
                <h2 style="color: white; margin-bottom: 1rem; font-size: 2.5rem; font-weight: 700;">
                    <?php esc_html_e('Потрібна допомога з вибором?', 'technoforge'); ?>
                </h2>
                <p style="color: rgba(255,255,255,0.95); margin-bottom: 2rem; font-size: 1.125rem;">
                    <?php esc_html_e('Наші менеджери завжди раді допомогти вам обрати найкращий товар. Зв\'яжіться з нами будь-яким зручним способом.', 'technoforge'); ?>
                </p>
                
                <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <a href="tel:+380961234567" class="btn btn-white" style="font-weight: 600;">
                        <i class="fas fa-phone"></i>
                        +38 (096) 123-45-67
                    </a>
                    <a href="#" class="btn btn-outline" style="border-color: white; color: white;">
                        <i class="fas fa-comments"></i>
                        <?php esc_html_e('Онлайн-чат', 'technoforge'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php
get_footer();
