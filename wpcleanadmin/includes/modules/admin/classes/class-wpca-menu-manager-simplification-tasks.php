<?php
/**
 * WPCleanAdmin Menu Manager Simplification Tasks
 *
 * 菜单简化/后台小工具清理/管理栏清理等逻辑方法，公开 API 不变。
 * 主类 `Menu_Manager` 通过 `use MenuManagerSimplificationTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.11.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Menu manager simplification tasks
 */
trait MenuManagerSimplificationTasks {

    /**
     * Remove dashboard widgets
     *
     * @return void
     */
    public function remove_dashboard_widgets() {
        // Remove default WordPress dashboard widgets
        if ( function_exists( '\remove_meta_box' ) ) {
            \remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );
            \remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
            \remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
            \remove_meta_box( 'dashboard_incoming_links', 'dashboard', 'normal' );
            \remove_meta_box( 'dashboard_plugins', 'dashboard', 'normal' );
            \remove_meta_box( 'dashboard_recent_drafts', 'dashboard', 'side' );
            \remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
            \remove_meta_box( 'dashboard_secondary', 'dashboard', 'side' );
            // WP 5.3+ 新增的默认挂件：快速草稿、站点健康、PHP 版本提示。
            \remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
            \remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' );
            \remove_meta_box( 'dashboard_php_nag', 'dashboard', 'normal' );
        }

        // Remove WordPress welcome panel
        if ( function_exists( '\remove_action' ) ) {
            \remove_action( 'welcome_panel', 'wp_welcome_panel' );
        }
    }

    /**
     * Clean admin bar
     *
     * @param \WP_Admin_Bar $wp_admin_bar Admin bar object.
     * @return void
     */
    public function clean_admin_bar( \WP_Admin_Bar $wp_admin_bar ): void {
        // Remove default WordPress admin bar items（wp-logo 由 remove_wp_logo_node() 单独处理）
        $wp_admin_bar->remove_node( 'about' );
        $wp_admin_bar->remove_node( 'wporg' );
        $wp_admin_bar->remove_node( 'documentation' );
        $wp_admin_bar->remove_node( 'support-forums' );
        $wp_admin_bar->remove_node( 'feedback' );
        $wp_admin_bar->remove_node( 'site-name' );
        $wp_admin_bar->remove_node( 'view-site' );
        $wp_admin_bar->remove_node( 'comments' );
        $wp_admin_bar->remove_node( 'new-content' );
        $wp_admin_bar->remove_node( 'w3tc' ); // W3 Total Cache
        $wp_admin_bar->remove_node( 'wpseo-menu' ); // Yoast SEO
    }

    /**
     * 隐藏后台工具栏中的 WordPress 徽标节点
     *
     * @param \WP_Admin_Bar $wp_admin_bar Admin bar object.
     * @return void
     */
    public function remove_wp_logo_node( \WP_Admin_Bar $wp_admin_bar ): void {
        $wp_admin_bar->remove_node( 'wp-logo' );
    }
}
