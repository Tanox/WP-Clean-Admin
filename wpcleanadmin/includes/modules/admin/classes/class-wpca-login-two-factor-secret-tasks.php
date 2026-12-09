<?php
/**
 * WPCleanAdmin Login Two-Factor Secret Tasks
 *
 * 双因素认证密钥生成、QR 码地址与随机数工具，公开 API 不变。
 * 主类 `Login_TwoFactor` 通过 `use LoginTwoFactorSecretTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.10.4
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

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
     * `wpca_two_factor_enabled`，避免“有密钥但用户从未扫码”导致登录锁死。
     *
     * @param int $user_id 参数说明.
     * @return void
     */
    public function generate_two_factor_secret( $user_id ): void {
        $secret = $this->create_random_secret();

        if ( function_exists( '\update_user_meta' ) ) {
            \update_user_meta( $user_id, 'wpca_two_factor_secret', $secret );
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
            \update_user_meta( $user_id, 'wpca_two_factor_enabled', $enabled ? 1 : 0 );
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

        $secret = \get_user_meta( $user_id, 'wpca_two_factor_secret', true );

        return is_string( $secret ) ? $secret : '';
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
     * Generate QR code URL for two-factor authentication
     *
     * @deprecated 1.9.18 chart.googleapis.com 已停止服务，二维码地址大概率不可用；
     *             资料页改用 {@see get_otpauth_uri()} 展示 otpauth 串与密钥。
     *
     * @param int $user_id 参数说明.
     * @return string
     */
    public function get_qr_code_url( $user_id ): string {
        $otpauth_url = $this->get_otpauth_uri( $user_id );
        if ( '' === $otpauth_url ) {
            return '';
        }

        // Return QR code URL
        return 'https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=' . urlencode( $otpauth_url );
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
