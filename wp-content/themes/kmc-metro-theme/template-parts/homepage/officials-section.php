<?php

/**
 * Template Part: Officials Section
 *
 * @package KMC_Metro_Theme
 */

$officials = kmc_get_officials(array('posts_per_page' => 3));

if (! $officials->have_posts()) {
    return;
}
?>

<section class="section officials-section">
    <div class="container">

        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Our Leadership', 'kmc-metro'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Meet the officials leading Kathmandu Metropolitan City', 'kmc-metro'); ?></p>
        </div>

        <div class="officials-grid grid grid-3">
            <?php while ($officials->have_posts()) : $officials->the_post();
                $position = get_post_meta(get_the_ID(), '_kmc_official_position', true);
                $email = get_post_meta(get_the_ID(), '_kmc_official_email', true);
                $phone = get_post_meta(get_the_ID(), '_kmc_official_phone', true);
            ?>
                <div class="official-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('kmc-official', array('class' => 'official-photo')); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url(kmc_get_placeholder_image('medium')); ?>" alt="" class="official-photo">
                    <?php endif; ?>

                    <h3 class="official-name"><?php the_title(); ?></h3>

                    <?php if ($position) : ?>
                        <p class="official-position"><?php echo esc_html($position); ?></p>
                    <?php endif; ?>

                    <div class="official-contact">
                        <?php if ($email) : ?>
                            <a href="mailto:<?php echo esc_attr($email); ?>" title="<?php esc_attr_e('Email', 'kmc-metro'); ?>">
                                <?php echo kmc_get_icon('email'); ?>
                                <span class="sr-only"><?php echo esc_html($email); ?></span>
                            </a>
                        <?php endif; ?>

                        <?php if ($phone) : ?>
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" title="<?php esc_attr_e('Phone', 'kmc-metro'); ?>">
                                <?php echo kmc_get_icon('phone'); ?>
                                <span class="sr-only"><?php echo esc_html($phone); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </div>

        <div class="text-center" style="margin-top: var(--spacing-xl);">
            <a href="<?php echo esc_url(get_post_type_archive_link('kmc_official')); ?>" class="btn btn-outline">
                <?php esc_html_e('View All Officials', 'kmc-metro'); ?>
                <?php echo kmc_get_icon('arrow-right'); ?>
            </a>
        </div>

    </div>
</section>