<?php
/**
 * Settings_Validation 默认值与声明一致性单元测试
 *
 * 覆盖：默认值完整性、深层合并与字段声明一致性。
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 */

namespace WPCleanAdmin\Tests;

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Admin\Settings\Settings_Field_Definitions;
use WPCleanAdmin\Modules\Admin\Settings\Settings_Validation;

require_once __DIR__ . '/bootstrap.php';

/**
 * SettingsValidationDefaultsTest 类。
 */
class SettingsValidationDefaultsTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['wpca_test_options'] = array();
        wpca_flush_settings_cache();
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['wpca_test_options'] = array();
        wpca_flush_settings_cache();
    }

    /**
     * 执行 test_defaults_cover_every_declared_field。
     *
     * @return void
     */
    public function test_defaults_cover_every_declared_field(): void {
        $defaults = wpca_default_settings();

        foreach ( Settings_Field_Definitions::fields() as $group => $fields ) {
            $this->assertArrayHasKey( $group, $defaults, 'Default settings missing group: ' . $group );
            foreach ( $fields as $field ) {
                $this->assertArrayHasKey(
                    $field['id'],
                    $defaults[ $group ],
                    'Default settings missing field: ' . $group . '.' . $field['id']
                );
            }
        }
    }

    /**
     * 执行 test_deep_merge_keeps_defaults_for_missing_nested_keys。
     *
     * @return void
     */
    public function test_deep_merge_keeps_defaults_for_missing_nested_keys(): void {
        $merged = wpca_merge_settings(
            array(
            'general' => array(
            'a' => 1,
            'b' => 2,
            ),
            ),
            array( 'general' => array( 'b' => 9 ) )
        );

        $this->assertSame( 1, $merged['general']['a'] );
        $this->assertSame( 9, $merged['general']['b'] );
    }

    /**
     * 执行 test_field_declarations_are_consistent。
     *
     * @return void
     */
    public function test_field_declarations_are_consistent(): void {
        $groups       = Settings_Field_Definitions::groups();
        $allowed_tabs = array( 'general', 'cleanup', 'performance', 'security', 'diagnostics' );

        foreach ( Settings_Field_Definitions::fields() as $group => $fields ) {
            $this->assertArrayHasKey( $group, $groups, 'Declared group missing from groups(): ' . $group );

            $seen = array();
            foreach ( $fields as $field ) {
                $this->assertArrayHasKey( 'id', $field );
                $this->assertArrayHasKey( 'title', $field );
                $this->assertArrayHasKey( 'type', $field );
                $this->assertArrayNotHasKey( $field['id'], $seen, 'Duplicate field id: ' . $field['id'] );
                $seen[ $field['id'] ] = true;

                $tab = isset( $field['tab'] ) ? $field['tab'] : $groups[ $group ]['tab'];
                $this->assertContains( $tab, $allowed_tabs, 'Unknown tab for field ' . $field['id'] );
            }
        }
    }
}
