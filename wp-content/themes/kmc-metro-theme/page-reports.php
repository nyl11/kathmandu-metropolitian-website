<?php

/**
 * Page Template: Reports
 * Template Name: Reports Page
 *
 * @package KMC_Metro_Theme
 */

get_header();

$document_types = get_terms(array(
    'taxonomy'   => 'kmc_document_type',
    'hide_empty' => true,
));

$current_type = isset($_GET['type']) ? sanitize_text_field($_GET['type']) : '';
$current_year = isset($_GET['year']) ? intval($_GET['year']) : '';

$args = array(
    'post_type'      => 'kmc_document',
    'posts_per_page' => 15,
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
);

if ($current_type) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'kmc_document_type',
            'field'    => 'slug',
            'terms'    => $current_type,
        ),
    );
}

if ($current_year) {
    $args['date_query'] = array(
        array('year' => $current_year),
    );
}

$documents = new WP_Query($args);
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-4xl); margin-bottom: var(--spacing-md);">
            <?php esc_html_e('Reports & Documents', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px;">
            <?php esc_html_e('Access annual reports, budget documents, policies, and other official publications.', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- Quick Stats -->
<section style="background: var(--bg-light-gray); padding: var(--spacing-xl) 0;">
    <div class="container">
        <div class="grid grid-4" style="gap: var(--spacing-md);">
            <?php
            $stats = array(
                array('label' => __('Annual Reports', 'kmc-metro'), 'icon' => 'fas fa-book', 'color' => 'var(--primary-medium-blue)', 'type' => 'reports'),
                array('label' => __('Budget Documents', 'kmc-metro'), 'icon' => 'fas fa-coins', 'color' => 'var(--accent-green)', 'type' => 'budget'),
                array('label' => __('Laws & Policies', 'kmc-metro'), 'icon' => 'fas fa-gavel', 'color' => 'var(--secondary-orange)', 'type' => 'laws'),
                array('label' => __('Plans', 'kmc-metro'), 'icon' => 'fas fa-clipboard-list', 'color' => 'var(--accent-purple)', 'type' => 'plans'),
            );
            foreach ($stats as $stat) :
            ?>
                <a href="<?php echo esc_url(add_query_arg('type', $stat['type'], get_permalink())); ?>" class="stat-card" style="background: var(--bg-white); padding: var(--spacing-lg); border-radius: var(--radius-lg); text-decoration: none; display: flex; align-items: center; gap: var(--spacing-md); box-shadow: var(--shadow-sm);">
                    <div style="width: 50px; height: 50px; background: <?php echo esc_attr($stat['color']); ?>; color: var(--text-white); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 20px;">
                        <i class="<?php echo esc_attr($stat['icon']); ?>"></i>
                    </div>
                    <span style="font-weight: var(--font-weight-semibold); color: var(--text-primary);"><?php echo esc_html($stat['label']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Filters -->
<section class="section">
    <div class="container">

        <div class="filters-row" style="display: flex; gap: var(--spacing-lg); margin-bottom: var(--spacing-xl); flex-wrap: wrap;">
            <!-- Type Filter -->
            <div class="filter-group">
                <label style="font-weight: var(--font-weight-semibold); margin-bottom: var(--spacing-sm); display: block;"><?php esc_html_e('Document Type:', 'kmc-metro'); ?></label>
                <select id="type-filter" onchange="applyFilters()" style="padding: var(--spacing-sm) var(--spacing-md); border: 1px solid #ddd; border-radius: var(--radius-md); min-width: 200px;">
                    <option value=""><?php esc_html_e('All Types', 'kmc-metro'); ?></option>
                    <?php if (! empty($document_types) && ! is_wp_error($document_types)) : ?>
                        <?php foreach ($document_types as $type) : ?>
                            <option value="<?php echo esc_attr($type->slug); ?>" <?php selected($current_type, $type->slug); ?>><?php echo esc_html($type->name); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Year Filter -->
            <div class="filter-group">
                <label style="font-weight: var(--font-weight-semibold); margin-bottom: var(--spacing-sm); display: block;"><?php esc_html_e('Year:', 'kmc-metro'); ?></label>
                <select id="year-filter" onchange="applyFilters()" style="padding: var(--spacing-sm) var(--spacing-md); border: 1px solid #ddd; border-radius: var(--radius-md); min-width: 150px;">
                    <option value=""><?php esc_html_e('All Years', 'kmc-metro'); ?></option>
                    <?php for ($y = date('Y'); $y >= 2015; $y--) : ?>
                        <option value="<?php echo esc_attr($y); ?>" <?php selected($current_year, $y); ?>><?php echo esc_html($y); ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <!-- Documents Table -->
        <?php if ($documents->have_posts()) : ?>
            <div class="documents-table" style="background: var(--bg-white); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--bg-light-gray);">
                            <th style="padding: var(--spacing-md); text-align: left;"><?php esc_html_e('Document Title', 'kmc-metro'); ?></th>
                            <th style="padding: var(--spacing-md); text-align: left;"><?php esc_html_e('Type', 'kmc-metro'); ?></th>
                            <th style="padding: var(--spacing-md); text-align: left;"><?php esc_html_e('Published', 'kmc-metro'); ?></th>
                            <th style="padding: var(--spacing-md); text-align: center;"><?php esc_html_e('Download', 'kmc-metro'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($documents->have_posts()) : $documents->the_post();
                            $file = get_post_meta(get_the_ID(), '_kmc_document_file', true);
                            $terms = get_the_terms(get_the_ID(), 'kmc_document_type');
                        ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: var(--spacing-md);">
                                    <a href="<?php the_permalink(); ?>" style="color: var(--primary-medium-blue); font-weight: var(--font-weight-medium);"><?php the_title(); ?></a>
                                </td>
                                <td style="padding: var(--spacing-md);">
                                    <?php if ($terms && ! is_wp_error($terms)) : ?>
                                        <span style="background: var(--bg-light-gray); padding: var(--spacing-xs) var(--spacing-sm); border-radius: var(--radius-sm); font-size: var(--font-size-sm);">
                                            <?php echo esc_html($terms[0]->name); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: var(--spacing-md); color: var(--text-secondary);"><?php echo get_the_date(); ?></td>
                                <td style="padding: var(--spacing-md); text-align: center;">
                                    <?php if ($file) : ?>
                                        <a href="<?php echo esc_url($file); ?>" class="btn btn-sm" style="background: var(--accent-green); color: var(--text-white); padding: var(--spacing-xs) var(--spacing-md); border-radius: var(--radius-sm); text-decoration: none; font-size: var(--font-size-sm);" download>
                                            <i class="fas fa-download"></i> <?php esc_html_e('Download', 'kmc-metro'); ?>
                                        </a>
                                    <?php else : ?>
                                        <a href="<?php the_permalink(); ?>" class="btn btn-sm" style="background: var(--primary-medium-blue); color: var(--text-white); padding: var(--spacing-xs) var(--spacing-md); border-radius: var(--radius-sm); text-decoration: none; font-size: var(--font-size-sm);">
                                            <i class="fas fa-eye"></i> <?php esc_html_e('View', 'kmc-metro'); ?>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination" style="margin-top: var(--spacing-xl); text-align: center;">
                <?php
                echo paginate_links(array(
                    'total'   => $documents->max_num_pages,
                    'current' => max(1, get_query_var('paged')),
                ));
                ?>
            </div>
        <?php else : ?>
            <div class="no-results" style="text-align: center; padding: var(--spacing-3xl); background: var(--bg-white); border-radius: var(--radius-lg);">
                <i class="fas fa-folder-open" style="font-size: 64px; color: var(--text-muted); margin-bottom: var(--spacing-lg);"></i>
                <h2><?php esc_html_e('No Documents Found', 'kmc-metro'); ?></h2>
                <p><?php esc_html_e('No documents match your selected filters.', 'kmc-metro'); ?></p>
            </div>
        <?php endif; ?>

    </div>
</section>

<script>
    function applyFilters() {
        var type = document.getElementById('type-filter').value;
        var year = document.getElementById('year-filter').value;
        var url = '<?php echo esc_url(get_permalink()); ?>';
        var params = [];
        if (type) params.push('type=' + type);
        if (year) params.push('year=' + year);
        if (params.length > 0) url += '?' + params.join('&');
        window.location.href = url;
    }
</script>

<style>
    @media (max-width: 1023px) {
        .grid-4 {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }

    @media (max-width: 767px) {
        .grid-4 {
            grid-template-columns: 1fr !important;
        }

        .documents-table {
            overflow-x: auto;
        }

        table {
            min-width: 600px;
        }
    }

    .stat-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }
</style>

<?php
get_footer();
