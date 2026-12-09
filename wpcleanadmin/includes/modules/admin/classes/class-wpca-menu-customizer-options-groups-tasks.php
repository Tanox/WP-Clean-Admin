<?php
/**
 * WPCleanAdmin Menu Customizer Options Groups Tasks
 *
 * 菜单分组 CRUD 操作，从 Options 主类按 §4.5 拆分；公开 API 不变。
 * 主类 `Menu_Customizer_Options` 通过 `use MenuCustomizerOptionsGroupsTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.10.5
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.10.2
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 菜单分组 CRUD 任务
 */
trait MenuCustomizerOptionsGroupsTasks {

    /**
     * Create a new menu group
     *
     * @param string $group_id 参数说明.
     * @param string $group_name 参数说明.
     * @param array  $menu_items 参数说明.
     * @return bool
     */
    public function create_menu_group( $group_id, $group_name, $menu_items = array() ): bool {
        if ( empty( $group_id ) || empty( $group_name ) ) {
            return false;
        }

        $settings = $this->get_settings();

        if ( ! isset( $settings['menu_groups'] ) ) {
            $settings['menu_groups'] = array();
        }

        $settings['menu_groups'][ $group_id ] = array(
            'name'       => $group_name,
            'menu_items' => $menu_items,
            'enabled'    => true,
            'created_at' => gmdate( 'Y-m-d H:i:s' ),
        );

        return $this->save_settings( $settings );
    }

    /**
     * Delete a menu group
     *
     * @param string $group_id 参数说明.
     * @return bool
     */
    public function delete_menu_group( $group_id ): bool {
        if ( empty( $group_id ) ) {
            return false;
        }

        $settings = $this->get_settings();

        if ( isset( $settings['menu_groups'][ $group_id ] ) ) {
            unset( $settings['menu_groups'][ $group_id ] );
            return $this->save_settings( $settings );
        }

        return false;
    }

    /**
     * Update menu group settings
     *
     * @param string $group_id 参数说明.
     * @param array  $group_settings 参数说明.
     * @return bool
     */
    public function update_menu_group( $group_id, $group_settings ): bool {
        if ( empty( $group_id ) || empty( $group_settings ) ) {
            return false;
        }

        $settings = $this->get_settings();

        if ( isset( $settings['menu_groups'][ $group_id ] ) ) {
            $settings['menu_groups'][ $group_id ] = array_merge(
                $settings['menu_groups'][ $group_id ],
                $group_settings
            );
            return $this->save_settings( $settings );
        }

        return false;
    }

    /**
     * Get menu group settings
     *
     * @return array
     */
    public function get_menu_groups(): array {
        $settings = $this->get_settings();
        return isset( $settings['menu_groups'] ) ? $settings['menu_groups'] : array();
    }
}
