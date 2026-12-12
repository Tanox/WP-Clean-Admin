<?php
/**
 * Admin Kit legacy data migration helpers
 *
 * 提供 wpak_* / wpca_* option / user meta / 目录 / cron 的改名逻辑；
 * 由 admin-kit-migration.php 在升级时 require_once，公开函数签名保持不变。
 *
 * @package AdminKit
 * @version 3.1.0
 * @author Tanox
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Legacy prefixes mapped to the current admin_kit_ prefix.
 *
 * 2.x 使用 wpak_*，1.x 使用 wpca_*；两代直升 3.0 的用户都需迁移。
 * 新键已存在时保留新键并删除旧键，避免覆盖用户当前配置。
 *
 * @return array<string, string> Old prefix => new prefix.
 */
function admin_kit_migration_prefix_map() {
    return array(
        'wpak_'                     => 'admin_kit_',
        'wpca_'                     => 'admin_kit_',
        '_transient_wpak_'          => '_transient_admin_kit_',
        '_transient_timeout_wpak_'  => '_transient_timeout_admin_kit_',
        '_transient_wpca_'          => '_transient_admin_kit_',
        '_transient_timeout_wpca_'  => '_transient_timeout_admin_kit_',
    );
}

/**
 * Rename legacy options and transients to the admin_kit_ prefix.
 *
 * @param object $wpdb WordPress database object.
 * @return bool True when every rename succeeded.
 */
function admin_kit_migrate_rename_options( $wpdb ) {
    $prefix_map = admin_kit_migration_prefix_map();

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
 * Rename legacy user meta keys to the admin_kit_ prefix.
 *
 * @param object $wpdb WordPress database object.
 * @return bool True when every rename succeeded.
 */
function admin_kit_migrate_rename_usermeta( $wpdb ) {
    $success = true;

    foreach ( array( 'wpak_', 'wpca_' ) as $old_prefix ) {
        $like = $wpdb->esc_like( $old_prefix ) . '%';
        $rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            $wpdb->prepare( "SELECT umeta_id, user_id, meta_key FROM {$wpdb->usermeta} WHERE meta_key LIKE %s", $like ),
            defined( 'ARRAY_A' ) ? ARRAY_A : 'ARRAY_A'
        );
        if ( ! is_array( $rows ) ) {
            $success = false;
            continue;
        }

        foreach ( $rows as $row ) {
            $meta_key = isset( $row['meta_key'] ) ? (string) $row['meta_key'] : '';
            $user_id  = isset( $row['user_id'] ) ? (int) $row['user_id'] : 0;
            $umeta_id = isset( $row['umeta_id'] ) ? (int) $row['umeta_id'] : 0;

            if ( '' === $meta_key || $user_id <= 0 || $umeta_id <= 0 ) {
                continue;
            }

            $new_key = 'admin_kit_' . substr( $meta_key, strlen( $old_prefix ) );

            // 按「用户 + 新键」判断，而不是全表计数：否则任一用户已有新键时，
            // 会把其他用户唯一的一份旧值一起删除。
            $exists = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
                $wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->usermeta} WHERE user_id = %d AND meta_key = %s",
                    $user_id,
                    $new_key
                )
            );

            if ( (int) $exists > 0 ) {
                $result = $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->usermeta} WHERE umeta_id = %d", $umeta_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            } else {
                $result = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->usermeta} SET meta_key = %s WHERE umeta_id = %d", $new_key, $umeta_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            }

            if ( false === $result ) {
                $success = false;
            }
        }
    }

    return $success;
}

/**
 * Rename legacy cache and log directories.
 *
 * @return bool True when no rename failed.
 */
function admin_kit_migrate_legacy_directories() {
    $uploads = function_exists( '\wp_upload_dir' ) ? \wp_upload_dir() : array();
    $basedir = ( is_array( $uploads ) && ! empty( $uploads['basedir'] ) )
        ? $uploads['basedir']
        : WP_CONTENT_DIR . '/uploads';

    $temp_base = rtrim( \sys_get_temp_dir(), '/\\' );

    $pairs = array(
        $basedir . '/wpca-cache'   => $basedir . '/admin-kit-cache',
        $basedir . '/wpca-logs'    => $basedir . '/admin-kit-logs',
        $temp_base . '/wpca-cache' => $temp_base . '/admin-kit-cache',
        $basedir . '/wpak-cache'   => $basedir . '/admin-kit-cache',
        $basedir . '/wpak-logs'    => $basedir . '/admin-kit-logs',
        $temp_base . '/wpak-cache' => $temp_base . '/admin-kit-cache',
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
 * Clear the legacy cache cleanup cron hooks; the new hook is registered by Cache.
 *
 * @return void
 */
function admin_kit_migrate_legacy_cron() {
    if ( ! function_exists( '\wp_next_scheduled' ) || ! function_exists( '\wp_clear_scheduled_hook' ) ) {
        return;
    }

    foreach ( array( 'wpak_cache_cleanup', 'wpca_cache_cleanup' ) as $legacy_hook ) {
        if ( \wp_next_scheduled( $legacy_hook ) ) {
            \wp_clear_scheduled_hook( $legacy_hook );
        }
    }
}
