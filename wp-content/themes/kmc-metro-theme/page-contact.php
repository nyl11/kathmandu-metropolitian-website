<?php

/**
 * Page Template: Contact
 * Template Name: Contact Page
 *
 * @package KMC_Metro_Theme
 */

get_header();
?>

<?php kmc_breadcrumbs(); ?>

<div class="section">
    <div class="container">

        <div class="section-header">
            <h1 class="section-title"><?php the_title(); ?></h1>
        </div>

        <div class="grid grid-2" style="gap: var(--spacing-2xl);">

            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <h2><?php esc_html_e('Send us a Message', 'kmc-metro'); ?></h2>

                <form class="kmc-contact-form" id="kmc-contact-form" method="post">
                    <?php wp_nonce_field('kmc_contact_form', 'kmc_contact_nonce'); ?>

                    <div class="form-group">
                        <label for="kmc_name" class="form-label">
                            <?php esc_html_e('Full Name', 'kmc-metro'); ?> <span class="required">*</span>
                        </label>
                        <input type="text" id="kmc_name" name="kmc_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="kmc_email" class="form-label">
                            <?php esc_html_e('Email Address', 'kmc-metro'); ?> <span class="required">*</span>
                        </label>
                        <input type="email" id="kmc_email" name="kmc_email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="kmc_phone" class="form-label">
                            <?php esc_html_e('Phone Number', 'kmc-metro'); ?>
                        </label>
                        <input type="tel" id="kmc_phone" name="kmc_phone" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="kmc_subject" class="form-label">
                            <?php esc_html_e('Subject', 'kmc-metro'); ?> <span class="required">*</span>
                        </label>
                        <input type="text" id="kmc_subject" name="kmc_subject" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="kmc_message" class="form-label">
                            <?php esc_html_e('Message', 'kmc-metro'); ?> <span class="required">*</span>
                        </label>
                        <textarea id="kmc_message" name="kmc_message" class="form-control" rows="5" required></textarea>
                    </div>

                    <!-- Honeypot -->
                    <?php kmc_honeypot_field(); ?>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <?php esc_html_e('Send Message', 'kmc-metro'); ?>
                        </button>
                    </div>

                    <div class="form-message" id="kmc-form-message"></div>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info-wrapper">
                <h2><?php esc_html_e('Contact Information', 'kmc-metro'); ?></h2>

                <div class="contact-info-items">
                    <?php
                    $address = kmc_get_option('contact_address');
                    if ($address) :
                    ?>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <?php echo kmc_get_icon('location'); ?>
                            </div>
                            <div class="contact-details">
                                <h3><?php esc_html_e('Address', 'kmc-metro'); ?></h3>
                                <p><?php echo esc_html($address); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    $phone = kmc_get_option('contact_phone');
                    if ($phone) :
                    ?>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <?php echo kmc_get_icon('phone'); ?>
                            </div>
                            <div class="contact-details">
                                <h3><?php esc_html_e('Phone', 'kmc-metro'); ?></h3>
                                <p><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    $email = kmc_get_option('contact_email');
                    if ($email) :
                    ?>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <?php echo kmc_get_icon('email'); ?>
                            </div>
                            <div class="contact-details">
                                <h3><?php esc_html_e('Email', 'kmc-metro'); ?></h3>
                                <p><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Map -->
                <?php
                $map_embed = kmc_get_option('footer_map_embed');
                if ($map_embed) :
                ?>
                    <div class="contact-map" style="margin-top: var(--spacing-xl);">
                        <h3><?php esc_html_e('Location', 'kmc-metro'); ?></h3>
                        <div class="map-container" style="border-radius: var(--radius-lg); overflow: hidden;">
                            <?php echo $map_embed; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <?php
        // Page content
        while (have_posts()) : the_post();
            if (get_the_content()) :
        ?>
                <div class="page-content" style="margin-top: var(--spacing-2xl);">
                    <?php the_content(); ?>
                </div>
        <?php
            endif;
        endwhile;
        ?>

    </div>
</div>

<style>
    .contact-info-item {
        display: flex;
        gap: var(--spacing-md);
        margin-bottom: var(--spacing-lg);
        padding: var(--spacing-lg);
        background: var(--bg-light-gray);
        border-radius: var(--radius-lg);
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: var(--primary-medium-blue);
        color: var(--text-white);
        border-radius: var(--radius-full);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .contact-details h3 {
        margin: 0 0 var(--spacing-xs);
        font-size: var(--font-size-base);
    }

    .contact-details p {
        margin: 0;
        color: var(--text-secondary);
    }
</style>

<?php
get_footer();
