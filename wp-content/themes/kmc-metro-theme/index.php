<?php

/**
 * Main Index Template
 *
 * @package KMC_Metro_Theme
 */

get_header();
?>

<?php kmc_breadcrumbs(); ?>

<div class="section">
    <div class="container">

        <div class="content-area">

            <?php if (have_posts()) : ?>

                <div class="posts-grid grid grid-3">

                    <?php while (have_posts()) : the_post(); ?>

                        <article id="post-<?php the_ID(); ?>" <?php post_class('card'); ?>>

                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('kmc-card', array('class' => 'card-image')); ?>
                                </a>
                            <?php endif; ?>

                            <div class="card-body">

                                <h2 class="card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>

                                <div class="card-meta">
                                    <span class="post-date">
                                        <?php echo kmc_get_icon('calendar'); ?>
                                        <?php echo get_the_date(); ?>
                                    </span>
                                    <span class="post-author">
                                        <?php echo kmc_get_icon('user'); ?>
                                        <?php the_author(); ?>
                                    </span>
                                </div>

                                <p class="card-text">
                                    <?php the_excerpt(); ?>
                                </p>

                                <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">
                                    <?php esc_html_e('Read More', 'kmc-metro'); ?>
                                    <?php echo kmc_get_icon('arrow-right'); ?>
                                </a>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>

                <!-- Pagination -->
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
                    <h2><?php esc_html_e('No Posts Found', 'kmc-metro'); ?></h2>
                    <p><?php esc_html_e('It seems we can\'t find what you\'re looking for.', 'kmc-metro'); ?></p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                        <?php esc_html_e('Back to Home', 'kmc-metro'); ?>
                    </a>
                </div>

            <?php endif; ?>

        </div>

    </div>
</div>

<?php
get_footer();
