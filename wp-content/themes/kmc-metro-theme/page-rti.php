<?php

/**
 * Page Template: Right to Information (RTI)
 * Template Name: RTI Page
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
            <?php esc_html_e('Right to Information (RTI)', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px;">
            <?php esc_html_e('Access public information as per the Right to Information Act, 2064 (2007).', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- RTI Overview -->
<section class="section">
    <div class="container">
        <div class="grid grid-2" style="gap: var(--spacing-2xl);">

            <!-- About RTI -->
            <div class="rti-about" style="background: var(--bg-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                <h2 style="margin-bottom: var(--spacing-lg);">
                    <i class="fas fa-info-circle" style="color: var(--primary-medium-blue); margin-right: var(--spacing-sm);"></i>
                    <?php esc_html_e('About RTI', 'kmc-metro'); ?>
                </h2>
                <p><?php esc_html_e('The Right to Information Act, 2064 (2007) guarantees citizens the right to access information held by public bodies. Kathmandu Metropolitan City is committed to transparency and proactive disclosure of public information.', 'kmc-metro'); ?></p>

                <h3 style="margin-top: var(--spacing-xl); margin-bottom: var(--spacing-md);"><?php esc_html_e('Key Provisions', 'kmc-metro'); ?></h3>
                <ul style="padding-left: var(--spacing-lg);">
                    <li style="margin-bottom: var(--spacing-sm);"><?php esc_html_e('Information must be provided within 15 days of request', 'kmc-metro'); ?></li>
                    <li style="margin-bottom: var(--spacing-sm);"><?php esc_html_e('Urgent information within 24 hours if related to life or liberty', 'kmc-metro'); ?></li>
                    <li style="margin-bottom: var(--spacing-sm);"><?php esc_html_e('Proactive disclosure of important public information', 'kmc-metro'); ?></li>
                    <li><?php esc_html_e('Appeal mechanism if information is denied', 'kmc-metro'); ?></li>
                </ul>
            </div>

            <!-- Information Officer -->
            <div class="rti-officer" style="background: var(--bg-white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                <h2 style="margin-bottom: var(--spacing-lg);">
                    <i class="fas fa-user-tie" style="color: var(--primary-medium-blue); margin-right: var(--spacing-sm);"></i>
                    <?php esc_html_e('Information Officer', 'kmc-metro'); ?>
                </h2>

                <div class="officer-card" style="background: var(--bg-light-gray); padding: var(--spacing-lg); border-radius: var(--radius-lg); margin-bottom: var(--spacing-lg);">
                    <div style="display: flex; align-items: center; gap: var(--spacing-md); margin-bottom: var(--spacing-md);">
                        <div style="width: 60px; height: 60px; background: var(--primary-medium-blue); color: var(--text-white); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0;"><?php esc_html_e('Ram Prasad Shrestha', 'kmc-metro'); ?></h4>
                            <p style="margin: 0; color: var(--text-muted); font-size: var(--font-size-sm);"><?php esc_html_e('Chief Information Officer', 'kmc-metro'); ?></p>
                        </div>
                    </div>
                    <div style="font-size: var(--font-size-sm);">
                        <p style="margin: 0 0 var(--spacing-sm);"><i class="fas fa-phone" style="width: 20px; color: var(--primary-medium-blue);"></i> +977-1-4268440</p>
                        <p style="margin: 0 0 var(--spacing-sm);"><i class="fas fa-envelope" style="width: 20px; color: var(--primary-medium-blue);"></i> rti@kathmandu.gov.np</p>
                        <p style="margin: 0;"><i class="fas fa-building" style="width: 20px; color: var(--primary-medium-blue);"></i> <?php esc_html_e('Main Office, City Hall', 'kmc-metro'); ?></p>
                    </div>
                </div>

                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary" style="width: 100%; text-align: center;">
                    <?php esc_html_e('Submit RTI Request', 'kmc-metro'); ?>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- Proactive Disclosure -->
<section class="section" style="background: var(--bg-light-gray);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Proactive Disclosure', 'kmc-metro'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Information proactively disclosed as per Section 5 of RTI Act', 'kmc-metro'); ?></p>
        </div>

        <div class="grid grid-4" style="gap: var(--spacing-lg);">
            <?php
            $disclosures = array(
                array('title' => __('Budget & Expenditure', 'kmc-metro'), 'icon' => 'fas fa-coins', 'link' => '/reports'),
                array('title' => __('Plans & Policies', 'kmc-metro'), 'icon' => 'fas fa-clipboard-list', 'link' => '/downloads'),
                array('title' => __('Procurement', 'kmc-metro'), 'icon' => 'fas fa-file-contract', 'link' => '/procurement'),
                array('title' => __('Staff Details', 'kmc-metro'), 'icon' => 'fas fa-users', 'link' => '/officials'),
                array('title' => __('Laws & Regulations', 'kmc-metro'), 'icon' => 'fas fa-gavel', 'link' => '/downloads'),
                array('title' => __('Services & Fees', 'kmc-metro'), 'icon' => 'fas fa-hand-holding-usd', 'link' => '/services'),
                array('title' => __('Decisions', 'kmc-metro'), 'icon' => 'fas fa-check-double', 'link' => '/decisions'),
                array('title' => __('Contact Info', 'kmc-metro'), 'icon' => 'fas fa-address-book', 'link' => '/contact'),
            );
            foreach ($disclosures as $item) :
            ?>
                <a href="<?php echo esc_url(home_url($item['link'])); ?>" class="disclosure-card" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); text-align: center; text-decoration: none; box-shadow: var(--shadow-md); transition: all 0.3s ease;">
                    <div style="width: 60px; height: 60px; background: var(--primary-light-blue); color: var(--text-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--spacing-md); font-size: 24px;">
                        <i class="<?php echo esc_attr($item['icon']); ?>"></i>
                    </div>
                    <h4 style="margin: 0; color: var(--text-primary);"><?php echo esc_html($item['title']); ?></h4>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How to Request -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('How to Request Information', 'kmc-metro'); ?></h2>
        </div>

        <div class="grid grid-3" style="gap: var(--spacing-xl);">
            <?php
            $steps = array(
                array('step' => '1', 'title' => __('Submit Application', 'kmc-metro'), 'desc' => __('Fill out the RTI application form with your details and information required.', 'kmc-metro'), 'color' => 'var(--primary-medium-blue)'),
                array('step' => '2', 'title' => __('Processing', 'kmc-metro'), 'desc' => __('The Information Officer will review and gather the required information within 15 days.', 'kmc-metro'), 'color' => 'var(--secondary-orange)'),
                array('step' => '3', 'title' => __('Receive Information', 'kmc-metro'), 'desc' => __('Collect the information from the office or receive it via email/post.', 'kmc-metro'), 'color' => 'var(--accent-green)'),
            );
            foreach ($steps as $step) :
            ?>
                <div class="step-card" style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: <?php echo esc_attr($step['color']); ?>; color: var(--text-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--spacing-lg); font-size: 32px; font-weight: var(--font-weight-bold);">
                        <?php echo esc_html($step['step']); ?>
                    </div>
                    <h3><?php echo esc_html($step['title']); ?></h3>
                    <p style="color: var(--text-secondary);"><?php echo esc_html($step['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center" style="margin-top: var(--spacing-2xl);">
            <a href="#" class="btn btn-primary btn-lg">
                <i class="fas fa-download"></i>
                <?php esc_html_e('Download RTI Application Form', 'kmc-metro'); ?>
            </a>
        </div>
    </div>
</section>

<style>
    @media (max-width: 1023px) {

        .grid-2,
        .grid-3,
        .grid-4 {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }

    @media (max-width: 767px) {

        .grid-2,
        .grid-3,
        .grid-4 {
            grid-template-columns: 1fr !important;
        }
    }

    .disclosure-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }
</style>

<?php
get_footer();
