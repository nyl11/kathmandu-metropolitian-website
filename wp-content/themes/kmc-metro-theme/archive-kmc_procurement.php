<?php

/**
 * Archive: Procurement
 *
 * @package KMC_Metro_Theme
 */

get_header();

$current_status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';

$args = array(
    'post_type'      => 'kmc_procurement',
    'posts_per_page' => 20,
    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
);

if ($current_status) {
    $args['meta_query'] = array(
        array(
            'key'   => '_kmc_procurement_status',
            'value' => $current_status,
        ),
    );
}

$procurement = new WP_Query($args);
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-4xl); margin-bottom: var(--spacing-md);">
            <?php esc_html_e('Procurement & Tenders', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px;">
            <?php esc_html_e('View current and past procurement notices and tender opportunities.', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- Status Filter -->
<section style="background: var(--bg-light-gray); padding: var(--spacing-lg) 0;">
    <div class="container">
        <div class="status-filters" style="display: flex; flex-wrap: wrap; gap: var(--spacing-sm); justify-content: center;">
            <a href="<?php echo esc_url(get_post_type_archive_link('kmc_procurement')); ?>"
                class="filter-btn <?php echo empty($current_status) ? 'active' : ''; ?>"
                style="padding: var(--spacing-sm) var(--spacing-lg); border-radius: var(--radius-full); text-decoration: none; <?php echo empty($current_status) ? 'background: var(--primary-medium-blue); color: var(--text-white);' : 'background: var(--bg-white); color: var(--text-primary);'; ?>">
                <?php esc_html_e('All', 'kmc-metro'); ?>
            </a>
            <a href="<?php echo esc_url(add_query_arg('status', 'open', get_post_type_archive_link('kmc_procurement'))); ?>"
                class="filter-btn <?php echo $current_status === 'open' ? 'active' : ''; ?>"
                style="padding: var(--spacing-sm) var(--spacing-lg); border-radius: var(--radius-full); text-decoration: none; <?php echo $current_status === 'open' ? 'background: var(--accent-green); color: var(--text-white);' : 'background: var(--bg-white); color: var(--text-primary);'; ?>">
                <?php esc_html_e('Open', 'kmc-metro'); ?>
            </a>
            <a href="<?php echo esc_url(add_query_arg('status', 'closed', get_post_type_archive_link('kmc_procurement'))); ?>"
                class="filter-btn <?php echo $current_status === 'closed' ? 'active' : ''; ?>"
                style="padding: var(--spacing-sm) var(--spacing-lg); border-radius: var(--radius-full); text-decoration: none; <?php echo $current_status === 'closed' ? 'background: var(--accent-red); color: var(--text-white);' : 'background: var(--bg-white); color: var(--text-primary);'; ?>">
                <?php esc_html_e('Closed', 'kmc-metro'); ?>
            </a>
            <a href="<?php echo esc_url(add_query_arg('status', 'awarded', get_post_type_archive_link('kmc_procurement'))); ?>"
                class="filter-btn <?php echo $current_status === 'awarded' ? 'active' : ''; ?>"
                style="padding: var(--spacing-sm) var(--spacing-lg); border-radius: var(--radius-full); text-decoration: none; <?php echo $current_status === 'awarded' ? 'background: var(--primary-medium-blue); color: var(--text-white);' : 'background: var(--bg-white); color: var(--text-primary);'; ?>">
                <?php esc_html_e('Awarded', 'kmc-metro'); ?>
            </a>
        </div>
    </div>
</section>

<!-- Procurement Table -->
<section class="section">
    <div class="container">

        <?php if ($procurement->have_posts()) : ?>
            <div class="procurement-table" style="background: var(--bg-white); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--bg-light-gray);">
                            <th style="padding: var(--spacing-md); text-align: left;"><?php esc_html_e('Title', 'kmc-metro'); ?></th>
                            <th style="padding: var(--spacing-md); text-align: center; width: 120px;"><?php esc_html_e('Status', 'kmc-metro'); ?></th>
                            <th style="padding: var(--spacing-md); text-align: center; width: 150px;"><?php esc_html_e('Deadline', 'kmc-metro'); ?></th>
                            <th style="padding: var(--spacing-md); text-align: center; width: 120px;"><?php esc_html_e('Action', 'kmc-metro'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($procurement->have_posts()) : $procurement->the_post();
                            $status = get_post_meta(get_the_ID(), '_kmc_procurement_status', true);
                            $deadline = get_post_meta(get_the_ID(), '_kmc_procurement_deadline', true);
                            $file = get_post_meta(get_the_ID(), '_kmc_procurement_file', true);

                            $status_colors = array(
                                'open'    => 'var(--accent-green)',
                                'closed'  => 'var(--accent-red)',
                                'awarded' => 'var(--primary-medium-blue)',
                            );
                            $status_color = isset($status_colors[$status]) ? $status_colors[$status] : 'var(--text-muted)';
                        ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: var(--spacing-md);">
                                    <a href="<?php the_permalink(); ?>" style="color: var(--text-primary); font-weight: var(--font-weight-medium);">
                                        <?php the_title(); ?>
                                    </a>
                                    <div style="font-size: var(--font-size-xs); color: var(--text-muted); margin-top: var(--spacing-xs);">
                                        <?php esc_html_e('Published:', 'kmc-metro'); ?> <?php echo get_the_date(); ?>
                                    </div>
                                </td>
                                <td style="padding: var(--spacing-md); text-align: center;">
                                    <span style="display: inline-block; padding: var(--spacing-xs) var(--spacing-md); background: <?php echo esc_attr($status_color); ?>; color: var(--text-white); border-radius: var(--radius-full); font-size: var(--font-size-xs); font-weight: var(--font-weight-semibold); text-transform: uppercase;">
                                        <?php echo esc_html(ucfirst($status ? $status : 'open')); ?>
                                    </span>
                                </td>
                                <td style="padding: var(--spacing-md); text-align: center; color: <?php echo ($deadline && strtotime($deadline) < time()) ? 'var(--accent-red)' : 'var(--text-primary)'; ?>;">
                                    <?php echo $deadline ? esc_html(date('M j, Y', strtotime($deadline))) : '-'; ?>
                                </td>
                                <td style="padding: var(--spacing-md); text-align: center;">
                                    <?php if ($file) : ?>
                                        <a href="<?php echo esc_url($file); ?>" class="btn btn-sm" style="background: var(--accent-green); color: var(--text-white); padding: var(--spacing-xs) var(--spacing-md); border-radius: var(--radius-sm); text-decoration: none; font-size: var(--font-size-sm);" download>
                                            <i class="fas fa-download"></i>
                                        </a>
                                    <?php else : ?>
                                        <a href="<?php the_permalink(); ?>" class="btn btn-sm" style="background: var(--primary-medium-blue); color: var(--text-white); padding: var(--spacing-xs) var(--spacing-md); border-radius: var(--radius-sm); text-decoration: none; font-size: var(--font-size-sm);">
                                            <i class="fas fa-eye"></i>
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
                    'total'   => $procurement->max_num_pages,
                    'current' => max(1, get_query_var('paged')),
                ));
                ?>
            </div>

        <?php else : ?>
            <div class="no-results" style="text-align: center; padding: var(--spacing-3xl); background: var(--bg-white); border-radius: var(--radius-lg);">
                <i class="fas fa-file-contract" style="font-size: 64px; color: var(--text-muted); margin-bottom: var(--spacing-lg);"></i>
                <h2><?php esc_html_e('No Procurement Notices', 'kmc-metro'); ?></h2>
                <p><?php esc_html_e('No procurement notices match your filter criteria.', 'kmc-metro'); ?></p>
            </div>
        <?php endif; ?>

    </div>
</section>

<style>
    @media (max-width: 767px) {
        .procurement-table {
            overflow-x: auto;
        }

        table {
            min-width: 600px;
        }
    }

    .filter-btn:hover {
        background: var(--primary-light-blue) !important;
        color: var(--text-white) !important;
    }

    tr:hover {
        background: var(--bg-light-gray);
    }
</style>

<?php
get_footer();
