<?php
/**
 * 登录防护隔离性回归测试
 *
 * 覆盖本轮修复的三项登录相关缺陷：
 * 1. 验证码 transient 键改为「IP + 浏览器指纹」复合键，同 IP 多用户不再互相覆盖；
 * 2. 登录失败计数改为「IP + 用户名」复合键，共享网络下正常用户不再被连坐；
 * 3. 登录失败计数采用固定窗口（首次失败写入到期时间，后续失败不刷新 TTL），
 *    攻击者无法通过持续尝试让计数永不过期。
 *
 * @package WPCleanAdmin
 * @version 1.10.6
 */

namespace WPCleanAdmin\Tests;

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Admin\Classes\Login_Attempts;
use WPCleanAdmin\Modules\Admin\Classes\Login_Captcha;

require_once __DIR__ . '/bootstrap.php';

/**
 * LoginIsolationTest 类。
 */
class LoginIsolationTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['wpca_test_options']           = array();
        $GLOBALS['wpca_test_actions']            = array();
        $GLOBALS['wpca_test_filters']            = array();
        $GLOBALS['wpca_test_transients']         = array();
        $GLOBALS['wpca_test_transient_timeouts'] = array();

        $_SERVER['REMOTE_ADDR'] = '203.0.113.10';

        wpca_flush_settings_cache();
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['wpca_test_options']           = array();
        $GLOBALS['wpca_test_actions']            = array();
        $GLOBALS['wpca_test_filters']            = array();
        $GLOBALS['wpca_test_transients']         = array();
        $GLOBALS['wpca_test_transient_timeouts'] = array();

        unset( $_SERVER['HTTP_USER_AGENT'], $_SERVER['HTTP_ACCEPT_LANGUAGE'] );

        wpca_flush_settings_cache();
    }

    /**
     * 读取私有方法返回值
     *
     * @param object $object 目标对象.
     * @param string $method 方法名.
     * @param array  $args   参数列表.
     * @return mixed
     */
    private function invoke_private( $object, string $method, array $args = array() ) {
        $reflection = new \ReflectionMethod( $object, $method );
        $reflection->setAccessible( true );

        return $reflection->invokeArgs( $object, $args );
    }

    /**
     * 执行 test_captcha_transient_key_includes_browser_fingerprint。
     *
     * @return void
     */
    public function test_captcha_transient_key_includes_browser_fingerprint(): void {
        $captcha = new Login_Captcha();

        $_SERVER['HTTP_USER_AGENT']      = 'Mozilla/5.0 (Agent A)';
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'zh-CN';
        $key_a = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '203.0.113.10' ) );

        $_SERVER['HTTP_USER_AGENT']      = 'Mozilla/5.0 (Agent B)';
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'zh-CN';
        $key_b = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '203.0.113.10' ) );

        $_SERVER['HTTP_USER_AGENT']      = 'Mozilla/5.0 (Agent A)';
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'zh-CN';
        $key_a_again = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '203.0.113.10' ) );

        // 同一 IP + 同一浏览器 → 键稳定
        $this->assertSame( $key_a, $key_a_again );
        // 同一 IP + 不同浏览器 → 键不同，验证码不再互相覆盖
        $this->assertNotSame( $key_a, $key_b );
        // 不同 IP → 键不同
        $key_other_ip = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '198.51.100.7' ) );
        $this->assertNotSame( $key_a, $key_other_ip );
        // 键不得泄露原始 IP
        $this->assertStringNotContainsString( '203.0.113.10', $key_a );
    }

    /**
     * 执行 test_captcha_code_is_not_overwritten_by_another_browser。
     *
     * @return void
     */
    public function test_captcha_code_is_not_overwritten_by_another_browser(): void {
        $captcha = new Login_Captcha();

        // 浏览器 A 生成验证码
        $_SERVER['HTTP_USER_AGENT']      = 'Mozilla/5.0 (Agent A)';
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'zh-CN';
        $this->invoke_private( $captcha, 'generate_captcha' );

        $key_a = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '203.0.113.10' ) );
        $code_a = get_transient( $key_a );
        $this->assertIsString( $code_a );
        $this->assertSame( 6, strlen( $code_a ) );

        // 浏览器 B 在同一 IP 下生成验证码，不得覆盖 A 的验证码
        $_SERVER['HTTP_USER_AGENT']      = 'Mozilla/5.0 (Agent B)';
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'zh-CN';
        $this->invoke_private( $captcha, 'generate_captcha' );

        $key_b = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '203.0.113.10' ) );
        $this->assertNotSame( $key_a, $key_b );
        $this->assertSame( $code_a, get_transient( $key_a ) );
    }

    /**
     * 执行 test_login_attempt_key_scopes_by_username。
     *
     * @return void
     */
    public function test_login_attempt_key_scopes_by_username(): void {
        $attempts = new Login_Attempts();

        $key_a = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'alice' ) );
        $key_b = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'bob' ) );
        $key_a_upper = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'ALICE' ) );
        $key_a_padded = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', '  alice  ' ) );
        $key_other_ip = $this->invoke_private( $attempts, 'get_key', array( '198.51.100.7', 'alice' ) );

        // 同 IP 不同用户名 → 互不影响
        $this->assertNotSame( $key_a, $key_b );
        // 用户名归一化（大小写与空白）后应得同一键
        $this->assertSame( $key_a, $key_a_upper );
        $this->assertSame( $key_a, $key_a_padded );
        // 不同 IP → 不同键
        $this->assertNotSame( $key_a, $key_other_ip );
    }

    /**
     * 执行 test_failed_logins_do_not_lock_other_users_on_same_ip。
     *
     * @return void
     */
    public function test_failed_logins_do_not_lock_other_users_on_same_ip(): void {
        $GLOBALS['wpca_test_options']['wpca_settings'] = array(
            'login' => array(
                'restrict_login_attempts' => 1,
                'max_login_attempts'      => 3,
                'lockout_duration'        => 300,
            ),
        );
        wpca_flush_settings_cache();

        $attempts = new Login_Attempts();

        // alice 连续失败 3 次
        for ( $i = 0; $i < 3; $i++ ) {
            $attempts->log_failed_login( 'alice' );
        }

        $key_alice = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'alice' ) );
        $key_bob   = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'bob' ) );

        $this->assertSame( 3, get_transient( $key_alice ) );
        // bob 未受影响：同 IP 下不产生计数
        $this->assertFalse( get_transient( $key_bob ) );

        // alice 被锁定
        $error = $attempts->check_login_attempts( null, 'alice', 'bad-password' );
        $this->assertInstanceOf( \WP_Error::class, $error );
        $this->assertSame( 'too_many_attempts', $error->get_error_code() );

        // bob 不被连坐
        $this->assertNull( $attempts->check_login_attempts( null, 'bob', 'bad-password' ) );
    }

    /**
     * 执行 test_failed_logins_use_fixed_window_not_sliding。
     *
     * @return void
     */
    public function test_failed_logins_use_fixed_window_not_sliding(): void {
        $GLOBALS['wpca_test_options']['wpca_settings'] = array(
            'login' => array(
                'restrict_login_attempts' => 1,
                'max_login_attempts'      => 5,
                'lockout_duration'        => 300,
            ),
        );
        wpca_flush_settings_cache();

        $attempts = new Login_Attempts();

        $attempts->log_failed_login( 'alice' );
        $key = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'alice' ) );

        $first_expiry = get_option( '_transient_timeout_' . $key, 0 );
        $this->assertGreaterThan( 0, $first_expiry );

        // 后续失败刷新计数，但不得延后到期时间
        $attempts->log_failed_login( 'alice' );
        $attempts->log_failed_login( 'alice' );

        $this->assertSame( 3, get_transient( $key ) );
        $this->assertSame( $first_expiry, get_option( '_transient_timeout_' . $key, 0 ) );
    }

    /**
     * 执行 test_successful_login_clears_only_own_counter。
     *
     * @return void
     */
    public function test_successful_login_clears_only_own_counter(): void {
        $attempts = new Login_Attempts();

        $attempts->log_failed_login( 'alice' );
        $attempts->log_failed_login( 'bob' );

        $key_alice = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'alice' ) );
        $key_bob   = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'bob' ) );

        $attempts->clear_login_attempts( 'alice' );

        $this->assertFalse( get_transient( $key_alice ) );
        $this->assertSame( 1, get_transient( $key_bob ) );
    }
}
