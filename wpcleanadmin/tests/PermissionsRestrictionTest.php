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
use WPCleanAdmin\Modules\Admin\Classes\Permissions_Restrict;
use WPCleanAdmin\Modules\Admin\Settings\Settings_Field_Definitions;

require_once __DIR__ . '/bootstrap.php';

/**
 * PermissionsRestrictionTest 类。
 */
class PermissionsRestrictionTest extends TestCase {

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
     * 说明。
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
