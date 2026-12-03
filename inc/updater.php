<?php
/**
 * GitHub-powered theme updates.
 *
 * Adds an "Appearance → به‌روزرسانی قالب" screen where the repository,
 * branch and access token are stored. The screen checks GitHub on every
 * load and can install the latest commit with one click.
 *
 * @package Shahd_Hasti
 */

defined( 'ABSPATH' ) || exit;

define( 'SHAHD_UPDATE_PAGE', 'shahd-theme-update' );

/**
 * Current updater settings.
 *
 * @return array
 */
function shahd_update_settings() {
	return array(
		'repo'          => (string) get_option( 'shahd_update_repo', '' ),
		'branch'        => (string) ( get_option( 'shahd_update_branch', 'main' ) ? get_option( 'shahd_update_branch', 'main' ) : 'main' ),
		'token'         => (string) get_option( 'shahd_update_token', '' ),
		'installed_sha' => (string) get_option( 'shahd_update_installed_sha', '' ),
		'last_check'    => (int) get_option( 'shahd_update_last_check', 0 ),
		'last_update'   => (int) get_option( 'shahd_update_last_update', 0 ),
	);
}

/**
 * Update one updater option without autoloading it.
 *
 * @param string $key   Option name.
 * @param mixed  $value Value.
 */
function shahd_update_set_option( $key, $value ) {
	update_option( $key, $value, false );
}

/**
 * Normalise a GitHub repository URL to owner/name.
 *
 * @param string $repo Raw value.
 * @return string Normalised value or empty string.
 */
function shahd_update_normalize_repo( $repo ) {
	$repo = trim( (string) $repo );
	$repo = preg_replace( '#^https?://(www\.)?github\.com/#i', '', $repo );
	$repo = preg_replace( '#^git@github\.com:#i', '', $repo );
	$repo = preg_replace( '#\.git$#i', '', $repo );
	$repo = trim( $repo, '/ ' );

	if ( 1 !== substr_count( $repo, '/' ) ) {
		return '';
	}

	list( $owner, $name ) = explode( '/', $repo );
	if ( ! preg_match( '/^[A-Za-z0-9_.-]+$/', $owner ) || ! preg_match( '/^[A-Za-z0-9_.-]+$/', $name ) ) {
		return '';
	}

	return $owner . '/' . $name;
}

/**
 * Whether a branch name is safe to send to the API.
 *
 * @param string $branch Branch.
 * @return bool
 */
function shahd_update_valid_branch( $branch ) {
	return (bool) preg_match( '#^[A-Za-z0-9._/-]+$#', $branch );
}

/**
 * GitHub request headers.
 *
 * @param array  $settings Settings.
 * @param string $accept   Accept header.
 * @return array
 */
function shahd_update_headers( $settings, $accept = 'application/vnd.github+json' ) {
	$headers = array(
		'Accept'               => $accept,
		'User-Agent'           => 'Shahd-Hasti-Theme-Updater/1.0; ' . home_url( '/' ),
		'X-GitHub-Api-Version' => '2022-11-28',
	);

	if ( ! empty( $settings['token'] ) ) {
		$headers['Authorization'] = 'Bearer ' . $settings['token'];
	}

	return $headers;
}

/**
 * Convert GitHub API failures into a useful Persian message.
 *
 * @param int    $code HTTP status.
 * @param string $body Response body.
 * @return string
 */
function shahd_update_api_error( $code, $body ) {
	$data    = json_decode( $body, true );
	$message = is_array( $data ) && ! empty( $data['message'] ) ? $data['message'] : '';

	if ( 401 === $code ) {
		return 'توکن گیت‌هاب معتبر نیست یا منقضی شده است.';
	}
	if ( 403 === $code ) {
		if ( false !== stripos( $message, 'rate limit' ) ) {
			return 'سهمیهٔ درخواست‌های گیت‌هاب تمام شده است. کمی بعد دوباره تلاش کنید.';
		}
		return 'گیت‌هاب دسترسی را رد کرد. توکن باید دسترسی Contents: Read به این مخزن داشته باشد.';
	}
	if ( 404 === $code ) {
		return 'مخزن یا شاخه پیدا نشد. اگر مخزن خصوصی است، توکن و دسترسی آن را بررسی کنید.';
	}

	$suffix = $message ? ' — ' . $message : '';
	return 'خطای گیت‌هاب (کد ' . (int) $code . ')' . $suffix;
}

/**
 * Fetch the latest commit from the configured branch.
 *
 * @param array $settings Settings.
 * @return array|WP_Error
 */
