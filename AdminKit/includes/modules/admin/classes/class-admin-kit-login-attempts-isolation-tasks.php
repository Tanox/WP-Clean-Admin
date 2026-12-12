<?php
/**
 * AdminKit Login Attempts Isolation Tasks
 *
 * 承载登录尝试限制的 IP 解析与计数键派生逻辑，
 * 由 Login_Attempts 主类组合使用。
 *
 * @package AdminKit
 * @version  3.0.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 登录尝试隔离相关任务
 */
trait LoginAttemptsIsolationTasks {

    /**
     * 获取访问者 IP，缺失时返回空串（CLI / Cron 场景不参与限制）
     *
     * @return string
     */
    private function get_client_ip(): string {
        if ( empty( $_SERVER['REMOTE_ADDR'] ) || ! is_string( $_SERVER['REMOTE_ADDR'] ) ) {
            return '';
        }

        $raw = function_exists( '\wp_unslash' ) ? \wp_unslash( $_SERVER['REMOTE_ADDR'] ) : $_SERVER['REMOTE_ADDR']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized,WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- 已 wp_unslash 并按类型 sanitize/absint/filter_var 校验
        $ip  = filter_var( $raw, FILTER_VALIDATE_IP );

        // 非法 IP 不参与计数，避免任意字符串污染 transient 键
        if ( false === $ip ) {
            return '';
        }

        // 站点位于反向代理 / CDN 之后时 REMOTE_ADDR 是代理地址，所有访客会被计入同一 IP；
        // 由过滤器返回真实访客 IP，返回值仍须通过 IP 校验，防止伪造值绕过锁定。
        if ( function_exists( '\apply_filters' ) ) {
            $filtered = \apply_filters( 'admin_kit_client_ip', $ip );

            if ( is_string( $filtered ) && false !== filter_var( $filtered, FILTER_VALIDATE_IP ) ) {
                $ip = $filtered;
            }
        }

        return $ip;
    }

    /**
     * Transient 键
     *
     * 由 IP 与用户名共同派生：同一出口 IP 下的不同账号互不影响，
     * 避免共享网络（公司代理 / 校园网）中的正常用户被他人失败次数连坐锁定。
     *
     * @param string $user_ip 访问者 IP.
     * @param string $username 登录名.
     * @return string
     */
    private function get_key( string $user_ip, string $username = '' ): string {
        $normalized = is_string( $username ) ? strtolower( trim( $username ) ) : '';

        return 'admin_kit_login_attempts_' . md5( $user_ip . '|' . $normalized );
    }
}
