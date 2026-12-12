<?php
/**
 * AdminKit Login Two-Factor Recovery Tasks
 *
 * 一次性恢复码：启用两步验证时生成 8 个，数据库中只保存哈希；登录时可替代
 * 6 位动态码使用，使用后立即失效。明文只在生成后的 10 分钟内展示一次。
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

require_once __DIR__ . '/class-admin-kit-login-two-factor-recovery-store-tasks.php';

/**
 * Login two-factor recovery tasks
 */
trait LoginTwoFactorRecoveryTasks {

    use LoginTwoFactorRecoveryStoreTasks;

    /**
     * 生成 8 个恢复码并保存哈希，返回一次性明文
     *
     * @param int $user_id 用户 ID.
     * @return array<int, string>
     */
    public function generate_recovery_codes( int $user_id ): array {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $codes    = array();

        for ( $i = 0; $i < 8; $i++ ) {
            $raw = '';
            for ( $j = 0; $j < 8; $j++ ) {
                $raw .= $alphabet[ random_int( 0, strlen( $alphabet ) - 1 ) ];
            }
            $codes[] = substr( $raw, 0, 4 ) . '-' . substr( $raw, 4, 4 );
        }

        $hashes = array();
        foreach ( $codes as $code ) {
            $hashes[] = $this->hash_recovery_code( $code );
        }

        $stored = false;
        if ( function_exists( '\update_user_meta' ) ) {
            $stored = (bool) \update_user_meta( $user_id, 'admin_kit_two_factor_recovery_codes', $hashes );
        }

        // 只有哈希确实写入后才展示明文，避免数据库写入失败时给出不可用的恢复码。
        if ( $stored ) {
            $this->store_recovery_codes_plain( $user_id, $codes );
        }

        return $codes;
    }

    /**
     * 校验动态码或恢复码
     *
     * @param int    $user_id 用户 ID.
     * @param string $code 用户输入.
     * @return bool
     */
    public function verify_second_factor_or_recovery( int $user_id, string $code ): bool {
        if ( $this->totp->verify( $code, $this->get_two_factor_secret( $user_id ) ) ) {
            return true;
        }

        return $this->verify_recovery_code( $user_id, $code );
    }

    /**
     * 剩余可用恢复码数量
     *
     * @param int $user_id 用户 ID.
     * @return int
     */
    public function get_recovery_code_count( int $user_id ): int {
        if ( ! function_exists( '\get_user_meta' ) ) {
            return 0;
        }

        $hashes = \get_user_meta( $user_id, 'admin_kit_two_factor_recovery_codes', true );

        return is_array( $hashes ) ? count( $hashes ) : 0;
    }

    /**
     * 校验并消费一个恢复码
     *
     * @param int    $user_id 用户 ID.
     * @param string $code 用户输入的恢复码.
     * @return bool
     */
    public function verify_recovery_code( int $user_id, string $code ): bool {
        $normalized = $this->normalize_recovery_code( $code );
        if ( 8 !== strlen( $normalized ) || ! function_exists( '\get_user_meta' ) ) {
            return false;
        }

        $hashes = \get_user_meta( $user_id, 'admin_kit_two_factor_recovery_codes', true );
        if ( ! is_array( $hashes ) || empty( $hashes ) ) {
            return false;
        }

        foreach ( $hashes as $index => $hash ) {
            if ( is_string( $hash ) && $this->check_recovery_hash( $normalized, $hash ) ) {
                unset( $hashes[ $index ] );
                if ( function_exists( '\update_user_meta' ) ) {
                    \update_user_meta( $user_id, 'admin_kit_two_factor_recovery_codes', array_values( $hashes ) );
                }
                return true;
            }
        }

        return false;
    }
}
