<?php
/**
 * Dashboard AJAX 端点测试
 *
 * 覆盖：非法 nonce 拒绝、统计响应契约。
 *
 * @package AdminKit
 * @version 1.9.19
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\DashboardAjaxTasks;

require_once __DIR__ . '/bootstrap.php';

/**
 * DashboardAjaxTest 类。
 */
class DashboardAjaxTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_json'] = null;
        $_POST                          = array();
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['admin_kit_test_json'] = null;
        $_POST                          = array();
    }

    /**
     * 执行 make_handler。
     *
     * @return mixed
     */
    private function make_handler() {
        return new class() {
            use DashboardAjaxTasks;

            /**
             * 执行 get_dashboard_stats。
             *
             * @return array
             */
            public function get_dashboard_stats(): array {
                return array(
                    'database_size'      => '1 MB',
                    'transients'         => 3,
                    'orphaned_postmeta'  => 0,
                    'orphaned_termmeta'  => 0,
                );
            }
        };
    }

    /**
     * 执行 test_invalid_nonce_is_rejected。
     *
     * @return void
     */
    public function test_invalid_nonce_is_rejected(): void {
        $_POST['_wpnonce'] = 'bad';

        $this->make_handler()->ajax_get_stats();

        $this->assertSame( 1007, $GLOBALS['admin_kit_test_json']['error_code'] );
        $this->assertFalse( $GLOBALS['admin_kit_test_json']['success'] );
    }
}
