<?php
/**
 * Wpca-wordpress-stubs-admin.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.11.0
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'wp_add_dashboard_widget' ) ) {
    /**
     * 执行 wp_add_dashboard_widget。
     *
     * @param mixed $widget_id 参数说明.
     * @param mixed $widget_name 参数说明.
     * @param mixed $callback 参数说明.
     * @param mixed $control_callback 参数说明.
     * @param mixed $callback_args 参数说明.
     * @return void
     */
    function wp_add_dashboard_widget( $widget_id, $widget_name, $callback, $control_callback = null, $callback_args = null ) {
    }
}
if ( ! function_exists( 'remove_action' ) ) {
    /**
     * 执行 remove_action。
     *
     * @param mixed $tag 参数说明.
     * @param mixed $function_to_remove 参数说明.
     * @param mixed $priority 参数说明.
     * @return void
     */
    function remove_action( $tag, $function_to_remove, $priority = 10 ) {
    }
}
if ( ! function_exists( 'remove_filter' ) ) {
    /**
     * 执行 remove_filter。
     *
     * @param mixed $tag 参数说明.
     * @param mixed $function_to_remove 参数说明.
     * @param mixed $priority 参数说明.
     * @return void
     */
    function remove_filter( $tag, $function_to_remove, $priority = 10 ) {
    }
}
if ( ! function_exists( 'remove_meta_box' ) ) {
    /**
     * 执行 remove_meta_box。
     *
     * @param mixed $id 参数说明.
     * @param mixed $screen 参数说明.
     * @param mixed $context 参数说明.
     * @return void
     */
    function remove_meta_box( $id, $screen, $context ) {
    }
}
if ( ! function_exists( 'wp_parse_args' ) ) {
    /**
     * 执行 wp_parse_args。
     *
     * @param mixed $args 参数说明.
     * @param mixed $defaults 参数说明.
     * @return mixed
     */
    function wp_parse_args( $args, $defaults = array() ) {
        return array();
    }
}
if ( ! function_exists( 'wp_deregister_script' ) ) {
    /**
     * 执行 wp_deregister_script。
     *
     * @param mixed $handle 参数说明.
     * @return void
     */
    function wp_deregister_script( $handle ) {
    }
}
if ( ! function_exists( 'wp_dequeue_script' ) ) {
    /**
     * 执行 wp_dequeue_script。
     *
     * @param mixed $handle 参数说明.
     * @return void
     */
    function wp_dequeue_script( $handle ) {
    }
}
if ( ! function_exists( 'wp_deregister_style' ) ) {
    /**
     * 执行 wp_deregister_style。
     *
     * @param mixed $handle 参数说明.
     * @return void
     */
    function wp_deregister_style( $handle ) {
    }
}
if ( ! function_exists( 'wp_dequeue_style' ) ) {
    /**
     * 执行 wp_dequeue_style。
     *
     * @param mixed $handle 参数说明.
     * @return void
     */
    function wp_dequeue_style( $handle ) {
    }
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
     * @return void
     */
    function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false, $media = 'all' ) {
    }
}
if ( ! function_exists( 'wp_mkdir_p' ) ) {
    /**
     * 执行 wp_mkdir_p。
     *
     * @param mixed $path 参数说明.
     * @return mixed
     */
    function wp_mkdir_p( $path ) {
        return false;
    }
}
if ( ! function_exists( 'wp_delete_file' ) ) {
    /**
     * 执行 wp_delete_file。
     *
     * @param mixed $file 参数说明.
     * @return bool
     */
    function wp_delete_file( $file ) {
        return true;
    }
}
if ( ! function_exists( 'apply_filters' ) ) {
    /**
     * 执行 apply_filters。
     *
     * @param mixed $tag 参数说明.
     * @param mixed $value 参数说明.
     * @return mixed
     */
    function apply_filters( $tag, $value ) {
        return $value;
    }
}
if ( ! function_exists( 'do_action' ) ) {
    /**
     * 执行 do_action。
     *
     * @param mixed $tag 参数说明.
     * @param mixed ...$args 参数说明.
     * @return void
     */
    function do_action( $tag, ...$args ) {
    }
}
if ( ! function_exists( 'sanitize_key' ) ) {
    /**
     * 执行 sanitize_key。
     *
     * @param mixed $key 参数说明.
     * @return mixed
     */
    function sanitize_key( $key ) {
        return $key;
    }
}
if ( ! function_exists( 'current_time' ) ) {
    /**
     * 执行 current_time。
     *
     * @param mixed $type 参数说明.
     * @param mixed $gmt 参数说明.
     * @return mixed
     */
    function current_time( $type = 'mysql', $gmt = false ) {
        return time();
    }
}
