<?php

/**
 * Security Functions
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Get client IP address
 */
function kmc_get_client_ip()
{
    $ip = '';

    if (isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = sanitize_text_field(wp_unslash($_SERVER['HTTP_CLIENT_IP']));
    } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = sanitize_text_field(wp_unslash($_SERVER['HTTP_X_FORWARDED_FOR']));
    } elseif (isset($_SERVER['REMOTE_ADDR'])) {
        $ip = sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR']));
    }

    // If multiple IPs, get the first one
    if (strpos($ip, ',') !== false) {
        $ips = explode(',', $ip);
        $ip = trim($ips[0]);
    }

    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '';
}

/**
 * Validate file upload
 */
function kmc_validate_file_upload($file, $allowed_types = array())
{
    if (empty($allowed_types)) {
        $allowed_types = array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif');
    }

    // Check if file exists
    if (! isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return new WP_Error('no_file', __('No file uploaded.', 'kmc-metro'));
    }

    // Check file size (10MB max)
    $max_size = 10 * 1024 * 1024;
    if ($file['size'] > $max_size) {
        return new WP_Error('file_too_large', __('File size exceeds maximum allowed (10MB).', 'kmc-metro'));
    }

    // Check file type
    $file_info = wp_check_filetype($file['name']);
    $ext = strtolower($file_info['ext']);

    if (! in_array($ext, $allowed_types, true)) {
        return new WP_Error('invalid_type', __('File type not allowed.', 'kmc-metro'));
    }

    // Verify MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed_mimes = array(
        'pdf'  => 'application/pdf',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls'  => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
    );

    if (isset($allowed_mimes[$ext]) && $mime !== $allowed_mimes[$ext]) {
        // Allow for some variations in JPEG MIME type
        if (! ($ext === 'jpg' && $mime === 'image/jpeg')) {
            return new WP_Error('mime_mismatch', __('File type does not match extension.', 'kmc-metro'));
        }
    }

    return true;
}

/**
 * Sanitize HTML with allowed tags
 */
function kmc_sanitize_html($content, $context = 'default')
{
    $allowed_tags = array(
        'default' => array(
            'a'      => array('href' => array(), 'title' => array(), 'target' => array(), 'rel' => array()),
            'br'     => array(),
            'em'     => array(),
            'strong' => array(),
            'p'      => array(),
            'ul'     => array(),
            'ol'     => array(),
            'li'     => array(),
            'h1'     => array(),
            'h2'     => array(),
            'h3'     => array(),
            'h4'     => array(),
            'h5'     => array(),
            'h6'     => array(),
        ),
        'extended' => array(
            'a'          => array('href' => array(), 'title' => array(), 'target' => array(), 'rel' => array(), 'class' => array()),
            'br'         => array(),
            'em'         => array(),
            'strong'     => array(),
            'p'          => array('class' => array()),
            'span'       => array('class' => array()),
            'div'        => array('class' => array(), 'id' => array()),
            'ul'         => array('class' => array()),
            'ol'         => array('class' => array()),
            'li'         => array('class' => array()),
            'h1'         => array('class' => array()),
            'h2'         => array('class' => array()),
            'h3'         => array('class' => array()),
            'h4'         => array('class' => array()),
            'h5'         => array('class' => array()),
            'h6'         => array('class' => array()),
            'img'        => array('src' => array(), 'alt' => array(), 'class' => array(), 'width' => array(), 'height' => array()),
            'table'      => array('class' => array()),
            'thead'      => array(),
            'tbody'      => array(),
            'tr'         => array(),
            'th'         => array('scope' => array()),
            'td'         => array(),
            'blockquote' => array('class' => array()),
        ),
    );

    $tags = isset($allowed_tags[$context]) ? $allowed_tags[$context] : $allowed_tags['default'];

    return wp_kses($content, $tags);
}

/**
 * Rate limiter for actions
 */
function kmc_check_rate_limit($action, $max_requests = 10, $time_window = 3600)
{
    $ip = kmc_get_client_ip();
    $key = 'kmc_rate_' . md5($action . $ip);
    $current = get_transient($key);

    if (false === $current) {
        set_transient($key, 1, $time_window);
        return true;
    }

    if ($current >= $max_requests) {
        return false;
    }

    set_transient($key, $current + 1, $time_window);
    return true;
}

/**
 * Honeypot field for forms
 */
function kmc_honeypot_field()
{
    echo '<div style="position:absolute;left:-9999px;"><label for="kmc_hp">Leave this empty</label><input type="text" name="kmc_hp" id="kmc_hp" value="" tabindex="-1" autocomplete="off"></div>';
}

/**
 * Check honeypot
 */
function kmc_check_honeypot()
{
    if (isset($_POST['kmc_hp']) && ! empty($_POST['kmc_hp'])) {
        return false; // Bot detected
    }
    return true;
}

/**
 * Remove sensitive information from error messages
 */
function kmc_generic_login_error($error)
{
    return __('Invalid login credentials.', 'kmc-metro');
}
add_filter('login_errors', 'kmc_generic_login_error');

/**
 * Disable XML-RPC
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Remove WordPress version from head
 */
remove_action('wp_head', 'wp_generator');

/**
 * Disable REST API for non-authenticated users (optional - comment out if API is needed)
 */
function kmc_rest_authentication($access)
{
    // Allow access to specific endpoints
    $allowed_routes = array(
        '/wp/v2/pages',
        '/wp/v2/posts',
    );

    if (! is_user_logged_in()) {
        $route = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field($_SERVER['REQUEST_URI']) : '';

        foreach ($allowed_routes as $allowed) {
            if (strpos($route, $allowed) !== false) {
                return $access;
            }
        }
    }

    return $access;
}
// Uncomment the line below to enable REST API restrictions
// add_filter( 'rest_authentication_errors', 'kmc_rest_authentication' );

/**
 * Add security headers
 */
function kmc_security_headers()
{
    if (! is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}
add_action('send_headers', 'kmc_security_headers');
