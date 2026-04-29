<?php
/**
 * Image Slider Admin Handler
 * Handles all admin-related functionality
 */

if (!defined('ABSPATH')) {
    exit;
}

class Image_Slider_Admin {

    private static $instance = null;

    public static function get_instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('admin_init', array($this, 'handle_form_submissions'));
    }

    /**
     * Add admin menu pages
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Image Slider', 'image-slider'),
            __('Image Slider', 'image-slider'),
            'upload_files',
            'image-slider',
            array($this, 'render_main_page'),
            'dashicons-images-alt',
            30
        );

        add_submenu_page(
            'image-slider',
            __('All Galleries', 'image-slider'),
            __('All Galleries', 'image-slider'),
            'upload_files',
            'image-slider',
            array($this, 'render_main_page')
        );

        add_submenu_page(
            'image-slider',
            __('Add New Gallery', 'image-slider'),
            __('Add New', 'image-slider'),
            'upload_files',
            'image-slider-new',
            array($this, 'render_new_gallery_page')
        );

        add_submenu_page(
            'image-slider',
            __('Settings', 'image-slider'),
            __('Settings', 'image-slider'),
            'manage_options',
            'image-slider-settings',
            array($this, 'render_settings_page')
        );
    }

    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        // Only load on our plugin pages
        if (strpos($hook, 'image-slider') === false) {
            return;
        }

        // Admin CSS
        wp_enqueue_style(
            'image-slider-admin',
            IMAGE_SLIDER_PLUGIN_URL . 'css/admin.css',
            array(),
            IMAGE_SLIDER_VERSION
        );

        // Admin JS
        wp_enqueue_script(
            'image-slider-admin',
            IMAGE_SLIDER_PLUGIN_URL . 'assets/admin/admin.js',
            array(),
            IMAGE_SLIDER_VERSION,
            true
        );

        // WordPress media uploader
        wp_enqueue_media();

        // Localize script
        $storage = Image_Slider_Storage::get_instance();
        $settings = $storage->get_settings();

        wp_localize_script('image-slider-admin', 'imageSliderAdmin', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('image_slider_nonce'),
            'strings' => array(
                'confirmDelete' => __('Are you sure you want to delete this image?', 'image-slider'),
                'saving' => __('Saving...', 'image-slider'),
                'saved' => __('Saved!', 'image-slider'),
                'error' => __('Error occurred', 'image-slider'),
            )
        ));
    }

    /**
     * Handle form submissions
     */
    public function handle_form_submissions() {
        if (!isset($_POST['image_slider_settings_nonce'])) {
            return;
        }

        $nonce = isset($_POST['image_slider_settings_nonce']) ? sanitize_text_field(wp_unslash($_POST['image_slider_settings_nonce'])) : '';

        if (!wp_verify_nonce($nonce, 'image_slider_settings')) {
            wp_die(esc_html__('Security check failed', 'image-slider'));
        }

        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized', 'image-slider'));
        }

        $settings = array(
            'timer_duration' => isset($_POST['timer_duration']) ? absint($_POST['timer_duration']) : 3,
            'transition_speed' => isset($_POST['transition_speed']) ? absint($_POST['transition_speed']) : 500
        );

        $storage = Image_Slider_Storage::get_instance();
        $storage->update_settings($settings);

        add_settings_error(
            'image_slider',
            'settings_updated',
            esc_html__('Settings saved successfully', 'image-slider'),
            'updated'
        );
    }

    /**
     * Render main galleries page
     */
    public function render_main_page() {
        // Check if we're editing a gallery
        if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
            // Verify nonce for edit action
            if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'image-slider-edit-' . $_GET['id'])) {
                wp_die(esc_html__('Security check failed', 'image-slider'));
            }
            $this->render_gallery_edit_page(absint($_GET['id']));
            return;
        }

        $storage = Image_Slider_Storage::get_instance();
        $galleries = $storage->get_galleries();

        include IMAGE_SLIDER_PLUGIN_DIR . 'admin/views/galleries.php';
    }

    /**
     * Render new gallery page
     */
    public function render_new_gallery_page() {
        include IMAGE_SLIDER_PLUGIN_DIR . 'admin/views/new-gallery.php';
    }

    /**
     * Render settings page
     */
    public function render_settings_page() {
        $storage = Image_Slider_Storage::get_instance();
        $settings = $storage->get_settings();

        include IMAGE_SLIDER_PLUGIN_DIR . 'admin/views/settings.php';
    }

    /**
     * Render gallery edit page
     */
    public function render_gallery_edit_page($gallery_id) {
        $storage = Image_Slider_Storage::get_instance();
        $gallery = $storage->get_gallery($gallery_id);

        if (!$gallery) {
            wp_die(esc_html__('Gallery not found', 'image-slider'));
        }

        include IMAGE_SLIDER_PLUGIN_DIR . 'admin/views/edit-gallery.php';
    }
}