function shahd_update_fetch_remote( $settings ) {
	$repo = shahd_update_normalize_repo( $settings['repo'] );
	if ( ! $repo ) {
		return new WP_Error( 'shahd_repo', 'آدرس مخزن گیت‌هاب معتبر نیست.' );
	}
	if ( ! shahd_update_valid_branch( $settings['branch'] ) ) {
		return new WP_Error( 'shahd_branch', 'نام شاخه معتبر نیست.' );
	}

	$url = 'https://api.github.com/repos/' . $repo . '/commits/' . rawurlencode( $settings['branch'] );

	$response = wp_remote_get(
		$url,
		array(
			'timeout'     => 20,
			'redirection' => 3,
			'headers'     => shahd_update_headers( $settings ),
		)
	);

	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'shahd_http', 'اتصال به گیت‌هاب برقرار نشد: ' . $response->get_error_message() );
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = wp_remote_retrieve_body( $response );

	if ( 200 !== $code ) {
		return new WP_Error( 'shahd_github', shahd_update_api_error( $code, $body ) );
	}

	$data = json_decode( $body, true );
	if ( empty( $data['sha'] ) ) {
		return new WP_Error( 'shahd_json', 'پاسخ گیت‌هاب قابل خواندن نبود.' );
	}

	$message = isset( $data['commit']['message'] ) ? trim( strtok( $data['commit']['message'], "\n" ) ) : '';
	if ( ! $message ) {
		$message = 'بدون پیام کامیت';
	}

	return array(
		'sha'       => sanitize_text_field( $data['sha'] ),
		'short_sha' => substr( sanitize_text_field( $data['sha'] ), 0, 7 ),
		'message'   => sanitize_text_field( $message ),
		'date'      => isset( $data['commit']['author']['date'] ) ? sanitize_text_field( $data['commit']['author']['date'] ) : '',
		'url'       => isset( $data['html_url'] ) ? esc_url_raw( $data['html_url'] ) : '',
		'author'    => isset( $data['author']['login'] ) ? sanitize_text_field( $data['author']['login'] ) : '',
	);
}

/**
 * Recursively find the folder that contains style.css in an extracted ZIP.
 *
 * @param string $dir   Directory.
 * @param int    $depth Current depth.
 * @return string|false
 */
function shahd_update_find_theme_root( $dir, $depth = 0 ) {
	if ( is_dir( $dir ) && file_exists( $dir . '/style.css' ) && file_exists( $dir . '/functions.php' ) ) {
		return $dir;
	}
	if ( $depth >= 3 ) {
		return false;
	}
	$children = glob( trailingslashit( $dir ) . '*', GLOB_ONLYDIR );
	foreach ( (array) $children as $child ) {
		$found = shahd_update_find_theme_root( $child, $depth + 1 );
		if ( $found ) {
			return $found;
		}
	}
	return false;
}

/**
 * Create a ZIP backup of the current theme.
 *
 * @param string $theme_dir   Theme directory.
 * @param string $sha         Remote commit being installed.
 * @param string $backup_root Optional backup root.
 * @return string|WP_Error Backup path.
 */
function shahd_update_backup_theme( $theme_dir, $sha, $backup_root = '' ) {
	if ( ! $backup_root ) {
		$uploads     = wp_upload_dir();
		$backup_root = trailingslashit( $uploads['basedir'] ) . 'shahd-theme-backups';
	}

	if ( ! wp_mkdir_p( $backup_root ) ) {
		return new WP_Error( 'shahd_backup_dir', 'ساخت پوشهٔ پشتیبان ممکن نشد.' );
	}

	// Keep the backup directory non-browsable on Apache and PHP.
	if ( ! file_exists( $backup_root . '/index.php' ) ) {
		file_put_contents( $backup_root . '/index.php', "<?php\n// Silence is golden.\n" );
	}
	if ( ! file_exists( $backup_root . '/.htaccess' ) ) {
		file_put_contents( $backup_root . '/.htaccess', "Require all denied\n" );
	}

	$file = trailingslashit( $backup_root ) . 'theme-backup-' . gmdate( 'Ymd-His' ) . '-' . substr( $sha, 0, 7 ) . '-' . wp_generate_password( 5, false, false ) . '.zip';

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $theme_dir, FilesystemIterator::SKIP_DOTS )
	);
	$files = array();
	foreach ( $iterator as $item ) {
		if ( ! $item->isFile() ) {
			continue;
		}
		$path     = $item->getPathname();
		$relative = ltrim( str_replace( $theme_dir, '', $path ), '/\\' );
		if ( preg_match( '#^(\.git|node_modules)(/|\\\\|$)#', $relative ) ) {
			continue;
		}
		$files[] = $path;
	}

	if ( class_exists( 'ZipArchive' ) ) {
		$zip = new ZipArchive();
		if ( true !== $zip->open( $file, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
			return new WP_Error( 'shahd_backup_open', 'ساخت فایل پشتیبان ممکن نشد.' );
		}
		foreach ( $files as $path ) {
			$relative = ltrim( str_replace( $theme_dir, '', $path ), '/\\' );
			$zip->addFile( $path, $relative );
		}
		if ( ! $zip->close() ) {
			return new WP_Error( 'shahd_backup_close', 'نوشتن فایل پشتیبان کامل نشد.' );
		}
	} else {
		// Fallback for hosts where the PHP zip extension is disabled.
		require_once ABSPATH . 'wp-admin/includes/class-pclzip.php';
		$archive = new PclZip( $file );
		$result  = $archive->create( $files, PCLZIP_OPT_REMOVE_PATH, $theme_dir );
		if ( 0 === $result ) {
			return new WP_Error( 'shahd_backup_pclzip', 'ساخت فایل پشتیبان با PclZip ممکن نشد: ' . $archive->errorInfo( true ) );
		}
	}

	return $file;
}

