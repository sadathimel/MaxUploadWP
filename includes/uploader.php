<?php
namespace WPBigUpload\Includes;

use WP_Error;

/**
 * Handles file upload via AJAX with chunked upload support.
 * @since 1.0
 */
add_action('wp_ajax_wpbu_upload_file', __NAMESPACE__ . '\handle_upload');
add_action('wp_ajax_nopriv_wpbu_upload_file', __NAMESPACE__ . '\handle_upload');

function handle_upload() {
    check_ajax_referer('wpbu_upload_nonce', 'nonce');

    error_log('MaxUpload WP: Upload attempt: ' . print_r($_FILES, true) . ', POST: ' . print_r($_POST, true));

    $file = $_FILES['resumableChunk'] ?? $_FILES['file'] ?? null;
    if (!$file) {
        error_log('MaxUpload WP: No file provided');
        wp_send_json_error(['message' => __('No file provided', 'wp-big-upload')]);
    }

    $identifier = $_POST['resumableIdentifier'] ?? uniqid();
    $chunk_number = $_POST['resumableChunkNumber'] ?? 1;
    $total_chunks = $_POST['resumableTotalChunks'] ?? 1;
    $filename = $_POST['resumableFilename'] ?? $file['name'];

    $user = wp_get_current_user();
    $validation = validate_upload($file, $user);
    if (is_wp_error($validation)) {
        error_log('MaxUpload WP: Validation failed: ' . $validation->get_error_message());
        wp_send_json_error(['message' => $validation->get_error_message()]);
    }

    $upload_dir = wp_upload_dir()['basedir'] . '/wpbu-chunks/';
    if (!file_exists($upload_dir)) {
        error_log('MaxUpload WP: Creating upload directory: ' . $upload_dir);
        mkdir($upload_dir, 0755, true);
    }
    if (!is_writable($upload_dir)) {
        error_log('MaxUpload WP: Upload directory not writable: ' . $upload_dir);
        wp_send_json_error(['message' => __('Upload directory not writable', 'wp-big-upload')]);
    }

    $chunk_path = $upload_dir . $identifier . '.' . $chunk_number;
    if (!move_uploaded_file($file['tmp_name'], $chunk_path)) {
        error_log('MaxUpload WP: Failed to move chunk to: ' . $chunk_path);
        wp_send_json_error(['message' => __('Failed to process chunk', 'wp-big-upload')]);
    }

    if ($chunk_number == $total_chunks) {
        $final_path = wp_upload_dir()['basedir'] . '/wpbu/' . sanitize_file_name($filename);
        $out = fopen($final_path, 'wb');
        if (!$out) {
            error_log('MaxUpload WP: Failed to open final file: ' . $final_path);
            wp_send_json_error(['message' => __('Failed to create final file', 'wp-big-upload')]);
        }
        for ($i = 1; $i <= $total_chunks; $i++) {
            $chunk = $upload_dir . $identifier . '.' . $i;
            if (file_exists($chunk)) {
                $in = fopen($chunk, 'rb');
                if (!$in) {
                    error_log('MaxUpload WP: Failed to read chunk: ' . $chunk);
                    fclose($out);
                    wp_send_json_error(['message' => __('Failed to read chunk', 'wp-big-upload')]);
                }
                fwrite($out, fread($in, filesize($chunk)));
                fclose($in);
                unlink($chunk);
            }
        }
        fclose($out);

        $upload = ['file' => $final_path, 'url' => wp_upload_dir()['baseurl'] . '/wpbu/' . sanitize_file_name($filename)];
        error_log('MaxUpload WP: Upload success: ' . $upload['url']);
        wp_send_json_success(['url' => $upload['url']]);
    } else {
        error_log('MaxUpload WP: Chunk ' . $chunk_number . ' of ' . $total_chunks . ' received');
        wp_send_json_success(['message' => __('Chunk received', 'wp-big-upload')]);
    }
}

/**
 * Validates the uploaded file based on size and type.
 * @param array $file The uploaded file data.
 * @param WP_User $user The current user.
 * @return true|WP_Error True if valid, WP_Error if invalid.
 */
function validate_upload($file, $user) {
    error_log('MaxUpload WP: Validating file: ' . print_r($file, true));
    $settings = get_option('wpbu_role_limits', []);
    $role = $user->ID ? array_key_first($user->roles) : 'subscriber';
    $max_size = isset($settings[$role]['max_size']) ? $settings[$role]['max_size'] * 1024 * 1024 : 15360 * 1024 * 1024;
    $allowed_types = isset($settings[$role]['allowed_types']) ? explode(',', $settings[$role]['allowed_types']) : ['pdf', 'zip', 'mp4', 'jpg', 'png'];
    error_log('MaxUpload WP: Role: ' . $role . ', Max Size: ' . $max_size . ', Allowed Types: ' . implode(', ', $allowed_types));

    if ($file['size'] > $max_size) {
        error_log('MaxUpload WP: Size exceeded: ' . $file['size'] . ' > ' . $max_size);
        return new WP_Error('size_exceeded', sprintf(
            esc_html__('File size exceeds your role\'s limit of %s MB. Contact your site administrator.', 'wp-big-upload'),
            $settings[$role]['max_size']
        ));
    }

    $allowed_mimes = [
        'pdf' => 'application/pdf',
        'zip' => 'application/zip',
        'mp4' => 'video/mp4',
        'jpg' => 'image/jpeg',
        'png' => 'image/png'
    ];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    error_log('MaxUpload WP: File ext: ' . $ext . ', MIME: ' . $mime);

    if (!in_array($ext, $allowed_types) || !isset($allowed_mimes[$ext]) || $mime !== $allowed_mimes[$ext]) {
        error_log('MaxUpload WP: Invalid file type: ' . $ext . ', MIME: ' . $mime);
        return new WP_Error('invalid_type', sprintf(
            esc_html__('File type not allowed. Allowed types: %s.', 'wp-big-upload'),
            implode(', ', $allowed_types)
        ));
    }

    return true;
}
?>