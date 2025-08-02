MaxUpload WP
Contributors: yournameDonate link: https://yourwebsite.com/donateTags: file upload, large files, drag-and-drop, WPForms, Contact Form 7, Gravity Forms, chunked uploadRequires at least: 5.0Tested up to: 6.6Requires PHP: 7.4Stable tag: 1.0License: GPLv2 or laterLicense URI: https://www.gnu.org/licenses/gpl-2.0.html
A WordPress plugin for large file uploads with drag-and-drop, chunked uploads, and integration with WPForms, Contact Form 7, and Gravity Forms.
Description
MaxUpload WP enables users to upload large files with a modern drag-and-drop interface, chunked uploads for reliability, and integration with popular form plugins like WPForms, Contact Form 7, and Gravity Forms. Features include role-based file size and type restrictions, a settings wizard for server compatibility, .htaccess updates for server limits, and a responsive design.
Installation

Upload the wp-big-upload folder to the /wp-content/plugins/ directory or install via the WordPress admin.
Activate the plugin through the 'Plugins' menu in WordPress.
Use the [wp_big_upload] shortcode, add a file upload field in WPForms or Gravity Forms, or use the [bigfile] tag in Contact Form 7.
Configure settings at Settings > MaxUpload WP to set role-based limits, custom CSS, and server settings.

Frequently Asked Questions
How do I enable large file uploads?
Use Settings > MaxUpload WP > Server Settings to update .htaccess (Apache only) or manually increase upload_max_filesize and post_max_size in .htaccess or php.ini. The settings wizard provides guidance.
Which form plugins are supported?
WPForms, Contact Form 7, and Gravity Forms. Use [bigfile] for Contact Form 7, a file upload field in WPForms, or a file upload field in Gravity Forms.
Can I customize the uploader's appearance?
Yes, add custom CSS in Settings > MaxUpload WP or modify assets/style.css.
Is the plugin translatable?
Yes, use wp-big-upload.pot in languages/ for translations.
How do I use the shortcode?
Use [wp_big_upload max_size="15360" allowed_types="pdf,zip,mp4"]. Click "Insert MaxUpload WP Shortcode" in the editor to add it easily.
Screenshots

Drag-and-drop uploader interface.
WPForms integration with progress bar.
Contact Form 7 [bigfile] tag in action.
Gravity Forms file upload field.
Admin settings with role-based limits and .htaccess update.
Shortcode insertion button in the editor.

Changelog
1.0

Initial release with drag-and-drop, chunked uploads, WPForms, Contact Form 7, Gravity Forms support, shortcode button, and .htaccess update feature.

Upgrade Notice
1.0
Initial release. No upgrades available yet.
Additional Information

Ensure server limits are set to at least 512MB for large files.
.htaccess updates require Apache and write permissions.

Shortcode Usage
The [wp_big_upload] shortcode embeds a drag-and-drop uploader on any page or post.
Basic Usage
[wp_big_upload]Uses default settings (max size: 15360MB, allowed types: pdf,zip,mp4).
Custom Attributes
[wp_big_upload max_size="5120" allowed_types="pdf,zip,mp4,jpg,png"]

max_size: Maximum file size in MB (must not exceed server or role-based limits).
allowed_types: Comma-separated file extensions (e.g., pdf,zip,mp4).

Adding the Shortcode

Classic Editor:
Go to Posts > Add New or Pages > Add New.
Click the Insert MaxUpload WP Shortcode button above the editor.
Enter max_size (e.g., 5120) and allowed_types (e.g., pdf,zip,mp4) in the prompts.
The shortcode is inserted (e.g., [wp_big_upload max_size="5120" allowed_types="pdf,zip,mp4"]).


Block Editor (Gutenberg):
Add a Shortcode block or select MaxUpload WP Shortcode.
Click the Insert MaxUpload WP Shortcode button in the block toolbar.
Enter max_size and allowed_types in the prompts.


Manually:
Paste [wp_big_upload max_size="5120" allowed_types="pdf,zip,mp4"] into a page, post, or widget.



Using the Uploader

Visit the page/post with the shortcode.
Drag a file into the dropzone or click "Choose File".
Monitor the progress bar and status (e.g., "Uploading: file.pdf (2048.00 MB)").
On success, an alert shows the file URL (stored in wp-content/uploads/wpbu/).

Notes

Ensure server limits (upload_max_filesize, post_max_size) match or exceed max_size (set in Server Settings).
Role-based limits in Settings > MaxUpload WP override shortcode max_size if lower.
Use the settings wizard to check server compatibility.
