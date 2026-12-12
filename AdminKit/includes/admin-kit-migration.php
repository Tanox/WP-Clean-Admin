<?php
/**
 * Admin Kit legacy data migration
 *
 * 将 2.x 及更早版本的 wpak_* / wpca_* 数据一次性迁移到 admin_kit_*，
 * 避免升级后设置归零、2FA 绑定丢失或旧缓存/日志成为孤儿。
 *
 * @package AdminKit
 * @version 3.0.1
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
function admin_kit_migrate_legacy_data() {
    if ( ! function_exists( '\get_option' ) || ! function_exists( '\update_option' ) ) {
        return;
    }

    // 兼容桥必须每次请求注册：迁移标记写入后仍要保留一个版本的旧过滤器入口。
    admin_kit_migrate_legacy_filter_bridge();

    if ( \get_option( 'admin_kit_legacy_migration_done' ) ) {
        return;
    }

    global $wpdb;
    if ( ! is_object( $wpdb ) ) {
        return;
    }

    $migrated = true;
    $migrated = admin_kit_migrate_rename_options( $wpdb ) && $migrated;
    $migrated = admin_kit_migrate_rename_usermeta( $wpdb ) && $migrated;
    $migrated = admin_kit_migrate_legacy_directories() && $migrated;

    admin_kit_migrate_legacy_cron();

    if ( $migrated ) {
        $version = defined( 'ADMIN_KIT_VERSION' ) ? ADMIN_KIT_VERSION : '3.0.0';
        \update_option( 'admin_kit_legacy_migration_done', $version );
    }
}

// 数据改名与目录/cron 处理拆至独立文件，公开函数签名保持不变。
require_once __DIR__ . '/admin-kit-migration-data.php';

/**
 * Keep third-party callbacks on the legacy filters working for one release.
 *
 * @return void
 */
function admin_kit_migrate_legacy_filter_bridge() {
    if ( ! function_exists( '\add_filter' ) || ! function_exists( '\apply_filters' ) ) {
        return;
    }

    // 2.x 公开契约 wpak_update_settings → 3.0 新名 admin_kit_update_settings
    \add_filter( 'admin_kit_update_settings', 'admin_kit_apply_legacy_update_settings', 10, 1 );
    // 1.x 公开契约 wpca_update_settings → 同样桥接一层，覆盖 1.x 直升用户
    \add_filter( 'admin_kit_update_settings', 'admin_kit_apply_legacy_update_settings_ca', 20, 1 );
}

/**
 * Apply callbacks registered on the 2.x settings filter.
 *
 * @param array $settings Validated settings.
 * @return array Settings after legacy callbacks.
 */
function admin_kit_apply_legacy_update_settings( $settings ) {
    // 旧 filter 名属 2.x 公开契约，3.0 兼容桥保留一个版本，名称不可改为 admin_kit_ 前缀。
    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- 2.x 兼容桥，3.1 起移除
    $legacy = \apply_filters( 'wpak_update_settings', $settings );
    return is_array( $legacy ) ? $legacy : $settings;
}

/**
 * Apply callbacks registered on the 1.x settings filter.
 *
 * @param array $settings Validated settings.
 * @return array Settings after legacy callbacks.
 */
function admin_kit_apply_legacy_update_settings_ca( $settings ) {
    // 1.x 公开契约，2.0 已桥接、3.0 继续保留一个版本以覆盖 1.x 直升用户。
    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- 1.x 兼容桥，3.1 起移除
    $legacy = \apply_filters( 'wpca_update_settings', $settings );
    return is_array( $legacy ) ? $legacy : $settings;
}
