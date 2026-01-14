<?php

/**
 * Template Part: Notices Section
 *
 * @package KMC_Metro_Theme
 */

$categories = kmc_get_notice_categories();
?>

<section class="section notices-section">
    <div class="container">

        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Notices & Announcements', 'kmc-metro'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Stay updated with official notices and announcements', 'kmc-metro'); ?></p>
        </div>

        <!-- Tabs -->
        <div class="notice-tabs" role="tablist">
            <button class="notice-tab active" data-tab="tab-all" role="tab" aria-selected="true">
                <?php esc_html_e('All', 'kmc-metro'); ?>
            </button>
            <?php if ($categories && ! is_wp_error($categories)) :
                foreach ($categories as $category) : ?>
                    <button class="notice-tab" data-tab="tab-<?php echo esc_attr($category->slug); ?>" role="tab" aria-selected="false">
                        <?php echo esc_html($category->name); ?>
                    </button>
            <?php endforeach;
            endif; ?>
        </div>

        <!-- Tab Contents -->
        <div class="notice-tab-content active" id="tab-all" role="tabpanel">
            <?php
            $all_notices = kmc_get_notices('', 5);
            if ($all_notices->have_posts()) :
            ?>
                <ul class="notice-list">
                    <?php while ($all_notices->have_posts()) : $all_notices->the_post();
                        $priority = get_post_meta(get_the_ID(), '_kmc_notice_priority', true);
                    ?>
                        <li class="notice-item">
                            <div class="notice-date">
                                <span class="notice-date-day"><?php echo get_the_date('d'); ?></span>
                                <span class="notice-date-month"><?php echo get_the_date('M'); ?></span>
                            </div>
                            <div class="notice-content">
                                <h4 class="notice-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    <?php if ($priority && $priority !== 'normal') : ?>
                                        <span class="notice-priority <?php echo esc_attr($priority); ?>">
                                            <?php echo esc_html(ucfirst($priority)); ?>
                                        </span>
                                    <?php endif; ?>
                                </h4>
                            </div>
                        </li>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </ul>
            <?php else : ?>
                <p class="no-notices"><?php esc_html_e('No notices available.', 'kmc-metro'); ?></p>
            <?php endif; ?>
        </div>

        <?php if ($categories && ! is_wp_error($categories)) :
            foreach ($categories as $category) :
                $cat_notices = kmc_get_notices($category->slug, 5);
        ?>
                <div class="notice-tab-content" id="tab-<?php echo esc_attr($category->slug); ?>" role="tabpanel" hidden>
                    <?php if ($cat_notices->have_posts()) : ?>
                        <ul class="notice-list">
                            <?php while ($cat_notices->have_posts()) : $cat_notices->the_post();
                                $priority = get_post_meta(get_the_ID(), '_kmc_notice_priority', true);
                            ?>
                                <li class="notice-item">
                                    <div class="notice-date">
                                        <span class="notice-date-day"><?php echo get_the_date('d'); ?></span>
                                        <span class="notice-date-month"><?php echo get_the_date('M'); ?></span>
                                    </div>
                                    <div class="notice-content">
                                        <h4 class="notice-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            <?php if ($priority && $priority !== 'normal') : ?>
                                                <span class="notice-priority <?php echo esc_attr($priority); ?>">
                                                    <?php echo esc_html(ucfirst($priority)); ?>
                                                </span>
                                            <?php endif; ?>
                                        </h4>
                                    </div>
                                </li>
                            <?php endwhile;
                            wp_reset_postdata(); ?>
                        </ul>
                    <?php else : ?>
                        <p class="no-notices"><?php esc_html_e('No notices in this category.', 'kmc-metro'); ?></p>
                    <?php endif; ?>
                </div>
        <?php
            endforeach;
        endif;
        ?>

        <div class="text-center" style="margin-top: var(--spacing-xl);">
            <a href="<?php echo esc_url(get_post_type_archive_link('kmc_notice')); ?>" class="btn btn-outline">
                <?php esc_html_e('View All Notices', 'kmc-metro'); ?>
                <?php echo kmc_get_icon('arrow-right'); ?>
            </a>
        </div>

    </div>
</section>