<?php
/**
 * Plugin Name: MaxUpload WP - Upload Larger Files Easily | Maximize Server Timeouts
 * Plugin URI: https://yourwebsite.com/wp-big-upload
 * Description: A WordPress plugin for large file uploads with drag-and-drop, chunked uploads, WPForms, Contact Form 7, and Gravity Forms integration.
 * Version: 1.0
 * Author: sadathimel
 * Author URI: https://github.com/sadathimel
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-big-upload
 * Domain Path: /languages
 */

namespace WPBigUpload;

use WPBigUpload\Includes\Uploader;
use WPBigUpload\Includes\Settings;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
const PLUGIN_DIR = __DIR__ . '/';
const PLUGIN_URL = __FILE__;

// Load text domain for translations
add_action('plugins_loaded', function() {
    load_plugin_textdomain('wp-big-upload', false, basename(dirname(__FILE__)) . '/languages');
});

// Include necessary files
require_once PLUGIN_DIR . 'includes/uploader.php';
require_once PLUGIN_DIR . 'includes/settings.php';

// Enqueue scripts and styles
function enqueue_assets() {
    $resumable_path = plugins_url('assets/resumable.min.js', PLUGIN_URL);
    wp_enqueue_style('wpbu-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css', [], '5.3.0');
    wp_enqueue_style('wpbu-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css', [], '5.15.4');
    
    // Check if resumable.min.js exists locally, otherwise use CDN
    if (file_exists(PLUGIN_DIR . 'assets/resumable.min.js')) {
        wp_enqueue_script('wpbu-resumable', $resumable_path, [], '1.0', true);
    } else {
        wp_enqueue_script('wpbu-resumable', 'https://cdn.jsdelivr.net/npm/resumablejs@1.1.0/resumable.min.js', [], '1.1.0', true);
    }
    
    // Enqueue script and localize
    wp_enqueue_script('wpbu-script', plugins_url('assets/script.js', PLUGIN_URL), ['jquery', 'wpbu-resumable'], '1.0', true);
    wp_localize_script('wpbu-script', 'wpbu_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('wpbu_upload_nonce')
    ]);
    
    wp_enqueue_style('wpbu-style', plugins_url('assets/style.css', PLUGIN_URL), [], '1.0');
}
add_action('wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets');

// Add Media Library button and uploader form
add_action('media_buttons', __NAMESPACE__ . '\media_buttons');
function media_buttons($context) {
    if (get_current_screen() && get_current_screen()->base === 'upload') {
        echo '<a href="#" id="wpbu-media-upload" class="button">' . esc_html__('Big File Upload', 'wp-big-upload') . '</a>';
        // Include uploader form directly on Media > Add New page
        if (file_exists(PLUGIN_DIR . 'templates/uploader-form.php')) {
            include PLUGIN_DIR . 'templates/uploader-form.php';
        }
    }
}

// Add shortcode button in Classic Editor
add_action('media_buttons', __NAMESPACE__ . '\shortcode_button');
function shortcode_button($context) {
    if (get_current_screen() && in_array(get_current_screen()->base, ['post', 'page'])) {
        echo '<a href="#" id="wpbu-insert-shortcode" class="button">' . esc_html__('Insert MaxUpload WP Shortcode', 'wp-big-upload') . '</a>';
    }
}

// Enqueue script for admin
add_action('admin_enqueue_scripts', __NAMESPACE__ . '\admin_enqueue_scripts');
function admin_enqueue_scripts($hook) {
    if (in_array($hook, ['post.php', 'post-new.php', 'upload.php', 'media_page_wpbu-settings'])) {
        $resumable_path = plugins_url('assets/resumable.min.js', PLUGIN_URL);
        if (file_exists(PLUGIN_DIR . 'assets/resumable.min.js')) {
            wp_enqueue_script('wpbu-resumable', $resumable_path, [], '1.0', true);
        } else {
            wp_enqueue_script('wpbu-resumable', 'https://cdn.jsdelivr.net/npm/resumablejs@1.1.0/resumable.min.js', [], '1.1.0', true);
        }
        wp_enqueue_script('wpbu-admin-script', plugins_url('assets/script.js', PLUGIN_URL), ['jquery', 'wpbu-resumable'], '1.0', true);
        wp_localize_script('wpbu-admin-script', 'wpbu_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('wpbu_upload_nonce')
        ]);

        // Enqueue media-text.js for upload page only
        if ($hook === 'upload.php') {
            wp_enqueue_script('wpbu-media-text', plugins_url('assets/media-text.js', PLUGIN_URL), ['jquery'], '1.0', true);
            $server_limits = get_option('wpbu_server_limits', ['upload_max_filesize' => '15360', 'post_max_size' => '15360', 'max_execution_time' => '120', 'memory_limit' => '128']);
            
            // Ensure $server_limits is an array
            if (!is_array($server_limits)) {
                // Log error for debugging
                error_log('MaxUpload WP: wpbu_server_limits option is not an array. Value: ' . print_r($server_limits, true));
                // Reset to default values
                $server_limits = ['upload_max_filesize' => '15360', 'post_max_size' => '15360', 'max_execution_time' => '120', 'memory_limit' => '128'];
                update_option('wpbu_server_limits', $server_limits);
            }

            wp_localize_script('wpbu-media-text', 'wpbu_settings', [
                'max_size'    => isset($server_limits['upload_max_filesize']) ? $server_limits['upload_max_filesize'] / 1024 : 15, // Convert MB to GB, fallback to 15GB
                'settings_url' => admin_url('upload.php?page=wpbu-settings')
            ]);
        }

        wp_enqueue_style('wpbu-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css', [], '5.3.0');
        wp_enqueue_script('wpbu-bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', ['jquery'], '5.3.0', true);
    }
}

