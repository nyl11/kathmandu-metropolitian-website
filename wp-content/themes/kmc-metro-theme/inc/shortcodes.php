<?php

/**
 * Shortcodes
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Services Shortcode
 * Usage: [kmc_services limit="8" columns="4"]
 */
function kmc_services_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'limit'   => 8,
        'columns' => 4,
    ), $atts, 'kmc_services');

    $services = new WP_Query(array(
        'post_type'      => 'kmc_service',
        'posts_per_page' => intval($atts['limit']),
        'orderby'        => 'meta_value_num',
        'meta_key'       => '_kmc_service_order',
        'order'          => 'ASC',
    ));

    if (! $services->have_posts()) {
        return '<p>' . esc_html__('No services found.', 'kmc-metro') . '</p>';
    }

    ob_start();
?>
    <div class="services-grid" style="grid-template-columns: repeat(<?php echo intval($atts['columns']); ?>, 1fr);">
        <?php while ($services->have_posts()) : $services->the_post();
            $icon = get_post_meta(get_the_ID(), '_kmc_service_icon', true);
            $color = get_post_meta(get_the_ID(), '_kmc_service_color', true);
            $link = get_post_meta(get_the_ID(), '_kmc_service_link', true);
            $link = $link ? $link : get_the_permalink();
        ?>
            <a href="<?php echo esc_url($link); ?>" class="service-card bg-<?php echo esc_attr($color ? $color : 'blue'); ?>">
                <?php if ($icon) : ?>
                    <span class="service-card-icon"><i class="<?php echo esc_attr($icon); ?>"></i></span>
                <?php endif; ?>
                <h3 class="service-card-title"><?php the_title(); ?></h3>
            </a>
        <?php endwhile; ?>
    </div>
<?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('kmc_services', 'kmc_services_shortcode');

/**
 * Notices Shortcode
 * Usage: [kmc_notices type="vital" limit="5"]
 */
function kmc_notices_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'type'  => '',
        'limit' => 5,
    ), $atts, 'kmc_notices');

    $args = array(
        'post_type'      => 'kmc_notice',
        'posts_per_page' => intval($atts['limit']),
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if ($atts['type']) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'kmc_notice_category',
                'field'    => 'slug',
                'terms'    => $atts['type'],
            ),
        );
    }

    $notices = new WP_Query($args);

    if (! $notices->have_posts()) {
        return '<p>' . esc_html__('No notices found.', 'kmc-metro') . '</p>';
    }

    ob_start();
?>
    <ul class="notice-list">
        <?php while ($notices->have_posts()) : $notices->the_post();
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
                            <span class="notice-priority <?php echo esc_attr($priority); ?>"><?php echo esc_html(ucfirst($priority)); ?></span>
                        <?php endif; ?>
                    </h4>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>
<?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('kmc_notices', 'kmc_notices_shortcode');

/**
 * Officials Shortcode
 * Usage: [kmc_officials limit="3"]
 */
function kmc_officials_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'limit' => 3,
    ), $atts, 'kmc_officials');

    $officials = new WP_Query(array(
        'post_type'      => 'kmc_official',
        'posts_per_page' => intval($atts['limit']),
        'orderby'        => 'meta_value_num',
        'meta_key'       => '_kmc_official_order',
        'order'          => 'ASC',
    ));

    if (! $officials->have_posts()) {
        return '<p>' . esc_html__('No officials found.', 'kmc-metro') . '</p>';
    }

    ob_start();
