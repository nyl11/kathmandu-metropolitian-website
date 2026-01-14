<?php

/**
 * Page Template: About
 * Template Name: About Page
 *
 * @package KMC_Metro_Theme
 */

get_header();
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-4xl); margin-bottom: var(--spacing-md);">
            <?php esc_html_e('About Kathmandu Metropolitan City', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 700px;">
            <?php esc_html_e('Serving over 1.5 million citizens with dedication and transparency since 1919 BS.', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- Introduction Section -->
<section class="section">
    <div class="container">
        <div class="grid grid-2" style="gap: var(--spacing-2xl); align-items: center;">
            <div class="about-content">
                <h2><?php esc_html_e('Our City, Our Pride', 'kmc-metro'); ?></h2>
                <p><?php esc_html_e('Kathmandu, the capital city of Nepal, is a vibrant metropolis that seamlessly blends ancient heritage with modern development. As the political, cultural, and economic hub of the nation, Kathmandu Metropolitan City (KMC) serves as the gateway to Nepal\'s rich history and promising future.', 'kmc-metro'); ?></p>
                <p><?php esc_html_e('Established as a municipality in 1919 BS (1862 AD), and upgraded to a Metropolitan City in 2052 BS (1995 AD), KMC has been at the forefront of urban governance and citizen services.', 'kmc-metro'); ?></p>
            </div>
            <div class="about-image">
                <img src="<?php echo esc_url(kmc_get_placeholder_image('large')); ?>" alt="<?php esc_attr_e('Kathmandu City View', 'kmc-metro'); ?>" style="width: 100%; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            </div>
        </div>
    </div>
</section>

<!-- Quick Facts -->
<section class="section" style="background: var(--bg-light-gray);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Quick Facts', 'kmc-metro'); ?></h2>
        </div>
        <div class="grid grid-4" style="gap: var(--spacing-lg);">
            <?php
            $facts = array(
                array('number' => '32', 'label' => __('Ward Offices', 'kmc-metro'), 'icon' => 'fas fa-building', 'color' => 'var(--primary-medium-blue)'),
                array('number' => '1.5M+', 'label' => __('Population', 'kmc-metro'), 'icon' => 'fas fa-users', 'color' => 'var(--accent-green)'),
                array('number' => '50.67', 'label' => __('Sq. Km Area', 'kmc-metro'), 'icon' => 'fas fa-map', 'color' => 'var(--secondary-orange)'),
                array('number' => '100+', 'label' => __('Online Services', 'kmc-metro'), 'icon' => 'fas fa-laptop', 'color' => 'var(--accent-purple)'),
            );
            foreach ($facts as $fact) :
            ?>
                <div class="fact-card" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); text-align: center; box-shadow: var(--shadow-md);">
                    <i class="<?php echo esc_attr($fact['icon']); ?>" style="font-size: 40px; color: <?php echo esc_attr($fact['color']); ?>; margin-bottom: var(--spacing-md);"></i>
                    <h3 style="font-size: var(--font-size-3xl); color: <?php echo esc_attr($fact['color']); ?>; margin-bottom: var(--spacing-xs);">
                        <?php echo esc_html($fact['number']); ?>
                    </h3>
                    <p style="color: var(--text-secondary); margin: 0;"><?php echo esc_html($fact['label']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section">
    <div class="container">
        <div class="grid grid-2" style="gap: var(--spacing-2xl);">
            <div class="mission-card" style="background: var(--primary-dark-blue); color: var(--text-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg);">
                <i class="fas fa-bullseye" style="font-size: 48px; margin-bottom: var(--spacing-lg); opacity: 0.8;"></i>
                <h3 style="color: var(--text-white); font-size: var(--font-size-2xl); margin-bottom: var(--spacing-md);"><?php esc_html_e('Our Mission', 'kmc-metro'); ?></h3>
                <p><?php esc_html_e('To provide efficient, transparent, and citizen-centric services while fostering sustainable urban development and preserving our rich cultural heritage.', 'kmc-metro'); ?></p>
            </div>
            <div class="vision-card" style="background: var(--secondary-orange); color: var(--text-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg);">
                <i class="fas fa-eye" style="font-size: 48px; margin-bottom: var(--spacing-lg); opacity: 0.8;"></i>
                <h3 style="color: var(--text-white); font-size: var(--font-size-2xl); margin-bottom: var(--spacing-md);"><?php esc_html_e('Our Vision', 'kmc-metro'); ?></h3>
                <p><?php esc_html_e('To transform Kathmandu into a smart, sustainable, and livable city that honors its heritage while embracing innovation and inclusive growth.', 'kmc-metro'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- History Timeline -->
<section class="section" style="background: var(--bg-light-gray);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Our History', 'kmc-metro'); ?></h2>
        </div>
        <div class="timeline" style="max-width: 800px; margin: 0 auto;">
            <?php
            $milestones = array(
                array('year' => '1919 BS', 'title' => __('Municipality Established', 'kmc-metro'), 'desc' => __('Kathmandu was established as a municipality.', 'kmc-metro')),
                array('year' => '2052 BS', 'title' => __('Metropolitan Status', 'kmc-metro'), 'desc' => __('Upgraded to Metropolitan City status.', 'kmc-metro')),
                array('year' => '2072 BS', 'title' => __('Federal Structure', 'kmc-metro'), 'desc' => __('Reorganized under federal constitution with 32 wards.', 'kmc-metro')),
                array('year' => '2079 BS', 'title' => __('Digital Transformation', 'kmc-metro'), 'desc' => __('Major push towards digital services and e-governance.', 'kmc-metro')),
            );
            foreach ($milestones as $index => $milestone) :
            ?>
                <div class="timeline-item" style="display: flex; gap: var(--spacing-lg); margin-bottom: var(--spacing-xl); <?php echo $index % 2 === 1 ? 'flex-direction: row-reverse;' : ''; ?>">
                    <div class="timeline-year" style="min-width: 120px; background: var(--primary-medium-blue); color: var(--text-white); padding: var(--spacing-md); border-radius: var(--radius-md); text-align: center; font-weight: var(--font-weight-bold);">
                        <?php echo esc_html($milestone['year']); ?>
                    </div>
                    <div class="timeline-content" style="flex: 1; background: var(--bg-white); padding: var(--spacing-lg); border-radius: var(--radius-md); box-shadow: var(--shadow-md);">
                        <h4 style="margin-bottom: var(--spacing-sm);"><?php echo esc_html($milestone['title']); ?></h4>
                        <p style="margin: 0; color: var(--text-secondary);"><?php echo esc_html($milestone['desc']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Leadership Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Our Leadership', 'kmc-metro'); ?></h2>
        </div>
        <?php get_template_part('template-parts/homepage/officials', 'section'); ?>
    </div>
</section>

<style>
    @media (max-width: 1023px) {

        .grid-2,
        .grid-4 {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }

    @media (max-width: 767px) {

        .grid-2,
        .grid-4 {
            grid-template-columns: 1fr !important;
        }

        .timeline-item {
            flex-direction: column !important;
        }
    }
</style>

<?php
get_footer();
