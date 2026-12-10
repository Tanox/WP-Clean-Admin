<?php
/**
 * Wpak-wordpress-stubs-data.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.11.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! class_exists( 'WP_Admin_Bar' ) ) {
    /**
     * WP_Admin_Bar 类。
     */
    class WP_Admin_Bar {
        /**
         * 执行 remove_node。
         *
         * @param mixed $id 参数说明.
         * @return void
         */
        public function remove_node( $id ) {
        }

        /**
         * 执行 get_node。
         *
         * @param mixed $id 参数说明.
         * @return mixed
         */
        public function get_node( $id ) {
            return null;
        }

        /**
         * 执行 add_node。
         *
         * @param mixed $node 参数说明.
         * @return void
         */
        public function add_node( $node ) {
        }

        /**
         * 执行 get_nodes。
         *
         * @return mixed
         */
        public function get_nodes() {
            return array();
        }
    }
}
if ( ! class_exists( 'WP_Error' ) ) {
    /**
     * WP_Error 类。
     */
    class WP_Error {
        /**
         * 执行 __construct。
         *
         * @param mixed $code 参数说明.
         * @param mixed $message 参数说明.
         * @param mixed $data 参数说明.
         * @return void
         */
        public function __construct( $code = '', $message = '', $data = '' ) {
        }

        /**
         * 执行 get_error_code。
         *
         * @return mixed
         */
        public function get_error_code() {
            return '';
        }

        /**
         * 执行 get_error_message。
         *
         * @param mixed $code 参数说明.
         * @return mixed
         */
        public function get_error_message( $code = '' ) {
            return '';
        }

        /**
         * 执行 get_error_messages。
         *
         * @param mixed $code 参数说明.
         * @return mixed
         */
        public function get_error_messages( $code = '' ) {
            return array();
        }
    }
}
if ( ! class_exists( 'wpdb' ) ) {
    /**
     * Wpdb 类。
     */
    class wpdb {
        /**
         * 成员说明。
         *
         * @var mixed
         */
        public $db_version;

        /**
         * 执行 db_version。
         *
         * @return mixed
         */
        public function db_version() {
            return '';
        }

        /**
         * 执行 query。
         *
         * @param mixed $query 参数说明.
         * @return mixed
         */
        public function query( $query ) {
            return false;
        }

        /**
         * 执行 get_results。
         *
         * @param mixed $query 参数说明.
         * @param mixed $output 参数说明.
         * @return mixed
         */
        public function get_results( $query, $output = OBJECT ) {
            return array();
        }

        /**
         * 执行 get_row。
         *
         * @param mixed $query 参数说明.
         * @param mixed $output 参数说明.
         * @param mixed $y 参数说明.
         * @return mixed
         */
        public function get_row( $query, $output = OBJECT, $y = 0 ) {
            return null;
        }

        /**
         * 执行 get_col。
         *
         * @param mixed $query 参数说明.
         * @param mixed $x 参数说明.
         * @return mixed
         */
        public function get_col( $query, $x = 0 ) {
            return array();
        }

        /**
         * 执行 get_var。
         *
         * @param mixed $query 参数说明.
         * @param mixed $x 参数说明.
         * @param mixed $y 参数说明.
         * @return mixed
         */
        public function get_var( $query, $x = 0, $y = 0 ) {
            return null;
        }

        /**
         * 执行 prepare。
         *
         * @param mixed $query 参数说明.
         * @param mixed ...$args 参数说明.
         * @return mixed
         */
        public function prepare( $query, ...$args ) {
            return $query;
        }
    }
}
