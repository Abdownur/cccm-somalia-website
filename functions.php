<?php
defined( 'ABSPATH' ) || exit;

/** Theme setup */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	register_nav_menus( [
		'primary' => __( 'Primary Menu', 'cccm-somalia' ),
		'footer'  => __( 'Footer Menu', 'cccm-somalia' ),
	] );
} );

/** Assets */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'cccm-style', get_stylesheet_uri(), [], wp_get_theme()->get( 'Version' ) );

	$extra = get_template_directory() . '/assets/css/style.css';
	if ( file_exists( $extra ) ) {
		wp_enqueue_style(
			'cccm-extra',
			get_template_directory_uri() . '/assets/css/style.css',
			[ 'cccm-style' ],
			wp_get_theme()->get( 'Version' )
		);
	}

	$js = get_template_directory() . '/assets/js/app.js';
	if ( file_exists( $js ) ) {
		wp_enqueue_script(
			'cccm-app',
			get_template_directory_uri() . '/assets/js/app.js',
			[ 'jquery' ],
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
} );

/** Simple fallback menu (safe to keep even if you also have cccm_default_menu) */
if ( ! function_exists( 'cccm_simple_menu' ) ) {
	function cccm_simple_menu( $location = 'primary' ) {
		if ( has_nav_menu( $location ) ) {
			wp_nav_menu( [
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'menu menu--' . esc_attr( $location ),
				'fallback_cb'    => false,
			] );
		} else {
			echo '<ul class="menu menu--' . esc_attr( $location ) . '">';
			wp_list_pages( [ 'title_li' => '' ] );
			echo '</ul>';
		}
	}
}

/** Custom Post Types + Taxonomies used by the theme */
function cccm_register_types() {
	// Reports
	register_post_type( 'cccm_report', [
		'labels'       => [ 'name' => __( 'Reports', 'cccm-somalia' ), 'singular_name' => __( 'Report', 'cccm-somalia' ) ],
		'public'       => true,
		'has_archive'  => true,
		'show_in_rest' => true,
		'rewrite'      => [ 'slug' => 'reports' ],
		'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ],
		'menu_icon'    => 'dashicons-media-document',
	] );

	// Updates
	register_post_type( 'cccm_update', [
		'labels'       => [ 'name' => __( 'Updates', 'cccm-somalia' ), 'singular_name' => __( 'Update', 'cccm-somalia' ) ],
		'public'       => true,
		'has_archive'  => true,
		'show_in_rest' => true,
		'rewrite'      => [ 'slug' => 'updates' ],
		'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ],
		'menu_icon'    => 'dashicons-megaphone',
	] );

	// Dashboards (list/embed different dashboards)
	register_post_type( 'cccm_dashboard', [
		'labels'       => [ 'name' => __( 'Dashboards', 'cccm-somalia' ), 'singular_name' => __( 'Dashboard', 'cccm-somalia' ) ],
		'public'       => true,
		'has_archive'  => true,
		'show_in_rest' => true,
		'rewrite'      => [ 'slug' => 'dashboards' ],
		'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ],
		'menu_icon'    => 'dashicons-chart-line',
	] );

	// Taxonomies used in templates
	register_taxonomy( 'cccm_content_type', [ 'cccm_report', 'cccm_update' ], [
		'labels'       => [ 'name' => __( 'Content Types', 'cccm-somalia' ), 'singular_name' => __( 'Content Type', 'cccm-somalia' ) ],
		'public'       => true,
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => [ 'slug' => 'content-type' ],
	] );

	register_taxonomy( 'cccm_update_status', [ 'cccm_update' ], [
		'labels'       => [ 'name' => __( 'Update Statuses', 'cccm-somalia' ), 'singular_name' => __( 'Update Status', 'cccm-somalia' ) ],
		'public'       => true,
		'hierarchical' => false,
		'show_in_rest' => true,
		'rewrite'      => [ 'slug' => 'update-status' ],
	] );

	register_taxonomy( 'cccm_resource_type', [ 'cccm_report' ], [
		'labels'       => [ 'name' => __( 'Resource Types', 'cccm-somalia' ), 'singular_name' => __( 'Resource Type', 'cccm-somalia' ) ],
		'public'       => true,
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => [ 'slug' => 'resource-type' ],
	] );
}
add_action( 'init', 'cccm_register_types' );

/** Fix 404s after activation */
add_action( 'after_switch_theme', function () {
	cccm_register_types();
	flush_rewrite_rules();
} );
/**
 Custom Fields for Reports */
