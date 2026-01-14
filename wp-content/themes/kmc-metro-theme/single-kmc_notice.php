<?php

/**
 * Single: Notice
 *
 * @package KMC_Metro_Theme
 */

get_header();
?>

<?php kmc_breadcrumbs(); ?>

<div class="section">
    <div class="container">

        <?php while (have_posts()) : the_post();
            $priority = get_post_meta(get_the_ID(), '_kmc_notice_priority', true);
            $attachment = get_post_meta(get_the_ID(), '_kmc_notice_attachment', true);
            $expiry = get_post_meta(get_the_ID(), '_kmc_notice_expiry', true);
        ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('single-notice'); ?>>

                <header class="notice-header">
                    <h1 class="notice-title">
                        <?php the_title(); ?>
                        <?php if ($priority && $priority !== 'normal') : ?>
                            <span class="notice-priority <?php echo esc_attr($priority); ?>">
                                <?php echo esc_html(ucfirst($priority)); ?>
                            </span>
                        <?php endif; ?>
                    </h1>

                    <div class="notice-meta">
                        <span class="notice-date">
                            <?php echo kmc_get_icon('calendar'); ?>
                            <?php esc_html_e('Published:', 'kmc-metro'); ?>
                            <?php echo get_the_date(); ?>
                        </span>

                        <?php if ($expiry) : ?>
                            <span class="notice-expiry">
                                <?php echo kmc_get_icon('clock'); ?>
                                <?php esc_html_e('Valid Until:', 'kmc-metro'); ?>
                                <?php echo esc_html(date_i18n(get_option('date_format'), strtotime($expiry))); ?>
                            </span>
                        <?php endif; ?>

                        <?php
                        $terms = get_the_terms(get_the_ID(), 'kmc_notice_category');
                        if ($terms && ! is_wp_error($terms)) : ?>
                            <span class="notice-category">
                                <?php esc_html_e('Category:', 'kmc-metro'); ?>
                                <a href="<?php echo esc_url(get_term_link($terms[0])); ?>">
                                    <?php echo esc_html($terms[0]->name); ?>
                                </a>
                            </span>
                        <?php endif; ?>
                    </div>
                </header>

                <div class="notice-content-body">
                    <?php the_content(); ?>
                </div>

                <?php if ($attachment) : ?>
                    <div class="notice-attachment">
                        <h3><?php esc_html_e('Attachment', 'kmc-metro'); ?></h3>
                        <a href="<?php echo esc_url($attachment); ?>" class="btn btn-primary" target="_blank" download>
                            <?php echo kmc_get_icon('download'); ?>
                            <?php esc_html_e('Download Document', 'kmc-metro'); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Share -->
                <div class="notice-share">
                    <h3><?php esc_html_e('Share this Notice', 'kmc-metro'); ?></h3>
                    <?php $share_urls = kmc_get_share_urls(); ?>
                    <div class="share-buttons">
                        <a href="<?php echo esc_url($share_urls['facebook']); ?>" target="_blank" rel="noopener" class="share-btn share-facebook">
                            <?php echo kmc_get_icon('facebook'); ?>
                        </a>
                        <a href="<?php echo esc_url($share_urls['twitter']); ?>" target="_blank" rel="noopener" class="share-btn share-twitter">
                            <?php echo kmc_get_icon('twitter'); ?>
                        </a>
                        <a href="<?php echo esc_url($share_urls['whatsapp']); ?>" target="_blank" rel="noopener" class="share-btn share-whatsapp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

            </article>

            <!-- Navigation -->
            <nav class="post-navigation">
                <?php
                $prev_post = get_previous_post();
                $next_post = get_next_post();
                ?>
                <div class="nav-links flex justify-between">
                    <?php if ($prev_post) : ?>
                        <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="nav-previous">
                            <?php echo kmc_get_icon('arrow-left'); ?>
                            <span><?php echo esc_html(kmc_truncate_text($prev_post->post_title, 40)); ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if ($next_post) : ?>
                        <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="nav-next">
                            <span><?php echo esc_html(kmc_truncate_text($next_post->post_title, 40)); ?></span>
                            <?php echo kmc_get_icon('arrow-right'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </nav>

        <?php endwhile; ?>

    </div>
</div>

<?php
get_footer();
