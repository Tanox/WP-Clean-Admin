<?php
/**
 * wpca-wordpress-stubs-part5.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! class_exists( 'WPCA_Errors' ) ) {
    /**
     * WPCA_Errors 类。
     */
    class WPCA_Errors {
        /**
         * 执行 add。
         *
         * @param mixed $code 参数说明.
         * @param mixed $message 参数说明.
         * @return mixed
         */
        public function add( $code, $message ) {
        }

        /**
         * 执行 get。
         *
         * @param mixed $code 参数说明.
         * @return mixed
         */
        public function get( $code = '' ) {
            return array();
        }

        /**
         * 执行 has。
         *
         * @param mixed $code 参数说明.
         * @return mixed
         */
        public function has( $code = '' ) {
            return false;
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
