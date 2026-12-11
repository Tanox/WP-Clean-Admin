<?php
/**
 * Settings_Validation 默认值与声明一致性单元测试
 *
 * 覆盖：默认值完整性、深层合并与字段声明一致性。
 *
 * @package AdminKit
 * @version 1.10.2
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Settings\Settings_Field_Definitions;
use AdminKit\Modules\Admin\Settings\Settings_Validation;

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
        $GLOBALS['admin_kit_test_options'] = array();
        admin_kit_flush_settings_cache();
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        admin_kit_flush_settings_cache();
    }

    /**
     * 执行 test_defaults_cover_every_declared_field。
     *
     * @return void
     */
    public function test_defaults_cover_every_declared_field(): void {
        $defaults = admin_kit_default_settings();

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
        $merged = admin_kit_merge_settings(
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
        $allowed_tabs = array( 'general', 'cleanup', 'performance', 'access', 'security', 'login', 'diagnostics' );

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

    /**
     * 执行 test_field_tab_distribution_matches_settings_layout。
     *
     * @return void
     */
    public function test_field_tab_distribution_matches_settings_layout(): void {
        $groups     = Settings_Field_Definitions::groups();
        $counts     = array(
            'general'     => 0,
            'cleanup'     => 0,
            'performance' => 0,
            'access'      => 0,
            'security'    => 0,
            'login'       => 0,
            'diagnostics' => 0,
        );
        $tabs_by_id = array();

        foreach ( Settings_Field_Definitions::fields() as $group => $fields ) {
            foreach ( $fields as $field ) {
                $tab = isset( $field['tab'] ) ? $field['tab'] : $groups[ $group ]['tab'];
                ++$counts[ $tab ];
                $tabs_by_id[ $field['id'] ] = $tab;
            }
        }

        $this->assertSame(
            array(
                'general'     => 2,
                'cleanup'     => 4,
                'performance' => 5,
                'access'      => 7,
                'security'    => 4,
                'login'       => 7,
                'diagnostics' => 4,
            ),
            $counts
        );
        $this->assertSame( 33, array_sum( $counts ) );
        $this->assertSame( 'access', $tabs_by_id['restrict_admin_access'] );
        $this->assertSame( 'access', $tabs_by_id['restrict_login_attempts'] );
        $this->assertSame( 'access', $tabs_by_id['max_login_attempts'] );
        $this->assertSame( 'access', $tabs_by_id['lockout_duration'] );
        $this->assertSame( 'security', $tabs_by_id['two_factor_auth'] );
        $this->assertSame( 'login', $tabs_by_id['login_captcha'] );
        $this->assertSame( 'login', $tabs_by_id['login_logo_url'] );
    }
}
