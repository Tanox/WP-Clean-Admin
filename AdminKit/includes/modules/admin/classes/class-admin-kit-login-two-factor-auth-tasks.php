<?php
/**
 * AdminKit Login Two-Factor Auth Tasks
 *
 * 双因素认证表单渲染、登录校验与失败处理，公开 API 不变。
 * 主类 `Login_TwoFactor` 通过 `use LoginTwoFactorAuthTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Login two-factor auth tasks
 */
trait LoginTwoFactorAuthTasks {

    /**
     * Render two-factor authentication form
     *
     * @return void
     */
    public function render_two_factor_form(): void {
        $flag = ( isset( $_REQUEST['admin_kit_two_factor'] ) && is_scalar( $_REQUEST['admin_kit_two_factor'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
            ? \sanitize_text_field( \wp_unslash( $_REQUEST['admin_kit_two_factor'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
            : '';

        if ( '1' !== $flag ) {
            return;
        }

        // 仅用于回填隐藏字段；真正的身份校验在 check_two_factor_auth() 中完成
        $raw_user_id = ( isset( $_REQUEST['admin_kit_user_id'] ) && is_scalar( $_REQUEST['admin_kit_user_id'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
            ? \wp_unslash( $_REQUEST['admin_kit_user_id'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
            : 0;
        $user_id     = function_exists( '\absint' ) ? (int) \absint( $raw_user_id ) : (int) $raw_user_id;
        ?>
        <div class="admin-kit-two-factor-form">
            <h2><?php echo \esc_html( \__( 'Two-Factor Authentication', 'admin-kit' ) ); ?></h2>
            <p><?php echo \esc_html( \__( 'Please enter the 6-digit code from your authenticator app, or one unused recovery code, together with your username and password.', 'admin-kit' ) ); ?></p>

            <label for="admin_kit_two_factor_code"><?php echo \esc_html( \__( 'Authentication Code or Recovery Code', 'admin-kit' ) ); ?></label>
            <input type="text" name="admin_kit_two_factor_code" id="admin_kit_two_factor_code" class="input" value="" size="20" maxlength="14" autocomplete="off" inputmode="text" placeholder="123456 / XXXX-XXXX" />

            <input type="hidden" name="admin_kit_user_id" value="<?php echo \esc_attr( (string) $user_id ); ?>" />
            <input type="hidden" name="admin_kit_nonce" value="<?php echo \esc_attr( \wp_create_nonce( 'admin_kit_two_factor' ) ); ?>" />
        </div>
        <?php
    }

    /**
     * Check two-factor authentication during login
     *
     * 运行在 `wp_authenticate_user` 过滤器（用户名/密码已通过校验）：
     * 提交验证码时必须与本次通过密码校验的用户是同一账号，否则拒绝，
     * 避免“用 A 账号的密码 + B 账号的验证码”登录成功。
     *
     * @param object $user 参数说明.
     * @param string $password 参数说明.
     * @return object
     */
    public function check_two_factor_auth( $user, $password ) {
        if ( isset( $_POST['admin_kit_two_factor_code'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
            return $this->verify_submitted_code( $user );
        }

        if ( ! is_object( $user ) || ! isset( $user->ID ) ) {
            return $user;
        }

        if ( ! $this->is_two_factor_active( (int) $user->ID ) ) {
            return $user;
        }

        $message = \__( 'Two-factor authentication is required for this account.', 'admin-kit' );

        if ( function_exists( '\add_query_arg' ) && function_exists( '\wp_login_url' ) && function_exists( '\wp_create_nonce' ) && function_exists( '\esc_url' ) ) {
            $form_url = \add_query_arg(
                array(
                    'admin_kit_two_factor' => '1',
                    'admin_kit_user_id'    => (int) $user->ID,
                ),
                \wp_login_url()
            );
            $message .= ' <a href="' . \esc_url( $form_url ) . '">' . \esc_html( \__( 'Enter your authentication code.', 'admin-kit' ) ) . '</a>';
        }

        return new \WP_Error( 'admin_kit_two_factor_required', $message );
    }

    /**
     * 用户是否已启用两步验证且持有密钥
     *
     * @param int $user_id 用户 ID.
     * @return bool
     */
    private function is_two_factor_active( int $user_id ): bool {
        if ( ! function_exists( '\get_user_meta' ) ) {
            return false;
        }

        $enabled = \get_user_meta( $user_id, 'admin_kit_two_factor_enabled', true );
        if ( ! $enabled ) {
            return false;
        }

        // 缺少密钥时不再拦截登录，避免历史上被自动写入 enabled 的账号被锁死
        return '' !== $this->get_two_factor_secret( $user_id );
    }

    /**
     * 校验本次请求携带的验证码
     *
     * @param mixed $user 已通过密码校验的用户对象.
     * @return object
     */
    private function verify_submitted_code( $user ) {
        if ( ! isset( $_POST['admin_kit_user_id'], $_POST['admin_kit_nonce'] ) ) {
            return new \WP_Error( 'invalid_request', \__( 'Authentication request is incomplete.', 'admin-kit' ) );
        }

        $nonce = \sanitize_text_field( \wp_unslash( $_POST['admin_kit_nonce'] ) );
        if ( ! function_exists( '\wp_verify_nonce' ) || ! \wp_verify_nonce( $nonce, 'admin_kit_two_factor' ) ) {
            return new \WP_Error( 'invalid_nonce', \__( 'Invalid nonce.', 'admin-kit' ) );
        }

        $raw_user_id = is_scalar( $_POST['admin_kit_user_id'] ) ? \wp_unslash( $_POST['admin_kit_user_id'] ) : 0; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 已 wp_unslash 并按类型 sanitize/absint/filter_var 校验
        $user_id     = function_exists( '\absint' ) ? (int) \absint( $raw_user_id ) : (int) $raw_user_id;

        // 身份一致性校验：验证码必须属于本次通过用户名/密码校验的账号
        if ( ! is_object( $user ) || ! isset( $user->ID ) || (int) $user->ID !== $user_id ) {
            return new \WP_Error( 'invalid_credentials', \__( 'Invalid username or password.', 'admin-kit' ) );
        }

        $secret = $this->get_two_factor_secret( $user_id );
        if ( '' === $secret ) {
            // 无密钥可校验：记录调试日志并放行，避免账号被永久锁死
            \admin_kit_log( 'Two-Factor: user ' . $user_id . ' has no secret, skipping enforcement.', 'two-factor' );

            return $user;
        }

        $code = ( isset( $_POST['admin_kit_two_factor_code'] ) && is_scalar( $_POST['admin_kit_two_factor_code'] ) )
            ? \sanitize_text_field( \wp_unslash( $_POST['admin_kit_two_factor_code'] ) )
            : '';

        // 验证码错误也计入限流：仅靠密码失败计数无法阻止已窃取密码的攻击者爆破 6 位 TOTP。
        $attempt_key = 'admin_kit_2fa_attempts_' . md5( $user_id . '|' . $this->get_client_ip_for_2fa() );
        $attempts    = function_exists( '\get_transient' ) ? (int) \get_transient( $attempt_key ) : 0;

        if ( $attempts >= 5 ) {
            return new \WP_Error( 'too_many_2fa_attempts', \__( 'Too many invalid authentication codes. Please try again later.', 'admin-kit' ) );
        }

        if ( ! $this->totp->verify( $code, $secret ) && ! $this->verify_recovery_code( $user_id, $code ) ) {
            if ( function_exists( '\set_transient' ) ) {
                \set_transient( $attempt_key, $attempts + 1, 900 );
            }

            return new \WP_Error( 'invalid_code', \__( 'Invalid authentication code or recovery code.', 'admin-kit' ) );
        }

        if ( function_exists( '\delete_transient' ) ) {
            \delete_transient( $attempt_key );
        }

        return $user;
    }

    /**
     * 两步验证限流使用的客户端 IP。
     *
     * @return string
     */
    private function get_client_ip_for_2fa(): string {
        if ( function_exists( '\admin_kit_get_client_ip' ) ) {
            $ip = \admin_kit_get_client_ip();
            return is_string( $ip ) ? $ip : '';
        }

        return isset( $_SERVER['REMOTE_ADDR'] ) ? \sanitize_text_field( \wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    }
}
