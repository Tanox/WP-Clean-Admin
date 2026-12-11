<?php
/**
 * 权限过滤门控回归测试
 *
 * 覆盖本轮修复的 `permissions.restrict_features` 死设置键问题：
 * 该键此前只有读取方、没有字段声明与默认值，导致设置永远不可达。
 *
 * @package AdminKit
 * @version 1.10.6
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Permissions;
use AdminKit\Modules\Admin\Classes\Permissions_Restrict;
use AdminKit\Modules\Admin\Settings\Settings_Field_Definitions;

require_once __DIR__ . '/bootstrap.php';

/**
 * PermissionsFeatureFilterTest 类。
 */
class PermissionsFeatureFilterTest extends TestCase {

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
     * 执行 test_restrict_features_field_is_declared。
     *
     * `permissions.restrict_features` 此前只有读取方、没有字段声明与默认值，
     * 导致该设置永远不可达（死设置键）。
     *
     * @return void
     */
    public function test_restrict_features_field_is_declared(): void {
        $fields = Settings_Field_Definitions::group_fields( 'permissions' );
        $ids    = array_column( $fields, 'id' );

        $this->assertContains( 'restrict_features', $ids );
    }

    /**
     * 执行 test_restrict_features_defaults_are_registered。
     *
     * @return void
     */
    public function test_restrict_features_defaults_are_registered(): void {
        $defaults = admin_kit_default_settings();

        $this->assertArrayHasKey( 'restrict_features', $defaults['permissions'] );
        $this->assertSame( 0, $defaults['permissions']['restrict_features'] );
    }

    /**
     * 执行 test_restrict_features_registers_no_filter_when_disabled。
     *
     * @return void
     */
    public function test_restrict_features_registers_no_filter_when_disabled(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'permissions' => array( 'restrict_features' => 0 ),
        );
        admin_kit_flush_settings_cache();

        Permissions::getInstance()->init();

        $this->assertArrayNotHasKey( 'user_has_cap', $GLOBALS['admin_kit_test_filters'] );
    }

    /**
     * 执行 test_restrict_features_registers_filter_when_enabled。
     *
     * @return void
     */
    public function test_restrict_features_registers_filter_when_enabled(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'permissions' => array( 'restrict_features' => 1 ),
        );
        admin_kit_flush_settings_cache();

        Permissions::getInstance()->init();

        $this->assertArrayHasKey( 'user_has_cap', $GLOBALS['admin_kit_test_filters'] );
    }

    /**
     * 执行 test_filter_user_capabilities_removes_privileged_caps_for_non_admin。
     *
     * @return void
     */
    public function test_filter_user_capabilities_removes_privileged_caps_for_non_admin(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'permissions' => array( 'restrict_features' => 1 ),
        );
        admin_kit_flush_settings_cache();

        $permissions = Permissions::getInstance();

        $non_admin = $permissions->filter_user_capabilities(
            array(
                'read'               => true,
                'edit_posts'         => true,
                'manage_options'     => false,
                'install_plugins'    => true,
                'update_themes'      => true,
                'edit_theme_options' => true,
            )
        );

        $this->assertTrue( $non_admin['read'] );
        $this->assertTrue( $non_admin['edit_posts'] );
        $this->assertArrayNotHasKey( 'install_plugins', $non_admin );
        $this->assertArrayNotHasKey( 'update_themes', $non_admin );
        $this->assertArrayNotHasKey( 'edit_theme_options', $non_admin );

        // 管理员（具备 manage_options）不受影响
        $admin = $permissions->filter_user_capabilities(
            array(
                'read'            => true,
                'manage_options'  => true,
                'install_plugins' => true,
                'update_themes'   => true,
            )
        );

        $this->assertTrue( $admin['install_plugins'] );
        $this->assertTrue( $admin['update_themes'] );
    }

    /**
     * 执行 test_restricted_pages_are_normalized。
     *
     * @dataProvider restricted_pages_provider
     * @param mixed $raw 参数说明.
     * @param array $expected 参数说明.
     * @return void
     */
    public function test_restricted_pages_are_normalized( $raw, array $expected ): void {
        $restrict = new Permissions_Restrict();
        $method   = new \ReflectionMethod( $restrict, 'get_restricted_pages' );
        $method->setAccessible( true );

        $actual = $method->invoke( $restrict, array( 'permissions' => array( 'restricted_pages' => $raw ) ) );

        $this->assertSame( $expected, $actual );
    }

    /**
     * 执行 restricted_pages_provider。
     *
     * @return array
     */
    public function restricted_pages_provider(): array {
        return array(
            'newline separated' => array( "tools.php\noptions-general.php", array( 'tools.php', 'options-general.php' ) ),
            'comma separated'   => array( 'tools.php, options-general.php', array( 'tools.php', 'options-general.php' ) ),
            'array input'       => array( array( 'tools.php', 'options-general.php' ), array( 'tools.php', 'options-general.php' ) ),
            'duplicates removed' => array( "tools.php\ntools.php", array( 'tools.php' ) ),
            'blank and invalid' => array( "\n  \nindex.php-extra!\n", array( 'index.php-extra' ) ),
            'missing key'       => array( null, array() ),
        );
    }
}
