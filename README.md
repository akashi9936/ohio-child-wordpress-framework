# ⚡ Ohio-Child WordPress Framework & Custom Suite

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net/)
[![WordPress](https://img.shields.io/badge/WordPress-6.x-21759B?style=for-the-badge&logo=wordpress&logoColor=white)](https://wordpress.org/)
[![License](https://img.shields.io/badge/License-GPL--2.0-blue.svg?style=for-the-badge)](LICENSE)

A production-ready, modular WordPress Child Theme architecture designed for high-performance enterprise websites. Engineered to provide clean theme overrides, custom post type management, Contact Form 7 REST API hooks, and third-party webhook integrations (Zapier, Google Sheets).

---

## ✨ Core Features & Enhancements

- 🎨 **Modular Child Theme Overrides**: Safe customization layer over the parent Ohio theme, preserving core updates.
- 🔌 **REST API & Webhook Integrations**: Built-in PHP handlers connecting Contact Form 7 submissions directly to Zapier & Google Sheets APIs.
- 🎯 **FontAwesome 6 Icon Integration**: Custom template functions overriding default icon fonts to support modern `fa-x-twitter` and updated brand iconography.
- ⚡ **Optimized Asset Pipeline**: Selective script enqueuing, custom font inline calculations, and performance tuning for 95+ PageSpeed scores.

---

## 📁 Repository Structure

```text
ohio-child-wordpress-framework/
├── parts/
│   └── elements/
│       └── social_networks.php    # Modern Social Networks Fixed Bar Template
├── inc/
│   └── api-integrations.php        # CF7, Zapier & Google Sheets Webhook Handlers
├── functions.php                  # Theme Hooks, FontAwesome 6 Enqueue & Custom CPTs
├── style.css                      # Child Theme Metadata & CSS Normalization
└── README.md
```

---

## 🛠️ PHP Code Highlights

```php
// Enqueue FontAwesome 6 CDN with High Priority
function ohio_child_enqueue_fontawesome6() {
    wp_enqueue_style( 
        'fontawesome-6', 
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', 
        array(), 
        '6.5.1' 
    );
}
add_action( 'wp_enqueue_scripts', 'ohio_child_enqueue_fontawesome6', 99 );
```

---

Designed & Maintained by **[Akash Singh](https://github.com/akashi9936)** — Senior Frontend Developer & WordPress Specialist.
