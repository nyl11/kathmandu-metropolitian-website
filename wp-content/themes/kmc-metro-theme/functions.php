<?php
/**
 * KMC Metro Theme Functions
 *
 * @package KMC_Metro_Theme
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Theme Constants
define( 'KMC_THEME_VERSION', '1.0.0' );
define( 'KMC_THEME_DIR', get_template_directory() );
define( 'KMC_THEME_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function kmc_theme_setup() {
    // Load text domain for translations
    load_theme_textdomain( 'kmc-metro', KMC_THEME_DIR . '/languages' );

    // Add theme support
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );

    // Custom image sizes
    add_image_size( 'kmc-hero', 1920, 800, true );
    add_image_size( 'kmc-official', 300, 300, true );
    add_image_size( 'kmc-card', 400, 300, true );
    add_image_size( 'kmc-gallery', 600, 450, true );
    add_image_size( 'kmc-app-icon', 160, 160, true );

    // Register navigation menus
    register_nav_menus( array(
        'primary'   => esc_html__( 'Primary Menu', 'kmc-metro' ),
        'footer'    => esc_html__( 'Footer Menu', 'kmc-metro' ),
        'mobile'    => esc_html__( 'Mobile Menu', 'kmc-metro' ),
        'top-bar'   => esc_html__( 'Top Bar Menu', 'kmc-metro' ),
    ) );
}
add_action( 'after_setup_theme', 'kmc_theme_setup' );

/**
 * Enqueue Styles and Scripts
 */
