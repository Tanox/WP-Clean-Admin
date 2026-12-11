<?php
/**
 * Wp-polyfill-admin.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package AdminKit
 * @version 1.10.2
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

if ( ! function_exists( 'wp_deregister_script' ) ) {
    /**
     * 注销脚本句柄（记录到全局，便于断言心跳禁用逻辑）。
     *
     * @param string $handle 脚本句柄.
     * @return bool
     */
    function wp_deregister_script( $handle ) {
        $GLOBALS['admin_kit_test_deregistered_scripts'][] = $handle;
        return true;
    }
}

if ( ! function_exists( 'wp_dequeue_script' ) ) {
    /**
     * 移出脚本队列（记录到全局，便于断言心跳禁用逻辑）。
     *
     * @param string $handle 脚本句柄.
     * @return void
     */
    function wp_dequeue_script( $handle ) {
        $GLOBALS['admin_kit_test_dequeued_scripts'][] = $handle;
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
        $GLOBALS['admin_kit_test_json'] = $response;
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
        return ! empty( $GLOBALS['admin_kit_test_logged_in'] );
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