/**
 * Remove a temporary directory.
 *
 * @param string $dir Directory.
 */
function shahd_update_cleanup( $dir ) {
	global $wp_filesystem;
	if ( $dir && $wp_filesystem && is_dir( $dir ) ) {
		$wp_filesystem->delete( $dir, true );
	}
}

/**
 * Download a ZIP of the selected commit from GitHub.
 *
 * @param array  $settings Settings.
 * @param string $sha      Commit SHA.
 * @return string|WP_Error Temporary ZIP path.
 */
function shahd_update_download_package( $settings, $sha ) {
	$repo = shahd_update_normalize_repo( $settings['repo'] );
	if ( ! $repo ) {
		return new WP_Error( 'shahd_repo', 'آدرس مخزن گیت‌هاب معتبر نیست.' );
	}

	$url = 'https://api.github.com/repos/' . $repo . '/zipball/' . rawurlencode( $sha );

	$response = wp_remote_get(
		$url,
		array(
			'timeout'     => 90,
			'redirection' => 5,
			'headers'     => shahd_update_headers( $settings ),
		)
	);

	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'shahd_download', 'دریافت بستهٔ به‌روزرسانی ممکن نشد: ' . $response->get_error_message() );
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = wp_remote_retrieve_body( $response );

	if ( 200 !== $code ) {
		return new WP_Error( 'shahd_download', shahd_update_api_error( $code, $body ) );
	}

	if ( 0 !== strpos( $body, 'PK' ) ) {
		return new WP_Error( 'shahd_download', 'پاسخ گیت‌هاب بستهٔ ZIP معتبر نبود.' );
	}

	$tmp = wp_tempnam( 'shahd-theme-update.zip' );
	if ( ! $tmp || false === file_put_contents( $tmp, $body ) ) {
		return new WP_Error( 'shahd_temp', 'ذخیرهٔ فایل موقت به‌روزرسانی ممکن نشد.' );
	}

	return $tmp;
}

/**
 * Check PHP syntax in an extracted theme before installing it.
 *
 * @param string $dir Theme source directory.
 * @return true|WP_Error
 */
function shahd_update_validate_php( $dir ) {
	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS )
	);

	foreach ( $iterator as $file ) {
		if ( ! $file->isFile() || 'php' !== strtolower( $file->getExtension() ) ) {
			continue;
		}

		$relative = ltrim( str_replace( $dir, '', $file->getPathname() ), '/\\' );
		if ( preg_match( '#^(\.git|node_modules|vendor)(/|\\\\|$)#', $relative ) ) {
			continue;
		}

		$code = file_get_contents( $file->getPathname() ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		try {
			token_get_all( $code, TOKEN_PARSE );
		} catch ( ParseError $error ) {
			return new WP_Error(
				'shahd_php',
				'خطای PHP در فایل ' . $relative . ' بستهٔ جدید: ' . $error->getMessage()
			);
		}
	}

	return true;
}

/**
 * Verify that every file from the update package reached the theme folder.
 *
 * @param string $source    Extracted source theme.
 * @param string $theme_dir Target theme.
 * @return true|WP_Error
 */
function shahd_update_verify_copy( $source, $theme_dir ) {
	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $source, FilesystemIterator::SKIP_DOTS )
	);

	foreach ( $iterator as $file ) {
		if ( ! $file->isFile() ) {
			continue;
		}

		$relative = ltrim( str_replace( $source, '', $file->getPathname() ), '/\\' );
		if ( preg_match( '#^(\.git|\.github|node_modules)(/|\\\\|$)#', $relative ) ) {
			continue;
		}

		$target = trailingslashit( $theme_dir ) . $relative;
		if ( ! file_exists( $target ) || md5_file( $file->getPathname() ) !== md5_file( $target ) ) {
			return new WP_Error( 'shahd_verify', 'فایل ' . $relative . ' پس از کپی با بستهٔ اصلی مطابقت ندارد.' );
		}
	}

	return true;
}

/**
 * Restore a theme backup ZIP over the theme directory.
 *
 * @param string $backup    Backup ZIP path.
 * @param string $theme_dir Theme directory.
 * @return bool
 */
function shahd_update_restore_backup( $backup, $theme_dir ) {
	$result = unzip_file( $backup, $theme_dir );
	return ! is_wp_error( $result );
}

/**
 * Extract a downloaded theme ZIP over a theme directory.
 *
 * This is separated from the GitHub calls so it can be tested locally.
 *
 * @param string $zip_path    ZIP path.
 * @param string $sha         Commit SHA (used in backup name).
 * @param string $theme_dir   Optional target theme directory.
 * @param string $backup_root Optional backup root.
 * @return array|WP_Error
 */
