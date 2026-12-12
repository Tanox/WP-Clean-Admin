<?php
/**
 * AdminKit Login Class
 *
 * @package AdminKit
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 依赖的子类文件——放在 ABSPATH 守卫之后，避免在非 WP 环境（如 CLI）下意外加载
require_once __DIR__ . '/class-admin-kit-login-captcha.php';
require_once __DIR__ . '/class-admin-kit-login-two-factor.php';
require_once __DIR__ . '/class-admin-kit-login-style.php';
require_once __DIR__ . '/class-admin-kit-login-attempts.php';
require_once __DIR__ . '/class-admin-kit-login-style-tasks.php';
require_once __DIR__ . '/class-admin-kit-login-attempts-tasks.php';
require_once __DIR__ . '/class-admin-kit-login-captcha-tasks.php';
require_once __DIR__ . '/class-admin-kit-login-two-factor-tasks.php';

/**
 * Login class
 */
class Login {

    use LoginStyleTasks;
    use LoginAttemptsTasks;
    use LoginCaptchaTasks;
    use LoginTwoFactorTasks;

    /**
     * Singleton instance
     *
     * @var Login
     */
    private static $instance;

    /**
     * CAPTCHA 处理器
     *
     * @var Login_Captcha
     */
    private $captcha;

    /**
     * 双因素认证处理器
     *
     * @var Login_TwoFactor
     */
    private $two_factor;

    /**
     * 登录页样式处理器
     *
     * @var Login_Style
     */
    private $style;

    /**
     * 登录尝试限制处理器
     *
     * @var Login_Attempts
     */
    private $attempts;

    /**
     * Get singleton instance
     *
     * @return Login
     */
    public static function getInstance() {
        if ( ! isset( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     *
     * @return void
     */
    private function __construct() {
        $this->captcha    = new Login_Captcha();
        $this->two_factor = new Login_TwoFactor();
        $this->style      = new Login_Style();
        $this->attempts   = new Login_Attempts();
        $this->init();
    }

    /**
     * Initialize the login module
     *
     * @return void
     */
    public function init() {
        // Add login hooks
        if ( function_exists( 'add_action' ) && function_exists( 'add_filter' ) ) {
            // 验证码图片请求只在 wp-login.php 的 login_init 阶段处理，
            // 避免任意前台请求携带 ?admin_kit_captcha=1 就触发 transient 写入与图片输出。
            \add_action( 'login_init', array( $this, 'maybe_render_captcha_image' ), 0 );

            // 登录页 Logo/背景/标题/页脚定制（仅当对应设置非空时生效）
            $this->style->customize_login_page();
            \add_filter( 'login_headerurl', array( $this, 'filter_login_header_url' ) );
            \add_filter( 'login_headertext', array( $this, 'filter_login_header_title' ) );
            \add_filter( 'login_headertitle', array( $this, 'filter_login_header_title' ) );
            \add_action( 'login_footer', array( $this, 'add_login_footer_content' ) );
            \add_filter( 'login_body_class', array( $this, 'filter_login_body_class' ) );

            // Register sub-module hooks
            $this->two_factor->init();
            $this->captcha->init();
            $this->attempts->init();
        }
    }

    /**
     * 处理验证码图片请求（仅登录页，且验证码启用时）
     *
     * @return void
     */
    public function maybe_render_captcha_image(): void {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 只读图片请求，不修改用户数据
        $captcha_request = ( isset( $_GET['admin_kit_captcha'] ) && is_scalar( $_GET['admin_kit_captcha'] ) )
            ? \sanitize_text_field( \wp_unslash( $_GET['admin_kit_captcha'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 只读图片请求，不修改用户数据
            : '';

        if ( '1' !== $captcha_request ) {
            return;
        }

        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();
        if ( empty( $settings['login']['login_captcha'] ) || ! $this->captcha->is_available() ) {
            return;
        }

        $this->captcha->generate_captcha_image();
    }
}
