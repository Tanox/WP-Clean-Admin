<?php
/**
 * 客户端 IP 与模板路径硬化回归测试
 *
 * 覆盖：
 * 1. `admin_kit_get_client_ip()` 对非法 IP 返回空串、对合法 IPv4/IPv6 原样返回；
 * 2. 登录失败计数与登录验证码共用同一 IP 解析入口，避免代理场景下两套键不一致；
 * 3. `admin_kit_get_template_path()` 拒绝 `../` 与绝对路径，防止目录穿越。
 *
 * @package AdminKit
 * @version 3.0.1
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Login_Captcha;

require_once __DIR__ . '/bootstrap.php';

/**
 * ClientIpHardeningTest 类。
 */
class ClientIpHardeningTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $_SERVER['REMOTE_ADDR'] = '203.0.113.10';
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        unset( $_SERVER['REMOTE_ADDR'] );
    }

    /**
     * 非法 REMOTE_ADDR 不参与计数/验证码键派生。
     *
     * @return void
     */
    public function test_invalid_ip_returns_empty_string(): void {
        $_SERVER['REMOTE_ADDR'] = 'not-an-ip';

        $this->assertSame( '', \admin_kit_get_client_ip() );
    }

    /**
     * 缺失 REMOTE_ADDR 时返回空串（CLI / Cron 场景）。
     *
     * @return void
     */
    public function test_missing_ip_returns_empty_string(): void {
        unset( $_SERVER['REMOTE_ADDR'] );

        $this->assertSame( '', \admin_kit_get_client_ip() );
    }

    /**
     * 合法 IPv4 原样返回。
     *
     * @return void
     */
    public function test_valid_ipv4_is_returned(): void {
        $this->assertSame( '203.0.113.10', \admin_kit_get_client_ip() );
    }

    /**
     * 合法 IPv6 原样返回。
     *
     * @return void
     */
    public function test_valid_ipv6_is_returned(): void {
        $_SERVER['REMOTE_ADDR'] = '2001:db8::1';

        $this->assertSame( '2001:db8::1', \admin_kit_get_client_ip() );
    }

    /**
     * 验证码键派生必须复用统一的客户端 IP 解析。
     *
     * @return void
     */
    public function test_captcha_user_key_uses_shared_client_ip(): void {
        $captcha = new Login_Captcha();
        $method  = new \ReflectionMethod( $captcha, 'get_captcha_user_key' );
        $method->setAccessible( true );

        $this->assertSame( \admin_kit_get_client_ip(), $method->invoke( $captcha ) );
    }

    /**
     * 模板路径拒绝目录穿越与绝对路径。
     *
     * @return void
     */
    public function test_template_path_rejects_traversal(): void {
        $this->assertSame( '', \admin_kit_get_template_path( '../../wp-config.php' ) );
        $this->assertSame( '', \admin_kit_get_template_path( 'foo/../../bar.php' ) );
        $this->assertSame( '', \admin_kit_get_template_path( '/etc/passwd' ) );
        $this->assertSame( '', \admin_kit_get_template_path( '' ) );
    }
}
