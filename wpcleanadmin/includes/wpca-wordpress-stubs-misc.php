<?php
/**
 * wpca-wordpress-stubs-misc.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 4 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.9.21
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'wp_schedule_event' ) ) {
    function wp_schedule_event( $timestamp, $recurrence, $hook, $args = array() ) {
        return false;
    }
}

if ( ! function_exists( 'wp_cache_flush' ) ) {
    function wp_cache_flush() {
        return false;
    }
}

if ( ! function_exists( 'get_num_queries' ) ) {
    function get_num_queries() {
        return 0;
    }
}

if ( ! function_exists( 'timer_stop' ) ) {
    function timer_stop( $echo = 0, $precision = 3 ) {
        return 0.0;
    }
}

if ( ! function_exists( 'wp_remote_get' ) ) {
    function wp_remote_get( $url, $args = array() ) {
        return array();
    }
}

if ( ! function_exists( 'is_wp_error' ) ) {
    function is_wp_error( $thing ) {
        return false;
    }
}

if ( ! function_exists( 'wp_remote_retrieve_response_code' ) ) {
    function wp_remote_retrieve_response_code( $response ) {
        return 200;
    }
}

if ( ! function_exists( 'wp_remote_retrieve_body' ) ) {
    function wp_remote_retrieve_body( $response ) {
        return '';
    }
}

if ( ! function_exists( 'wp_upload_dir' ) ) {
    function wp_upload_dir( $time = null, $create = true ) {
        return array();
    }
}

if ( ! function_exists( 'includes_url' ) ) {
    function includes_url( $path = '' ) {
        return '';
    }
}

if ( ! function_exists( 'wp_cache_get' ) ) {
    function wp_cache_get( $key, $group = '', $force = false, &$found = null ) {
        return false;
    }
}

if ( ! function_exists( 'opcache_get_status' ) ) {
    function opcache_get_status( $force = false ) {
        return false;
    }
}

if ( ! function_exists( 'opcache_reset' ) ) {
    function opcache_reset() {
        return false;
    }
}

if ( ! function_exists( 'set_transient' ) ) {
    function set_transient( $transient, $value, $expiration = 0 ) {
        return false;
    }
}

if ( ! function_exists( 'get_transient' ) ) {
    function get_transient( $transient ) {
        return false;
    }
}

if ( ! function_exists( 'is_ssl' ) ) {
    function is_ssl() {
        return false;
    }
}

if ( ! function_exists( 'wp_kses_post' ) ) {
    function wp_kses_post( $data ) {
        return '';
    }
}

if ( ! function_exists( 'sanitize_html_class' ) ) {
    function sanitize_html_class( $class ) {
        return '';
    }
}

if ( ! function_exists( 'update_user_meta' ) ) {
    function update_user_meta( $user_id, $meta_key, $meta_value ) {
        return false;
    }
}

if ( ! function_exists( 'get_user_meta' ) ) {
    function get_user_meta( $user_id, $meta_key = '', $single = false ) {
        return false;
    }
}

if ( ! function_exists( 'get_userdata' ) ) {
    function get_userdata( $user_id ) {
        return false;
    }
}

if ( ! function_exists( 'wp_login_url' ) ) {
    function wp_login_url( $redirect = '', $force_reauth = false ) {
        return '';
    }
}

if ( ! function_exists( 'add_role' ) ) {
    function add_role( $role, $display_name, $capabilities = array() ) {
        return null;
    }
}

if ( ! function_exists( 'get_role' ) ) {
    function get_role( $role ) {
        return null;
    }
}

if ( ! function_exists( 'remove_role' ) ) {
    function remove_role( $role ) {
        return false;
    }
}

if ( ! function_exists( 'wp_delete_comment' ) ) {
    function wp_delete_comment( $comment_id, $force_delete = false ) {
        return false;
    }
}

if ( ! function_exists( '_get_cron_array' ) ) {
    function _get_cron_array() {
        return array();
    }
}

if ( ! function_exists( 'wp_unschedule_event' ) ) {
    function wp_unschedule_event( $timestamp, $hook, $args = array() ) {
        return false;
    }
}

