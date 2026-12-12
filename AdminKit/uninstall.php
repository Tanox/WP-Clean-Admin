<?php
/**
 * Admin Kit uninstall routine
 *
 * Removes all plugin data (options, transients, user meta) when the plugin
 * is deleted through the WordPress admin. Triggered by WordPress core only.
 *
 * @package AdminKit
 * @version 3.0.0
 */

// Exit if not uninstalling from WordPress admin.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Known plugin options.
$admin_kit_options = array(
    'admin_kit_settings',
    'admin_kit_database_settings',
    'admin_kit_performance_settings',
    'admin_kit_menu_customizer_settings',
    'admin_kit_menu_items',
    'admin_kit_disable_rest_api',
);

foreach ( $admin_kit_options as $admin_kit_option ) {
    delete_option( $admin_kit_option );
}

// Remove any remaining plugin options, transients and their timeouts.
global $wpdb;

$admin_kit_like         = $wpdb->esc_like( 'admin_kit_' ) . '%';
$admin_kit_legacy_like  = $wpdb->esc_like( 'wpak_' ) . '%';
$admin_kit_legacy2_like = $wpdb->esc_like( 'wpca_' ) . '%';

$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s", $admin_kit_like, $admin_kit_legacy_like, $admin_kit_legacy2_like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s", '\_transient\_admin\_kit\_%', '\_transient\_timeout\_admin\_kit\_%', '\_transient\_wpak\_%', '\_transient\_timeout\_wpak\_%', '\_transient\_wpca\_%', '\_transient\_timeout\_wpca\_%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

// Remove plugin user meta (2FA secret, enabled flag, captcha prefs, etc.).
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE %s OR meta_key LIKE %s OR meta_key LIKE %s", $admin_kit_like, $admin_kit_legacy_like, $admin_kit_legacy2_like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

// Clear scheduled cleanup events, including the legacy hooks from before the prefix migrations.
if ( function_exists( 'wp_clear_scheduled_hook' ) ) {
    wp_clear_scheduled_hook( 'admin_kit_cache_cleanup' );
    wp_clear_scheduled_hook( 'wpak_cache_cleanup' );
    wp_clear_scheduled_hook( 'wpca_cache_cleanup' );
}

// Remove cache directories created by the file cache backend.
$admin_kit_uploads        = function_exists( 'wp_upload_dir' ) ? wp_upload_dir() : array();
$admin_kit_upload_basedir = ( is_array( $admin_kit_uploads ) && ! empty( $admin_kit_uploads['basedir'] ) )
    ? $admin_kit_uploads['basedir']
    : WP_CONTENT_DIR . '/uploads';

$admin_kit_cache_dirs = array(
    $admin_kit_upload_basedir . '/admin-kit-cache',      // 文件缓存的默认位置
    $admin_kit_upload_basedir . '/admin-kit-logs',       // 错误日志的默认位置
    rtrim( sys_get_temp_dir(), '/\\' ) . '/admin-kit-cache', // 系统临时目录兜底
    $admin_kit_upload_basedir . '/wpak-cache',           // 3.0 前缀迁移前的旧目录
    $admin_kit_upload_basedir . '/wpak-logs',
    rtrim( sys_get_temp_dir(), '/\\' ) . '/wpak-cache',
    $admin_kit_upload_basedir . '/wpca-cache',           // 2.0 前缀迁移前的旧目录
    $admin_kit_upload_basedir . '/wpca-logs',
    rtrim( sys_get_temp_dir(), '/\\' ) . '/wpca-cache',
    __DIR__ . '/cache',                        // 旧版本写在插件目录的遗留数据
    __DIR__ . '/logs',
);

// 目录内还含 index.php / .htaccess 保护文件，统一交由 WP_Filesystem 递归删除。
if ( ! function_exists( 'WP_Filesystem' ) ) {
    require_once ABSPATH . 'wp-admin/includes/file.php';
}

global $wp_filesystem;

if ( ! $wp_filesystem ) {
    WP_Filesystem();
}

if ( $wp_filesystem instanceof WP_Filesystem_Base ) {
    foreach ( $admin_kit_cache_dirs as $admin_kit_cache_dir ) {
        $wp_filesystem->delete( $admin_kit_cache_dir, true );
    }
}
