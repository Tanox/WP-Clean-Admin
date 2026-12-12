<?php
/**
 * AdminKit Login Two Factor
 *
 * 承载双因素认证的逻辑（密钥生成、OTP、QR、校验与表单），从 Login 主类抽取。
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

require_once __DIR__ . '/class-admin-kit-login-totp.php';
require_once __DIR__ . '/class-admin-kit-login-two-factor-secret-tasks.php';
require_once __DIR__ . '/class-admin-kit-login-two-factor-recovery-tasks.php';
require_once __DIR__ . '/class-admin-kit-login-two-factor-auth-tasks.php';
require_once __DIR__ . '/class-admin-kit-login-two-factor-profile-tasks.php';
require_once __DIR__ . '/class-admin-kit-login-two-factor-profile-save-tasks.php';

/**
 * 双因素认证类
 */
class Login_TwoFactor {

    use LoginTwoFactorSecretTasks;
    use LoginTwoFactorRecoveryTasks;
    use LoginTwoFactorAuthTasks;
    use LoginTwoFactorProfileTasks;
    use LoginTwoFactorProfileSaveTasks;

    /**
     * TOTP 工具实例
     *
     * @var Login_TOTP
     */
    private $totp;

    /**
     * 构造时初始化 TOTP 助手
     *
     * @return void
     */
    public function __construct() {
        $this->totp = new Login_TOTP();
    }

    /**
     * Initialize two-factor authentication hooks
     *
     * 仅在设置中启用两步验证时注册；用户级启用由资料页显式完成，
     * 不再对注册/改资料的用户自动启用（避免无密钥却强制拦截导致锁死）。
     *
     * @return void
     */
    public function init(): void {
        if ( ! function_exists( 'add_action' ) || ! function_exists( 'add_filter' ) ) {
            return;
        }

        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();
        if ( empty( $settings['security']['two_factor_auth'] ) ) {
            return;
        }

        \add_filter( 'wp_authenticate_user', array( $this, 'check_two_factor_auth' ), 20, 2 );
        \add_action( 'login_form', array( $this, 'render_two_factor_form' ) );

        // 用户级启用/停用入口（个人资料页）
        \add_action( 'show_user_profile', array( $this, 'render_profile_section' ) );
        \add_action( 'edit_user_profile', array( $this, 'render_profile_section' ) );
        \add_action( 'personal_options_update', array( $this, 'save_profile_settings' ) );
        \add_action( 'edit_user_profile_update', array( $this, 'save_profile_settings' ) );
    }
}
