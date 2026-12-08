<?php
/**
 * 登录防护模块门控与 TOTP 单元测试
 *
 * 覆盖：验证码 / 登录尝试限制 / 两步验证必须由设置开关控制；
 * TOTP 生成结果与 RFC 6238 测试向量一致，且能容忍密钥中的换行与空格。
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

namespace WPCleanAdmin\Tests;

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Admin\Classes\Login_Attempts;
use WPCleanAdmin\Modules\Admin\Classes\Login_Captcha;
use WPCleanAdmin\Modules\Admin\Classes\Login_TOTP;
use WPCleanAdmin\Modules\Admin\Classes\Login_TwoFactor;

require_once __DIR__ . '/bootstrap.php';

class LoginProtectionTest extends TestCase {

    protected function setUp(): void {
        $GLOBALS['wpca_test_options'] = array();
        $GLOBALS['wpca_test_actions'] = array();
        $GLOBALS['wpca_test_filters'] = array();
        wpca_flush_settings_cache();
    }

    protected function tearDown(): void {
        $GLOBALS['wpca_test_options'] = array();
        $GLOBALS['wpca_test_actions'] = array();
        $GLOBALS['wpca_test_filters'] = array();
        wpca_flush_settings_cache();
    }

    /**
     * 写入设置并刷新请求内缓存
     *
     * @param array $settings
     */
    private function set_settings( array $settings ): void {
        $GLOBALS['wpca_test_options']['wpca_settings'] = $settings;
        wpca_flush_settings_cache();
    }

    public function test_captcha_registers_no_hooks_when_disabled(): void {
        $this->set_settings( array() );

        ( new Login_Captcha() )->init();

        $this->assertArrayNotHasKey( 'authenticate', $GLOBALS['wpca_test_filters'] );
        $this->assertArrayNotHasKey( 'login_form', $GLOBALS['wpca_test_actions'] );
    }

    public function test_captcha_registers_hooks_when_enabled(): void {
        $this->set_settings( array( 'login' => array( 'login_captcha' => 1 ) ) );

        ( new Login_Captcha() )->init();

        $this->assertArrayHasKey( 'authenticate', $GLOBALS['wpca_test_filters'] );
        $this->assertArrayHasKey( 'login_form', $GLOBALS['wpca_test_actions'] );
    }

    public function test_login_attempts_registers_no_hooks_when_disabled(): void {
        $this->set_settings( array() );

        ( new Login_Attempts() )->init();

        $this->assertArrayNotHasKey( 'authenticate', $GLOBALS['wpca_test_filters'] );
        $this->assertArrayNotHasKey( 'wp_login_failed', $GLOBALS['wpca_test_actions'] );
    }

    public function test_login_attempts_registers_hooks_when_enabled(): void {
        $this->set_settings( array( 'login' => array( 'restrict_login_attempts' => 1 ) ) );

        ( new Login_Attempts() )->init();

        $this->assertArrayHasKey( 'authenticate', $GLOBALS['wpca_test_filters'] );
        $this->assertArrayHasKey( 'wp_login_failed', $GLOBALS['wpca_test_actions'] );
        $this->assertArrayHasKey( 'wp_login', $GLOBALS['wpca_test_actions'] );
    }

    public function test_two_factor_registers_no_hooks_when_disabled(): void {
        $this->set_settings( array() );

        ( new Login_TwoFactor() )->init();

        $this->assertArrayNotHasKey( 'wp_authenticate_user', $GLOBALS['wpca_test_filters'] );
        $this->assertArrayNotHasKey( 'show_user_profile', $GLOBALS['wpca_test_actions'] );
    }

    public function test_two_factor_registers_hooks_when_enabled(): void {
        $this->set_settings( array( 'security' => array( 'two_factor_auth' => 1 ) ) );

        ( new Login_TwoFactor() )->init();

        $this->assertArrayHasKey( 'wp_authenticate_user', $GLOBALS['wpca_test_filters'] );
        $this->assertArrayHasKey( 'show_user_profile', $GLOBALS['wpca_test_actions'] );
        $this->assertArrayHasKey( 'edit_user_profile', $GLOBALS['wpca_test_actions'] );
    }

    public function test_totp_matches_rfc6238_vector(): void {
        $totp = new Login_TOTP();

        // RFC 6238 附录 B：密钥 "12345678901234567890"，counter=1 时为 287082
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

        $this->assertSame( '287082', $totp->generate_otp( $secret, 1 ) );
    }

    public function test_generated_two_factor_secret_is_160_bit(): void {
        $two_factor = new Login_TwoFactor();
        $secret     = $two_factor->create_random_secret();

        $this->assertSame( 32, strlen( $secret ) );
        $this->assertMatchesRegularExpression( '/^[A-Z2-7]{32}$/', $secret );
    }

    public function test_totp_ignores_line_breaks_in_secret(): void {
        $totp = new Login_TOTP();

        $secret = "GEZD\r\nGNBV GY3T\tQOJQGEZDGNBVGY3TQOJQ";

        $this->assertSame( '287082', $totp->generate_otp( $secret, 1 ) );
    }
}
