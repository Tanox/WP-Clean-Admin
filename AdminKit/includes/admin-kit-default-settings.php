<?php
/**
 * AdminKit Default Settings
 *
 * 插件默认设置的唯一来源：激活钩子与设置校验共享同一份结构，
 * 避免多处硬编码默认值导致键路径漂移（历史上 `performance.disable_emojis`
 * 与模块实际读取的 `resources.disable_emojis` 不一致）。
 *
 * @package AdminKit
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'admin_kit_default_settings' ) ) {
    /**
     * 获取插件默认设置结构
     *
     * 键路径必须与各模块实际读取的路径一致；未列出的键（如菜单定制、登录页
     * 定制、自定义角色）不设默认值，避免写入无意义的空数组。
     *
     * @return array
     */
    function admin_kit_default_settings(): array {
        return array(
            'general'     => array(
                // 行为型功能默认关闭：启用后可能改变站点外观或前台行为，
                // 按 WordPress.org 指南由用户显式勾选后再生效。
                'clean_admin_bar'  => 0,
                'clean_dashboard'  => 0,
                'remove_wp_logo'   => 0,
                'dashboard_widget' => 1,
                'log_level'        => 'notice',
            ),
            'resources'   => array(
                'disable_emojis'       => 0,
                'disable_embed'        => 0,
                'disable_heartbeat'    => 0,
                'remove_admin_toolbar' => 0,
            ),
            'performance' => array(
                'cache_enabled'    => 0,
                'cache_expiration' => 3600,
            ),
            'menu'        => array(
                'remove_dashboard_widgets' => 0,
            ),
            'permissions' => array(
                'restrict_admin_access'  => 0,
                'restrict_specific_pages' => 0,
                'restricted_pages'        => '',
                'restrict_features'       => 0,
            ),
            'security'    => array(
                'hide_wp_version'   => 0,
                'disable_xmlrpc'    => 0,
                'restrict_rest_api' => 0,
                'two_factor_auth'   => 0,
            ),
            'login'       => array(
                'login_captcha'           => 0,
                'restrict_login_attempts' => 0,
                'max_login_attempts'      => 5,
                'lockout_duration'        => 300,
                'login_logo_url'          => '',
                'login_background_url'    => '',
                'login_header_url'        => '',
                'login_header_title'      => '',
                'login_footer_content'    => '',
                'login_body_class'        => '',
            ),
            'diagnostics' => array(
                'enable_diagnostics'   => 1,
                'auto_run_diagnostics' => 0,
                'show_warnings'        => 0,
                'severity_filter'      => 'all',
            ),
        );
    }
}

if ( ! function_exists( 'admin_kit_merge_settings' ) ) {
    /**
     * 递归合并设置：默认值打底，现有值优先
     *
     * 与 `array_merge( $defaults, $current )` 的浅合并不同，嵌套分组会逐键合并，
     * 因此新增默认键不会因站点已有 `general` 分组而丢失。
     *
     * @param array $defaults 默认设置.
     * @param array $current 现有设置.
     * @return array
     */
    function admin_kit_merge_settings( $defaults, $current ): array {
        if ( ! is_array( $defaults ) ) {
            return is_array( $current ) ? $current : array();
        }

        if ( ! is_array( $current ) ) {
            return $defaults;
        }

        foreach ( $current as $key => $value ) {
            if ( isset( $defaults[ $key ] ) && is_array( $defaults[ $key ] ) && is_array( $value ) ) {
                $defaults[ $key ] = admin_kit_merge_settings( $defaults[ $key ], $value );
                continue;
            }

            $defaults[ $key ] = $value;
        }

        return $defaults;
    }
}
