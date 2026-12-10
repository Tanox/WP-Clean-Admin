<?php
/**
 * Admin Kit Chan legacy data migration
 *
 * 将 1.11.2 及更早版本的 wpca_* 数据一次性迁移到 wpak_*，
 * 避免升级后设置归零、2FA 绑定丢失或旧缓存/日志成为孤儿。
 *
 * @package WPCleanAdmin
 * @version 2.0.0
 * @author Tanox
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Run the one-time legacy data migration.
 *
 * @return void
 */
function wpak_migrate_legacy_data() {
    if ( ! function_exists( '\get_option' ) || ! function_exists( '\update_option' ) ) {
        return;
    }

    if ( \get_option( 'wpak_legacy_migration_done' ) ) {
        return;
    }

    global $wpdb;
    if ( ! is_object( $wpdb ) ) {
        return;
    }

    $migrated = true;
    $migrated = wpak_migrate_rename_options( $wpdb ) && $migrated;
    $migrated = wpak_migrate_rename_usermeta( $wpdb ) && $migrated;
    $migrated = wpak_migrate_legacy_directories() && $migrated;

    wpak_migrate_legacy_cron();
    wpak_migrate_legacy_filter_bridge();

    if ( $migrated ) {
        $version = defined( 'WPAK_VERSION' ) ? WPAK_VERSION : '2.0.0';
        \update_option( 'wpak_legacy_migration_done', $version );
    }
}

/**
 * Rename legacy options and transients to the wpak_ prefix.
 *
 * @param object $wpdb WordPress database object.
 * @return bool True when every rename succeeded.
 */
function wpak_migrate_rename_options( $wpdb ) {
    $prefix_map = array(
        'wpca_'                     => 'wpak_',
        '_transient_wpca_'          => '_transient_wpak_',
        '_transient_timeout_wpca_'  => '_transient_timeout_wpak_',
    );

    $success = true;

    foreach ( $prefix_map as $old_prefix => $new_prefix ) {
        $like  = $wpdb->esc_like( $old_prefix ) . '%';
        $names = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        if ( ! is_array( $names ) ) {
            $success = false;
            continue;
        }

        foreach ( $names as $old_name ) {
            $new_name  = $new_prefix . substr( $old_name, strlen( $old_prefix ) );
            $option_id = $wpdb->get_var( $wpdb->prepare( "SELECT option_id FROM {$wpdb->options} WHERE option_name = %s", $old_name ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

            if ( ! $option_id ) {
                continue;
            }

            $exists = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name = %s", $new_name ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            if ( (int) $exists > 0 ) {
                $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_id = %d", (int) $option_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
                continue;
            }

            $result = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_name = %s WHERE option_id = %d", $new_name, (int) $option_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            if ( false === $result ) {
                $success = false;
            }
        }
    }

    return $success;
}

/**
 * Rename legacy user meta keys to the wpak_ prefix.
 *
 * @param object $wpdb WordPress database object.
 * @return bool True when every rename succeeded.
 */
function wpak_migrate_rename_usermeta( $wpdb ) {
    $like      = $wpdb->esc_like( 'wpca_' ) . '%';
    $meta_keys = $wpdb->get_col( $wpdb->prepare( "SELECT meta_key FROM {$wpdb->usermeta} WHERE meta_key LIKE %s", $like ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    if ( ! is_array( $meta_keys ) ) {
        return false;
    }

    $success = true;
    $seen    = array();

    foreach ( $meta_keys as $meta_key ) {
        if ( isset( $seen[ $meta_key ] ) ) {
            continue;
        }
        $seen[ $meta_key ] = true;

        $new_key = 'wpak_' . substr( $meta_key, strlen( 'wpca_' ) );
        $exists  = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->usermeta} WHERE meta_key = %s", $new_key ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

        if ( (int) $exists > 0 ) {
            $result = $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->usermeta} WHERE meta_key = %s", $meta_key ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        } else {
            $result = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->usermeta} SET meta_key = %s WHERE meta_key = %s", $new_key, $meta_key ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        }

        if ( false === $result ) {
            $success = false;
        }
    }

    return $success;
}

/**
 * Rename legacy cache and log directories.
 *
 * @return bool True when no rename failed.
 */
function wpak_migrate_legacy_directories() {
    $uploads = function_exists( '\wp_upload_dir' ) ? \wp_upload_dir() : array();
    $basedir = ( is_array( $uploads ) && ! empty( $uploads['basedir'] ) )
        ? $uploads['basedir']
        : WP_CONTENT_DIR . '/uploads';

    $temp_base = rtrim( \sys_get_temp_dir(), '/\\' );

    $pairs = array(
        $basedir . '/wpca-cache'   => $basedir . '/wpak-cache',
        $basedir . '/wpca-logs'    => $basedir . '/wpak-logs',
        $temp_base . '/wpca-cache' => $temp_base . '/wpak-cache',
    );

    $success = true;

    foreach ( $pairs as $old_dir => $new_dir ) {
        if ( ! \is_dir( $old_dir ) || \is_dir( $new_dir ) ) {
            continue;
        }
        if ( ! \rename( $old_dir, $new_dir ) ) {
            $success = false;
        }
    }

    return $success;
}

/**
 * Clear the legacy cache cleanup cron hook; the new hook is registered by Cache.
 *
 * @return void
 */
function wpak_migrate_legacy_cron() {
    if ( ! function_exists( '\wp_next_scheduled' ) || ! function_exists( '\wp_clear_scheduled_hook' ) ) {
        return;
    }

    if ( \wp_next_scheduled( 'wpca_cache_cleanup' ) ) {
        \wp_clear_scheduled_hook( 'wpca_cache_cleanup' );
    }
}

/**
 * Keep third-party callbacks on the legacy filter working for one release.
 *
 * @return void
 */
function wpak_migrate_legacy_filter_bridge() {
    if ( ! function_exists( '\add_filter' ) || ! function_exists( '\apply_filters' ) ) {
        return;
    }

    \add_filter( 'wpak_update_settings', 'wpak_apply_legacy_update_settings', 10, 1 );
}

/**
 * Apply callbacks registered on the legacy settings filter.
 *
 * @param array $settings Validated settings.
 * @return array Settings after legacy callbacks.
 */
function wpak_apply_legacy_update_settings( $settings ) {
    $legacy = \apply_filters( 'wpca_update_settings', $settings );
    return is_array( $legacy ) ? $legacy : $settings;
}
