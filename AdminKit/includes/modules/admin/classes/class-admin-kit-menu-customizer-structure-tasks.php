<?php
/**
 * AdminKit Menu Customizer Structure Tasks
 *
 * 后台菜单结构快照与构建；排序逻辑见 `class-admin-kit-menu-customizer-structure-sort-tasks.php`。
 * 主类 `Menu_Customizer_Render` 通过 `use MenuCustomizerStructureTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.10.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 菜单结构任务
 */
trait MenuCustomizerStructureTasks {

    /**
     * 定制前的后台菜单快照，用于设置页展示被隐藏的菜单项。
     *
     * @var array
     */
    private $menu_snapshot = array();

    /**
     * 在菜单定制前保存后台菜单快照。
     *
     * @return void
     */
    public function capture_admin_menu_structure(): void {
        $this->menu_snapshot = $this->build_admin_menu_structure();
    }

    /**
     * Get admin menu structure
     *
     * @return array
     */
    public function get_admin_menu_structure(): array {
        $structure = ! empty( $this->menu_snapshot ) ? $this->menu_snapshot : $this->build_admin_menu_structure();
        $settings  = $this->options->get_settings();

        if ( ! empty( $settings['menu_order'] ) && is_array( $settings['menu_order'] ) ) {
            $structure = $this->sort_admin_menu_structure( $structure, $settings['menu_order'] );
        }

        // 子菜单按已保存顺序展示，保存后重新加载仍保持用户调整的结果。
        if ( ! empty( $settings['submenu_order'] ) && is_array( $settings['submenu_order'] ) ) {
            $structure = $this->sort_submenu_structure( $structure, $settings['submenu_order'] );
        }

        return $structure;
    }

    /**
     * 构建后台菜单结构。
     *
     * @return array
     * @global array $menu
     * @global array $submenu
     */
    private function build_admin_menu_structure(): array {
        global $menu, $submenu;

        $structure = array();

        if ( ! isset( $menu ) || ! is_array( $menu ) ) {
            return $structure;
        }

        foreach ( $menu as $menu_item ) {
            if ( ! is_array( $menu_item ) || empty( $menu_item[0] ) || $menu_item[0] === '-' ) {
                continue;
            }

            $menu_slug = ( isset( $menu_item[2] ) && is_scalar( $menu_item[2] ) ) ? (string) $menu_item[2] : '';
            if ( '' === $menu_slug ) {
                continue;
            }

            $capability = ( isset( $menu_item[1] ) && is_string( $menu_item[1] ) ) ? $menu_item[1] : 'read';
            if ( function_exists( '\current_user_can' ) && ! \current_user_can( $capability ) ) {
                continue;
            }

            $sub_items = array();

            if ( isset( $submenu[ $menu_slug ] ) && is_array( $submenu[ $menu_slug ] ) ) {
                foreach ( $submenu[ $menu_slug ] as $submenu_item ) {
                    if ( ! is_array( $submenu_item ) ) {
                        continue;
                    }

                    $sub_capability = ( isset( $submenu_item[1] ) && is_string( $submenu_item[1] ) ) ? $submenu_item[1] : 'read';
                    if ( function_exists( '\current_user_can' ) && ! \current_user_can( $sub_capability ) ) {
                        continue;
                    }

                    $sub_items[] = array(
                        'title'      => isset( $submenu_item[0] ) ? $submenu_item[0] : '',
                        'slug'       => ( isset( $submenu_item[2] ) && is_scalar( $submenu_item[2] ) ) ? (string) $submenu_item[2] : '',
                        'capability' => $sub_capability,
                    );
                }
            }

            $structure[] = array(
                'title'      => $menu_item[0],
                'slug'       => $menu_slug,
                'icon'       => isset( $menu_item[6] ) ? $menu_item[6] : '',
                'position'   => isset( $menu_item[5] ) ? $menu_item[5] : '',
                'capability' => $capability,
                'submenu'    => $sub_items,
            );
        }

        return $structure;
    }
}
