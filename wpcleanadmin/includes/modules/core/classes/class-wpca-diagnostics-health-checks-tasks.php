<?php
/**
 * WPCleanAdmin Diagnostics Health Checks Tasks
 *
 * 站点健康检查项与严重级别筛选，从 `Diagnostics_Health` 主类抽取（§4.5 行数治理）。
 * 主类通过 `use DiagnosticsHealthChecksTasks;` 组合。
 *
 * @package WPCleanAdmin\Modules\Core\Classes
 * @version 1.11.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

namespace WPCleanAdmin\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Diagnostics health checks tasks
 */
trait DiagnosticsHealthChecksTasks {

    /**
     * 运行全部检查
     *
     * @return array 形如 array( array( 'id' =>, 'severity' =>, 'message' => ) )
     */
    public function run_checks(): array {
        $checks = array();

        if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
            $checks[] = $this->issue( 'php_version', 'critical', \__( 'PHP version is below the required 7.4.', 'admin-clean-kit' ) );
        }

        if ( function_exists( '\get_bloginfo' ) ) {
            $wp_version = (string) \get_bloginfo( 'version' );
            if ( '' !== $wp_version && version_compare( $wp_version, '5.0', '<' ) ) {
                $checks[] = $this->issue( 'wp_version', 'high', \__( 'WordPress version is below the supported 5.0.', 'admin-clean-kit' ) );
            }
        }

        if ( defined( 'WP_DEBUG' ) && WP_DEBUG && defined( 'WP_DEBUG_DISPLAY' ) && WP_DEBUG_DISPLAY ) {
            $checks[] = $this->issue( 'debug_display', 'medium', \__( 'Debug mode is displaying errors on screen; disable WP_DEBUG_DISPLAY in production.', 'admin-clean-kit' ) );
        }

        $security = function_exists( '\wpca_get_settings' ) ? \wpca_get_settings( 'security', array() ) : array();
        if ( is_array( $security ) && empty( $security['restrict_rest_api'] ) ) {
            $checks[] = $this->issue( 'rest_api_open', 'medium', \__( 'Anonymous REST API requests are allowed; enable the REST restriction in Security settings.', 'admin-clean-kit' ) );
        }

        $login = function_exists( '\wpca_get_settings' ) ? \wpca_get_settings( 'login', array() ) : array();
        if ( is_array( $login ) && ! empty( $login['login_captcha'] ) && ! function_exists( 'imagecreatetruecolor' ) ) {
            $checks[] = $this->issue( 'captcha_gd_missing', 'medium', \__( 'Login CAPTCHA is enabled but the GD extension is unavailable; CAPTCHA enforcement is skipped to avoid locking users out.', 'admin-clean-kit' ) );
        }

        if ( $this->is_xmlrpc_enabled() ) {
            $checks[] = $this->issue( 'xmlrpc_open', 'medium', \__( 'XML-RPC is enabled; disable it in Security settings unless a client depends on it.', 'admin-clean-kit' ) );
        }

        return $checks;
    }

    /**
     * 判断 XML-RPC 是否启用
     *
     * @return bool
     */
    private function is_xmlrpc_enabled(): bool {
        if ( function_exists( '\apply_filters' ) ) {
            // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- xmlrpc_enabled 为 WordPress 核心过滤器，不能改名
            return (bool) \apply_filters( 'xmlrpc_enabled', true );
        }

        return true;
    }

    /**
     * 构造单条检查结果
     *
     * @param string $id 检查标识.
     * @param string $severity 严重级别.
     * @param string $message 说明.
     * @return array
     */
    private function issue( string $id, string $severity, string $message ): array {
        return array(
            'id'       => $id,
            'severity' => $severity,
            'message'  => $message,
        );
    }

    /**
     * 按严重级别筛选（critical / high 兼容为阈值语义）
     *
     * @param array  $issues 检查结果.
     * @param string $filter all|critical|high|medium.
     * @return array
     */
    public function filter_by_severity( array $issues, string $filter ): array {
        $allowed = array(
            'all'      => array( 'critical', 'high', 'medium' ),
            'critical' => array( 'critical' ),
            'high'     => array( 'critical', 'high' ),
            'medium'   => array( 'critical', 'high', 'medium' ),
        );

        $levels = isset( $allowed[ $filter ] ) ? $allowed[ $filter ] : $allowed['all'];

        $result = array();
        foreach ( $issues as $issue ) {
            $severity = isset( $issue['severity'] ) ? (string) $issue['severity'] : '';
            if ( in_array( $severity, $levels, true ) ) {
                $result[] = $issue;
            }
        }

        return $result;
    }
}
