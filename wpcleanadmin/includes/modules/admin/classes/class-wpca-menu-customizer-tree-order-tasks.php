<?php
/**
 * WPCleanAdmin Menu Customizer Tree Order Tasks
 *
 * 后台菜单排序与分组逻辑，公开 API 不变。
 * 主类 `Menu_Customizer_Tree` 通过 `use MenuCustomizerTreeOrderTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.10.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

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
     * @param array $menu
     * @param array $menu_order
     */
    public function apply_menu_order( array &$menu, array $menu_order ): void {
        if ( empty( $menu ) || empty( $menu_order ) ) {
            return;
        }

        $order_index = array_flip( array_values( $menu_order ) );
        $base_rank   = count( $order_index );
        $ranked      = array();
        $last_rank   = 0;

        foreach ( $menu as $index => $menu_item ) {
            $slug = isset( $menu_item[2] ) ? $menu_item[2] : '';
            $is_separator = ( '' === $slug || 0 === strpos( $slug, 'separator' ) );

            if ( $is_separator ) {
                // 分隔符跟随前一个菜单项，避免排序后被推到菜单末尾
                $rank = $last_rank;
            } elseif ( isset( $order_index[ $slug ] ) ) {
                $rank      = $order_index[ $slug ];
                $last_rank = $rank;
            } else {
                $rank      = $base_rank + $index;
                $last_rank = $rank;
            }

            $ranked[] = array(
                'rank'  => $rank,
                'index' => $index,
                'item'  => $menu_item,
            );
        }

        usort(
            $ranked,
            static function ( $a, $b ) {
                if ( $a['rank'] === $b['rank'] ) {
                    return $a['index'] <=> $b['index'];
                }

                return $a['rank'] <=> $b['rank'];
            }
        );

        $menu = array();
        foreach ( $ranked as $entry ) {
            $menu[] = $entry['item'];
        }
    }

    /**
     * Apply menu groups to admin menu
     *
     * @param array $menu
     * @param array $menu_groups
     */
    public function apply_menu_groups( array &$menu, array $menu_groups ): void {
        if ( empty( $menu_groups ) || ! is_array( $menu_groups ) ) {
            return;
        }

        foreach ( $menu_groups as $group_id => $group_settings ) {
            if ( ! is_array( $group_settings ) || ! isset( $group_settings['enabled'] ) || ! $group_settings['enabled'] ) {
                continue;
            }

            $group_menu_items = isset( $group_settings['menu_items'] ) ? $group_settings['menu_items'] : array();

            if ( empty( $group_menu_items ) ) {
                continue;
            }

            $grouped_items   = array();
            $remaining_items = array();
            $insert_position = 0;
            $first_grouped   = true;

            foreach ( $menu as $menu_item ) {
                $menu_slug = isset( $menu_item[2] ) ? $menu_item[2] : '';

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
                $separator_item = array(
                    '',
                    'read',
                    'separator-' . $group_id,
                    '',
                    'wpca-menu-group wpca-menu-group-' . ( function_exists( '\sanitize_html_class' ) ? \sanitize_html_class( $group_id ) : $group_id ),
                    $insert_position
                );

                $new_menu   = array_slice( $remaining_items, 0, $insert_position );
                $new_menu[] = $separator_item;
                $new_menu   = array_merge( $new_menu, $grouped_items, array_slice( $remaining_items, $insert_position ) );
                $menu       = $new_menu;
            }
        }
    }
}
