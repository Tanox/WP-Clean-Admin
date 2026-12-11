<?php
/**
 * Settings_Validation 单元测试
 *
 * 覆盖：保留未纳管键、按声明校验/裁剪、复选框缺省为 0、非法下拉回退。
 *
 * @package AdminKit
 * @version 1.9.19
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Settings\Settings_Field_Definitions;
use AdminKit\Modules\Admin\Settings\Settings_Validation;

require_once __DIR__ . '/bootstrap.php';

/**
 * SettingsValidationTest 类。
 */
class SettingsValidationTest extends TestCase {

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
     * 执行 test_preserves_unmanaged_groups_and_rewrites_declared_fields。
     *
     * @return void
     */
    public function test_preserves_unmanaged_groups_and_rewrites_declared_fields(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'menu'     => array(
                'menu_items' => array( 'dashboard' => array( 'hidden' => true ) ),
            ),
            'security' => array( 'two_factor_auth' => 1 ),
        );
        admin_kit_flush_settings_cache();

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

    /**
     * 执行 test_checkbox_array_input_is_treated_as_unchecked。
     *
     * @return void
     */
    public function test_checkbox_array_input_is_treated_as_unchecked(): void {
        $validated = Settings_Validation::getInstance()->validate(
            array(
                'general' => array( 'clean_admin_bar' => array( 'malformed' ) ),
            )
        );

        $this->assertSame( 0, $validated['general']['clean_admin_bar'] );
    }

    /**
     * 执行 test_invalid_select_falls_back_to_first_option。
     *
     * @return void
     */
    public function test_invalid_select_falls_back_to_first_option(): void {
        $validated = Settings_Validation::getInstance()->validate(
            array(
                'general' => array( 'log_level' => 'not-a-level' ),
            )
        );

        $this->assertSame( 'debug', $validated['general']['log_level'] );
    }

    /**
     * 执行 test_non_array_input_returns_existing_settings。
     *
     * @return void
     */
    public function test_non_array_input_returns_existing_settings(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'general' => array( 'log_level' => 'warning' ),
        );
        admin_kit_flush_settings_cache();

        $validated = Settings_Validation::getInstance()->validate( null );

        $this->assertSame( 'warning', $validated['general']['log_level'] );
    }

    /**
     * 执行 test_numeric_fields_are_clamped_to_max。
     *
     * @return void
     */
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

    /**
     * 数值字段低于下限与非数值输入必须回退到声明的 min / 默认值。
     *
     * @return void
     */
    public function test_numeric_fields_are_clamped_to_min_and_default(): void {
        $validated = Settings_Validation::getInstance()->validate(
            array(
                'login'       => array(
                    'max_login_attempts' => '-5',
                    'lockout_duration'   => 'abc',
                ),
                'performance' => array(
                    'cache_expiration' => '0',
                ),
            )
        );

        $this->assertSame( 1, $validated['login']['max_login_attempts'] );
        $this->assertSame( 300, $validated['login']['lockout_duration'] );
        $this->assertSame( 60, $validated['performance']['cache_expiration'] );
    }

    /**
     * 执行 test_diagnostics_fields_validate_and_fall_back。
     *
     * @return void
     */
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
}
