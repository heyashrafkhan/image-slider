<?php
/**
 * Image Slider API Handler
 * Handles all AJAX requests
 */

if (!defined('ABSPATH')) {
    exit;
}

class Image_Slider_API {

    private static $instance = null;

    public static function get_instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Gallery CRUD
        add_action('wp_ajax_image_slider_create_gallery', array($this, 'ajax_create_gallery'));
        add_action('wp_ajax_image_slider_delete_gallery', array($this, 'ajax_delete_gallery'));
        add_action('wp_ajax_image_slider_update_gallery', array($this, 'ajax_update_gallery'));

        // Image handling
        add_action('wp_ajax_image_slider_add_images', array($this, 'ajax_add_images'));
        add_action('wp_ajax_image_slider_delete_image', array($this, 'ajax_delete_image'));
        add_action('wp_ajax_image_slider_reorder', array($this, 'ajax_reorder'));

        // Settings
        add_action('wp_ajax_image_slider_save_settings', array($this, 'ajax_save_settings'));
    }

    /**
     * Verify nonce helper
     */
    private function verify_nonce() {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'image_slider_nonce')) {
            wp_send_json_error(array('message' => __('Security check failed', 'image-slider')));
        }
    }

    /**
     * Verify user capability
     */
    private function verify_capability() {
        if (!current_user_can('upload_files')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'image-slider')));
        }
    }

    /**
     * Create new gallery
     */
    public function ajax_create_gallery() {
        $this->verify_nonce();
        $this->verify_capability();

        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';

        $storage = Image_Slider_Storage::get_instance();
        $gallery_id = $storage->create_gallery($name);

        if ($gallery_id) {
            wp_send_json_success(array(
                'message' => __('Gallery created successfully', 'image-slider'),
                'gallery_id' => $gallery_id
            ));
        } else {
            wp_send_json_error(array('message' => __('Failed to create gallery', 'image-slider')));
        }
    }

    /**
     * Delete gallery
     */
    public function ajax_delete_gallery() {
        $this->verify_nonce();
        $this->verify_capability();

        $gallery_id = isset($_POST['gallery_id']) ? absint($_POST['gallery_id']) : 0;

        if ($gallery_id === 0) {
            wp_send_json_error(array('message' => __('Invalid gallery ID', 'image-slider')));
        }

        $storage = Image_Slider_Storage::get_instance();
        $result = $storage->delete_gallery($gallery_id);

        if ($result) {
            wp_send_json_success(array('message' => __('Gallery deleted successfully', 'image-slider')));
        } else {
            wp_send_json_error(array('message' => __('Failed to delete gallery', 'image-slider')));
        }
    }

    /**
     * Update gallery
     */
    public function ajax_update_gallery() {
        $this->verify_nonce();
        $this->verify_capability();

        $gallery_id = isset($_POST['gallery_id']) ? absint($_POST['gallery_id']) : 0;
        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';

        if ($gallery_id === 0) {
            wp_send_json_error(array('message' => __('Invalid gallery ID', 'image-slider')));
        }

        $storage = Image_Slider_Storage::get_instance();
        $result = $storage->update_gallery($gallery_id, array('name' => $name));

        if ($result) {
            wp_send_json_success(array('message' => __('Gallery updated successfully', 'image-slider')));
        } else {
            wp_send_json_error(array('message' => __('Failed to update gallery', 'image-slider')));
        }
    }

    /**
     * Add images from Media Library
     */
    public function ajax_add_images() {
        $this->verify_nonce();
        $this->verify_capability();

        $gallery_id = isset($_POST['gallery_id']) ? absint($_POST['gallery_id']) : 0;

        // Handle attachment_ids - comma-separated string
        $attachment_ids_raw = isset($_POST['attachment_ids']) ? sanitize_text_field(wp_unslash($_POST['attachment_ids'])) : '';
        $attachment_ids = array();

        if (!empty($attachment_ids_raw)) {
            $ids = explode(',', $attachment_ids_raw);
            foreach ($ids as $id) {
                $id = trim($id);
                if (is_numeric($id)) {
                    $attachment_ids[] = absint($id);
                }
            }
        }

        if ($gallery_id === 0) {
            wp_send_json_error(array('message' => __('Invalid gallery ID', 'image-slider')));
        }

        if (empty($attachment_ids)) {
            wp_send_json_error(array('message' => __('No images selected', 'image-slider')));
        }

        $storage = Image_Slider_Storage::get_instance();
        $gallery = $storage->get_gallery($gallery_id);

        if (!$gallery) {
            wp_send_json_error(array('message' => __('Gallery not found', 'image-slider')));
        }

        $added = $storage->add_images($gallery_id, $attachment_ids);

        if (!empty($added)) {
            // Get updated images data
            $updated_gallery = $storage->get_gallery($gallery_id);
            $images = $updated_gallery['images'];
            usort($images, function($a, $b) {
                return $a['order'] - $b['order'];
            });

            wp_send_json_success(array(
                'message' => __('Images added successfully', 'image-slider'),
                'added_count' => count($added),
                'images' => $images
            ));
        } else {
            wp_send_json_error(array('message' => __('Failed to add images', 'image-slider')));
        }
    }

    /**
     * Delete image from gallery
     */
    public function ajax_delete_image() {
        $this->verify_nonce();
        $this->verify_capability();

        $gallery_id = isset($_POST['gallery_id']) ? absint($_POST['gallery_id']) : 0;
        $image_id = isset($_POST['image_id']) ? absint($_POST['image_id']) : 0;

        if ($gallery_id === 0 || $image_id === 0) {
            wp_send_json_error(array('message' => __('Invalid IDs', 'image-slider')));
        }

        $storage = Image_Slider_Storage::get_instance();
        $result = $storage->remove_image($gallery_id, $image_id);

        if ($result) {
            wp_send_json_success(array('message' => __('Image removed successfully', 'image-slider')));
        } else {
            wp_send_json_error(array('message' => __('Failed to remove image', 'image-slider')));
        }
    }

    /**
     * Reorder images
     */
    public function ajax_reorder() {
        $this->verify_nonce();
        $this->verify_capability();

        $gallery_id = isset($_POST['gallery_id']) ? absint($_POST['gallery_id']) : 0;
        $ordered_ids = isset($_POST['order']) ? array_map('absint', $_POST['order']) : array();

        if ($gallery_id === 0 || empty($ordered_ids)) {
            wp_send_json_error(array('message' => __('Invalid data', 'image-slider')));
        }

        $storage = Image_Slider_Storage::get_instance();
        $result = $storage->reorder_images($gallery_id, $ordered_ids);

        if ($result) {
            wp_send_json_success(array('message' => __('Order saved', 'image-slider')));
        } else {
            wp_send_json_error(array('message' => __('Failed to save order', 'image-slider')));
        }
    }

    /**
     * Save settings
     */
    public function ajax_save_settings() {
        $this->verify_nonce();

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'image-slider')));
        }

        $settings = array();

        if (isset($_POST['timer_duration'])) {
            $settings['timer_duration'] = absint($_POST['timer_duration']);
        }

        if (isset($_POST['transition_speed'])) {
            $settings['transition_speed'] = absint($_POST['transition_speed']);
        }

        $storage = Image_Slider_Storage::get_instance();
        $storage->update_settings($settings);

        wp_send_json_success(array('message' => __('Settings saved', 'image-slider')));
    }
}
