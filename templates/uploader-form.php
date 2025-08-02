<?php
/**
 * Template for MaxUpload WP form
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wpbu-dropzone" style="border: 2px dashed #28a745; padding: 20px; text-align: center;">
    <p><?php esc_html_e('Drop files here or click to upload', 'wp-big-upload'); ?></p>
    <button class="wpbu-browse btn btn-primary">
        <i class="fas fa-upload"></i> <?php esc_html_e('Browse Files', 'wp-big-upload'); ?>
    </button>
    <div class="wpbu-progress progress mt-3" style="display: none;">
        <div class="wpbu-progress-bar progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
    </div>
</div>