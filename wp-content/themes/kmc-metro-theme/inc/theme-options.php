<?php

/**
 * Theme Options Panel
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Add Theme Options Menu
 */
function kmc_add_theme_options_page()
{
    add_theme_page(
        __('KMC Theme Options', 'kmc-metro'),
        __('KMC Options', 'kmc-metro'),
        'manage_options',
        'kmc-theme-options',
        'kmc_theme_options_page'
    );
}
add_action('admin_menu', 'kmc_add_theme_options_page');

/**
 * Register Theme Options
 */
function kmc_register_theme_options()
{
    register_setting('kmc_theme_options', 'kmc_theme_options', 'kmc_sanitize_options');

    // General Settings Section
    add_settings_section(
        'kmc_general_section',
        __('General Settings', 'kmc-metro'),
        'kmc_general_section_callback',
        'kmc-theme-options'
    );

    // Contact Settings Section
    add_settings_section(
        'kmc_contact_section',
        __('Contact Information', 'kmc-metro'),
        'kmc_contact_section_callback',
        'kmc-theme-options'
    );

    // Social Media Section
    add_settings_section(
        'kmc_social_section',
        __('Social Media Links', 'kmc-metro'),
        'kmc_social_section_callback',
        'kmc-theme-options'
    );

    // Footer Section
    add_settings_section(
        'kmc_footer_section',
        __('Footer Settings', 'kmc-metro'),
        'kmc_footer_section_callback',
        'kmc-theme-options'
    );

    // Add fields
    $fields = array(
        // General
        array('top_bar_tagline', __('Top Bar Tagline', 'kmc-metro'), 'text', 'kmc_general_section'),
        array('change_button_text', __('Change Button Text', 'kmc-metro'), 'text', 'kmc_general_section'),
        array('change_button_url', __('Change Button URL', 'kmc-metro'), 'url', 'kmc_general_section'),
        array('sticky_header', __('Enable Sticky Header', 'kmc-metro'), 'checkbox', 'kmc_general_section'),
        array('google_analytics', __('Google Analytics Code', 'kmc-metro'), 'textarea', 'kmc_general_section'),

        // Contact
        array('contact_phone', __('Phone Number', 'kmc-metro'), 'text', 'kmc_contact_section'),
        array('contact_email', __('Email Address', 'kmc-metro'), 'email', 'kmc_contact_section'),
        array('contact_address', __('Address', 'kmc-metro'), 'textarea', 'kmc_contact_section'),

        // Social
        array('social_facebook', __('Facebook URL', 'kmc-metro'), 'url', 'kmc_social_section'),
        array('social_twitter', __('Twitter URL', 'kmc-metro'), 'url', 'kmc_social_section'),
        array('social_instagram', __('Instagram URL', 'kmc-metro'), 'url', 'kmc_social_section'),
        array('social_youtube', __('YouTube URL', 'kmc-metro'), 'url', 'kmc_social_section'),

        // Footer
        array('footer_about_text', __('Footer About Text', 'kmc-metro'), 'textarea', 'kmc_footer_section'),
        array('footer_copyright', __('Copyright Text', 'kmc-metro'), 'text', 'kmc_footer_section'),
        array('footer_map_embed', __('Google Map Embed Code', 'kmc-metro'), 'textarea', 'kmc_footer_section'),
    );

    foreach ($fields as $field) {
        add_settings_field(
            $field[0],
            $field[1],
            'kmc_field_callback',
            'kmc-theme-options',
            $field[3],
            array(
                'id'   => $field[0],
                'type' => $field[2],
            )
        );
    }
}
add_action('admin_init', 'kmc_register_theme_options');

/**
 * Section Callbacks
 */
function kmc_general_section_callback()
{
    echo '<p>' . esc_html__('Configure general theme settings.', 'kmc-metro') . '</p>';
}

function kmc_contact_section_callback()
{
    echo '<p>' . esc_html__('Enter your contact information.', 'kmc-metro') . '</p>';
}

function kmc_social_section_callback()
{
    echo '<p>' . esc_html__('Add your social media profile URLs.', 'kmc-metro') . '</p>';
}

