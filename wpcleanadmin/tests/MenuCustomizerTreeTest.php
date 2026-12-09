<?php
/**
 * 菜单定制树逻辑测试
 *
 * 覆盖隐藏/受保护菜单、排序分隔符与分组保留。
 *
 * @package WPCleanAdmin
 * @version 1.10.0
 */

namespace WPCleanAdmin\Tests;

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Admin\Classes\Menu_Customizer_Options;
use WPCleanAdmin\Modules\Admin\Classes\Menu_Customizer_Tree;

require_once __DIR__ . '/bootstrap.php';

/**
 * MenuCustomizerTreeTest 类。
 */
class MenuCustomizerTreeTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['wpca_test_options'] = array();
        $GLOBALS['menu']              = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
        $GLOBALS['submenu']           = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        unset( $GLOBALS['menu'], $GLOBALS['submenu'] );
        $GLOBALS['wpca_test_options'] = array();
    }

    /**
     * 执行 test_hidden_items_are_removed_but_protected_items_remain。
     *
     * @return void
     */
    public function test_hidden_items_are_removed_but_protected_items_remain(): void {
        $options = new Menu_Customizer_Options();
        $options->save_settings(
            array(
                'menu_items' => array(
                    'index.php'            => array( 'hidden' => true ),
                    'options-general.php'  => array( 'hidden' => true ),
                    'edit.php'             => array( 'hidden' => true ),
                ),
                'submenu_items' => array(
                    'options-general.php' => array(
                        'admin-clean-kit'    => array( 'hidden' => true ),
                        'options-writing.php' => array( 'hidden' => true ),
                    ),
                ),
            )
        );

        $GLOBALS['menu']    = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            array( 'Dashboard', 'read', 'index.php', '', 'menu-top', 2 ),
            array( 'Settings', 'manage_options', 'options-general.php', '', 'menu-top', 80 ),
            array( 'Posts', 'edit_posts', 'edit.php', '', 'menu-top', 5 ),
        );
        $GLOBALS['submenu'] = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            'options-general.php' => array(
                array( 'Settings', 'manage_options', 'options-general.php' ),
                array( 'Clean Admin', 'manage_options', 'admin-clean-kit' ),
                array( 'Writing', 'manage_options', 'options-writing.php' ),
            ),
        );

        ( new Menu_Customizer_Tree( $options ) )->customize_admin_menu();

        $this->assertSame(
            array( 'options-general.php' ),
            array_values( array_column( $GLOBALS['menu'], 2 ) )
        );
        $this->assertSame(
            array( 'options-general.php', 'admin-clean-kit' ),
            array_values( array_column( $GLOBALS['submenu']['options-general.php'], 2 ) )
        );
    }

    /**
     * 执行 test_menu_order_keeps_separator_with_previous_item。
     *
     * @return void
     */
    public function test_menu_order_keeps_separator_with_previous_item(): void {
        $menu = array(
            array( 'Dashboard', 'read', 'index.php', '', 'menu-top', 2 ),
            array( '', 'read', 'separator1', '', 'separator', 3 ),
            array( 'Settings', 'manage_options', 'options-general.php', '', 'menu-top', 80 ),
            array( 'Posts', 'edit_posts', 'edit.php', '', 'menu-top', 5 ),
        );

        $tree = new Menu_Customizer_Tree( new Menu_Customizer_Options() );
        $tree->apply_menu_order( $menu, array( 'edit.php', 'options-general.php', 'index.php' ) );

        $this->assertSame(
            array( 'edit.php', 'options-general.php', 'index.php', 'separator1' ),
            array_column( $menu, 2 )
        );
        // 排序不能覆盖 WordPress 菜单项索引 5 的 hookname。
        $this->assertSame( 5, $menu[0][5] );
        $this->assertArrayNotHasKey( '_wpca_order', $menu[0] );
    }

    /**
     * 执行 test_separator_after_unknown_item_stays_at_end。
     *
     * @return void
     */
    public function test_separator_after_unknown_item_stays_at_end(): void {
        $menu = array(
            array( 'Dashboard', 'read', 'index.php', '', 'menu-top', 2 ),
            array( 'New Plugin', 'read', 'new-plugin.php', '', 'menu-top', 50 ),
            array( '', 'read', 'separator-new', '', 'separator', 51 ),
            array( 'Settings', 'manage_options', 'options-general.php', '', 'menu-top', 80 ),
        );

        $tree = new Menu_Customizer_Tree( new Menu_Customizer_Options() );
        $tree->apply_menu_order( $menu, array( 'index.php', 'options-general.php' ) );

        $this->assertSame(
            array( 'index.php', 'options-general.php', 'new-plugin.php', 'separator-new' ),
            array_column( $menu, 2 )
        );
    }

    /**
     * 执行 test_reset_without_existing_option_is_successful。
     *
     * @return void
     */
    public function test_reset_without_existing_option_is_successful(): void {
        $options = new Menu_Customizer_Options();

        $this->assertTrue( $options->reset_settings() );
    }

    /**
     * 执行 test_menu_groups_keep_grouped_items。
     *
     * @return void
     */
    public function test_menu_groups_keep_grouped_items(): void {
        $menu = array(
            array( 'Dashboard', 'read', 'index.php', '', 'menu-top', 2 ),
            array( 'Posts', 'edit_posts', 'edit.php', '', 'menu-top', 5 ),
            array( 'Settings', 'manage_options', 'options-general.php', '', 'menu-top', 80 ),
        );

        $tree = new Menu_Customizer_Tree( new Menu_Customizer_Options() );
        $tree->apply_menu_groups(
            $menu,
            array(
                'main' => array(
                    'enabled'    => true,
                    'menu_items' => array( 'edit.php' ),
                ),
            )
        );

        $this->assertCount( 4, $menu );
        $this->assertSame( 'separator-main', $menu[1][2] );
        $this->assertSame( 'edit.php', $menu[2][2] );
    }
}
