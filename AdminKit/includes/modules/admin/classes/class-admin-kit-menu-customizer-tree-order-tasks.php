<?php
/**
 * AdminKit Menu Customizer Tree Order Tasks
 *
 * 后台菜单排序与分组逻辑，公开 API 不变。
 * 主类 `Menu_Customizer_Tree` 通过 `use MenuCustomizerTreeOrderTasks;` 组合。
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
 * Menu customizer tree order tasks
 */
trait MenuCustomizerTreeOrderTasks {

    /**
     * Apply menu order to admin menu
     *
     * @param array $menu 参数说明.
     * @param array $menu_order 参数说明.
     * @return void
     */
    public function apply_menu_order( array &$menu, array $menu_order ): void {
        if ( empty( $menu ) || empty( $menu_order ) ) {
            return;
        }

        // 非法/嵌套值不能进入 array_flip，否则会触发数组键类型警告。
        $normalized_order = array();
        foreach ( array_values( $menu_order ) as $order_slug ) {
            if ( is_scalar( $order_slug ) && '' !== (string) $order_slug ) {
                $normalized_order[] = (string) $order_slug;
            }
        }

        if ( empty( $normalized_order ) ) {
            return;
        }

        $order_index = array_flip( $normalized_order );
        $base_rank   = count( $order_index );
        $last_rank   = 0;

        foreach ( $menu as $index => $menu_item ) {
            $slug         = ( isset( $menu_item[2] ) && is_scalar( $menu_item[2] ) ) ? (string) $menu_item[2] : '';
            $is_separator = ( '' === $slug || 0 === strpos( $slug, 'separator' ) );

            if ( $is_separator ) {
                // 分隔符跟随前一个菜单项，避免排序后被推到菜单末尾
                $rank = $last_rank;
            } elseif ( isset( $order_index[ $slug ] ) ) {
                $rank      = (int) $order_index[ $slug ];
                $last_rank = $rank;
            } else {
                $rank      = $base_rank + (int) $index;
                $last_rank = $rank;
            }

            // 使用独立排序键，避免覆盖 WordPress 菜单项 hookname（索引 5）。
            $menu[ $index ]['_admin_kit_order'] = $rank;
            $menu[ $index ]['_admin_kit_index'] = (int) $index;
        }

        \usort(
            $menu,
            static function ( $left, $right ) {
                $left_position  = isset( $left['_admin_kit_order'] ) ? (int) $left['_admin_kit_order'] : PHP_INT_MAX;
                $right_position = isset( $right['_admin_kit_order'] ) ? (int) $right['_admin_kit_order'] : PHP_INT_MAX;

                if ( $left_position === $right_position ) {
                    $left_index  = isset( $left['_admin_kit_index'] ) ? (int) $left['_admin_kit_index'] : PHP_INT_MAX;
                    $right_index = isset( $right['_admin_kit_index'] ) ? (int) $right['_admin_kit_index'] : PHP_INT_MAX;

                    return $left_index <=> $right_index;
                }

                return $left_position <=> $right_position;
            }
        );

        // 排序完成后移除内部键，保持 WordPress 菜单项原始结构。
        foreach ( $menu as &$sorted_item ) {
            unset( $sorted_item['_admin_kit_order'], $sorted_item['_admin_kit_index'] );
        }
        unset( $sorted_item );
    }

    /**
     * Apply menu groups to admin menu
     *
     * @param array $menu 参数说明.
     * @param array $menu_groups 参数说明.
     * @return void
     */
    public function apply_menu_groups( array &$menu, array $menu_groups ): void {
        if ( empty( $menu_groups ) || ! is_array( $menu_groups ) ) {
            return;
        }

        foreach ( $menu_groups as $group_id => $group_settings ) {
            if ( ! is_array( $group_settings ) || ! isset( $group_settings['enabled'] ) || ! $group_settings['enabled'] ) {
                continue;
            }

            $group_menu_items = isset( $group_settings['menu_items'] ) && is_array( $group_settings['menu_items'] )
                ? $group_settings['menu_items']
                : array();

            if ( empty( $group_menu_items ) ) {
                continue;
            }

            $group_menu_items = array_map( 'strval', array_filter( $group_menu_items, 'is_scalar' ) );
            $group_id         = (string) $group_id;

            $grouped_items   = array();
            $remaining_items = array();
            $insert_position = 0;
            $first_grouped   = true;

            foreach ( $menu as $menu_item ) {
                $menu_slug = ( isset( $menu_item[2] ) && is_scalar( $menu_item[2] ) ) ? (string) $menu_item[2] : '';

                if ( in_array( $menu_slug, $group_menu_items, true ) ) {
                    if ( $first_grouped ) {
                        $insert_position = count( $remaining_items );
                        $first_grouped   = false;
                    }
                    $grouped_items[] = $menu_item;
                } else {
                    $remaining_items[] = $menu_item;
                }
            }

            if ( ! empty( $grouped_items ) ) {
                $group_slug     = function_exists( '\sanitize_html_class' ) ? \sanitize_html_class( $group_id ) : \preg_replace( '/[^a-z0-9_-]/i', '-', $group_id );
                $group_slug     = '' !== $group_slug ? $group_slug : 'group';
                $separator_item = array(
                    '',
                    'read',
                    'separator-' . $group_slug,
                    '',
                    'admin-kit-menu-group admin-kit-menu-group-' . $group_slug,
                    '',
                    '',
                );

                $new_menu   = array_slice( $remaining_items, 0, $insert_position );
                $new_menu[] = $separator_item;
                $new_menu   = array_merge( $new_menu, $grouped_items, array_slice( $remaining_items, $insert_position ) );
                $menu       = $new_menu;
            }
        }
    }
}
