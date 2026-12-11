<?php
/**
 * WPCleanAdmin Core Admin Functions
 *
 * 承载后台页面上下文判定、提示输出与页面标题等后台相关工具，
 * 从 wpak-core-functions.php 按职责抽取。
 *
 * @package WPCleanAdmin
 * @version 2.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.10
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Check if user has access to WPAK features
 *
 * @return bool True if user has access, false otherwise
 */
function wpak_current_user_can() {
    return function_exists( 'current_user_can' ) ? \current_user_can( 'manage_options' ) : false;
}

/**
 * Show admin notice
 *
 * @param string $message Notice message.
 * @param string $type Notice type (success, error, warning, info).
 * @return void
 */
function wpak_admin_notice( $message, $type = 'info' ) {
    $allowed_types = array( 'success', 'error', 'warning', 'info' );
    $type          = in_array( $type, $allowed_types, true ) ? $type : 'info';

    echo '<div class="notice notice-' . ( function_exists( 'esc_attr' ) ? \esc_attr( $type ) : htmlspecialchars( $type, ENT_QUOTES, 'UTF-8' ) ) . ' is-dismissible">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 已通过 esc_attr/htmlspecialchars 转义
    echo '<p>' . ( function_exists( 'esc_html' ) ? \esc_html( $message ) : htmlspecialchars( $message, ENT_QUOTES, 'UTF-8' ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 已通过 esc_html/htmlspecialchars 转义
    echo '</div>';
}

/**
 * Get current tab from URL
 *
 * @param string $default Default tab if no tab is specified.
 * @return string Current tab
 */
function wpak_get_current_tab( $default = 'dashboard' ) {
    if ( ! isset( $_GET['tab'] ) || ! is_string( $_GET['tab'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
        return $default;
    }

    $raw = function_exists( '\wp_unslash' ) ? \wp_unslash( $_GET['tab'] ) : $_GET['tab']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized,WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验

    return function_exists( 'sanitize_key' ) ? \sanitize_key( $raw ) : preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $raw ) );
}

/**
 * Get settings page URL
 *
 * @param string $tab Tab to open.
 * @return string Settings page URL
 */
function wpak_get_settings_url( $tab = '' ) {
    // 设置页通过 add_options_page() 注册，真实入口是 options-general.php（此前误用 admin.php 会 404）
    $url = function_exists( 'admin_url' ) ? \admin_url( 'options-general.php?page=admin-kit-chan' ) : '';

    if ( ! empty( $tab ) ) {
        // 使用 add_query_arg 构建查询参数，避免手工拼接导致的 XSS / 重复转义问题
        if ( function_exists( 'add_query_arg' ) ) {
            $url = \add_query_arg( 'tab', $tab, $url );
        } else {
            $url .= '&tab=' . rawurlencode( $tab );
        }
    }

    return $url;
}

/**
 * Check if current page is WPAK settings page
 *
 * @return bool True if current page is WPAK settings page, false otherwise
 */
function wpak_is_settings_page() {
    if ( ! isset( $_GET['page'] ) || ! is_string( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
        return false;
    }

    $raw  = function_exists( '\wp_unslash' ) ? \wp_unslash( $_GET['page'] ) : $_GET['page']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized,WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
    $page = function_exists( 'sanitize_key' ) ? \sanitize_key( $raw ) : preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $raw ) );

    return 'admin-kit-chan' === $page;
}

/**
 * Get plugin menu slug
 *
 * @return string Plugin menu slug
 */
function wpak_get_menu_slug() {
    return 'admin-kit-chan';
}

/**
 * Whether the dashboard overview widget should be registered
 *
 * 默认显示；在「常规」取消勾选后不再注册，满足 WordPress.org 指南对
 * 后台小部件可移除的要求。旧版本升级后无该键时按显示处理。
 *
 * @return bool
 */
function wpak_is_dashboard_widget_enabled() {
    $general = function_exists( 'wpak_get_settings' ) ? \wpak_get_settings( 'general' ) : array();

    if ( ! is_array( $general ) || ! array_key_exists( 'dashboard_widget', $general ) ) {
        return true;
    }

    $enabled = (bool) $general['dashboard_widget'];

    return function_exists( 'apply_filters' ) ? (bool) \apply_filters( 'wpak_show_dashboard_widget', $enabled ) : $enabled;
}

/**
 * Get plugin text domain
 *
 * @return string Plugin text domain
 */
function wpak_get_text_domain() {
    return defined( 'WPAK_TEXT_DOMAIN' ) ? WPAK_TEXT_DOMAIN : 'admin-kit-chan';
}

/**
 * Get admin page title
 *
 * @param string $tab Current tab.
 * @return string Admin page title
 */
function wpak_get_admin_page_title( $tab = '' ) {
    $titles = array(
        'dashboard' => \__( 'Admin Kit Chan Dashboard', 'admin-kit-chan' ),
        'settings' => \__( 'Admin Kit Chan Settings', 'admin-kit-chan' ),
        'database' => \__( 'Database Optimization', 'admin-kit-chan' ),
        'performance' => \__( 'Performance Settings', 'admin-kit-chan' ),
        'menu' => \__( 'Menu Management', 'admin-kit-chan' ),
        'permissions' => \__( 'Permissions', 'admin-kit-chan' ),
        'login' => \__( 'Login Customization', 'admin-kit-chan' ),
        'cleanup' => \__( 'Cleanup', 'admin-kit-chan' ),
        'resources' => \__( 'Resource Optimization', 'admin-kit-chan' ),
        'reset' => \__( 'Reset Settings', 'admin-kit-chan' ),
    );

    return isset( $titles[ $tab ] ) ? $titles[ $tab ] : \__( 'Admin Kit Chan', 'admin-kit-chan' );
}
