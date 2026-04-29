<?php
/**
 * Admin View: New Gallery
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap image-slider-admin-wrap">
    <h1><?php esc_html_e('Create New Gallery', 'image-slider'); ?></h1>

    <div class="image-slider-new-gallery-form">
        <form method="post" action="" id="image-slider-create-form">
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="gallery-name"><?php esc_html_e('Gallery Name', 'image-slider'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="gallery-name" name="gallery_name" class="regular-text" required>
                        <p class="description"><?php esc_html_e('Enter a name for this gallery', 'image-slider'); ?></p>
                    </td>
                </tr>
            </table>

            <p class="submit">
                <button type="submit" name="create_gallery" class="button button-primary" id="image-slider-create-btn">
                    <?php esc_html_e('Create Gallery', 'image-slider'); ?>
                </button>
                <a href="<?php echo esc_url(admin_url('admin.php?page=image-slider')); ?>" class="button">
                    <?php esc_html_e('Cancel', 'image-slider'); ?>
                </a>
            </p>
        </form>
    </div>
</div>
