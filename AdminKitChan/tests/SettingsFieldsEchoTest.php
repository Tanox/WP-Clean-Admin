<?php
/**
 * WPCleanAdmin 文件说明。
 *
 * @package WPCleanAdmin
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
 * @package WPCleanAdmin
 * @version 1.9.19
 */

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Admin\Settings\Settings_Fields;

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
        $GLOBALS['wpak_test_options'] = array();
        wpak_flush_settings_cache();
    }

    /**
     * 执行 test_echo_prefers_nested_wpak_settings_value。
     *
     * @return void
     */
    public function test_echo_prefers_nested_wpak_settings_value(): void {
        $GLOBALS['wpak_test_options']['wpak_settings']   = array(
            'general' => array( 'clean_admin_bar' => 0 ),
        );
        $GLOBALS['wpak_test_options']['clean_admin_bar'] = 1;

        $html = $this->render(
            array(
                'id'          => 'clean_admin_bar',
                'type'        => 'checkbox',
                'description' => '',
                'group'       => 'general',
            )
        );

        $this->assertStringContainsString( 'name="wpak_settings[general][clean_admin_bar]"', $html );
        $this->assertStringNotContainsString( 'checked="checked"', $html );
    }

    /**
     * 执行 test_echo_falls_back_to_standalone_option。
     *
     * @return void
     */
    public function test_echo_falls_back_to_standalone_option(): void {
        $GLOBALS['wpak_test_options']['clean_dashboard'] = 1;

        $html = $this->render(
            array(
                'id'          => 'clean_dashboard',
                'type'        => 'checkbox',
                'description' => '',
                'group'       => 'general',
            )
        );

        $this->assertStringContainsString( 'checked="checked"', $html );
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
