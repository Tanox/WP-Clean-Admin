<?php
/**
 * AdminKit 资源优化与仪表盘清理回归测试。
 *
 * 覆盖两处此前失效的行为：
 * - `resources.disable_heartbeat` 在 WP 6.3+ 仅 remove_action 已无效，须注销脚本句柄；
 * - 「清理仪表盘」清单缺少 WP 5.3+ 新增的快速草稿 / 站点健康 / PHP 提示挂件。
 *
 * @package AdminKit
 * @version 1.11.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.11.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Menu_Manager;
use AdminKit\Modules\Utilities\Classes\Resources;

/**
 * ResourcesOptimizationTest 类。
 */
class ResourcesOptimizationTest extends TestCase {

    /**
     * 每个用例重置桩状态与设置缓存。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']              = array();
        $GLOBALS['admin_kit_test_actions']              = array();
        $GLOBALS['admin_kit_test_filters']              = array();
        $GLOBALS['admin_kit_test_deregistered_scripts'] = array();
        $GLOBALS['admin_kit_test_dequeued_scripts']     = array();
        $GLOBALS['admin_kit_test_removed_meta_boxes']   = array();

        admin_kit_flush_settings_cache();
    }

    /**
     * 开启「禁用心跳」后必须注销 heartbeat 脚本句柄。
     *
     * @return void
     */
    public function test_heartbeat_script_deregistered_when_enabled(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'resources' => array( 'disable_heartbeat' => 1 ),
        );
        admin_kit_flush_settings_cache();

        Resources::getInstance()->optimize_admin_resources();

        $this->assertContains( 'heartbeat', $GLOBALS['admin_kit_test_deregistered_scripts'] );
    }

    /**
     * 关闭「禁用心跳」时不得注销 heartbeat。
     *
     * @return void
     */
    public function test_heartbeat_script_kept_when_disabled(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'resources' => array( 'disable_heartbeat' => 0 ),
        );
        admin_kit_flush_settings_cache();

        Resources::getInstance()->optimize_admin_resources();

        $this->assertNotContains( 'heartbeat', $GLOBALS['admin_kit_test_deregistered_scripts'] );
    }

    /**
     * 前台优化路径同样注销 heartbeat（部分主题/插件会在前台依赖它）。
     *
     * @return void
     */
    public function test_heartbeat_script_deregistered_on_frontend(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'resources' => array( 'disable_heartbeat' => 1 ),
        );
        admin_kit_flush_settings_cache();

        Resources::getInstance()->optimize_frontend_resources();

        $this->assertContains( 'heartbeat', $GLOBALS['admin_kit_test_deregistered_scripts'] );
    }

    /**
     * 清理仪表盘必须覆盖 WP 5.3+ 新增的默认挂件。
     *
     * @return void
     */
    public function test_dashboard_cleanup_removes_modern_widgets(): void {
        Menu_Manager::getInstance()->remove_dashboard_widgets();

        $removed = array_column( $GLOBALS['admin_kit_test_removed_meta_boxes'], 0 );

        $this->assertContains( 'dashboard_quick_press', $removed );
        $this->assertContains( 'dashboard_site_health', $removed );
        $this->assertContains( 'dashboard_php_nag', $removed );
    }

    /**
     * 传统默认挂件仍在清理范围内（防止回归时只保留新挂件）。
     *
     * @return void
     */
    public function test_dashboard_cleanup_keeps_legacy_widgets(): void {
        Menu_Manager::getInstance()->remove_dashboard_widgets();

        $removed = array_column( $GLOBALS['admin_kit_test_removed_meta_boxes'], 0 );

        $this->assertContains( 'dashboard_activity', $removed );
        $this->assertContains( 'dashboard_right_now', $removed );
    }
}