function shahd_update_apply_package( $zip_path, $sha, $theme_dir = '', $backup_root = '' ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';

	$theme_dir = $theme_dir ? $theme_dir : get_template_directory();

	if ( 'direct' !== get_filesystem_method() ) {
		return new WP_Error( 'shahd_fs', 'دسترسی مستقیم به فایل‌ها ممکن نیست. روش فایل‌سیستم وردپرس باید Direct باشد.' );
	}
	if ( ! WP_Filesystem() ) {
		return new WP_Error( 'shahd_fs', 'راه‌اندازی فایل‌سیستم وردپرس ممکن نشد.' );
	}
	if ( ! is_dir( $theme_dir ) || ! is_writable( $theme_dir ) ) {
		return new WP_Error( 'shahd_writable', 'پوشهٔ قالب قابل نوشتن نیست.' );
	}

	global $wp_filesystem;
	$workdir = trailingslashit( get_temp_dir() ) . 'shahd-update-' . wp_generate_password( 10, false, false );

	if ( ! $wp_filesystem->mkdir( $workdir, FS_CHMOD_DIR ) ) {
		return new WP_Error( 'shahd_unzip_dir', 'ساخت پوشهٔ موقت باز کردن بسته ممکن نشد.' );
	}

	$unzipped = unzip_file( $zip_path, $workdir );
	if ( is_wp_error( $unzipped ) ) {
		shahd_update_cleanup( $workdir );
		return new WP_Error( 'shahd_unzip', 'باز کردن بستهٔ به‌روزرسانی ممکن نشد: ' . $unzipped->get_error_message() );
	}

	$source = shahd_update_find_theme_root( $workdir );
	if ( ! $source ) {
		shahd_update_cleanup( $workdir );
		return new WP_Error( 'shahd_structure', 'ساختار بستهٔ دریافتی قالب وردپرس نیست (style.css پیدا نشد).' );
	}

	$theme_data = get_file_data( $source . '/style.css', array( 'Name' => 'Theme Name' ) );
	if ( empty( $theme_data['Name'] ) ) {
		shahd_update_cleanup( $workdir );
		return new WP_Error( 'shahd_theme_data', 'فایل style.css بستهٔ دریافتی معتبر نیست.' );
	}

	$php_valid = shahd_update_validate_php( $source );
	if ( is_wp_error( $php_valid ) ) {
		shahd_update_cleanup( $workdir );
		return $php_valid;
	}

	$backup = shahd_update_backup_theme( $theme_dir, $sha, $backup_root );
	if ( is_wp_error( $backup ) ) {
		shahd_update_cleanup( $workdir );
		return $backup;
	}

	$copied = copy_dir( $source, $theme_dir, array( '.git', '.github', 'node_modules' ) );
	if ( is_wp_error( $copied ) || ! $copied ) {
		shahd_update_cleanup( $workdir );
		$message  = is_wp_error( $copied ) ? $copied->get_error_message() : 'کپی فایل‌ها ناقص ماند.';
		$restored = shahd_update_restore_backup( $backup, $theme_dir );
		$message .= $restored
			? ' فایل‌های قبلی از نسخهٔ پشتیبان بازیابی شدند.'
			: ' بازیابی خودکار ممکن نشد؛ لطفاً از فایل پشتیبان استفاده کنید.';
		return new WP_Error( 'shahd_copy', $message . ' پشتیبان: ' . $backup );
	}

	if ( ! file_exists( $theme_dir . '/style.css' ) ) {
		shahd_update_cleanup( $workdir );
		shahd_update_restore_backup( $backup, $theme_dir );
		return new WP_Error( 'shahd_missing', 'پس از کپی، style.css در پوشهٔ قالب پیدا نشد و نسخهٔ پشتیبان بازیابی شد. پشتیبان: ' . $backup );
	}

	$verified = shahd_update_verify_copy( $source, $theme_dir );
	if ( is_wp_error( $verified ) ) {
		shahd_update_cleanup( $workdir );
		shahd_update_restore_backup( $backup, $theme_dir );
		return new WP_Error( 'shahd_verify', $verified->get_error_message() . ' نسخهٔ پشتیبان بازیابی شد: ' . $backup );
	}

	shahd_update_cleanup( $workdir );

	return array(
		'backup' => $backup,
		'sha'    => $sha,
	);
}

/**
 * Download and install the checked commit.
 *
 * @param array $settings Settings.
 * @param array $remote   Remote commit data.
 * @return array|WP_Error
 */
function shahd_update_install( $settings, $remote ) {
	$zip = shahd_update_download_package( $settings, $remote['sha'] );
	if ( is_wp_error( $zip ) ) {
		return $zip;
	}

	$result = shahd_update_apply_package( $zip, $remote['sha'] );
	wp_delete_file( $zip );

	return $result;
}

/**
 * Store a one-time admin notice for the updater screen.
 *
 * @param string $type    error|success|warning|info.
 * @param string $message Message.
 */
function shahd_update_notice( $type, $message ) {
	set_transient(
		'shahd_update_notice_' . get_current_user_id(),
		array(
			'type'    => $type,
			'message' => $message,
		),
		120
	);
}

