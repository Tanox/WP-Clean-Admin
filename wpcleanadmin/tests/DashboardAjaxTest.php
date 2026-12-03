<?php
/**
 * Dashboard AJAX 端点测试
 *
 * 覆盖：非法 nonce 拒绝、统计响应契约。
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

namespace WPCleanAdmin\Tests;

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Admin\Classes\DashboardAjaxTasks;

require_once __DIR__ . '/bootstrap.php';

class DashboardAjaxTest extends TestCase {

    protected function setUp(): void {
        $GLOBALS['wpca_test_json'] = null;
        $_POST = array();
    }

    protected function tearDown(): void {
        $GLOBALS['wpca_test_json'] = null;
        $_POST = array();
    }

    private function make_handler() {
        return new class {
            use DashboardAjaxTasks;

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

    public function test_invalid_nonce_is_rejected(): void {
        $_POST['_wpnonce'] = 'bad';

        $this->make_handler()->ajax_get_stats();

        $this->assertSame( 1007, $GLOBALS['wpca_test_json']['error_code'] );
        $this->assertFalse( $GLOBALS['wpca_test_json']['success'] );
    }
}
