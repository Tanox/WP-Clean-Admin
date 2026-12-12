<?php
/**
 * AdminKit Core Utility Functions
 *
 * 承载版本、调试与日志等通用工具，从 admin-kit-core-functions.php 按职责抽取。
 *
 * @package AdminKit
 * @version 3.0.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.10
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get plugin version
 *
 * 优先读 `ADMIN_KIT_VERSION` 常量；常量缺失时从引导主文件的插件头解析 `Version:`，
 * 避免硬编码兜底值随版本发布而失效。
 *
 * @return string Plugin version
 */
function admin_kit_get_version() {
    if ( defined( 'ADMIN_KIT_VERSION' ) ) {
        return (string) ADMIN_KIT_VERSION;
    }

    static $fallback = null;

    if ( null !== $fallback ) {
        return $fallback;
    }

    $fallback = '';

    $bootstrap = dirname( __DIR__ ) . '/admin-kit.php';
    if ( is_readable( $bootstrap ) ) {
        $header = file_get_contents( $bootstrap, false, null, 0, 2048 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- 读取自身插件头，非用户输入
        if ( is_string( $header ) && preg_match( '/^[ \t\/*#@]*Version:\s*([0-9]+(?:\.[0-9]+)*)/mi', $header, $matches ) ) {
            $fallback = $matches[1];
        }
    }

    if ( '' === $fallback ) {
        $fallback = '0.0.0';
    }

    return $fallback;
}

/**
 * Check if plugin is in debug mode
 *
 * @return bool True if debug mode is enabled, false otherwise
 */
function admin_kit_is_debug() {
    return defined( 'WP_DEBUG' ) && WP_DEBUG;
}

/**
 * Log debug message
 *
 * @param mixed  $message Message to log.
 * @param string $context Context of the log.
 * @return mixed
 */
function admin_kit_log( $message, $context = 'general' ) {
    if ( ! admin_kit_is_debug() ) {
        return;
    }

    $log_message = sprintf( '[AdminKit] [%s] %s', $context, $message );

    if ( is_array( $message ) || is_object( $message ) ) {
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_print_r -- 仅 WP_DEBUG 开启时序列化调试上下文
        $log_message = sprintf( '[AdminKit] [%s] %s', $context, print_r( $message, true ) );
    }

    // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- 仅 WP_DEBUG 开启时写入调试日志
    error_log( $log_message );
}

/**
 * Check if WordPress version is greater than or equal to specified version
 *
 * @param string $version Version to check against.
 * @return bool True if WordPress version is greater than or equal to specified version, false otherwise
 */
function admin_kit_is_wp_version_gte( $version ) {
    global $wp_version;
    return version_compare( $wp_version, $version, '>=' );
}
