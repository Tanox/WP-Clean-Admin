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
 * 菜单定制器单 option 源、默认 AJAX 注册与 legacy 迁移回归测试
 *
 * @package AdminKit
 * @version 1.9.19
 */

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Menu_Customizer;
use AdminKit\Modules\Admin\Classes\Menu_Customizer_Options;
use AdminKit\Modules\Admin\Classes\Menu_Customizer_Render;

/**
 * MenuCustomizerOptionsTest 类。
 */
class MenuCustomizerOptionsTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        $GLOBALS['admin_kit_test_actions'] = array();
        $GLOBALS['admin_kit_test_filters'] = array();

        // 重置请求内迁移标记，保证各用例独立
        $property = new ReflectionProperty( Menu_Customizer_Options::class, 'legacy_migrated' );
        $property->setAccessible( true );
        $property->setValue( null, false );
    }

    /**
     * 执行 test_single_option_key。
     *
     * @return void
     */
    public function test_single_option_key(): void {
        $this->assertSame( 'admin_kit_menu_customizer_settings', Menu_Customizer_Options::OPTION_KEY );
    }

    /**
     * 执行 test_save_and_get_use_only_own_key。
     *
     * @return void
     */
    public function test_save_and_get_use_only_own_key(): void {
        $options = new Menu_Customizer_Options();
        $options->save_settings(
            array(
                'enabled'    => true,
                'menu_items' => array( 'x' => array( 'hidden' => true ) ),
            )
        );

        $this->assertArrayHasKey( 'admin_kit_menu_customizer_settings', $GLOBALS['admin_kit_test_options'] );
        $this->assertArrayNotHasKey( 'admin_kit_settings', $GLOBALS['admin_kit_test_options'] );
        $settings = $options->get_settings();
        $this->assertTrue( $settings['menu_items']['x']['hidden'] );
    }

    /**
     * 执行 test_ajax_actions_registered_without_legacy_flag。
     *
     * @return void
     */
    public function test_ajax_actions_registered_without_legacy_flag(): void {
        $customizer = Menu_Customizer::getInstance();
        $customizer->init();

        foreach ( array( 'save', 'reset', 'export', 'import' ) as $action ) {
            $this->assertArrayHasKey(
                'wp_ajax_admin_kit_' . $action . '_menu_customizer',
                $GLOBALS['admin_kit_test_actions']
            );
        }
    }

    /**
     * 执行 test_legacy_menu_customizer_migrated。
     *
     * @return void
     */
    public function test_legacy_menu_customizer_migrated(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'menu_customizer' => 1,
            'menu_items'      => array( 'x' => array( 'hidden' => true ) ),
        );

        $settings = ( new Menu_Customizer_Options() )->get_settings();

        $this->assertTrue( $settings['menu_items']['x']['hidden'] );
        $this->assertArrayHasKey( 'admin_kit_menu_customizer_settings', $GLOBALS['admin_kit_test_options'] );
        $this->assertArrayHasKey( 'admin_kit_settings', $GLOBALS['admin_kit_test_options'] );
    }

    /**
     * 执行 test_save_is_successful_when_value_is_unchanged。
     *
     * @return void
     */
    public function test_save_is_successful_when_value_is_unchanged(): void {
        $options  = new Menu_Customizer_Options();
        $settings = array(
            'enabled'    => true,
            'menu_items' => array( 'x' => array( 'hidden' => true ) ),
        );

        $this->assertTrue( $options->save_settings( $settings ) );
        // WordPress update_option() 在值未变化时返回 false；插件应将其视为成功。
        $this->assertTrue( $options->save_settings( $settings ) );
    }

    /**
     * 执行 test_save_preserves_unspecified_keys。
     *
     * @return void
     */
    public function test_save_preserves_unspecified_keys(): void {
        $options = new Menu_Customizer_Options();
        $options->save_settings(
            array(
                'enabled'    => true,
                'menu_items' => array( 'x' => array( 'hidden' => true ) ),
            )
        );

        $options->save_settings( array( 'menu_order' => array( 'index.php' ) ) );

        $saved = $options->get_settings();
        $this->assertTrue( $saved['enabled'] );
        $this->assertTrue( $saved['menu_items']['x']['hidden'] );
        $this->assertSame( array( 'index.php' ), $saved['menu_order'] );
    }

    /**
     * 执行 test_export_import_go_through_options。
     *
     * @return void
     */
    public function test_export_import_go_through_options(): void {
        $render = new Menu_Customizer_Render( new Menu_Customizer_Options() );
        $result = $render->import_settings(
            array( 'admin_bar_items' => array( 'wp-logo' => array( 'hidden' => true ) ) )
        );

        $this->assertTrue( $result );
        $saved = $GLOBALS['admin_kit_test_options']['admin_kit_menu_customizer_settings'];
        $this->assertTrue( $saved['admin_bar_items']['wp-logo']['hidden'] );
        $exported = $render->export_settings();
        $this->assertTrue( $exported['admin_bar_items']['wp-logo']['hidden'] );
    }
}
