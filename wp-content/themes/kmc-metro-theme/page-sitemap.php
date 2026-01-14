<?php

/**
 * Page Template: Sitemap
 * Template Name: Sitemap Page
 *
 * @package KMC_Metro_Theme
 */

get_header();
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-2xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-3xl); margin: 0;">
            <?php esc_html_e('Sitemap', 'kmc-metro'); ?>
        </h1>
    </div>
</section>

<!-- Sitemap Content -->
<section class="section">
    <div class="container">

        <div class="grid grid-3" style="gap: var(--spacing-xl);">

            <!-- Main Pages -->
            <div class="sitemap-section" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                <h2 style="color: var(--primary-dark-blue); margin-bottom: var(--spacing-lg);">
                    <i class="fas fa-home" style="margin-right: var(--spacing-sm);"></i>
                    <?php esc_html_e('Main Pages', 'kmc-metro'); ?>
                </h2>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <?php
                    $main_pages = array(
                        array('title' => __('Home', 'kmc-metro'), 'url' => '/'),
                        array('title' => __('About', 'kmc-metro'), 'url' => '/about'),
                        array('title' => __('Officials', 'kmc-metro'), 'url' => '/officials'),
                        array('title' => __('Ward Offices', 'kmc-metro'), 'url' => '/wards'),
                        array('title' => __('Contact', 'kmc-metro'), 'url' => '/contact'),
                        array('title' => __('Right to Information', 'kmc-metro'), 'url' => '/rti'),
                    );
                    foreach ($main_pages as $page) :
                    ?>
                        <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #eee;">
                            <a href="<?php echo esc_url(home_url($page['url'])); ?>" style="color: var(--text-primary); text-decoration: none;">
                                <i class="fas fa-chevron-right" style="font-size: 10px; margin-right: var(--spacing-sm); color: var(--primary-medium-blue);"></i>
                                <?php echo esc_html($page['title']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Services & Notices -->
            <div class="sitemap-section" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                <h2 style="color: var(--primary-dark-blue); margin-bottom: var(--spacing-lg);">
                    <i class="fas fa-concierge-bell" style="margin-right: var(--spacing-sm);"></i>
                    <?php esc_html_e('Services & Notices', 'kmc-metro'); ?>
                </h2>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #eee;">
                        <a href="<?php echo esc_url(get_post_type_archive_link('kmc_service')); ?>" style="color: var(--text-primary); text-decoration: none;">
                            <i class="fas fa-chevron-right" style="font-size: 10px; margin-right: var(--spacing-sm); color: var(--primary-medium-blue);"></i>
                            <?php esc_html_e('All Services', 'kmc-metro'); ?>
                        </a>
                    </li>
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #eee;">
                        <a href="<?php echo esc_url(get_post_type_archive_link('kmc_notice')); ?>" style="color: var(--text-primary); text-decoration: none;">
                            <i class="fas fa-chevron-right" style="font-size: 10px; margin-right: var(--spacing-sm); color: var(--primary-medium-blue);"></i>
                            <?php esc_html_e('Notices', 'kmc-metro'); ?>
                        </a>
                    </li>
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #eee;">
                        <a href="<?php echo esc_url(get_post_type_archive_link('kmc_procurement')); ?>" style="color: var(--text-primary); text-decoration: none;">
                            <i class="fas fa-chevron-right" style="font-size: 10px; margin-right: var(--spacing-sm); color: var(--primary-medium-blue);"></i>
                            <?php esc_html_e('Procurement', 'kmc-metro'); ?>
                        </a>
                    </li>
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #eee;">
                        <a href="<?php echo esc_url(get_post_type_archive_link('kmc_news')); ?>" style="color: var(--text-primary); text-decoration: none;">
                            <i class="fas fa-chevron-right" style="font-size: 10px; margin-right: var(--spacing-sm); color: var(--primary-medium-blue);"></i>
                            <?php esc_html_e('News', 'kmc-metro'); ?>
                        </a>
                    </li>
                    <li style="padding: var(--spacing-sm) 0;">
                        <a href="<?php echo esc_url(get_post_type_archive_link('kmc_gallery')); ?>" style="color: var(--text-primary); text-decoration: none;">
                            <i class="fas fa-chevron-right" style="font-size: 10px; margin-right: var(--spacing-sm); color: var(--primary-medium-blue);"></i>
                            <?php esc_html_e('Gallery', 'kmc-metro'); ?>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Documents -->
            <div class="sitemap-section" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                <h2 style="color: var(--primary-dark-blue); margin-bottom: var(--spacing-lg);">
                    <i class="fas fa-file-download" style="margin-right: var(--spacing-sm);"></i>
                    <?php esc_html_e('Documents', 'kmc-metro'); ?>
                </h2>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <?php
                    $doc_pages = array(
                        array('title' => __('Reports', 'kmc-metro'), 'url' => '/reports'),
                        array('title' => __('Downloads', 'kmc-metro'), 'url' => '/downloads'),
                        array('title' => __('Laws & Policies', 'kmc-metro'), 'url' => '/downloads?type=laws'),
                        array('title' => __('Forms', 'kmc-metro'), 'url' => '/downloads?type=forms'),
                        array('title' => __('Budget', 'kmc-metro'), 'url' => '/downloads?type=budget'),
                    );
                    foreach ($doc_pages as $page) :
                    ?>
                        <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #eee;">
                            <a href="<?php echo esc_url(home_url($page['url'])); ?>" style="color: var(--text-primary); text-decoration: none;">
                                <i class="fas fa-chevron-right" style="font-size: 10px; margin-right: var(--spacing-sm); color: var(--primary-medium-blue);"></i>
                                <?php echo esc_html($page['title']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </div>

        <!-- Ward Offices Grid -->
        <div style="margin-top: var(--spacing-2xl);">
            <h2 style="margin-bottom: var(--spacing-lg);">
                <i class="fas fa-map-marked-alt" style="color: var(--primary-medium-blue); margin-right: var(--spacing-sm);"></i>
                <?php esc_html_e('Ward Offices (1-32)', 'kmc-metro'); ?>
            </h2>
            <div style="display: grid; grid-template-columns: repeat(8, 1fr); gap: var(--spacing-sm);">
                <?php for ($i = 1; $i <= 32; $i++) : ?>
                    <a href="<?php echo esc_url(home_url('/wards')); ?>" style="display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: var(--primary-medium-blue); color: var(--text-white); border-radius: var(--radius-sm); font-weight: var(--font-weight-semibold); text-decoration: none;">
                        <?php echo esc_html($i); ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>

    </div>
</section>

<style>
    @media (max-width: 1023px) {
        .grid-3 {
            grid-template-columns: 1fr !important;
        }
    }

    @media (max-width: 767px) {
        .sitemap-section+.sitemap-section {
            margin-top: var(--spacing-lg);
        }
    }

    .sitemap-section a:hover {
        color: var(--primary-medium-blue) !important;
    }
</style>

<?php
get_footer();
