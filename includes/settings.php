<?php
namespace WPBigUpload\Includes;

add_action('admin_menu', __NAMESPACE__ . '\admin_menu');
function admin_menu() {
    add_media_page(
        esc_html__('MaxUpload WP Settings', 'wp-big-upload'),
        esc_html__('MaxUpload WP', 'wp-big-upload'),
        'manage_options',
        'wpbu-settings',
        __NAMESPACE__ . '\settings_page'
    );
}

function settings_page() {
    ?>
    <div class="wrap d-flex justify-content-center align-items-center flex-column">
        <h1 class="mb-4 text-center bg-secondary text-white py-3 px-5"><?php echo esc_html__('MaxUpload WP Settings', 'wp-big-upload'); ?></h1>
        <?php include \WPBigUpload\PLUGIN_DIR . 'templates/settings-wizard.php'; ?>
        <form method="post" action="options.php" class="d-flex justify-content-center align-items-center flex-column" style="width:50dvw" >
            <?php
            settings_fields('wpbu_settings_group');
            do_settings_sections('wpbu-settings');
            submit_button();
            ?>
        </form>
        <div class="card mt-4" style="max-width: 50dvw;">
            <div class="card-header bg-primary text-white"><?php echo esc_html__('Frequently Asked Questions', 'wp-big-upload'); ?></div>
            <div class="card-body">
                <div class="accordion" id="wpbu-faq-accordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                <?php echo esc_html__('What happens if I set a file size higher than my server allows?', 'wp-big-upload'); ?>
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#wpbu-faq-accordion">
                            <div class="accordion-body">
                                <?php echo esc_html__('Your server configuration will override this setting. Please update your php.ini, .htaccess, or contact your host.', 'wp-big-upload'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                <?php echo esc_html__('What is the recommended maximum execution time?', 'wp-big-upload'); ?>
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#wpbu-faq-accordion">
                            <div class="accordion-body">
                                <?php echo esc_html__('For large uploads or slow connections, 300 to 600 seconds is recommended. Confirm limits with your host.', 'wp-big-upload'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                <?php echo esc_html__('Why don’t changes take effect immediately?', 'wp-big-upload'); ?>
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#wpbu-faq-accordion">
                            <div class="accordion-body">
                                <?php echo esc_html__('Server caching or PHP-FPM may delay changes. Clear server cache or restart PHP services.', 'wp-big-upload'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                <?php echo esc_html__('Can I upload files larger than 2GB?', 'wp-big-upload'); ?>
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="faq4" data-bs-parent="#wpbu-faq-accordion">
                            <div class="accordion-body">
                                <?php echo esc_html__('It depends on your PHP/server configuration. Many shared hosts do not allow uploads > 2GB.', 'wp-big-upload'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                <?php echo esc_html__('Where can I find my current server limits?', 'wp-big-upload'); ?>
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="faq5" data-bs-parent="#wpbu-faq-accordion">
                            <div class="accordion-body">
                                <?php echo esc_html__('Go to Tools > Site Health > Info or ask your host.', 'wp-big-upload'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

add_action('admin_init', __NAMESPACE__ . '\register_settings');
function register_settings() {
    register_setting('wpbu_settings_group', 'wpbu_server_limits');
    register_setting('wpbu_settings_group', 'wpbu_role_limits');
    register_setting('wpbu_settings_group', 'wpbu_custom_css');
    add_settings_section('wpbu_main_section', esc_html__('Upload Settings', 'wp-big-upload'), null, 'wpbu-settings');
    add_settings_field('wpbu_server_limits', esc_html__('Server Limits', 'wp-big-upload'), __NAMESPACE__ . '\server_limits_callback', 'wpbu-settings', 'wpbu_main_section');
    add_settings_field('wpbu_role_limits', esc_html__('Role-Based Limits', 'wp-big-upload'), __NAMESPACE__ . '\role_settings_callback', 'wpbu-settings', 'wpbu_main_section');
    add_settings_field('wpbu_custom_css', esc_html__('Custom CSS', 'wp-big-upload'), __NAMESPACE__ . '\custom_css_callback', 'wpbu-settings', 'wpbu_main_section');
}

function server_limits_callback() {
    $settings = get_option('wpbu_server_limits', ['upload_max_filesize' => '10240', 'max_execution_time' => '120', 'memory_limit' => '512']);
    ?>
    <div class="card mb-3">
        <label for="wpbu_upload_max_filesize" class="form-label"><?php echo esc_html__('Choose Upload File Size (MB):', 'wp-big-upload'); ?></label>
        <select name="wpbu_server_limits[upload_max_filesize]" id="wpbu_upload_max_filesize" class="form-select">
            <option value="16" <?php selected($settings['upload_max_filesize'], '16'); ?>>16 MB</option>
            <option value="32" <?php selected($settings['upload_max_filesize'], '32'); ?>>32 MB</option>
            <option value="64" <?php selected($settings['upload_max_filesize'], '64'); ?>>64 MB</option>
            <option value="128" <?php selected($settings['upload_max_filesize'], '128'); ?>>128 MB</option>
            <option value="256" <?php selected($settings['upload_max_filesize'], '256'); ?>>256 MB</option>
            <option value="512" <?php selected($settings['upload_max_filesize'], '512'); ?>>512 MB</option>
            <option value="1024" <?php selected($settings['upload_max_filesize'], '1024'); ?>>1 GB</option>
            <option value="2048" <?php selected($settings['upload_max_filesize'], '2048'); ?>>2 GB</option>
            <option value="5120" <?php selected($settings['upload_max_filesize'], '5120'); ?>>5 GB</option>
            <option value="10240" <?php selected($settings['upload_max_filesize'], '10240'); ?>>10 GB</option>
            <option value="15360" <?php selected($settings['upload_max_filesize'], '15360'); ?>>15 GB</option>
        </select>
    </div>
    <div class="card mb-3">
        <label for="wpbu_max_execution_time" class="form-label"><?php echo esc_html__('Execution Time (seconds):', 'wp-big-upload'); ?></label>
        <select name="wpbu_server_limits[max_execution_time]" id="wpbu_max_execution_time" class="form-select">
            <option value="120" <?php selected($settings['max_execution_time'], '120'); ?>>120</option>
            <option value="300" <?php selected($settings['max_execution_time'], '300'); ?>>300</option>
            <option value="600" <?php selected($settings['max_execution_time'], '600'); ?>>600</option>
            <option value="1800" <?php selected($settings['max_execution_time'], '1800'); ?>>1800</option>
            <option value="3600" <?php selected($settings['max_execution_time'], '3600'); ?>>3600</option>
        </select>
        <small class="form-text text-muted"><?php echo esc_html__('Example: 300, 600, 1800, 3600', 'wp-big-upload'); ?></small>
    </div>
    <div class="card mb-3">
        <label for="wpbu_memory_limit" class="form-label"><?php echo esc_html__('Memory Limit (MB):', 'wp-big-upload'); ?></label>
        <select name="wpbu_server_limits[memory_limit]" id="wpbu_memory_limit" class="form-select" onchange="updateMemoryWarning(this)">
            <option value="128" <?php selected($settings['memory_limit'], '128'); ?>>128 MB</option>
            <option value="256" <?php selected($settings['memory_limit'], '256'); ?>>256 MB</option>
            <option value="512" <?php selected($settings['memory_limit'], '512'); ?>>512 MB</option>
            <option value="1024" <?php selected($settings['memory_limit'], '1024'); ?>>1 GB</option>
            <option value="2048" <?php selected($settings['memory_limit'], '2048'); ?>>2 GB</option>
            <option value="5120" <?php selected($settings['memory_limit'], '5120'); ?>>5 GB</option>
            <option value="10240" <?php selected($settings['memory_limit'], '10240'); ?>>10 GB</option>
            <option value="15360" <?php selected($settings['memory_limit'], '15360'); ?>>15 GB</option>
        </select>
        <div id="memory-warning" class="alert alert-warning mt-2" style="display: none;">
            ⚠️ Warning: Setting the memory limit above 4 GB may cause server instability on shared hosting environments
        </div>
    </div>
    <?php
}

function role_settings_callback() {
    $roles = get_editable_roles();
    $settings = get_option('wpbu_role_limits', []);
    foreach ($roles as $role => $data) {
        $max_size = isset($settings[$role]['max_size']) ? $settings[$role]['max_size'] : '1024';
        $allowed_types = isset($settings[$role]['allowed_types']) ? $settings[$role]['allowed_types'] : 'pdf,zip,mp4';
        ?>
        <div class="card mb-3">
            <div class="card-header"><?php echo esc_html($data['name']); ?></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><?php echo esc_html__('Max File Size (MB):', 'wp-big-upload'); ?></label>
                    <input type="number" name="wpbu_role_limits[<?php echo esc_attr($role); ?>][max_size]" value="<?php echo esc_attr($max_size); ?>" class="form-control" />
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo esc_html__('Allowed File Types (comma-separated):', 'wp-big-upload'); ?></label>
                    <input type="text" name="wpbu_role_limits[<?php echo esc_attr($role); ?>][allowed_types]" value="<?php echo esc_attr($allowed_types); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <?php
    }
}

function custom_css_callback() {
    $css = get_option('wpbu_custom_css', '');
    ?>
    <div class="mb-3">
        <label for="wpbu_custom_css" class="form-label"><?php echo esc_html__('Custom CSS:', 'wp-big-upload'); ?></label>
        <textarea name="wpbu_custom_css" id="wpbu_custom_css" rows="5" class="form-control"><?php echo esc_textarea($css); ?></textarea>
    </div>
    <?php
}
?>