// Register shortcode
function uploader_shortcode($atts) {
    $user = wp_get_current_user();
    $settings = get_option('wpbu_role_limits', []);
    $role = $user->ID ? array_key_first($user->roles) : 'subscriber';
    $default_max_size = isset($settings[$role]['max_size']) ? $settings[$role]['max_size'] : '15360';
    $default_allowed_types = isset($settings[$role]['allowed_types']) ? $settings[$role]['allowed_types'] : 'pdf,zip,mp4';

    $atts = shortcode_atts([
        'max_size' => $default_max_size,
        'allowed_types' => $default_allowed_types
    ], $atts, 'wp_big_upload');

    // Ensure shortcode max_size does not exceed role-based limit
    if ($atts['max_size'] > $default_max_size) {
        $atts['max_size'] = $default_max_size;
    }

    enqueue_assets();
    ob_start();
    if (file_exists(PLUGIN_DIR . 'templates/uploader-form.php')) {
        include PLUGIN_DIR . 'templates/uploader-form.php';
    }
    return ob_get_clean();
}
add_shortcode('wp_big_upload', __NAMESPACE__ . '\uploader_shortcode');

// WPForms integration
add_filter('wpforms_field_properties_file', __NAMESPACE__ . '\wpforms_field_properties', 10, 3);
function wpforms_field_properties($properties, $field, $form_data) {
    $properties['input_attrs']['class'] .= ' wpbu-wpforms-upload';
    $properties['input_attrs']['data-max-size'] = isset($field['max_size']) ? $field['max_size'] * 1024 * 1024 : 15360 * 1024 * 1024;
    $properties['input_attrs']['data-allowed-types'] = isset($field['allowed_file_extensions']) ? $field['allowed_file_extensions'] : 'pdf,zip,mp4';
    return $properties;
}

// Contact Form 7 integration
add_action('wpcf7_init', __NAMESPACE__ . '\cf7_add_tag');
function cf7_add_tag() {
    wpcf7_add_form_tag('bigfile', __NAMESPACE__ . '\cf7_tag_handler', ['name-attr' => true]);
}

function cf7_tag_handler($tag) {
    $tag = new \WPCF7_FormTag($tag);
    $atts = [
        'max_size' => $tag->get_option('max_size', 'int', true) ?: '15360',
        'allowed_types' => $tag->get_option('allowed_types', '', true) ?: 'pdf,zip,mp4'
    ];
    return uploader_shortcode($atts);
}

// Gravity Forms integration
add_action('gform_field_input', __NAMESPACE__ . '\gf_field_input', 10, 5);
function gf_field_input($input, $field, $value, $lead_id, $form_id) {
    if ($field->type === 'fileupload') {
        $max_size = $field->maxFileSize ? $field->maxFileSize * 1024 * 1024 : 15360 * 1024 * 1024;
        $allowed_types = $field->allowedExtensions ? str_replace(' ', '', $field->allowedExtensions) : 'pdf,zip,mp4';
        ob_start();
        ?>
        <div class="gfield wpbu-gf-upload" data-max-size="<?php echo esc_attr($max_size); ?>" data-allowed-types="<?php echo esc_attr($allowed_types); ?>">
            <?php 
            if (file_exists(PLUGIN_DIR . 'templates/uploader-form.php')) {
                include PLUGIN_DIR . 'templates/uploader-form.php';
            }
            ?>
            <input type="hidden" name="input_<?php echo esc_attr($field->id); ?>" class="wpbu-gf-hidden" value="<?php echo esc_attr($value); ?>" />
        </div>
        <?php
        return ob_get_clean();
    }
    return $input;
}

