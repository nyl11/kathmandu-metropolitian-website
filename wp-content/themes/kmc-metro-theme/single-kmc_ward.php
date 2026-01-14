<?php

/**
 * Single: Ward Office
 *
 * @package KMC_Metro_Theme
 */

get_header();

$ward_id = get_the_ID();
$ward_number = get_post_meta($ward_id, '_kmc_ward_number', true);
$address = get_post_meta($ward_id, '_kmc_ward_address', true);
$phone = get_post_meta($ward_id, '_kmc_ward_phone', true);
$email = get_post_meta($ward_id, '_kmc_ward_email', true);
$chairperson = get_post_meta($ward_id, '_kmc_ward_chairperson', true);
?>

<?php kmc_breadcrumbs(); ?>

<article class="single-ward">

    <!-- Ward Header -->
    <section class="ward-header" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
        <div class="container">
            <div style="display: flex; align-items: center; gap: var(--spacing-lg);">
                <div class="ward-badge" style="width: 100px; height: 100px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <span style="font-size: 36px; font-weight: var(--font-weight-bold);"><?php echo esc_html($ward_number ? $ward_number : '1'); ?></span>
                    <span style="font-size: var(--font-size-sm); opacity: 0.8;"><?php esc_html_e('Ward', 'kmc-metro'); ?></span>
                </div>
                <div>
                    <h1 style="color: var(--text-white); font-size: var(--font-size-3xl); margin: 0 0 var(--spacing-sm);">
                        <?php the_title(); ?>
                    </h1>
                    <p style="opacity: 0.9; margin: 0;"><?php echo esc_html($address ? $address : __('Kathmandu Metropolitan City', 'kmc-metro')); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Ward Content -->
    <section class="section">
        <div class="container">
            <div class="grid grid-sidebar" style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--spacing-2xl);">

                <!-- Main Content -->
                <div class="ward-main">

                    <!-- About Ward -->
                    <div class="content-block" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-xl);">
                        <h2 style="margin-bottom: var(--spacing-lg);"><?php esc_html_e('About This Ward', 'kmc-metro'); ?></h2>
                        <div class="ward-content">
                            <?php the_content(); ?>
                            <?php if (! get_the_content()) : ?>
                                <p><?php printf(esc_html__('Ward %d serves the local community with various municipal services including birth/death registration, property related services, and social security programs.', 'kmc-metro'), $ward_number ? $ward_number : 1); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Chairperson -->
                    <?php if ($chairperson) : ?>
                        <div class="content-block" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-xl);">
                            <h2 style="margin-bottom: var(--spacing-lg);">
                                <i class="fas fa-user-tie" style="color: var(--primary-medium-blue); margin-right: var(--spacing-sm);"></i>
                                <?php esc_html_e('Ward Chairperson', 'kmc-metro'); ?>
                            </h2>
                            <div style="display: flex; align-items: center; gap: var(--spacing-lg); background: var(--bg-light-gray); padding: var(--spacing-lg); border-radius: var(--radius-lg);">
                                <div style="width: 80px; height: 80px; background: var(--primary-medium-blue); color: var(--text-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h3 style="margin: 0 0 var(--spacing-xs);"><?php echo esc_html($chairperson); ?></h3>
                                    <p style="margin: 0; color: var(--primary-medium-blue); font-weight: var(--font-weight-semibold);"><?php esc_html_e('Ward Chairperson', 'kmc-metro'); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Available Services -->
                    <div class="content-block" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                        <h2 style="margin-bottom: var(--spacing-lg);">
                            <i class="fas fa-concierge-bell" style="color: var(--primary-medium-blue); margin-right: var(--spacing-sm);"></i>
                            <?php esc_html_e('Available Services', 'kmc-metro'); ?>
                        </h2>
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: var(--spacing-md);">
                            <?php
                            $services = array(
                                array('title' => __('Birth Registration', 'kmc-metro'), 'icon' => 'fas fa-baby'),
                                array('title' => __('Death Registration', 'kmc-metro'), 'icon' => 'fas fa-cross'),
                                array('title' => __('Marriage Registration', 'kmc-metro'), 'icon' => 'fas fa-ring'),
                                array('title' => __('Relationship Certificate', 'kmc-metro'), 'icon' => 'fas fa-users'),
                                array('title' => __('House Number', 'kmc-metro'), 'icon' => 'fas fa-home'),
                                array('title' => __('Business Registration', 'kmc-metro'), 'icon' => 'fas fa-store'),
                                array('title' => __('Social Security', 'kmc-metro'), 'icon' => 'fas fa-hand-holding-heart'),
                                array('title' => __('Recommendation Letters', 'kmc-metro'), 'icon' => 'fas fa-file-signature'),
                            );
                            foreach ($services as $service) :
                            ?>
                                <div style="display: flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-md); background: var(--bg-light-gray); border-radius: var(--radius-md);">
                                    <i class="<?php echo esc_attr($service['icon']); ?>" style="color: var(--primary-medium-blue); width: 24px;"></i>
                                    <span><?php echo esc_html($service['title']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>

                <!-- Sidebar -->
                <aside class="ward-sidebar">

                    <!-- Contact Info -->
                    <div class="sidebar-card" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-lg);">
                        <h3 style="margin-bottom: var(--spacing-lg);"><?php esc_html_e('Contact Information', 'kmc-metro'); ?></h3>

                        <?php if ($address) : ?>
                            <div style="display: flex; gap: var(--spacing-md); margin-bottom: var(--spacing-md);">
                                <i class="fas fa-map-marker-alt" style="color: var(--primary-medium-blue); width: 20px; margin-top: 4px;"></i>
                                <span><?php echo esc_html($address); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($phone) : ?>
                            <div style="display: flex; gap: var(--spacing-md); margin-bottom: var(--spacing-md);">
                                <i class="fas fa-phone" style="color: var(--primary-medium-blue); width: 20px;"></i>
                                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                            </div>
                        <?php endif; ?>

                        <?php if ($email) : ?>
                            <div style="display: flex; gap: var(--spacing-md);">
                                <i class="fas fa-envelope" style="color: var(--primary-medium-blue); width: 20px;"></i>
                                <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Office Hours -->
                    <div class="sidebar-card" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-lg);">
                        <h3 style="margin-bottom: var(--spacing-lg);"><?php esc_html_e('Office Hours', 'kmc-metro'); ?></h3>
                        <div style="font-size: var(--font-size-sm);">
                            <div style="display: flex; justify-content: space-between; padding: var(--spacing-sm) 0; border-bottom: 1px solid #eee;">
                                <span><?php esc_html_e('Sunday - Thursday', 'kmc-metro'); ?></span>
                                <strong>10:00 - 17:00</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: var(--spacing-sm) 0; border-bottom: 1px solid #eee;">
                                <span><?php esc_html_e('Friday', 'kmc-metro'); ?></span>
                                <strong>10:00 - 15:00</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: var(--spacing-sm) 0;">
                                <span><?php esc_html_e('Saturday', 'kmc-metro'); ?></span>
                                <span style="color: var(--accent-red);"><?php esc_html_e('Closed', 'kmc-metro'); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="sidebar-card" style="background: var(--primary-dark-blue); color: var(--text-white); padding: var(--spacing-xl); border-radius: var(--radius-lg);">
                        <h3 style="color: var(--text-white); margin-bottom: var(--spacing-lg);"><?php esc_html_e('Quick Actions', 'kmc-metro'); ?></h3>
                        <a href="<?php echo esc_url(get_post_type_archive_link('kmc_service')); ?>" class="btn" style="width: 100%; background: var(--secondary-orange); color: var(--text-white); margin-bottom: var(--spacing-sm); text-align: center;">
                            <?php esc_html_e('View All Services', 'kmc-metro'); ?>
                        </a>
                        <a href="<?php echo esc_url(home_url('/wards')); ?>" class="btn btn-outline" style="width: 100%; border-color: var(--text-white); color: var(--text-white); text-align: center;">
                            <?php esc_html_e('All Ward Offices', 'kmc-metro'); ?>
                        </a>
                    </div>

                </aside>

            </div>
        </div>
    </section>

</article>

<style>
    @media (max-width: 1023px) {
        .grid-sidebar {
            grid-template-columns: 1fr !important;
        }

        .ward-sidebar {
            order: -1;
        }
    }

    @media (max-width: 767px) {
        .content-block div[style*="grid-template-columns: repeat(2"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php
get_footer();
