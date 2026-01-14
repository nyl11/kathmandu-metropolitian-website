<?php

/**
 * Page Template: Downloads
 * Template Name: Downloads Page
 *
 * @package KMC_Metro_Theme
 */

get_header();

$document_types = get_terms(array(
    'taxonomy'   => 'kmc_document_type',
    'hide_empty' => true,
));
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-4xl); margin-bottom: var(--spacing-md);">
            <?php esc_html_e('Downloads', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px;">
            <?php esc_html_e('Download forms, documents, policies, and other resources.', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- Downloads by Category -->
<section class="section">
    <div class="container">

        <?php if (! empty($document_types) && ! is_wp_error($document_types)) : ?>
            <?php foreach ($document_types as $type) :
                $docs = new WP_Query(array(
                    'post_type'      => 'kmc_document',
                    'posts_per_page' => 6,
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'kmc_document_type',
                            'field'    => 'term_id',
                            'terms'    => $type->term_id,
                        ),
                    ),
                ));

                if (! $docs->have_posts()) continue;
            ?>
                <div class="download-category" style="margin-bottom: var(--spacing-3xl);">
                    <div class="category-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--spacing-lg);">
                        <h2 style="margin: 0;"><?php echo esc_html($type->name); ?></h2>
                        <a href="<?php echo esc_url(get_term_link($type)); ?>" style="color: var(--primary-medium-blue);">
                            <?php esc_html_e('View All', 'kmc-metro'); ?> →
                        </a>
                    </div>

                    <div class="downloads-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--spacing-md);">
                        <?php while ($docs->have_posts()) : $docs->the_post();
                            $file = get_post_meta(get_the_ID(), '_kmc_document_file', true);
                            $file_size = get_post_meta(get_the_ID(), '_kmc_document_size', true);
                        ?>
                            <div class="download-card" style="background: var(--bg-white); border: 1px solid #e5e7eb; border-radius: var(--radius-lg); padding: var(--spacing-lg); display: flex; align-items: center; gap: var(--spacing-md);">
                                <div class="file-icon" style="width: 50px; height: 50px; background: var(--accent-red); color: var(--text-white); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fas fa-file-pdf" style="font-size: 24px;"></i>
                                </div>
                                <div class="file-info" style="flex: 1; min-width: 0;">
                                    <h4 style="margin: 0 0 var(--spacing-xs); font-size: var(--font-size-sm); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?php the_title(); ?>
                                    </h4>
                                    <p style="margin: 0; font-size: var(--font-size-xs); color: var(--text-muted);">
                                        <?php echo $file_size ? esc_html($file_size) : 'PDF'; ?>
                                    </p>
                                </div>
                                <?php if ($file) : ?>
                                    <a href="<?php echo esc_url($file); ?>" class="download-btn" style="width: 40px; height: 40px; background: var(--accent-green); color: var(--text-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;" download>
                                        <i class="fas fa-download"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="no-results" style="text-align: center; padding: var(--spacing-3xl);">
                <i class="fas fa-folder-open" style="font-size: 64px; color: var(--text-muted); margin-bottom: var(--spacing-lg);"></i>
                <h2><?php esc_html_e('No Downloads Available', 'kmc-metro'); ?></h2>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- Popular Forms -->
<section class="section" style="background: var(--bg-light-gray);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Popular Forms', 'kmc-metro'); ?></h2>
        </div>

        <div class="grid grid-4" style="gap: var(--spacing-lg);">
            <?php
            $popular_forms = array(
                array('title' => __('Birth Registration Form', 'kmc-metro'), 'icon' => 'fas fa-baby'),
                array('title' => __('Marriage Registration Form', 'kmc-metro'), 'icon' => 'fas fa-ring'),
                array('title' => __('Business Registration Form', 'kmc-metro'), 'icon' => 'fas fa-store'),
                array('title' => __('Building Permit Form', 'kmc-metro'), 'icon' => 'fas fa-building'),
            );
            foreach ($popular_forms as $form) :
            ?>
                <div class="form-card" style="background: var(--bg-white); padding: var(--spacing-xl); border-radius: var(--radius-lg); text-align: center; box-shadow: var(--shadow-md);">
                    <i class="<?php echo esc_attr($form['icon']); ?>" style="font-size: 40px; color: var(--primary-medium-blue); margin-bottom: var(--spacing-md);"></i>
                    <h4 style="margin-bottom: var(--spacing-md);"><?php echo esc_html($form['title']); ?></h4>
                    <a href="#" class="btn btn-sm" style="background: var(--secondary-orange); color: var(--text-white); padding: var(--spacing-sm) var(--spacing-md); border-radius: var(--radius-sm); text-decoration: none;">
                        <i class="fas fa-download"></i> <?php esc_html_e('Download', 'kmc-metro'); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
    @media (max-width: 1023px) {

        .downloads-grid,
        .grid-4 {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }

    @media (max-width: 767px) {

        .downloads-grid,
        .grid-4 {
            grid-template-columns: 1fr !important;
        }
    }

    .download-card:hover,
    .form-card:hover {
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
    }
</style>

<?php
get_footer();
