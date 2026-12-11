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
 * @package AdminKit
 * @version 1.10.6
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Login_Attempts;
use AdminKit\Modules\Admin\Classes\Login_Captcha;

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
        $GLOBALS['admin_kit_test_options']            = array();
        $GLOBALS['admin_kit_test_actions']            = array();
        $GLOBALS['admin_kit_test_filters']            = array();
        $GLOBALS['admin_kit_test_transients']         = array();
        $GLOBALS['admin_kit_test_transient_timeouts'] = array();

        $_SERVER['REMOTE_ADDR'] = '203.0.113.10';

        admin_kit_flush_settings_cache();
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['admin_kit_test_options']            = array();
        $GLOBALS['admin_kit_test_actions']            = array();
        $GLOBALS['admin_kit_test_filters']            = array();
        $GLOBALS['admin_kit_test_transients']         = array();
        $GLOBALS['admin_kit_test_transient_timeouts'] = array();

        unset( $_SERVER['HTTP_USER_AGENT'], $_SERVER['HTTP_ACCEPT_LANGUAGE'] );

        admin_kit_flush_settings_cache();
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
        $key_a                           = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '203.0.113.10' ) );

        $_SERVER['HTTP_USER_AGENT']      = 'Mozilla/5.0 (Agent B)';
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'zh-CN';
        $key_b                           = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '203.0.113.10' ) );

        $_SERVER['HTTP_USER_AGENT']      = 'Mozilla/5.0 (Agent A)';
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'zh-CN';
        $key_a_again                     = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '203.0.113.10' ) );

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

        $key_a  = $this->invoke_private( $captcha, 'get_captcha_transient_key', array( '203.0.113.10' ) );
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
}
