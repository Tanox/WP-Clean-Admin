<?php
/**
 * Settings_Validation 单元测试
 *
 * 覆盖：保留未纳管键、按声明校验/裁剪、复选框缺省为 0、非法下拉回退。
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

namespace WPCleanAdmin\Tests;

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Admin\Settings\Settings_Field_Definitions;
use WPCleanAdmin\Modules\Admin\Settings\Settings_Validation;

require_once __DIR__ . '/bootstrap.php';

class SettingsValidationTest extends TestCase {

    protected function setUp(): void {
        $GLOBALS['wpca_test_options'] = array();
        wpca_flush_settings_cache();
    }

    protected function tearDown(): void {
        $GLOBALS['wpca_test_options'] = array();
        wpca_flush_settings_cache();
    }

    public function test_preserves_unmanaged_groups_and_rewrites_declared_fields(): void {
        $GLOBALS['wpca_test_options']['wpca_settings'] = array(
            'menu'     => array(
                'menu_items' => array( 'dashboard' => array( 'hidden' => true ) ),
            ),
            'security' => array( 'two_factor_auth' => 1 ),
        );
        wpca_flush_settings_cache();

        $validated = Settings_Validation::getInstance()->validate(
            array(
                'general'     => array(
                    'log_level'       => 'debug',
                    'clean_admin_bar' => '1',
                    'clean_dashboard' => '1',
                    'remove_wp_logo'  => '1',
                ),
                'performance' => array(
                    'cache_enabled'    => '1',
                    'cache_expiration' => '30',
                ),
            )
        );

        // 未在声明中的既有键原样保留，避免保存设置时被清空
        $this->assertSame( true, $validated['menu']['menu_items']['dashboard']['hidden'] );

        $this->assertSame( 'debug', $validated['general']['log_level'] );
        $this->assertSame( 1, $validated['general']['clean_admin_bar'] );
        // 未提交的复选框按关闭处理
        $this->assertSame( 0, $validated['security']['two_factor_auth'] );
        $this->assertSame( 0, $validated['login']['login_captcha'] );
        // 数值字段按 min 裁剪
        $this->assertSame( 60, $validated['performance']['cache_expiration'] );
    }

    public function test_checkbox_array_input_is_treated_as_unchecked(): void {
        $validated = Settings_Validation::getInstance()->validate(
            array(
                'general' => array( 'clean_admin_bar' => array( 'malformed' ) ),
            )
        );

        $this->assertSame( 0, $validated['general']['clean_admin_bar'] );
    }

    public function test_invalid_select_falls_back_to_first_option(): void {
        $validated = Settings_Validation::getInstance()->validate(
            array(
                'general' => array( 'log_level' => 'not-a-level' ),
            )
        );

        $this->assertSame( 'debug', $validated['general']['log_level'] );
    }

    public function test_non_array_input_returns_existing_settings(): void {
        $GLOBALS['wpca_test_options']['wpca_settings'] = array(
            'general' => array( 'log_level' => 'warning' ),
        );
        wpca_flush_settings_cache();

        $validated = Settings_Validation::getInstance()->validate( null );

        $this->assertSame( 'warning', $validated['general']['log_level'] );
    }

    public function test_numeric_fields_are_clamped_to_max(): void {
        $validated = Settings_Validation::getInstance()->validate(
            array(
                'login' => array(
                    'max_login_attempts' => '999',
                    'lockout_duration'   => '10',
                ),
            )
        );

        $this->assertSame( 20, $validated['login']['max_login_attempts'] );
        $this->assertSame( 60, $validated['login']['lockout_duration'] );
    }

    public function test_diagnostics_fields_validate_and_fall_back(): void {
        $validated = Settings_Validation::getInstance()->validate(
            array(
                'diagnostics' => array(
                    'enable_diagnostics' => '1',
                    'severity_filter'    => 'not-a-level',
                ),
            )
        );

        $this->assertSame( 1, $validated['diagnostics']['enable_diagnostics'] );
        $this->assertSame( 0, $validated['diagnostics']['auto_run_diagnostics'] );
        // 非法下拉回退到声明中的首个选项
        $this->assertSame( 'all', $validated['diagnostics']['severity_filter'] );
    }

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

    public function test_deep_merge_keeps_defaults_for_missing_nested_keys(): void {
        $merged = wpca_merge_settings(
            array( 'general' => array( 'a' => 1, 'b' => 2 ) ),
            array( 'general' => array( 'b' => 9 ) )
        );

        $this->assertSame( 1, $merged['general']['a'] );
        $this->assertSame( 9, $merged['general']['b'] );
    }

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
