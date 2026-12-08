<?php
/**
 * wpca-wordpress-stubs-data.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'add_submenu_page' ) ) {
    /**
     * 执行 add_submenu_page。
     *
     * @param mixed $parent_slug 参数说明.
     * @param mixed $page_title 参数说明.
     * @param mixed $menu_title 参数说明.
     * @param mixed $capability 参数说明.
     * @param mixed $menu_slug 参数说明.
     * @param mixed $function 参数说明.
     * @return mixed
     */
    function add_submenu_page( $parent_slug, $page_title, $menu_title, $capability, $menu_slug, $function = '' ) {
        return $menu_slug;
    }
}
if ( ! function_exists( 'override_function' ) ) {
    /**
     * 执行 override_function。
     *
     * @param mixed $function 参数说明.
     * @param mixed $callback 参数说明.
     * @return mixed
     */
    function override_function( $function, $callback ) {
        return false;
    }
}
if ( ! function_exists( 'runkit_function_redefine' ) ) {
    /**
     * 执行 runkit_function_redefine。
     *
     * @param mixed $function_name 参数说明.
     * @param mixed $argument_list 参数说明.
     * @param mixed $code 参数说明.
     * @return mixed
     */
    function runkit_function_redefine( $function_name, $argument_list, $code ) {
        return false;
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
        return '';
    }
}
if ( ! function_exists( 'size_format' ) ) {
    /**
     * 执行 size_format。
     *
     * @param mixed $bytes 参数说明.
     * @param mixed $decimals 参数说明.
     * @return mixed
     */
    function size_format( $bytes, $decimals = 0 ) {
        return '';
    }
}
if ( ! function_exists( 'get_locale' ) ) {
    /**
     * 执行 get_locale。
     *
     * @return mixed
     */
    function get_locale() {
        return 'en_US';
    }
}
if ( ! function_exists( 'is_multisite' ) ) {
    /**
     * 执行 is_multisite。
     *
     * @return mixed
     */
    function is_multisite() {
        return false;
    }
}
if ( ! function_exists( 'plugin_dir_path' ) ) {
    /**
     * 执行 plugin_dir_path。
     *
     * @param mixed $file 参数说明.
     * @return mixed
     */
    function plugin_dir_path( $file ) {
        return dirname( $file ) . '/';
    }
}
if ( ! function_exists( 'plugin_dir_url' ) ) {
    /**
     * 执行 plugin_dir_url。
     *
     * @param mixed $file 参数说明.
     * @return mixed
     */
    function plugin_dir_url( $file ) {
        return '';
    }
}
if ( ! function_exists( 'flush_rewrite_rules' ) ) {
    /**
     * 执行 flush_rewrite_rules。
     *
     * @param mixed $hard 参数说明.
     * @return mixed
     */
    function flush_rewrite_rules( $hard = true ) {
    }
}
if ( ! function_exists( 'get_bloginfo' ) ) {
    /**
     * 执行 get_bloginfo。
     *
     * @param mixed $show 参数说明.
     * @param mixed $filter 参数说明.
     * @return mixed
     */
    function get_bloginfo( $show = '', $filter = 'raw' ) {
        return '';
    }
}
if ( ! function_exists( 'get_admin_bar' ) ) {
    /**
     * 执行 get_admin_bar。
     *
     * @return mixed
     */
    function get_admin_bar() {
        return null;
    }
}
