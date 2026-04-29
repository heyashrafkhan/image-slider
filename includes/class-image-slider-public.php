<?php
/**
 * Image Slider Public Handler
 * Handles all frontend-related functionality
 */

if (!defined('ABSPATH')) {
    exit;
}

class Image_Slider_Public {

    private static $instance = null;

    public static function get_instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
    }

    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'image-slider-frontend',
            IMAGE_SLIDER_PLUGIN_URL . 'css/slider.css',
            array(),
            IMAGE_SLIDER_VERSION
        );

        wp_enqueue_script(
            'image-slider-frontend',
            IMAGE_SLIDER_PLUGIN_URL . 'assets/js/image-slider.js',
            array(),
            IMAGE_SLIDER_VERSION,
            true
        );

        $storage = Image_Slider_Storage::get_instance();
        $settings = $storage->get_settings();

        wp_localize_script('image-slider-frontend', 'imageSliderPublic', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('image_slider_nonce'),
            'settings' => $settings
        ));
    }

    /**
     * Render shortcode
     */
    public function render_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => 0
        ), $atts, 'image-gallery');

        $gallery_id = absint($atts['id']);

        if ($gallery_id === 0) {
            return '<p class="image-slider-error">' . __('Invalid gallery ID', 'image-slider') . '</p>';
        }

        $storage = Image_Slider_Storage::get_instance();
        $gallery = $storage->get_gallery($gallery_id);

        if (!$gallery || empty($gallery['images'])) {
            return '<p class="image-slider-error">' . __('No images found in this gallery', 'image-slider') . '</p>';
        }

        $settings = $storage->get_settings();

        // Sort images by order
        $images = $gallery['images'];
        usort($images, function($a, $b) {
            return $a['order'] - $b['order'];
        });

        ob_start();

        // Unique instance ID for multiple sliders on same page
        static $slider_count = 0;
        $slider_count++;
        $instance_id = 'image-slider-' . $gallery_id . '-' . $slider_count;

        ?>
        <div class="image-slider-container" id="<?php echo esc_attr($instance_id); ?>"
             data-slider-id="<?php echo esc_attr($gallery_id); ?>"
             data-timer="<?php echo esc_attr($settings['timer_duration'] * 1000); ?>"
             data-transition="<?php echo esc_attr($settings['transition_speed']); ?>">
            <div class="image-slider-wrapper">
                <?php foreach ($images as $index => $image) : ?>
                    <div class="image-slider-slide <?php echo $index === 0 ? 'active' : ''; ?>"
                         data-index="<?php echo esc_attr($index); ?>">
                        <img src="<?php echo esc_url($image['url']); ?>"
                             alt="<?php echo isset($image['filename']) ? esc_attr($image['filename']) : esc_attr(__('Slide', 'image-slider')); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="image-slider-indicators">
                <?php foreach ($images as $index => $image) : ?>
                    <span class="image-slider-indicator <?php echo $index === 0 ? 'active' : ''; ?>"
                          data-index="<?php echo esc_attr($index); ?>"></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php

        return ob_get_clean();
    }
}
