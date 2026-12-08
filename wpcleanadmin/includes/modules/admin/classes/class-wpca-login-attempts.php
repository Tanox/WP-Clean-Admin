<?php
/**
 * WPCleanAdmin Login Attempts
 *
 * 承载登录尝试限制与失败记录逻辑，从 Login 主类抽取。
 *
 * @package WPCleanAdmin
 * @version  1.10.3
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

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

        $settings = function_exists( '\wpca_get_settings' ) ? \wpca_get_settings() : array();
        if ( empty( $settings['login']['restrict_login_attempts'] ) ) {
            return;
        }

        \add_filter( 'authenticate', array( $this, 'check_login_attempts' ), 30, 3 );
        \add_action( 'wp_login_failed', array( $this, 'log_failed_login' ) );
        \add_action( 'wp_login', array( $this, 'clear_login_attempts' ), 10, 2 );
    }

    /**
     * Check login attempts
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

        $login_attempts = ( function_exists( '\get_transient' ) ? \get_transient( $this->get_key( $user_ip ) ) : 0 );

        if ( is_numeric( $login_attempts ) && (int) $login_attempts >= $max_attempts ) {
            return new \WP_Error( 'too_many_attempts', \__( 'Too many login attempts. Please try again later.', WPCA_TEXT_DOMAIN ) );
        }

        return $user;
    }

    /**
     * Log failed login attempts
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

        $login_attempts = ( function_exists( '\get_transient' ) ? \get_transient( $this->get_key( $user_ip ) ) : 0 );
        $login_attempts = is_numeric( $login_attempts ) ? (int) $login_attempts + 1 : 1;

        if ( function_exists( '\set_transient' ) ) {
            \set_transient( $this->get_key( $user_ip ), $login_attempts, $lockout_duration );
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
            \delete_transient( $this->get_key( $user_ip ) );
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
        $settings = function_exists( '\wpca_get_settings' ) ? \wpca_get_settings() : array();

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
        if ( empty( $_SERVER['REMOTE_ADDR'] ) ) {
            return '';
        }

        $raw = function_exists( '\wp_unslash' ) ? \wp_unslash( $_SERVER['REMOTE_ADDR'] ) : $_SERVER['REMOTE_ADDR']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized,WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- 已 wp_unslash 并按类型 sanitize/absint/filter_var 校验

        return function_exists( '\sanitize_text_field' ) ? \sanitize_text_field( $raw ) : (string) $raw;
    }

    /**
     * Transient 键
     *
     * @param string $user_ip 参数说明.
     * @return string
     */
    private function get_key( string $user_ip ): string {
        return 'wpca_login_attempts_' . $user_ip;
    }
}
