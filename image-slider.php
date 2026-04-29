<?php
/**
 * Plugin Name: Image Slider
 * Description: A lightweight image slider plugin with background image rotation, admin management, and shortcode display.
 * Version: 1.0.0
 * Author: Ashraf Khan
 * Author URI: https://ashrafkhan.me
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: image-slider
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('IMAGE_SLIDER_VERSION', '1.0.0');
define('IMAGE_SLIDER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('IMAGE_SLIDER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('IMAGE_SLIDER_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main plugin class
 */
final class Image_Slider {

    private static $instance = null;

    public static function get_instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies() {
        require_once IMAGE_SLIDER_PLUGIN_DIR . 'includes/class-image-slider-storage.php';
        require_once IMAGE_SLIDER_PLUGIN_DIR . 'includes/class-image-slider-admin.php';
        require_once IMAGE_SLIDER_PLUGIN_DIR . 'includes/class-image-slider-public.php';
        require_once IMAGE_SLIDER_PLUGIN_DIR . 'includes/class-image-slider-api.php';
    }

    private function init_hooks() {
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        add_action('init', array($this, 'register_shortcodes'));

        // Initialize components
        Image_Slider_Storage::get_instance();
        Image_Slider_Admin::get_instance();
        Image_Slider_Public::get_instance();
        Image_Slider_API::get_instance();
    }

    public function load_textdomain() {
        load_plugin_textdomain(
            'image-slider',
            false,
            dirname(IMAGE_SLIDER_PLUGIN_BASENAME) . '/languages'
        );
    }

    public function register_shortcodes() {
        add_shortcode('image-gallery', array(Image_Slider_Public::get_instance(), 'render_shortcode'));
    }

    public static function activate() {
        // Initialize default settings
        $defaults = array(
            'timer_duration' => 3,
            'transition_speed' => 500
        );

        if (!get_option('image_slider_settings')) {
            add_option('image_slider_settings', $defaults);
        }

        // Flush rewrite rules
        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }
}

// Register activation/deactivation
register_activation_hook(__FILE__, array('Image_Slider', 'activate'));
register_deactivation_hook(__FILE__, array('Image_Slider', 'deactivate'));

// Initialize plugin
function image_slider_init() {
    return Image_Slider::get_instance();
}

// Start the plugin
add_action('plugins_loaded', 'image_slider_init', 0);
