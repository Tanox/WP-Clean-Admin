<?php
/**
 * AdminKit Login Attempts
 *
 * 承载登录尝试限制与失败记录逻辑，从 Login 主类抽取。
 *
 * @package AdminKit
 * @version  2.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * 登录尝试限制类
 */
class Login_Attempts {

    /**
     * 默认失败次数上限
     */
    const DEFAULT_MAX_ATTEMPTS = 5;

    /**
     * 默认锁定时长（秒）
     */
    const DEFAULT_LOCKOUT_DURATION = 300;

    /**
     * Register login attempt restriction hooks
     *
     * 仅在设置中启用「限制登录尝试」时注册，避免默认就锁死登录入口。
     *
     * @return void
     */
    public function init(): void {
        if ( ! function_exists( 'add_filter' ) || ! function_exists( 'add_action' ) ) {
            return;
        }

        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();
        if ( empty( $settings['login']['restrict_login_attempts'] ) ) {
            return;
        }

        \add_filter( 'authenticate', array( $this, 'check_login_attempts' ), 30, 3 );
        \add_action( 'wp_login_failed', array( $this, 'log_failed_login' ) );
        \add_action( 'wp_login', array( $this, 'clear_login_attempts' ), 10, 2 );
    }

    /**
     * 检查登录尝试次数
     *
     * @param object $user 参数说明.
     * @param string $username 参数说明.
     * @param string $password 参数说明.
     * @return object
     */
    public function check_login_attempts( $user, $username, $password ) {
        $user_ip = $this->get_client_ip();
        if ( '' === $user_ip ) {
            return $user;
        }

        $max_attempts = $this->get_setting_int( 'max_login_attempts', self::DEFAULT_MAX_ATTEMPTS );
        if ( $max_attempts < 1 ) {
            $max_attempts = self::DEFAULT_MAX_ATTEMPTS;
        }

        $login_attempts = ( function_exists( '\get_transient' ) ? \get_transient( $this->get_key( $user_ip, $username ) ) : 0 );

        if ( is_numeric( $login_attempts ) && (int) $login_attempts >= $max_attempts ) {
            return new \WP_Error( 'too_many_attempts', \__( 'Too many login attempts. Please try again later.', 'admin-kit' ) );
        }

        return $user;
    }

    /**
     * 记录登录失败
     *
     * @param string $username 参数说明.
     * @return void
     */
    public function log_failed_login( $username ): void {
        $user_ip = $this->get_client_ip();
        if ( '' === $user_ip ) {
            return;
        }

        $lockout_duration = $this->get_setting_int( 'lockout_duration', self::DEFAULT_LOCKOUT_DURATION );
        if ( $lockout_duration < 60 ) {
            $lockout_duration = self::DEFAULT_LOCKOUT_DURATION;
        }

        $key = $this->get_key( $user_ip, $username );

        $login_attempts = ( function_exists( '\get_transient' ) ? \get_transient( $key ) : 0 );
        $login_attempts = is_numeric( $login_attempts ) ? (int) $login_attempts + 1 : 1;

        if ( function_exists( '\set_transient' ) ) {
            // 固定窗口：首次失败时写入锁定窗口，之后不再刷新 TTL。
            // 旧实现每次失败都刷新 TTL，攻击者可持续续期导致计数永不过期、正常用户被永久锁定。
            if ( 1 === $login_attempts ) {
                \set_transient( $key, $login_attempts, $lockout_duration );
                return;
            }

            // 续期失败不改变过期时间，但需要刷新值；set_transient 会重置 TTL，
            // 因此改为仅更新值并恢复原有到期时间。
            if ( function_exists( '\get_option' ) && function_exists( '\update_option' ) ) {
                $expiry = (int) \get_option( '_transient_timeout_' . $key, 0 );
                \set_transient( $key, $login_attempts, $lockout_duration );
                if ( $expiry > 0 ) {
                    \update_option( '_transient_timeout_' . $key, $expiry );
                }
            } else {
                \set_transient( $key, $login_attempts, $lockout_duration );
            }
        }
    }

    /**
     * 登录成功后清空计数，避免同一 IP 的正常用户被历史失败次数连带锁定
     *
     * @param string $user_login 参数说明.
     * @param object $user 参数说明.
     * @return void
     */
    public function clear_login_attempts( $user_login, $user = null ): void {
        $user_ip = $this->get_client_ip();
        if ( '' === $user_ip ) {
            return;
        }

        if ( function_exists( '\delete_transient' ) ) {
            \delete_transient( $this->get_key( $user_ip, $user_login ) );
        }
    }

    /**
     * 读取 login 分组的整型设置
     *
     * @param string $key 设置键.
     * @param int    $default 默认值.
     * @return int
     */
    private function get_setting_int( string $key, int $default ): int {
        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();

        return isset( $settings['login'][ $key ] ) && is_numeric( $settings['login'][ $key ] )
            ? (int) $settings['login'][ $key ]
            : $default;
    }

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
