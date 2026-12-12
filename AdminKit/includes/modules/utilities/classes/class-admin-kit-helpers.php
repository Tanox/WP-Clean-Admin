<?php
/**
 * AdminKit Helpers Class
 *
 * @package AdminKit
 * @version  3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 引入拆分出的 Helpers trait
require_once __DIR__ . '/class-admin-kit-helpers-format-tasks.php';
require_once __DIR__ . '/class-admin-kit-helpers-error-tasks.php';
require_once __DIR__ . '/class-admin-kit-helpers-logging-tasks.php';
require_once __DIR__ . '/class-admin-kit-helpers-validation-tasks.php';

/**
 * Error codes for AdminKit plugin
 */
abstract class ADMIN_KIT_Errors {
    /**
     * 成员说明。
     *
     * @var int No error
     */
    const ERROR_NONE = 0;
    /**
     * 成员说明。
     *
     * @var int Database error
     */
    const ERROR_DATABASE = 1001;
    /**
     * 成员说明。
     *
     * @var int Permission denied
     */
    const ERROR_PERMISSION = 1002;
    /**
     * 成员说明。
     *
     * @var int Invalid input
     */
    const ERROR_INVALID_INPUT = 1003;
    /**
     * 成员说明。
     *
     * @var int File operation error
     */
    const ERROR_FILE_OPERATION = 1004;
    /**
     * 成员说明。
     *
     * @var int AJAX error
     */
    const ERROR_AJAX = 1005;
    /**
     * 成员说明。
     *
     * @var int Settings validation error
     */
    const ERROR_VALIDATION = 1006;
    /**
     * 成员说明。
     *
     * @var int Authentication error
     */
    const ERROR_AUTH = 1007;
    /**
     * 成员说明。
     *
     * @var int Unknown error
     */
    const ERROR_UNKNOWN = 9999;
}

/**
 * Helpers class
 */
class Helpers {

    use HelpersFormatTasks;
    use HelpersErrorTasks;
    use HelpersLoggingTasks;
    use HelpersValidationTasks;

    /**
     * Singleton instance
     *
     * @var Helpers
     */
    private static $instance;

    /**
     * Get singleton instance
     *
     * @return Helpers
     */
    public static function getInstance(): Helpers {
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
        // Empty constructor
    }

    /**
     * Sanitize array of data
     *
     * @param array $data Data to sanitize.
     * @return array Sanitized data
     */
    public function sanitize_array( $data ): array {
        if ( ! is_array( $data ) ) {
            return array();
        }

        foreach ( $data as &$value ) {
            if ( is_array( $value ) ) {
                $value = $this->sanitize_array( $value );
            } elseif ( is_string( $value ) ) {
                $value = \sanitize_text_field( $value );
            } elseif ( is_int( $value ) || is_float( $value ) || is_bool( $value ) ) {
                // 数值与布尔值保留原始类型，避免设置项被字符串化。
                $value = $value;
            } else {
                // null / 对象等非标量值不参与文本消毒，统一落为空串，避免 PHP 8.1+ 弃用警告。
                $value = '';
            }
        }

        // 断开引用：否则 $value 仍指向数组末元素，调用方复用同名变量时会被意外改写。
        unset( $value );

        return $data;
    }
}
