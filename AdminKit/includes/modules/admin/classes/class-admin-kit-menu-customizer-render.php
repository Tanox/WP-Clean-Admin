<?php
/**
 * AdminKit Menu Customizer Render
 *
 * 承载 admin bar 定制与结构导出/导入逻辑，从 Menu_Customizer 主类抽取。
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

require_once __DIR__ . '/class-admin-kit-menu-customizer-options.php';
require_once __DIR__ . '/class-admin-kit-menu-customizer-structure-tasks.php';
require_once __DIR__ . '/class-admin-kit-menu-customizer-structure-sort-tasks.php';

/**
 * 菜单渲染/导出类
 */
class Menu_Customizer_Render {

    use MenuCustomizerStructureTasks;
    use MenuCustomizerStructureSortTasks;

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
    public function __construct( ?Menu_Customizer_Options $options = null ) {
        $this->options = $options ?: new Menu_Customizer_Options();
    }

    /**
     * Customize admin bar
     *
     * @global array $wp_admin_bar
     * @return void
     */
    public function customize_admin_bar(): void {
        global $wp_admin_bar;

        $settings = $this->options->get_settings();

        if ( ! isset( $wp_admin_bar ) || ! is_object( $wp_admin_bar ) ) {
            return;
        }

        // Customize admin bar items based on settings
        if ( isset( $settings['admin_bar_items'] ) && is_array( $settings['admin_bar_items'] ) ) {
            foreach ( $settings['admin_bar_items'] as $item_id => $item_settings ) {
                if ( ! is_string( $item_id ) || '' === $item_id || ! is_array( $item_settings ) ) {
                    continue;
                }

                // Hide admin bar item
                if ( isset( $item_settings['hidden'] ) && $item_settings['hidden'] ) {
                    if ( method_exists( $wp_admin_bar, 'remove_node' ) ) {
                        $wp_admin_bar->remove_node( $item_id );
                    }

                    // 已移除的节点不能再 add_node，否则会以仅含 id/title 的空节点重新出现。
                    continue;
                }

                // Customize admin bar item title
                if ( isset( $item_settings['title'] ) && is_scalar( $item_settings['title'] ) && '' !== (string) $item_settings['title'] ) {
                    if ( method_exists( $wp_admin_bar, 'add_node' ) ) {
                        $wp_admin_bar->add_node(
                            array(
                                'id'    => $item_id,
                                'title' => $item_settings['title'],
                            )
                        );
                    }
                }
            }
        }
    }

    /**
     * Get admin bar structure
     *
     * @return array
     * @global array $wp_admin_bar
     */
    public function get_admin_bar_structure(): array {
        global $wp_admin_bar;

        $structure = array();

        if ( ! isset( $wp_admin_bar ) || ! is_object( $wp_admin_bar ) || ! isset( $wp_admin_bar->nodes ) ) {
            return $structure;
        }

        foreach ( $wp_admin_bar->nodes as $node ) {
            $structure[] = array(
                'id'     => $node->id,
                'title'  => isset( $node->title ) ? $node->title : '',
                'parent' => isset( $node->parent ) ? $node->parent : '',
                'href'   => isset( $node->href ) ? $node->href : '',
            );
        }

        return $structure;
    }

    /**
     * Export menu customizer settings
     *
     * @return array
     */
    public function export_settings(): array {
        $settings = $this->options->get_settings();

        // Build the export data
        $export_data = array(
            'menu_items'      => isset( $settings['menu_items'] ) ? $settings['menu_items'] : array(),
            'submenu_items'   => isset( $settings['submenu_items'] ) ? $settings['submenu_items'] : array(),
            'submenu_order'   => isset( $settings['submenu_order'] ) ? $settings['submenu_order'] : array(),
            'admin_bar_items' => isset( $settings['admin_bar_items'] ) ? $settings['admin_bar_items'] : array(),
            'menu_order'      => isset( $settings['menu_order'] ) ? $settings['menu_order'] : array(),
            'menu_groups'     => isset( $settings['menu_groups'] ) ? $settings['menu_groups'] : array(),
        );

        return $export_data;
    }

    /**
     * Import menu customizer settings
     *
     * @param array $import_data 参数说明.
     * @return bool
     */
    public function import_settings( array $import_data ): bool {
        // Validate import data
        if ( empty( $import_data ) || ! is_array( $import_data ) ) {
            return false;
        }

        $current_settings = $this->options->get_settings();

        // Merge imported settings
        $merged_settings = array_merge( $current_settings, $import_data );

        // Save settings
        return $this->options->save_settings( $merged_settings );
    }
}
