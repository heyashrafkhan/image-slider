<?php
/**
 * Admin View: Edit Gallery
 */
if (!defined('ABSPATH')) {
    exit;
}

$storage = Image_Slider_Storage::get_instance();
$settings = $storage->get_settings();
?>
<div class="wrap image-slider-admin-wrap" id="image-slider-edit" data-gallery-id="<?php echo esc_attr($gallery['id']); ?>">
    <h1><?php echo esc_html($gallery['name']); ?></h1>

    <p>
        <strong><?php esc_html_e('Shortcode:', 'image-slider'); ?></strong>
        <code id="gallery-shortcode">[image-gallery id=<?php echo esc_attr($gallery['id']); ?>]</code>
        <button class="button button-small" id="copy-shortcode"><?php esc_html_e('Copy', 'image-slider'); ?></button>
    </p>

    <div class="image-slider-edit-layout">
        <div class="image-slider-main-column">
            <div class="image-slider-images-section">
                <h2><?php esc_html_e('Gallery Images', 'image-slider'); ?></h2>

                <button type="button" id="add-images-btn" class="button button-primary">
                    <span class="dashicons dashicons-plus"></span>
                    <?php esc_html_e('Add Images from Media Library', 'image-slider'); ?>
                </button>

                <?php if (empty($gallery['images'])) : ?>
                    <p class="image-slider-no-images"><?php esc_html_e('No images in this gallery yet. Click "Add Images" to select from Media Library.', 'image-slider'); ?></p>
                <?php else : ?>
                    <p class="description"><?php esc_html_e('Drag to reorder images', 'image-slider'); ?></p>
                    <div class="image-slider-images-grid" id="images-grid">
                        <?php
                        $images = $gallery['images'];
                        usort($images, function($a, $b) {
                            return $a['order'] - $b['order'];
                        });
                        foreach ($images as $image) :
                        ?>
                            <div class="image-slider-image-item" data-image-id="<?php echo esc_attr($image['id']); ?>">
                                <div class="image-slider-image-preview">
                                    <img src="<?php echo esc_url($image['thumbnail']); ?>" alt="">
                                </div>
                                <div class="image-slider-image-info">
                                    <span class="image-slider-image-name" title="<?php echo esc_attr($image['filename']); ?>">
                                        <?php echo esc_html($image['filename']); ?>
                                    </span>
                                    <button class="button button-small image-slider-delete-image" data-image-id="<?php echo esc_attr($image['id']); ?>">
                                        <?php esc_html_e('Remove', 'image-slider'); ?>
                                    </button>
                                </div>
                                <span class="dashicons dashicons-menu image-slider-drag-handle"></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="image-slider-sidebar">
            <div class="image-slider-sidebar-section">
                <h3><?php esc_html_e('Gallery Settings', 'image-slider'); ?></h3>
                <form id="gallery-settings-form">
                    <label for="gallery-name-input"><?php esc_html_e('Gallery Name', 'image-slider'); ?></label>
                    <input type="text" id="gallery-name-input" value="<?php echo esc_attr($gallery['name']); ?>" class="widefat">
                    <button type="submit" class="button button-primary button-block">
                        <?php esc_html_e('Update Name', 'image-slider'); ?>
                    </button>
                </form>
            </div>

            <div class="image-slider-sidebar-section">
                <h3><?php esc_html_e('Timer Settings', 'image-slider'); ?></h3>
                <form id="timer-settings-form">
                    <label for="timer-duration"><?php esc_html_e('Slide Duration (seconds)', 'image-slider'); ?></label>
                    <input type="number" id="timer-duration" min="1" max="60" value="<?php echo esc_attr($settings['timer_duration']); ?>" class="widefat">
                    <label for="transition-speed"><?php esc_html_e('Transition Speed (ms)', 'image-slider'); ?></label>
                    <input type="number" id="transition-speed" min="0" max="2000" value="<?php echo esc_attr($settings['transition_speed']); ?>" class="widefat">
                    <button type="submit" class="button button-primary button-block">
                        <?php esc_html_e('Save Settings', 'image-slider'); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
