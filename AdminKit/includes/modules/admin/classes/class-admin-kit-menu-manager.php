<?php
/**
 * AdminKit Menu Manager Class
 *
 * @package AdminKit
 * @version 2.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

require_once __DIR__ . '/class-admin-kit-menu-manager-data.php';
require_once __DIR__ . '/class-admin-kit-menu-manager-restrict.php';
require_once __DIR__ . '/class-admin-kit-menu-manager-simplification-tasks.php';
require_once __DIR__ . '/class-admin-kit-menu-manager-delegation-tasks.php';

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Declare WordPress functions for IDE compatibility

/**
 * Menu_Manager class
 */
class Menu_Manager {

    use MenuManagerSimplificationTasks;
    use MenuManagerDelegationTasks;

    /**
     * Singleton instance
     *
     * @var Menu_Manager
     */
    private static $instance = null;

    /**
     * 菜单数据处理器
     *
     * @var Menu_Manager_Data
     */
    private $data;

    /**
     * 菜单限制处理器
     *
     * @var Menu_Manager_Restrict
     */
    private $restrict;

    /**
     * Get singleton instance
     *
     * @return Menu_Manager
     */
    public static function getInstance() {
        if ( ! isset( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     *
     * @return void
     */
    private function __construct() {
        $this->data     = new Menu_Manager_Data();
        $this->restrict = new Menu_Manager_Restrict();
        $this->init();
    }

    /**
     * Initialize the menu manager module
     *
     * @return mixed
     */
    public function init() {
        if ( ! function_exists( 'add_action' ) ) {
            return;
        }

        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();

        // 「清理仪表盘」与「移除仪表盘小工具」等效，任一开启即生效
        if ( ! empty( $settings['menu']['remove_dashboard_widgets'] ) || ! empty( $settings['general']['clean_dashboard'] ) ) {
            \add_action( 'wp_dashboard_setup', array( $this, 'remove_dashboard_widgets' ) );
        }

        // Clean admin bar
        if ( ! empty( $settings['general']['clean_admin_bar'] ) ) {
            \add_action( 'admin_bar_menu', array( $this, 'clean_admin_bar' ), 999 );
        }

        // Remove the WordPress logo node (独立开关，与「清理工具栏」互不影响)
        if ( ! empty( $settings['general']['remove_wp_logo'] ) ) {
            \add_action( 'admin_bar_menu', array( $this, 'remove_wp_logo_node' ), 999 );
        }

        // 菜单排序/隐藏统一由 Menu_Customizer（admin_kit_menu_customizer_settings）处理；
        // 旧的 menu.menu_items 逻辑已废弃，不能再次执行，否则会与定制器冲突。

        // Apply role-based menu restrictions（内部按 role_based_restrictions 决定是否执行）
        \add_action( 'admin_menu', array( $this, 'apply_role_based_menu_restrictions' ), 999 );
    }
}
