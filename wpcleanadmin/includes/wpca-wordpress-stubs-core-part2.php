<?php
/**
 * Wpca-wordpress-stubs-core.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.11.1
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! defined( 'OBJECT' ) ) {
    define( 'OBJECT', 'OBJECT' );
}
if ( ! defined( 'OBJECT_K' ) ) {
    define( 'OBJECT_K', 'OBJECT_K' );
}
if ( ! defined( 'ARRAY_A' ) ) {
    define( 'ARRAY_A', 'ARRAY_A' );
}
if ( ! defined( 'ARRAY_N' ) ) {
    define( 'ARRAY_N', 'ARRAY_N' );
}

if ( ! defined( 'WP_DEBUG' ) ) {
    define( 'WP_DEBUG', false );
}
if ( ! defined( 'WP_DEBUG_LOG' ) ) {
    define( 'WP_DEBUG_LOG', false );
}
if ( ! defined( 'WP_DEBUG_DISPLAY' ) ) {
    define( 'WP_DEBUG_DISPLAY', true );
}

if ( ! function_exists( 'add_action' ) ) {
    /**
     * 执行 add_action。
     *
     * @param mixed $tag 参数说明.
     * @param mixed $function_to_add 参数说明.
     * @param mixed $priority 参数说明.
     * @param mixed $accepted_args 参数说明.
     * @return void
     */
    function add_action( $tag, $function_to_add, $priority = 10, $accepted_args = 1 ) {
    }
}
if ( ! function_exists( 'add_filter' ) ) {
    /**
     * 执行 add_filter。
     *
     * @param mixed $tag 参数说明.
     * @param mixed $function_to_add 参数说明.
     * @param mixed $priority 参数说明.
     * @param mixed $accepted_args 参数说明.
     * @return void
     */
    function add_filter( $tag, $function_to_add, $priority = 10, $accepted_args = 1 ) {
    }
}
if ( ! function_exists( 'register_setting' ) ) {
    /**
     * 执行 register_setting。
     *
     * @param mixed $option_group 参数说明.
     * @param mixed $option_name 参数说明.
     * @param mixed $args 参数说明.
     * @return void
     */
    function register_setting( $option_group, $option_name, $args = array() ) {
    }
}
if ( ! function_exists( 'add_settings_section' ) ) {
    /**
     * 执行 add_settings_section。
     *
     * @param mixed $id 参数说明.
     * @param mixed $title 参数说明.
     * @param mixed $callback 参数说明.
     * @param mixed $page 参数说明.
     * @return void
     */
    function add_settings_section( $id, $title, $callback, $page ) {
    }
}
if ( ! function_exists( 'add_settings_field' ) ) {
    /**
     * 执行 add_settings_field。
     *
     * @param mixed $id 参数说明.
     * @param mixed $title 参数说明.
     * @param mixed $callback 参数说明.
     * @param mixed $page 参数说明.
     * @param mixed $section 参数说明.
     * @param mixed $args 参数说明.
     * @return void
     */
    function add_settings_field( $id, $title, $callback, $page, $section = 'default', $args = array() ) {
    }
}
if ( ! function_exists( 'admin_url' ) ) {
    /**
     * 执行 admin_url。
     *
     * @param mixed $path 参数说明.
     * @param mixed $scheme 参数说明.
     * @return mixed
     */
    function admin_url( $path = '', $scheme = 'admin' ) {
        return '';
    }
}
if ( ! function_exists( 'home_url' ) ) {
    /**
     * 执行 home_url。
     *
     * @param mixed $path 参数说明.
     * @param mixed $scheme 参数说明.
     * @return mixed
     */
    function home_url( $path = '', $scheme = null ) {
        return '';
    }
}
if ( ! function_exists( 'site_url' ) ) {
    /**
     * 执行 site_url。
     *
     * @param mixed $path 参数说明.
     * @param mixed $scheme 参数说明.
     * @return mixed
     */
    function site_url( $path = '', $scheme = null ) {
        return '';
    }
}
if ( ! function_exists( 'add_query_arg' ) ) {
    /**
     * 执行 add_query_arg。
     *
     * @param mixed $key 参数说明.
     * @param mixed $value 参数说明.
     * @param mixed $url 参数说明.
     * @return mixed
     */
    function add_query_arg( $key, $value = '', $url = '' ) {
        return '';
    }
}
if ( ! function_exists( 'remove_query_arg' ) ) {
    /**
     * 执行 remove_query_arg。
     *
     * @param mixed $key 参数说明.
     * @param mixed $url 参数说明.
     * @return mixed
     */
    function remove_query_arg( $key, $url = '' ) {
        return '';
    }
}
if ( ! function_exists( '__' ) ) {
    /**
     * 执行 __。
     *
     * @param mixed $text 参数说明.
     * @param mixed $domain 参数说明.
     * @return mixed
     */
    function __( $text, $domain = 'default' ) {
        return $text;
    }
}
if ( ! function_exists( '_e' ) ) {
    /**
     * 执行 _e。
     *
     * @param mixed $text 参数说明.
     * @param mixed $domain 参数说明.
     * @return void
     */
    function _e( $text, $domain = 'default' ) {
    }
}
if ( ! function_exists( '_n' ) ) {
    /**
     * 执行 _n。
     *
     * @param mixed $single 参数说明.
     * @param mixed $plural 参数说明.
     * @param mixed $number 参数说明.
     * @param mixed $domain 参数说明.
     * @return mixed
     */
    function _n( $single, $plural, $number, $domain = 'default' ) {
        return ( 1 === (int) $number ) ? $single : $plural;
    }
}
