<?php

/**
 * Helper Functions
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Get theme option helper
 */
if (! function_exists('kmc_get_option')) {
    function kmc_get_option($key, $default = '')
    {
        $options = get_option('kmc_theme_options', array());
        return isset($options[$key]) ? $options[$key] : $default;
    }
}

/**
 * Get officials by position
 */
function kmc_get_officials($args = array())
{
    $defaults = array(
        'post_type'      => 'kmc_official',
        'posts_per_page' => -1,
        'orderby'        => 'meta_value_num',
        'meta_key'       => '_kmc_official_order',
        'order'          => 'ASC',
    );

    $args = wp_parse_args($args, $defaults);

    return new WP_Query($args);
}

/**
 * Get services
 */
function kmc_get_services($limit = 8)
{
    return new WP_Query(array(
        'post_type'      => 'kmc_service',
        'posts_per_page' => $limit,
        'orderby'        => 'meta_value_num',
        'meta_key'       => '_kmc_service_order',
        'order'          => 'ASC',
    ));
}

/**
 * Get notices by category
 */
function kmc_get_notices($category = '', $limit = 5)
{
    $args = array(
        'post_type'      => 'kmc_notice',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if ($category) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'kmc_notice_category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    return new WP_Query($args);
}

/**
 * Get active slides
 */
function kmc_get_slides()
{
    return new WP_Query(array(
        'post_type'      => 'kmc_slide',
        'posts_per_page' => -1,
        'meta_query'     => array(
            array(
                'key'   => '_kmc_slide_active',
                'value' => '1',
            ),
        ),
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ));
}

/**
 * Get mobile apps
 */
function kmc_get_apps($limit = 4)
{
    return new WP_Query(array(
        'post_type'      => 'kmc_app',
        'posts_per_page' => $limit,
        'orderby'        => 'meta_value_num',
        'meta_key'       => '_kmc_app_order',
        'order'          => 'ASC',
    ));
}

/**
 * Get gallery items
 */
function kmc_get_gallery($category = '', $limit = 8)
{
    $args = array(
        'post_type'      => 'kmc_gallery',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if ($category) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'kmc_gallery_category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    return new WP_Query($args);
}

/**
 * Get notice categories with counts
 */
function kmc_get_notice_categories()
{
    return get_terms(array(
        'taxonomy'   => 'kmc_notice_category',
        'hide_empty' => false,
    ));
}

/**
 * Truncate text
 */
function kmc_truncate_text($text, $length = 100, $suffix = '...')
{
    $text = wp_strip_all_tags($text);
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Get reading time
 */
function kmc_get_reading_time($post_id = null)
{
    if (! $post_id) {
        $post_id = get_the_ID();
    }

    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200);

    return sprintf(
        /* translators: %d: number of minutes */
        _n('%d min read', '%d min read', $reading_time, 'kmc-metro'),
        $reading_time
    );
}

/**
 * Get share URLs
 */
function kmc_get_share_urls($post_id = null)
{
    if (! $post_id) {
        $post_id = get_the_ID();
    }

    $url = urlencode(get_the_permalink($post_id));
    $title = urlencode(get_the_title($post_id));

    return array(
        'facebook'  => "https://www.facebook.com/sharer/sharer.php?u={$url}",
        'twitter'   => "https://twitter.com/intent/tweet?url={$url}&text={$title}",
        'linkedin'  => "https://www.linkedin.com/shareArticle?mini=true&url={$url}&title={$title}",
        'whatsapp'  => "https://wa.me/?text={$title}%20{$url}",
        'email'     => "mailto:?subject={$title}&body={$url}",
    );
}

/**
 * Get file size formatted
 */
function kmc_format_file_size($bytes)
{
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

/**
 * Check if string contains Nepali characters
 */
function kmc_is_nepali_text($string)
{
    return preg_match('/[\x{0900}-\x{097F}]/u', $string);
}

/**
 * Get current language
 */
function kmc_get_current_language()
{
    // Check for WPML
    if (defined('ICL_LANGUAGE_CODE')) {
        return ICL_LANGUAGE_CODE;
    }

    // Check for Polylang
    if (function_exists('pll_current_language')) {
        return pll_current_language();
    }

    // Fallback to query parameter
    if (isset($_GET['lang'])) {
        return sanitize_text_field($_GET['lang']);
    }

    return 'en';
}

/**
 * Get translated string
 */
function kmc_translate($en_string, $np_string = '')
{
    $lang = kmc_get_current_language();

    if ($lang === 'ne' && $np_string) {
        return $np_string;
    }

    return $en_string;
}

/**
 * Print debug info (only for admins in development)
 */
function kmc_debug($data, $die = false)
{
    if (! current_user_can('manage_options') || ! WP_DEBUG) {
        return;
    }

    echo '<pre style="background:#fff;padding:20px;margin:20px;border:1px solid #ccc;overflow:auto;max-height:500px;">';
    print_r($data);
    echo '</pre>';

    if ($die) {
        die();
    }
}

/**
 * Get placeholder image URL
 */
function kmc_get_placeholder_image($size = 'medium')
{
    $sizes = array(
        'thumbnail' => '150x150',
        'medium'    => '300x200',
        'large'     => '600x400',
        'full'      => '1200x800',
    );

    $dimensions = isset($sizes[$size]) ? $sizes[$size] : '300x200';

    return "https://via.placeholder.com/{$dimensions}/e5e7eb/9ca3af?text=No+Image";
}

/**
 * Check if we're on a specific page template
 */
function kmc_is_page_template($template)
{
    return is_page_template("page-{$template}.php");
}
