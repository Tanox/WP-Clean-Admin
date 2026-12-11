<?php
/**
 * AdminKit Core Path Functions
 *
 * 承载插件路径、URL 与模板加载工具，从 admin-kit-core-functions.php 按职责抽取。
 *
 * @package AdminKit
 * @version 2.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.10
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get plugin URL
 *
 * 常量缺失时回退到 `plugin_dir_url()`；两者都不可用时返回空串，
 * 避免拼出 `/assets/...` 这类指向站点根目录的无效 URL。
 *
 * @param string $path Path relative to plugin directory.
 * @return string Full plugin URL
 */
function admin_kit_get_plugin_url( $path = '' ) {
    $base_url = defined( 'ADMIN_KIT_PLUGIN_URL' ) ? (string) ADMIN_KIT_PLUGIN_URL : '';

    if ( '' === $base_url && function_exists( '\plugin_dir_url' ) ) {
        $base_url = (string) \plugin_dir_url( dirname( __DIR__ ) . '/' );
    }

    if ( '' === $base_url ) {
        return '';
    }

    $url = rtrim( $base_url, '/' );
    return $url . '/' . ltrim( $path, '/' );
}

/**
 * Get plugin directory path
 *
 * @param string $path Path relative to plugin directory.
 * @return string Full plugin directory path
 */
function admin_kit_get_plugin_dir( $path = '' ) {
    $base_dir = defined( 'ADMIN_KIT_PLUGIN_DIR' ) ? ADMIN_KIT_PLUGIN_DIR : dirname( __DIR__ ) . '/';
    $dir      = rtrim( $base_dir, '/' );
    return $dir . '/' . ltrim( $path, '/' );
}

/**
 * Get assets URL
 *
 * @param string $asset_path Asset path relative to assets directory.
 * @return string Full asset URL
 */
function admin_kit_get_asset_url( $asset_path = '' ) {
    return admin_kit_get_plugin_url( '/assets/' . ltrim( $asset_path, '/' ) );
}

/**
 * Get template path
 *
 * @param string $template_name Template name.
 * @return string Full template path
 */
function admin_kit_get_template_path( $template_name ) {
    return admin_kit_get_plugin_dir( '/includes/templates/' . $template_name );
}

/**
 * Load template
 *
 * @param string $template_name Template name.
 * @param array  $args Arguments to pass to template.
 * @return void
 */
function admin_kit_load_template( $template_name, $args = array() ) {
    $template_path = admin_kit_get_template_path( $template_name );

    if ( file_exists( $template_path ) ) {
        // EXTR_SKIP 避免覆盖已存在的变量（如 $template_name、$template_path），
        // 同时 $args 必须是数组——非数组直接跳过，防止 extract() 触发警告。
        if ( is_array( $args ) ) {
            extract( $args, EXTR_SKIP );
        }
        include $template_path;
    }
}
