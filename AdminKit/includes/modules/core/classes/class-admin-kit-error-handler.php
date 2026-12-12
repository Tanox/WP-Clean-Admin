<?php
/**
 * AdminKit Error Handler
 *
 * @package AdminKit\Modules\Core\Classes
 * @version 3.1.0
 * @author Tanox
 * @since 1.8.0
 */

namespace AdminKit\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-error-levels.php';
require_once __DIR__ . '/class-admin-kit-file-logger.php';
require_once __DIR__ . '/class-admin-kit-error-config.php';
require_once __DIR__ . '/class-admin-kit-error-handler-handling-tasks.php';
require_once __DIR__ . '/class-admin-kit-error-handler-logging-tasks.php';

use AdminKit\Modules\Core\Classes\Error_Levels;
use AdminKit\Modules\Core\Classes\File_Logger;
use AdminKit\Modules\Core\Classes\Error_Config;

/**
 * Error handler class
 */
class Error_Handler {
    use Error_Levels;
    use ErrorHandlingTasks;
    use ErrorLoggingTasks;

    /**
     * Singleton instance
     *
     * @var Error_Handler
     */
    private static $instance = null;

    /**
     * 注册状态标记（避免重复注册全局处理器）
     *
     * @var bool
     */
    private static $registered = false;

    /**
     * 文件日志器
     *
     * @var File_Logger
     */
    private $file_logger;

    /**
     * 错误日志配置器
     *
     * @var Error_Config
     */
    private $config;

    /**
     * 插件接管前的错误处理器，用于链式调用，避免覆盖其它插件（如 Sentry）的处理器
     *
     * @var callable|null
     */
    private $previous_error_handler = null;

    /**
     * 插件接管前的异常处理器
     *
     * @var callable|null
     */
    private $previous_exception_handler = null;

    /**
     * 最近一次已记录错误的指纹，避免 shutdown 阶段重复记录同一条错误
     *
     * @var string
     */
    private $last_logged_error = '';

    /**
     * Get singleton instance
     *
     * @return Error_Handler
     */
    public static function getInstance() {
        if ( ! isset( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     *
     * @return void
     */
    private function __construct() {
        $this->file_logger = new File_Logger();
        $this->config      = new Error_Config();
        $this->init();
    }

    /**
     * Initialize error handler
     *
     * @return mixed
     */
    public function init() {
        if ( self::$registered ) {
            return;
        }
        self::$registered = true;

        // Set error handler
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- 插件诊断模块的核心实现，用于记录分级错误
        $this->previous_error_handler = \set_error_handler( array( $this, 'error_handler' ) );

        // Set exception handler
        $this->previous_exception_handler = \set_exception_handler( array( $this, 'exception_handler' ) );

        // Set shutdown function
        \register_shutdown_function( array( $this, 'shutdown_function' ) );

        // Get log level from settings
        $this->config->load_log_level();
    }
}
