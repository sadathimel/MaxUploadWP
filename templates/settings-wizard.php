<?php
/**
 * Settings Wizard Template for MaxUpload WP
 */
if (!defined('ABSPATH')) {
    exit;
}

// Initialize default server limits and validate existing option
$default_limits = [
    'upload_max_filesize' => '15360',
    'post_max_size' => '15360',
    'max_execution_time' => '120',
    'memory_limit' => '512'
];
$server_limits = get_option('wpbu_server_limits', $default_limits);
$server_limits = wp_parse_args($server_limits, $default_limits);

// Log and reset if the option is invalid
if (!is_array($server_limits) || array_diff_key($default_limits, $server_limits)) {
    error_log('WP Big Upload: Invalid wpbu_server_limits option. Resetting to defaults. Value: ' . print_r($server_limits, true));
    $server_limits = $default_limits;
    update_option('wpbu_server_limits', $server_limits);
}
?>
<div class="card mb-4 shadow-sm" style="max-width: 50dvw">
    <div class="card-header bg-primary text-white text-center"><?php echo esc_html__('Settings Wizard', 'wp-big-upload'); ?></div>
    <div class="card-body">
        <h5><?php echo esc_html__('Current Plugin Limits:', 'wp-big-upload'); ?></h5>
        <ul class="list-group mb-3">
            <li class="list-group-item"><?php echo esc_html__('Upload Max Filesize:', 'wp-big-upload'); ?> <strong><?php echo esc_html($server_limits['upload_max_filesize'] . 'M'); ?></strong></li>
            <li class="list-group-item"><?php echo esc_html__('Post Max Size:', 'wp-big-upload'); ?> <strong><?php echo esc_html($server_limits['post_max_size'] . 'M'); ?></strong></li>
            <li class="list-group-item"><?php echo esc_html__('Max Execution Time:', 'wp-big-upload'); ?> <strong><?php echo esc_html($server_limits['max_execution_time']); ?> <?php echo esc_html__('seconds', 'wp-big-upload'); ?></strong></li>
            <li class="list-group-item"><?php echo esc_html__('Memory Limit:', 'wp-big-upload'); ?> <strong><?php echo esc_html($server_limits['memory_limit'] . 'M'); ?></strong></li>
        </ul>
        <p class="alert alert-warning"><?php echo esc_html__('These settings configure the plugin only. To increase actual server limits, update .htaccess (Apache) or php.ini (Nginx/LiteSpeed) manually or contact your hosting provider. Check actual server limits in Tools > Site Health > Info.', 'wp-big-upload'); ?></p>
        <p><strong><?php echo esc_html__('Actual Server Limits:', 'wp-big-upload'); ?></strong></p>
        <ul class="list-group mb-3">
            <li class="list-group-item"><?php echo esc_html__('Upload Max Filesize:', 'wp-big-upload'); ?> <strong><?php echo esc_html(ini_get('upload_max_filesize')); ?></strong></li>
            <li class="list-group-item"><?php echo esc_html__('Post Max Size:', 'wp-big-upload'); ?> <strong><?php echo esc_html(ini_get('post_max_size')); ?></strong></li>
            <li class="list-group-item"><?php echo esc_html__('Max Execution Time:', 'wp-big-upload'); ?> <strong><?php echo esc_html(ini_get('max_execution_time')); ?> <?php echo esc_html__('seconds', 'wp-big-upload'); ?></strong></li>
            <li class="list-group-item"><?php echo esc_html__('Memory Limit:', 'wp-big-upload'); ?> <strong><?php echo esc_html(ini_get('memory_limit')); ?></strong></li>
        </ul>
        <p class="alert alert-info"><?php echo esc_html__('To update server limits, add the following to your .htaccess (Apache) or php.ini (Nginx/LiteSpeed):', 'wp-big-upload'); ?></p>
        <pre class="bg-light p-3 rounded">
            # Example .htaccess (Apache)
            php_value upload_max_filesize 15360M
            php_value post_max_size 15360M
            php_value max_execution_time 600
            php_value memory_limit 1024M
        </pre>
        <?php settings_errors('wpbu_settings'); ?>
    </div>
