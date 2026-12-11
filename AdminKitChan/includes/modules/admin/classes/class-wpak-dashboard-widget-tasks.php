<?php
/**
 * WPCleanAdmin Dashboard Widget Tasks
 *
 * 仪表盘小部件注册/渲染与脚本样式入队，公开 API 不变。
 * 主类 `Dashboard` 通过 `use DashboardWidgetTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 2.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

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
        // 用户可在「常规」关闭该小部件；未注册即等于移除，符合 WP.org 指南要求。
        if ( function_exists( '\wpak_is_dashboard_widget_enabled' ) && ! \wpak_is_dashboard_widget_enabled() ) {
            return;
        }

        // Add WPAK dashboard widget
        if ( function_exists( '\wp_add_dashboard_widget' ) ) {
            \wp_add_dashboard_widget(
                'wpak_dashboard_widget',
                \__( 'Admin Kit Chan', 'admin-kit-chan' ),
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
        <div class="wpak-dashboard-widget" id="wpak-dashboard-widget">
            <h3><?php \esc_html_e( 'Dashboard Overview', 'admin-kit-chan' ); ?></h3>
            <div class="wpak-dashboard-stats" id="wpak-dashboard-stats" aria-busy="true">
                <div class="wpak-stat-item wpak-stat-skeleton">
                    <span class="wpak-stat-label"><?php \esc_html_e( 'Database Size', 'admin-kit-chan' ); ?></span>
                    <span class="wpak-stat-value" data-stat="database_size">&hellip;</span>
                </div>
                <div class="wpak-stat-item wpak-stat-skeleton">
                    <span class="wpak-stat-label"><?php \esc_html_e( 'Transients', 'admin-kit-chan' ); ?></span>
                    <span class="wpak-stat-value" data-stat="transients">&hellip;</span>
                </div>
                <div class="wpak-stat-item wpak-stat-skeleton">
                    <span class="wpak-stat-label"><?php \esc_html_e( 'Orphaned Postmeta', 'admin-kit-chan' ); ?></span>
                    <span class="wpak-stat-value" data-stat="orphaned_postmeta">&hellip;</span>
                </div>
                <div class="wpak-stat-item wpak-stat-skeleton">
                    <span class="wpak-stat-label"><?php \esc_html_e( 'Orphaned Termmeta', 'admin-kit-chan' ); ?></span>
                    <span class="wpak-stat-value" data-stat="orphaned_termmeta">&hellip;</span>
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

        // Enqueue dashboard CSS（组件令牌 + 统计卡片样式）
        if ( function_exists( '\wp_enqueue_style' ) ) {
            \wp_enqueue_style(
                'wpak-components',
                WPAK_PLUGIN_URL . 'assets/css/wpak-components.css',
                array(),
                WPAK_VERSION
            );
            \wp_enqueue_style(
                'wpak-dashboard-ui',
                WPAK_PLUGIN_URL . 'assets/css/wpak-admin.css',
                array( 'wpak-components' ),
                WPAK_VERSION
            );
        }

        // Enqueue dashboard JS
        if ( function_exists( '\wp_enqueue_script' ) ) {
            \wp_enqueue_script(
                'wpak-dashboard',
                WPAK_PLUGIN_URL . 'assets/js/wpak-dashboard.js',
                array( 'jquery' ),
                WPAK_VERSION,
                true
            );
        }

        // Localize script
        if ( function_exists( '\wp_localize_script' ) && function_exists( '\wp_create_nonce' ) && function_exists( '\admin_url' ) ) {
            \wp_localize_script(
                'wpak-dashboard',
                'wpak_dashboard_vars',
                array(
                    'ajax_url' => \admin_url( 'admin-ajax.php' ),
                    'nonce'    => \wp_create_nonce( 'wpak_ajax_nonce' ),
                )
            );
        }
    }
}
