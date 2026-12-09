<?php
/**
 * WPCleanAdmin Menu Customizer Structure Tasks
 *
 * 后台菜单结构快照、构建与按已保存顺序排序。
 * 主类 `Menu_Customizer_Render` 通过 `use MenuCustomizerStructureTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.10.6
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.10.0
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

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
            if ( empty( $menu_item[0] ) || $menu_item[0] === '-' ) {
                continue;
            }

            $menu_slug = isset( $menu_item[2] ) ? $menu_item[2] : '';
            if ( '' === $menu_slug ) {
                continue;
            }

            $capability = isset( $menu_item[1] ) ? $menu_item[1] : 'read';
            if ( function_exists( '\current_user_can' ) && ! \current_user_can( $capability ) ) {
                continue;
            }

            $sub_items = array();

            if ( isset( $submenu[ $menu_slug ] ) && is_array( $submenu[ $menu_slug ] ) ) {
                foreach ( $submenu[ $menu_slug ] as $submenu_item ) {
                    $sub_capability = isset( $submenu_item[1] ) ? $submenu_item[1] : 'read';
                    if ( function_exists( '\current_user_can' ) && ! \current_user_can( $sub_capability ) ) {
                        continue;
                    }

                    $sub_items[] = array(
                        'title'      => isset( $submenu_item[0] ) ? $submenu_item[0] : '',
                        'slug'       => isset( $submenu_item[2] ) ? $submenu_item[2] : '',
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

    /**
     * 按已保存的顺序排列菜单结构，未知项保持原相对顺序排在末尾。
     *
     * @param array $structure 菜单结构.
     * @param array $menu_order 已保存的菜单顺序.
     * @return array
     */
    private function sort_admin_menu_structure( array $structure, array $menu_order ): array {
        $order_index = array_flip( array_values( $menu_order ) );
        $positions   = array();

        foreach ( $structure as $index => $item ) {
            $positions[ $item['slug'] ] = $index;
        }

        usort(
            $structure,
            static function ( $a, $b ) use ( $order_index, $positions ) {
                $rank_a = isset( $order_index[ $a['slug'] ] ) ? $order_index[ $a['slug'] ] : PHP_INT_MAX;
                $rank_b = isset( $order_index[ $b['slug'] ] ) ? $order_index[ $b['slug'] ] : PHP_INT_MAX;

                if ( $rank_a === $rank_b ) {
                    return $positions[ $a['slug'] ] <=> $positions[ $b['slug'] ];
                }

                return $rank_a <=> $rank_b;
            }
        );

        return $structure;
    }
}
