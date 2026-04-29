<?php
/**
 * Image Slider Storage Handler
 * Handles all data operations for galleries and settings
 */

if (!defined('ABSPATH')) {
    exit;
}

class Image_Slider_Storage {

    private static $instance = null;
    private $option_key = 'image_slider_galleries';
    private $settings_key = 'image_slider_settings';

    public static function get_instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Constructor
    }

    /**
     * Get all galleries
     */
    public function get_galleries() {
        $data = get_option($this->option_key, array());
        return is_array($data) ? $data : array();
    }

    /**
     * Get single gallery by ID
     */
    public function get_gallery($id) {
        $galleries = $this->get_galleries();
        return isset($galleries[$id]) ? $galleries[$id] : null;
    }

    /**
     * Create new gallery
     */
    public function create_gallery($name = '') {
        $galleries = $this->get_galleries();

        $new_id = empty($galleries) ? 1 : max(array_keys($galleries)) + 1;
        /* translators: %d: Gallery number */
        $name = empty($name) ? sprintf(__('Gallery %d', 'image-slider'), $new_id) : sanitize_text_field($name);

        $galleries[$new_id] = array(
            'id' => $new_id,
            'name' => $name,
            'images' => array(),
            'created' => current_time('mysql'),
            'modified' => current_time('mysql')
        );

        $this->save_galleries($galleries);
        return $new_id;
    }

    /**
     * Update gallery
     */
    public function update_gallery($id, $data) {
        $galleries = $this->get_galleries();

        if (!isset($galleries[$id])) {
            return false;
        }

        $galleries[$id] = array_merge($galleries[$id], $data);
        $galleries[$id]['modified'] = current_time('mysql');

        $this->save_galleries($galleries);
        return true;
    }

    /**
     * Delete gallery
     */
    public function delete_gallery($id) {
        $galleries = $this->get_galleries();

        if (!isset($galleries[$id])) {
            return false;
        }

        unset($galleries[$id]);
        $this->save_galleries($galleries);
        return true;
    }

    /**
     * Add image to gallery from Media Library
     */
    public function add_image($gallery_id, $attachment_id) {
        $galleries = $this->get_galleries();

        if (!isset($galleries[$gallery_id])) {
            return false;
        }

        // Verify attachment exists
        $attachment = get_post($attachment_id);
        if (!$attachment || $attachment->post_type !== 'attachment') {
            return false;
        }

        $image_id = count($galleries[$gallery_id]['images']) + 1;

        $galleries[$gallery_id]['images'][] = array(
            'id' => $image_id,
            'attachment_id' => absint($attachment_id),
            'url' => wp_get_attachment_image_url($attachment_id, 'large'),
            'thumbnail' => wp_get_attachment_image_url($attachment_id, 'thumbnail'),
            'filename' => get_the_title($attachment_id),
            'order' => $image_id
        );

        $galleries[$gallery_id]['modified'] = current_time('mysql');
        $this->save_galleries($galleries);

        return $image_id;
    }

    /**
     * Add multiple images from Media Library
     */
    public function add_images($gallery_id, $attachment_ids) {
        $galleries = $this->get_galleries();

        if (!isset($galleries[$gallery_id])) {
            return false;
        }

        $added = array();
        $start_order = count($galleries[$gallery_id]['images']) + 1;

        foreach ($attachment_ids as $index => $attachment_id) {
            $attachment_id = absint($attachment_id);

            // Verify attachment exists
            $attachment = get_post($attachment_id);
            if (!$attachment || $attachment->post_type !== 'attachment') {
                continue;
            }

            $image_id = $start_order + $index;

            $galleries[$gallery_id]['images'][] = array(
                'id' => $image_id,
                'attachment_id' => $attachment_id,
                'url' => wp_get_attachment_image_url($attachment_id, 'large'),
                'thumbnail' => wp_get_attachment_image_url($attachment_id, 'thumbnail'),
                'filename' => get_the_title($attachment_id),
                'order' => $image_id
            );

            $added[] = $image_id;
        }

        $galleries[$gallery_id]['modified'] = current_time('mysql');
        $this->save_galleries($galleries);

        return $added;
    }

    /**
     * Remove image from gallery
     */
    public function remove_image($gallery_id, $image_id) {
        $galleries = $this->get_galleries();

        if (!isset($galleries[$gallery_id])) {
            return false;
        }

        $images = &$galleries[$gallery_id]['images'];

        foreach ($images as $key => $image) {
            if ($image['id'] == $image_id) {
                unset($images[$key]);
                break;
            }
        }

        // Reindex and reorder
        $images = array_values($images);
        foreach ($images as $key => &$image) {
            $image['order'] = $key + 1;
        }

        $galleries[$gallery_id]['modified'] = current_time('mysql');
        $this->save_galleries($galleries);

        return true;
    }

    /**
     * Reorder images in gallery
     */
    public function reorder_images($gallery_id, $ordered_ids) {
        $galleries = $this->get_galleries();

        if (!isset($galleries[$gallery_id])) {
            return false;
        }

        $new_images = array();
        $existing_images = $galleries[$gallery_id]['images'];

        foreach ($ordered_ids as $order => $image_id) {
            foreach ($existing_images as $image) {
                if ($image['id'] == $image_id) {
                    $image['order'] = $order + 1;
                    $new_images[] = $image;
                    break;
                }
            }
        }

        $galleries[$gallery_id]['images'] = $new_images;
        $galleries[$gallery_id]['modified'] = current_time('mysql');
        $this->save_galleries($galleries);

        return true;
    }

    /**
     * Get settings
     */
    public function get_settings() {
        $defaults = array(
            'timer_duration' => 3,
            'transition_speed' => 500
        );

        $settings = get_option($this->settings_key, array());
        return wp_parse_args($settings, $defaults);
    }

    /**
     * Update settings
     */
    public function update_settings($settings) {
        $current = $this->get_settings();
        $updated = wp_parse_args($settings, $current);
        return update_option($this->settings_key, $updated);
    }

    /**
     * Save galleries to option
     */
    private function save_galleries($galleries) {
        update_option($this->option_key, $galleries);
    }
}
