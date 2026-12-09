<?php
/**
 * Permissions_Restrict 单元测试
 *
 * 覆盖：restrict_specific_pages 字段声明、默认值、受限页面列表归一化。
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

namespace WPCleanAdmin\Tests;

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Admin\Classes\Permissions;
use WPCleanAdmin\Modules\Admin\Classes\Permissions_Restrict;
use WPCleanAdmin\Modules\Admin\Settings\Settings_Field_Definitions;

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
        $GLOBALS['wpca_test_options'] = array();
        $GLOBALS['wpca_test_actions']  = array();
        $GLOBALS['wpca_test_filters']  = array();
        wpca_flush_settings_cache();
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['wpca_test_options'] = array();
        $GLOBALS['wpca_test_actions']  = array();
        $GLOBALS['wpca_test_filters']  = array();
        wpca_flush_settings_cache();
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
        $defaults = wpca_default_settings();

        $this->assertArrayHasKey( 'restrict_specific_pages', $defaults['permissions'] );
        $this->assertArrayHasKey( 'restricted_pages', $defaults['permissions'] );
        $this->assertSame( 0, $defaults['permissions']['restrict_specific_pages'] );
        $this->assertSame( '', $defaults['permissions']['restricted_pages'] );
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
        $defaults = wpca_default_settings();

        $this->assertArrayHasKey( 'restrict_features', $defaults['permissions'] );
        $this->assertSame( 0, $defaults['permissions']['restrict_features'] );
    }

    /**
     * 执行 test_restrict_features_registers_no_filter_when_disabled。
     *
     * @return void
     */
    public function test_restrict_features_registers_no_filter_when_disabled(): void {
        $GLOBALS['wpca_test_options']['wpca_settings'] = array(
            'permissions' => array( 'restrict_features' => 0 ),
        );
        wpca_flush_settings_cache();

        Permissions::getInstance()->init();

        $this->assertArrayNotHasKey( 'user_has_cap', $GLOBALS['wpca_test_filters'] );
    }

    /**
     * 执行 test_restrict_features_registers_filter_when_enabled。
     *
     * @return void
     */
    public function test_restrict_features_registers_filter_when_enabled(): void {
        $GLOBALS['wpca_test_options']['wpca_settings'] = array(
            'permissions' => array( 'restrict_features' => 1 ),
        );
        wpca_flush_settings_cache();

        Permissions::getInstance()->init();

        $this->assertArrayHasKey( 'user_has_cap', $GLOBALS['wpca_test_filters'] );
    }

    /**
     * 执行 test_filter_user_capabilities_removes_privileged_caps_for_non_admin。
     *
     * @return void
     */
    public function test_filter_user_capabilities_removes_privileged_caps_for_non_admin(): void {
        $GLOBALS['wpca_test_options']['wpca_settings'] = array(
            'permissions' => array( 'restrict_features' => 1 ),
        );
        wpca_flush_settings_cache();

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
