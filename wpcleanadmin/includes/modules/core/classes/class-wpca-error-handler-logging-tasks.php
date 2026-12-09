<?php
/**
 * WPCleanAdmin Error Handler Logging Tasks
 *
 * 错误日志写入与日志级别读写，公开 API 不变。
 * 主类 `Error_Handler` 通过 `use ErrorLoggingTasks;` 组合。
 *
 * @package WPCleanAdmin\Modules\Core\Classes
 * @version 1.11.1
 * @author Tanox
 * @since 1.8.0
 */

namespace WPCleanAdmin\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Error handler logging tasks
 */
trait ErrorLoggingTasks {

    /**
     * 防止日志写入失败时再次触发错误处理器造成递归
     *
     * @var bool
     */
    private $is_logging = false;

    /**
     * Log error
     *
     * @param array $error Error data.
     * @return mixed
     */
    public function log( array $error ) {
        if ( $this->is_logging ) {
            return;
        }

        $this->is_logging = true;

        try {
            // Log to WordPress debug log
            if ( \defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
                $message = sprintf(
                    '[Admin Clean Kit] %s: %s in %s:%d',
                    strtoupper( $error['level'] ),
                    $error['message'],
                    $error['file'],
                    $error['line']
                );

                if ( function_exists( 'error_log' ) ) {
                    // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- 仅在 WP_DEBUG_LOG 开启时同步写入 WordPress 调试日志
                    \error_log( $message );
                }
            }

            // Log to custom log file
            $this->file_logger->log_to_file( $error );
        } finally {
            $this->is_logging = false;
        }
    }

    /**
     * Log message
     *
     * @param string $message Message.
     * @param string $level Log level.
     * @param string $file File name.
     * @param int    $line Line number.
     * @return void
     */
    public function log_message( string $message, string $level = 'info', string $file = '', int $line = 0 ) {
        if ( empty( $file ) || $line === 0 ) {
            // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_debug_backtrace -- 未传 file/line 时回填调用位置，仅取 1 帧且忽略参数
            $backtrace = \debug_backtrace( DEBUG_BACKTRACE_IGNORE_ARGS, 1 );
            if ( isset( $backtrace[0] ) ) {
                $file = $backtrace[0]['file'] ?? '';
                $line = $backtrace[0]['line'] ?? 0;
            }
        }

        $error = array(
            'type'    => 'message',
            'level'   => $level,
            'message' => $message,
            'file'    => $file,
            'line'    => $line,
            'time'    => \time(),
        );

        $this->log( $error );
    }

    /**
     * Set log level
     *
     * @param string $log_level 参数说明.
     * @return void
     */
    public function set_log_level( string $log_level ) {
        $this->config->set_log_level( $log_level );
    }

    /**
     * Get log level
     *
     * @return string
     */
    public function get_log_level(): string {
        return $this->config->get_log_level();
    }
}
