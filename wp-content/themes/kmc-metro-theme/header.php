<?php

/**
 * Header Template
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    <meta name="author" content="Kathmandu Metropolitan City">

    <!-- Schema.org markup for Government Organization -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "GovernmentOrganization",
            "name": "<?php echo esc_js(get_bloginfo('name')); ?>",
            "url": "<?php echo esc_url(home_url('/')); ?>",
            "logo": "<?php echo esc_url(wp_get_attachment_url(get_theme_mod('custom_logo'))); ?>",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Kathmandu",
                "addressCountry": "Nepal"
            }
        }
    </script>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Skip Link for Accessibility -->
    <a class="skip-link screen-reader-text" href="#main-content">
        <?php esc_html_e('Skip to content', 'kmc-metro'); ?>
    </a>

    <header class="site-header" role="banner">

        <!-- Top Bar -->
        <div class="top-bar">
            <div class="container">
                <div class="top-bar-content">

                    <div class="top-bar-left">
                        <span class="top-bar-tagline">
                            <?php
                            $tagline = kmc_get_option('top_bar_tagline', __('Office of Municipal Executive', 'kmc-metro'));
                            echo esc_html($tagline);
                            ?>
                        </span>

                        <?php
                        $change_btn_text = kmc_get_option('change_button_text', __('Make the Change!', 'kmc-metro'));
                        $change_btn_url = kmc_get_option('change_button_url', '#');
                        if ($change_btn_text) :
                        ?>
                            <a href="<?php echo esc_url($change_btn_url); ?>" class="change-btn">
                                <?php echo esc_html($change_btn_text); ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="top-bar-right">

                        <!-- Language Switcher -->
                        <div class="language-switcher">
                            <?php
                            // Check for WPML or Polylang
                            if (function_exists('icl_get_languages')) {
                                // WPML
                                $languages = icl_get_languages('skip_missing=0');
                                foreach ($languages as $lang) {
                                    $active = $lang['active'] ? ' active' : '';
                                    echo '<a href="' . esc_url($lang['url']) . '" class="lang-link' . $active . '">' . esc_html(strtoupper($lang['language_code'])) . '</a>';
                                }
                            } elseif (function_exists('pll_the_languages')) {
                                // Polylang
                                pll_the_languages(array('show_flags' => 0, 'show_names' => 1));
                            } else {
                                // Default language links
                                $current_lang = isset($_GET['lang']) ? sanitize_text_field($_GET['lang']) : 'en';
                            ?>
                                <a href="<?php echo esc_url(add_query_arg('lang', 'en')); ?>" class="lang-link<?php echo $current_lang === 'en' ? ' active' : ''; ?>">EN</a>
                                <a href="<?php echo esc_url(add_query_arg('lang', 'ne')); ?>" class="lang-link<?php echo $current_lang === 'ne' ? ' active' : ''; ?>">नेपाली</a>
                            <?php
                            }
                            ?>
                        </div>

                        <!-- Social Icons -->
                        <div class="social-icons">
                            <?php
                            $social_links = array(
                                'facebook'  => kmc_get_option('social_facebook'),
                                'twitter'   => kmc_get_option('social_twitter'),
                                'instagram' => kmc_get_option('social_instagram'),
                                'youtube'   => kmc_get_option('social_youtube'),
                            );

                            foreach ($social_links as $platform => $url) {
                                if ($url) {
                                    echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr(ucfirst($platform)) . '">';
                                    echo kmc_get_icon($platform);
                                    echo '</a>';
                                }
                            }
                            ?>
                        </div>

                        <!-- Search Form -->
                        <div class="top-bar-search">
                            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                                <input type="search"
                                    name="s"
                                    placeholder="<?php esc_attr_e('Search...', 'kmc-metro'); ?>"
                                    value="<?php echo esc_attr(get_search_query()); ?>"
                                    aria-label="<?php esc_attr_e('Search', 'kmc-metro'); ?>">
                                <button type="submit" aria-label="<?php esc_attr_e('Submit search', 'kmc-metro'); ?>">
                                    <?php echo kmc_get_icon('search'); ?>
                                </button>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- Main Header -->
        <div class="main-header">
            <div class="container">
                <div class="main-header-content">

                    <!-- Site Branding -->
                    <div class="site-branding">
                        <?php if (has_custom_logo()) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <img src="<?php echo esc_url(KMC_THEME_URI . '/assets/images/logo-placeholder.png'); ?>"
                                alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
                                class="site-logo">
                        <?php endif; ?>

                        <div class="site-title-group">
                            <h1 class="site-title">
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php bloginfo('name'); ?>
                                </a>
                            </h1>
                            <p class="site-subtitle"><?php bloginfo('description'); ?></p>
                        </div>
                    </div>

                    <!-- Primary Navigation -->
                    <nav class="primary-navigation" role="navigation" aria-label="<?php esc_attr_e('Primary Menu', 'kmc-metro'); ?>">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_class'     => 'nav-menu',
                            'container'      => false,
                            'depth'          => 2,
                            'fallback_cb'    => function () {
                                echo '<ul class="nav-menu">';
                                echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'kmc-metro') . '</a></li>';
                                echo '<li><a href="#">' . esc_html__('About', 'kmc-metro') . '</a></li>';
                                echo '<li><a href="#">' . esc_html__('Services', 'kmc-metro') . '</a></li>';
                                echo '<li><a href="#">' . esc_html__('Notices', 'kmc-metro') . '</a></li>';
                                echo '<li><a href="#">' . esc_html__('Contact', 'kmc-metro') . '</a></li>';
                                echo '</ul>';
                            },
                        ));
                        ?>
                    </nav>

                    <!-- Mobile Menu Toggle -->
                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle Menu', 'kmc-metro'); ?>">
                        <span class="hamburger"></span>
                        <span class="sr-only"><?php esc_html_e('Menu', 'kmc-metro'); ?></span>
                    </button>

                </div>
            </div>
        </div>

    </header>

    <main id="main-content" class="site-main" role="main">