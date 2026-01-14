<?php

/**
 * Custom Post Types Registration
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Register all custom post types
 */
function kmc_register_post_types()
{

    // 1. Officials CPT
    register_post_type('kmc_official', array(
        'labels' => array(
            'name'               => _x('Officials', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('Official', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('Officials', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'official', 'kmc-metro'),
            'add_new_item'       => __('Add New Official', 'kmc-metro'),
            'edit_item'          => __('Edit Official', 'kmc-metro'),
            'new_item'           => __('New Official', 'kmc-metro'),
            'view_item'          => __('View Official', 'kmc-metro'),
            'search_items'       => __('Search Officials', 'kmc-metro'),
            'not_found'          => __('No officials found', 'kmc-metro'),
            'not_found_in_trash' => __('No officials found in trash', 'kmc-metro'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'officials'),
        'menu_icon'           => 'dashicons-groups',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest'        => true,
    ));

    // 2. Notices CPT
    register_post_type('kmc_notice', array(
        'labels' => array(
            'name'               => _x('Notices', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('Notice', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('Notices', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'notice', 'kmc-metro'),
            'add_new_item'       => __('Add New Notice', 'kmc-metro'),
            'edit_item'          => __('Edit Notice', 'kmc-metro'),
            'new_item'           => __('New Notice', 'kmc-metro'),
            'view_item'          => __('View Notice', 'kmc-metro'),
            'search_items'       => __('Search Notices', 'kmc-metro'),
            'not_found'          => __('No notices found', 'kmc-metro'),
            'not_found_in_trash' => __('No notices found in trash', 'kmc-metro'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'notices'),
        'menu_icon'           => 'dashicons-megaphone',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest'        => true,
    ));

    // 3. Procurement CPT
    register_post_type('kmc_procurement', array(
        'labels' => array(
            'name'               => _x('Procurement', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('Procurement', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('Procurement', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'procurement', 'kmc-metro'),
            'add_new_item'       => __('Add New Procurement', 'kmc-metro'),
            'edit_item'          => __('Edit Procurement', 'kmc-metro'),
            'new_item'           => __('New Procurement', 'kmc-metro'),
            'view_item'          => __('View Procurement', 'kmc-metro'),
            'search_items'       => __('Search Procurements', 'kmc-metro'),
            'not_found'          => __('No procurements found', 'kmc-metro'),
            'not_found_in_trash' => __('No procurements found in trash', 'kmc-metro'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'procurement'),
        'menu_icon'           => 'dashicons-clipboard',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest'        => true,
    ));

    // 4. Services CPT
    register_post_type('kmc_service', array(
        'labels' => array(
            'name'               => _x('Services', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('Service', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('Services', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'service', 'kmc-metro'),
            'add_new_item'       => __('Add New Service', 'kmc-metro'),
            'edit_item'          => __('Edit Service', 'kmc-metro'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'services'),
        'menu_icon'           => 'dashicons-admin-tools',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest'        => true,
    ));

    // 5. Mobile Apps CPT
    register_post_type('kmc_app', array(
        'labels' => array(
            'name'               => _x('Mobile Apps', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('Mobile App', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('Mobile Apps', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'app', 'kmc-metro'),
            'add_new_item'       => __('Add New App', 'kmc-metro'),
            'edit_item'          => __('Edit App', 'kmc-metro'),
        ),
        'public'              => true,
        'has_archive'         => false,
        'rewrite'             => array('slug' => 'apps'),
        'menu_icon'           => 'dashicons-smartphone',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest'        => true,
    ));

    // 6. Gallery CPT
    register_post_type('kmc_gallery', array(
        'labels' => array(
            'name'               => _x('Gallery', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('Gallery', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('Gallery', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'gallery', 'kmc-metro'),
            'add_new_item'       => __('Add New Gallery', 'kmc-metro'),
            'edit_item'          => __('Edit Gallery', 'kmc-metro'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'gallery'),
        'menu_icon'           => 'dashicons-format-gallery',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest'        => true,
    ));

    // 7. Documents CPT
    register_post_type('kmc_document', array(
        'labels' => array(
            'name'               => _x('Documents', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('Document', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('Documents', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'document', 'kmc-metro'),
            'add_new_item'       => __('Add New Document', 'kmc-metro'),
            'edit_item'          => __('Edit Document', 'kmc-metro'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'documents'),
        'menu_icon'           => 'dashicons-media-document',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest'        => true,
    ));

    // 8. Ward Offices CPT
    register_post_type('kmc_ward', array(
        'labels' => array(
            'name'               => _x('Ward Offices', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('Ward Office', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('Ward Offices', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'ward', 'kmc-metro'),
            'add_new_item'       => __('Add New Ward Office', 'kmc-metro'),
            'edit_item'          => __('Edit Ward Office', 'kmc-metro'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'wards'),
        'menu_icon'           => 'dashicons-building',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'show_in_rest'        => true,
    ));

    // 9. News CPT
    register_post_type('kmc_news', array(
        'labels' => array(
            'name'               => _x('News', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('News', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('News', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'news', 'kmc-metro'),
            'add_new_item'       => __('Add New News', 'kmc-metro'),
            'edit_item'          => __('Edit News', 'kmc-metro'),
        ),
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => array('slug' => 'news'),
        'menu_icon'           => 'dashicons-admin-site-alt3',
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields', 'author'),
        'show_in_rest'        => true,
    ));

    // 10. Slider CPT
    register_post_type('kmc_slide', array(
        'labels' => array(
            'name'               => _x('Slides', 'post type general name', 'kmc-metro'),
            'singular_name'      => _x('Slide', 'post type singular name', 'kmc-metro'),
            'menu_name'          => _x('Hero Slides', 'admin menu', 'kmc-metro'),
            'add_new'            => _x('Add New', 'slide', 'kmc-metro'),
            'add_new_item'       => __('Add New Slide', 'kmc-metro'),
            'edit_item'          => __('Edit Slide', 'kmc-metro'),
        ),
        'public'              => false,
        'show_ui'             => true,
        'has_archive'         => false,
        'rewrite'             => false,
        'menu_icon'           => 'dashicons-slides',
        'supports'            => array('title', 'thumbnail', 'custom-fields', 'page-attributes'),
        'show_in_rest'        => true,
    ));
}
add_action('init', 'kmc_register_post_types');

/**
 * Flush rewrite rules on theme activation
 */
function kmc_rewrite_flush()
{
    kmc_register_post_types();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'kmc_rewrite_flush');

/**
 * Add custom meta boxes for CPTs
 */
function kmc_add_meta_boxes()
{
    // Official Meta Box
    add_meta_box(
        'kmc_official_details',
        __('Official Details', 'kmc-metro'),
        'kmc_official_meta_box_callback',
        'kmc_official',
        'normal',
        'high'
    );

    // Notice Meta Box
    add_meta_box(
        'kmc_notice_details',
        __('Notice Details', 'kmc-metro'),
        'kmc_notice_meta_box_callback',
        'kmc_notice',
        'normal',
        'high'
    );

    // Service Meta Box
    add_meta_box(
        'kmc_service_details',
        __('Service Details', 'kmc-metro'),
        'kmc_service_meta_box_callback',
        'kmc_service',
        'normal',
        'high'
    );

    // Slide Meta Box
    add_meta_box(
        'kmc_slide_details',
        __('Slide Details', 'kmc-metro'),
        'kmc_slide_meta_box_callback',
        'kmc_slide',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'kmc_add_meta_boxes');

/**
 * Official Meta Box Callback
 */
function kmc_official_meta_box_callback($post)
{
    wp_nonce_field('kmc_official_meta', 'kmc_official_nonce');

    $position = get_post_meta($post->ID, '_kmc_official_position', true);
    $email = get_post_meta($post->ID, '_kmc_official_email', true);
    $phone = get_post_meta($post->ID, '_kmc_official_phone', true);
    $ward_number = get_post_meta($post->ID, '_kmc_official_ward', true);
    $order = get_post_meta($post->ID, '_kmc_official_order', true);
?>
    <table class="form-table">
        <tr>
            <th><label for="kmc_official_position"><?php esc_html_e('Position/Title', 'kmc-metro'); ?></label></th>
            <td><input type="text" id="kmc_official_position" name="kmc_official_position" value="<?php echo esc_attr($position); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="kmc_official_email"><?php esc_html_e('Email', 'kmc-metro'); ?></label></th>
            <td><input type="email" id="kmc_official_email" name="kmc_official_email" value="<?php echo esc_attr($email); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="kmc_official_phone"><?php esc_html_e('Phone', 'kmc-metro'); ?></label></th>
            <td><input type="text" id="kmc_official_phone" name="kmc_official_phone" value="<?php echo esc_attr($phone); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="kmc_official_ward"><?php esc_html_e('Ward Number (if applicable)', 'kmc-metro'); ?></label></th>
            <td><input type="number" id="kmc_official_ward" name="kmc_official_ward" value="<?php echo esc_attr($ward_number); ?>" class="small-text" min="1" max="32"></td>
        </tr>
        <tr>
            <th><label for="kmc_official_order"><?php esc_html_e('Display Order', 'kmc-metro'); ?></label></th>
            <td><input type="number" id="kmc_official_order" name="kmc_official_order" value="<?php echo esc_attr($order); ?>" class="small-text" min="0"></td>
        </tr>
    </table>
<?php
}

/**
 * Notice Meta Box Callback
 */
function kmc_notice_meta_box_callback($post)
{
    wp_nonce_field('kmc_notice_meta', 'kmc_notice_nonce');

    $priority = get_post_meta($post->ID, '_kmc_notice_priority', true);
    $expiry = get_post_meta($post->ID, '_kmc_notice_expiry', true);
    $attachment = get_post_meta($post->ID, '_kmc_notice_attachment', true);
?>
    <table class="form-table">
        <tr>
            <th><label for="kmc_notice_priority"><?php esc_html_e('Priority', 'kmc-metro'); ?></label></th>
            <td>
                <select id="kmc_notice_priority" name="kmc_notice_priority">
                    <option value="normal" <?php selected($priority, 'normal'); ?>><?php esc_html_e('Normal', 'kmc-metro'); ?></option>
                    <option value="important" <?php selected($priority, 'important'); ?>><?php esc_html_e('Important', 'kmc-metro'); ?></option>
                    <option value="urgent" <?php selected($priority, 'urgent'); ?>><?php esc_html_e('Urgent', 'kmc-metro'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="kmc_notice_expiry"><?php esc_html_e('Expiry Date', 'kmc-metro'); ?></label></th>
            <td><input type="date" id="kmc_notice_expiry" name="kmc_notice_expiry" value="<?php echo esc_attr($expiry); ?>"></td>
        </tr>
        <tr>
            <th><label for="kmc_notice_attachment"><?php esc_html_e('Attachment URL', 'kmc-metro'); ?></label></th>
            <td>
                <input type="url" id="kmc_notice_attachment" name="kmc_notice_attachment" value="<?php echo esc_url($attachment); ?>" class="regular-text">
                <button type="button" class="button kmc-upload-btn" data-target="kmc_notice_attachment"><?php esc_html_e('Upload', 'kmc-metro'); ?></button>
            </td>
        </tr>
    </table>
<?php
}

/**
 * Service Meta Box Callback
 */
function kmc_service_meta_box_callback($post)
{
    wp_nonce_field('kmc_service_meta', 'kmc_service_nonce');

    $icon = get_post_meta($post->ID, '_kmc_service_icon', true);
    $color = get_post_meta($post->ID, '_kmc_service_color', true);
    $link = get_post_meta($post->ID, '_kmc_service_link', true);
    $order = get_post_meta($post->ID, '_kmc_service_order', true);
?>
    <table class="form-table">
        <tr>
            <th><label for="kmc_service_icon"><?php esc_html_e('Icon Class (Font Awesome)', 'kmc-metro'); ?></label></th>
            <td>
                <input type="text" id="kmc_service_icon" name="kmc_service_icon" value="<?php echo esc_attr($icon); ?>" class="regular-text" placeholder="fas fa-file-alt">
                <p class="description"><?php esc_html_e('Enter Font Awesome icon class, e.g., fas fa-file-alt', 'kmc-metro'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="kmc_service_color"><?php esc_html_e('Background Color', 'kmc-metro'); ?></label></th>
            <td>
                <select id="kmc_service_color" name="kmc_service_color">
                    <option value="blue" <?php selected($color, 'blue'); ?>><?php esc_html_e('Blue', 'kmc-metro'); ?></option>
                    <option value="orange" <?php selected($color, 'orange'); ?>><?php esc_html_e('Orange', 'kmc-metro'); ?></option>
                    <option value="green" <?php selected($color, 'green'); ?>><?php esc_html_e('Green', 'kmc-metro'); ?></option>
                    <option value="purple" <?php selected($color, 'purple'); ?>><?php esc_html_e('Purple', 'kmc-metro'); ?></option>
                    <option value="teal" <?php selected($color, 'teal'); ?>><?php esc_html_e('Teal', 'kmc-metro'); ?></option>
                    <option value="red" <?php selected($color, 'red'); ?>><?php esc_html_e('Red', 'kmc-metro'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="kmc_service_link"><?php esc_html_e('Service Link', 'kmc-metro'); ?></label></th>
            <td><input type="url" id="kmc_service_link" name="kmc_service_link" value="<?php echo esc_url($link); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="kmc_service_order"><?php esc_html_e('Display Order', 'kmc-metro'); ?></label></th>
            <td><input type="number" id="kmc_service_order" name="kmc_service_order" value="<?php echo esc_attr($order); ?>" class="small-text" min="0"></td>
        </tr>
    </table>
<?php
}

/**
 * Slide Meta Box Callback
 */
function kmc_slide_meta_box_callback($post)
{
    wp_nonce_field('kmc_slide_meta', 'kmc_slide_nonce');

    $caption = get_post_meta($post->ID, '_kmc_slide_caption', true);
    $link = get_post_meta($post->ID, '_kmc_slide_link', true);
    $link_text = get_post_meta($post->ID, '_kmc_slide_link_text', true);
    $active = get_post_meta($post->ID, '_kmc_slide_active', true);
?>
    <table class="form-table">
        <tr>
            <th><label for="kmc_slide_caption"><?php esc_html_e('Caption', 'kmc-metro'); ?></label></th>
            <td><textarea id="kmc_slide_caption" name="kmc_slide_caption" rows="3" class="large-text"><?php echo esc_textarea($caption); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="kmc_slide_link"><?php esc_html_e('Link URL', 'kmc-metro'); ?></label></th>
            <td><input type="url" id="kmc_slide_link" name="kmc_slide_link" value="<?php echo esc_url($link); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="kmc_slide_link_text"><?php esc_html_e('Link Text', 'kmc-metro'); ?></label></th>
            <td><input type="text" id="kmc_slide_link_text" name="kmc_slide_link_text" value="<?php echo esc_attr($link_text); ?>" class="regular-text" placeholder="Learn More"></td>
        </tr>
        <tr>
            <th><label for="kmc_slide_active"><?php esc_html_e('Active', 'kmc-metro'); ?></label></th>
            <td><input type="checkbox" id="kmc_slide_active" name="kmc_slide_active" value="1" <?php checked($active, '1'); ?>></td>
        </tr>
    </table>
<?php
}

/**
 * Save Meta Box Data
 */
function kmc_save_meta_boxes($post_id)
{
    // Official
    if (isset($_POST['kmc_official_nonce']) && wp_verify_nonce($_POST['kmc_official_nonce'], 'kmc_official_meta')) {
        if (isset($_POST['kmc_official_position'])) {
            update_post_meta($post_id, '_kmc_official_position', sanitize_text_field($_POST['kmc_official_position']));
        }
        if (isset($_POST['kmc_official_email'])) {
            update_post_meta($post_id, '_kmc_official_email', sanitize_email($_POST['kmc_official_email']));
        }
        if (isset($_POST['kmc_official_phone'])) {
            update_post_meta($post_id, '_kmc_official_phone', sanitize_text_field($_POST['kmc_official_phone']));
        }
        if (isset($_POST['kmc_official_ward'])) {
            update_post_meta($post_id, '_kmc_official_ward', absint($_POST['kmc_official_ward']));
        }
        if (isset($_POST['kmc_official_order'])) {
            update_post_meta($post_id, '_kmc_official_order', absint($_POST['kmc_official_order']));
        }
    }

    // Notice
    if (isset($_POST['kmc_notice_nonce']) && wp_verify_nonce($_POST['kmc_notice_nonce'], 'kmc_notice_meta')) {
        if (isset($_POST['kmc_notice_priority'])) {
            update_post_meta($post_id, '_kmc_notice_priority', sanitize_text_field($_POST['kmc_notice_priority']));
        }
        if (isset($_POST['kmc_notice_expiry'])) {
            update_post_meta($post_id, '_kmc_notice_expiry', sanitize_text_field($_POST['kmc_notice_expiry']));
        }
        if (isset($_POST['kmc_notice_attachment'])) {
            update_post_meta($post_id, '_kmc_notice_attachment', esc_url_raw($_POST['kmc_notice_attachment']));
        }
    }

    // Service
    if (isset($_POST['kmc_service_nonce']) && wp_verify_nonce($_POST['kmc_service_nonce'], 'kmc_service_meta')) {
        if (isset($_POST['kmc_service_icon'])) {
            update_post_meta($post_id, '_kmc_service_icon', sanitize_text_field($_POST['kmc_service_icon']));
        }
        if (isset($_POST['kmc_service_color'])) {
            update_post_meta($post_id, '_kmc_service_color', sanitize_text_field($_POST['kmc_service_color']));
        }
        if (isset($_POST['kmc_service_link'])) {
            update_post_meta($post_id, '_kmc_service_link', esc_url_raw($_POST['kmc_service_link']));
        }
        if (isset($_POST['kmc_service_order'])) {
            update_post_meta($post_id, '_kmc_service_order', absint($_POST['kmc_service_order']));
        }
    }

    // Slide
    if (isset($_POST['kmc_slide_nonce']) && wp_verify_nonce($_POST['kmc_slide_nonce'], 'kmc_slide_meta')) {
        if (isset($_POST['kmc_slide_caption'])) {
            update_post_meta($post_id, '_kmc_slide_caption', sanitize_textarea_field($_POST['kmc_slide_caption']));
        }
        if (isset($_POST['kmc_slide_link'])) {
            update_post_meta($post_id, '_kmc_slide_link', esc_url_raw($_POST['kmc_slide_link']));
        }
        if (isset($_POST['kmc_slide_link_text'])) {
            update_post_meta($post_id, '_kmc_slide_link_text', sanitize_text_field($_POST['kmc_slide_link_text']));
        }
        $active = isset($_POST['kmc_slide_active']) ? '1' : '0';
        update_post_meta($post_id, '_kmc_slide_active', $active);
    }
}
add_action('save_post', 'kmc_save_meta_boxes');
