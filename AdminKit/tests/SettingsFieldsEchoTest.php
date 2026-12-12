<?php
/**
 * AdminKit 文件说明。
 *
 * @package AdminKit
 * @version 1.10.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.17
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 设置字段回显回归测试（OPT-003）
 *
 * @package AdminKit
 * @version 1.9.19
 */

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Settings\Settings_Fields;

/**
 * SettingsFieldsEchoTest 类。
 */
class SettingsFieldsEchoTest extends TestCase {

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
     * 执行 test_echo_prefers_nested_admin_kit_settings_value。
     *
     * @return void
     */
    public function test_echo_prefers_nested_admin_kit_settings_value(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'general' => array( 'clean_admin_bar' => 0 ),
        );
        $GLOBALS['admin_kit_test_options']['clean_admin_bar']    = 1;

        $html = $this->render(
            array(
                'id'          => 'clean_admin_bar',
                'type'        => 'checkbox',
                'description' => '',
                'group'       => 'general',
            )
        );

        $this->assertStringContainsString( 'name="admin_kit_settings[general][clean_admin_bar]"', $html );
        $this->assertStringNotContainsString( 'checked="checked"', $html );
    }

    /**
     * 默认设置优先于同名的独立 option，避免误读其它插件/历史遗留值。
     *
     * @return void
     */
    public function test_defaults_take_precedence_over_standalone_option(): void {
        $GLOBALS['admin_kit_test_options']['clean_dashboard'] = 1;

        $html = $this->render(
            array(
                'id'          => 'clean_dashboard',
                'type'        => 'checkbox',
                'description' => '',
                'group'       => 'general',
            )
        );

        // 3.0.1 起行为型功能默认关闭，独立 option 不再作为回退来源。
        $this->assertStringNotContainsString( 'checked="checked"', $html );
    }

    /**
     * 执行 render。
     *
     * @param array $args 参数说明.
     * @return string
     */
    private function render( array $args ): string {
        ob_start();
        ( new Settings_Fields() )->render_field( $args );
        return (string) ob_get_clean();
    }
}
