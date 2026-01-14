<?php

/**
 * 404 Template
 *
 * @package KMC_Metro_Theme
 */

get_header();
?>

<?php kmc_breadcrumbs(); ?>

<div class="section">
    <div class="container">

        <div class="error-404 text-center" style="padding: var(--spacing-3xl) 0;">

            <h1 style="font-size: 120px; color: var(--primary-light-blue); margin-bottom: 0;">404</h1>

            <h2><?php esc_html_e('Page Not Found', 'kmc-metro'); ?></h2>

            <p class="text-muted" style="max-width: 500px; margin: var(--spacing-lg) auto;">
                <?php esc_html_e('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'kmc-metro'); ?>
            </p>

            <div class="error-actions" style="margin-top: var(--spacing-xl);">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                    <?php echo kmc_get_icon('arrow-left'); ?>
                    <?php esc_html_e('Back to Homepage', 'kmc-metro'); ?>
                </a>
            </div>

            <div class="error-search" style="margin-top: var(--spacing-2xl); max-width: 500px; margin-left: auto; margin-right: auto;">
                <h3><?php esc_html_e('Try searching:', 'kmc-metro'); ?></h3>
                <?php get_search_form(); ?>
            </div>

            <div class="error-links" style="margin-top: var(--spacing-2xl);">
                <h3><?php esc_html_e('Useful Links', 'kmc-metro'); ?></h3>
                <ul style="list-style: none; padding: 0; display: flex; justify-content: center; gap: var(--spacing-lg); flex-wrap: wrap;">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'kmc-metro'); ?></a></li>
                    <li><a href="<?php echo esc_url(get_post_type_archive_link('kmc_notice')); ?>"><?php esc_html_e('Notices', 'kmc-metro'); ?></a></li>
                    <li><a href="<?php echo esc_url(get_post_type_archive_link('kmc_service')); ?>"><?php esc_html_e('Services', 'kmc-metro'); ?></a></li>
                    <li><a href="#"><?php esc_html_e('Contact', 'kmc-metro'); ?></a></li>
                </ul>
            </div>

        </div>

    </div>
</div>

<?php
get_footer();
