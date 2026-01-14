<?php

/**
 * Custom Widgets
 *
 * @package KMC_Metro_Theme
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Register Custom Widgets
 */
function kmc_register_widgets()
{
    register_widget('KMC_Recent_Notices_Widget');
    register_widget('KMC_Contact_Info_Widget');
    register_widget('KMC_Social_Media_Widget');
    register_widget('KMC_Quick_Links_Widget');
}
add_action('widgets_init', 'kmc_register_widgets');

/**
 * Recent Notices Widget
 */
class KMC_Recent_Notices_Widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            'kmc_recent_notices',
            __('KMC Recent Notices', 'kmc-metro'),
            array('description' => __('Display recent notices', 'kmc-metro'))
        );
    }

    public function widget($args, $instance)
    {
        $title = ! empty($instance['title']) ? $instance['title'] : __('Recent Notices', 'kmc-metro');
        $count = ! empty($instance['count']) ? absint($instance['count']) : 5;

        $notices = new WP_Query(array(
            'post_type'      => 'kmc_notice',
            'posts_per_page' => $count,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ));

        echo $args['before_widget'];
        echo $args['before_title'] . esc_html($title) . $args['after_title'];

        if ($notices->have_posts()) :
            echo '<ul class="notice-list-widget">';
            while ($notices->have_posts()) : $notices->the_post();
                $priority = get_post_meta(get_the_ID(), '_kmc_notice_priority', true);
?>
                <li class="notice-item-widget">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                        <?php if ($priority === 'urgent') : ?>
                            <span class="notice-priority urgent"><?php esc_html_e('Urgent', 'kmc-metro'); ?></span>
                        <?php endif; ?>
                    </a>
                    <span class="notice-date"><?php echo get_the_date(); ?></span>
                </li>
        <?php
            endwhile;
            echo '</ul>';
            wp_reset_postdata();
        else :
            echo '<p>' . esc_html__('No notices found.', 'kmc-metro') . '</p>';
        endif;

        echo $args['after_widget'];
    }

    public function form($instance)
    {
        $title = ! empty($instance['title']) ? $instance['title'] : __('Recent Notices', 'kmc-metro');
        $count = ! empty($instance['count']) ? absint($instance['count']) : 5;
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'kmc-metro'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('count')); ?>"><?php esc_html_e('Number of notices:', 'kmc-metro'); ?></label>
            <input class="tiny-text" id="<?php echo esc_attr($this->get_field_id('count')); ?>" name="<?php echo esc_attr($this->get_field_name('count')); ?>" type="number" value="<?php echo esc_attr($count); ?>" min="1" max="20">
        </p>
    <?php
    }

    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = sanitize_text_field($new_instance['title']);
        $instance['count'] = absint($new_instance['count']);
        return $instance;
    }
}

/**
 * Contact Info Widget
 */
class KMC_Contact_Info_Widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            'kmc_contact_info',
            __('KMC Contact Info', 'kmc-metro'),
            array('description' => __('Display contact information', 'kmc-metro'))
        );
    }

    public function widget($args, $instance)
    {
        $title = ! empty($instance['title']) ? $instance['title'] : __('Contact Us', 'kmc-metro');

        echo $args['before_widget'];
        echo $args['before_title'] . esc_html($title) . $args['after_title'];

        $phone = kmc_get_option('contact_phone');
        $email = kmc_get_option('contact_email');
        $address = kmc_get_option('contact_address');

        echo '<ul class="contact-info-widget">';

        if ($address) {
            echo '<li>' . kmc_get_icon('location') . ' <span>' . esc_html($address) . '</span></li>';
        }

        if ($phone) {
            echo '<li>' . kmc_get_icon('phone') . ' <a href="tel:' . esc_attr(preg_replace('/[^0-9+]/', '', $phone)) . '">' . esc_html($phone) . '</a></li>';
        }

        if ($email) {
            echo '<li>' . kmc_get_icon('email') . ' <a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></li>';
        }

        echo '</ul>';

        echo $args['after_widget'];
    }

    public function form($instance)
    {
        $title = ! empty($instance['title']) ? $instance['title'] : __('Contact Us', 'kmc-metro');
    ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'kmc-metro'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p class="description"><?php esc_html_e('Contact info is pulled from Theme Options.', 'kmc-metro'); ?></p>
    <?php
    }

    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = sanitize_text_field($new_instance['title']);
        return $instance;
    }
}

/**
 * Social Media Widget
 */
class KMC_Social_Media_Widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            'kmc_social_media',
            __('KMC Social Media', 'kmc-metro'),
            array('description' => __('Display social media links', 'kmc-metro'))
        );
    }

    public function widget($args, $instance)
    {
        $title = ! empty($instance['title']) ? $instance['title'] : __('Follow Us', 'kmc-metro');

        echo $args['before_widget'];
        echo $args['before_title'] . esc_html($title) . $args['after_title'];

        $socials = array(
            'facebook'  => kmc_get_option('social_facebook'),
            'twitter'   => kmc_get_option('social_twitter'),
            'instagram' => kmc_get_option('social_instagram'),
            'youtube'   => kmc_get_option('social_youtube'),
        );

        echo '<div class="social-widget">';
        foreach ($socials as $platform => $url) {
            if ($url) {
                echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener" aria-label="' . esc_attr(ucfirst($platform)) . '">';
                echo kmc_get_icon($platform);
                echo '</a>';
            }
        }
        echo '</div>';

        echo $args['after_widget'];
    }

    public function form($instance)
    {
        $title = ! empty($instance['title']) ? $instance['title'] : __('Follow Us', 'kmc-metro');
    ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'kmc-metro'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
    <?php
    }

    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = sanitize_text_field($new_instance['title']);
        return $instance;
    }
}

/**
 * Quick Links Widget
 */
class KMC_Quick_Links_Widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            'kmc_quick_links',
            __('KMC Quick Links', 'kmc-metro'),
            array('description' => __('Display custom links', 'kmc-metro'))
        );
    }

    public function widget($args, $instance)
    {
        $title = ! empty($instance['title']) ? $instance['title'] : __('Quick Links', 'kmc-metro');
        $links = ! empty($instance['links']) ? $instance['links'] : '';

        echo $args['before_widget'];
        echo $args['before_title'] . esc_html($title) . $args['after_title'];

        if ($links) {
            $links_array = explode("\n", $links);
            echo '<ul class="quick-links-widget">';
            foreach ($links_array as $link) {
                $parts = explode('|', trim($link));
                if (count($parts) >= 2) {
                    echo '<li><a href="' . esc_url(trim($parts[1])) . '">' . esc_html(trim($parts[0])) . '</a></li>';
                }
            }
            echo '</ul>';
        }

        echo $args['after_widget'];
    }

    public function form($instance)
    {
        $title = ! empty($instance['title']) ? $instance['title'] : __('Quick Links', 'kmc-metro');
        $links = ! empty($instance['links']) ? $instance['links'] : '';
    ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'kmc-metro'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('links')); ?>"><?php esc_html_e('Links (one per line, format: Title|URL):', 'kmc-metro'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('links')); ?>" name="<?php echo esc_attr($this->get_field_name('links')); ?>" rows="6"><?php echo esc_textarea($links); ?></textarea>
        </p>
<?php
    }

    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = sanitize_text_field($new_instance['title']);
        $instance['links'] = sanitize_textarea_field($new_instance['links']);
        return $instance;
    }
}
