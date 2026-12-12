<?php
/**
 * 登录失败计数隔离性回归测试
 *
 * 覆盖本轮修复的登录失败计数缺陷：
 * 1. 失败计数键改为「IP + 用户名」复合键，共享网络下正常用户不再被连坐；
 * 2. 采用固定窗口（首次失败写入锁定窗口，后续失败不刷新 TTL），
 *    攻击者无法通过持续尝试让计数永不过期。
 *
 * @package AdminKit
 * @version 1.10.6
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Login_Attempts;

require_once __DIR__ . '/bootstrap.php';

/**
 * LoginAttemptsIsolationTest 类。
 */
class LoginAttemptsIsolationTest extends TestCase {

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
     * 执行 test_login_attempt_key_scopes_by_username。
     *
     * @return void
     */
    public function test_login_attempt_key_scopes_by_username(): void {
        $attempts = new Login_Attempts();

        $key_a        = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'alice' ) );
        $key_b        = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'bob' ) );
        $key_a_upper  = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'ALICE' ) );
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
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'login' => array(
                'restrict_login_attempts' => 1,
                'max_login_attempts'      => 3,
                'lockout_duration'        => 300,
            ),
        );
        admin_kit_flush_settings_cache();

        $attempts = new Login_Attempts();

        // alice 连续失败 3 次
        for ( $i = 0; $i < 3; $i++ ) {
            $attempts->log_failed_login( 'alice' );
        }

        $key_alice = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'alice' ) );
        $key_bob   = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'bob' ) );

        $this->assertSame( 3, get_transient( $key_alice )['count'] );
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
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'login' => array(
                'restrict_login_attempts' => 1,
                'max_login_attempts'      => 5,
                'lockout_duration'        => 300,
            ),
        );
        admin_kit_flush_settings_cache();

        $attempts = new Login_Attempts();

        $attempts->log_failed_login( 'alice' );
        $key = $this->invoke_private( $attempts, 'get_key', array( '203.0.113.10', 'alice' ) );

        $first_expiry = get_transient( $key )['expires'];
        $this->assertGreaterThan( 0, $first_expiry );

        // 后续失败刷新计数，但不得延后到期时间
        $attempts->log_failed_login( 'alice' );
        $attempts->log_failed_login( 'alice' );

        $third = get_transient( $key );
        $this->assertSame( 3, $third['count'] );
        $this->assertSame( $first_expiry, $third['expires'] );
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
        $this->assertSame( 1, get_transient( $key_bob )['count'] );
    }
}
