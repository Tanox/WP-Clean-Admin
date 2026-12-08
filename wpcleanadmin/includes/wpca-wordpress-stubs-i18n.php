<?php
/**
 * wpca-wordpress-stubs-admin.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( '_x' ) ) {
    /**
     * 执行 _x。
     *
     * @param mixed $text 参数说明.
     * @param mixed $context 参数说明.
     * @param mixed $domain 参数说明.
     * @return mixed
     */
    function _x( $text, $context, $domain = 'default' ) {
        return $text;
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
        return $number === 1 ? $single : $plural;
    }
}
if ( ! function_exists( '_nx' ) ) {
    /**
     * 执行 _nx。
     *
     * @param mixed $single 参数说明.
     * @param mixed $plural 参数说明.
     * @param mixed $number 参数说明.
     * @param mixed $context 参数说明.
     * @param mixed $domain 参数说明.
     * @return mixed
     */
    function _nx( $single, $plural, $number, $context, $domain = 'default' ) {
        return $number === 1 ? $single : $plural;
    }
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
    /**
     * 执行 sanitize_text_field。
     *
     * @param mixed $str 参数说明.
     * @return mixed
     */
    function sanitize_text_field( $str ) {
        return '';
    }
}
if ( ! function_exists( 'sanitize_email' ) ) {
    /**
     * 执行 sanitize_email。
     *
     * @param mixed $email 参数说明.
     * @return mixed
     */
    function sanitize_email( $email ) {
        return '';
    }
}
if ( ! function_exists( 'esc_url' ) ) {
    /**
     * 执行 esc_url。
     *
     * @param mixed $url 参数说明.
     * @return mixed
     */
    function esc_url( $url ) {
        return '';
    }
}
if ( ! function_exists( 'esc_html' ) ) {
    /**
     * 执行 esc_html。
     *
     * @param mixed $text 参数说明.
     * @return mixed
     */
    function esc_html( $text ) {
        return '';
    }
}
if ( ! function_exists( 'esc_attr' ) ) {
    /**
     * 执行 esc_attr。
     *
     * @param mixed $text 参数说明.
     * @return mixed
     */
    function esc_attr( $text ) {
        return '';
    }
}
if ( ! function_exists( 'esc_js' ) ) {
    /**
     * 执行 esc_js。
     *
     * @param mixed $text 参数说明.
     * @return mixed
     */
    function esc_js( $text ) {
        return '';
    }
}
if ( ! function_exists( 'register_activation_hook' ) ) {
    /**
     * 执行 register_activation_hook。
     *
     * @param mixed $file 参数说明.
     * @param mixed $function 参数说明.
     * @return mixed
     */
    function register_activation_hook( $file, $function ) {
    }
}
if ( ! function_exists( 'register_deactivation_hook' ) ) {
    /**
     * 执行 register_deactivation_hook。
     *
     * @param mixed $file 参数说明.
     * @param mixed $function 参数说明.
     * @return mixed
     */
    function register_deactivation_hook( $file, $function ) {
    }
}
if ( ! function_exists( 'load_plugin_textdomain' ) ) {
    /**
     * 执行 load_plugin_textdomain。
     *
     * @param mixed $domain 参数说明.
     * @param mixed $abs_rel_path 参数说明.
     * @param mixed $plugin_rel_path 参数说明.
     * @return mixed
     */
    function load_plugin_textdomain( $domain, $abs_rel_path = false, $plugin_rel_path = false ) {
        return false;
    }
}
if ( ! function_exists( 'plugin_basename' ) ) {
    /**
     * 执行 plugin_basename。
     *
     * @param mixed $file 参数说明.
     * @return mixed
     */
    function plugin_basename( $file ) {
        return '';
    }
}
if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
    /**
     * 执行 is_plugin_active_for_network。
     *
     * @param mixed $plugin 参数说明.
     * @return mixed
     */
    function is_plugin_active_for_network( $plugin ) {
        return false;
    }
}
if ( ! function_exists( 'is_plugin_active' ) ) {
    /**
     * 执行 is_plugin_active。
     *
     * @param mixed $plugin 参数说明.
     * @return mixed
     */
    function is_plugin_active( $plugin ) {
        return false;
    }
}
