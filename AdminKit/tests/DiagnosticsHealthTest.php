<?php
/**
 * Diagnostics_Health 单元测试
 *
 * 覆盖：开关门控（默认关闭时零钩子）、通知开关、严重级别筛选语义。
 *
 * @package AdminKit
 * @version 1.9.19
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Core\Classes\Diagnostics_Health;

require_once __DIR__ . '/bootstrap.php';

/**
 * DiagnosticsHealthTest 类。
 */
class DiagnosticsHealthTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        $GLOBALS['admin_kit_test_actions'] = array();
        $GLOBALS['admin_kit_test_filters'] = array();
        admin_kit_flush_settings_cache();
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        $GLOBALS['admin_kit_test_actions'] = array();
        $GLOBALS['admin_kit_test_filters'] = array();
        admin_kit_flush_settings_cache();
    }

    /**
     * 执行 test_register_does_nothing_when_disabled。
     *
     * @return void
     */
    public function test_register_does_nothing_when_disabled(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'diagnostics' => array( 'enable_diagnostics' => 0 ),
        );
        admin_kit_flush_settings_cache();

        ( new Diagnostics_Health() )->register();

        $this->assertArrayNotHasKey( 'admin_init', $GLOBALS['admin_kit_test_actions'] );
        $this->assertArrayNotHasKey( 'admin_notices', $GLOBALS['admin_kit_test_actions'] );
    }

    /**
     * 执行 test_register_skips_notice_when_warnings_disabled。
     *
     * @return void
     */
    public function test_register_skips_notice_when_warnings_disabled(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'diagnostics' => array(
                'enable_diagnostics' => 1,
                'show_warnings'      => 0,
            ),
        );
        admin_kit_flush_settings_cache();

        ( new Diagnostics_Health() )->register();

        $this->assertArrayHasKey( 'admin_init', $GLOBALS['admin_kit_test_actions'] );
        $this->assertArrayNotHasKey( 'admin_notices', $GLOBALS['admin_kit_test_actions'] );
    }

    /**
     * 执行 test_severity_filter_uses_threshold_semantics。
     *
     * @return void
     */
    public function test_severity_filter_uses_threshold_semantics(): void {
        $issues = array(
            array(
        'id' => 'a',
        'severity' => 'critical',
        'message' => 'a',
        ),
            array(
        'id' => 'b',
        'severity' => 'high',
        'message' => 'b',
        ),
            array(
        'id' => 'c',
        'severity' => 'medium',
        'message' => 'c',
        ),
        );

        $health = new Diagnostics_Health();

        $this->assertCount( 3, $health->filter_by_severity( $issues, 'all' ) );
        $this->assertCount( 1, $health->filter_by_severity( $issues, 'critical' ) );
        $this->assertCount( 2, $health->filter_by_severity( $issues, 'high' ) );
        $this->assertCount( 3, $health->filter_by_severity( $issues, 'medium' ) );
        // 非法过滤值按 all 处理
        $this->assertCount( 3, $health->filter_by_severity( $issues, 'unknown' ) );
    }
}
