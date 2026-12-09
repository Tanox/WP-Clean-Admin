<?php
/**
 * Wpca-wordpress-stubs-misc.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.6
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'is_ssl' ) ) {
    /**
     * 执行 is_ssl。
     *
     * @return mixed
     */
    function is_ssl() {
        return false;
    }
}
if ( ! function_exists( 'wp_kses_post' ) ) {
    /**
     * 执行 wp_kses_post。
     *
     * @param mixed $data 参数说明.
     * @return mixed
     */
    function wp_kses_post( $data ) {
        return '';
    }
}
if ( ! function_exists( 'sanitize_html_class' ) ) {
    /**
     * 执行 sanitize_html_class。
     *
     * @param mixed $class 参数说明.
     * @return mixed
     */
    function sanitize_html_class( $class ) {
        return '';
    }
}
if ( ! function_exists( 'update_user_meta' ) ) {
    /**
     * 执行 update_user_meta。
     *
     * @param mixed $user_id 参数说明.
     * @param mixed $meta_key 参数说明.
     * @param mixed $meta_value 参数说明.
     * @return mixed
     */
    function update_user_meta( $user_id, $meta_key, $meta_value ) {
        return false;
    }
}
if ( ! function_exists( 'get_user_meta' ) ) {
    /**
     * 执行 get_user_meta。
     *
     * @param mixed $user_id 参数说明.
     * @param mixed $meta_key 参数说明.
     * @param mixed $single 参数说明.
     * @return mixed
     */
    function get_user_meta( $user_id, $meta_key = '', $single = false ) {
        return false;
    }
}
if ( ! function_exists( 'get_userdata' ) ) {
    /**
     * 执行 get_userdata。
     *
     * @param mixed $user_id 参数说明.
     * @return mixed
     */
    function get_userdata( $user_id ) {
        return false;
    }
}
if ( ! function_exists( 'wp_login_url' ) ) {
    /**
     * 执行 wp_login_url。
     *
     * @param mixed $redirect 参数说明.
     * @param mixed $force_reauth 参数说明.
     * @return mixed
     */
    function wp_login_url( $redirect = '', $force_reauth = false ) {
        return '';
    }
}
if ( ! function_exists( 'add_role' ) ) {
    /**
     * 执行 add_role。
     *
     * @param mixed $role 参数说明.
     * @param mixed $display_name 参数说明.
     * @param mixed $capabilities 参数说明.
     * @return mixed
     */
    function add_role( $role, $display_name, $capabilities = array() ) {
        return null;
    }
}
if ( ! function_exists( 'get_role' ) ) {
    /**
     * 执行 get_role。
     *
     * @param mixed $role 参数说明.
     * @return mixed
     */
    function get_role( $role ) {
        return null;
    }
}
if ( ! function_exists( 'remove_role' ) ) {
    /**
     * 执行 remove_role。
     *
     * @param mixed $role 参数说明.
     * @return mixed
     */
    function remove_role( $role ) {
        return false;
    }
}
if ( ! function_exists( 'wp_delete_comment' ) ) {
    /**
     * 执行 wp_delete_comment。
     *
     * @param mixed $comment_id 参数说明.
     * @param mixed $force_delete 参数说明.
     * @return mixed
     */
    function wp_delete_comment( $comment_id, $force_delete = false ) {
        return false;
    }
}
if ( ! function_exists( '_get_cron_array' ) ) {
    /**
     * 执行 _get_cron_array。
     *
     * @return mixed
     */
    function _get_cron_array() {
        return array();
    }
}
if ( ! function_exists( 'wp_unschedule_event' ) ) {
    /**
     * 执行 wp_unschedule_event。
     *
     * @param mixed $timestamp 参数说明.
     * @param mixed $hook 参数说明.
     * @param mixed $args 参数说明.
     * @return mixed
     */
    function wp_unschedule_event( $timestamp, $hook, $args = array() ) {
        return false;
    }
}
