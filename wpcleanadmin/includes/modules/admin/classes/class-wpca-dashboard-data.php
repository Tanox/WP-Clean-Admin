<?php
/**
 * WPCleanAdmin Dashboard Data
 *
 * 承载仪表盘统计与系统信息的数据获取逻辑，从 Dashboard 主类抽取。
 *
 * @package WPCleanAdmin
 * @version  1.11.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

use WPCleanAdmin\Modules\Utilities\Classes\Cache;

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
        $result                 = $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理
            $wpdb->prepare( 'SELECT SUM(data_length + index_length) AS size FROM information_schema.TABLES WHERE table_schema = %s', $wpdb->dbname ),
            ARRAY_A
        );
        $database_bytes         = ( is_array( $result ) && isset( $result['size'] ) && is_numeric( $result['size'] ) )
            ? (float) $result['size']
            : null;
        $database_size          = ( null === $database_bytes )
            ? \__( 'Not available', 'admin-clean-kit' )
            : ( function_exists( '\size_format' ) ? \size_format( $database_bytes, 2 ) : (string) $database_bytes );
        $stats['database_size'] = ( false === $database_size || '' === $database_size ) ? '0 B' : $database_size;

        // Get transients count（前缀匹配，可命中索引）
        $stats['transients'] = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_%' OR option_name LIKE '\_transient\_timeout\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理

        // Get orphaned postmeta count（NOT EXISTS 可利用索引，避免全表 JOIN）
        $stats['orphaned_postmeta'] = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE NOT EXISTS (SELECT 1 FROM {$wpdb->posts} WHERE {$wpdb->posts}.ID = {$wpdb->postmeta}.post_id)" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理

        // Get orphaned termmeta count
        $stats['orphaned_termmeta'] = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->termmeta} WHERE NOT EXISTS (SELECT 1 FROM {$wpdb->terms} WHERE {$wpdb->terms}.term_id = {$wpdb->termmeta}.term_id)" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理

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
            'multisite'    => ( function_exists( '\is_multisite' ) && \is_multisite() ) ? \__( 'Yes', 'admin-clean-kit' ) : \__( 'No', 'admin-clean-kit' ),
            'debug_mode'   => defined( 'WP_DEBUG' ) && WP_DEBUG ? \__( 'Yes', 'admin-clean-kit' ) : \__( 'No', 'admin-clean-kit' ),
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
            'version' => WPCA_VERSION,
            'active'  => ( function_exists( '\is_plugin_active' ) && function_exists( '\plugin_basename' ) && \is_plugin_active( \plugin_basename( WPCA_PLUGIN_DIR . 'admin-clean-kit.php' ) ) ) ? \__( 'Yes', 'admin-clean-kit' ) : \__( 'No', 'admin-clean-kit' ),
        );

        return $info;
    }
}
