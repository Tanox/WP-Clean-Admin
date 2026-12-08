<?php
/**
 * wp-polyfill-admin.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! function_exists( 'wp_enqueue_style' ) ) {
    /**
     * 执行 wp_enqueue_style。
     *
     * @param mixed $handle 参数说明.
     * @param mixed $src 参数说明.
     * @param mixed $deps 参数说明.
     * @param mixed $ver 参数说明.
     * @param mixed $media 参数说明.
     * @return mixed
     */
    function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false, $media = 'all' ) {
        return;
    }
}

if ( ! function_exists( 'wp_enqueue_script' ) ) {
    /**
     * 执行 wp_enqueue_script。
     *
     * @param mixed $handle 参数说明.
     * @param mixed $src 参数说明.
     * @param mixed $deps 参数说明.
     * @param mixed $ver 参数说明.
     * @param mixed $in_footer 参数说明.
     * @return mixed
     */
    function wp_enqueue_script( $handle, $src = '', $deps = array(), $ver = false, $in_footer = false ) {
        return;
    }
}

if ( ! function_exists( 'wp_localize_script' ) ) {
    /**
     * 执行 wp_localize_script。
     *
     * @param mixed $handle 参数说明.
     * @param mixed $object_name 参数说明.
     * @param mixed $l10n 参数说明.
     * @return mixed
     */
    function wp_localize_script( $handle, $object_name, $l10n ) {
        return true;
    }
}

if ( ! function_exists( 'wp_create_nonce' ) ) {
    /**
     * 执行 wp_create_nonce。
     *
     * @param mixed $action 参数说明.
     * @return mixed
     */
    function wp_create_nonce( $action = -1 ) {
        return 'test-nonce';
    }
}

if ( ! function_exists( 'wp_send_json' ) ) {
    /**
     * 执行 wp_send_json。
     *
     * @param mixed $response 参数说明.
     * @param mixed $status_code 参数说明.
     * @return mixed
     */
    function wp_send_json( $response, $status_code = null ) {
        $GLOBALS['wpca_test_json'] = $response;
        return;
    }
}

if ( ! function_exists( 'is_user_logged_in' ) ) {
    /**
     * 执行 is_user_logged_in。
     *
     * @return mixed
     */
    function is_user_logged_in() {
        return ! empty( $GLOBALS['wpca_test_logged_in'] );
    }
}

if ( ! function_exists( 'is_wp_error' ) ) {
    /**
     * 执行 is_wp_error。
     *
     * @param mixed $thing 参数说明.
     * @return mixed
     */
    function is_wp_error( $thing ) {
        return $thing instanceof WP_Error;
    }
}

if ( ! class_exists( 'WP_Error' ) ) {
    /**
     * WP_Error 类。
     */
    class WP_Error {
        protected $code;
        protected $message;
        protected $data;

        /**
         * 执行 __construct。
         *
         * @param mixed $code 参数说明.
         * @param mixed $message 参数说明.
         * @param mixed $data 参数说明.
         * @return mixed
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

if ( ! isset( $GLOBALS['wpca_test_json'] ) ) {
    $GLOBALS['wpca_test_json'] = null;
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