function kmc_footer_section_callback()
{
    echo '<p>' . esc_html__('Customize footer content.', 'kmc-metro') . '</p>';
}

/**
 * Field Callback
 */
function kmc_field_callback($args)
{
    $options = get_option('kmc_theme_options', array());
    $id = $args['id'];
    $type = $args['type'];
    $value = isset($options[$id]) ? $options[$id] : '';

    switch ($type) {
        case 'text':
        case 'url':
        case 'email':
            printf(
                '<input type="%s" id="%s" name="kmc_theme_options[%s]" value="%s" class="regular-text">',
                esc_attr($type),
                esc_attr($id),
                esc_attr($id),
                esc_attr($value)
            );
            break;

        case 'textarea':
            printf(
                '<textarea id="%s" name="kmc_theme_options[%s]" rows="4" class="large-text">%s</textarea>',
                esc_attr($id),
                esc_attr($id),
                esc_textarea($value)
            );
            break;

        case 'checkbox':
            printf(
                '<input type="checkbox" id="%s" name="kmc_theme_options[%s]" value="1" %s>',
                esc_attr($id),
                esc_attr($id),
                checked($value, '1', false)
            );
            break;
    }
}

/**
 * Sanitize Options
 */
function kmc_sanitize_options($input)
{
    $sanitized = array();

    $text_fields = array('top_bar_tagline', 'change_button_text', 'contact_phone', 'footer_copyright');
    $url_fields = array('change_button_url', 'social_facebook', 'social_twitter', 'social_instagram', 'social_youtube');
    $email_fields = array('contact_email');
    $textarea_fields = array('contact_address', 'footer_about_text', 'google_analytics');
    $html_fields = array('footer_map_embed');
    $checkbox_fields = array('sticky_header');

    foreach ($text_fields as $field) {
        if (isset($input[$field])) {
            $sanitized[$field] = sanitize_text_field($input[$field]);
        }
    }

    foreach ($url_fields as $field) {
        if (isset($input[$field])) {
            $sanitized[$field] = esc_url_raw($input[$field]);
        }
    }

    foreach ($email_fields as $field) {
        if (isset($input[$field])) {
            $sanitized[$field] = sanitize_email($input[$field]);
        }
    }

    foreach ($textarea_fields as $field) {
        if (isset($input[$field])) {
            $sanitized[$field] = sanitize_textarea_field($input[$field]);
        }
    }

    foreach ($html_fields as $field) {
        if (isset($input[$field])) {
            $sanitized[$field] = wp_kses($input[$field], array(
                'iframe' => array(
                    'src'             => array(),
                    'width'           => array(),
                    'height'          => array(),
                    'style'           => array(),
                    'frameborder'     => array(),
                    'allowfullscreen' => array(),
                    'loading'         => array(),
                ),
            ));
        }
    }

    foreach ($checkbox_fields as $field) {
        $sanitized[$field] = isset($input[$field]) ? '1' : '0';
    }

    return $sanitized;
}

/**
 * Theme Options Page
 */
function kmc_theme_options_page()
{
    if (! current_user_can('manage_options')) {
        return;
    }

    if (isset($_GET['settings-updated'])) {
        add_settings_error('kmc_messages', 'kmc_message', __('Settings Saved', 'kmc-metro'), 'updated');
    }

    settings_errors('kmc_messages');
?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

        <form action="options.php" method="post">
            <?php
            settings_fields('kmc_theme_options');
            do_settings_sections('kmc-theme-options');
            submit_button(__('Save Settings', 'kmc-metro'));
            ?>
        </form>
    </div>
<?php
}

/**
 * Admin Styles
 */
function kmc_admin_styles()
{
    $screen = get_current_screen();
    if ($screen->id === 'appearance_page_kmc-theme-options') {
        wp_enqueue_style('kmc-admin', KMC_THEME_URI . '/assets/css/admin.css', array(), KMC_THEME_VERSION);
    }
}
add_action('admin_enqueue_scripts', 'kmc_admin_styles');
