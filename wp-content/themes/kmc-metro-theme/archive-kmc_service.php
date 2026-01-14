<?php

/**
 * Archive: Services
 *
 * @package KMC_Metro_Theme
 */

get_header();

$categories = get_terms(array(
    'taxonomy'   => 'kmc_service_category',
    'hide_empty' => true,
));

$current_cat = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : '';

$args = array(
    'post_type'      => 'kmc_service',
    'posts_per_page' => 12,
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
);

if ($current_cat) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'kmc_service_category',
            'field'    => 'slug',
            'terms'    => $current_cat,
        ),
    );
}

$services = new WP_Query($args);

$color_variants = array('#3b82f6', '#16a34a', '#dc2626', '#7c3aed', '#ec4899', '#f59e0b', '#14b8a6', '#6366f1', '#f97316', '#8b5cf6', '#06b6d4', '#84cc16');
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-4xl); margin-bottom: var(--spacing-md);">
            <?php esc_html_e('Citizen Services', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px;">
            <?php esc_html_e('Access all municipal services available to citizens of Kathmandu Metropolitan City.', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- Category Filter -->
<?php if (! empty($categories) && ! is_wp_error($categories)) : ?>
    <section style="background: var(--bg-light-gray); padding: var(--spacing-lg) 0;">
        <div class="container">
            <div class="category-filters" style="display: flex; flex-wrap: wrap; gap: var(--spacing-sm); justify-content: center;">
                <a href="<?php echo esc_url(get_post_type_archive_link('kmc_service')); ?>"
                    class="filter-btn <?php echo empty($current_cat) ? 'active' : ''; ?>"
                    style="padding: var(--spacing-sm) var(--spacing-lg); border-radius: var(--radius-full); text-decoration: none; <?php echo empty($current_cat) ? 'background: var(--primary-medium-blue); color: var(--text-white);' : 'background: var(--bg-white); color: var(--text-primary);'; ?>">
                    <?php esc_html_e('All Services', 'kmc-metro'); ?>
                </a>
                <?php foreach ($categories as $category) : ?>
                    <a href="<?php echo esc_url(add_query_arg('category', $category->slug, get_post_type_archive_link('kmc_service'))); ?>"
                        class="filter-btn <?php echo $current_cat === $category->slug ? 'active' : ''; ?>"
                        style="padding: var(--spacing-sm) var(--spacing-lg); border-radius: var(--radius-full); text-decoration: none; <?php echo $current_cat === $category->slug ? 'background: var(--primary-medium-blue); color: var(--text-white);' : 'background: var(--bg-white); color: var(--text-primary);'; ?>">
                        <?php echo esc_html($category->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Services Grid -->
<section class="section">
    <div class="container">
        <?php if ($services->have_posts()) : ?>
            <div class="services-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--spacing-lg);">
                <?php
                $index = 0;
                while ($services->have_posts()) : $services->the_post();
                    $icon = get_post_meta(get_the_ID(), '_kmc_service_icon', true);
                    $bg_color = $color_variants[$index % count($color_variants)];
                ?>
                    <a href="<?php the_permalink(); ?>" class="service-card" style="background: <?php echo esc_attr($bg_color); ?>; padding: var(--spacing-xl); border-radius: var(--radius-lg); text-align: center; color: var(--text-white); text-decoration: none; display: block; transition: all 0.3s ease;">
                        <span class="service-icon" style="font-size: 48px; display: block; margin-bottom: var(--spacing-md);">
                            <i class="<?php echo esc_attr($icon ? $icon : 'fas fa-file-alt'); ?>"></i>
                        </span>
                        <h3 style="font-size: var(--font-size-lg); font-weight: var(--font-weight-semibold); color: var(--text-white); margin: 0;"><?php the_title(); ?></h3>
                    </a>
                <?php
                    $index++;
                endwhile;
                wp_reset_postdata();
                ?>
            </div>

            <!-- Pagination -->
            <div class="pagination" style="margin-top: var(--spacing-2xl); text-align: center;">
                <?php
                echo paginate_links(array(
                    'total'     => $services->max_num_pages,
                    'current'   => max(1, get_query_var('paged')),
                    'prev_text' => '<i class="fas fa-chevron-left"></i>',
                    'next_text' => '<i class="fas fa-chevron-right"></i>',
                ));
                ?>
            </div>
        <?php else : ?>
            <div class="no-results" style="text-align: center; padding: var(--spacing-3xl);">
                <i class="fas fa-search" style="font-size: 64px; color: var(--text-muted); margin-bottom: var(--spacing-lg);"></i>
                <h2><?php esc_html_e('No Services Found', 'kmc-metro'); ?></h2>
                <p><?php esc_html_e('No services are available in this category.', 'kmc-metro'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- How to Access Services -->
<section class="section" style="background: var(--bg-light-gray);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('How to Access Services', 'kmc-metro'); ?></h2>
        </div>
        <div class="grid grid-4" style="gap: var(--spacing-lg);">
            <?php
            $steps = array(
                array('step' => '1', 'title' => __('Choose Service', 'kmc-metro'), 'desc' => __('Select the service you need from the list above.', 'kmc-metro'), 'icon' => 'fas fa-hand-pointer'),
                array('step' => '2', 'title' => __('Gather Documents', 'kmc-metro'), 'desc' => __('Prepare all required documents as listed.', 'kmc-metro'), 'icon' => 'fas fa-file-alt'),
                array('step' => '3', 'title' => __('Apply', 'kmc-metro'), 'desc' => __('Submit application online or visit ward office.', 'kmc-metro'), 'icon' => 'fas fa-paper-plane'),
                array('step' => '4', 'title' => __('Receive', 'kmc-metro'), 'desc' => __('Get your certificate/service after processing.', 'kmc-metro'), 'icon' => 'fas fa-check-circle'),
            );
            foreach ($steps as $step) :
            ?>
                <div class="step-card" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); text-align: center; box-shadow: var(--shadow-md);">
                    <div style="width: 60px; height: 60px; background: var(--primary-medium-blue); color: var(--text-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--spacing-md); font-size: 24px;">
                        <i class="<?php echo esc_attr($step['icon']); ?>"></i>
                    </div>
                    <h3 style="margin-bottom: var(--spacing-sm);"><?php echo esc_html($step['title']); ?></h3>
                    <p style="margin: 0; color: var(--text-secondary); font-size: var(--font-size-sm);"><?php echo esc_html($step['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
    @media (max-width: 1023px) {

        .services-grid,
        .grid-4 {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }

    @media (max-width: 767px) {

        .services-grid,
        .grid-4 {
            grid-template-columns: 1fr !important;
        }

        .category-filters {
            justify-content: flex-start !important;
        }
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .filter-btn:hover {
        background: var(--primary-light-blue) !important;
        color: var(--text-white) !important;
    }
</style>

<?php
get_footer();
