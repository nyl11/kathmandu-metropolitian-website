<?php

/**
 * Page Template: Ward Offices
 * Template Name: Wards Page
 *
 * @package KMC_Metro_Theme
 */

get_header();

$wards = new WP_Query(array(
    'post_type'      => 'kmc_ward',
    'posts_per_page' => 32,
    'orderby'        => 'meta_value_num',
    'meta_key'       => '_kmc_ward_number',
    'order'          => 'ASC',
));
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-4xl); margin-bottom: var(--spacing-md);">
            <?php esc_html_e('Ward Offices', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px;">
            <?php esc_html_e('Kathmandu Metropolitan City comprises 32 ward offices serving local communities.', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- Search -->
<section style="background: var(--bg-light-gray); padding: var(--spacing-lg) 0;">
    <div class="container">
        <div class="search-box" style="max-width: 500px; margin: 0 auto;">
            <input type="text" id="ward-search" placeholder="<?php esc_attr_e('Search by ward number or name...', 'kmc-metro'); ?>" style="width: 100%; padding: var(--spacing-md); border: 1px solid #ddd; border-radius: var(--radius-lg); font-size: var(--font-size-base);">
        </div>
    </div>
</section>

<!-- Wards Grid -->
<section class="section">
    <div class="container">

        <?php if ($wards->have_posts()) : ?>
            <div class="wards-grid" id="wards-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--spacing-lg);">
                <?php while ($wards->have_posts()) : $wards->the_post();
                    $ward_number = get_post_meta(get_the_ID(), '_kmc_ward_number', true);
                    $phone = get_post_meta(get_the_ID(), '_kmc_ward_phone', true);
                    $email = get_post_meta(get_the_ID(), '_kmc_ward_email', true);
                    $chairperson = get_post_meta(get_the_ID(), '_kmc_ward_chairperson', true);
                ?>
                    <div class="ward-card" data-ward="<?php echo esc_attr($ward_number); ?>" style="background: var(--bg-white); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md);">
                        <div class="ward-header" style="background: var(--primary-medium-blue); color: var(--text-white); padding: var(--spacing-lg); text-align: center;">
                            <div class="ward-number" style="font-size: var(--font-size-3xl); font-weight: var(--font-weight-bold);">
                                <?php echo esc_html($ward_number); ?>
                            </div>
                            <div style="font-size: var(--font-size-sm); opacity: 0.8;"><?php esc_html_e('Ward No.', 'kmc-metro'); ?></div>
                        </div>
                        <div class="ward-body" style="padding: var(--spacing-lg);">
                            <h4 style="margin: 0 0 var(--spacing-sm); font-size: var(--font-size-base);"><?php the_title(); ?></h4>
                            <?php if ($chairperson) : ?>
                                <p style="margin: 0 0 var(--spacing-sm); font-size: var(--font-size-sm); color: var(--text-secondary);">
                                    <i class="fas fa-user" style="width: 16px;"></i> <?php echo esc_html($chairperson); ?>
                                </p>
                            <?php endif; ?>
                            <?php if ($phone) : ?>
                                <p style="margin: 0 0 var(--spacing-xs); font-size: var(--font-size-sm);">
                                    <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" style="color: var(--text-secondary);">
                                        <i class="fas fa-phone" style="width: 16px; color: var(--primary-medium-blue);"></i> <?php echo esc_html($phone); ?>
                                    </a>
                                </p>
                            <?php endif; ?>
                            <?php if ($email) : ?>
                                <p style="margin: 0; font-size: var(--font-size-sm);">
                                    <a href="mailto:<?php echo esc_attr($email); ?>" style="color: var(--text-secondary);">
                                        <i class="fas fa-envelope" style="width: 16px; color: var(--primary-medium-blue);"></i> <?php echo esc_html($email); ?>
                                    </a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile;
                wp_reset_postdata(); ?>
            </div>
        <?php else : ?>
            <!-- Fallback: Show 32 ward placeholders -->
            <div class="wards-grid" id="wards-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--spacing-lg);">
                <?php for ($i = 1; $i <= 32; $i++) : ?>
                    <div class="ward-card" data-ward="<?php echo esc_attr($i); ?>" style="background: var(--bg-white); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md);">
                        <div class="ward-header" style="background: var(--primary-medium-blue); color: var(--text-white); padding: var(--spacing-lg); text-align: center;">
                            <div class="ward-number" style="font-size: var(--font-size-3xl); font-weight: var(--font-weight-bold);">
                                <?php echo esc_html($i); ?>
                            </div>
                            <div style="font-size: var(--font-size-sm); opacity: 0.8;"><?php esc_html_e('Ward No.', 'kmc-metro'); ?></div>
                        </div>
                        <div class="ward-body" style="padding: var(--spacing-lg);">
                            <h4 style="margin: 0 0 var(--spacing-sm); font-size: var(--font-size-base);"><?php printf(esc_html__('Ward Office %d', 'kmc-metro'), $i); ?></h4>
                            <p style="margin: 0 0 var(--spacing-xs); font-size: var(--font-size-sm);">
                                <a href="tel:+977-1-426<?php echo str_pad($i, 4, '0', STR_PAD_LEFT); ?>" style="color: var(--text-secondary);">
                                    <i class="fas fa-phone" style="width: 16px; color: var(--primary-medium-blue);"></i> +977-1-426<?php echo str_pad($i, 4, '0', STR_PAD_LEFT); ?>
                                </a>
                            </p>
                            <p style="margin: 0; font-size: var(--font-size-sm);">
                                <a href="mailto:ward<?php echo $i; ?>@kathmandu.gov.np" style="color: var(--text-secondary);">
                                    <i class="fas fa-envelope" style="width: 16px; color: var(--primary-medium-blue);"></i> ward<?php echo $i; ?>@kathmandu.gov.np
                                </a>
                            </p>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- Map Section -->
<section class="section" style="background: var(--bg-light-gray);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Find Ward Offices', 'kmc-metro'); ?></h2>
        </div>
        <div class="map-container" style="background: var(--bg-white); border-radius: var(--radius-lg); overflow: hidden; height: 400px; display: flex; align-items: center; justify-content: center;">
            <?php
            $map_embed = kmc_get_option('footer_map_embed');
            if ($map_embed) :
                echo $map_embed;
            else :
            ?>
                <div style="text-align: center; color: var(--text-muted);">
                    <i class="fas fa-map-marked-alt" style="font-size: 64px; margin-bottom: var(--spacing-md);"></i>
                    <p><?php esc_html_e('Interactive map coming soon', 'kmc-metro'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
    document.getElementById('ward-search').addEventListener('input', function(e) {
        var query = e.target.value.toLowerCase();
        var cards = document.querySelectorAll('.ward-card');
        cards.forEach(function(card) {
            var wardNum = card.getAttribute('data-ward');
            var text = card.textContent.toLowerCase();
            if (wardNum.includes(query) || text.includes(query)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>

<style>
    @media (max-width: 1023px) {
        .wards-grid {
            grid-template-columns: repeat(3, 1fr) !important;
        }
    }

    @media (max-width: 767px) {
        .wards-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }

    @media (max-width: 480px) {
        .wards-grid {
            grid-template-columns: 1fr !important;
        }
    }

    .ward-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
    }
</style>

<?php
get_footer();