function cccm_add_report_meta_boxes() {
	add_meta_box(
		'cccm_report_details',
		__( 'Report Details', 'cccm-somalia' ),
		'cccm_report_details_callback',
		'cccm_report',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'cccm_add_report_meta_boxes' );

function cccm_report_details_callback( $post ) {
	wp_nonce_field( 'cccm_report_details', 'cccm_report_details_nonce' );
	
	$report_file = get_post_meta( $post->ID, '_cccm_report_file', true );
	$report_category = get_post_meta( $post->ID, '_cccm_report_category', true );
	$report_date = get_post_meta( $post->ID, '_cccm_report_date', true );
	$file_size = get_post_meta( $post->ID, '_cccm_file_size', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="cccm_report_file"><?php _e( 'Report File', 'cccm-somalia' ); ?></label></th>
			<td>
				<input type="url" id="cccm_report_file" name="cccm_report_file" value="<?php echo esc_attr( $report_file ); ?>" class="regular-text" />
				<button type="button" class="button" onclick="openMediaUploader()"><?php _e( 'Upload File', 'cccm-somalia' ); ?></button>
				<p class="description"><?php _e( 'Upload PDF, Excel, or ZIP file', 'cccm-somalia' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="cccm_report_category"><?php _e( 'Report Category', 'cccm-somalia' ); ?></label></th>
			<td>
				<select id="cccm_report_category" name="cccm_report_category">
					<option value=""><?php _e( 'Select Category', 'cccm-somalia' ); ?></option>
					<option value="monthly" <?php selected( $report_category, 'monthly' ); ?>><?php _e( 'Monthly', 'cccm-somalia' ); ?></option>
					<option value="quarterly" <?php selected( $report_category, 'quarterly' ); ?>><?php _e( 'Quarterly', 'cccm-somalia' ); ?></option>
					<option value="annual" <?php selected( $report_category, 'annual' ); ?>><?php _e( 'Annual', 'cccm-somalia' ); ?></option>
					<option value="thematic" <?php selected( $report_category, 'thematic' ); ?>><?php _e( 'Thematic', 'cccm-somalia' ); ?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="cccm_report_date"><?php _e( 'Report Date', 'cccm-somalia' ); ?></label></th>
			<td>
				<input type="date" id="cccm_report_date" name="cccm_report_date" value="<?php echo esc_attr( $report_date ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="cccm_file_size"><?php _e( 'File Size', 'cccm-somalia' ); ?></label></th>
			<td>
				<input type="text" id="cccm_file_size" name="cccm_file_size" value="<?php echo esc_attr( $file_size ); ?>" class="regular-text" readonly />
				<p class="description"><?php _e( 'Automatically calculated on file upload', 'cccm-somalia' ); ?></p>
			</td>
		</tr>
	</table>
	
	<script>
	function openMediaUploader() {
		var mediaUploader = wp.media({
			title: 'Select Report File',
			button: { text: 'Use this file' },
			multiple: false,
			library: { type: ['application/pdf', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'] }
		});
		
		mediaUploader.on('select', function() {
			var attachment = mediaUploader.state().get('selection').first().toJSON();
			document.getElementById('cccm_report_file').value = attachment.url;
			document.getElementById('cccm_file_size').value = formatFileSize(attachment.filesizeInBytes);
		});
		
		mediaUploader.open();
	}
	
	function formatFileSize(bytes) {
		if (bytes === 0) return '0 Bytes';
		var k = 1024;
		var sizes = ['Bytes', 'KB', 'MB', 'GB'];
		var i = Math.floor(Math.log(bytes) / Math.log(k));
		return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
	}
	</script>
	<?php
}

function cccm_save_report_details( $post_id ) {
	if ( ! isset( $_POST['cccm_report_details_nonce'] ) || ! wp_verify_nonce( $_POST['cccm_report_details_nonce'], 'cccm_report_details' ) ) {
		return;
	}
	
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	
	$fields = [ 'cccm_report_file', 'cccm_report_category', 'cccm_report_date', 'cccm_file_size' ];
	
	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
		}
	}
}
add_action( 'save_post', 'cccm_save_report_details' );

/** Custom Fields for Dashboards */
function cccm_add_dashboard_meta_boxes() {
	add_meta_box(
		'cccm_dashboard_details',
		__( 'Dashboard Details', 'cccm-somalia' ),
		'cccm_dashboard_details_callback',
		'cccm_dashboard',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'cccm_add_dashboard_meta_boxes' );

function cccm_dashboard_details_callback( $post ) {
	wp_nonce_field( 'cccm_dashboard_details', 'cccm_dashboard_details_nonce' );
	
	$dashboard_url = get_post_meta( $post->ID, '_cccm_dashboard_url', true );
	$dashboard_type = get_post_meta( $post->ID, '_cccm_dashboard_type', true );
	$iframe_height = get_post_meta( $post->ID, '_cccm_iframe_height', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="cccm_dashboard_url"><?php _e( 'Dashboard URL', 'cccm-somalia' ); ?></label></th>
			<td>
				<input type="url" id="cccm_dashboard_url" name="cccm_dashboard_url" value="<?php echo esc_attr( $dashboard_url ); ?>" class="regular-text" required />
				<p class="description"><?php _e( 'Enter the embed URL for Power BI, R Shiny, or ArcGIS dashboard', 'cccm-somalia' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="cccm_dashboard_type"><?php _e( 'Dashboard Type', 'cccm-somalia' ); ?></label></th>
			<td>
				<select id="cccm_dashboard_type" name="cccm_dashboard_type">
					<option value=""><?php _e( 'Select Type', 'cccm-somalia' ); ?></option>
					<option value="powerbi" <?php selected( $dashboard_type, 'powerbi' ); ?>><?php _e( 'Power BI', 'cccm-somalia' ); ?></option>
					<option value="rshiny" <?php selected( $dashboard_type, 'rshiny' ); ?>><?php _e( 'R Shiny', 'cccm-somalia' ); ?></option>
					<option value="arcgis" <?php selected( $dashboard_type, 'arcgis' ); ?>><?php _e( 'ArcGIS', 'cccm-somalia' ); ?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="cccm_iframe_height"><?php _e( 'Iframe Height', 'cccm-somalia' ); ?></label></th>
			<td>
				<input type="number" id="cccm_iframe_height" name="cccm_iframe_height" value="<?php echo esc_attr( $iframe_height ?: '600' ); ?>" min="300" max="1200" />
				<p class="description"><?php _e( 'Height in pixels (default: 600)', 'cccm-somalia' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}

function cccm_save_dashboard_details( $post_id ) {
	if ( ! isset( $_POST['cccm_dashboard_details_nonce'] ) || ! wp_verify_nonce( $_POST['cccm_dashboard_details_nonce'], 'cccm_dashboard_details' ) ) {
		return;
	}
	
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	
	$fields = [ 'cccm_dashboard_url', 'cccm_dashboard_type', 'cccm_iframe_height' ];
	
	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
		}
	}
}
add_action( 'save_post', 'cccm_save_dashboard_details' );

/** Custom Fields for Updates */
function cccm_add_update_meta_boxes() {
	add_meta_box(
		'cccm_update_details',
		__( 'Update Details', 'cccm-somalia' ),
		'cccm_update_details_callback',
		'cccm_update',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'cccm_add_update_meta_boxes' );

function cccm_update_details_callback( $post ) {
	wp_nonce_field( 'cccm_update_details', 'cccm_update_details_nonce' );
	
	$update_priority = get_post_meta( $post->ID, '_cccm_update_priority', true );
	$meeting_minutes = get_post_meta( $post->ID, '_cccm_meeting_minutes', true );
	$attachments = get_post_meta( $post->ID, '_cccm_attachments', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="cccm_update_priority"><?php _e( 'Priority Level', 'cccm-somalia' ); ?></label></th>
			<td>
				<select id="cccm_update_priority" name="cccm_update_priority">
					<option value="normal" <?php selected( $update_priority, 'normal' ); ?>><?php _e( 'Normal', 'cccm-somalia' ); ?></option>
					<option value="high" <?php selected( $update_priority, 'high' ); ?>><?php _e( 'High', 'cccm-somalia' ); ?></option>
					<option value="urgent" <?php selected( $update_priority, 'urgent' ); ?>><?php _e( 'Urgent', 'cccm-somalia' ); ?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="cccm_meeting_minutes"><?php _e( 'Meeting Minutes File', 'cccm-somalia' ); ?></label></th>
			<td>
				<input type="url" id="cccm_meeting_minutes" name="cccm_meeting_minutes" value="<?php echo esc_attr( $meeting_minutes ); ?>" class="regular-text" />
				<button type="button" class="button" onclick="openMinutesUploader()"><?php _e( 'Upload Minutes', 'cccm-somalia' ); ?></button>
			</td>
		</tr>
		<tr>
			<th><label for="cccm_attachments"><?php _e( 'Additional Attachments', 'cccm-somalia' ); ?></label></th>
			<td>
				<textarea id="cccm_attachments" name="cccm_attachments" rows="3" class="large-text"><?php echo esc_textarea( $attachments ); ?></textarea>
				<p class="description"><?php _e( 'One URL per line for additional files', 'cccm-somalia' ); ?></p>
			</td>
		</tr>
	</table>
	
	<script>
	function openMinutesUploader() {
		var mediaUploader = wp.media({
			title: 'Select Meeting Minutes File',
			button: { text: 'Use this file' },
			multiple: false
		});
		
		mediaUploader.on('select', function() {
			var attachment = mediaUploader.state().get('selection').first().toJSON();
			document.getElementById('cccm_meeting_minutes').value = attachment.url;
		});
		
		mediaUploader.open();
	}
	</script>
	<?php
}

function cccm_save_update_details( $post_id ) {
	if ( ! isset( $_POST['cccm_update_details_nonce'] ) || ! wp_verify_nonce( $_POST['cccm_update_details_nonce'], 'cccm_update_details' ) ) {
		return;
	}
	
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	
	$fields = [ 'cccm_update_priority', 'cccm_meeting_minutes', 'cccm_attachments' ];
	
	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
		}
	}
}
add_action( 'save_post', 'cccm_save_update_details' );

/** Enqueue media uploader scripts in admin */
function cccm_admin_scripts( $hook ) {
	if ( 'post.php' === $hook || 'post-new.php' === $hook ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'cccm_admin_scripts' );/*
* File Upload Security and Validation */
function cccm_upload_file_security() {
	// Increase upload limits for reports
	@ini_set( 'upload_max_size', '50M' );
	@ini_set( 'post_max_size', '50M' );
	@ini_set( 'max_execution_time', 300 );
}
add_action( 'init', 'cccm_upload_file_security' );

/** Custom upload directory for reports */
function cccm_custom_upload_dir( $dir ) {
	if ( isset( $_POST['post_id'] ) ) {
		$post_id = intval( $_POST['post_id'] );
		$post = get_post( $post_id );
		
		if ( $post && $post->post_type === 'cccm_report' ) {
			$custom_dir = '/cccm-reports/' . date( 'Y' ) . '/' . date( 'm' );
			
			return array(
				'path'   => $dir['basedir'] . $custom_dir,
				'url'    => $dir['baseurl'] . $custom_dir,
				'subdir' => $custom_dir,
			) + $dir;
		}
	}
	
	return $dir;
}
add_filter( 'upload_dir', 'cccm_custom_upload_dir' );

/** File type validation for reports */
function cccm_validate_file_upload( $file ) {
	$allowed_types = array(
		'pdf'  => 'application/pdf',
		'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
		'xls'  => 'application/vnd.ms-excel',
		'zip'  => 'application/zip',
	);
	
	$file_type = wp_check_filetype( $file['name'] );
	$mime_type = $file['type'];
	
	if ( ! in_array( $mime_type, $allowed_types ) ) {
		$file['error'] = __( 'File type not allowed. Please upload PDF, Excel, or ZIP files only.', 'cccm-somalia' );
	}
	
	// Check file size (50MB limit)
	$max_size = 50 * 1024 * 1024; // 50MB in bytes
	if ( $file['size'] > $max_size ) {
		$file['error'] = __( 'File size too large. Maximum allowed size is 50MB.', 'cccm-somalia' );
	}
	
	return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'cccm_validate_file_upload' );

/** AJAX handler for file upload */
function cccm_ajax_upload_report_file() {
	// Verify nonce
	if ( ! wp_verify_nonce( $_POST['nonce'], 'cccm_upload_file' ) ) {
		wp_die( __( 'Security check failed.', 'cccm-somalia' ) );
	}
	
	// Check user permissions
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_die( __( 'You do not have permission to upload files.', 'cccm-somalia' ) );
	}
	
	// Handle file upload
	if ( ! empty( $_FILES['report_file'] ) ) {
		require_once( ABSPATH . 'wp-admin/includes/file.php' );
		
		$uploaded_file = wp_handle_upload( $_FILES['report_file'], array( 'test_form' => false ) );
		
		if ( isset( $uploaded_file['error'] ) ) {
			wp_send_json_error( array( 'message' => $uploaded_file['error'] ) );
		}
		
		// Create attachment
		$attachment = array(
			'post_mime_type' => $uploaded_file['type'],
			'post_title'     => sanitize_file_name( $_FILES['report_file']['name'] ),
			'post_content'   => '',
			'post_status'    => 'inherit'
		);
		
		$attachment_id = wp_insert_attachment( $attachment, $uploaded_file['file'] );
		
		if ( is_wp_error( $attachment_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Failed to create attachment.', 'cccm-somalia' ) ) );
		}
		
		// Generate attachment metadata
		require_once( ABSPATH . 'wp-admin/includes/image.php' );
		$attachment_data = wp_generate_attachment_metadata( $attachment_id, $uploaded_file['file'] );
		wp_update_attachment_metadata( $attachment_id, $attachment_data );
		
		// Return success response
		wp_send_json_success( array(
			'attachment_id' => $attachment_id,
			'url'           => $uploaded_file['url'],
			'file_size'     => size_format( filesize( $uploaded_file['file'] ) ),
			'file_type'     => pathinfo( $uploaded_file['file'], PATHINFO_EXTENSION ),
		) );
	}
	
	wp_send_json_error( array( 'message' => __( 'No file uploaded.', 'cccm-somalia' ) ) );
}
add_action( 'wp_ajax_cccm_upload_report_file', 'cccm_ajax_upload_report_file' );

/** Enhanced report meta box with drag-and-drop upload */
function cccm_enhanced_report_meta_box( $post ) {
	wp_nonce_field( 'cccm_report_details', 'cccm_report_details_nonce' );
	
	$report_file = get_post_meta( $post->ID, '_cccm_report_file', true );
	$report_category = get_post_meta( $post->ID, '_cccm_report_category', true );
	$report_date = get_post_meta( $post->ID, '_cccm_report_date', true );
	$file_size = get_post_meta( $post->ID, '_cccm_file_size', true );
	$attachment_id = get_post_meta( $post->ID, '_cccm_attachment_id', true );
	?>
	
	<div class="cccm-upload-container">
		
		<!-- File Upload Area -->
		<div class="upload-section">
			<h4><?php _e( 'Report File', 'cccm-somalia' ); ?></h4>
			
			<div id="cccm-drop-zone" class="drop-zone <?php echo $report_file ? 'has-file' : ''; ?>">
				<div class="drop-zone-content">
					<?php if ( $report_file ) : ?>
						<div class="file-preview">
							<div class="file-icon">
								<?php
								$file_ext = pathinfo( $report_file, PATHINFO_EXTENSION );
								echo cccm_get_file_icon( $file_ext );
								?>
							</div>
							<div class="file-info">
								<strong><?php echo basename( $report_file ); ?></strong>
								<?php if ( $file_size ) : ?>
									<span class="file-size"><?php echo esc_html( $file_size ); ?></span>
								<?php endif; ?>
							</div>
							<button type="button" class="remove-file-btn" onclick="removeReportFile()">×</button>
						</div>
					<?php else : ?>
						<div class="upload-prompt">
							<div class="upload-icon">📁</div>
							<p><strong><?php _e( 'Drop your file here or click to browse', 'cccm-somalia' ); ?></strong></p>
							<p class="upload-note"><?php _e( 'Supported formats: PDF, Excel (.xlsx, .xls), ZIP | Max size: 50MB', 'cccm-somalia' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
				<input type="file" id="cccm-file-input" accept=".pdf,.xlsx,.xls,.zip" style="display: none;">
				<input type="hidden" id="cccm_report_file" name="cccm_report_file" value="<?php echo esc_attr( $report_file ); ?>">
				<input type="hidden" id="cccm_attachment_id" name="cccm_attachment_id" value="<?php echo esc_attr( $attachment_id ); ?>">
			</div>
			
			<div class="upload-progress" id="upload-progress" style="display: none;">
				<div class="progress-bar">
					<div class="progress-fill"></div>
				</div>
				<span class="progress-text">Uploading...</span>
			</div>
		</div>
		
		<!-- Report Details -->
		<div class="details-section">
			<table class="form-table">
				<tr>
					<th><label for="cccm_report_category"><?php _e( 'Report Category', 'cccm-somalia' ); ?></label></th>
					<td>
						<select id="cccm_report_category" name="cccm_report_category" required>
							<option value=""><?php _e( 'Select Category', 'cccm-somalia' ); ?></option>
							<option value="monthly" <?php selected( $report_category, 'monthly' ); ?>><?php _e( 'Monthly', 'cccm-somalia' ); ?></option>
							<option value="quarterly" <?php selected( $report_category, 'quarterly' ); ?>><?php _e( 'Quarterly', 'cccm-somalia' ); ?></option>
							<option value="annual" <?php selected( $report_category, 'annual' ); ?>><?php _e( 'Annual', 'cccm-somalia' ); ?></option>
							<option value="thematic" <?php selected( $report_category, 'thematic' ); ?>><?php _e( 'Thematic', 'cccm-somalia' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th><label for="cccm_report_date"><?php _e( 'Report Date', 'cccm-somalia' ); ?></label></th>
					<td>
						<input type="date" id="cccm_report_date" name="cccm_report_date" value="<?php echo esc_attr( $report_date ); ?>" required>
					</td>
				</tr>
				<tr>
					<th><label for="cccm_file_size"><?php _e( 'File Size', 'cccm-somalia' ); ?></label></th>
					<td>
						<input type="text" id="cccm_file_size" name="cccm_file_size" value="<?php echo esc_attr( $file_size ); ?>" readonly>
						<p class="description"><?php _e( 'Automatically calculated on file upload', 'cccm-somalia' ); ?></p>
					</td>
				</tr>
			</table>
		</div>
		
	</div>
	
	<style>
	.cccm-upload-container {
		max-width: 100%;
	}
	
	.upload-section {
		margin-bottom: 2rem;
	}
	
	.drop-zone {
		border: 2px dashed #ddd;
		border-radius: 8px;
		padding: 2rem;
		text-align: center;
		cursor: pointer;
		transition: all 0.3s ease;
		background: #fafafa;
	}
	
	.drop-zone:hover {
		border-color: #0073aa;
		background: #f0f8ff;
	}
	
	.drop-zone.dragover {
		border-color: #0073aa;
		background: #e6f3ff;
	}
	
	.drop-zone.has-file {
		border-color: #46b450;
		background: #f0fff0;
	}
	
	.upload-prompt {
		color: #666;
	}
	
	.upload-icon {
		font-size: 3rem;
		margin-bottom: 1rem;
	}
	
	.upload-note {
		font-size: 0.9rem;
		color: #999;
	}
	
	.file-preview {
		display: flex;
		align-items: center;
		gap: 1rem;
		background: white;
		padding: 1rem;
		border-radius: 6px;
		position: relative;
	}
	
	.file-icon {
		font-size: 2rem;
	}
	
	.file-info {
		flex: 1;
		text-align: left;
	}
	
	.file-size {
		display: block;
		color: #666;
		font-size: 0.9rem;
	}
	
	.remove-file-btn {
		position: absolute;
		top: -5px;
		right: -5px;
		background: #dc3232;
		color: white;
		border: none;
		border-radius: 50%;
		width: 24px;
		height: 24px;
		cursor: pointer;
		font-size: 16px;
		line-height: 1;
	}
	
	.upload-progress {
		margin-top: 1rem;
	}
	
	.progress-bar {
		width: 100%;
		height: 8px;
		background: #ddd;
		border-radius: 4px;
		overflow: hidden;
	}
	
	.progress-fill {
		height: 100%;
		background: #0073aa;
		width: 0%;
		transition: width 0.3s ease;
	}
	
	.progress-text {
		display: block;
		margin-top: 0.5rem;
		font-size: 0.9rem;
		color: #666;
	}
	</style>
	
	<script>
	jQuery(document).ready(function($) {
		const dropZone = $('#cccm-drop-zone');
		const fileInput = $('#cccm-file-input');
		const progressContainer = $('#upload-progress');
		const progressFill = $('.progress-fill');
		const progressText = $('.progress-text');
		
		// Click to browse
		dropZone.on('click', function() {
			if (!$(this).hasClass('has-file')) {
				fileInput.click();
			}
		});
		
		// Drag and drop events
		dropZone.on('dragover dragenter', function(e) {
			e.preventDefault();
			e.stopPropagation();
			$(this).addClass('dragover');
		});
		
		dropZone.on('dragleave dragend', function(e) {
			e.preventDefault();
			e.stopPropagation();
			$(this).removeClass('dragover');
		});
		
		dropZone.on('drop', function(e) {
			e.preventDefault();
			e.stopPropagation();
			$(this).removeClass('dragover');
			
			const files = e.originalEvent.dataTransfer.files;
			if (files.length > 0) {
				handleFileUpload(files[0]);
			}
		});
		
		// File input change
		fileInput.on('change', function() {
			if (this.files.length > 0) {
				handleFileUpload(this.files[0]);
			}
		});
		
		function handleFileUpload(file) {
			// Validate file type
			const allowedTypes = ['application/pdf', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'application/zip'];
			if (!allowedTypes.includes(file.type)) {
				alert('<?php _e( "File type not allowed. Please upload PDF, Excel, or ZIP files only.", "cccm-somalia" ); ?>');
				return;
			}
			
			// Validate file size (50MB)
			if (file.size > 50 * 1024 * 1024) {
				alert('<?php _e( "File size too large. Maximum allowed size is 50MB.", "cccm-somalia" ); ?>');
				return;
			}
			
			// Prepare form data
			const formData = new FormData();
			formData.append('action', 'cccm_upload_report_file');
			formData.append('report_file', file);
			formData.append('post_id', <?php echo $post->ID; ?>);
			formData.append('nonce', '<?php echo wp_create_nonce( "cccm_upload_file" ); ?>');
			
			// Show progress
			progressContainer.show();
			progressText.text('<?php _e( "Uploading...", "cccm-somalia" ); ?>');
			
			// Upload file
			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				xhr: function() {
					const xhr = new window.XMLHttpRequest();
					xhr.upload.addEventListener('progress', function(e) {
						if (e.lengthComputable) {
							const percentComplete = (e.loaded / e.total) * 100;
							progressFill.css('width', percentComplete + '%');
						}
					});
					return xhr;
				},
				success: function(response) {
					if (response.success) {
						// Update form fields
						$('#cccm_report_file').val(response.data.url);
						$('#cccm_attachment_id').val(response.data.attachment_id);
						$('#cccm_file_size').val(response.data.file_size);
						
						// Update UI
						updateFilePreview(file.name, response.data.file_size, response.data.file_type);
						dropZone.addClass('has-file');
						
						progressText.text('<?php _e( "Upload complete!", "cccm-somalia" ); ?>');
						setTimeout(function() {
							progressContainer.hide();
							progressFill.css('width', '0%');
						}, 2000);
					} else {
						alert('<?php _e( "Upload failed: ", "cccm-somalia" ); ?>' + response.data.message);
						progressContainer.hide();
					}
				},
				error: function() {
					alert('<?php _e( "Upload failed. Please try again.", "cccm-somalia" ); ?>');
					progressContainer.hide();
				}
			});
		}
		
		function updateFilePreview(fileName, fileSize, fileType) {
			const fileIcon = getFileIcon(fileType);
			const previewHtml = `
				<div class="file-preview">
					<div class="file-icon">${fileIcon}</div>
					<div class="file-info">
						<strong>${fileName}</strong>
						<span class="file-size">${fileSize}</span>
					</div>
					<button type="button" class="remove-file-btn" onclick="removeReportFile()">×</button>
				</div>
			`;
			dropZone.find('.drop-zone-content').html(previewHtml);
		}
		
		function getFileIcon(fileType) {
			switch(fileType.toLowerCase()) {
				case 'pdf': return '📄';
				case 'xlsx':
				case 'xls': return '📊';
				case 'zip': return '🗜️';
				default: return '📁';
			}
		}
	});
	
	function removeReportFile() {
		if (confirm('<?php _e( "Are you sure you want to remove this file?", "cccm-somalia" ); ?>')) {
			jQuery('#cccm_report_file').val('');
			jQuery('#cccm_attachment_id').val('');
			jQuery('#cccm_file_size').val('');
			
			const dropZone = jQuery('#cccm-drop-zone');
			dropZone.removeClass('has-file');
			dropZone.find('.drop-zone-content').html(`
				<div class="upload-prompt">
					<div class="upload-icon">📁</div>
					<p><strong><?php _e( "Drop your file here or click to browse", "cccm-somalia" ); ?></strong></p>
					<p class="upload-note"><?php _e( "Supported formats: PDF, Excel (.xlsx, .xls), ZIP | Max size: 50MB", "cccm-somalia" ); ?></p>
				</div>
			`);
		}
	}
	</script>
	<?php
}

/** Helper function to get file icon */
function cccm_get_file_icon( $file_ext ) {
	switch ( strtolower( $file_ext ) ) {
		case 'pdf':
			return '📄';
		case 'xlsx':
		case 'xls':
			return '📊';
		case 'zip':
			return '🗜️';
		default:
			return '📁';
	}
}

/** Replace the default report meta box with enhanced version */
function cccm_replace_report_meta_box() {
	remove_meta_box( 'cccm_report_details', 'cccm_report', 'normal' );
	add_meta_box(
		'cccm_enhanced_report_details',
		__( 'Report Details & File Upload', 'cccm-somalia' ),
		'cccm_enhanced_report_meta_box',
		'cccm_report',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'cccm_replace_report_meta_box', 20 );/
** Create download tracking table on theme activation */
function cccm_create_download_tracking_table() {
	global $wpdb;
	
	$table_name = $wpdb->prefix . 'cccm_download_tracking';
	
	$charset_collate = $wpdb->get_charset_collate();
	
	$sql = "CREATE TABLE $table_name (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		post_id bigint(20) NOT NULL,
		file_url varchar(500) NOT NULL,
		file_name varchar(255) NOT NULL,
		file_type varchar(10) NOT NULL,
		user_ip varchar(45) NOT NULL,
		user_agent text NOT NULL,
		referer varchar(500) DEFAULT '',
		download_date datetime DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id),
		KEY post_id (post_id),
		KEY download_date (download_date),
		KEY file_type (file_type)
	) $charset_collate;";
	
	require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
	dbDelta( $sql );
}
add_action( 'after_switch_theme', 'cccm_create_download_tracking_table' );

/** AJAX handler for download tracking */
function cccm_track_download() {
	// Verify nonce
	if ( ! wp_verify_nonce( $_POST['nonce'], 'cccm_track_download' ) ) {
		wp_send_json_error( array( 'message' => 'Security check failed.' ) );
	}
	
	global $wpdb;
	
	$post_id = intval( $_POST['post_id'] );
	$file_url = esc_url_raw( $_POST['file_url'] );
	$file_name = sanitize_text_field( $_POST['file_name'] );
	
	// Get file type from URL
	$file_type = strtolower( pathinfo( $file_url, PATHINFO_EXTENSION ) );
	
	// Get user information
	$user_ip = cccm_get_user_ip();
	$user_agent = sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] );
	$referer = isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( $_SERVER['HTTP_REFERER'] ) : '';
	
	// Insert tracking record
	$table_name = $wpdb->prefix . 'cccm_download_tracking';
	
	$result = $wpdb->insert(
		$table_name,
		array(
			'post_id'       => $post_id,
			'file_url'      => $file_url,
			'file_name'     => $file_name,
			'file_type'     => $file_type,
			'user_ip'       => $user_ip,
			'user_agent'    => $user_agent,
			'referer'       => $referer,
			'download_date' => current_time( 'mysql' ),
		),
		array( '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
	);
	
	if ( $result !== false ) {
		// Update post meta with download count
		$current_count = get_post_meta( $post_id, '_cccm_download_count', true );
		$new_count = intval( $current_count ) + 1;
		update_post_meta( $post_id, '_cccm_download_count', $new_count );
		
		wp_send_json_success( array( 
			'message' => 'Download tracked successfully.',
			'count' => $new_count 
		) );
	} else {
		wp_send_json_error( array( 'message' => 'Failed to track download.' ) );
	}
}
add_action( 'wp_ajax_cccm_track_download', 'cccm_track_download' );
add_action( 'wp_ajax_nopriv_cccm_track_download', 'cccm_track_download' );

/** Get user IP address */
function cccm_get_user_ip() {
	$ip_keys = array( 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' );
	
	foreach ( $ip_keys as $key ) {
		if ( array_key_exists( $key, $_SERVER ) === true ) {
			foreach ( explode( ',', $_SERVER[ $key ] ) as $ip ) {
				$ip = trim( $ip );
				
				if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) !== false ) {
					return $ip;
				}
			}
		}
	}
	
	return isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
}

/** Enqueue download tracking script */
function cccm_enqueue_download_tracking() {
	wp_localize_script( 'cccm-main', 'cccm_ajax', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'cccm_track_download' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'cccm_enqueue_download_tracking' );

/** Admin dashboard for download analytics */
function cccm_add_download_analytics_menu() {
	add_submenu_page(
		'edit.php?post_type=cccm_report',
		__( 'Download Analytics', 'cccm-somalia' ),
		__( 'Analytics', 'cccm-somalia' ),
		'manage_options',
		'cccm-download-analytics',
		'cccm_download_analytics_page'
	);
}
add_action( 'admin_menu', 'cccm_add_download_analytics_menu' );

/** Download analytics page */
function cccm_download_analytics_page() {
	global $wpdb;
	
	$table_name = $wpdb->prefix . 'cccm_download_tracking';
	
	// Get date range from query params
	$start_date = isset( $_GET['start_date'] ) ? sanitize_text_field( $_GET['start_date'] ) : date( 'Y-m-01' );
	$end_date = isset( $_GET['end_date'] ) ? sanitize_text_field( $_GET['end_date'] ) : date( 'Y-m-d' );
	
	// Total downloads
	$total_downloads = $wpdb->get_var( $wpdb->prepare(
		"SELECT COUNT(*) FROM $table_name WHERE download_date BETWEEN %s AND %s",
		$start_date . ' 00:00:00',
		$end_date . ' 23:59:59'
	) );
	
	// Downloads by file type
	$downloads_by_type = $wpdb->get_results( $wpdb->prepare(
		"SELECT file_type, COUNT(*) as count FROM $table_name 
		WHERE download_date BETWEEN %s AND %s 
		GROUP BY file_type ORDER BY count DESC",
		$start_date . ' 00:00:00',
		$end_date . ' 23:59:59'
	) );
	
	// Top downloaded reports
	$top_reports = $wpdb->get_results( $wpdb->prepare(
		"SELECT p.post_title, COUNT(*) as downloads, dt.post_id
		FROM $table_name dt
		JOIN {$wpdb->posts} p ON dt.post_id = p.ID
		WHERE dt.download_date BETWEEN %s AND %s
		GROUP BY dt.post_id
		ORDER BY downloads DESC
		LIMIT 10",
		$start_date . ' 00:00:00',
		$end_date . ' 23:59:59'
	) );
	
	// Downloads by day (last 30 days)
	$daily_downloads = $wpdb->get_results( $wpdb->prepare(
		"SELECT DATE(download_date) as date, COUNT(*) as count
		FROM $table_name
		WHERE download_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
		GROUP BY DATE(download_date)
		ORDER BY date ASC"
	) );
	
	?>
	<div class="wrap">
		<h1><?php _e( 'Download Analytics', 'cccm-somalia' ); ?></h1>
		
		<!-- Date Range Filter -->
		<div class="analytics-filters">
			<form method="get" action="">
				<input type="hidden" name="post_type" value="cccm_report">
				<input type="hidden" name="page" value="cccm-download-analytics">
				
				<label for="start_date"><?php _e( 'Start Date:', 'cccm-somalia' ); ?></label>
				<input type="date" id="start_date" name="start_date" value="<?php echo esc_attr( $start_date ); ?>">
				
				<label for="end_date"><?php _e( 'End Date:', 'cccm-somalia' ); ?></label>
				<input type="date" id="end_date" name="end_date" value="<?php echo esc_attr( $end_date ); ?>">
				
				<input type="submit" class="button" value="<?php _e( 'Filter', 'cccm-somalia' ); ?>">
			</form>
		</div>
		
		<!-- Analytics Cards -->
		<div class="analytics-cards">
			<div class="analytics-card">
				<h3><?php _e( 'Total Downloads', 'cccm-somalia' ); ?></h3>
				<div class="analytics-number"><?php echo number_format( $total_downloads ); ?></div>
				<div class="analytics-period"><?php echo date( 'M j', strtotime( $start_date ) ) . ' - ' . date( 'M j, Y', strtotime( $end_date ) ); ?></div>
			</div>
		</div>
		
		<!-- Charts and Tables -->
		<div class="analytics-content">
			
			<!-- Downloads by File Type -->
			<div class="analytics-section">
				<h3><?php _e( 'Downloads by File Type', 'cccm-somalia' ); ?></h3>
				<table class="wp-list-table widefat fixed striped">
					<thead>
						<tr>
							<th><?php _e( 'File Type', 'cccm-somalia' ); ?></th>
							<th><?php _e( 'Downloads', 'cccm-somalia' ); ?></th>
							<th><?php _e( 'Percentage', 'cccm-somalia' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $downloads_by_type as $type ) : ?>
							<tr>
								<td><?php echo strtoupper( esc_html( $type->file_type ) ); ?></td>
								<td><?php echo number_format( $type->count ); ?></td>
								<td><?php echo $total_downloads > 0 ? round( ( $type->count / $total_downloads ) * 100, 1 ) : 0; ?>%</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			
			<!-- Top Downloaded Reports -->
			<div class="analytics-section">
				<h3><?php _e( 'Top Downloaded Reports', 'cccm-somalia' ); ?></h3>
				<table class="wp-list-table widefat fixed striped">
					<thead>
						<tr>
							<th><?php _e( 'Report Title', 'cccm-somalia' ); ?></th>
							<th><?php _e( 'Downloads', 'cccm-somalia' ); ?></th>
							<th><?php _e( 'Actions', 'cccm-somalia' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $top_reports as $report ) : ?>
							<tr>
								<td>
									<strong><?php echo esc_html( $report->post_title ); ?></strong>
								</td>
								<td><?php echo number_format( $report->downloads ); ?></td>
								<td>
									<a href="<?php echo get_edit_post_link( $report->post_id ); ?>" class="button button-small">
										<?php _e( 'Edit', 'cccm-somalia' ); ?>
									</a>
									<a href="<?php echo get_permalink( $report->post_id ); ?>" class="button button-small" target="_blank">
										<?php _e( 'View', 'cccm-somalia' ); ?>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			
		</div>
		
	</div>
	
	<style>
	.analytics-filters {
		background: white;
		padding: 20px;
		margin: 20px 0;
		border: 1px solid #ccd0d4;
		border-radius: 4px;
	}
	
	.analytics-filters label {
		margin-right: 10px;
		font-weight: 600;
	}
	
	.analytics-filters input[type="date"] {
		margin-right: 20px;
	}
	
	.analytics-cards {
		display: flex;
		gap: 20px;
		margin: 20px 0;
	}
	
	.analytics-card {
		background: white;
		padding: 20px;
		border: 1px solid #ccd0d4;
		border-radius: 4px;
		text-align: center;
		min-width: 200px;
	}
	
	.analytics-card h3 {
		margin: 0 0 10px 0;
		color: #23282d;
	}
	
	.analytics-number {
		font-size: 2.5rem;
		font-weight: bold;
		color: #0073aa;
		margin: 10px 0;
	}
	
	.analytics-period {
		color: #666;
		font-size: 0.9rem;
	}
	
	.analytics-content {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 20px;
		margin-top: 20px;
	}
	
	.analytics-section {
		background: white;
		padding: 20px;
		border: 1px solid #ccd0d4;
		border-radius: 4px;
	}
	
	.analytics-section h3 {
		margin-top: 0;
		color: #23282d;
	}
	
	@media (max-width: 768px) {
		.analytics-content {
			grid-template-columns: 1fr;
		}
		
		.analytics-cards {
			flex-direction: column;
		}
	}
	</style>
	<?php
}

/** Add download count column to reports admin list */
function cccm_add_download_count_column( $columns ) {
	$columns['download_count'] = __( 'Downloads', 'cccm-somalia' );
	return $columns;
}
add_filter( 'manage_cccm_report_posts_columns', 'cccm_add_download_count_column' );

function cccm_display_download_count_column( $column, $post_id ) {
	if ( $column === 'download_count' ) {
		$count = get_post_meta( $post_id, '_cccm_download_count', true );
		echo $count ? number_format( intval( $count ) ) : '0';
	}
}
add_action( 'manage_cccm_report_posts_custom_column', 'cccm_display_download_count_column', 10, 2 );

/** Make download count column sortable */
function cccm_make_download_count_sortable( $columns ) {
	$columns['download_count'] = 'download_count';
	return $columns;
}
add_filter( 'manage_edit-cccm_report_sortable_columns', 'cccm_make_download_count_sortable' );

function cccm_sort_by_download_count( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	
	if ( 'download_count' === $query->get( 'orderby' ) ) {
		$query->set( 'meta_key', '_cccm_download_count' );
		$query->set( 'orderby', 'meta_value_num' );
	}
}
add_action( 'pre_get_posts', 'cccm_sort_by_download_count' );

/** Contact Form Handler */
function cccm_handle_contact_form() {
	// Verify nonce
	if (!wp_verify_nonce($_POST['contact_nonce'], 'cccm_contact_form')) {
		wp_send_json_error(array('message' => 'Security check failed.'));
	}
	
	// Sanitize form data
	$name = sanitize_text_field($_POST['contact_name']);
	$email = sanitize_email($_POST['contact_email']);
	$organization = sanitize_text_field($_POST['contact_organization']);
	$subject = sanitize_text_field($_POST['contact_subject']);
	$message = sanitize_textarea_field($_POST['contact_message']);
	$newsletter = isset($_POST['contact_newsletter']) ? 1 : 0;
	
	// Validate required fields
	if (empty($name) || empty($email) || empty($subject) || empty($message)) {
		wp_send_json_error(array('message' => 'Please fill in all required fields.'));
	}
	
	if (!is_email($email)) {
		wp_send_json_error(array('message' => 'Please enter a valid email address.'));
	}
	
	// Prepare email
	$to = get_option('admin_email');
	$email_subject = 'Contact Form: ' . $subject;
	$email_message = "New contact form submission:\n\n";
	$email_message .= "Name: " . $name . "\n";
	$email_message .= "Email: " . $email . "\n";
	$email_message .= "Organization: " . $organization . "\n";
	$email_message .= "Subject: " . $subject . "\n";
	$email_message .= "Newsletter: " . ($newsletter ? 'Yes' : 'No') . "\n\n";
	$email_message .= "Message:\n" . $message . "\n\n";
	$email_message .= "Submitted: " . current_time('mysql') . "\n";
	$email_message .= "IP Address: " . cccm_get_user_ip() . "\n";
	
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'From: ' . $name . ' <' . $email . '>',
		'Reply-To: ' . $email
	);
	
	// Send email
	$sent = wp_mail($to, $email_subject, $email_message, $headers);
	
	if ($sent) {
		// Store in database for tracking
		global $wpdb;
		$wpdb->insert(
			$wpdb->prefix . 'cccm_contacts',
			array(
				'name' => $name,
				'email' => $email,
				'organization' => $organization,
				'subject' => $subject,
				'message' => $message,
				'newsletter' => $newsletter,
				'ip_address' => cccm_get_user_ip(),
				'submitted_at' => current_time('mysql')
			),
			array('%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s')
		);
		
		wp_send_json_success(array('message' => 'Thank you for your message! We will get back to you within 24-48 hours.'));
	} else {
		wp_send_json_error(array('message' => 'Failed to send message. Please try again or contact us directly.'));
	}
}
add_action('wp_ajax_cccm_contact_form', 'cccm_handle_contact_form');
add_action('wp_ajax_nopriv_cccm_contact_form', 'cccm_handle_contact_form');

/** Create contacts table on theme activation */
function cccm_create_contacts_table() {
	global $wpdb;
	
	$table_name = $wpdb->prefix . 'cccm_contacts';
	
	$charset_collate = $wpdb->get_charset_collate();
	
	$sql = "CREATE TABLE $table_name (
		id mediumint(9) NOT NULL AUTO_INCREMENT,
		name tinytext NOT NULL,
		email varchar(100) NOT NULL,
		organization tinytext,
		subject varchar(200) NOT NULL,
		message text NOT NULL,
		newsletter tinyint(1) DEFAULT 0,
		ip_address varchar(45),
		submitted_at datetime DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id)
	) $charset_collate;";
	
	require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
	dbDelta($sql);
}
add_action('after_switch_theme', 'cccm_create_contacts_table');