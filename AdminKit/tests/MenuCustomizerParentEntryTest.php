<?php
/**
 * 顶级菜单自身子项（补全项）顺序保护测试
 *
 * WordPress 以 `$submenu[父级][0]` 作为顶级菜单的链接目标，父级自身条目
 * 排序后必须仍在首位，否则点击顶级菜单会跳到其它页面。
 *
 * @package AdminKit
 * @version 1.11.0
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Menu_Customizer_Options;
use AdminKit\Modules\Admin\Classes\Menu_Customizer_Render;
use AdminKit\Modules\Admin\Classes\Menu_Customizer_Tree;

require_once __DIR__ . '/bootstrap.php';

/**
 * MenuCustomizerParentEntryTest 类。
 */
class MenuCustomizerParentEntryTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        $GLOBALS['menu']                   = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
        $GLOBALS['submenu']                = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
    }

    /**
     * 执行 tearDown。
     *
     * @return void
     */
    protected function tearDown(): void {
        unset( $GLOBALS['menu'], $GLOBALS['submenu'] );
        $GLOBALS['admin_kit_test_options'] = array();
    }

    /**
     * 重排后父级自身条目仍固定在首位，子项顺序照常生效。
     *
     * @return void
     */
    public function test_parent_entry_stays_first_when_reordered(): void {
        $options = new Menu_Customizer_Options();
        $options->save_settings(
            array(
                'submenu_order' => array(
                    'edit.php?post_type=page' => array( 'post-new.php?post_type=page', 'edit.php?post_type=page' ),
                ),
            )
        );

        $GLOBALS['menu']    = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            array( 'Pages', 'edit_pages', 'edit.php?post_type=page', '', 'menu-top', 20 ),
        );
        $GLOBALS['submenu'] = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            'edit.php?post_type=page' => array(
                array( 'All Pages', 'edit_pages', 'edit.php?post_type=page' ),
                array( 'Add New', 'edit_pages', 'post-new.php?post_type=page' ),
                array( 'Categories', 'manage_categories', 'edit-tags.php?taxonomy=category&post_type=page' ),
            ),
        );

        ( new Menu_Customizer_Tree( $options ) )->customize_admin_menu();

        $this->assertSame(
            'edit.php?post_type=page',
            $GLOBALS['submenu']['edit.php?post_type=page'][0][2]
        );
        // 其余子项仍按保存顺序排列。
        $this->assertSame(
            array( 'post-new.php?post_type=page', 'edit-tags.php?taxonomy=category&post_type=page' ),
            array_slice( array_column( $GLOBALS['submenu']['edit.php?post_type=page'], 2 ), 1 )
        );
    }

    /**
     * 设置页结构同样把父级自身条目固定在首位。
     *
     * @return void
     */
    public function test_structure_keeps_parent_entry_first(): void {
        $options = new Menu_Customizer_Options();
        $options->save_settings(
            array(
                'submenu_order' => array(
                    'edit.php?post_type=page' => array( 'post-new.php?post_type=page', 'edit.php?post_type=page' ),
                ),
            )
        );

        $GLOBALS['menu']    = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            array( 'Pages', 'edit_pages', 'edit.php?post_type=page', '', 'menu-top', 20 ),
        );
        $GLOBALS['submenu'] = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            'edit.php?post_type=page' => array(
                array( 'All Pages', 'edit_pages', 'edit.php?post_type=page' ),
                array( 'Add New', 'edit_pages', 'post-new.php?post_type=page' ),
            ),
        );

        $structure = ( new Menu_Customizer_Render( $options ) )->get_admin_menu_structure();

        $this->assertSame( 'edit.php?post_type=page', $structure[0]['submenu'][0]['slug'] );
    }
}
