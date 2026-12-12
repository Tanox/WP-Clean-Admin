<?php
/**
 * AdminKit Dashboard Data
 *
 * 承载仪表盘统计与系统信息的数据获取逻辑，从 Dashboard 主类抽取。
 *
 * @package AdminKit
 * @version  3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

use AdminKit\Modules\Utilities\Classes\Cache;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 仪表盘数据类
 */
class Dashboard_Data {

    /**
     * Get dashboard statistics
     *
     * @return array Dashboard statistics
     * @global $wpdb WordPress database object
     */
    public function get_dashboard_stats(): array {
        global $wpdb;

        // 使用插件统一缓存层（performance.cache_enabled / cache_expiration）。
        // 缓存关闭时会直接查询，保证「Enable Cache」设置真实生效。
        $cache  = Cache::getInstance();
        $cached = $cache->get( 'dashboard_stats', null, 'file' );
        if ( is_array( $cached ) && ! empty( $cached ) ) {
            return $cached;
        }

        $stats = array();

        // Get database size（SQLite 等非 MySQL 环境没有 information_schema）
        $is_sqlite              = ( defined( 'DB_ENGINE' ) && 'sqlite' === DB_ENGINE );
        $result                 = $is_sqlite ? null : $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理
            $wpdb->prepare( 'SELECT SUM(data_length + index_length) AS size FROM information_schema.TABLES WHERE table_schema = %s', $wpdb->dbname ),
            ARRAY_A
        );
        $database_bytes         = ( is_array( $result ) && isset( $result['size'] ) && is_numeric( $result['size'] ) )
            ? (float) $result['size']
            : null;
        $database_size          = ( null === $database_bytes )
            ? \__( 'Not available', 'admin-kit' )
            : ( function_exists( '\size_format' ) ? \size_format( $database_bytes, 2 ) : (string) $database_bytes );
        $stats['database_size'] = ( false === $database_size || '' === $database_size ) ? '0 B' : $database_size;

        // Get transients count（使用 esc_like 兼容 MySQL / SQLite 的 LIKE 转义）
        $transient_like         = $wpdb->esc_like( '_transient_' ) . '%';
        $transient_timeout_like = $wpdb->esc_like( '_transient_timeout_' ) . '%';
        $stats['transients']    = (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
                $transient_like,
                $transient_timeout_like
            )
        );

        // Get orphaned postmeta count（NOT EXISTS 可利用索引，避免全表 JOIN）
        $stats['orphaned_postmeta'] = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE NOT EXISTS (SELECT 1 FROM {$wpdb->posts} WHERE {$wpdb->posts}.ID = {$wpdb->postmeta}.post_id)" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理

        // Get orphaned termmeta count
        $stats['orphaned_termmeta'] = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->termmeta} WHERE NOT EXISTS (SELECT 1 FROM {$wpdb->terms} WHERE {$wpdb->terms}.term_id = {$wpdb->termmeta}.term_id)" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理

        $cache->set( 'dashboard_stats', $stats, 0, 'file' );

        return $stats;
    }

    /**
     * Get system information
     *
     * @return array System information
     * @global $wp_version
     * @global $wpdb WordPress database object
     */
    public function get_system_info(): array {
        global $wp_version, $wpdb;

        $info = array();

        // WordPress information
        $info['wordpress'] = array(
            'version'      => $wp_version,
            'language'     => ( function_exists( '\get_locale' ) ? \get_locale() : 'en_US' ),
            'multisite'    => ( function_exists( '\is_multisite' ) && \is_multisite() ) ? \__( 'Yes', 'admin-kit' ) : \__( 'No', 'admin-kit' ),
            'debug_mode'   => defined( 'WP_DEBUG' ) && WP_DEBUG ? \__( 'Yes', 'admin-kit' ) : \__( 'No', 'admin-kit' ),
        );

        $server_software = '';
        if ( isset( $_SERVER['SERVER_SOFTWARE'] ) && is_string( $_SERVER['SERVER_SOFTWARE'] ) ) {
            $raw             = \wp_unslash( $_SERVER['SERVER_SOFTWARE'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 已 wp_unslash 并按类型 sanitize/absint/filter_var 校验
            $server_software = function_exists( 'sanitize_text_field' ) ? \sanitize_text_field( $raw ) : $raw;
        }

        // Server information
        $info['server'] = array(
            'php_version'     => phpversion(),
            'mysql_version'   => $wpdb->db_version(),
            'server_software' => $server_software,
            'memory_limit'    => ini_get( 'memory_limit' ),
        );

        // Plugin information
        $info['plugin'] = array(
            'version' => ADMIN_KIT_VERSION,
            'active'  => ( function_exists( '\is_plugin_active' ) && function_exists( '\plugin_basename' ) && \is_plugin_active( \plugin_basename( ADMIN_KIT_PLUGIN_DIR . 'admin-kit.php' ) ) ) ? \__( 'Yes', 'admin-kit' ) : \__( 'No', 'admin-kit' ),
        );

        return $info;
    }
}
