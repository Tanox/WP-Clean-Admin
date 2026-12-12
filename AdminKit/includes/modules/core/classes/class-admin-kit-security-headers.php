<?php
/**
 * AdminKit Security Headers
 *
 * 承载安全 HTTP 头发送逻辑，从 Core 主类抽取。
 *
 * @package AdminKit\Modules\Core\Classes
 * @version  3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 安全头发送类
 */
class Security_Headers {

    /**
     * Send security HTTP headers
     *
     * 发送与界面渲染无关、不会破坏前台第三方资源的防护头；
     * 后台通过 admin_init、登录页通过 login_init、前台通过 send_headers 触发。
     *
     * @return void
     */
    public function send_security_headers(): void {
        if ( \headers_sent() ) {
            return;
        }

        // MIME sniffing / referrer 策略对前后台均安全；不发送 CSP，
        // 避免与后台内联脚本、Gravatar 或第三方资源冲突。
        // 不再发送已废弃的 X-XSS-Protection：现代浏览器忽略该头，
        // 旧版过滤器反而可能引入侧信道风险（OWASP 建议省略或设为 0）。
        \header( 'X-Content-Type-Options: nosniff' );
        \header( 'Referrer-Policy: strict-origin-when-cross-origin' );
    }

    /**
     * Send admin/login headers, including clickjacking protection.
     *
     * @return void
     */
    public function send_admin_security_headers(): void {
        $this->send_security_headers();

        if ( \headers_sent() ) {
            return;
        }

        // 与 WordPress 核心一致：X-Frame-Options 只用于后台/登录页，避免影响前台被第三方 iframe 嵌入。
        \header( 'X-Frame-Options: SAMEORIGIN' );
    }

    /**
     * Send headers before REST responses are served.
     *
     * @param bool $served Whether the request has already been served.
     * @return bool
     */
    public function send_rest_headers( $served ) {
        $this->send_security_headers();

        return $served;
    }

    /**
     * Register security headers hook
     *
     * @return void
     */
    public function register(): void {
        if ( ! function_exists( 'add_action' ) ) {
            return;
        }

        \add_action( 'send_headers', array( $this, 'send_security_headers' ) );
        \add_action( 'admin_init', array( $this, 'send_admin_security_headers' ) );
        \add_action( 'login_init', array( $this, 'send_admin_security_headers' ) );

        if ( function_exists( 'add_filter' ) ) {
            \add_filter( 'rest_pre_serve_request', array( $this, 'send_rest_headers' ) );
        }
    }
}
