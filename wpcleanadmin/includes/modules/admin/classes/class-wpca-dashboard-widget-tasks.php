<?php
/**
 * WPCleanAdmin Dashboard Widget Tasks
 *
 * 仪表盘小部件注册/渲染与脚本样式入队，公开 API 不变。
 * 主类 `Dashboard` 通过 `use DashboardWidgetTasks;` 组合。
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
 * Dashboard widget tasks
 */
trait DashboardWidgetTasks {

    /**
     * Register dashboard widgets
     *
     * @return void
     */
    public function register_dashboard_widgets() {
        // Add WPCA dashboard widget
        if ( function_exists( '\wp_add_dashboard_widget' ) ) {
            \wp_add_dashboard_widget(
                'wpca_dashboard_widget',
                \__( 'Admin Clean Kit', 'admin-clean-kit' ),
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
        <div class="wpca-dashboard-widget" id="wpca-dashboard-widget">
            <h3><?php \esc_html_e( 'Dashboard Overview', 'admin-clean-kit' ); ?></h3>
            <div class="wpca-dashboard-stats" id="wpca-dashboard-stats" aria-busy="true">
                <div class="wpca-stat-item wpca-stat-skeleton">
                    <span class="wpca-stat-label"><?php \esc_html_e( 'Database Size', 'admin-clean-kit' ); ?></span>
                    <span class="wpca-stat-value" data-stat="database_size">&hellip;</span>
                </div>
                <div class="wpca-stat-item wpca-stat-skeleton">
                    <span class="wpca-stat-label"><?php \esc_html_e( 'Transients', 'admin-clean-kit' ); ?></span>
                    <span class="wpca-stat-value" data-stat="transients">&hellip;</span>
                </div>
                <div class="wpca-stat-item wpca-stat-skeleton">
                    <span class="wpca-stat-label"><?php \esc_html_e( 'Orphaned Postmeta', 'admin-clean-kit' ); ?></span>
                    <span class="wpca-stat-value" data-stat="orphaned_postmeta">&hellip;</span>
                </div>
                <div class="wpca-stat-item wpca-stat-skeleton">
                    <span class="wpca-stat-label"><?php \esc_html_e( 'Orphaned Termmeta', 'admin-clean-kit' ); ?></span>
                    <span class="wpca-stat-value" data-stat="orphaned_termmeta">&hellip;</span>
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
                'wpca-components',
                WPCA_PLUGIN_URL . 'assets/css/wpca-components.css',
                array(),
                WPCA_VERSION
            );
            \wp_enqueue_style(
                'wpca-dashboard-ui',
                WPCA_PLUGIN_URL . 'assets/css/wpca-admin.css',
                array( 'wpca-components' ),
                WPCA_VERSION
            );
        }

        // Enqueue dashboard JS
        if ( function_exists( '\wp_enqueue_script' ) ) {
            \wp_enqueue_script(
                'wpca-dashboard',
                WPCA_PLUGIN_URL . 'assets/js/wpca-dashboard.js',
                array( 'jquery' ),
                WPCA_VERSION,
                true
            );
        }

        // Localize script
        if ( function_exists( '\wp_localize_script' ) && function_exists( '\wp_create_nonce' ) && function_exists( '\admin_url' ) ) {
            \wp_localize_script(
                'wpca-dashboard',
                'wpca_dashboard_vars',
                array(
                    'ajax_url' => \admin_url( 'admin-ajax.php' ),
                    'nonce'    => \wp_create_nonce( 'wpca_ajax_nonce' ),
                )
            );
        }
    }
}
