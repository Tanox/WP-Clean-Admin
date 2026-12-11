<?php
/**
 * 仪表盘小部件开关与访客 IP 解析单元测试
 *
 * 覆盖：小部件默认显示 / 可在「常规」关闭；锁定计数使用的 IP 只接受合法地址，
 * 非法 REMOTE_ADDR 不参与计数。
 *
 * @package AdminKit
 * @version 2.0.1
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use AdminKit\Modules\Admin\Classes\Login_Attempts;

require_once __DIR__ . '/bootstrap.php';

/**
 * DashboardWidgetAndClientIpTest 类。
 */
class DashboardWidgetAndClientIpTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        unset( $GLOBALS['admin_kit_settings_cache'] );
        unset( $_SERVER['REMOTE_ADDR'] );
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        unset( $GLOBALS['admin_kit_settings_cache'] );
        unset( $_SERVER['REMOTE_ADDR'] );
    }

    /**
     * 无设置项时默认注册小部件（兼容 2.0.0 升级站点）
     *
     * @return void
     */
    public function test_dashboard_widget_defaults_to_enabled(): void {
        $this->assertTrue( admin_kit_is_dashboard_widget_enabled() );
    }

    /**
     * 「常规」取消勾选后不再注册小部件
     *
     * @return void
     */
    public function test_dashboard_widget_can_be_disabled(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'general' => array( 'dashboard_widget' => 0 ),
        );

        $this->assertFalse( admin_kit_is_dashboard_widget_enabled() );
    }

    /**
     * 显式开启时保持注册
     *
     * @return void
     */
    public function test_dashboard_widget_enabled_flag_is_honoured(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'general' => array( 'dashboard_widget' => 1 ),
        );

        $this->assertTrue( admin_kit_is_dashboard_widget_enabled() );
    }

    /**
     * 缺少 REMOTE_ADDR 时不解析 IP（CLI / Cron）
     *
     * @return void
     */
    public function test_client_ip_is_empty_without_remote_addr(): void {
        $this->assertSame( '', $this->resolve_client_ip() );
    }

    /**
     * 合法地址原样返回
     *
     * @return void
     */
    public function test_client_ip_returns_valid_remote_addr(): void {
        $_SERVER['REMOTE_ADDR'] = '203.0.113.9';

        $this->assertSame( '203.0.113.9', $this->resolve_client_ip() );
    }

    /**
     * 非法地址不参与计数，避免污染 transient 键
     *
     * @return void
     */
    public function test_client_ip_rejects_invalid_remote_addr(): void {
        $_SERVER['REMOTE_ADDR'] = 'not-an-ip<script>';

        $this->assertSame( '', $this->resolve_client_ip() );
    }

    /**
     * 通过反射读取私有的 get_client_ip()
     *
     * @return string
     */
    private function resolve_client_ip(): string {
        $method = new ReflectionMethod( Login_Attempts::class, 'get_client_ip' );
        $method->setAccessible( true );

        return (string) $method->invoke( new Login_Attempts() );
    }
}
