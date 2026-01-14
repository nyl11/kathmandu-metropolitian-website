<?php

/**
 * Archive: Notices
 *
 * @package KMC_Metro_Theme
 */

get_header();
?>

<?php kmc_breadcrumbs(); ?>

<div class="section">
    <div class="container">

        <div class="section-header">
            <h1 class="section-title"><?php esc_html_e('Notices & Announcements', 'kmc-metro'); ?></h1>
            <p class="section-subtitle"><?php esc_html_e('Official notices, circulars and announcements', 'kmc-metro'); ?></p>
        </div>

        <!-- Filter Tabs -->
        <?php
        $categories = get_terms(array('taxonomy' => 'kmc_notice_category', 'hide_empty' => true));
        $current_cat = get_query_var('kmc_notice_category');
        ?>

        <div class="notice-tabs" style="margin-bottom: var(--spacing-xl);">
            <a href="<?php echo esc_url(get_post_type_archive_link('kmc_notice')); ?>" class="notice-tab<?php echo ! $current_cat ? ' active' : ''; ?>">
                <?php esc_html_e('All', 'kmc-metro'); ?>
            </a>
            <?php if ($categories && ! is_wp_error($categories)) :
                foreach ($categories as $category) : ?>
                    <a href="<?php echo esc_url(get_term_link($category)); ?>" class="notice-tab<?php echo $current_cat === $category->slug ? ' active' : ''; ?>">
                        <?php echo esc_html($category->name); ?>
                    </a>
            <?php endforeach;
            endif; ?>
        </div>

        <?php if (have_posts()) : ?>

            <ul class="notice-list">
                <?php while (have_posts()) : the_post();
                    $priority = get_post_meta(get_the_ID(), '_kmc_notice_priority', true);
                    $attachment = get_post_meta(get_the_ID(), '_kmc_notice_attachment', true);
                ?>
                    <li class="notice-item">
                        <div class="notice-date">
                            <span class="notice-date-day"><?php echo get_the_date('d'); ?></span>
                            <span class="notice-date-month"><?php echo get_the_date('M Y'); ?></span>
                        </div>
                        <div class="notice-content">
                            <h3 class="notice-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                <?php if ($priority && $priority !== 'normal') : ?>
                                    <span class="notice-priority <?php echo esc_attr($priority); ?>">
                                        <?php echo esc_html(ucfirst($priority)); ?>
                                    </span>
                                <?php endif; ?>
                            </h3>
                            <div class="notice-meta">
                                <?php
                                $terms = get_the_terms(get_the_ID(), 'kmc_notice_category');
                                if ($terms && ! is_wp_error($terms)) :
                                    echo '<span class="notice-category">' . esc_html($terms[0]->name) . '</span>';
                                endif;
                                ?>
                                <?php if ($attachment) : ?>
                                    <a href="<?php echo esc_url($attachment); ?>" class="notice-download" target="_blank">
                                        <?php echo kmc_get_icon('download'); ?>
                                        <?php esc_html_e('Download', 'kmc-metro'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>

            <div class="pagination">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => kmc_get_icon('arrow-left') . ' ' . __('Previous', 'kmc-metro'),
                    'next_text' => __('Next', 'kmc-metro') . ' ' . kmc_get_icon('arrow-right'),
                ));
                ?>
            </div>

        <?php else : ?>

            <div class="no-posts text-center">
                <h2><?php esc_html_e('No Notices Found', 'kmc-metro'); ?></h2>
                <p><?php esc_html_e('There are no notices available at this time.', 'kmc-metro'); ?></p>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php
get_footer();
