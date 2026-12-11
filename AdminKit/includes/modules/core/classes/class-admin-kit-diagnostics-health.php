<?php
/**
 * AdminKit Diagnostics Health
 *
 * 内置站点健康自检：按 `diagnostics.*` 设置运行检查并在后台显示通知。
 * `enable_diagnostics` 关闭时不注册任何钩子；`auto_run_diagnostics` 决定是否
 * 在后台加载时刷新报告（结果缓存 12 小时）；`show_warnings` 控制是否显示通知；
 * `severity_filter` 决定通知中呈现的最低严重级别。
 *
 * @package AdminKit\Modules\Core\Classes
 * @version 2.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

namespace AdminKit\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-diagnostics-health-checks-tasks.php';

/**
 * 站点健康诊断
 */
class Diagnostics_Health {

    use DiagnosticsHealthChecksTasks;

    /**
     * 报告缓存键
     */
    private const REPORT_KEY = 'admin_kit_health_report';

    /**
     * 缓存时长（12 小时）
     */
    private const REPORT_TTL = 43200;

    /**
     * 诊断设置
     *
     * @var array
     */
    private $settings = array();

    /**
     * 注册钩子（按设置开关门控）
     *
     * @return void
     */
    public function register(): void {
        if ( ! function_exists( '\add_action' ) ) {
            return;
        }

        $this->settings = $this->get_settings();

        if ( empty( $this->settings['enable_diagnostics'] ) ) {
            return;
        }

        \add_action( 'admin_init', array( $this, 'maybe_schedule_report' ) );

        if ( ! empty( $this->settings['show_warnings'] ) ) {
            \add_action( 'admin_notices', array( $this, 'render_notice' ) );
        }
    }

    /**
     * 读取诊断设置（缺省时回落到默认值）
     *
     * @return array
     */
    private function get_settings(): array {
        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings( 'diagnostics', array() ) : array();

        if ( ! is_array( $settings ) ) {
            $settings = array();
        }

        $defaults = array(
            'enable_diagnostics'   => 1,
            'auto_run_diagnostics' => 0,
            'show_warnings'        => 1,
            'severity_filter'      => 'all',
        );

        return array_merge( $defaults, $settings );
    }

    /**
     * 自动刷新健康报告（仅当开启 auto_run_diagnostics 且缓存为空）
     *
     * @return void
     */
    public function maybe_schedule_report(): void {
        if ( empty( $this->settings['auto_run_diagnostics'] ) || ! function_exists( '\get_transient' ) ) {
            return;
        }

        if ( false !== \get_transient( self::REPORT_KEY ) ) {
            return;
        }

        $this->store_report( $this->run_checks() );
    }

    /**
     * 在后台输出健康通知
     *
     * @return void
     */
    public function render_notice(): void {
        if ( function_exists( '\current_user_can' ) && ! \current_user_can( 'manage_options' ) ) {
            return;
        }

        // 仅在插件设置页展示：健康告警属「按情境」通知，避免全站常驻（Guideline 11）。
        if ( function_exists( '\admin_kit_is_settings_page' ) && ! \admin_kit_is_settings_page() ) {
            return;
        }

        $report = $this->get_report();
        $issues = $this->filter_by_severity( $report, (string) $this->settings['severity_filter'] );

        if ( empty( $issues ) ) {
            return;
        }

        $severity = isset( $issues[0]['severity'] ) ? (string) $issues[0]['severity'] : 'medium';
        $class    = ( 'critical' === $severity ) ? 'notice-error' : 'notice-warning';

        echo '<div class="notice ' . \esc_attr( $class ) . ' is-dismissible admin-kit-health-notice" id="admin-kit-health-notice">';
        echo '<p><strong>' . \esc_html( \__( 'Admin Kit health check', 'admin-kit' ) ) . '</strong></p><ul>';

        foreach ( $issues as $issue ) {
            echo '<li>' . \esc_html( isset( $issue['message'] ) ? (string) $issue['message'] : '' ) . '</li>';
        }

        echo '</ul>';

        // 给出解决入口，避免只报问题不给操作路径。
        $url = function_exists( '\admin_kit_get_settings_url' ) ? \admin_kit_get_settings_url( 'diagnostics' ) : '';
        if ( '' !== $url ) {
            echo '<p><a class="button" href="' . \esc_url( $url ) . '">' . \esc_html( \__( 'Diagnostics', 'admin-kit' ) ) . '</a></p>';
        }

        echo '</div>';
    }

    /**
     * 获取健康报告（优先读缓存，缺失时即时计算）
     *
     * @return array
     */
    private function get_report(): array {
        if ( function_exists( '\get_transient' ) ) {
            $cached = \get_transient( self::REPORT_KEY );
            if ( is_array( $cached ) ) {
                return $cached;
            }
        }

        $report = $this->run_checks();
        $this->store_report( $report );

        return $report;
    }

    /**
     * 写入报告缓存
     *
     * @param array $report 检查结果.
     * @return void
     */
    private function store_report( array $report ): void {
        if ( function_exists( '\set_transient' ) ) {
            \set_transient( self::REPORT_KEY, $report, self::REPORT_TTL );
        }
    }
}
