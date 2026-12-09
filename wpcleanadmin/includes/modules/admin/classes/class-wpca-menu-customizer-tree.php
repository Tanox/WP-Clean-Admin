<?php
/**
 * WPCleanAdmin Menu Customizer Tree
 *
 * 承载菜单结构构建、排序与分组逻辑，从 Menu_Customizer 主类抽取。
 *
 * @package WPCleanAdmin
 * @version 1.11.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-wpca-menu-customizer-options.php';
require_once __DIR__ . '/class-wpca-menu-customizer-tree-customize-tasks.php';
require_once __DIR__ . '/class-wpca-menu-customizer-tree-order-tasks.php';
require_once __DIR__ . '/class-wpca-menu-customizer-tree-submenu-order-tasks.php';

/**
 * 菜单结构构建类
 */
class Menu_Customizer_Tree {

    /**
     * 不允许隐藏的顶级菜单：插件设置页位于「设置」下，隐藏后可能锁死管理入口；
     * `admin-clean-kit` 同时列入，兼容未来改为顶级菜单的布局。
     */
    const PROTECTED_MENU_SLUGS = array( 'options-general.php', 'admin-clean-kit' );

    /**
     * 不允许隐藏的子菜单：插件自身设置页。
     */
    const PROTECTED_SUBMENU_SLUGS = array( 'admin-clean-kit' );

    use MenuCustomizerTreeCustomizeTasks;
    use MenuCustomizerTreeOrderTasks;
    use MenuCustomizerTreeSubmenuOrderTasks;

    /**
     * 设置操作处理器
     *
     * @var Menu_Customizer_Options
     */
    private $options;

    /**
     * 说明。
     *
     * @param Menu_Customizer_Options|null $options 设置操作处理器.
     * @return void
     */
    public function __construct( Menu_Customizer_Options $options = null ) {
        $this->options = $options ?: new Menu_Customizer_Options();
    }
}
