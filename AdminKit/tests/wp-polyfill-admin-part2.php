<?php
/**
 * Wp-polyfill-admin-part2.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package AdminKit
 * @version 1.10.2
 */

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}


if ( ! class_exists( 'WP_Error' ) ) {
    /**
     * WP_Error 类。
     */
    class WP_Error {
        /**
         * 成员说明。
         *
         * @var mixed
         */
        protected $code;
        /**
         * 成员说明。
         *
         * @var mixed
         */
        protected $message;
        /**
         * 成员说明。
         *
         * @var mixed
         */
        protected $data;

        /**
         * 执行 __construct。
         *
         * @param mixed $code 参数说明.
         * @param mixed $message 参数说明.
         * @param mixed $data 参数说明.
         * @return void
         */
        public function __construct( $code = '', $message = '', $data = '' ) {
            $this->code    = $code;
            $this->message = $message;
            $this->data    = $data;
        }

        /**
         * 执行 get_error_code。
         *
         * @return mixed
         */
        public function get_error_code() {
            return $this->code;
        }

        /**
         * 执行 get_error_message。
         *
         * @return mixed
         */
        public function get_error_message() {
            return $this->message;
        }

        /**
         * 执行 get_error_data。
         *
         * @return mixed
         */
        public function get_error_data() {
            return $this->data;
        }
    }
}

if ( ! isset( $GLOBALS['admin_kit_test_json'] ) ) {
    $GLOBALS['admin_kit_test_json'] = null;
}

if ( ! function_exists( 'wp_send_json_error' ) ) {
    /**
     * 执行 wp_send_json_error。
     *
     * @param mixed $data 参数说明.
     * @param mixed $status_code 参数说明.
     * @return mixed
     */
    function wp_send_json_error( $data = null, $status_code = null ) {
        return;
    }
}

if ( ! function_exists( 'wp_send_json_success' ) ) {
    /**
     * 执行 wp_send_json_success。
     *
     * @param mixed $data 参数说明.
     * @param mixed $status_code 参数说明.
     * @return mixed
     */
    function wp_send_json_success( $data = null, $status_code = null ) {
        return;
    }
}
