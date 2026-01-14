<?php

/**
 * Archive: Gallery
 *
 * @package KMC_Metro_Theme
 */

get_header();

$categories = get_terms(array(
    'taxonomy'   => 'kmc_gallery_category',
    'hide_empty' => true,
));

$current_cat = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : '';

$args = array(
    'post_type'      => 'kmc_gallery',
    'posts_per_page' => 12,
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
);

if ($current_cat) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'kmc_gallery_category',
            'field'    => 'slug',
            'terms'    => $current_cat,
        ),
    );
}

$gallery = new WP_Query($args);
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-4xl); margin-bottom: var(--spacing-md);">
            <?php esc_html_e('Photo Gallery', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px;">
            <?php esc_html_e('Visual glimpses of Kathmandu Metropolitan City and its activities.', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- Category Filter -->
<?php if (! empty($categories) && ! is_wp_error($categories)) : ?>
    <section style="background: var(--bg-light-gray); padding: var(--spacing-lg) 0;">
        <div class="container">
            <div class="category-filters" style="display: flex; flex-wrap: wrap; gap: var(--spacing-sm); justify-content: center;">
                <a href="<?php echo esc_url(get_post_type_archive_link('kmc_gallery')); ?>"
                    class="filter-btn <?php echo empty($current_cat) ? 'active' : ''; ?>"
                    style="padding: var(--spacing-sm) var(--spacing-lg); border-radius: var(--radius-full); text-decoration: none; <?php echo empty($current_cat) ? 'background: var(--primary-medium-blue); color: var(--text-white);' : 'background: var(--bg-white); color: var(--text-primary);'; ?>">
                    <?php esc_html_e('All', 'kmc-metro'); ?>
                </a>
                <?php foreach ($categories as $category) : ?>
                    <a href="<?php echo esc_url(add_query_arg('category', $category->slug, get_post_type_archive_link('kmc_gallery'))); ?>"
                        class="filter-btn <?php echo $current_cat === $category->slug ? 'active' : ''; ?>"
                        style="padding: var(--spacing-sm) var(--spacing-lg); border-radius: var(--radius-full); text-decoration: none; <?php echo $current_cat === $category->slug ? 'background: var(--primary-medium-blue); color: var(--text-white);' : 'background: var(--bg-white); color: var(--text-primary);'; ?>">
                        <?php echo esc_html($category->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Gallery Grid -->
<section class="section">
    <div class="container">
        <?php if ($gallery->have_posts()) : ?>
            <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--spacing-md);">
                <?php while ($gallery->have_posts()) : $gallery->the_post();
                    $terms = get_the_terms(get_the_ID(), 'kmc_gallery_category');
                ?>
                    <a href="<?php the_permalink(); ?>" class="gallery-item" style="display: block; position: relative; aspect-ratio: 4/3; border-radius: var(--radius-lg); overflow: hidden;">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('kmc-gallery', array('style' => 'width: 100%; height: 100%; object-fit: cover;')); ?>
                        <?php else : ?>
                            <img src="<?php echo esc_url(kmc_get_placeholder_image('large')); ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php endif; ?>
                        <div class="gallery-overlay" style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); opacity: 0; transition: opacity 0.3s ease; display: flex; flex-direction: column; justify-content: flex-end; padding: var(--spacing-md);">
                            <h4 style="color: var(--text-white); margin: 0 0 var(--spacing-xs); font-size: var(--font-size-sm);"><?php the_title(); ?></h4>
                            <?php if ($terms && ! is_wp_error($terms)) : ?>
                                <span style="color: var(--secondary-orange); font-size: var(--font-size-xs);"><?php echo esc_html($terms[0]->name); ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endwhile;
                wp_reset_postdata(); ?>
            </div>

            <!-- Pagination -->
            <div class="pagination" style="margin-top: var(--spacing-2xl); text-align: center;">
                <?php
                echo paginate_links(array(
                    'total'   => $gallery->max_num_pages,
                    'current' => max(1, get_query_var('paged')),
                ));
                ?>
            </div>
        <?php else : ?>
            <div class="no-results" style="text-align: center; padding: var(--spacing-3xl);">
                <i class="fas fa-images" style="font-size: 64px; color: var(--text-muted); margin-bottom: var(--spacing-lg);"></i>
                <h2><?php esc_html_e('No Photos Found', 'kmc-metro'); ?></h2>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
    @media (max-width: 1023px) {
        .gallery-grid {
            grid-template-columns: repeat(3, 1fr) !important;
        }
    }

    @media (max-width: 767px) {
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1 !important;
    }

    .gallery-item:hover {
        transform: scale(1.02);
        transition: transform 0.3s ease;
    }

    .filter-btn:hover {
        background: var(--primary-light-blue) !important;
        color: var(--text-white) !important;
    }
</style>

<?php
get_footer();
