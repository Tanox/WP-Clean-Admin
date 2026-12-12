<?php
/**
 * AdminKit-wordpress-stubs-part5.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package AdminKit
 * @version 3.0.1
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! class_exists( 'ADMIN_KIT_Errors' ) ) {
    /**
     * ADMIN_KIT_Errors 类。
     */
    class ADMIN_KIT_Errors {
        /**
         * 执行 add。
         *
         * @param mixed $code 参数说明.
         * @param mixed $message 参数说明.
         * @return void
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

if ( ! function_exists( 'wp_strip_all_tags' ) ) {
    /**
     * 执行 wp_strip_all_tags。
     *
     * @param mixed $text 参数说明.
     * @param mixed $remove_breaks 参数说明.
     * @return string
     */
    function wp_strip_all_tags( $text, $remove_breaks = false ) {
        return (string) $text;
    }
}
