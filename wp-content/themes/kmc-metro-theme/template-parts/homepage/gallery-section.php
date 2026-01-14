<?php

/**
 * Template Part: Gallery Section
 *
 * @package KMC_Metro_Theme
 */

$gallery = kmc_get_gallery('', 8);

if (! $gallery->have_posts()) {
    return;
}
?>

<section class="section gallery-section">
    <div class="container">

        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Photo Gallery', 'kmc-metro'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Glimpses of our city and community activities', 'kmc-metro'); ?></p>
        </div>

        <div class="gallery-grid">
            <?php while ($gallery->have_posts()) : $gallery->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="gallery-item">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('kmc-gallery'); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url(kmc_get_placeholder_image('large')); ?>" alt="">
                    <?php endif; ?>
                    <div class="gallery-item-overlay">
                        <h4 class="gallery-item-title"><?php the_title(); ?></h4>
                    </div>
                </a>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </div>

        <div class="text-center" style="margin-top: var(--spacing-xl);">
            <a href="<?php echo esc_url(get_post_type_archive_link('kmc_gallery')); ?>" class="btn btn-outline">
                <?php esc_html_e('View Full Gallery', 'kmc-metro'); ?>
                <?php echo kmc_get_icon('arrow-right'); ?>
            </a>
        </div>

    </div>
</section>