<?php
/**
 * AdminKit Dashboard Widget Tasks
 *
 * 仪表盘小部件注册/渲染与脚本样式入队，公开 API 不变。
 * 主类 `Dashboard` 通过 `use DashboardWidgetTasks;` 组合。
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
 * Dashboard widget tasks
 */
trait DashboardWidgetTasks {

    /**
     * Register dashboard widgets
     *
     * @return void
     */
    public function register_dashboard_widgets() {
        // 统计数据端点要求 manage_options；无权限用户不注册小部件，避免永久骨架。
        if ( function_exists( '\current_user_can' ) && ! \current_user_can( 'manage_options' ) ) {
            return;
        }

        // 用户可在「常规」关闭该小部件；未注册即等于移除，符合 WP.org 指南要求。
        if ( function_exists( '\admin_kit_is_dashboard_widget_enabled' ) && ! \admin_kit_is_dashboard_widget_enabled() ) {
            return;
        }

        // Add Admin Kit dashboard widget
        if ( function_exists( '\wp_add_dashboard_widget' ) ) {
            \wp_add_dashboard_widget(
                'admin_kit_dashboard_widget',
                \__( 'Admin Kit', 'admin-kit' ),
                array( $this, 'render_dashboard_widget' )
            );
        }
    }

    /**
     * Render dashboard widget
     *
     * @return void
     */
    public function render_dashboard_widget() {
        // 首屏先输出骨架，统计数据由 AJAX 异步填充，避免重型查询阻塞仪表盘渲染。
        ?>
        <div class="admin-kit-dashboard-widget" id="admin-kit-dashboard-widget">
            <h3><?php \esc_html_e( 'Dashboard Overview', 'admin-kit' ); ?></h3>
            <div class="admin-kit-dashboard-stats" id="admin-kit-dashboard-stats" aria-busy="true">
                <div class="admin-kit-stat-item admin-kit-stat-skeleton">
                    <span class="admin-kit-stat-label"><?php \esc_html_e( 'Database Size', 'admin-kit' ); ?></span>
                    <span class="admin-kit-stat-value" data-stat="database_size">&hellip;</span>
                </div>
                <div class="admin-kit-stat-item admin-kit-stat-skeleton">
                    <span class="admin-kit-stat-label"><?php \esc_html_e( 'Transients', 'admin-kit' ); ?></span>
                    <span class="admin-kit-stat-value" data-stat="transients">&hellip;</span>
                </div>
                <div class="admin-kit-stat-item admin-kit-stat-skeleton">
                    <span class="admin-kit-stat-label"><?php \esc_html_e( 'Orphaned Postmeta', 'admin-kit' ); ?></span>
                    <span class="admin-kit-stat-value" data-stat="orphaned_postmeta">&hellip;</span>
                </div>
                <div class="admin-kit-stat-item admin-kit-stat-skeleton">
                    <span class="admin-kit-stat-label"><?php \esc_html_e( 'Orphaned Termmeta', 'admin-kit' ); ?></span>
                    <span class="admin-kit-stat-value" data-stat="orphaned_termmeta">&hellip;</span>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Enqueue dashboard scripts and styles
     *
     * @param string $hook Current admin page hook.
     * @return void
     */
    public function enqueue_dashboard_scripts( string $hook ): void {
        // Only enqueue on dashboard page
        if ( $hook !== 'index.php' ) {
            return;
        }

        if ( function_exists( '\current_user_can' ) && ! \current_user_can( 'manage_options' ) ) {
            return;
        }

        // Enqueue dashboard CSS（组件令牌 + 统计卡片样式）
        if ( function_exists( '\wp_enqueue_style' ) ) {
            \wp_enqueue_style(
                'admin-kit-components',
                ADMIN_KIT_PLUGIN_URL . 'assets/css/admin-kit-components.css',
                array(),
                ADMIN_KIT_VERSION
            );
            \wp_enqueue_style(
                'admin-kit-dashboard-ui',
                ADMIN_KIT_PLUGIN_URL . 'assets/css/admin-kit-admin.css',
                array( 'admin-kit-components' ),
                ADMIN_KIT_VERSION
            );
        }

        // Enqueue dashboard JS
        if ( function_exists( '\wp_enqueue_script' ) ) {
            \wp_enqueue_script(
                'admin-kit-dashboard',
                ADMIN_KIT_PLUGIN_URL . 'assets/js/admin-kit-dashboard.js',
                array( 'jquery' ),
                ADMIN_KIT_VERSION,
                true
            );
        }

        // Localize script
        if ( function_exists( '\wp_localize_script' ) && function_exists( '\wp_create_nonce' ) && function_exists( '\admin_url' ) ) {
            \wp_localize_script(
                'admin-kit-dashboard',
                'admin_kit_dashboard_vars',
                array(
                    'ajax_url' => \admin_url( 'admin-ajax.php' ),
                    'nonce'    => \wp_create_nonce( 'admin_kit_ajax_nonce' ),
                )
            );
        }
    }
}
