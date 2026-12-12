<?php
/**
 * AdminKit Login Two-Factor Secret Tasks
 *
 * 双因素认证密钥生成、QR 码地址与随机数工具，公开 API 不变。
 * 主类 `Login_TwoFactor` 通过 `use LoginTwoFactorSecretTasks;` 组合。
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
 * Login two-factor secret tasks
 */
trait LoginTwoFactorSecretTasks {

    /**
     * Generate two-factor authentication secret for user
     *
     * 仅写入密钥，不自动启用两步验证：用户在个人资料页确认验证码后才置
     * `admin_kit_two_factor_enabled`，避免“有密钥但用户从未扫码”导致登录锁死。
     *
     * @param int $user_id 参数说明.
     * @return void
     */
    public function generate_two_factor_secret( $user_id ): void {
        $secret = $this->create_random_secret();

        if ( function_exists( '\update_user_meta' ) ) {
            \update_user_meta( $user_id, 'admin_kit_two_factor_secret', $secret );
        }
    }

    /**
     * 设置用户的两步验证启用状态
     *
     * @param int  $user_id 用户 ID.
     * @param bool $enabled 是否启用.
     * @return void
     */
    public function set_two_factor_enabled( $user_id, bool $enabled ): void {
        if ( function_exists( '\update_user_meta' ) ) {
            \update_user_meta( $user_id, 'admin_kit_two_factor_enabled', $enabled ? 1 : 0 );
        }
    }

    /**
     * 读取用户密钥
     *
     * @param int $user_id 用户 ID.
     * @return string
     */
    public function get_two_factor_secret( $user_id ): string {
        if ( ! function_exists( '\get_user_meta' ) ) {
            return '';
        }

        $secret = \get_user_meta( $user_id, 'admin_kit_two_factor_secret', true );

        return is_string( $secret ) ? $secret : '';
    }

    /**
     * 重置用户的两步验证（删除密钥并关闭），供管理员在用户丢失验证器时恢复账号
     *
     * @param int $user_id 用户 ID.
     * @return void
     */
    public function reset_two_factor( int $user_id ): void {
        if ( function_exists( '\delete_user_meta' ) ) {
            \delete_user_meta( $user_id, 'admin_kit_two_factor_secret' );
        }

        if ( method_exists( $this, 'delete_recovery_codes' ) ) {
            $this->delete_recovery_codes( $user_id );
        }

        $this->set_two_factor_enabled( $user_id, false );
    }

    /**
     * Update two-factor authentication secret
     *
     * @param int $user_id 参数说明.
     * @return void
     */
    public function update_two_factor_secret( $user_id ): void {
        // Check if secret already exists
        if ( '' === $this->get_two_factor_secret( $user_id ) ) {
            // Generate new secret if it doesn't exist
            $this->generate_two_factor_secret( $user_id );
        }
    }

    /**
     * Create random secret for two-factor authentication
     *
     * @return string
     * @noinspection PhpUnusedPrivateMethodInspection Used by test validation script
     */
    public function create_random_secret(): string {
        $chars  = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';

        for ( $i = 0; $i < 32; $i++ ) {
            $secret .= $chars[ random_int( 0, strlen( $chars ) - 1 ) ];
        }

        return $secret;
    }

    /**
     * 生成 otpauth:// 校验串（可交给本地二维码工具或手动录入密钥）
     *
     * @param int $user_id 用户 ID.
     * @return string
     */
    public function get_otpauth_uri( $user_id ): string {
        if ( ! function_exists( '\get_userdata' ) ) {
            return '';
        }

        $user = \get_userdata( $user_id );
        if ( ! $user || ! isset( $user->user_email ) ) {
            return '';
        }

        $secret = $this->get_two_factor_secret( $user_id );
        if ( '' === $secret ) {
            return '';
        }

        $site_name = function_exists( '\get_bloginfo' ) ? \get_bloginfo( 'name' ) : 'WordPress';

        return 'otpauth://totp/' . rawurlencode( $site_name . ':' . $user->user_email )
            . '?secret=' . rawurlencode( $secret )
            . '&issuer=' . rawurlencode( $site_name );
    }
}
