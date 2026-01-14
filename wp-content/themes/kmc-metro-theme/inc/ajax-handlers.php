<?php

/**
 * AJAX Handlers
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * AJAX: Load More Notices
 */
function kmc_ajax_load_notices()
{
    check_ajax_referer('kmc_ajax_nonce', 'nonce');

    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : '';
    $page = isset($_POST['page']) ? absint($_POST['page']) : 1;
    $per_page = isset($_POST['per_page']) ? absint($_POST['per_page']) : 5;

    $args = array(
        'post_type'      => 'kmc_notice',
        'posts_per_page' => $per_page,
        'paged'          => $page,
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

    $notices = new WP_Query($args);

    if ($notices->have_posts()) {
        ob_start();
        while ($notices->have_posts()) {
            $notices->the_post();
            $priority = get_post_meta(get_the_ID(), '_kmc_notice_priority', true);
?>
            <li class="notice-item">
                <div class="notice-date">
                    <span class="notice-date-day"><?php echo get_the_date('d'); ?></span>
                    <span class="notice-date-month"><?php echo get_the_date('M'); ?></span>
                </div>
                <div class="notice-content">
                    <h4 class="notice-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        <?php if ($priority && $priority !== 'normal') : ?>
                            <span class="notice-priority <?php echo esc_attr($priority); ?>">
                                <?php echo esc_html(ucfirst($priority)); ?>
                            </span>
                        <?php endif; ?>
                    </h4>
                </div>
            </li>
<?php
        }
        $html = ob_get_clean();
        wp_reset_postdata();

        wp_send_json_success(array(
            'html'     => $html,
            'has_more' => $notices->max_num_pages > $page,
        ));
    } else {
        wp_send_json_error(array('message' => __('No more notices found.', 'kmc-metro')));
    }
}
add_action('wp_ajax_kmc_load_notices', 'kmc_ajax_load_notices');
add_action('wp_ajax_nopriv_kmc_load_notices', 'kmc_ajax_load_notices');

/**
 * AJAX: Submit Contact Form
 */
function kmc_ajax_contact_form()
{
    check_ajax_referer('kmc_contact_form', 'kmc_contact_nonce');

    // Rate limiting
    $ip = kmc_get_client_ip();
    $rate_key = 'kmc_contact_rate_' . md5($ip);
    $rate_count = get_transient($rate_key);

    if ($rate_count && $rate_count >= 5) {
        wp_send_json_error(array('message' => __('Too many submissions. Please try again later.', 'kmc-metro')));
    }

    // Validate fields
    $name = isset($_POST['kmc_name']) ? sanitize_text_field($_POST['kmc_name']) : '';
    $email = isset($_POST['kmc_email']) ? sanitize_email($_POST['kmc_email']) : '';
    $phone = isset($_POST['kmc_phone']) ? sanitize_text_field($_POST['kmc_phone']) : '';
    $subject = isset($_POST['kmc_subject']) ? sanitize_text_field($_POST['kmc_subject']) : '';
    $message = isset($_POST['kmc_message']) ? sanitize_textarea_field($_POST['kmc_message']) : '';

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        wp_send_json_error(array('message' => __('Please fill in all required fields.', 'kmc-metro')));
    }

    if (! is_email($email)) {
        wp_send_json_error(array('message' => __('Please enter a valid email address.', 'kmc-metro')));
    }

    // Save to database
    global $wpdb;
    $table_name = $wpdb->prefix . 'kmc_contact_submissions';

    // Create table if not exists
    kmc_create_contact_table();

    $result = $wpdb->insert(
        $table_name,
        array(
            'name'            => $name,
            'email'           => $email,
            'phone'           => $phone,
            'subject'         => $subject,
            'message'         => $message,
            'submission_date' => current_time('mysql'),
            'status'          => 'unread',
            'ip_address'      => $ip,
        ),
        array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
    );

    if ($result) {
        // Send email notification
        $admin_email = kmc_get_option('contact_email', get_option('admin_email'));
        $email_subject = sprintf(__('[KMC Contact] %s', 'kmc-metro'), $subject);
        $email_body = sprintf(
            __("Name: %s\nEmail: %s\nPhone: %s\nSubject: %s\n\nMessage:\n%s", 'kmc-metro'),
            $name,
            $email,
            $phone,
            $subject,
            $message
        );

        wp_mail($admin_email, $email_subject, $email_body);

        // Update rate limit
        set_transient($rate_key, ($rate_count ? $rate_count + 1 : 1), HOUR_IN_SECONDS);

        wp_send_json_success(array('message' => __('Thank you! Your message has been sent.', 'kmc-metro')));
    } else {
        wp_send_json_error(array('message' => __('An error occurred. Please try again.', 'kmc-metro')));
    }
}
add_action('wp_ajax_kmc_contact_form', 'kmc_ajax_contact_form');
add_action('wp_ajax_nopriv_kmc_contact_form', 'kmc_ajax_contact_form');

/**
 * AJAX: Live Search
 */
function kmc_ajax_live_search()
{
    check_ajax_referer('kmc_ajax_nonce', 'nonce');

    $query = isset($_POST['query']) ? sanitize_text_field($_POST['query']) : '';

    if (strlen($query) < 3) {
        wp_send_json_error(array('message' => __('Please enter at least 3 characters.', 'kmc-metro')));
    }

    $args = array(
        'post_type'      => array('page', 'post', 'kmc_notice', 'kmc_news', 'kmc_document'),
        'posts_per_page' => 10,
        's'              => $query,
    );

    $results = new WP_Query($args);

    if ($results->have_posts()) {
        $items = array();
        while ($results->have_posts()) {
            $results->the_post();
            $items[] = array(
                'title' => get_the_title(),
                'url'   => get_the_permalink(),
                'type'  => get_post_type_object(get_post_type())->labels->singular_name,
            );
        }
        wp_reset_postdata();

        wp_send_json_success(array('results' => $items));
    } else {
        wp_send_json_error(array('message' => __('No results found.', 'kmc-metro')));
    }
}
add_action('wp_ajax_kmc_live_search', 'kmc_ajax_live_search');
add_action('wp_ajax_nopriv_kmc_live_search', 'kmc_ajax_live_search');

/**
 * Create contact submissions table
 */
function kmc_create_contact_table()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'kmc_contact_submissions';
    $charset_collate = $wpdb->get_charset_collate();

    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        $sql = "CREATE TABLE $table_name (
            id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(50),
            subject VARCHAR(255),
            message LONGTEXT,
            submission_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            status VARCHAR(20) DEFAULT 'unread',
            ip_address VARCHAR(45)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
add_action('after_switch_theme', 'kmc_create_contact_table');
