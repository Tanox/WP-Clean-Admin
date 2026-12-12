<?php
/**
 * AdminKit Login Captcha
 *
 * 承载登录 CAPTCHA 的生成、图像渲染与校验逻辑，从 Login 主类抽取。
 *
 * @package AdminKit
 * @version  3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-login-captcha-image-tasks.php';
require_once __DIR__ . '/class-admin-kit-login-captcha-storage-tasks.php';

/**
 * 登录验证码类
 */
class Login_Captcha {

    use LoginCaptchaImageTasks;
    use LoginCaptchaStorageTasks;

    /**
     * 当前环境是否具备生成 PNG 验证码所需的 GD 能力
     *
     * @return bool
     */
    public function is_available(): bool {
        foreach ( array( 'imagecreatetruecolor', 'imagecolorallocate', 'imagefilledrectangle', 'imageline', 'imagestring', 'imagepng', 'imagedestroy' ) as $function ) {
            if ( ! function_exists( $function ) ) {
                return false;
            }
        }

        return true;
    }

    /**
     * Initialize CAPTCHA hooks
     *
     * @return void
     */
    public function init(): void {
        if ( ! function_exists( 'add_action' ) || ! function_exists( 'add_filter' ) ) {
            return;
        }

        // 未在设置中启用时完全不注册钩子，避免登录页被强制要求验证码
        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();
        if ( empty( $settings['login']['login_captcha'] ) ) {
            return;
        }

        // GD 不可用时无法生成图片；此时不注册强制校验，避免所有用户被锁在登录页外。
        if ( ! $this->is_available() ) {
            return;
        }

        \add_action( 'login_form', array( $this, 'render_captcha' ) );
        \add_filter( 'authenticate', array( $this, 'verify_captcha' ), 25, 3 );
    }

    /**
     * 生成验证码码
     *
     * @return string
     */
    private function generate_captcha(): string {
        // Generate random code
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code       = '';
        $max_index  = strlen( $characters ) - 1;

        for ( $i = 0; $i < 6; $i++ ) {
            $code .= $characters[ random_int( 0, $max_index ) ];
        }

        // Store in transient (wp_session doesn't exist in WordPress core)
        // 键包含 IP 与浏览器会话指纹：同一出口 IP 下的多个用户不会互相覆盖验证码，
        // 同一用户在不同 IP 下也不会共享验证码。
        $user_ip = $this->get_captcha_user_key();
        if ( function_exists( '\set_transient' ) && '' !== $user_ip ) {
            \set_transient( $this->get_captcha_transient_key( $user_ip ), $code, 300 ); // 5 minutes
        }

        return $code;
    }

    /**
     * Render CAPTCHA form
     *
     * @return void
     */
    public function render_captcha(): void {
        // Get current URL（CLI / 异常请求下 $_SERVER 可能缺键，统一做守卫）
        $scheme      = ( function_exists( '\is_ssl' ) && \is_ssl() ? 'https://' : 'http://' );
        $host        = isset( $_SERVER['HTTP_HOST'] ) ? \sanitize_text_field( \wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
        $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? \sanitize_text_field( \wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
        $current_url = $scheme . $host . $request_uri;

        // Generate CAPTCHA image URL
        $captcha_url = function_exists( '\add_query_arg' ) ? \add_query_arg( array( 'admin_kit_captcha' => '1' ), $current_url ) : $current_url;

        // Add cache buster
        $captcha_url = function_exists( '\add_query_arg' ) ? \add_query_arg( array( 't' => time() ), $captcha_url ) : $captcha_url;

        ?>
        <div class="admin-kit-captcha-form">
            <p>
                <label for="admin_kit_captcha"><?php echo \esc_html( \__( 'CAPTCHA', 'admin-kit' ) ); ?></label>
                <br />
                <img src="<?php echo \esc_url( $captcha_url ); ?>" alt="CAPTCHA" class="admin-kit-captcha-image" />
                <br />
                <input type="text" name="admin_kit_captcha" id="admin_kit_captcha" class="input" value="" size="20" maxlength="6" autocomplete="off" placeholder="<?php echo \esc_attr( \__( 'Enter CAPTCHA code', 'admin-kit' ) ); ?>" />
                <br />
                <small><a href="<?php echo \esc_url( $current_url ); ?>" class="admin-kit-refresh-captcha"><?php echo \esc_html( \__( 'Refresh CAPTCHA', 'admin-kit' ) ); ?></a></small>
            </p>
        </div>
        <?php
    }

    /**
     * Verify CAPTCHA
     *
     * @param object $user 参数说明.
     * @param string $username 参数说明.
     * @param string $password 参数说明.
     * @return object
     */
    public function verify_captcha( $user, $username, $password ) {
        // 仅对 wp-login.php 的用户名/密码表单生效。
        // XML-RPC、REST 应用密码、Cron、AJAX 以及程序化 wp_signon() 调用没有
        // admin_kit_captcha 字段，若一并校验会把非表单登录方式全部锁死。
        if (
            ! isset( $_POST['log'], $_POST['pwd'] ) // phpcs:ignore WordPress.Security.NonceVerification.Missing -- 只读登录表单存在性判断
            || ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST )
            || ( defined( 'REST_REQUEST' ) && REST_REQUEST )
            || ( defined( 'DOING_CRON' ) && DOING_CRON )
            || ( defined( 'DOING_AJAX' ) && DOING_AJAX )
        ) {
            return $user;
        }

        // Skip if user is already an error
        if ( function_exists( '\is_wp_error' ) && \is_wp_error( $user ) ) {
            return $user;
        }

        // 该过滤器仅在验证码启用时注册，因此此处必须校验验证码：
        // 若请求未携带 admin_kit_captcha 字段，直接拒绝，避免“不提交字段即绕过验证码”。
        if ( ! isset( $_POST['admin_kit_captcha'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
            return new \WP_Error( 'invalid_captcha', \__( 'Invalid CAPTCHA code. Please try again.', 'admin-kit' ) );
        }

        $raw_code       = ( function_exists( '\wp_unslash' ) && is_scalar( $_POST['admin_kit_captcha'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Missing -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
            ? \wp_unslash( $_POST['admin_kit_captcha'] ) // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
            : '';
        $submitted_code = function_exists( '\sanitize_text_field' ) ? \sanitize_text_field( $raw_code ) : $raw_code;

        // Get stored CAPTCHA code
        $stored_code = '';
        $user_ip     = $this->get_captcha_user_key();

        // Use transient for storage (wp_session doesn't exist in WordPress core)
        if ( function_exists( '\get_transient' ) && '' !== $user_ip ) {
            $stored_code = \get_transient( $this->get_captcha_transient_key( $user_ip ) );
        }

        // Verify CAPTCHA code with a constant-time comparison
        $submitted_code = is_scalar( $submitted_code ) ? (string) $submitted_code : '';
        $stored_code    = is_scalar( $stored_code ) ? (string) $stored_code : '';

        if (
            '' === $submitted_code
            || '' === $stored_code
            || ! \hash_equals( strtoupper( $stored_code ), strtoupper( $submitted_code ) )
        ) {
            return new \WP_Error( 'invalid_captcha', \__( 'Invalid CAPTCHA code. Please try again.', 'admin-kit' ) );
        }

        // 校验通过后立即失效，防止同一验证码被重放
        if ( function_exists( '\delete_transient' ) && '' !== $user_ip ) {
            \delete_transient( $this->get_captcha_transient_key( $user_ip ) );
        }

        return $user;
    }
}