/**
 * Redirect back to the updater screen with a notice.
 *
 * @param string $type    Notice type.
 * @param string $message Message.
 */
function shahd_update_redirect( $type, $message ) {
	shahd_update_notice( $type, $message );
	wp_safe_redirect( admin_url( 'themes.php?page=' . SHAHD_UPDATE_PAGE ) );
	exit;
}

/**
 * Register the updater screen.
 */
function shahd_update_admin_menu() {
	add_theme_page(
		'به‌روزرسانی قالب شهد هستی',
		'به‌روزرسانی قالب',
		'manage_options',
		SHAHD_UPDATE_PAGE,
		'shahd_update_render_page'
	);
}
add_action( 'admin_menu', 'shahd_update_admin_menu' );

/**
 * Add a quick link under the active theme on the Themes screen.
 *
 * @param array $links Action links.
 * @return array
 */
function shahd_update_theme_action_link( $links ) {
	$links['shahd_update'] = '<a href="' . esc_url( admin_url( 'themes.php?page=' . SHAHD_UPDATE_PAGE ) ) . '">به‌روزرسانی قالب</a>';
	return $links;
}
add_filter( 'theme_action_links_' . get_template(), 'shahd_update_theme_action_link' );

/**
 * Load updater admin styles only on its screen.
 *
 * @param string $hook Hook suffix.
 */
function shahd_update_admin_assets( $hook ) {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
	if ( SHAHD_UPDATE_PAGE !== $page ) {
		return;
	}
	$file = SHAHD_DIR . '/assets/css/admin-update.css';
	wp_enqueue_style(
		'shahd-admin-update',
		SHAHD_URI . '/assets/css/admin-update.css',
		array(),
		file_exists( $file ) ? filemtime( $file ) : SHAHD_VERSION
	);
}
add_action( 'admin_enqueue_scripts', 'shahd_update_admin_assets' );

/**
 * Save repository settings.
 */
function shahd_update_handle_save_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'دسترسی کافی ندارید.' );
	}
	check_admin_referer( 'shahd_update_save_settings' );

	$old         = shahd_update_settings();
	$raw_repo    = isset( $_POST['repo'] ) ? sanitize_text_field( wp_unslash( $_POST['repo'] ) ) : '';
	$repo        = shahd_update_normalize_repo( $raw_repo );
	$branch      = isset( $_POST['branch'] ) ? sanitize_text_field( wp_unslash( $_POST['branch'] ) ) : 'main';
	$branch      = trim( $branch );
	$branch      = $branch ? $branch : 'main';
	$new_token   = isset( $_POST['token'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['token'] ) ) ) : '';
	$clear_token = ! empty( $_POST['clear_token'] );

	if ( $raw_repo && ! $repo ) {
		shahd_update_redirect( 'error', 'آدرس مخزن باید به شکل https://github.com/owner/repo یا owner/repo باشد.' );
	}
	if ( ! shahd_update_valid_branch( $branch ) ) {
		shahd_update_redirect( 'error', 'نام شاخه معتبر نیست.' );
	}

	shahd_update_set_option( 'shahd_update_repo', $repo );
	shahd_update_set_option( 'shahd_update_branch', $branch );

	if ( $clear_token ) {
		delete_option( 'shahd_update_token' );
	} elseif ( $new_token ) {
		shahd_update_set_option( 'shahd_update_token', $new_token );
	}

	if ( $repo !== $old['repo'] ) {
		shahd_update_set_option( 'shahd_update_installed_sha', '' );
		shahd_update_set_option( 'shahd_update_last_update', 0 );
	}

	shahd_update_set_option( 'shahd_update_last_check', 0 );
	shahd_update_redirect( 'success', 'تنظیمات به‌روزرسانی ذخیره شد.' );
}
add_action( 'admin_post_shahd_update_save_settings', 'shahd_update_handle_save_settings' );

/**
 * Run the update install from the admin action.
 */
function shahd_update_handle_install() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'دسترسی کافی ندارید.' );
	}
	check_admin_referer( 'shahd_update_install' );

	$settings = shahd_update_settings();
	if ( ! $settings['repo'] ) {
		shahd_update_redirect( 'error', 'ابتدا آدرس مخزن گیت‌هاب را ذخیره کنید.' );
	}

	$remote = shahd_update_fetch_remote( $settings );
	if ( is_wp_error( $remote ) ) {
		shahd_update_redirect( 'error', $remote->get_error_message() );
	}

	$force = ! empty( $_POST['force'] );
	$file_status = shahd_update_file_status();
	$files_ok    = $file_status['messages'] && $file_status['contact_form'];
	if ( ! $force && $files_ok && $settings['installed_sha'] === $remote['sha'] ) {
		shahd_update_redirect( 'success', 'قالب از قبل با آخرین کامیت مخزن هم‌گام است. برای نصب دوباره از دکمهٔ بازنصب استفاده کنید.' );
	}

	$result = shahd_update_install( $settings, $remote );
	if ( is_wp_error( $result ) ) {
		shahd_update_redirect( 'error', $result->get_error_message() );
	}

	shahd_update_set_option( 'shahd_update_installed_sha', $remote['sha'] );
	shahd_update_set_option( 'shahd_update_last_update', time() );
	shahd_update_set_option( 'shahd_update_last_check', time() );

	wp_clean_themes_cache( true );
	delete_site_transient( 'update_themes' );
	if ( function_exists( 'opcache_reset' ) ) {
		@opcache_reset();
	}

	$backup = isset( $result['backup'] ) ? basename( $result['backup'] ) : '';
	$message = 'قالب با موفقیت به آخرین کامیت گیت‌هاب به‌روزرسانی شد.';
	if ( $backup ) {
		$message .= ' نسخهٔ پشتیبان: uploads/shahd-theme-backups/' . $backup;
	}
	shahd_update_redirect( 'success', $message );
}
add_action( 'admin_post_shahd_update_install', 'shahd_update_handle_install' );

