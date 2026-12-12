<?php
/**
 * AdminKit Login Two-Factor Profile Save Tasks
 *
 * 个人资料页 2FA 保存逻辑；从 profile 渲染 trait 拆出以保持单文件低于 200 行。
 *
 * @package AdminKit
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.1.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Login two-factor profile save tasks
 */
trait LoginTwoFactorProfileSaveTasks {

    /**
     * 保存个人资料页的两步验证设置
     *
     * @param int $user_id 用户 ID.
     * @return void
     */
    public function save_profile_settings( $user_id ): void {
        $user_id = (int) $user_id;
        $is_self = ! function_exists( '\get_current_user_id' ) || \get_current_user_id() === $user_id;

        if ( ! function_exists( '\current_user_can' ) || ! \current_user_can( 'edit_user', $user_id ) ) {
            return;
        }

        // 非本人只允许具备 manage_options 的管理员执行「重置」，且不读取/展示密钥。
        if ( ! $is_self && ( ! function_exists( '\current_user_can' ) || ! \current_user_can( 'manage_options' ) ) ) {
            return;
        }

        if ( ! isset( $_POST['admin_kit_two_factor_profile_nonce'] ) ) {
            return;
        }

        $nonce = \sanitize_text_field( \wp_unslash( $_POST['admin_kit_two_factor_profile_nonce'] ) );
        if ( ! function_exists( '\wp_verify_nonce' ) || ! \wp_verify_nonce( $nonce, 'admin_kit_two_factor_profile' ) ) {
            return;
        }

        if ( ! $is_self ) {
            if ( isset( $_POST['admin_kit_two_factor_reset'] ) ) {
                $this->reset_two_factor( $user_id );
            }

            return;
        }

        $code = ( isset( $_POST['admin_kit_two_factor_code'] ) && is_scalar( $_POST['admin_kit_two_factor_code'] ) )
            ? \sanitize_text_field( \wp_unslash( $_POST['admin_kit_two_factor_code'] ) )
            : '';

        // 停用同样要求当前有效验证码或恢复码：避免会话被劫持后直接关闭二步验证。
        if ( isset( $_POST['admin_kit_two_factor_disable'] ) ) {
            if ( $this->verify_second_factor_or_recovery( $user_id, $code ) ) {
                $this->set_two_factor_enabled( $user_id, false );
                $this->delete_recovery_codes( $user_id );
            }

            return;
        }

        // 重新生成恢复码：必须提供当前动态码或未使用的恢复码。
        if ( isset( $_POST['admin_kit_two_factor_regenerate'] ) ) {
            if ( $this->verify_second_factor_or_recovery( $user_id, $code ) ) {
                $this->generate_recovery_codes( $user_id );
            }

            return;
        }

        if ( ! isset( $_POST['admin_kit_two_factor_enable'] ) ) {
            return;
        }

        // 尚未生成密钥时先生成；如果同时提交了验证码，则直接用新密钥校验并启用。
        if ( '' === $this->get_two_factor_secret( $user_id ) ) {
            $this->generate_two_factor_secret( $user_id );
        }

        if ( '' === $code ) {
            return;
        }

        if ( $this->totp->verify( $code, $this->get_two_factor_secret( $user_id ) ) ) {
            $this->set_two_factor_enabled( $user_id, true );
            $this->generate_recovery_codes( $user_id );
        }
    }
}
