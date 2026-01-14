<?php

/**
 * Page Template: Officials
 * Template Name: Officials Page
 *
 * @package KMC_Metro_Theme
 */

get_header();

$officials = kmc_get_officials();
?>

<?php kmc_breadcrumbs(); ?>

<!-- Page Header -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-dark-blue), var(--primary-medium-blue)); color: var(--text-white); padding: var(--spacing-3xl) 0;">
    <div class="container">
        <h1 style="color: var(--text-white); font-size: var(--font-size-4xl); margin-bottom: var(--spacing-md);">
            <?php esc_html_e('Elected Officials & Administration', 'kmc-metro'); ?>
        </h1>
        <p style="font-size: var(--font-size-lg); opacity: 0.9; max-width: 600px;">
            <?php esc_html_e('Meet the leadership team of Kathmandu Metropolitan City.', 'kmc-metro'); ?>
        </p>
    </div>
</section>

<!-- Executive Leadership -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Executive Leadership', 'kmc-metro'); ?></h2>
        </div>

        <?php if ($officials->have_posts()) : ?>
            <div class="officials-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--spacing-xl);">
                <?php while ($officials->have_posts()) : $officials->the_post();
                    $position = get_post_meta(get_the_ID(), '_kmc_official_position', true);
                    $email = get_post_meta(get_the_ID(), '_kmc_official_email', true);
                    $phone = get_post_meta(get_the_ID(), '_kmc_official_phone', true);
                ?>
                    <div class="official-card" style="background: var(--bg-white); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg); text-align: center;">
                        <div class="official-photo" style="position: relative; padding-top: 100%; background: var(--bg-light-gray);">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('kmc-official', array('style' => 'position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;')); ?>
                            <?php else : ?>
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-user" style="font-size: 80px; color: var(--text-muted);"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="official-info" style="padding: var(--spacing-xl);">
                            <h3 style="margin-bottom: var(--spacing-xs); font-size: var(--font-size-xl);"><?php the_title(); ?></h3>
                            <p style="color: var(--primary-medium-blue); font-weight: var(--font-weight-semibold); margin-bottom: var(--spacing-md);">
                                <?php echo esc_html($position); ?>
                            </p>
                            <div class="contact-info" style="font-size: var(--font-size-sm); color: var(--text-secondary);">
                                <?php if ($email) : ?>
                                    <div style="margin-bottom: var(--spacing-xs);">
                                        <i class="fas fa-envelope" style="width: 20px; color: var(--primary-medium-blue);"></i>
                                        <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                                    </div>
                                <?php endif; ?>
                                <?php if ($phone) : ?>
                                    <div>
                                        <i class="fas fa-phone" style="width: 20px; color: var(--primary-medium-blue);"></i>
                                        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile;
                wp_reset_postdata(); ?>
            </div>
        <?php else : ?>
            <!-- Fallback sample officials -->
            <div class="officials-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: var(--spacing-xl);">
                <?php
                $sample_officials = array(
                    array('name' => 'बालेन शाह', 'position' => 'महानगरप्रमुख (Mayor)', 'email' => 'mayor@kathmandu.gov.np'),
                    array('name' => 'सुनिता डंगोल', 'position' => 'उपमहानगरप्रमुख (Deputy Mayor)', 'email' => 'deputymayor@kathmandu.gov.np'),
                    array('name' => 'देवेन्द्र दाहाल', 'position' => 'प्रमुख प्रशासकीय अधिकृत (CAO)', 'email' => 'cao@kathmandu.gov.np'),
                );
                foreach ($sample_officials as $official) :
                ?>
                    <div class="official-card" style="background: var(--bg-white); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg); text-align: center;">
                        <div class="official-photo" style="position: relative; padding-top: 100%; background: var(--bg-light-gray);">
                            <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user" style="font-size: 80px; color: var(--text-muted);"></i>
                            </div>
                        </div>
                        <div class="official-info" style="padding: var(--spacing-xl);">
                            <h3 style="margin-bottom: var(--spacing-xs); font-size: var(--font-size-xl);"><?php echo esc_html($official['name']); ?></h3>
                            <p style="color: var(--primary-medium-blue); font-weight: var(--font-weight-semibold); margin-bottom: var(--spacing-md);">
                                <?php echo esc_html($official['position']); ?>
                            </p>
                            <div class="contact-info" style="font-size: var(--font-size-sm); color: var(--text-secondary);">
                                <div>
                                    <i class="fas fa-envelope" style="width: 20px; color: var(--primary-medium-blue);"></i>
                                    <a href="mailto:<?php echo esc_attr($official['email']); ?>"><?php echo esc_html($official['email']); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Ward Chairpersons -->
<section class="section" style="background: var(--bg-light-gray);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Ward Chairpersons', 'kmc-metro'); ?></h2>
        </div>

        <div class="ward-officials-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--spacing-md);">
            <?php for ($i = 1; $i <= 32; $i++) : ?>
                <div class="ward-official-card" style="background: var(--bg-white); border: 1px solid #e5e7eb; border-radius: var(--radius-lg); padding: var(--spacing-md); display: flex; align-items: center; gap: var(--spacing-md);">
                    <div style="width: 50px; height: 50px; background: var(--primary-medium-blue); color: var(--text-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: var(--font-weight-bold);">
                        <?php echo esc_html($i); ?>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: var(--font-size-sm);"><?php printf(esc_html__('Ward %d', 'kmc-metro'), $i); ?></h4>
                        <p style="margin: 0; font-size: var(--font-size-xs); color: var(--text-muted);"><?php esc_html_e('Chairperson', 'kmc-metro'); ?></p>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<style>
    @media (max-width: 1023px) {
        .officials-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }

        .ward-officials-grid {
            grid-template-columns: repeat(3, 1fr) !important;
        }
    }

    @media (max-width: 767px) {
        .officials-grid {
            grid-template-columns: 1fr !important;
        }

        .ward-officials-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }

    .official-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-xl);
        transition: all 0.3s ease;
    }

    .ward-official-card:hover {
        background: var(--bg-light-gray);
    }
</style>

<?php
get_footer();
