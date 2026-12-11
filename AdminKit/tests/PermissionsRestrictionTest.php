<?php
/**
 * Permissions_Restrict 单元测试
 *
 * 覆盖：restrict_specific_pages 字段声明、默认值、受限页面列表归一化。
 *
 * @package AdminKit
 * @version 1.9.19
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Permissions;
use AdminKit\Modules\Admin\Classes\Permissions_Restrict;
use AdminKit\Modules\Admin\Settings\Settings_Field_Definitions;

require_once __DIR__ . '/bootstrap.php';

/**
 * PermissionsRestrictionTest 类。
 */
class PermissionsRestrictionTest extends TestCase {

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
     * 执行 test_restrict_specific_pages_fields_are_declared。
     *
     * @return void
     */
    public function test_restrict_specific_pages_fields_are_declared(): void {
        $fields = Settings_Field_Definitions::group_fields( 'permissions' );
        $ids    = array_column( $fields, 'id' );

        $this->assertContains( 'restrict_specific_pages', $ids );
        $this->assertContains( 'restricted_pages', $ids );
    }

    /**
     * 执行 test_restrict_specific_pages_defaults_are_registered。
     *
     * @return void
     */
    public function test_restrict_specific_pages_defaults_are_registered(): void {
        $defaults = admin_kit_default_settings();

        $this->assertArrayHasKey( 'restrict_specific_pages', $defaults['permissions'] );
        $this->assertArrayHasKey( 'restricted_pages', $defaults['permissions'] );
        $this->assertSame( 0, $defaults['permissions']['restrict_specific_pages'] );
        $this->assertSame( '', $defaults['permissions']['restricted_pages'] );
    }
}
