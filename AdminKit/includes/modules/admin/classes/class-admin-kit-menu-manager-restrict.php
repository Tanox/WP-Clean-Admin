<?php
/**
 * AdminKit Menu Manager Restrict
 *
 * 承载后台菜单的移除/清理/角色限制逻辑，从 Menu_Manager 主类抽取。
 *
 * @package AdminKit
 * @version  3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * 菜单限制类
 */
class Menu_Manager_Restrict {

    /**
     * Apply role-based menu restrictions
     *
     * @return void
     */
    public function apply_role_based_menu_restrictions(): void {
        global $menu, $submenu;

        // Get current user
        if ( ! function_exists( '\wp_get_current_user' ) ) {
            return;
        }

        $current_user = \wp_get_current_user();
        if ( ! $current_user || ! isset( $current_user->roles ) ) {
            return;
        }

        $user_roles = $current_user->roles;

        // Load settings
        $settings = \admin_kit_get_settings();

        // Check if role-based menu restrictions are enabled
        if ( ! isset( $settings['menu']['role_based_restrictions'] ) || ! $settings['menu']['role_based_restrictions'] ) {
            return;
        }

        // Get role-based menu restrictions
        $role_restrictions = isset( $settings['menu']['role_menu_restrictions'] ) ? $settings['menu']['role_menu_restrictions'] : array();
        if ( ! is_array( $role_restrictions ) ) {
            return;
        }

        // Menu items to remove for current user
        $menu_items_to_remove = array();

        // Check each role restriction
        foreach ( $role_restrictions as $role => $restrictions ) {
            if ( ! is_array( $restrictions ) || ! isset( $restrictions['menu_items'] ) || ! is_array( $restrictions['menu_items'] ) ) {
                continue;
            }

            if ( in_array( $role, $user_roles, true ) ) {
                $menu_items_to_remove = array_merge( $menu_items_to_remove, array_keys( array_filter( $restrictions['menu_items'] ) ) );
            }
        }

        // 受保护入口不允许通过角色限制移除，避免把自己锁在设置页之外。
        $menu_items_to_remove = array_diff( array_unique( $menu_items_to_remove ), array( 'options-general.php', 'admin-kit' ) );

        if ( empty( $menu_items_to_remove ) ) {
            return;
        }

        // Remove top-level menu items
        if ( is_array( $menu ) ) {
            foreach ( $menu as $key => $menu_item ) {
                if ( is_array( $menu_item ) && isset( $menu_item[2] ) && in_array( $menu_item[2], $menu_items_to_remove, true ) ) {
                    unset( $menu[ $key ] );
                }
            }
        }

        // Remove submenu items
        if ( is_array( $submenu ) ) {
            foreach ( $submenu as $parent_slug => $submenu_items ) {
                if ( ! is_array( $submenu_items ) ) {
                    continue;
                }

                foreach ( $submenu_items as $key => $submenu_item ) {
                    if ( isset( $submenu_item[2] ) && in_array( $submenu_item[2], $menu_items_to_remove, true ) ) {
                        unset( $submenu[ $parent_slug ][ $key ] );
                    }
                }
            }
        }
    }
}
