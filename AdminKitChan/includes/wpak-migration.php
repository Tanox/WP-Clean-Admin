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

// 数据改名与目录/cron 处理拆至独立文件，公开函数签名保持不变。
require_once __DIR__ . '/wpak-migration-data.php';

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
    // 旧 filter 名属 1.x 公开契约，2.0.0 兼容桥保留一个版本，名称不可改为 wpak_ 前缀。
    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- 1.x 兼容桥，2.1 起移除
    $legacy = \apply_filters( 'wpca_update_settings', $settings );
    return is_array( $legacy ) ? $legacy : $settings;
}
