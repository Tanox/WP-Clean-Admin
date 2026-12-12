<?php
/**
 * AdminKit Menu Customizer Structure Sort Tasks
 *
 * 菜单结构排序（顶级菜单顺序、单个父菜单内的子菜单顺序），从结构任务中拆分。
 * 主类 `Menu_Customizer_Render` 通过 `use MenuCustomizerStructureSortTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.11.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 菜单结构排序任务
 */
trait MenuCustomizerStructureSortTasks {

    /**
     * 按已保存的顺序排列菜单结构，未知项保持原相对顺序排在末尾。
     *
     * @param array $structure 菜单结构.
     * @param array $menu_order 已保存的菜单顺序.
     * @return array
     */
    private function sort_admin_menu_structure( array $structure, array $menu_order ): array {
        // 先收敛为标量 slug 列表：AJAX 导入的数据可能包含嵌套数组，
        // array_flip() 遇到数组会抛 "Illegal offset type" 警告。
        $slugs = array();
        foreach ( array_values( $menu_order ) as $slug ) {
            if ( is_scalar( $slug ) && '' !== (string) $slug ) {
                $slugs[] = (string) $slug;
            }
        }

        if ( empty( $slugs ) ) {
            return $structure;
        }

        $order_index = array_flip( $slugs );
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

    /**
     * 按已保存顺序排列各父菜单下的子菜单，未知项保持原相对顺序排在末尾。
     *
     * @param array $structure 菜单结构.
     * @param array $submenu_order 已保存的子菜单顺序（父菜单 slug => 子菜单 slug 数组）.
     * @return array
     */
    private function sort_submenu_structure( array $structure, array $submenu_order ): array {
        foreach ( $structure as $index => $item ) {
            $parent_slug = isset( $item['slug'] ) ? (string) $item['slug'] : '';
            $children    = isset( $item['submenu'] ) && is_array( $item['submenu'] ) ? $item['submenu'] : array();

            if ( '' === $parent_slug || empty( $children ) || ! isset( $submenu_order[ $parent_slug ] ) || ! is_array( $submenu_order[ $parent_slug ] ) ) {
                continue;
            }

            $order_index = array();
            foreach ( array_values( $submenu_order[ $parent_slug ] ) as $position => $child_slug ) {
                if ( is_scalar( $child_slug ) && '' !== (string) $child_slug ) {
                    $order_index[ (string) $child_slug ] = (int) $position;
                }
            }

            if ( empty( $order_index ) ) {
                continue;
            }

            $original_positions = array();
            foreach ( $children as $child_index => $child ) {
                $original_positions[ isset( $child['slug'] ) ? (string) $child['slug'] : '' ] = (int) $child_index;
            }

            \usort(
                $children,
                static function ( $left, $right ) use ( $order_index, $original_positions ) {
                    $slug_left  = isset( $left['slug'] ) ? (string) $left['slug'] : '';
                    $slug_right = isset( $right['slug'] ) ? (string) $right['slug'] : '';

                    $rank_left  = isset( $order_index[ $slug_left ] ) ? $order_index[ $slug_left ] : PHP_INT_MAX;
                    $rank_right = isset( $order_index[ $slug_right ] ) ? $order_index[ $slug_right ] : PHP_INT_MAX;

                    if ( $rank_left === $rank_right ) {
                        $position_left  = isset( $original_positions[ $slug_left ] ) ? $original_positions[ $slug_left ] : PHP_INT_MAX;
                        $position_right = isset( $original_positions[ $slug_right ] ) ? $original_positions[ $slug_right ] : PHP_INT_MAX;

                        return $position_left <=> $position_right;
                    }

                    return $rank_left <=> $rank_right;
                }
            );

            // 父级自身条目固定首位：WordPress 以首个子菜单项作为顶级菜单链接目标。
            $parent_entries = array();
            $child_entries  = array();
            foreach ( $children as $child ) {
                $child_slug = isset( $child['slug'] ) ? (string) $child['slug'] : '';

                if ( '' !== $child_slug && $child_slug === $parent_slug ) {
                    $parent_entries[] = $child;
                } else {
                    $child_entries[] = $child;
                }
            }

            $structure[ $index ]['submenu'] = array_values(
                ! empty( $parent_entries ) ? array_merge( $parent_entries, $child_entries ) : $child_entries
            );
        }

        return $structure;
    }
}
