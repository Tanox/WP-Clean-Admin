<?php
/**
 * AdminKit Error Handler Handling Tasks
 *
 * PHP 错误/异常/停机回调处理，公开 API 不变。
 * 主类 `Error_Handler` 通过 `use ErrorHandlingTasks;` 组合。
 *
 * @package AdminKit\Modules\Core\Classes
 * @version 3.0.1
 * @author Tanox
 * @since 1.8.0
 */

namespace AdminKit\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Error handler handling tasks
 */
trait ErrorHandlingTasks {

    /**
     * Custom error handler
     *
     * @param int    $errno Error number.
     * @param string $errstr Error message.
     * @param string $errfile Error file.
     * @param int    $errline Error line.
     * @return bool
     */
    public function error_handler( int $errno, string $errstr, string $errfile, int $errline ): bool {
        // 日志写入本身失败可能再次触发 warning；用静态标记阻断递归。
        static $handling = false;

        if ( $handling ) {
            return false;
        }

        // @ 抑制的错误（error_reporting() 为 0）不记录、也不应拦截，
        // 否则文件系统探测等预期失败会污染插件日志。
        if ( 0 === ( \error_reporting() & $errno ) ) { // phpcs:ignore PluginCheck.CodeAnalysis.PHPErrorReporting.DirectErrorReportingCall,WordPress.PHP.DevelopmentFunctions.prevent_path_disclosure_error_reporting -- 读取当前错误报告掩码以识别 @ 抑制，不修改全局配置、不输出路径
            return false;
        }

        $handling = true;

        try {
            // Convert error number to log level
            $log_level = $this->get_log_level_from_errorno( $errno );

            $this->last_logged_error = $errfile . ':' . $errline . ':' . $errno;

            // Check if error should be logged
            if ( $this->config->should_log( $log_level ) ) {
                $error = array(
                    'type'    => 'error',
                    'level'   => $log_level,
                    'message' => $errstr,
                    'file'    => $errfile,
                    'line'    => $errline,
                    'time'    => \time(),
                );

                $this->log( $error );
            }

            // 链式调用插件接管前的处理器（如 Sentry / Query Monitor），
            // 避免 set_error_handler 覆盖其它插件的错误收集逻辑。
            if ( is_callable( $this->previous_error_handler ) ) {
                return (bool) \call_user_func( $this->previous_error_handler, $errno, $errstr, $errfile, $errline );
            }

            // Return false to let PHP handle the error normally
            return false;
        } finally {
            $handling = false;
        }
    }

    /**
     * Custom exception handler
     *
     * @param \Throwable $exception Exception object.
     * @return void
     */
    public function exception_handler( \Throwable $exception ) {
        $error = array(
            'type'    => 'exception',
            'level'   => 'error',
            'message' => $exception->getMessage(),
            'file'    => $exception->getFile(),
            'line'    => $exception->getLine(),
            'trace'   => $exception->getTrace(),
            'time'    => \time(),
        );

        $this->log( $error );

        // 链式调用插件接管前的异常处理器，保留其它插件（如错误监控）的处理行为。
        if ( is_callable( $this->previous_exception_handler ) ) {
            \call_user_func( $this->previous_exception_handler, $exception );
            return;
        }

        $is_cli = \defined( 'WP_CLI' ) && WP_CLI;
        $debug  = \defined( 'WP_DEBUG' ) && WP_DEBUG;

        if ( ! $is_cli && ! \headers_sent() ) {
            // 致命异常至少要返回 500，避免用户/监控看到“HTTP 200 空白页”。
            if ( function_exists( '\status_header' ) ) {
                \status_header( 500 );
            }

            if ( ! $debug ) {
                echo 'Internal Server Error';
            }
        }

        // Display error for debugging
        if ( $debug ) {
            echo '<pre>';
            echo \esc_html( 'Uncaught Exception: ' . $exception->getMessage() . ' in ' . $exception->getFile() . ':' . $exception->getLine() . '\n' );
            echo \esc_html( $exception->getTraceAsString() );
            echo '</pre>';
        }
    }

    /**
     * Shutdown function
     *
     * @return void
     */
    public function shutdown_function() {
        $error = \error_get_last();
        if ( $error === null ) {
            return;
        }

        // 只处理致命错误：普通 warning/notice 已由 error_handler 记录，
        // 若不筛选会在每次请求结束时重复写入同一条日志。
        $fatal_types = array( E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR );
        if ( ! in_array( $error['type'], $fatal_types, true ) ) {
            return;
        }

        $fingerprint = $error['file'] . ':' . $error['line'] . ':' . $error['type'];
        if ( '' !== $this->last_logged_error && $fingerprint === $this->last_logged_error ) {
            return;
        }

        $this->last_logged_error = $fingerprint;

        $this->log(
            array(
                'type'    => 'error',
                'level'   => $this->get_log_level_from_errorno( $error['type'] ),
                'message' => $error['message'],
                'file'    => $error['file'],
                'line'    => $error['line'],
                'time'    => \time(),
            )
        );
    }
}
