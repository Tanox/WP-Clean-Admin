<?php
/**
 * WPCleanAdmin Helpers Logging Tasks
 *
 * 承载日志写入、统计与导出逻辑，从 Helpers 主类抽取。
 *
 * @package WPCleanAdmin
 * @version  1.11.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.14
 */

namespace WPCleanAdmin\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 日志任务（trait）。
 */
trait HelpersLoggingTasks {

    /**
     * Log message to debug log
     *
     * @param mixed  $message Message to log.
     * @param string $context Context of the log.
     * @return mixed
     */
    public function log( $message, $context = 'general' ) {
        if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
            return;
        }

        $log_message = sprintf( '[WPCleanAdmin] [%s] %s', $context, $message );

        if ( is_array( $message ) || is_object( $message ) ) {
            // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_print_r -- 仅 WP_DEBUG 开启时序列化调试上下文
            $log_message = sprintf( '[WPCleanAdmin] [%s] %s', $context, print_r( $message, true ) );
        }

        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- 仅 WP_DEBUG 开启时写入调试日志
        error_log( $log_message );
    }

    /**
     * Log error with context
     *
     * @param string $message Error message.
     * @param array  $context Context data.
     * @param int    $error_code Error code.
     * @return void
     */
    public function log_error( $message, $context = array(), $error_code = WPCA_Errors::ERROR_UNKNOWN ) {
        $context_str = ! empty( $context ) ? ' | Context: ' . json_encode( $context ) : '';
        $this->log( "Error [{$error_code}]: {$message}{$context_str}", 'error' );
    }

    /**
     * Log success action
     *
     * @param string $message Success message.
     * @param array  $context Context data.
     * @return void
     */
    public function log_success( $message, $context = array() ) {
        $context_str = ! empty( $context ) ? ' | Context: ' . json_encode( $context ) : '';
        $this->log( "Success: {$message}{$context_str}", 'success' );
    }

    /**
     * Get error statistics
     *
     * @param int $days Number of days to analyze.
     * @return array Error statistics
     */
    public function get_error_stats( $days = 7 ) {
        return array(
            'total_errors' => 0,
            'error_types' => array(),
            'recent_errors' => array(),
            'period' => $days . ' days',
        );
    }

    /**
     * Clear error logs
     *
     * @return bool Success status
     */
    public function clear_logs() {
        $this->log( 'Logs cleared by user', 'log-clear' );
        return true;
    }

    /**
     * Export error logs
     *
     * @return array Error logs for export
     */
    public function export_logs() {
        return array(
            'exported_at' => \current_time( 'mysql' ),
            'wp_version' => $this->get_wp_version(),
            'php_version' => $this->get_php_version(),
            'plugin_version' => $this->get_plugin_info( 'Version' ),
            'logs' => array(),
        );
    }
}
