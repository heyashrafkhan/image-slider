<?php
/**
 * Admin View: Settings
 */
if (!defined('ABSPATH')) {
    exit;
}

settings_errors('image_slider');
?>
<div class="wrap image-slider-admin-wrap">
    <h1><?php esc_html_e('Image Slider Settings', 'image-slider'); ?></h1>

    <form method="post" action="options.php" id="image-slider-settings-form">
        <?php settings_fields('image_slider_settings_group'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="timer_duration"><?php esc_html_e('Default Slide Duration', 'image-slider'); ?></label>
                </th>
                <td>
                    <input type="number" id="timer_duration" name="timer_duration"
                           value="<?php echo esc_attr($settings['timer_duration']); ?>"
                           min="1" max="60" class="small-text">
                    <p class="description"><?php esc_html_e('How long each image displays before transitioning (in seconds)', 'image-slider'); ?></p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="transition_speed"><?php esc_html_e('Transition Speed', 'image-slider'); ?></label>
                </th>
                <td>
                    <input type="number" id="transition_speed" name="transition_speed"
                           value="<?php echo esc_attr($settings['transition_speed']); ?>"
                           min="0" max="2000" step="50" class="small-text">
                    <span>ms</span>
                    <p class="description"><?php esc_html_e('Speed of the crossfade transition effect', 'image-slider'); ?></p>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" class="button button-primary" value="<?php esc_attr_e('Save Settings', 'image-slider'); ?>">
        </p>
    </form>

    <hr>

    <h2><?php esc_html_e('How to Use', 'image-slider'); ?></h2>
    <p><?php esc_html_e('1. Go to Image Slider > Add New to create a gallery', 'image-slider'); ?></p>
    <p><?php esc_html_e('2. Click "Add Images from Media Library" to select images', 'image-slider'); ?></p>
    <p><?php esc_html_e('3. Drag images to reorder them', 'image-slider'); ?></p>
    <p><?php esc_html_e('4. Use the shortcode [image-gallery id=X] in any post or page', 'image-slider'); ?></p>
</div>
