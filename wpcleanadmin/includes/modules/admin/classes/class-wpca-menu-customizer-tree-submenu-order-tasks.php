<?php
/**
 * WPCleanAdmin Menu Customizer Tree Submenu Order Tasks
 *
 * 单个父菜单内的子菜单排序，公开 API 不变。
 * 主类 `Menu_Customizer_Tree` 通过 `use MenuCustomizerTreeSubmenuOrderTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.11.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.11.0
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Menu customizer submenu order tasks
 */
trait MenuCustomizerTreeSubmenuOrderTasks {

    /**
     * Apply saved order inside each parent menu.
     *
     * 仅在同一个父菜单内部重排，未知子项保持原有相对顺序并排在末尾。
     *
     * @param array $submenu 子菜单映射（父菜单 slug => 子菜单数组）.
     * @param array $submenu_order 已保存顺序（父菜单 slug => 子菜单 slug 数组）.
     * @return void
     */
    public function apply_submenu_order( array &$submenu, array $submenu_order ): void {
        if ( empty( $submenu ) || empty( $submenu_order ) ) {
            return;
        }

        foreach ( $submenu_order as $parent_slug => $ordered_slugs ) {
            $parent_slug = (string) $parent_slug;

            if ( ! is_array( $ordered_slugs ) || ! isset( $submenu[ $parent_slug ] ) || ! is_array( $submenu[ $parent_slug ] ) ) {
                continue;
            }

            $order_index = array();
            foreach ( array_values( $ordered_slugs ) as $position => $child_slug ) {
                if ( is_scalar( $child_slug ) && '' !== (string) $child_slug ) {
                    $order_index[ (string) $child_slug ] = (int) $position;
                }
            }

            if ( empty( $order_index ) ) {
                continue;
            }

            $sorted_items = array();
            foreach ( array_values( $submenu[ $parent_slug ] ) as $index => $submenu_item ) {
                $slug = ( isset( $submenu_item[2] ) && is_scalar( $submenu_item[2] ) ) ? (string) $submenu_item[2] : '';

                $sorted_items[] = array(
                    'rank'  => isset( $order_index[ $slug ] ) ? $order_index[ $slug ] : PHP_INT_MAX,
                    'index' => (int) $index,
                    'item'  => $submenu_item,
                );
            }

            \usort(
                $sorted_items,
                static function ( $left, $right ) {
                    if ( $left['rank'] === $right['rank'] ) {
                        return $left['index'] <=> $right['index'];
                    }

                    return $left['rank'] <=> $right['rank'];
                }
            );

            $ordered_items = array_column( $sorted_items, 'item' );

            // WordPress 用首个子菜单项决定顶级菜单的链接目标（wp-admin/menu-header.php），
            // 父级自身条目必须固定在首位，否则点击顶级菜单会跳到其它页面。
            $parent_items = array();
            $child_items  = array();
            foreach ( $ordered_items as $submenu_item ) {
                $slug = ( isset( $submenu_item[2] ) && is_scalar( $submenu_item[2] ) ) ? (string) $submenu_item[2] : '';

                if ( '' !== $slug && $slug === $parent_slug ) {
                    $parent_items[] = $submenu_item;
                } else {
                    $child_items[] = $submenu_item;
                }
            }

            $submenu[ $parent_slug ] = array_values(
                ! empty( $parent_items ) ? array_merge( $parent_items, $child_items ) : $child_items
            );
        }
    }
}
