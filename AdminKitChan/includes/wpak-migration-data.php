<?php
/**
 * Admin Kit Chan legacy data migration helpers
 *
 * 提供 wpca_* option / user meta / 目录 / cron 的改名逻辑；
 * 由 wpak-migration.php 在升级时 require_once，公开函数签名保持不变。
 *
 * @package WPCleanAdmin
 * @version 2.0.0
 * @author Tanox
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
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
        // 同分区目录改名是原子操作；WP_Filesystem::move() 需先复制再删除，
        // 迁移大目录时会短暂出现两份数据并可能丢失权限，故保留 rename()。
        // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename -- 同分区目录原子迁移，WP_Filesystem::move() 非原子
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