function kmc_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'kmc-google-fonts',
        'https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap',
        array(),
        null
    );

    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );

    // Main Stylesheet
    wp_enqueue_style(
        'kmc-style',
        get_stylesheet_uri(),
        array(),
        KMC_THEME_VERSION
    );

    // Responsive Stylesheet
    wp_enqueue_style(
        'kmc-responsive',
        KMC_THEME_URI . '/assets/css/responsive.css',
        array( 'kmc-style' ),
        KMC_THEME_VERSION
    );

    // Main JavaScript
    wp_enqueue_script(
        'kmc-main',
        KMC_THEME_URI . '/assets/js/main.js',
        array( 'jquery' ),
        KMC_THEME_VERSION,
        true
    );

    // Localize script for AJAX
    wp_localize_script( 'kmc-main', 'kmcAjax', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'kmc_ajax_nonce' ),
    ) );

    // Slider JavaScript (only on front page)
    if ( is_front_page() ) {
        wp_enqueue_script(
            'kmc-slider',
            KMC_THEME_URI . '/assets/js/slider.js',
            array( 'jquery' ),
            KMC_THEME_VERSION,
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'kmc_enqueue_assets' );

/**
 * Register Widget Areas (Sidebars)
 */
function kmc_register_sidebars() {
    // Main Sidebar
    register_sidebar( array(
        'name'          => esc_html__( 'Main Sidebar', 'kmc-metro' ),
        'id'            => 'sidebar-main',
        'description'   => esc_html__( 'Widgets in this area will appear in the main sidebar.', 'kmc-metro' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    // Footer Column 1
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 1', 'kmc-metro' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'First footer column widgets.', 'kmc-metro' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    // Footer Column 2
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 2', 'kmc-metro' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Second footer column widgets.', 'kmc-metro' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    // Footer Column 3
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 3', 'kmc-metro' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Third footer column widgets.', 'kmc-metro' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    // Notice Sidebar
    register_sidebar( array(
        'name'          => esc_html__( 'Notice Sidebar', 'kmc-metro' ),
        'id'            => 'sidebar-notice',
        'description'   => esc_html__( 'Widgets for notice pages.', 'kmc-metro' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'kmc_register_sidebars' );

/**
 * Add custom body classes
 */
function kmc_body_classes( $classes ) {
    if ( is_front_page() ) {
        $classes[] = 'home-page';
    }
    
    if ( is_singular() ) {
        $classes[] = 'singular';
    }

    // Add class for sticky header option
    $sticky_header = get_theme_mod( 'kmc_sticky_header', true );
    if ( $sticky_header ) {
        $classes[] = 'has-sticky-header';
    }

    return $classes;
}
add_filter( 'body_class', 'kmc_body_classes' );

/**
 * Custom excerpt length
 */
function kmc_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'kmc_excerpt_length' );

/**
 * Custom excerpt more
 */
function kmc_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'kmc_excerpt_more' );

/**
 * Helper function to get theme option
 */
function kmc_get_option( $key, $default = '' ) {
    $options = get_option( 'kmc_theme_options', array() );
    return isset( $options[ $key ] ) ? $options[ $key ] : $default;
}

/**
 * Helper function to display SVG icons
 */
function kmc_get_icon( $icon_name, $class = '' ) {
    $icons = array(
        'search'    => '<i class="fas fa-search"></i>',
        'phone'     => '<i class="fas fa-phone"></i>',
        'email'     => '<i class="fas fa-envelope"></i>',
        'location'  => '<i class="fas fa-map-marker-alt"></i>',
        'facebook'  => '<i class="fab fa-facebook-f"></i>',
        'twitter'   => '<i class="fab fa-twitter"></i>',
        'instagram' => '<i class="fab fa-instagram"></i>',
        'youtube'   => '<i class="fab fa-youtube"></i>',
        'arrow-right' => '<i class="fas fa-arrow-right"></i>',
        'arrow-left'  => '<i class="fas fa-arrow-left"></i>',
        'download'  => '<i class="fas fa-download"></i>',
        'calendar'  => '<i class="fas fa-calendar-alt"></i>',
        'clock'     => '<i class="fas fa-clock"></i>',
        'user'      => '<i class="fas fa-user"></i>',
        'file-pdf'  => '<i class="fas fa-file-pdf"></i>',
        'android'   => '<i class="fab fa-android"></i>',
        'apple'     => '<i class="fab fa-apple"></i>',
        'globe'     => '<i class="fas fa-globe"></i>',
    );

    if ( isset( $icons[ $icon_name ] ) ) {
        $icon = $icons[ $icon_name ];
        if ( $class ) {
            $icon = str_replace( 'class="', 'class="' . esc_attr( $class ) . ' ', $icon );
        }
        return $icon;
    }

    return '';
}

/**
 * Format date in Nepali (BS) - placeholder for future implementation
 */
function kmc_format_date_nepali( $date ) {
    // This would convert AD date to BS date
    // For now, return formatted AD date
    return date_i18n( get_option( 'date_format' ), strtotime( $date ) );
}

/**
 * Breadcrumb function
 */
function kmc_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'kmc-metro' ) . '">';
    echo '<div class="container">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'kmc-metro' ) . '</a>';
    echo '<span class="separator">/</span>';

    if ( is_category() || is_single() ) {
        $categories = get_the_category();
        if ( $categories ) {
            echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
            echo '<span class="separator">/</span>';
        }
        if ( is_single() ) {
            echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
        }
    } elseif ( is_page() ) {
        echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_archive() ) {
        echo '<span class="current">' . esc_html( get_the_archive_title() ) . '</span>';
    } elseif ( is_search() ) {
        echo '<span class="current">' . esc_html__( 'Search Results', 'kmc-metro' ) . '</span>';
    } elseif ( is_404() ) {
        echo '<span class="current">' . esc_html__( 'Page Not Found', 'kmc-metro' ) . '</span>';
    }

    echo '</div>';
    echo '</nav>';
}

// Include additional theme files
require_once KMC_THEME_DIR . '/inc/custom-post-types.php';
require_once KMC_THEME_DIR . '/inc/custom-taxonomies.php';
require_once KMC_THEME_DIR . '/inc/theme-options.php';
require_once KMC_THEME_DIR . '/inc/widgets.php';
require_once KMC_THEME_DIR . '/inc/shortcodes.php';
require_once KMC_THEME_DIR . '/inc/ajax-handlers.php';
require_once KMC_THEME_DIR . '/inc/security.php';
require_once KMC_THEME_DIR . '/inc/helpers.php';
