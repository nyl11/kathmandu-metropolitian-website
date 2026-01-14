<?php

/**
 * Custom Taxonomies Registration
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Register all custom taxonomies
 */
function kmc_register_taxonomies()
{

    // 1. Notice Categories
    register_taxonomy('kmc_notice_category', 'kmc_notice', array(
        'labels' => array(
            'name'              => _x('Notice Categories', 'taxonomy general name', 'kmc-metro'),
            'singular_name'     => _x('Notice Category', 'taxonomy singular name', 'kmc-metro'),
            'search_items'      => __('Search Categories', 'kmc-metro'),
            'all_items'         => __('All Categories', 'kmc-metro'),
            'parent_item'       => __('Parent Category', 'kmc-metro'),
            'parent_item_colon' => __('Parent Category:', 'kmc-metro'),
            'edit_item'         => __('Edit Category', 'kmc-metro'),
            'update_item'       => __('Update Category', 'kmc-metro'),
            'add_new_item'      => __('Add New Category', 'kmc-metro'),
            'new_item_name'     => __('New Category Name', 'kmc-metro'),
            'menu_name'         => __('Categories', 'kmc-metro'),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'notice-category'),
        'show_in_rest'      => true,
    ));

    // 2. Procurement Categories
    register_taxonomy('kmc_procurement_category', 'kmc_procurement', array(
        'labels' => array(
            'name'              => _x('Procurement Categories', 'taxonomy general name', 'kmc-metro'),
            'singular_name'     => _x('Procurement Category', 'taxonomy singular name', 'kmc-metro'),
            'search_items'      => __('Search Categories', 'kmc-metro'),
            'all_items'         => __('All Categories', 'kmc-metro'),
            'edit_item'         => __('Edit Category', 'kmc-metro'),
            'add_new_item'      => __('Add New Category', 'kmc-metro'),
            'menu_name'         => __('Categories', 'kmc-metro'),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'procurement-category'),
        'show_in_rest'      => true,
    ));

    // 3. Service Categories
    register_taxonomy('kmc_service_category', 'kmc_service', array(
        'labels' => array(
            'name'              => _x('Service Categories', 'taxonomy general name', 'kmc-metro'),
            'singular_name'     => _x('Service Category', 'taxonomy singular name', 'kmc-metro'),
            'search_items'      => __('Search Categories', 'kmc-metro'),
            'all_items'         => __('All Categories', 'kmc-metro'),
            'edit_item'         => __('Edit Category', 'kmc-metro'),
            'add_new_item'      => __('Add New Category', 'kmc-metro'),
            'menu_name'         => __('Categories', 'kmc-metro'),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'service-category'),
        'show_in_rest'      => true,
    ));

    // 4. Document Types
    register_taxonomy('kmc_document_type', 'kmc_document', array(
        'labels' => array(
            'name'              => _x('Document Types', 'taxonomy general name', 'kmc-metro'),
            'singular_name'     => _x('Document Type', 'taxonomy singular name', 'kmc-metro'),
            'search_items'      => __('Search Types', 'kmc-metro'),
            'all_items'         => __('All Types', 'kmc-metro'),
            'edit_item'         => __('Edit Type', 'kmc-metro'),
            'add_new_item'      => __('Add New Type', 'kmc-metro'),
            'menu_name'         => __('Document Types', 'kmc-metro'),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'document-type'),
        'show_in_rest'      => true,
    ));

    // 5. Gallery Categories
    register_taxonomy('kmc_gallery_category', 'kmc_gallery', array(
        'labels' => array(
            'name'              => _x('Gallery Categories', 'taxonomy general name', 'kmc-metro'),
            'singular_name'     => _x('Gallery Category', 'taxonomy singular name', 'kmc-metro'),
            'search_items'      => __('Search Categories', 'kmc-metro'),
            'all_items'         => __('All Categories', 'kmc-metro'),
            'edit_item'         => __('Edit Category', 'kmc-metro'),
            'add_new_item'      => __('Add New Category', 'kmc-metro'),
            'menu_name'         => __('Categories', 'kmc-metro'),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'gallery-category'),
        'show_in_rest'      => true,
    ));

    // 6. News Categories
    register_taxonomy('kmc_news_category', 'kmc_news', array(
        'labels' => array(
            'name'              => _x('News Categories', 'taxonomy general name', 'kmc-metro'),
            'singular_name'     => _x('News Category', 'taxonomy singular name', 'kmc-metro'),
            'search_items'      => __('Search Categories', 'kmc-metro'),
            'all_items'         => __('All Categories', 'kmc-metro'),
            'edit_item'         => __('Edit Category', 'kmc-metro'),
            'add_new_item'      => __('Add New Category', 'kmc-metro'),
            'menu_name'         => __('Categories', 'kmc-metro'),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'news-category'),
        'show_in_rest'      => true,
    ));

    // 7. App Categories
    register_taxonomy('kmc_app_category', 'kmc_app', array(
        'labels' => array(
            'name'              => _x('App Categories', 'taxonomy general name', 'kmc-metro'),
            'singular_name'     => _x('App Category', 'taxonomy singular name', 'kmc-metro'),
            'menu_name'         => __('Categories', 'kmc-metro'),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'app-category'),
        'show_in_rest'      => true,
    ));
}
add_action('init', 'kmc_register_taxonomies');

