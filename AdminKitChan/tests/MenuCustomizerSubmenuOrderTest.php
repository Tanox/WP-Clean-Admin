<?php
/**
 * 二级菜单组内排序测试
 *
 * 覆盖：保存顺序在后台菜单生效、父项自身条目恒定置顶、只影响同一父菜单、
 * 未知子项排在末尾、设置页结构按保存顺序展示。
 *
 * @package WPCleanAdmin
 * @version 1.11.0
 */

namespace WPCleanAdmin\Tests;

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Admin\Classes\Menu_Customizer_Options;
use WPCleanAdmin\Modules\Admin\Classes\Menu_Customizer_Render;
use WPCleanAdmin\Modules\Admin\Classes\Menu_Customizer_Tree;

require_once __DIR__ . '/bootstrap.php';

/**
 * MenuCustomizerSubmenuOrderTest 类。
 */
class MenuCustomizerSubmenuOrderTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['wpak_test_options'] = array();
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
        $GLOBALS['wpak_test_options'] = array();
    }

    /**
     * 保存的子菜单顺序只在同一父菜单内生效，父项自身条目保持置顶。
     *
     * @return void
     */
    public function test_submenu_order_is_applied_within_parent(): void {
        $options = new Menu_Customizer_Options();
        $options->save_settings(
            array(
                'submenu_order' => array(
                    'options-general.php' => array( 'options-permalink.php', 'options-writing.php' ),
                ),
            )
        );

        $GLOBALS['menu']    = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            array( 'Settings', 'manage_options', 'options-general.php', '', 'menu-top', 80 ),
        );
        $GLOBALS['submenu'] = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            'options-general.php' => array(
                array( 'General', 'manage_options', 'options-general.php' ),
                array( 'Writing', 'manage_options', 'options-writing.php' ),
                array( 'Permalinks', 'manage_options', 'options-permalink.php' ),
            ),
            'edit.php'            => array(
                array( 'All Posts', 'edit_posts', 'edit.php' ),
                array( 'Add New', 'edit_posts', 'post-new.php' ),
            ),
        );

        ( new Menu_Customizer_Tree( $options ) )->customize_admin_menu();

        $this->assertSame(
            array( 'options-general.php', 'options-permalink.php', 'options-writing.php' ),
            array_values( array_column( $GLOBALS['submenu']['options-general.php'], 2 ) )
        );
        // 其他父菜单顺序不受影响。
        $this->assertSame(
            array( 'edit.php', 'post-new.php' ),
            array_values( array_column( $GLOBALS['submenu']['edit.php'], 2 ) )
        );
    }

    /**
     * 未登记的子菜单保持原相对顺序并排在末尾。
     *
     * @return void
     */
    public function test_unknown_children_stay_at_the_end(): void {
        $submenu = array(
            'options-general.php' => array(
                array( 'General', 'manage_options', 'options-general.php' ),
                array( 'Writing', 'manage_options', 'options-writing.php' ),
                array( 'New Plugin', 'manage_options', 'new-plugin.php' ),
            ),
        );

        ( new Menu_Customizer_Tree( new Menu_Customizer_Options() ) )->apply_submenu_order(
            $submenu,
            array( 'options-general.php' => array( 'options-writing.php' ) )
        );

        $this->assertSame(
            array( 'options-general.php', 'options-writing.php', 'new-plugin.php' ),
            array_column( $submenu['options-general.php'], 2 )
        );
    }

    /**
     * 设置页结构按已保存的子菜单顺序展示，父项自身条目恒在首位。
     *
     * @return void
     */
    public function test_admin_menu_structure_uses_saved_submenu_order(): void {
        $options = new Menu_Customizer_Options();
        $options->save_settings(
            array(
                'submenu_order' => array(
                    'options-general.php' => array( 'options-writing.php', 'options-general.php' ),
                ),
            )
        );

        $GLOBALS['menu']    = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            array( 'Settings', 'manage_options', 'options-general.php', '', 'menu-top', 80 ),
        );
        $GLOBALS['submenu'] = array( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
            'options-general.php' => array(
                array( 'General', 'manage_options', 'options-general.php' ),
                array( 'Writing', 'manage_options', 'options-writing.php' ),
            ),
        );

        $structure = ( new Menu_Customizer_Render( $options ) )->get_admin_menu_structure();

        $this->assertSame( 'options-general.php', $structure[0]['slug'] );
        $this->assertSame(
            array( 'options-general.php', 'options-writing.php' ),
            array_column( $structure[0]['submenu'], 'slug' )
        );
    }
}
