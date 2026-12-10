<?php
/**
 * Wpak-wordpress-stubs-misc.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.11.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'wp_schedule_event' ) ) {
    /**
     * 执行 wp_schedule_event。
     *
     * @param mixed $timestamp 参数说明.
     * @param mixed $recurrence 参数说明.
     * @param mixed $hook 参数说明.
     * @param mixed $args 参数说明.
     * @return mixed
     */
    function wp_schedule_event( $timestamp, $recurrence, $hook, $args = array() ) {
        return false;
    }
}
if ( ! function_exists( 'wp_cache_flush' ) ) {
    /**
     * 执行 wp_cache_flush。
     *
     * @return mixed
     */
    function wp_cache_flush() {
        return false;
    }
}
if ( ! function_exists( 'get_num_queries' ) ) {
    /**
     * 执行 get_num_queries。
     *
     * @return mixed
     */
    function get_num_queries() {
        return 0;
    }
}
if ( ! function_exists( 'timer_stop' ) ) {
    /**
     * 执行 timer_stop。
     *
     * @param mixed $echo 参数说明.
     * @param mixed $precision 参数说明.
     * @return mixed
     */
    function timer_stop( $echo = 0, $precision = 3 ) {
        return 0.0;
    }
}
if ( ! function_exists( 'wp_remote_get' ) ) {
    /**
     * 执行 wp_remote_get。
     *
     * @param mixed $url 参数说明.
     * @param mixed $args 参数说明.
     * @return mixed
     */
    function wp_remote_get( $url, $args = array() ) {
        return array();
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
        return false;
    }
}
if ( ! function_exists( 'wp_remote_retrieve_response_code' ) ) {
    /**
     * 执行 wp_remote_retrieve_response_code。
     *
     * @param mixed $response 参数说明.
     * @return mixed
     */
    function wp_remote_retrieve_response_code( $response ) {
        return 200;
    }
}
if ( ! function_exists( 'wp_remote_retrieve_body' ) ) {
    /**
     * 执行 wp_remote_retrieve_body。
     *
     * @param mixed $response 参数说明.
     * @return mixed
     */
    function wp_remote_retrieve_body( $response ) {
        return '';
    }
}
if ( ! function_exists( 'wp_upload_dir' ) ) {
    /**
     * 执行 wp_upload_dir。
     *
     * @param mixed $time 参数说明.
     * @param mixed $create 参数说明.
     * @return mixed
     */
    function wp_upload_dir( $time = null, $create = true ) {
        return array();
    }
}
if ( ! function_exists( 'includes_url' ) ) {
    /**
     * 执行 includes_url。
     *
     * @param mixed $path 参数说明.
     * @return mixed
     */
    function includes_url( $path = '' ) {
        return '';
    }
}
if ( ! function_exists( 'wp_cache_get' ) ) {
    /**
     * 执行 wp_cache_get。
     *
     * @param mixed $key 参数说明.
     * @param mixed $group 参数说明.
     * @param mixed $force 参数说明.
     * @param mixed $found 参数说明.
     * @return mixed
     */
    function wp_cache_get( $key, $group = '', $force = false, &$found = null ) {
        return false;
    }
}
if ( ! function_exists( 'opcache_get_status' ) ) {
    /**
     * 执行 opcache_get_status。
     *
     * @param mixed $force 参数说明.
     * @return mixed
     */
    function opcache_get_status( $force = false ) {
        return false;
    }
}
if ( ! function_exists( 'opcache_reset' ) ) {
    /**
     * 执行 opcache_reset。
     *
     * @return mixed
     */
    function opcache_reset() {
        return false;
    }
}
if ( ! function_exists( 'set_transient' ) ) {
    /**
     * 执行 set_transient。
     *
     * @param mixed $transient 参数说明.
     * @param mixed $value 参数说明.
     * @param mixed $expiration 参数说明.
     * @return mixed
     */
    function set_transient( $transient, $value, $expiration = 0 ) {
        return false;
    }
}
if ( ! function_exists( 'get_transient' ) ) {
    /**
     * 执行 get_transient。
     *
     * @param mixed $transient 参数说明.
     * @return mixed
     */
    function get_transient( $transient ) {
        return false;
    }
}