// Override WordPress upload size limit with plugin's setting
add_filter('upload_size_limit', __NAMESPACE__ . '\custom_upload_size_limit', 50);
function custom_upload_size_limit($size) {
    $server_limits = get_option('wpbu_server_limits', ['upload_max_filesize' => '15360']);
    // Ensure $server_limits is an array
    if (!is_array($server_limits)) {
        error_log('MaxUpload WP: wpbu_server_limits option is not an array in custom_upload_size_limit. Value: ' . print_r($server_limits, true));
        $server_limits = ['upload_max_filesize' => '15360', 'post_max_size' => '15360', 'max_execution_time' => '120', 'memory_limit' => '128'];
        update_option('wpbu_server_limits', $server_limits);
    }
    $plugin_size = isset($server_limits['upload_max_filesize']) ? $server_limits['upload_max_filesize'] * 1024 * 1024 : $size;
    return $plugin_size; // Use plugin size directly
}

// Override default upload size text
add_filter('upload_size_limit_filter', __NAMESPACE__ . '\override_upload_size_text', 99999);
function override_upload_size_text($text, $size) {
    $server_limits = get_option('wpbu_server_limits', ['upload_max_filesize' => '15360']);
    // Ensure $server_limits is an array
    if (!is_array($server_limits)) {
        error_log('MaxUpload WP: wpbu_server_limits option is not an array in override_upload_size_text. Value: ' . print_r($server_limits, true));
        $server_limits = ['upload_max_filesize' => '15360', 'post_max_size' => '15360', 'max_execution_time' => '120', 'memory_limit' => '128'];
        update_option('wpbu_server_limits', $server_limits);
    }
    $max_size = isset($server_limits['upload_max_filesize']) ? $server_limits['upload_max_filesize'] / 1024 : 15; // Convert MB to GB
    $text = sprintf(
        esc_html__('Maximum upload file size: %s GB. Changed by MaxUpload WP plugin. Change with - ', 'wp-big-upload'),
        esc_html($max_size)
    ) . '<a href="' . esc_url(admin_url('upload.php?page=wpbu-settings')) . '">' . 
    esc_html__('MaxUpload WP', 'wp-big-upload') . '</a>';
    return $text;
}

// Fallback: Directly inject custom text via JavaScript
add_action('admin_footer-upload.php', __NAMESPACE__ . '\inject_upload_size_text');
function inject_upload_size_text() {
    $server_limits = get_option('wpbu_server_limits', ['upload_max_filesize' => '15360']);
    // Ensure $server_limits is an array
    if (!is_array($server_limits)) {
        error_log('MaxUpload WP: wpbu_server_limits option is not an array in inject_upload_size_text. Value: ' . print_r($server_limits, true));
        $server_limits = ['upload_max_filesize' => '15360', 'post_max_size' => '15360', 'max_execution_time' => '120', 'memory_limit' => '128'];
        update_option('wpbu_server_limits', $server_limits);
    }
    $max_size = isset($server_limits['upload_max_filesize']) ? $server_limits['upload_max_filesize'] / 1024 : 15; // Convert MB to GB
?>
<script type="text/javascript">
jQuery(document).ready(function($) {
    function updateUploadSizeText() {
        var selectors = [
            'p.max-upload-size',
            '.upload-size-text',
            '.upload-php .upload-notice',
            '.file-upload-text',
            '.max-upload-size-text',
            '.upload-limit-text'
        ];
     
        var uploadNotice = $(selectors.join(', '));
        if (uploadNotice.length) {
         uploadNotice.each(function() {
                $(this).html(
                    'Maximum upload file size: <?php echo esc_js($max_size); ?> GB. Changed by WP' + '<a href="<?php echo esc_url(admin_url('upload.php?page=wpbu-settings')); ?>" style="margin-left: 5px;">MaxUpload WP</a>'
             );
           });
            return true;
        }
        return false;
    }

    // Try updating text immediately
    updateUploadSizeText();

    // Retry for 30 seconds (300 * 100ms)
    var maxAttempts = 300;
    var attempts = 0;
    var checkExist = setInterval(function() {
        attempts++;
        if (updateUploadSizeText()) {
            clearInterval(checkExist);
        }
        if (attempts >= maxAttempts) {
            clearInterval(checkExist);
        }
    }, 100);

    // Fallback: Run after DOM is fully loaded
    $(window).on('load', function() {
        updateUploadSizeText();
    });

    // Fallback: Run on any AJAX complete event
    $(document).ajaxComplete(function() {
        updateUploadSizeText();
    });
});
</script>
<?php
}

// Activation hook
function activate() {
    $default_roles = ['administrator' => ['max_size' => '15360', 'allowed_types' => 'pdf,zip,mp4']];
    update_option('wpbu_role_limits', $default_roles);
    $default_server_limits = ['upload_max_filesize' => '15360', 'post_max_size' => '15360', 'max_execution_time' => '120', 'memory_limit' => '128'];
    update_option('wpbu_server_limits', $default_server_limits);
    $upload_dir = wp_upload_dir()['basedir'] . '/wpbu/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
}
register_activation_hook(PLUGIN_URL, __NAMESPACE__ . '\activate');
?>