</div>
<div class="card mb-4 shadow-sm" style="max-width: 50dvw;">
    <div class="card-header bg-primary text-white text-center"><?php echo esc_html__('Using the MaxUpload WP Shortcode', 'wp-big-upload'); ?></div>
    <div class="card-body">
        <h5><?php echo esc_html__('Add File Upload to Pages or Posts', 'wp-big-upload'); ?></h5>
        <p><?php echo esc_html__('The MaxUpload WP plugin provides a shortcode [wp_big_upload] that allows you to add a file upload form to any page, post, or widget. Below are the details on how to use it.', 'wp-big-upload'); ?></p>
        <h6><?php echo esc_html__('Shortcode Syntax', 'wp-big-upload'); ?></h6>
        <p><code>[wp_big_upload max_size="5120" allowed_types="pdf,zip,mp4"]</code></p>
        <h6><?php echo esc_html__('Parameters', 'wp-big-upload'); ?></h6>
        <ul class="list-group mb-3">
            <li class="list-group-item"><strong><?php echo esc_html__('max_size', 'wp-big-upload'); ?></strong>: <?php echo esc_html__('Maximum file size in MB (e.g., 5120 for 5GB). Must not exceed the server or role-based limits set above.', 'wp-big-upload'); ?></li>
            <li class="list-group-item"><strong><?php echo esc_html__('allowed_types', 'wp-big-upload'); ?></strong>: <?php echo esc_html__('Comma-separated list of file extensions (e.g., pdf,zip,mp4). Default: pdf,zip,mp4.', 'wp-big-upload'); ?></li>
        </ul>
        <p><strong><?php echo esc_html__('Default Values', 'wp-big-upload'); ?></strong>: <?php echo esc_html__('If not specified, max_size defaults to 15360MB (15GB) and allowed_types defaults to pdf,zip,mp4.', 'wp-big-upload'); ?></p>
        <h6><?php echo esc_html__('How to Add the Shortcode', 'wp-big-upload'); ?></h6>
        <ol>
            <li><strong><?php echo esc_html__('Classic Editor', 'wp-big-upload'); ?>:</strong>
                <ul>
                    <li><?php echo esc_html__('Go to Posts > Add New or Pages > Add New.', 'wp-big-upload'); ?></li>
                    <li><?php echo esc_html__('Click the "Insert MaxUpload WP Shortcode" button above the editor.', 'wp-big-upload'); ?></li>
                    <li><?php echo esc_html__('Enter max_size (e.g., 5120) and allowed_types (e.g., pdf,zip,mp4) in the prompt.', 'wp-big-upload'); ?></li>
                    <li><?php echo esc_html__('The shortcode (e.g., [wp_big_upload max_size="5120" allowed_types="pdf,zip,mp4"]) will be inserted.', 'wp-big-upload'); ?></li>
                    <li><?php echo esc_html__('Save or publish the post/page.', 'wp-big-upload'); ?></li>
                </ul>
            </li>
            <li><strong><?php echo esc_html__('Block Editor (Gutenberg)', 'wp-big-upload'); ?>:</strong>
                <ul>
                    <li><?php echo esc_html__('Add a "Shortcode" or "MaxUpload WP Shortcode" block.', 'wp-big-upload'); ?></li>
                    <li><?php echo esc_html__('Click "Insert MaxUpload WP Shortcode" in the block toolbar.', 'wp-big-upload'); ?></li>
                    <li><?php echo esc_html__('Enter max_size (e.g., 5120) and allowed_types (e.g., pdf,zip,mp4).', 'wp-big-upload'); ?></li>
                    <li><?php echo esc_html__('Save or publish the post/page.', 'wp-big-upload'); ?></li>
                </ul>
            </li>
            <li><strong><?php echo esc_html__('Manually', 'wp-big-upload'); ?>:</strong>
                <ul>
                    <li><?php echo esc_html__('Copy and paste the shortcode (e.g., [wp_big_upload max_size="5120" allowed_types="pdf,zip,mp4"]) into a page, post, or text widget.', 'wp-big-upload'); ?></li>
                    <li><?php echo esc_html__('Save or publish.', 'wp-big-upload'); ?></li>
                </ul>
            </li>
        </ol>
        <h6><?php echo esc_html__('Examples', 'wp-big-upload'); ?></h6>
        <ul class="list-group mb-3">
            <li class="list-group-item"><?php echo esc_html__('Default: [wp_big_upload] (15GB, pdf,zip,mp4)', 'wp-big-upload'); ?></li>
            <li class="list-group-item"><?php echo esc_html__('Custom: [wp_big_upload max_size="5120" allowed_types="pdf,zip,mp4,jpg,png"] (5GB, multiple file types)', 'wp-big-upload'); ?></li>
            <li class="list-group-item"><?php echo esc_html__('Minimal: [wp_big_upload max_size="500"] (500MB, default file types)', 'wp-big-upload'); ?></li>
        </ul>
        <h6><?php echo esc_html__('How It Works', 'wp-big-upload'); ?></h6>
        <ol>
            <li><?php echo esc_html__('Visit the page/post with the shortcode.', 'wp-big-upload'); ?></li>
            <li><?php echo esc_html__('Drag and drop a file into the upload area or click "Choose File".', 'wp-big-upload'); ?></li>
            <li><?php echo esc_html__('Monitor the progress bar (e.g., "Uploading: file.zip (4096.00 MB)").', 'wp-big-upload'); ?></li>
            <li><?php echo esc_html__('On success, the file URL (e.g., wp-content/uploads/wpbu/) will be displayed.', 'wp-big-upload'); ?></li>
            <li><?php echo esc_html__('If the file exceeds limits, an error will show: "Error: File too large".', 'wp-big-upload'); ?></li>
        </ol>
        <p class="alert alert-info"><?php echo esc_html__('Note: The shortcode respects the server and role-based limits set above. Ensure your server limits (Tools > Site Health > Info) and role-based limits (above) allow the desired file size.', 'wp-big-upload'); ?></p>
    </div>
</div>