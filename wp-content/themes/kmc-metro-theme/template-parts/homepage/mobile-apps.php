<?php

/**
 * Template Part: Mobile Apps Section
 *
 * @package KMC_Metro_Theme
 */

$apps = kmc_get_apps(4);

if (! $apps->have_posts()) {
    return;
}
?>

<section class="section apps-section">
    <div class="container">

        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Mobile Applications', 'kmc-metro'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Download our apps for easy access to services', 'kmc-metro'); ?></p>
        </div>

        <div class="apps-grid">
            <?php while ($apps->have_posts()) : $apps->the_post();
                $android_link = get_post_meta(get_the_ID(), '_kmc_app_android', true);
                $ios_link = get_post_meta(get_the_ID(), '_kmc_app_ios', true);
                $web_link = get_post_meta(get_the_ID(), '_kmc_app_web', true);
            ?>
                <div class="app-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('kmc-app-icon', array('class' => 'app-icon')); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url(kmc_get_placeholder_image('thumbnail')); ?>" alt="" class="app-icon">
                    <?php endif; ?>

                    <h3 class="app-name"><?php the_title(); ?></h3>

                    <?php if (has_excerpt()) : ?>
                        <p class="app-description"><?php echo esc_html(get_the_excerpt()); ?></p>
                    <?php endif; ?>

                    <div class="app-links">
                        <?php if ($android_link) : ?>
                            <a href="<?php echo esc_url($android_link); ?>" class="app-link" target="_blank" rel="noopener">
                                <?php echo kmc_get_icon('android'); ?>
                                <?php esc_html_e('Android', 'kmc-metro'); ?>
                            </a>
                        <?php endif; ?>

                        <?php if ($ios_link) : ?>
                            <a href="<?php echo esc_url($ios_link); ?>" class="app-link" target="_blank" rel="noopener">
                                <?php echo kmc_get_icon('apple'); ?>
                                <?php esc_html_e('iOS', 'kmc-metro'); ?>
                            </a>
                        <?php endif; ?>

                        <?php if ($web_link) : ?>
                            <a href="<?php echo esc_url($web_link); ?>" class="app-link" target="_blank" rel="noopener">
                                <?php echo kmc_get_icon('globe'); ?>
                                <?php esc_html_e('Web', 'kmc-metro'); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </div>

    </div>
</section>