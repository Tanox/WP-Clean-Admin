<?php
/**
 * AdminKit Login Attempts Isolation Tasks
 *
 * 承载登录尝试限制的 IP 解析与计数键派生逻辑，
 * 由 Login_Attempts 主类组合使用。
 *
 * @package AdminKit
 * @version  3.0.1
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
     * 统一委托给 `admin_kit_get_client_ip()`，确保失败计数与验证码
     * 使用同一套 IP 解析与 `admin_kit_client_ip` 过滤器语义。
     *
     * @return string
     */
    private function get_client_ip(): string {
        return function_exists( '\admin_kit_get_client_ip' ) ? \admin_kit_get_client_ip() : '';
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
        $normalized = strtolower( trim( $username ) );

        return 'admin_kit_login_attempts_' . md5( $user_ip . '|' . $normalized );
    }
}
