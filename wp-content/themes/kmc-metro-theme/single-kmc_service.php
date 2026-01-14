<?php

/**
 * Single: Service
 *
 * @package KMC_Metro_Theme
 */

get_header();

$service_id = get_the_ID();
$icon = get_post_meta($service_id, '_kmc_service_icon', true);
$fee = get_post_meta($service_id, '_kmc_service_fee', true);
$duration = get_post_meta($service_id, '_kmc_service_duration', true);
$requirements = get_post_meta($service_id, '_kmc_service_requirements', true);
$online_link = get_post_meta($service_id, '_kmc_service_link', true);

$categories = get_the_terms($service_id, 'kmc_service_category');
?>

<?php kmc_breadcrumbs(); ?>

<article class="single-service">

    <!-- Service Header -->
    <section class="service-header" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
        <div class="container">
            <div style="display: flex; align-items: center; gap: var(--spacing-lg);">
                <div class="service-icon" style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; font-size: 40px;">
                    <i class="<?php echo esc_attr($icon ? $icon : 'fas fa-file-alt'); ?>"></i>
                </div>
                <div>
                    <h1 style="color: var(--text-white); font-size: var(--font-size-3xl); margin: 0 0 var(--spacing-sm);">
                        <?php the_title(); ?>
                    </h1>
                    <?php if ($categories && ! is_wp_error($categories)) : ?>
                        <span style="background: var(--secondary-orange); padding: var(--spacing-xs) var(--spacing-md); border-radius: var(--radius-full); font-size: var(--font-size-sm);">
                            <?php echo esc_html($categories[0]->name); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Content -->
    <section class="section">
        <div class="container">
            <div class="grid grid-sidebar" style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--spacing-2xl);">

                <!-- Main Content -->
                <div class="service-main">

                    <!-- Description -->
                    <div class="content-block" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-xl);">
                        <h2 style="margin-bottom: var(--spacing-lg);"><?php esc_html_e('Service Description', 'kmc-metro'); ?></h2>
                        <div class="service-content">
                            <?php the_content(); ?>
                        </div>
                    </div>

                    <!-- Requirements -->
                    <?php if ($requirements) : ?>
                        <div class="content-block" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-xl);">
                            <h2 style="margin-bottom: var(--spacing-lg);">
                                <i class="fas fa-clipboard-list" style="color: var(--primary-medium-blue); margin-right: var(--spacing-sm);"></i>
                                <?php esc_html_e('Required Documents', 'kmc-metro'); ?>
                            </h2>
                            <ul style="padding-left: var(--spacing-lg);">
                                <?php
                                $req_list = explode("\n", $requirements);
                                foreach ($req_list as $req) :
                                    $req = trim($req);
                                    if ($req) :
                                ?>
                                        <li style="margin-bottom: var(--spacing-sm); color: var(--text-secondary);"><?php echo esc_html($req); ?></li>
                                <?php
                                    endif;
                                endforeach;
                                ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Process Steps -->
                    <div class="content-block" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                        <h2 style="margin-bottom: var(--spacing-lg);">
                            <i class="fas fa-list-ol" style="color: var(--primary-medium-blue); margin-right: var(--spacing-sm);"></i>
                            <?php esc_html_e('Application Process', 'kmc-metro'); ?>
                        </h2>
                        <div class="process-steps">
                            <?php
                            $steps = array(
                                array('title' => __('Visit Ward Office', 'kmc-metro'), 'desc' => __('Visit your designated ward office with all required documents.', 'kmc-metro')),
                                array('title' => __('Submit Application', 'kmc-metro'), 'desc' => __('Fill out the application form and submit with documents.', 'kmc-metro')),
                                array('title' => __('Pay Fees', 'kmc-metro'), 'desc' => __('Pay the required fees at the counter.', 'kmc-metro')),
                                array('title' => __('Receive Certificate', 'kmc-metro'), 'desc' => __('Collect your certificate after processing.', 'kmc-metro')),
                            );
                            foreach ($steps as $index => $step) :
                            ?>
                                <div style="display: flex; gap: var(--spacing-lg); margin-bottom: var(--spacing-lg);">
                                    <div style="width: 40px; height: 40px; background: var(--primary-medium-blue); color: var(--text-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: var(--font-weight-bold); flex-shrink: 0;">
                                        <?php echo esc_html($index + 1); ?>
                                    </div>
                                    <div>
                                        <h4 style="margin: 0 0 var(--spacing-xs);"><?php echo esc_html($step['title']); ?></h4>
                                        <p style="margin: 0; color: var(--text-secondary);"><?php echo esc_html($step['desc']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>

                <!-- Sidebar -->
                <aside class="service-sidebar">

                    <!-- Quick Info -->
                    <div class="sidebar-card" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-lg);">
                        <h3 style="margin-bottom: var(--spacing-lg);"><?php esc_html_e('Quick Info', 'kmc-metro'); ?></h3>

                        <?php if ($fee) : ?>
                            <div style="display: flex; justify-content: space-between; padding: var(--spacing-md) 0; border-bottom: 1px solid #eee;">
                                <span style="color: var(--text-secondary);"><?php esc_html_e('Fee', 'kmc-metro'); ?></span>
                                <strong style="color: var(--accent-green);"><?php echo esc_html($fee); ?></strong>
                            </div>
                        <?php endif; ?>

                        <?php if ($duration) : ?>
                            <div style="display: flex; justify-content: space-between; padding: var(--spacing-md) 0; border-bottom: 1px solid #eee;">
                                <span style="color: var(--text-secondary);"><?php esc_html_e('Processing Time', 'kmc-metro'); ?></span>
                                <strong><?php echo esc_html($duration); ?></strong>
                            </div>
                        <?php endif; ?>

                        <div style="display: flex; justify-content: space-between; padding: var(--spacing-md) 0;">
                            <span style="color: var(--text-secondary);"><?php esc_html_e('Location', 'kmc-metro'); ?></span>
                            <strong><?php esc_html_e('Ward Office', 'kmc-metro'); ?></strong>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="sidebar-card" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-lg);">
                        <?php if ($online_link) : ?>
                            <a href="<?php echo esc_url($online_link); ?>" class="btn btn-primary" style="width: 100%; text-align: center; margin-bottom: var(--spacing-md);" target="_blank">
                                <i class="fas fa-laptop"></i> <?php esc_html_e('Apply Online', 'kmc-metro'); ?>
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url(home_url('/wards')); ?>" class="btn btn-outline" style="width: 100%; text-align: center;">
                            <i class="fas fa-map-marker-alt"></i> <?php esc_html_e('Find Ward Office', 'kmc-metro'); ?>
                        </a>
                    </div>

                    <!-- Contact -->
                    <div class="sidebar-card" style="background: var(--primary-dark-blue); color: var(--text-white); padding: var(--spacing-xl); border-radius: var(--radius-lg);">
                        <h3 style="color: var(--text-white); margin-bottom: var(--spacing-md);"><?php esc_html_e('Need Help?', 'kmc-metro'); ?></h3>
                        <p style="margin-bottom: var(--spacing-md); opacity: 0.9; font-size: var(--font-size-sm);"><?php esc_html_e('Contact our helpdesk for assistance.', 'kmc-metro'); ?></p>
                        <div style="font-size: var(--font-size-sm);">
                            <p style="margin: 0 0 var(--spacing-sm);"><i class="fas fa-phone" style="width: 20px;"></i> +977-1-4268437</p>
                            <p style="margin: 0;"><i class="fas fa-envelope" style="width: 20px;"></i> info@kathmandu.gov.np</p>
                        </div>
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

        .service-sidebar {
            order: -1;
        }
    }
</style>

<?php
get_footer();
