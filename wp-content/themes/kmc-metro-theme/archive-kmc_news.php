<?php

/**
 * Archive: News
 *
 * @package KMC_Metro_Theme
 */

get_header();

$args = array(
    'post_type'      => 'kmc_news',
    'posts_per_page' => 12,
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
);

$news = new WP_Query($args);
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-4xl); margin-bottom: var(--spacing-md);">
            <?php esc_html_e('News & Updates', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px;">
            <?php esc_html_e('Latest news and updates from Kathmandu Metropolitan City.', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- News Content -->
<section class="section">
    <div class="container">
        <div class="grid grid-sidebar" style="display: grid; grid-template-columns: 3fr 1fr; gap: var(--spacing-2xl);">

            <!-- Main Content -->
            <div class="news-main">
                <?php if ($news->have_posts()) : ?>

                    <!-- Featured Post (First Post) -->
                    <?php $news->the_post(); ?>
                    <article class="news-featured" style="background: var(--bg-white); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg); margin-bottom: var(--spacing-2xl);">
                        <div class="featured-image" style="height: 350px; overflow: hidden;">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('full', array('style' => 'width: 100%; height: 100%; object-fit: cover;')); ?>
                            <?php else : ?>
                                <img src="<?php echo esc_url(kmc_get_placeholder_image('large')); ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                        <div class="featured-content" style="padding: var(--spacing-xl);">
                            <span style="background: var(--secondary-orange); color: var(--text-white); padding: var(--spacing-xs) var(--spacing-sm); border-radius: var(--radius-sm); font-size: var(--font-size-xs); font-weight: var(--font-weight-semibold);">
                                <?php esc_html_e('Featured', 'kmc-metro'); ?>
                            </span>
                            <h2 style="margin: var(--spacing-md) 0;">
                                <a href="<?php the_permalink(); ?>" style="color: var(--text-primary); text-decoration: none;"><?php the_title(); ?></a>
                            </h2>
                            <p style="color: var(--text-secondary); margin-bottom: var(--spacing-md);"><?php echo wp_trim_words(get_the_excerpt(), 30); ?></p>
                            <div style="display: flex; align-items: center; gap: var(--spacing-md); font-size: var(--font-size-sm); color: var(--text-muted);">
                                <span><i class="fas fa-calendar"></i> <?php echo get_the_date(); ?></span>
                            </div>
                        </div>
                    </article>

                    <!-- News Grid -->
                    <div class="news-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: var(--spacing-lg);">
                        <?php while ($news->have_posts()) : $news->the_post(); ?>
                            <article class="news-card" style="background: var(--bg-white); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md);">
                                <div class="news-image" style="height: 180px; overflow: hidden;">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('kmc-card', array('style' => 'width: 100%; height: 100%; object-fit: cover;')); ?>
                                    <?php else : ?>
                                        <img src="<?php echo esc_url(kmc_get_placeholder_image('medium')); ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php endif; ?>
                                </div>
                                <div class="news-content" style="padding: var(--spacing-lg);">
                                    <h3 style="font-size: var(--font-size-base); margin-bottom: var(--spacing-sm);">
                                        <a href="<?php the_permalink(); ?>" style="color: var(--text-primary); text-decoration: none;"><?php the_title(); ?></a>
                                    </h3>
                                    <div style="font-size: var(--font-size-sm); color: var(--text-muted);">
                                        <i class="fas fa-calendar"></i> <?php echo get_the_date(); ?>
                                    </div>
                                </div>
                            </article>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination" style="margin-top: var(--spacing-2xl); text-align: center;">
                        <?php
                        echo paginate_links(array(
                            'total'   => $news->max_num_pages,
                            'current' => max(1, get_query_var('paged')),
                        ));
                        ?>
                    </div>

                <?php else : ?>
                    <div class="no-results" style="text-align: center; padding: var(--spacing-3xl);">
                        <i class="fas fa-newspaper" style="font-size: 64px; color: var(--text-muted);"></i>
                        <h2><?php esc_html_e('No News Found', 'kmc-metro'); ?></h2>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside class="news-sidebar">
                <!-- Recent Notices -->
                <div class="sidebar-widget" style="background: var(--bg-white); padding: var(--spacing-lg); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--spacing-lg);">
                    <h3 style="margin-bottom: var(--spacing-md); padding-bottom: var(--spacing-sm); border-bottom: 2px solid var(--primary-medium-blue);">
                        <?php esc_html_e('Recent Notices', 'kmc-metro'); ?>
                    </h3>
                    <?php
                    $notices = kmc_get_notices('', 5);
                    if ($notices->have_posts()) :
                        while ($notices->have_posts()) : $notices->the_post();
                    ?>
                            <div style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #eee;">
                                <a href="<?php the_permalink(); ?>" style="color: var(--text-primary); text-decoration: none; font-size: var(--font-size-sm); display: block;">
                                    <?php the_title(); ?>
                                </a>
                                <small style="color: var(--text-muted);"><?php echo get_the_date(); ?></small>
                            </div>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>

                <!-- Quick Links -->
                <div class="sidebar-widget" style="background: var(--bg-white); padding: var(--spacing-lg); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                    <h3 style="margin-bottom: var(--spacing-md); padding-bottom: var(--spacing-sm); border-bottom: 2px solid var(--primary-medium-blue);">
                        <?php esc_html_e('Quick Links', 'kmc-metro'); ?>
                    </h3>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="padding: var(--spacing-xs) 0;"><a href="<?php echo esc_url(get_post_type_archive_link('kmc_notice')); ?>" style="color: var(--primary-medium-blue);"><?php esc_html_e('All Notices', 'kmc-metro'); ?></a></li>
                        <li style="padding: var(--spacing-xs) 0;"><a href="<?php echo esc_url(get_post_type_archive_link('kmc_procurement')); ?>" style="color: var(--primary-medium-blue);"><?php esc_html_e('Procurement', 'kmc-metro'); ?></a></li>
                        <li style="padding: var(--spacing-xs) 0;"><a href="<?php echo esc_url(home_url('/contact')); ?>" style="color: var(--primary-medium-blue);"><?php esc_html_e('Contact Us', 'kmc-metro'); ?></a></li>
                    </ul>
                </div>
            </aside>

        </div>
    </div>
</section>

<style>
    @media (max-width: 1023px) {
        .grid-sidebar {
            grid-template-columns: 1fr !important;
        }

        .news-sidebar {
            order: -1;
        }

        .news-grid {
            grid-template-columns: 1fr !important;
        }
    }

    .news-card:hover,
    .news-featured:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
    }
</style>

<?php
get_footer();
