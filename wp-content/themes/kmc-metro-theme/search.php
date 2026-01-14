<?php

/**
 * Search Results Template
 *
 * @package KMC_Metro_Theme
 */

get_header();
?>

<?php kmc_breadcrumbs(); ?>

<div class="section">
    <div class="container">

        <div class="section-header">
            <h1 class="section-title">
                <?php
                printf(
                    /* translators: %s: search query */
                    esc_html__('Search Results for: %s', 'kmc-metro'),
                    '<span>"' . get_search_query() . '"</span>'
                );
                ?>
            </h1>
            <p class="section-subtitle">
                <?php
                printf(
                    /* translators: %d: number of results */
                    esc_html(_n('%d result found', '%d results found', $wp_query->found_posts, 'kmc-metro')),
                    $wp_query->found_posts
                );
                ?>
            </p>
        </div>

        <!-- Search Form -->
        <div class="search-form-container" style="margin-bottom: var(--spacing-2xl); max-width: 600px; margin-left: auto; margin-right: auto;">
            <?php get_search_form(); ?>
        </div>

        <?php if (have_posts()) : ?>

            <div class="search-results">
                <?php while (have_posts()) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class('search-result-item card'); ?> style="margin-bottom: var(--spacing-lg);">
                        <div class="card-body">
                            <span class="result-type" style="display: inline-block; background: var(--bg-light-gray); padding: 2px 10px; border-radius: var(--radius-full); font-size: var(--font-size-xs); margin-bottom: var(--spacing-sm);">
                                <?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?>
                            </span>

                            <h2 class="card-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>

                            <div class="card-meta">
                                <span class="result-date">
                                    <?php echo kmc_get_icon('calendar'); ?>
                                    <?php echo get_the_date(); ?>
                                </span>
                            </div>

                            <p class="card-text">
                                <?php echo wp_trim_words(get_the_excerpt(), 30); ?>
                            </p>

                            <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-sm">
                                <?php esc_html_e('Read More', 'kmc-metro'); ?>
                                <?php echo kmc_get_icon('arrow-right'); ?>
                            </a>
                        </div>
                    </article>

                <?php endwhile; ?>
            </div>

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

            <div class="no-results text-center" style="padding: var(--spacing-2xl) 0;">
                <h2><?php esc_html_e('No Results Found', 'kmc-metro'); ?></h2>
                <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with different keywords.', 'kmc-metro'); ?></p>

                <div style="margin-top: var(--spacing-xl);">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                        <?php esc_html_e('Back to Homepage', 'kmc-metro'); ?>
                    </a>
                </div>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php
get_footer();
