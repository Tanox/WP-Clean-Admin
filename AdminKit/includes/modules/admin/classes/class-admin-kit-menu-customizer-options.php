<?php
/**
 * AdminKit Menu Customizer Options
 *
 * 承载菜单定制设置的读写与分组 CRUD，从 Menu_Customizer 主类抽取。
 *
 * @package AdminKit
 * @version  3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-menu-customizer-options-groups-tasks.php';


/**
 * 菜单定制设置操作类
 */
class Menu_Customizer_Options {

    use MenuCustomizerOptionsGroupsTasks;

    const OPTION_KEY = 'admin_kit_menu_customizer_settings';

    /**
     * 请求内迁移标记
     *
     * @var bool
     */
    private static $legacy_migrated = false;

    /**
     * Get menu customizer settings
     *
     * @return array
     */
    public function get_settings(): array {
        $this->maybe_migrate_legacy();

        $settings = ( function_exists( '\get_option' ) ? \get_option( self::OPTION_KEY, array() ) : array() );
        if ( ! is_array( $settings ) ) {
            $settings = array();
        }

        $default_settings = array(
            'enabled'         => false,
            'menu_items'      => array(),
            'submenu_items'   => array(),
            'submenu_order'   => array(),
            'admin_bar_items' => array(),
            'menu_order'      => array(),
            'menu_groups'     => array(),
        );

        return ( function_exists( '\wp_parse_args' ) ? \wp_parse_args( $settings, $default_settings ) : array_merge( $default_settings, $settings ) );
    }

    /**
     * Save menu customizer settings
     *
     * @param array $settings 参数说明.
     * @return bool
     */
    public function save_settings( array $settings ): bool {
        if ( ! function_exists( '\update_option' ) ) {
            return false;
        }

        // 保留未提交的键，允许调用方只更新部分设置。
        $current  = $this->get_settings();
        $settings = array_merge( $current, $settings );

        if ( function_exists( '\get_option' ) && \get_option( self::OPTION_KEY, null ) === $settings ) {
            return true;
        }

        if ( \update_option( self::OPTION_KEY, $settings ) ) {
            return true;
        }

        // WordPress 在值未变化时返回 false；读回一致同样视为保存成功。
        return function_exists( '\get_option' ) && \get_option( self::OPTION_KEY, null ) === $settings;
    }

    /**
     * Reset menu customizer settings
     *
     * @return bool
     */
    public function reset_settings(): bool {
        if ( ! function_exists( '\delete_option' ) ) {
            return false;
        }

        // 选项本来就不存在时视为重置成功，避免首次点击“重置”返回失败。
        if ( function_exists( '\get_option' ) && false === \get_option( self::OPTION_KEY, false ) ) {
            return true;
        }

        return \delete_option( self::OPTION_KEY );
    }

    /**
     * 将旧版 admin_kit_settings 中的菜单定制数据迁移到独立 option。
     *
     * 仅在独立 option 不存在时写入，且不删除旧数据，避免影响其它读取 admin_kit_settings 的模块。
     *
     * @return void
     */
    private function maybe_migrate_legacy(): void {
        if ( self::$legacy_migrated || ! function_exists( '\get_option' ) || ! function_exists( '\update_option' ) ) {
            return;
        }
        self::$legacy_migrated = true;

        $legacy = \get_option( 'admin_kit_settings', array() );
        if ( ! is_array( $legacy ) || ! isset( $legacy['menu_customizer'] ) ) {
            return;
        }
        if ( false !== \get_option( self::OPTION_KEY, false ) ) {
            return;
        }

        // 兼容两种历史结构：设置位于 menu_customizer 子数组内，或旧版平铺在根上。
        $source   = is_array( $legacy['menu_customizer'] ) ? $legacy['menu_customizer'] : array();
        $migrated = array( 'enabled' => ! empty( $legacy['menu_customizer'] ) );

        foreach ( array( 'menu_items', 'submenu_items', 'submenu_order', 'admin_bar_items', 'menu_order', 'menu_groups' ) as $key ) {
            if ( array_key_exists( $key, $source ) ) {
                $migrated[ $key ] = $source[ $key ];
            } elseif ( array_key_exists( $key, $legacy ) ) {
                $migrated[ $key ] = $legacy[ $key ];
            }
        }

        \update_option( self::OPTION_KEY, $migrated );
    }
}
