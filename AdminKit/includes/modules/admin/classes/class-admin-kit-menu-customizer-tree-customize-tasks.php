<?php
/**
 * AdminKit Menu Customizer Tree Customize Tasks
 *
 * 后台菜单/子菜单项的隐藏、标题、图标与位置定制，公开 API 不变。
 * 主类 `Menu_Customizer_Tree` 通过 `use MenuCustomizerTreeCustomizeTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Menu customizer tree customize tasks
 */
trait MenuCustomizerTreeCustomizeTasks {

    /**
     * Customize admin menu (hide/title/icon/position + order + groups)
     *
     * @global array $menu
     * @global array $submenu
     * @return void
     */
    public function customize_admin_menu(): void {
        global $menu, $submenu;

        if ( ! is_array( $menu ) ) {
            return;
        }

        $settings = $this->options->get_settings();

        // Customize menu items based on settings
        if ( isset( $settings['menu_items'] ) && is_array( $settings['menu_items'] ) ) {
            foreach ( $settings['menu_items'] as $menu_slug => $menu_settings ) {
                if ( ! is_string( $menu_slug ) || '' === $menu_slug || ! is_array( $menu_settings ) ) {
                    continue;
                }

                $is_protected = in_array( $menu_slug, self::PROTECTED_MENU_SLUGS, true );

                // Hide menu item（受保护菜单跳过，避免锁死设置入口）
                if ( ! $is_protected && ! empty( $menu_settings['hidden'] ) ) {
                    foreach ( $menu as $key => $menu_item ) {
                        if ( isset( $menu_item[2] ) && $menu_item[2] === $menu_slug ) {
                            unset( $menu[ $key ] );
                            break;
                        }
                    }
                }

                // Customize menu title
                if ( isset( $menu_settings['title'] ) && is_scalar( $menu_settings['title'] ) && '' !== (string) $menu_settings['title'] ) {
                    foreach ( $menu as $key => $menu_item ) {
                        if ( isset( $menu_item[2] ) && $menu_item[2] === $menu_slug ) {
                            $menu[ $key ][0] = (string) $menu_settings['title']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
                            break;
                        }
                    }
                }

                // Customize menu icon
                if ( isset( $menu_settings['icon'] ) && is_scalar( $menu_settings['icon'] ) && '' !== (string) $menu_settings['icon'] ) {
                    foreach ( $menu as $key => $menu_item ) {
                        if ( isset( $menu_item[2] ) && $menu_item[2] === $menu_slug ) {
                            $menu[ $key ][6] = (string) $menu_settings['icon']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
                            break;
                        }
                    }
                }

                // Customize menu position
                if ( isset( $menu_settings['position'] ) && is_numeric( $menu_settings['position'] ) ) {
                    foreach ( $menu as $key => $menu_item ) {
                        if ( isset( $menu_item[2] ) && $menu_item[2] === $menu_slug ) {
                            $menu[ $key ][5] = $menu_settings['position']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
                            break;
                        }
                    }
                }
            }
        }

        // Customize submenu items
        if ( isset( $settings['submenu_items'] ) && is_array( $settings['submenu_items'] ) ) {
            foreach ( $settings['submenu_items'] as $parent_slug => $submenu_items ) {
                if ( isset( $submenu[ $parent_slug ] ) && is_array( $submenu_items ) ) {
                    foreach ( $submenu_items as $submenu_slug => $submenu_settings ) {
                        if ( ! is_string( $submenu_slug ) || '' === $submenu_slug || ! is_array( $submenu_settings ) ) {
                            continue;
                        }

                        $is_protected = in_array( $submenu_slug, self::PROTECTED_SUBMENU_SLUGS, true );

                        // Hide submenu item（插件设置页受保护）
                        if ( ! $is_protected && ! empty( $submenu_settings['hidden'] ) ) {
                            foreach ( $submenu[ $parent_slug ] as $key => $submenu_item ) {
                                if ( isset( $submenu_item[2] ) && $submenu_item[2] === $submenu_slug ) {
                                    unset( $submenu[ $parent_slug ][ $key ] );
                                    break;
                                }
                            }
                        }

                        // Customize submenu title
                        if ( isset( $submenu_settings['title'] ) && is_scalar( $submenu_settings['title'] ) && '' !== (string) $submenu_settings['title'] ) {
                            foreach ( $submenu[ $parent_slug ] as $key => $submenu_item ) {
                                if ( isset( $submenu_item[2] ) && $submenu_item[2] === $submenu_slug ) {
                                    $submenu[ $parent_slug ][ $key ][0] = (string) $submenu_settings['title']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
                                    break;
                                }
                            }
                        }
                    }
                }
            }
        }

        // 重新索引，避免隐藏菜单后留下空洞键
        $menu = array_values( $menu ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
        if ( is_array( $submenu ) ) {
            foreach ( $submenu as $parent_slug => $submenu_items ) {
                if ( is_array( $submenu_items ) ) {
                    $submenu[ $parent_slug ] = array_values( $submenu_items ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 菜单定制需原地改写全局，测试需注入夹具
                }
            }
        }

        // Apply submenu order（仅在同一父菜单内部重排，未知子项排在末尾）
        if ( is_array( $submenu ) && isset( $settings['submenu_order'] ) && is_array( $settings['submenu_order'] ) ) {
            $this->apply_submenu_order( $submenu, $settings['submenu_order'] );
        }

        // Apply menu order
        if ( isset( $settings['menu_order'] ) && ! empty( $settings['menu_order'] ) ) {
            $this->apply_menu_order( $menu, $settings['menu_order'] );
        }

        // Apply menu groups
        if ( isset( $settings['menu_groups'] ) && ! empty( $settings['menu_groups'] ) ) {
            $this->apply_menu_groups( $menu, $settings['menu_groups'] );
        }
    }
}
