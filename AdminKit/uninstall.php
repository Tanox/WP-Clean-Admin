<?php
/**
 * AdminKit Uninstall
 *
 * 删除插件写入的全部数据：设置、用户 meta、transients、定时任务、缓存与日志目录。
 * 支持单站点与多站点：多站点会遍历每个子站点清理各自的 options 与上传目录。
 *
 * @package AdminKit
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/**
 * 删除单个站点的插件数据。
 *
 * @return void
 */
function admin_kit_uninstall_site_data(): void {
    global $wpdb;

    // 先删除插件创建的自定义角色，再删除设置（角色 slug 只存在于设置中）。
    $stored_settings = \get_option( 'admin_kit_settings', array() );
    $custom_roles    = ( is_array( $stored_settings ) && isset( $stored_settings['user_roles']['custom_roles'] ) )
        ? $stored_settings['user_roles']['custom_roles']
        : array();

    if ( is_array( $custom_roles ) && function_exists( '\remove_role' ) ) {
        foreach ( array_keys( $custom_roles ) as $role_slug ) {
            if ( is_string( $role_slug ) && '' !== $role_slug && ! is_numeric( $role_slug ) ) {
                \remove_role( $role_slug );
            }
        }
    }

    $options_table = $wpdb->get_blog_prefix() . 'options';
    $patterns      = array(
        'admin_kit_%',
        '_transient_admin_kit_%',
        '_transient_timeout_admin_kit_%',
        '_site_transient_admin_kit_%',
        '_site_transient_timeout_admin_kit_%',
    );

    foreach ( $patterns as $pattern ) {
        // 表名来自 $wpdb->get_blog_prefix()，不是用户输入；LIKE 值使用 prepare。
        $wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- 表名来自 get_blog_prefix()，LIKE 值已 prepare
            $wpdb->prepare( "DELETE FROM `{$options_table}` WHERE option_name LIKE %s", $pattern ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- 表名来自 get_blog_prefix()，值已由 prepare 处理
        );
    }

    if ( function_exists( '\wp_clear_scheduled_hook' ) ) {
        \wp_clear_scheduled_hook( 'admin_kit_cache_cleanup' );
    }

    if ( function_exists( '\wp_upload_dir' ) ) {
        $upload_dir = \wp_upload_dir();
        $base_dir   = is_array( $upload_dir ) && ! empty( $upload_dir['basedir'] ) ? $upload_dir['basedir'] : '';

        if ( '' !== $base_dir ) {
            admin_kit_uninstall_remove_dir( \rtrim( $base_dir, '/\\' ) . '/admin-kit-cache' );
            admin_kit_uninstall_remove_dir( \rtrim( $base_dir, '/\\' ) . '/admin-kit-logs' );
        }
    }
}

/**
 * 递归删除目录（通过 WP_Filesystem，兼容不同主机权限模型）。
 *
 * @param string $dir 目录绝对路径.
 * @return void
 */
function admin_kit_uninstall_remove_dir( string $dir ): void {
    if ( '' === $dir || ! \is_dir( $dir ) ) {
        return;
    }

    // 卸载阶段不初始化 WP_Filesystem：部分主机会因凭据探测中断卸载，
    // 直接递归删除 uploads 下的自建目录即可（目录由插件自身创建，权限一致）。
    try {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator( $dir, \FilesystemIterator::SKIP_DOTS ),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ( $iterator as $item ) {
            if ( $item->isDir() ) {
                @\rmdir( $item->getPathname() ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- 卸载清理，失败不应中断
            } else {
                @\unlink( $item->getPathname() ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.WP.AlternativeFunctions.unlink_unlink -- 卸载清理，失败不应中断
            }
        }

        @\rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- 卸载清理，失败不应中断
    } catch ( \Throwable $e ) {
        // 目录不可读或权限不足时保留目录，不阻断卸载流程。
        unset( $e );
    }
}

/**
 * 执行卸载清理。
 *
 * @return void
 */
function admin_kit_uninstall_cleanup(): void {
    global $wpdb;

    if ( function_exists( '\is_multisite' ) && \is_multisite() && function_exists( '\get_sites' ) ) {
        $site_ids = \get_sites(
            array(
                'fields' => 'ids',
                'number' => 0,
            )
        );

        foreach ( $site_ids as $site_id ) {
            \switch_to_blog( (int) $site_id );
            admin_kit_uninstall_site_data();
            \restore_current_blog();
        }

        if ( function_exists( '\delete_site_option' ) ) {
            \delete_site_option( 'admin_kit_settings' );
        }

        if ( function_exists( '\delete_site_transient' ) ) {
            \delete_site_transient( 'admin_kit_health_report' );
        }
    } else {
        admin_kit_uninstall_site_data();
    }

    // 用户 meta 是全局表，只需清理一次。
    if ( isset( $wpdb->usermeta ) ) {
        $wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
            $wpdb->prepare( "DELETE FROM `{$wpdb->usermeta}` WHERE meta_key LIKE %s", 'admin_kit_%' )
        );
    }

    // 共享临时目录只清理一次。
    admin_kit_uninstall_remove_dir( \rtrim( \sys_get_temp_dir(), '/\\' ) . '/admin-kit-cache' );
}

admin_kit_uninstall_cleanup();