/**
 * Install an uploaded theme ZIP (fallback when GitHub update is unavailable).
 */
function shahd_update_handle_upload_zip() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'دسترسی کافی ندارید.' );
	}
	check_admin_referer( 'shahd_update_upload_zip' );

	if ( empty( $_FILES['theme_zip'] ) || ! empty( $_FILES['theme_zip']['error'] ) ) {
		shahd_update_redirect( 'error', 'فایل ZIP انتخاب نشد یا آپلود آن با خطا روبه‌رو شد.' );
	}

	$file = $_FILES['theme_zip']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$name = isset( $file['name'] ) ? sanitize_file_name( $file['name'] ) : '';
	if ( 'zip' !== strtolower( pathinfo( $name, PATHINFO_EXTENSION ) ) ) {
		shahd_update_redirect( 'error', 'فقط فایل ZIP قالب مجاز است.' );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	$uploaded = wp_handle_upload(
		$file,
		array(
			'test_form' => false,
			'test_type' => false,
		)
	);
	if ( ! is_array( $uploaded ) || ! empty( $uploaded['error'] ) ) {
		$message = is_array( $uploaded ) && ! empty( $uploaded['error'] ) ? $uploaded['error'] : 'آپلود فایل ممکن نشد.';
		shahd_update_redirect( 'error', $message );
	}

	$result = shahd_update_apply_package( $uploaded['file'], 'manual-upload' );
	wp_delete_file( $uploaded['file'] );

	if ( is_wp_error( $result ) ) {
		shahd_update_redirect( 'error', $result->get_error_message() );
	}

	shahd_update_set_option( 'shahd_update_last_update', time() );
	shahd_update_set_option( 'shahd_update_last_check', 0 );
	wp_clean_themes_cache( true );
	if ( function_exists( 'opcache_reset' ) ) {
		@opcache_reset();
	}

	$backup  = isset( $result['backup'] ) ? basename( $result['backup'] ) : '';
	$message = 'فایل ZIP قالب با موفقیت نصب شد.';
	if ( $backup ) {
		$message .= ' نسخهٔ پشتیبان: uploads/shahd-theme-backups/' . $backup;
	}
	shahd_update_redirect( 'success', $message );
}
add_action( 'admin_post_shahd_update_upload_zip', 'shahd_update_handle_upload_zip' );

/**
 * Check whether the files for the latest theme features are actually present.
 *
 * This protects against a successful-looking update that did not copy files.
 *
 * @return array
 */
function shahd_update_file_status() {
	$dir = get_template_directory();

	$read = function ( $relative ) use ( $dir ) {
		$path = trailingslashit( $dir ) . ltrim( $relative, '/' );
		return file_exists( $path ) ? (string) file_get_contents( $path ) : '';
	};

	$contact_code = $read( 'inc/contact.php' );
	$form_code    = $read( 'page-templates/contact.php' );

	return array(
		'messages'     => false !== strpos( $contact_code, 'shahd_contact_unread_count' ),
		'contact_form' => false !== strpos( $form_code, 'contact-first-name' ),
		'demo'         => false !== strpos( $read( 'inc/demo-content.php' ), 'shahd_demo_import' ),
		'build'        => defined( 'SHAHD_BUILD' ) ? SHAHD_BUILD : '',
		'folder'       => basename( $dir ),
	);
}

/**
 * Render the updater screen.
 */
