<?php
/**
 * AdminKit Login Two-Factor Recovery Store Tasks
 *
 * 恢复码的哈希、一次性明文暂存与清理；从 recovery tasks 拆出以保持单文件
 * 低于 200 行。主类通过组合 trait 使用，公开 API 不变。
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
 * Login two-factor recovery storage tasks
 */
trait LoginTwoFactorRecoveryStoreTasks {

    /**
     * 删除全部恢复码与待展示明文
     *
     * @param int $user_id 用户 ID.
     * @return void
     */
    public function delete_recovery_codes( int $user_id ): void {
        if ( function_exists( '\delete_user_meta' ) ) {
            \delete_user_meta( $user_id, 'admin_kit_two_factor_recovery_codes' );
        }

        if ( function_exists( '\delete_transient' ) ) {
            \delete_transient( $this->recovery_codes_transient_key( $user_id ) );
        }
    }

    /**
     * 取出并删除待展示的一次性明文
     *
     * @param int $user_id 用户 ID.
     * @return array<int, string>
     */
    public function pull_recovery_codes_plain( int $user_id ): array {
        if ( ! function_exists( '\get_transient' ) ) {
            return array();
        }

        $key   = $this->recovery_codes_transient_key( $user_id );
        $codes = \get_transient( $key );

        if ( function_exists( '\delete_transient' ) ) {
            \delete_transient( $key );
        }

        return is_array( $codes ) ? array_values( array_filter( $codes, 'is_string' ) ) : array();
    }

    /**
     * 暂存明文恢复码，供下一次资料页请求展示
     *
     * @param int                $user_id 用户 ID.
     * @param array<int, string> $codes 恢复码.
     * @return void
     */
    private function store_recovery_codes_plain( int $user_id, array $codes ): void {
        if ( function_exists( '\set_transient' ) ) {
            \set_transient( $this->recovery_codes_transient_key( $user_id ), $codes, 600 );
        }
    }

    /**
     * 恢复码 transient 键
     *
     * @param int $user_id 用户 ID.
     * @return string
     */
    private function recovery_codes_transient_key( int $user_id ): string {
        return 'admin_kit_two_factor_recovery_plain_' . $user_id;
    }

    /**
     * 归一化恢复码：大写并去掉空格、连字符
     *
     * @param mixed $code 原始输入.
     * @return string
     */
    private function normalize_recovery_code( $code ): string {
        if ( ! is_scalar( $code ) ) {
            return '';
        }

        $normalized = strtoupper( (string) $code );
        $normalized = preg_replace( '/[^A-Z0-9]/', '', $normalized );

        return is_string( $normalized ) ? $normalized : '';
    }

    /**
     * 生成恢复码哈希
     *
     * @param string $code 恢复码.
     * @return string
     */
    private function hash_recovery_code( string $code ): string {
        if ( function_exists( '\wp_hash_password' ) ) {
            return (string) \wp_hash_password( $this->normalize_recovery_code( $code ) );
        }

        return (string) password_hash( $this->normalize_recovery_code( $code ), PASSWORD_DEFAULT );
    }

    /**
     * 校验恢复码哈希
     *
     * @param string $code 归一化恢复码.
     * @param string $hash 哈希.
     * @return bool
     */
    private function check_recovery_hash( string $code, string $hash ): bool {
        if ( function_exists( '\wp_check_password' ) ) {
            return (bool) \wp_check_password( $code, $hash );
        }

        return (bool) password_verify( $code, $hash );
    }
}