?>
    <div class="officials-grid grid grid-3">
        <?php while ($officials->have_posts()) : $officials->the_post();
            $position = get_post_meta(get_the_ID(), '_kmc_official_position', true);
            $email = get_post_meta(get_the_ID(), '_kmc_official_email', true);
            $phone = get_post_meta(get_the_ID(), '_kmc_official_phone', true);
        ?>
            <div class="official-card">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('kmc-official', array('class' => 'official-photo')); ?>
                <?php endif; ?>
                <h3 class="official-name"><?php the_title(); ?></h3>
                <?php if ($position) : ?>
                    <p class="official-position"><?php echo esc_html($position); ?></p>
                <?php endif; ?>
                <div class="official-contact">
                    <?php if ($email) : ?>
                        <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo kmc_get_icon('email'); ?></a>
                    <?php endif; ?>
                    <?php if ($phone) : ?>
                        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo kmc_get_icon('phone'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('kmc_officials', 'kmc_officials_shortcode');

/**
 * Contact Form Shortcode
 * Usage: [kmc_contact_form]
 */
function kmc_contact_form_shortcode()
{
    ob_start();
?>
    <form class="kmc-contact-form" id="kmc-contact-form" method="post" action="">
        <?php wp_nonce_field('kmc_contact_form', 'kmc_contact_nonce'); ?>

        <div class="form-group">
            <label for="kmc_name" class="form-label"><?php esc_html_e('Full Name', 'kmc-metro'); ?> <span class="required">*</span></label>
            <input type="text" id="kmc_name" name="kmc_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="kmc_email" class="form-label"><?php esc_html_e('Email Address', 'kmc-metro'); ?> <span class="required">*</span></label>
            <input type="email" id="kmc_email" name="kmc_email" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="kmc_phone" class="form-label"><?php esc_html_e('Phone Number', 'kmc-metro'); ?></label>
            <input type="tel" id="kmc_phone" name="kmc_phone" class="form-control">
        </div>

        <div class="form-group">
            <label for="kmc_subject" class="form-label"><?php esc_html_e('Subject', 'kmc-metro'); ?> <span class="required">*</span></label>
            <input type="text" id="kmc_subject" name="kmc_subject" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="kmc_message" class="form-label"><?php esc_html_e('Message', 'kmc-metro'); ?> <span class="required">*</span></label>
            <textarea id="kmc_message" name="kmc_message" class="form-control" rows="5" required></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary"><?php esc_html_e('Send Message', 'kmc-metro'); ?></button>
        </div>

        <div class="form-message" id="kmc-form-message"></div>
    </form>
<?php
    return ob_get_clean();
}
add_shortcode('kmc_contact_form', 'kmc_contact_form_shortcode');

/**
 * Language Switcher Shortcode
 * Usage: [kmc_language_switcher]
 */
function kmc_language_switcher_shortcode()
{
    ob_start();
?>
    <div class="language-switcher-shortcode">
        <?php
        if (function_exists('icl_get_languages')) {
            $languages = icl_get_languages('skip_missing=0');
            foreach ($languages as $lang) {
                $active = $lang['active'] ? ' active' : '';
                echo '<a href="' . esc_url($lang['url']) . '" class="lang-btn' . $active . '">' . esc_html($lang['native_name']) . '</a>';
            }
        } else {
            $current_lang = isset($_GET['lang']) ? sanitize_text_field($_GET['lang']) : 'en';
        ?>
            <a href="<?php echo esc_url(add_query_arg('lang', 'en')); ?>" class="lang-btn<?php echo $current_lang === 'en' ? ' active' : ''; ?>">English</a>
            <a href="<?php echo esc_url(add_query_arg('lang', 'ne')); ?>" class="lang-btn<?php echo $current_lang === 'ne' ? ' active' : ''; ?>">नेपाली</a>
        <?php
        }
        ?>
    </div>
<?php
    return ob_get_clean();
}
add_shortcode('kmc_language_switcher', 'kmc_language_switcher_shortcode');

/**
 * Search Form Shortcode
 * Usage: [kmc_search_form]
 */
function kmc_search_form_shortcode()
{
    return get_search_form(false);
}
add_shortcode('kmc_search_form', 'kmc_search_form_shortcode');

/**
 * Document List Shortcode
 * Usage: [kmc_document_list category="reports" limit="10"]
 */
function kmc_document_list_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'category' => '',
        'limit'    => 10,
    ), $atts, 'kmc_document_list');

    $args = array(
        'post_type'      => 'kmc_document',
        'posts_per_page' => intval($atts['limit']),
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if ($atts['category']) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'kmc_document_type',
                'field'    => 'slug',
                'terms'    => $atts['category'],
            ),
        );
    }

    $documents = new WP_Query($args);

    if (! $documents->have_posts()) {
        return '<p>' . esc_html__('No documents found.', 'kmc-metro') . '</p>';
    }

    ob_start();
?>
    <ul class="document-list">
        <?php while ($documents->have_posts()) : $documents->the_post(); ?>
            <li class="document-item">
                <?php echo kmc_get_icon('file-pdf'); ?>
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                <span class="document-date"><?php echo get_the_date(); ?></span>
            </li>
        <?php endwhile; ?>
    </ul>
<?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('kmc_document_list', 'kmc_document_list_shortcode');

/**
 * Procurement List Shortcode
 * Usage: [kmc_procurement_list status="open" limit="5"]
 */
function kmc_procurement_list_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'status' => '',
        'limit'  => 5,
    ), $atts, 'kmc_procurement_list');

    $args = array(
        'post_type'      => 'kmc_procurement',
        'posts_per_page' => intval($atts['limit']),
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    $procurement = new WP_Query($args);

    if (! $procurement->have_posts()) {
        return '<p>' . esc_html__('No procurement notices found.', 'kmc-metro') . '</p>';
    }

    ob_start();
?>
    <ul class="procurement-list">
        <?php while ($procurement->have_posts()) : $procurement->the_post(); ?>
            <li class="procurement-item">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                <span class="procurement-date"><?php echo get_the_date(); ?></span>
            </li>
        <?php endwhile; ?>
    </ul>
<?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('kmc_procurement_list', 'kmc_procurement_list_shortcode');
