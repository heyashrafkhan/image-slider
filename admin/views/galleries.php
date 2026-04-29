<?php
/**
 * Admin View: Galleries List
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap image-slider-admin-wrap">
    <h1><?php esc_html_e('Image Slider Galleries', 'image-slider'); ?></h1>

    <div class="image-slider-header-actions">
        <a href="<?php echo esc_url(admin_url('admin.php?page=image-slider-new')); ?>" class="button button-primary">
            <?php esc_html_e('Add New Gallery', 'image-slider'); ?>
        </a>
    </div>

    <?php if (empty($galleries)) : ?>
        <div class="image-slider-no-galleries">
            <p><?php esc_html_e('No galleries created yet.', 'image-slider'); ?></p>
            <p>
                <a href="<?php echo esc_url(admin_url('admin.php?page=image-slider-new')); ?>" class="button button-primary">
                    <?php esc_html_e('Create Your First Gallery', 'image-slider'); ?>
                </a>
            </p>
        </div>
    <?php else : ?>
        <table class="wp-list-table widefat fixed striped image-slider-galleries-table">
            <thead>
                <tr>
                    <th width="60"><?php esc_html_e('ID', 'image-slider'); ?></th>
                    <th><?php esc_html_e('Name', 'image-slider'); ?></th>
                    <th width="100"><?php esc_html_e('Images', 'image-slider'); ?></th>
                    <th width="150"><?php esc_html_e('Shortcode', 'image-slider'); ?></th>
                    <th width="150"><?php esc_html_e('Created', 'image-slider'); ?></th>
                    <th width="200"><?php esc_html_e('Actions', 'image-slider'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($galleries as $gallery) : ?>
                    <tr data-gallery-id="<?php echo esc_attr($gallery['id']); ?>">
                        <td><?php echo esc_html($gallery['id']); ?></td>
                        <td>
                            <strong>
                                <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=image-slider&action=edit&id=' . $gallery['id']), 'image-slider-edit-' . $gallery['id'])); ?>">
                                    <?php echo esc_html($gallery['name']); ?>
                                </a>
                            </strong>
                        </td>
                        <td><?php echo esc_html(count($gallery['images'])); ?></td>
                        <td>
                            <code class="image-slider-shortcode">[image-gallery id=<?php echo esc_attr($gallery['id']); ?>]</code>
                            <button class="button button-small image-slider-copy-btn" data-shortcode="[image-gallery id=<?php echo esc_attr($gallery['id']); ?>]">
                                <?php esc_html_e('Copy', 'image-slider'); ?>
                            </button>
                        </td>
                        <td><?php echo esc_html($gallery['created']); ?></td>
                        <td>
                            <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=image-slider&action=edit&id=' . $gallery['id']), 'image-slider-edit-' . $gallery['id'])); ?>" class="button button-small">
                                <?php esc_html_e('Edit', 'image-slider'); ?>
                            </a>
                            <button class="button button-small image-slider-delete-gallery" data-gallery-id="<?php echo esc_attr($gallery['id']); ?>">
                                <?php esc_html_e('Delete', 'image-slider'); ?>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
