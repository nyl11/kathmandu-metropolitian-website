<?php

/**
 * Template Part: Hero Slider
 *
 * @package KMC_Metro_Theme
 */

$slides = kmc_get_slides();

if (! $slides->have_posts()) {
    // Show default hero if no slides
?>
    <section class="hero-slider">
        <div class="hero-slide active">
            <img src="<?php echo esc_url(KMC_THEME_URI . '/assets/images/hero-default.jpg'); ?>" alt="<?php bloginfo('name'); ?>" class="hero-slide-image">
            <div class="hero-slide-overlay">
                <div class="container">
                    <div class="hero-slide-content">
                        <h1 class="hero-slide-title"><?php bloginfo('name'); ?></h1>
                        <p class="hero-slide-caption"><?php bloginfo('description'); ?></p>
                        <a href="<?php echo esc_url(home_url('/about')); ?>" class="btn btn-white">
                            <?php esc_html_e('Learn More', 'kmc-metro'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
    return;
}
?>

<section class="hero-slider" aria-label="<?php esc_attr_e('Featured Content', 'kmc-metro'); ?>">

    <?php
    $slide_index = 0;
    while ($slides->have_posts()) : $slides->the_post();
        $caption = get_post_meta(get_the_ID(), '_kmc_slide_caption', true);
        $link = get_post_meta(get_the_ID(), '_kmc_slide_link', true);
        $link_text = get_post_meta(get_the_ID(), '_kmc_slide_link_text', true);
        $active_class = $slide_index === 0 ? ' active' : '';
    ?>
        <div class="hero-slide<?php echo esc_attr($active_class); ?>" aria-hidden="<?php echo $slide_index === 0 ? 'false' : 'true'; ?>">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('kmc-hero', array('class' => 'hero-slide-image')); ?>
            <?php else : ?>
                <img src="<?php echo esc_url(KMC_THEME_URI . '/assets/images/hero-default.jpg'); ?>" alt="" class="hero-slide-image">
            <?php endif; ?>

            <div class="hero-slide-overlay">
                <div class="container">
                    <div class="hero-slide-content">
                        <h2 class="hero-slide-title"><?php the_title(); ?></h2>
                        <?php if ($caption) : ?>
                            <p class="hero-slide-caption"><?php echo esc_html($caption); ?></p>
                        <?php endif; ?>
                        <?php if ($link) : ?>
                            <a href="<?php echo esc_url($link); ?>" class="btn btn-white">
                                <?php echo esc_html($link_text ? $link_text : __('Learn More', 'kmc-metro')); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php
        $slide_index++;
    endwhile;
    wp_reset_postdata();
    ?>

    <!-- Navigation Arrows -->
    <button class="hero-arrow hero-arrow-prev" aria-label="<?php esc_attr_e('Previous slide', 'kmc-metro'); ?>">
        <?php echo kmc_get_icon('arrow-left'); ?>
    </button>
    <button class="hero-arrow hero-arrow-next" aria-label="<?php esc_attr_e('Next slide', 'kmc-metro'); ?>">
        <?php echo kmc_get_icon('arrow-right'); ?>
    </button>

    <!-- Navigation Dots -->
    <div class="hero-nav" role="tablist" aria-label="<?php esc_attr_e('Slide navigation', 'kmc-metro'); ?>">
        <?php for ($i = 0; $i < $slides->post_count; $i++) : ?>
            <button class="hero-nav-dot<?php echo $i === 0 ? ' active' : ''; ?>"
                role="tab"
                aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                aria-label="<?php printf(esc_attr__('Slide %d', 'kmc-metro'), $i + 1); ?>">
            </button>
        <?php endfor; ?>
    </div>

</section>