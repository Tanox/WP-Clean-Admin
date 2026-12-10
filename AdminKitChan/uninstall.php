<?php
/**
 * Admin Kit Chan uninstall routine
 *
 * Removes all plugin data (options, transients, user meta) when the plugin
 * is deleted through the WordPress admin. Triggered by WordPress core only.
 *
 * @package WPCleanAdmin
 * @version 2.0.0
 */

// Exit if not uninstalling from WordPress admin.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Known plugin options.
$wpak_options = array(
    'wpak_settings',
    'wpak_database_settings',
    'wpak_performance_settings',
    'wpak_menu_customizer_settings',
    'wpak_menu_items',
    'wpak_disable_rest_api',
);

foreach ( $wpak_options as $wpak_option ) {
    delete_option( $wpak_option );
}

// Remove any remaining plugin options, transients and their timeouts.
global $wpdb;

$wpak_like        = $wpdb->esc_like( 'wpak_' ) . '%';
$wpak_legacy_like = $wpdb->esc_like( 'wpca_' ) . '%';

$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s", $wpak_like, $wpak_legacy_like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s", '\_transient\_wpak\_%', '\_transient\_timeout\_wpak\_%', '\_transient\_wpca\_%', '\_transient\_timeout\_wpca\_%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

// Remove plugin user meta (2FA secret, enabled flag, captcha prefs, etc.).
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE %s OR meta_key LIKE %s", $wpak_like, $wpak_legacy_like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

// Clear scheduled cleanup events, including the legacy hook from before the prefix migration.
if ( function_exists( 'wp_clear_scheduled_hook' ) ) {
    wp_clear_scheduled_hook( 'wpak_cache_cleanup' );
    wp_clear_scheduled_hook( 'wpca_cache_cleanup' );
}

// Remove cache directories created by the file cache backend.
$wpak_uploads        = function_exists( 'wp_upload_dir' ) ? wp_upload_dir() : array();
$wpak_upload_basedir = ( is_array( $wpak_uploads ) && ! empty( $wpak_uploads['basedir'] ) )
    ? $wpak_uploads['basedir']
    : WP_CONTENT_DIR . '/uploads';

$wpak_cache_dirs = array(
    $wpak_upload_basedir . '/wpak-cache',      // 文件缓存的默认位置
    $wpak_upload_basedir . '/wpak-logs',       // 错误日志的默认位置
    rtrim( sys_get_temp_dir(), '/\\' ) . '/wpak-cache', // 系统临时目录兜底
    $wpak_upload_basedir . '/wpca-cache',      // 前缀迁移前的旧目录
    $wpak_upload_basedir . '/wpca-logs',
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
    foreach ( $wpak_cache_dirs as $wpak_cache_dir ) {
        $wp_filesystem->delete( $wpak_cache_dir, true );
    }
}
