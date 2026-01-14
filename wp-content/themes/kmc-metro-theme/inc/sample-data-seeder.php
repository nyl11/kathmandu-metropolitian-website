<?php

/**
 * Sample Data Seeder for KMC Theme
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Add admin menu for sample data seeder
 */
function kmc_add_seeder_menu()
{
    add_submenu_page(
        'tools.php',
        __('KMC Sample Data', 'kmc-metro'),
        __('KMC Sample Data', 'kmc-metro'),
        'manage_options',
        'kmc-seed-data',
        'kmc_seeder_page'
    );
}
add_action('admin_menu', 'kmc_add_seeder_menu');

/**
 * Render the seeder admin page
 */
function kmc_seeder_page()
{
    if (! current_user_can('manage_options')) {
        return;
    }

    $message = '';
    $message_type = '';

    // Handle form submission
    if (isset($_POST['kmc_seed_action']) && wp_verify_nonce($_POST['kmc_seed_nonce'], 'kmc_seed_data')) {
        $action = sanitize_text_field($_POST['kmc_seed_action']);

        if ($action === 'seed_all') {
            $results = kmc_seed_all_data();
            $message = sprintf(__('Sample data created: %s', 'kmc-metro'), implode(', ', $results));
            $message_type = 'success';
        } elseif ($action === 'delete_all') {
            kmc_delete_all_sample_data();
            $message = __('All sample data has been deleted.', 'kmc-metro');
            $message_type = 'warning';
        } else {
            $count = kmc_seed_single_type($action);
            $message = sprintf(__('Created %d items for %s.', 'kmc-metro'), $count, $action);
            $message_type = 'success';
        }
    }
?>
    <div class="wrap">
        <h1><?php esc_html_e('KMC Sample Data Seeder', 'kmc-metro'); ?></h1>

        <?php if ($message) : ?>
            <div class="notice notice-<?php echo esc_attr($message_type); ?> is-dismissible">
                <p><?php echo esc_html($message); ?></p>
            </div>
        <?php endif; ?>

        <div class="card" style="max-width: 800px; margin-top: 20px;">
            <h2><?php esc_html_e('Seed Sample Data', 'kmc-metro'); ?></h2>
            <p><?php esc_html_e('This will create dummy data for testing purposes. All created items will be marked for easy deletion.', 'kmc-metro'); ?></p>

            <form method="post" style="margin-top: 20px;">
                <?php wp_nonce_field('kmc_seed_data', 'kmc_seed_nonce'); ?>

                <table class="form-table">
                    <tr>
                        <th scope="row"><?php esc_html_e('Seed All Data', 'kmc-metro'); ?></th>
                        <td>
                            <button type="submit" name="kmc_seed_action" value="seed_all" class="button button-primary">
                                <?php esc_html_e('Create All Sample Data', 'kmc-metro'); ?>
                            </button>
                        </td>
                    </tr>
                </table>

                <hr>
                <h3><?php esc_html_e('Seed Individual Post Types', 'kmc-metro'); ?></h3>
                <table class="form-table">
                    <tr>
                        <th><?php esc_html_e('Officials', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="officials" class="button">Seed Officials (5)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Notices', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="notices" class="button">Seed Notices (20)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Procurement', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="procurement" class="button">Seed Procurement (10)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Services', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="services" class="button">Seed Services (12)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Mobile Apps', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="apps" class="button">Seed Apps (4)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Gallery', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="gallery" class="button">Seed Gallery (8)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Documents', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="documents" class="button">Seed Documents (15)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Ward Offices', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="wards" class="button">Seed Wards (32)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('News', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="news" class="button">Seed News (10)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Hero Slides', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="slides" class="button">Seed Slides (5)</button></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Pages', 'kmc-metro'); ?></th>
                        <td><button type="submit" name="kmc_seed_action" value="pages" class="button">Seed Pages (10)</button></td>
                    </tr>
                </table>

                <hr>
                <h3 style="color: #dc2626;"><?php esc_html_e('Danger Zone', 'kmc-metro'); ?></h3>
                <table class="form-table">
                    <tr>
                        <th><?php esc_html_e('Delete Sample Data', 'kmc-metro'); ?></th>
                        <td>
                            <button type="submit" name="kmc_seed_action" value="delete_all" class="button" style="background: #dc2626; color: white; border-color: #dc2626;" onclick="return confirm('<?php esc_attr_e('Are you sure?', 'kmc-metro'); ?>');">
                                <?php esc_html_e('Delete All Sample Data', 'kmc-metro'); ?>
                            </button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
<?php
}

/**
 * Seed all sample data
 */
function kmc_seed_all_data()
{
    $results = array();

    $results[] = kmc_seed_single_type('officials') . ' Officials';
    $results[] = kmc_seed_single_type('notices') . ' Notices';
    $results[] = kmc_seed_single_type('procurement') . ' Procurement';
    $results[] = kmc_seed_single_type('services') . ' Services';
    $results[] = kmc_seed_single_type('apps') . ' Apps';
    $results[] = kmc_seed_single_type('gallery') . ' Gallery';
    $results[] = kmc_seed_single_type('documents') . ' Documents';
    $results[] = kmc_seed_single_type('wards') . ' Wards';
    $results[] = kmc_seed_single_type('news') . ' News';
    $results[] = kmc_seed_single_type('slides') . ' Slides';

    return $results;
}

/**
 * Seed single post type
 */
function kmc_seed_single_type($type)
{
    switch ($type) {
        case 'officials':
            return kmc_seed_officials();
        case 'notices':
            return kmc_seed_notices();
        case 'procurement':
            return kmc_seed_procurement();
        case 'services':
            return kmc_seed_services();
        case 'apps':
            return kmc_seed_apps();
        case 'gallery':
            return kmc_seed_gallery();
        case 'documents':
            return kmc_seed_documents();
        case 'wards':
            return kmc_seed_wards();
        case 'news':
            return kmc_seed_news();
        case 'slides':
            return kmc_seed_slides();
        case 'pages':
            return kmc_seed_pages();
        default:
            return 0;
    }
}

/**
 * Seed Officials
 */
function kmc_seed_officials()
{
    $officials = array(
        array('name' => 'बालेन शाह', 'position' => 'महानगरप्रमुख (Mayor)', 'email' => 'mayor@kathmandu.gov.np', 'phone' => '+977-1-4268437', 'order' => 1),
        array('name' => 'सुनिता डंगोल', 'position' => 'उपमहानगरप्रमुख (Deputy Mayor)', 'email' => 'deputymayor@kathmandu.gov.np', 'phone' => '+977-1-4268438', 'order' => 2),
        array('name' => 'देवेन्द्र दाहाल', 'position' => 'प्रमुख प्रशासकीय अधिकृत (CAO)', 'email' => 'cao@kathmandu.gov.np', 'phone' => '+977-1-4268439', 'order' => 3),
        array('name' => 'राम प्रसाद श्रेष्ठ', 'position' => 'सूचना अधिकारी', 'email' => 'info@kathmandu.gov.np', 'phone' => '+977-1-4268440', 'order' => 4),
        array('name' => 'सरिता तामाङ', 'position' => 'प्रवक्ता', 'email' => 'spokesperson@kathmandu.gov.np', 'phone' => '+977-1-4268441', 'order' => 5),
    );

    $count = 0;
    foreach ($officials as $official) {
        $post_id = wp_insert_post(array(
            'post_title'   => $official['name'],
            'post_type'    => 'kmc_official',
            'post_status'  => 'publish',
            'post_content' => sprintf('%s is serving at Kathmandu Metropolitan City.', $official['name']),
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_official_position', $official['position']);
            update_post_meta($post_id, '_kmc_official_email', $official['email']);
            update_post_meta($post_id, '_kmc_official_phone', $official['phone']);
            update_post_meta($post_id, '_kmc_official_order', $official['order']);
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed Notices
 */
function kmc_seed_notices()
{
    $notices = array(
        'भवन निर्माण सम्बन्धी सूचना',
        'कर तिर्न आह्वान',
        'नयाँ नीति लागू भएको सूचना',
        'बैठक स्थगित सूचना',
        'जनता दिवस सम्बन्धी सूचना',
        'कर्मचारी बढुवा सूची',
        'बोलपत्र आह्वान',
        'प्रेस विज्ञप्ति',
        'सार्वजनिक बिदा सूचना',
        'तलब भत्ता वितरण सूचना',
        'स्वास्थ्य शिविर आयोजना',
        'जनशक्ति माग सूचना',
        'प्रशिक्षण कार्यक्रम',
        'बैठक आह्वान',
        'सडक मर्मत सूचना',
        'पानी आपूर्ति सूचना',
        'विद्युत् कटौती सूचना',
        'नक्सा पास सूचना',
        'सम्पत्ति कर सूचना',
        'सामाजिक सुरक्षा भत्ता',
    );

    $count = 0;
    foreach ($notices as $notice) {
        $post_id = wp_insert_post(array(
            'post_title'   => $notice,
            'post_type'    => 'kmc_notice',
            'post_status'  => 'publish',
            'post_content' => "यो सूचना काठमाडौं महानगरपालिकाबाट जारी गरिएको हो। सम्बन्धित सबैको जानकारीको लागि यो सूचना प्रकाशित गरिएको छ।",
            'post_date'    => date('Y-m-d H:i:s', strtotime('-' . rand(1, 30) . ' days')),
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_notice_priority', array('normal', 'important', 'urgent')[rand(0, 2)]);
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed Procurement
 */
function kmc_seed_procurement()
{
    $items = array(
        array('title' => 'सडक निर्माण कार्य', 'status' => 'open'),
        array('title' => 'कार्यालय फर्निचर खरिद', 'status' => 'open'),
        array('title' => 'कम्प्युटर उपकरण खरिद', 'status' => 'open'),
        array('title' => 'स्वास्थ्य सामग्री आपूर्ति', 'status' => 'closed'),
        array('title' => 'भवन मर्मत कार्य', 'status' => 'open'),
        array('title' => 'सफाई सेवा ठेक्का', 'status' => 'awarded'),
        array('title' => 'पार्क निर्माण', 'status' => 'closed'),
        array('title' => 'नाला निर्माण कार्य', 'status' => 'open'),
        array('title' => 'विद्युतीय सामान', 'status' => 'closed'),
        array('title' => 'सुरक्षा सेवा ठेक्का', 'status' => 'awarded'),
    );

    $count = 0;
    foreach ($items as $item) {
        $post_id = wp_insert_post(array(
            'post_title'   => $item['title'],
            'post_type'    => 'kmc_procurement',
            'post_status'  => 'publish',
            'post_content' => 'विस्तृत विवरणको लागि कृपया कार्यालयमा सम्पर्क गर्नुहोस्।',
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_procurement_status', $item['status']);
            update_post_meta($post_id, '_kmc_procurement_deadline', date('Y-m-d', strtotime('+' . rand(7, 30) . ' days')));
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed Services
 */
function kmc_seed_services()
{
    $services = array(
        array('title' => 'जन्म दर्ता', 'icon' => 'fas fa-baby', 'fee' => 'निःशुल्क'),
        array('title' => 'मृत्यु दर्ता', 'icon' => 'fas fa-cross', 'fee' => 'निःशुल्क'),
        array('title' => 'विवाह दर्ता', 'icon' => 'fas fa-ring', 'fee' => 'रु. 100'),
        array('title' => 'नाता प्रमाणित', 'icon' => 'fas fa-users', 'fee' => 'रु. 50'),
        array('title' => 'व्यवसाय दर्ता', 'icon' => 'fas fa-store', 'fee' => 'रु. 500'),
        array('title' => 'घर नम्बर', 'icon' => 'fas fa-home', 'fee' => 'रु. 200'),
        array('title' => 'नक्सा पास', 'icon' => 'fas fa-building', 'fee' => 'क्षेत्रफल अनुसार'),
        array('title' => 'सम्पत्ति कर', 'icon' => 'fas fa-coins', 'fee' => 'मूल्याङ्कन अनुसार'),
        array('title' => 'सामाजिक सुरक्षा', 'icon' => 'fas fa-hand-holding-heart', 'fee' => 'निःशुल्क'),
        array('title' => 'घरबाटो प्रमाणित', 'icon' => 'fas fa-road', 'fee' => 'रु. 100'),
        array('title' => 'जग्गाधनी प्रमाणपत्र', 'icon' => 'fas fa-file-alt', 'fee' => 'रु. 200'),
        array('title' => 'सिफारिस पत्र', 'icon' => 'fas fa-file-signature', 'fee' => 'रु. 50'),
    );

    $count = 0;
    foreach ($services as $service) {
        $post_id = wp_insert_post(array(
            'post_title'   => $service['title'],
            'post_type'    => 'kmc_service',
            'post_status'  => 'publish',
            'post_content' => 'यस सेवाको लागि आवश्यक कागजात सहित वडा कार्यालयमा आवेदन दिनुहोस्।',
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_service_icon', $service['icon']);
            update_post_meta($post_id, '_kmc_service_fee', $service['fee']);
            update_post_meta($post_id, '_kmc_service_duration', rand(1, 7) . ' दिन');
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed Apps
 */
function kmc_seed_apps()
{
    $apps = array(
        array('name' => 'KMC Connect', 'android' => 'https://play.google.com/', 'ios' => 'https://apps.apple.com/'),
        array('name' => 'Nagarik App', 'android' => 'https://play.google.com/', 'ios' => 'https://apps.apple.com/'),
        array('name' => 'KMC Tax', 'android' => 'https://play.google.com/', 'ios' => ''),
        array('name' => 'Smart City KTM', 'android' => 'https://play.google.com/', 'ios' => 'https://apps.apple.com/'),
    );

    $count = 0;
    foreach ($apps as $app) {
        $post_id = wp_insert_post(array(
            'post_title'   => $app['name'],
            'post_type'    => 'kmc_app',
            'post_status'  => 'publish',
            'post_excerpt' => 'Official mobile application from Kathmandu Metropolitan City.',
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_app_android', $app['android']);
            update_post_meta($post_id, '_kmc_app_ios', $app['ios']);
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed Gallery
 */
function kmc_seed_gallery()
{
    $items = array(
        'पशुपतिनाथ मन्दिर',
        'स्वयम्भूनाथ स्तूप',
        'बौद्धनाथ स्तूप',
        'काठमाडौं दरबार स्क्वायर',
        'सिंहदरबार',
        'रानीपोखरी',
        'नारायणहिटी दरबार',
        'घण्टाघर',
    );

    $count = 0;
    foreach ($items as $item) {
        $post_id = wp_insert_post(array(
            'post_title'   => $item,
            'post_type'    => 'kmc_gallery',
            'post_status'  => 'publish',
            'post_content' => 'काठमाडौंको ऐतिहासिक स्थल।',
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed Documents
 */
function kmc_seed_documents()
{
    $docs = array(
        'वार्षिक प्रतिवेदन २०८०',
        'बजेट प्रस्तुति २०८१',
        'नगर विकास योजना',
        'कर्मचारी नियमावली',
        'भवन निर्माण मापदण्ड',
        'व्यवसाय कर निर्देशिका',
        'जन्म दर्ता फारम',
        'विवाह दर्ता फारम',
        'व्यवसाय दर्ता फारम',
        'घर नक्सा निवेदन',
        'सम्पत्ति कर गणना',
        'सामाजिक सुरक्षा निर्देशिका',
        'खानेपानी नीति',
        'फोहोर व्यवस्थापन नीति',
        'सडक मापदण्ड',
    );

    $count = 0;
    foreach ($docs as $doc) {
        $post_id = wp_insert_post(array(
            'post_title'   => $doc,
            'post_type'    => 'kmc_document',
            'post_status'  => 'publish',
            'post_content' => 'यो कागजात काठमाडौं महानगरपालिकाबाट प्रकाशित भएको हो।',
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_document_size', rand(100, 5000) . ' KB');
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed Ward Offices
 */
function kmc_seed_wards()
{
    $count = 0;
    for ($i = 1; $i <= 32; $i++) {
        $post_id = wp_insert_post(array(
            'post_title'   => sprintf('वडा कार्यालय नं. %d', $i),
            'post_type'    => 'kmc_ward',
            'post_status'  => 'publish',
            'post_content' => sprintf('वडा नं. %d, काठमाडौं महानगरपालिका।', $i),
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_ward_number', $i);
            update_post_meta($post_id, '_kmc_ward_phone', sprintf('+977-1-426%04d', $i));
            update_post_meta($post_id, '_kmc_ward_email', sprintf('ward%d@kathmandu.gov.np', $i));
            update_post_meta($post_id, '_kmc_ward_address', sprintf('Ward %d, Kathmandu', $i));
            update_post_meta($post_id, '_kmc_ward_chairperson', sprintf('वडा अध्यक्ष %d', $i));
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed News
 */
function kmc_seed_news()
{
    $news = array(
        'महानगरप्रमुखको नयाँ पहल',
        'सडक विस्तार कार्यक्रम सुरु',
        'नयाँ पार्क उद्घाटन',
        'स्वास्थ्य शिविर सम्पन्न',
        'शिक्षा सुधार कार्यक्रम',
        'वातावरण संरक्षण अभियान',
        'युवा रोजगारी कार्यक्रम',
        'महिला सशक्तिकरण',
        'स्मार्ट सिटी योजना',
        'डिजिटल सेवा विस्तार',
    );

    $count = 0;
    foreach ($news as $item) {
        $post_id = wp_insert_post(array(
            'post_title'   => $item,
            'post_type'    => 'kmc_news',
            'post_status'  => 'publish',
            'post_content' => 'काठमाडौं महानगरपालिकाको नवीनतम समाचार। विस्तृत जानकारीको लागि कार्यालयमा सम्पर्क गर्नुहोस्।',
            'post_date'    => date('Y-m-d H:i:s', strtotime('-' . rand(1, 60) . ' days')),
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed Hero Slides
 */
function kmc_seed_slides()
{
    $slides = array(
        array('title' => 'स्वागतम्', 'caption' => 'काठमाडौं महानगरपालिकामा स्वागत छ'),
        array('title' => 'डिजिटल सेवा', 'caption' => 'अनलाइन सेवाहरू उपलब्ध छन्'),
        array('title' => 'सहरको विकास', 'caption' => 'हाम्रो सहर, हाम्रो गौरव'),
        array('title' => 'पर्यटन', 'caption' => 'विश्व सम्पदामा सूचीकृत शहर'),
        array('title' => 'सेवा', 'caption' => 'नागरिकको सेवामा तत्पर'),
    );

    $count = 0;
    foreach ($slides as $slide) {
        $post_id = wp_insert_post(array(
            'post_title'   => $slide['title'],
            'post_type'    => 'kmc_slide',
            'post_status'  => 'publish',
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_kmc_slide_caption', $slide['caption']);
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Seed Pages
 */
function kmc_seed_pages()
{
    $pages = array(
        array('title' => 'About / परिचय', 'slug' => 'about', 'template' => 'page-about.php'),
        array('title' => 'Services / सेवाहरू', 'slug' => 'services', 'template' => ''),
        array('title' => 'Reports / प्रतिवेदन', 'slug' => 'reports', 'template' => 'page-reports.php'),
        array('title' => 'Downloads / डाउनलोड', 'slug' => 'downloads', 'template' => 'page-downloads.php'),
        array('title' => 'Ward Offices / वडा कार्यालय', 'slug' => 'wards', 'template' => 'page-wards.php'),
        array('title' => 'Officials / पदाधिकारीहरू', 'slug' => 'officials', 'template' => 'page-officials.php'),
        array('title' => 'Right to Information / सूचनाको हक', 'slug' => 'rti', 'template' => 'page-rti.php'),
        array('title' => 'Contact / सम्पर्क', 'slug' => 'contact', 'template' => 'page-contact.php'),
        array('title' => 'Sitemap / साइटम्याप', 'slug' => 'sitemap', 'template' => 'page-sitemap.php'),
        array('title' => 'Gallery / ग्यालेरी', 'slug' => 'gallery', 'template' => ''),
    );

    $count = 0;
    foreach ($pages as $page) {
        $existing = get_page_by_path($page['slug']);
        if ($existing) continue;

        $post_id = wp_insert_post(array(
            'post_title'  => $page['title'],
            'post_name'   => $page['slug'],
            'post_type'   => 'page',
            'post_status' => 'publish',
        ));

        if ($post_id && ! is_wp_error($post_id)) {
            if ($page['template']) {
                update_post_meta($post_id, '_wp_page_template', $page['template']);
            }
            update_post_meta($post_id, '_kmc_sample_data', '1');
            $count++;
        }
    }
    return $count;
}

/**
 * Delete all sample data
 */
function kmc_delete_all_sample_data()
{
    $post_types = array(
        'kmc_official',
        'kmc_notice',
        'kmc_procurement',
        'kmc_service',
        'kmc_app',
        'kmc_gallery',
        'kmc_document',
        'kmc_ward',
        'kmc_news',
        'kmc_slide',
        'page',
    );

    foreach ($post_types as $post_type) {
        $posts = get_posts(array(
            'post_type'      => $post_type,
            'posts_per_page' => -1,
            'meta_key'       => '_kmc_sample_data',
            'meta_value'     => '1',
            'post_status'    => 'any',
        ));

        foreach ($posts as $post) {
            wp_delete_post($post->ID, true);
        }
    }
}
