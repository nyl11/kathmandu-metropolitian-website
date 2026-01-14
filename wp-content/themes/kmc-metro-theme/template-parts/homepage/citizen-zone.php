<?php

/**
 * Template Part: Citizen Zone (Services)
 *
 * @package KMC_Metro_Theme
 */

$services = kmc_get_services(8);

if (! $services->have_posts()) {
    return;
}
?>

<section class="section citizen-zone">
    <div class="container">

        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Citizen Zone', 'kmc-metro'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Quick access to essential services for citizens', 'kmc-metro'); ?></p>
        </div>

        <div class="services-grid">
            <?php while ($services->have_posts()) : $services->the_post();
                $icon = get_post_meta(get_the_ID(), '_kmc_service_icon', true);
                $color = get_post_meta(get_the_ID(), '_kmc_service_color', true);
                $link = get_post_meta(get_the_ID(), '_kmc_service_link', true);
                $link = $link ? $link : get_the_permalink();
            ?>
                <a href="<?php echo esc_url($link); ?>" class="service-card bg-<?php echo esc_attr($color ? $color : 'blue'); ?>">
                    <?php if ($icon) : ?>
                        <span class="service-card-icon">
                            <i class="<?php echo esc_attr($icon); ?>"></i>
                        </span>
                    <?php else : ?>
                        <span class="service-card-icon">
                            <i class="fas fa-file-alt"></i>
                        </span>
                    <?php endif; ?>
                    <h3 class="service-card-title"><?php the_title(); ?></h3>
                </a>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </div>

        <div class="text-center" style="margin-top: var(--spacing-xl);">
            <a href="<?php echo esc_url(get_post_type_archive_link('kmc_service')); ?>" class="btn btn-primary">
                <?php esc_html_e('View All Services', 'kmc-metro'); ?>
                <?php echo kmc_get_icon('arrow-right'); ?>
            </a>
        </div>

    </div>
</section>