function shahd_update_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'دسترسی کافی ندارید.' );
	}

	$settings = shahd_update_settings();
	$remote   = null;
	$error    = '';

	if ( $settings['repo'] ) {
		$remote = shahd_update_fetch_remote( $settings );
		shahd_update_set_option( 'shahd_update_last_check', time() );
		$settings['last_check'] = time();

		if ( is_wp_error( $remote ) ) {
			$error  = $remote->get_error_message();
			$remote = null;
		}
	}

	$file_status = shahd_update_file_status();
	$files_ok    = $file_status['messages'] && $file_status['contact_form'];
	$has_update  = $remote && ( $remote['sha'] !== $settings['installed_sha'] || ! $files_ok );
	$notice      = get_transient( 'shahd_update_notice_' . get_current_user_id() );
	if ( $notice ) {
		delete_transient( 'shahd_update_notice_' . get_current_user_id() );
	}
	$page_url = admin_url( 'themes.php?page=' . SHAHD_UPDATE_PAGE );
	?>
	<div class="wrap shahd-update-wrap">
		<h1>به‌روزرسانی قالب شهد هستی</h1>
		<p class="shahd-update-intro">در این بخش مخزن گیت‌هاب قالب را وصل کنید. هر بار که این صفحه باز می‌شود، آخرین کامیت شاخهٔ انتخاب‌شده بررسی می‌شود و در صورت وجود نسخهٔ جدید می‌توانید با یک کلیک نصب کنید. قبل از هر به‌روزرسانی یک نسخهٔ پشتیبان ساخته می‌شود.</p>

		<?php if ( $notice ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice['type'] ); ?> is-dismissible"><p><?php echo esc_html( $notice['message'] ); ?></p></div>
		<?php endif; ?>

		<?php if ( $error ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $error ); ?></p></div>
		<?php endif; ?>

		<?php if ( ! $settings['repo'] ) : ?>
			<div class="shahd-update-card">
				<h2>شروع کنید</h2>
				<p>ابتدا آدرس مخزن گیت‌هاب و توکن (برای مخزن خصوصی) را در فرم پایین وارد و ذخیره کنید. سپس این صفحه به‌صورت خودکار وضعیت به‌روزرسانی را بررسی می‌کند.</p>
			</div>
		<?php else : ?>
			<div class="shahd-update-card">
				<div class="shahd-update-status-row">
					<div>
						<h2>وضعیت قالب</h2>
						<p class="shahd-update-muted">مخزن: <code><?php echo esc_html( $settings['repo'] ); ?></code> — شاخه: <code><?php echo esc_html( $settings['branch'] ); ?></code></p>
					</div>
					<?php if ( $error ) : ?>
						<span class="shahd-badge shahd-badge-error">بررسی ناموفق</span>
					<?php elseif ( $has_update ) : ?>
						<span class="shahd-badge shahd-badge-warning">به‌روزرسانی موجود</span>
					<?php else : ?>
						<span class="shahd-badge shahd-badge-success">به‌روز</span>
					<?php endif; ?>
				</div>

				<div class="shahd-update-grid">
					<div>
						<span class="shahd-update-label">نسخهٔ نصب‌شده</span>
						<strong><?php echo $settings['installed_sha'] ? esc_html( substr( $settings['installed_sha'], 0, 7 ) ) : 'ثبت نشده'; ?></strong>
					</div>
					<div>
						<span class="shahd-update-label">آخرین کامیت مخزن</span>
						<strong><?php echo $remote ? esc_html( $remote['short_sha'] ) : '—'; ?></strong>
					</div>
					<div>
						<span class="shahd-update-label">آخرین بررسی</span>
						<strong><?php echo $settings['last_check'] ? esc_html( wp_date( 'Y/m/d H:i', $settings['last_check'] ) ) : '—'; ?></strong>
					</div>
					<div>
						<span class="shahd-update-label">آخرین به‌روزرسانی</span>
						<strong><?php echo $settings['last_update'] ? esc_html( wp_date( 'Y/m/d H:i', $settings['last_update'] ) ) : '—'; ?></strong>
					</div>
				</div>

				<div class="shahd-update-grid">
					<div>
						<span class="shahd-update-label">فایل‌های سیستم پیام</span>
						<strong class="<?php echo $file_status['messages'] ? 'shahd-file-ok' : 'shahd-file-bad'; ?>"><?php echo $file_status['messages'] ? 'نصب شده' : 'قدیمی'; ?></strong>
					</div>
					<div>
						<span class="shahd-update-label">فرم تماس جدید</span>
						<strong class="<?php echo $file_status['contact_form'] ? 'shahd-file-ok' : 'shahd-file-bad'; ?>"><?php echo $file_status['contact_form'] ? 'نصب شده' : 'قدیمی'; ?></strong>
					</div>
					<div>
						<span class="shahd-update-label">نسخهٔ فایل قالب</span>
						<strong dir="ltr"><?php echo $file_status['build'] ? esc_html( $file_status['build'] ) : '—'; ?></strong>
					</div>
					<div>
						<span class="shahd-update-label">پوشهٔ قالب فعال</span>
						<strong dir="ltr"><?php echo esc_html( $file_status['folder'] ); ?></strong>
					</div>
				</div>

				<?php if ( ! $files_ok ) : ?>
					<div class="notice notice-warning inline"><p>فایل‌های قالب با آخرین نسخه هم‌خوان نیستند. حتی اگر کامیت یکسان باشد، یک بار «بازنصب اجباری» را بزنید یا از بخش آپلود دستی استفاده کنید.</p></div>
				<?php endif; ?>

				<?php if ( $remote ) : ?>
					<div class="shahd-update-commit">
						<span class="shahd-update-label">آخرین تغییر مخزن</span>
						<div class="shahd-update-commit-message"><?php echo esc_html( $remote['message'] ); ?></div>
						<p class="shahd-update-muted">
							<?php if ( $remote['author'] ) : ?>
								توسط <?php echo esc_html( $remote['author'] ); ?>
							<?php endif; ?>
							<?php if ( $remote['date'] ) : ?>
								— <?php echo esc_html( wp_date( 'Y/m/d H:i', strtotime( $remote['date'] ) ) ); ?>
							<?php endif; ?>
							<?php if ( $remote['url'] ) : ?>
								— <a href="<?php echo esc_url( $remote['url'] ); ?>" target="_blank" rel="noopener noreferrer">مشاهده در گیت‌هاب</a>
							<?php endif; ?>
						</p>
					</div>
				<?php endif; ?>

				<div class="shahd-update-actions">
					<a class="button" href="<?php echo esc_url( add_query_arg( 'shahd_refresh', time(), $page_url ) ); ?>">بررسی مجدد</a>
					<?php if ( $has_update ) : ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="shahd_update_install">
							<?php wp_nonce_field( 'shahd_update_install' ); ?>
							<button type="submit" class="button button-primary button-hero" onclick="return confirm('قبل از نصب، از قالب فعلی نسخهٔ پشتیبان ساخته می‌شود. ادامه می‌دهید؟');">نصب به‌روزرسانی</button>
						</form>
					<?php elseif ( $remote ) : ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="shahd_update_install">
							<input type="hidden" name="force" value="1">
							<?php wp_nonce_field( 'shahd_update_install' ); ?>
							<button type="submit" class="button button-secondary" onclick="return confirm('فایل‌های قالب دوباره از آخرین کامیت مخزن نصب می‌شوند. ادامه می‌دهید؟');">بازنصب اجباری</button>
						</form>
					<?php endif; ?>
				</div>

				<p class="shahd-update-muted shahd-update-small">وضعیت هر بار با باز شدن این صفحه به‌صورت زنده از گیت‌هاب خوانده می‌شود. نصب فقط با کلیک شما انجام می‌شود.</p>
			</div>
		<?php endif; ?>

		<div class="shahd-update-card">
			<h2>تنظیمات اتصال</h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="shahd_update_save_settings">
				<?php wp_nonce_field( 'shahd_update_save_settings' ); ?>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="shahd-update-repo">آدرس مخزن گیت‌هاب</label></th>
						<td>
							<input type="text" class="regular-text code" id="shahd-update-repo" name="repo" value="<?php echo esc_attr( $settings['repo'] ); ?>" placeholder="https://github.com/owner/shahd-hasti-theme" dir="ltr" autocomplete="off">
							<p class="description">آدرس کامل مخزن یا شکل <code>owner/repo</code> پذیرفته می‌شود.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="shahd-update-branch">شاخه</label></th>
						<td>
							<input type="text" class="regular-text code" id="shahd-update-branch" name="branch" value="<?php echo esc_attr( $settings['branch'] ); ?>" placeholder="main" dir="ltr" autocomplete="off">
							<p class="description">معمولاً <code>main</code> یا <code>master</code>.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="shahd-update-token">توکن دسترسی گیت‌هاب</label></th>
						<td>
							<input type="password" class="regular-text" id="shahd-update-token" name="token" value="" placeholder="<?php echo $settings['token'] ? 'توکن ذخیره شده است؛ برای تغییر، توکن جدید وارد کنید' : 'github_pat_...'; ?>" dir="ltr" autocomplete="new-password">
							<p class="description">برای مخزن خصوصی یک Fine-grained token با دسترسی <strong>Contents: Read</strong> بسازید. توکن در صفحه نمایش داده نمی‌شود و فقط در دیتابیس همین سایت ذخیره می‌شود. برای مخزن عمومی می‌توانید خالی بگذارید.</p>
							<?php if ( $settings['token'] ) : ?>
								<p><label><input type="checkbox" name="clear_token" value="1"> توکن ذخیره‌شده حذف شود</label></p>
							<?php endif; ?>
						</td>
					</tr>
				</table>

				<p class="submit"><button type="submit" class="button button-primary">ذخیرهٔ تنظیمات</button></p>
			</form>
		</div>

		<div class="shahd-update-card">
			<h2>آپلود دستی بستهٔ به‌روزرسانی</h2>
			<p class="shahd-update-muted">اگر به‌روزرسانی خودکار به هر دلیلی انجام نشد، فایل ZIP کامل قالب را اینجا آپلود کنید. ساختار فایل باید مانند مخزن باشد (فایل <code>style.css</code> در ریشهٔ بسته). قبل از نصب، نسخهٔ پشتیبان ساخته می‌شود.</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
				<input type="hidden" name="action" value="shahd_update_upload_zip">
				<?php wp_nonce_field( 'shahd_update_upload_zip' ); ?>
				<p><input type="file" name="theme_zip" accept=".zip,application/zip" required></p>
				<p class="submit"><button type="submit" class="button button-primary">آپلود و نصب ZIP</button></p>
			</form>
		</div>
	</div>
	<?php
}
