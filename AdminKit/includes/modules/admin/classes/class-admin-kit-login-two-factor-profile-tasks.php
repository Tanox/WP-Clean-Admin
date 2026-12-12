<?php
/**
 * AdminKit Login Two-Factor Profile Tasks
 *
 * 个人资料页的两步验证启用/停用入口：展示密钥与 otpauth 串，
 * 仅在用户提交有效验证码后启用，避免“有密钥却从未录入验证器”导致登录被锁。
 *
 * @package AdminKit
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Login two-factor profile tasks
 */
trait LoginTwoFactorProfileTasks {

    /**
     * 渲染个人资料页的两步验证区段
     *
     * @param object $user 用户对象.
     * @return void
     */
    public function render_profile_section( $user ): void {
        if ( ! is_object( $user ) || ! isset( $user->ID ) ) {
            return;
        }

        if ( ! function_exists( '\current_user_can' ) || ! \current_user_can( 'edit_user', (int) $user->ID ) ) {
            return;
        }

        $user_id = (int) $user->ID;

        // 密钥与启用/停用操作仅对账号本人开放。
        // 管理员虽然拥有 edit_user 能力，也不应能读取其他用户的 TOTP 密钥
        // 或代替其关闭两步验证，否则等于绕过第二因素。
        if ( function_exists( '\get_current_user_id' ) && \get_current_user_id() !== $user_id ) {
            $enabled   = function_exists( '\get_user_meta' ) ? (bool) \get_user_meta( $user_id, 'admin_kit_two_factor_enabled', true ) : false;
            $can_reset = function_exists( '\current_user_can' ) && \current_user_can( 'manage_options' );
            ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><?php echo \esc_html( \__( 'Two-Factor Authentication', 'admin-kit' ) ); ?></th>
                    <td>
                        <p><strong><?php echo $enabled ? \esc_html( \__( 'Enabled', 'admin-kit' ) ) : \esc_html( \__( 'Disabled', 'admin-kit' ) ); ?></strong></p>
                        <p class="description"><?php echo \esc_html( \__( 'Two-factor authentication can only be managed by the account owner.', 'admin-kit' ) ); ?></p>
                        <?php if ( $enabled && $can_reset ) : ?>
                            <p>
                                <label>
                                    <input type="checkbox" name="admin_kit_two_factor_reset" value="1" />
                                    <?php echo \esc_html( \__( 'Reset two-factor authentication for this account (use when the user has lost access to their authenticator).', 'admin-kit' ) ); ?>
                                </label>
                            </p>
                            <?php
                            if ( function_exists( '\wp_nonce_field' ) ) {
                                \wp_nonce_field( 'admin_kit_two_factor_profile', 'admin_kit_two_factor_profile_nonce' );
                            }
                            ?>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
            <?php
            return;
        }

        $enabled = function_exists( '\get_user_meta' ) ? (bool) \get_user_meta( $user_id, 'admin_kit_two_factor_enabled', true ) : false;
        $secret  = $this->get_two_factor_secret( $user_id );
        $otpauth = $this->get_otpauth_uri( $user_id );

        $recovery_codes = array();
        $recovery_count = 0;

        // 恢复码明文仅在本人资料页读取一次；管理员查看他人资料时不读取、不展示。
        $is_self = ! function_exists( '\get_current_user_id' ) || \get_current_user_id() === $user_id;
        if ( $is_self ) {
            $recovery_codes = $this->pull_recovery_codes_plain( $user_id );
            $recovery_count = $this->get_recovery_code_count( $user_id );
        }
        ?>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><?php echo \esc_html( \__( 'Two-Factor Authentication', 'admin-kit' ) ); ?></th>
                <td>
                    <?php if ( $enabled ) : ?>
                        <p><strong><?php echo \esc_html( \__( 'Enabled', 'admin-kit' ) ); ?></strong></p>
                        <p>
                            <label for="admin_kit_two_factor_code"><?php echo \esc_html( \__( 'Authentication Code or Recovery Code', 'admin-kit' ) ); ?></label><br />
                            <input type="text" class="regular-text" id="admin_kit_two_factor_code" name="admin_kit_two_factor_code" maxlength="14" autocomplete="off" inputmode="text" value="" placeholder="123456 / XXXX-XXXX" />
                        </p>
                        <label>
                            <input type="checkbox" name="admin_kit_two_factor_disable" value="1" />
                            <?php echo \esc_html( \__( 'Disable two-factor authentication for this account (current code required).', 'admin-kit' ) ); ?>
                        </label>
                        <p>
                            <label>
                                <input type="checkbox" name="admin_kit_two_factor_regenerate" value="1" />
                                <?php echo \esc_html( \__( 'Generate new recovery codes (current code required; old codes stop working).', 'admin-kit' ) ); ?>
                            </label>
                        </p>
                        <p class="description">
                            <?php
                            echo \esc_html(
                                sprintf(
                                    /* translators: %d: number of unused recovery codes. */
                                    \__( 'Unused recovery codes: %d', 'admin-kit' ),
                                    $recovery_count
                                )
                            );
                            ?>
                        </p>
                    <?php else : ?>
                        <label>
                            <input type="checkbox" name="admin_kit_two_factor_enable" value="1" />
                            <?php echo \esc_html( \__( 'Enable two-factor authentication for this account.', 'admin-kit' ) ); ?>
                        </label>
                        <p class="description">
                            <?php echo \esc_html( \__( 'First save the profile to generate your secret, then add it to your authenticator app and enter the current 6-digit code to finish enabling.', 'admin-kit' ) ); ?>
                        </p>
                        <p>
                            <label for="admin_kit_two_factor_code"><?php echo \esc_html( \__( 'Authentication Code', 'admin-kit' ) ); ?></label><br />
                            <input type="text" class="small-text" id="admin_kit_two_factor_code" name="admin_kit_two_factor_code" maxlength="6" autocomplete="off" inputmode="numeric" value="" />
                        </p>
                    <?php endif; ?>

                    <?php if ( ! empty( $recovery_codes ) ) : ?>
                        <div class="notice notice-warning inline">
                            <p><strong><?php echo \esc_html( \__( 'Save these recovery codes now. Each code works once and will not be shown again.', 'admin-kit' ) ); ?></strong></p>
                            <p><code><?php echo \esc_html( implode( '  ', $recovery_codes ) ); ?></code></p>
                        </div>
                    <?php endif; ?>

                    <?php if ( '' !== $secret && ! $enabled ) : ?>
                        <p>
                            <?php echo \esc_html( \__( 'Secret:', 'admin-kit' ) ); ?>
                            <code><?php echo \esc_html( $secret ); ?></code>
                        </p>
                        <?php if ( '' !== $otpauth ) : ?>
                            <p class="description">
                                <code><?php echo \esc_html( $otpauth ); ?></code>
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php
                    if ( function_exists( '\wp_nonce_field' ) ) {
                        \wp_nonce_field( 'admin_kit_two_factor_profile', 'admin_kit_two_factor_profile_nonce' );
                    }
                    ?>
                </td>
            </tr>
        </table>
        <?php
    }
}