/**
 * Add default terms on theme activation
 */
function kmc_add_default_terms()
{
    // Notice Categories
    $notice_terms = array(
        'notice'       => __('Notice', 'kmc-metro'),
        'vital'        => __('Vital', 'kmc-metro'),
        'department'   => __('Department', 'kmc-metro'),
        'contribution' => __('Contribution', 'kmc-metro'),
        'employee'     => __('Employee', 'kmc-metro'),
    );

    foreach ($notice_terms as $slug => $name) {
        if (! term_exists($slug, 'kmc_notice_category')) {
            wp_insert_term($name, 'kmc_notice_category', array('slug' => $slug));
        }
    }

    // Procurement Categories
    $procurement_terms = array(
        'procurement'  => __('Procurement', 'kmc-metro'),
        'reports'      => __('Reports', 'kmc-metro'),
        'budget'       => __('Budget', 'kmc-metro'),
        'plan'         => __('Plan', 'kmc-metro'),
        'cooperatives' => __('Cooperatives', 'kmc-metro'),
    );

    foreach ($procurement_terms as $slug => $name) {
        if (! term_exists($slug, 'kmc_procurement_category')) {
            wp_insert_term($name, 'kmc_procurement_category', array('slug' => $slug));
        }
    }

    // Document Types
    $document_terms = array(
        'reports'  => __('Reports', 'kmc-metro'),
        'forms'    => __('Forms', 'kmc-metro'),
        'laws'     => __('Laws', 'kmc-metro'),
        'policies' => __('Policies', 'kmc-metro'),
        'budget'   => __('Budget', 'kmc-metro'),
        'plans'    => __('Plans', 'kmc-metro'),
    );

    foreach ($document_terms as $slug => $name) {
        if (! term_exists($slug, 'kmc_document_type')) {
            wp_insert_term($name, 'kmc_document_type', array('slug' => $slug));
        }
    }

    // Gallery Categories
    $gallery_terms = array(
        'events'         => __('Events', 'kmc-metro'),
        'infrastructure' => __('Infrastructure', 'kmc-metro'),
        'cultural'       => __('Cultural', 'kmc-metro'),
        'administrative' => __('Administrative', 'kmc-metro'),
    );

    foreach ($gallery_terms as $slug => $name) {
        if (! term_exists($slug, 'kmc_gallery_category')) {
            wp_insert_term($name, 'kmc_gallery_category', array('slug' => $slug));
        }
    }

    // News Categories
    $news_terms = array(
        'press-release' => __('Press Release', 'kmc-metro'),
        'achievement'   => __('Achievement', 'kmc-metro'),
        'event'         => __('Event', 'kmc-metro'),
        'general'       => __('General', 'kmc-metro'),
    );

    foreach ($news_terms as $slug => $name) {
        if (! term_exists($slug, 'kmc_news_category')) {
            wp_insert_term($name, 'kmc_news_category', array('slug' => $slug));
        }
    }
}
add_action('after_switch_theme', 'kmc_add_default_terms');
