<?php
/**
 * WPCleanAdmin Login Captcha Storage Tasks
 *
 * 承载验证码的 transient 键派生与访客标识计算，从 Login_Captcha 主类抽取。
 * 主类 `Login_Captcha` 通过 `use LoginCaptchaStorageTasks;` 组合。
 *
 * @package WPCleanAdmin\Modules\Admin\Classes
 * @version 1.11.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.10.7
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * LoginCaptchaStorageTasks 类。
 */
trait LoginCaptchaStorageTasks {

    /**
     * 获取验证码 transient 键
     *
     * 由 IP 与浏览器会话指纹组合派生。指纹取自 User-Agent 与 Accept-Language：
     * 同一浏览器在 5 分钟内刷新验证码时指纹保持稳定，可正常覆盖旧码；
     * 不同浏览器/用户的指纹不同，避免共用同一验证码或互相覆盖。
     *
     * @param string $user_ip 已校验的访问者 IP.
     * @return string transient 键.
     */
    private function get_captcha_transient_key( string $user_ip ): string {
        return 'wpca_captcha_' . md5( $user_ip . '|' . $this->get_browser_fingerprint() );
    }

    /**
     * 获取浏览器会话指纹
     *
     * @return string 指纹字符串.
     */
    private function get_browser_fingerprint(): string {
        $parts = array();

        foreach ( array( 'HTTP_USER_AGENT', 'HTTP_ACCEPT_LANGUAGE' ) as $key ) {
            $parts[] = isset( $_SERVER[ $key ] ) && is_string( $_SERVER[ $key ] )
                ? substr( sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) ), 0, 200 )
                : '';
        }

        return implode( '|', $parts );
    }

    /**
     * Get a sanitized per-visitor key used to store the CAPTCHA code
     *
     * @return string Visitor key, or empty string when unavailable
     */
    private function get_captcha_user_key(): string {
        if ( ! isset( $_SERVER['REMOTE_ADDR'] ) || ! is_string( $_SERVER['REMOTE_ADDR'] ) ) {
            return '';
        }

        $raw = function_exists( '\wp_unslash' ) ? \wp_unslash( $_SERVER['REMOTE_ADDR'] ) : $_SERVER['REMOTE_ADDR']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized,WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- 已 wp_unslash 并按类型 sanitize/absint/filter_var 校验
        $ip  = filter_var( $raw, FILTER_VALIDATE_IP );

        // 非法 IP 不参与存储，避免任意字符串污染 transient 键
        if ( false === $ip ) {
            return '';
        }

        return function_exists( '\sanitize_text_field' ) ? \sanitize_text_field( $ip ) : $ip;
    }
}
