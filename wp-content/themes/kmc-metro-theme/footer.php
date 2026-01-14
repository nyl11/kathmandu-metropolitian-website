<?php

/**
 * Footer Template
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}
?>
</main><!-- #main-content -->

<footer class="site-footer" role="contentinfo">
    <div class="container">

        <!-- Footer Main Content -->
        <div class="footer-main">

            <!-- Column 1: About -->
            <div class="footer-column">
                <?php if (is_active_sidebar('footer-1')) : ?>
                    <?php dynamic_sidebar('footer-1'); ?>
                <?php else : ?>
                    <h3><?php esc_html_e('About KMC', 'kmc-metro'); ?></h3>
                    <p>
                        <?php
                        $footer_about = kmc_get_option('footer_about_text', __('Kathmandu Metropolitan City is the capital and largest municipality of Nepal. We are committed to providing efficient public services to our citizens.', 'kmc-metro'));
                        echo esc_html($footer_about);
                        ?>
                    </p>

                    <!-- Footer Social Links -->
                    <div class="footer-social">
                        <?php
                        $social_links = array(
                            'facebook'  => kmc_get_option('social_facebook', '#'),
                            'twitter'   => kmc_get_option('social_twitter', '#'),
                            'instagram' => kmc_get_option('social_instagram', '#'),
                            'youtube'   => kmc_get_option('social_youtube', '#'),
                        );

                        foreach ($social_links as $platform => $url) {
                            if ($url && $url !== '#') {
                                echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr(ucfirst($platform)) . '">';
                                echo kmc_get_icon($platform);
                                echo '</a>';
                            }
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="footer-column">
                <?php if (is_active_sidebar('footer-2')) : ?>
                    <?php dynamic_sidebar('footer-2'); ?>
                <?php else : ?>
                    <h3><?php esc_html_e('Quick Links', 'kmc-metro'); ?></h3>
                    <?php
                    if (has_nav_menu('footer')) {
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'footer-links',
                            'container'      => false,
                            'depth'          => 1,
                        ));
                    } else {
                    ?>
                        <ul class="footer-links">
                            <li><a href="#"><?php esc_html_e('About Us', 'kmc-metro'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Our Services', 'kmc-metro'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Ward Offices', 'kmc-metro'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Notices & Announcements', 'kmc-metro'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Procurement', 'kmc-metro'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Downloads', 'kmc-metro'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Contact Us', 'kmc-metro'); ?></a></li>
                        </ul>
                    <?php
                    }
                    ?>
                <?php endif; ?>
            </div>

            <!-- Column 3: Contact Info -->
            <div class="footer-column">
                <?php if (is_active_sidebar('footer-3')) : ?>
                    <?php dynamic_sidebar('footer-3'); ?>
                <?php else : ?>
                    <h3><?php esc_html_e('Contact Us', 'kmc-metro'); ?></h3>
                    <ul class="footer-contact">
                        <li>
                            <?php echo kmc_get_icon('location'); ?>
                            <span>
                                <?php
                                $address = kmc_get_option('contact_address', __('Bagmati Province, Kathmandu, Nepal', 'kmc-metro'));
                                echo esc_html($address);
                                ?>
                            </span>
                        </li>
                        <li>
                            <?php echo kmc_get_icon('phone'); ?>
                            <span>
                                <?php
                                $phone = kmc_get_option('contact_phone', '+977-1-4268287');
                                ?>
                                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
                                    <?php echo esc_html($phone); ?>
                                </a>
                            </span>
                        </li>
                        <li>
                            <?php echo kmc_get_icon('email'); ?>
                            <span>
                                <?php
                                $email = kmc_get_option('contact_email', 'info@kathmandu.gov.np');
                                ?>
                                <a href="mailto:<?php echo esc_attr($email); ?>">
                                    <?php echo esc_html($email); ?>
                                </a>
                            </span>
                        </li>
                    </ul>

                    <!-- Google Map -->
                    <?php
                    $map_embed = kmc_get_option('footer_map_embed');
                    if ($map_embed) :
                    ?>
                        <div class="footer-map">
                            <?php echo $map_embed; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>
                <?php
                $copyright = kmc_get_option('footer_copyright', '');
                if ($copyright) {
                    echo wp_kses_post($copyright);
                } else {
                    printf(
                        /* translators: %1$s: current year, %2$s: site name */
                        esc_html__('© %1$s %2$s. All Rights Reserved.', 'kmc-metro'),
                        date('Y'),
                        get_bloginfo('name')
                    );
                }
                ?>
            </p>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>

</body>

</html>