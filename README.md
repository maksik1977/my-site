# Technoforge WordPress Theme

**Custom WordPress theme for electronics e-commerce store**

- **Theme Name:** Technoforge
- **Version:** 1.0.0
- **Text Domain:** technoforge
- **Requires at least:** 6.0
- **Requires PHP:** 8.1
- **License:** GNU General Public License v2 or later
- **Tags:** e-commerce, electronics, tech, minimal, premium, responsive, mobile-first

## 📋 Description

Technoforge is a custom WordPress theme designed specifically for electronics e-commerce stores. Built with a modern tech-minimal aesthetic, it features a premium dark theme with orange accents (#FF6A00) and full WooCommerce integration.

## 🚀 Features

### Core Features
- ✅ **WooCommerce Support** - Full integration with latest WooCommerce
- ✅ **Mobile First** - Responsive design optimized for all devices
- ✅ **Sticky Header** - Navigation that stays visible while scrolling
- ✅ **AJAX Add to Cart** - Add products without page reload
- ✅ **Mini Cart** - Dropdown cart in header with real-time updates
- ✅ **Custom Product Badges** - Automatic discount percentage badges
- ✅ **Ukrainian Localization** - Ready for Ukrainian language
- ✅ **Performance Optimized** - Lazy loading, minified assets, SVG icons
- ✅ **Security** - Nonce verification, input sanitization, best practices

### Design Features
- **Tech/Minimal Style** - Modern dark theme with orange accents
- **Hero Section** - Full-screen hero with call-to-action
- **Product Categories** - Visual category grid with icons
- **Featured Products** - Custom product loops with hover effects
- **Features Section** - Store benefits with icons
- **Newsletter Subscription** - Email signup form

### Header Features
- Sticky navigation
- Logo upload support
- Search bar with product search
- Mini cart with dropdown
- Mobile-responsive hamburger menu

### Footer Features
- Contact information
- Social media links
- Navigation menus
- Copyright notice

## 📁 Theme Structure

```
technoforge/
│
├── style.css              # Main stylesheet with theme info
├── functions.php          # Theme functions and features
├── index.php              # Main template file
├── header.php             # Header template
├── footer.php             # Footer template
├── front-page.php         # Homepage template
├── page.php               # Page template
├── single.php             # Single post template
├── archive.php            # Archive template
├── sidebar.php            # Sidebar template
│
├── woocommerce/           # WooCommerce templates
│   ├── archive-product.php
│   ├── single-product.php
│   ├── cart.php
│   ├── checkout/
│   │   └── form-checkout.php
│   ├── content-product.php
│   ├── header-shop.php
│   └── footer-shop.php
│
├── template-parts/        # Reusable template parts
│   ├── hero.php
│   ├── product-card.php
│   ├── features.php
│   ├── content.php
│   ├── content-page.php
│   └── content-none.php
│
├── inc/                   # PHP includes
│   ├── template-tags.php
│   ├── template-functions.php
│   ├── customizer.php
│   └── woocommerce.php
│
├── assets/                # Theme assets
│   ├── css/
│   │   ├── style.css
│   │   └── admin.css
│   ├── js/
│   │   ├── main.js
│   │   ├── admin.js
│   │   └── customizer.js
│   └── images/
│
└── languages/             # Translation files
    ├── technoforge.pot
    └── technoforge-uk_UA.po
```

## ⚙️ System Requirements

- **WordPress:** 6.0 or higher
- **PHP:** 8.1 or higher
- **WooCommerce:** Latest version
- **MySQL:** 8.0 or higher

## 🛠️ Installation

1. Download the theme ZIP file
2. Go to WordPress Admin → Appearance → Themes
3. Click "Add New" → "Upload Theme"
4. Upload the technoforge.zip file
5. Click "Install Now" then "Activate"
6. Install and activate WooCommerce plugin
7. Set up your products and categories

## 🔧 Theme Setup

### 1. Create Menus

Go to **Appearance → Menus** and create:

- **Primary Menu** - Main navigation menu
- **Footer Menu** - Footer navigation links
- **Mobile Menu** - Mobile navigation menu

### 2. Set Homepage

1. Go to **Settings → Reading**
2. Set "Your homepage displays" to "A static page"
3. Select a page for "Homepage"
4. Optionally select a page for "Posts page"

### 3. Customize Theme

Go to **Appearance → Customize** to configure:

- **Hero Section** - Title, subtitle, button text/link, background image
- **Contact Information** - Phone, email, address
- **Social Links** - Facebook, Instagram, Twitter, YouTube, Telegram

### 4. WooCommerce Setup

1. Run the WooCommerce setup wizard
2. Configure your store settings
3. Add products with images and descriptions
4. Set up payment and shipping methods

## 🎨 Customization

### Colors

Edit CSS variables in `style.css`:

```css
:root {
    --primary-color: #FF6A00;
    --dark-bg: #0F172A;
    --white: #FFFFFF;
    /* ... */
}
```

### Fonts

The theme uses Inter font from Google Fonts. To change:

1. Edit `functions.php` to enqueue different fonts
2. Update font family in `style.css`

### Layout

The theme uses CSS Grid and Flexbox for layouts. Main layout files:

- `style.css` - Main styles
- `assets/css/style.css` - Additional styles
- `template-parts/` - Reusable components

## 📱 Responsive Breakpoints

- **Mobile:** < 768px
- **Tablet:** 768px - 1023px
- **Desktop:** ≥ 1024px

## 🔒 Security Features

- Nonce verification for all AJAX requests
- Input sanitization and validation
- Output escaping
- WordPress coding standards compliance

## 🚀 Performance Optimizations

- Lazy loading for images
- Minified CSS/JS
- SVG icons instead of web fonts
- Optimized database queries
- Removed unnecessary WordPress features

## 🌍 Localization

The theme is translation-ready with:

- `.pot` file for translators
- Ukrainian translation included
- RTL support

## 🔧 Developer Notes

### Hooks

The theme provides custom hooks:

- `technoforge_before_header`
- `technoforge_after_header`
- `technoforge_before_footer`
- `technoforge_after_footer`

### Template Functions

Key template functions:

- `technoforge_get_svg_icon()` - Get SVG icon
- `technoforge_sanitize_input()` - Sanitize input data
- `technoforge_show_template()` - Show template name (debug)

### Child Theme Support

The theme supports child themes. Create a child theme to safely customize:

```php
/*
Theme Name: Technoforge Child
Template: technoforge
*/
```

## 📝 Changelog

### 1.0.0
- Initial release
- WooCommerce integration
- AJAX cart functionality
- Mobile-first responsive design
- Ukrainian localization

## 🆘 Support

For support and documentation:
- WordPress Theme Documentation: https://developer.wordpress.org/themes/
- WooCommerce Documentation: https://docs.woocommerce.com/

## 📄 License

This theme is licensed under the GNU General Public License v2 or later.

---

**Technoforge - Your partner in electronics e-commerce**
