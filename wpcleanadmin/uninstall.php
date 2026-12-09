<?php
/**
 * WP Clean Admin uninstall routine
 *
 * Removes all plugin data (options, transients, user meta) when the plugin
 * is deleted through the WordPress admin. Triggered by WordPress core only.
 *
 * @package WPCleanAdmin
 * @version 1.10.7
 */

// Exit if not uninstalling from WordPress admin.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Known plugin options.
$wpca_options = array(
    'wpca_settings',
    'wpca_database_settings',
    'wpca_performance_settings',
    'wpca_menu_customizer_settings',
    'wpca_menu_items',
    'wpca_disable_rest_api',
);

foreach ( $wpca_options as $wpca_option ) {
    delete_option( $wpca_option );
}

// Remove any remaining plugin options, transients and their timeouts.
global $wpdb;

$wpca_like = $wpdb->esc_like( 'wpca_' ) . '%';

$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpca_like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s", '\_transient\_wpca\_%', '\_transient\_timeout\_wpca\_%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

// Remove plugin user meta (2FA secret, enabled flag, captcha prefs, etc.).
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE %s", $wpca_like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

// Clear scheduled cleanup events.
if ( function_exists( 'wp_clear_scheduled_hook' ) ) {
    wp_clear_scheduled_hook( 'wpca_cache_cleanup' );
}

// Remove cache directories created by the file cache backend.
$wpca_uploads        = function_exists( 'wp_upload_dir' ) ? wp_upload_dir() : array();
$wpca_upload_basedir = ( is_array( $wpca_uploads ) && ! empty( $wpca_uploads['basedir'] ) )
    ? $wpca_uploads['basedir']
    : WP_CONTENT_DIR . '/uploads';

$wpca_cache_dirs = array(
    $wpca_upload_basedir . '/wpca-cache',
    __DIR__ . '/cache',
    __DIR__ . '/logs',
);

foreach ( $wpca_cache_dirs as $wpca_cache_dir ) {
    if ( ! is_dir( $wpca_cache_dir ) ) {
        continue;
    }

    $wpca_items = scandir( $wpca_cache_dir );

    if ( ! is_array( $wpca_items ) ) {
        continue;
    }

    foreach ( $wpca_items as $wpca_item ) {
        if ( '.' === $wpca_item || '..' === $wpca_item ) {
            continue;
        }

        $wpca_path = $wpca_cache_dir . '/' . $wpca_item;

        if ( is_file( $wpca_path ) ) {
            unlink( $wpca_path );
        }
    }

    @rmdir( $wpca_cache_dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
}
