<?php
/**
 * Wp-polyfill-core.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! function_exists( 'sanitize_html_class' ) ) {
    /**
     * 执行 sanitize_html_class。
     *
     * @param mixed $class 参数说明.
     * @param mixed $fallback 参数说明.
     * @return mixed
     */
    function sanitize_html_class( $class, $fallback = '' ) {
        $sanitized = preg_replace( '/[^A-Za-z0-9\-_]/', '', (string) $class );
        return $sanitized !== '' ? $sanitized : $fallback;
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
        return $data;
    }
}
if ( ! function_exists( 'wp_get_current_user' ) ) {
    /**
     * 执行 wp_get_current_user。
     *
     * @return mixed
     */
    function wp_get_current_user() {
        $user               = new \stdClass();
        $user->ID           = 0;
        $user->roles        = array( 'administrator' );
        $user->display_name = 'Test User';
        return $user;
    }
}
if ( ! function_exists( 'wp_json_encode' ) ) {
    /**
     * 执行 wp_json_encode。
     *
     * @param mixed $data 参数说明.
     * @param mixed $flags 参数说明.
     * @return mixed
     */
    function wp_json_encode( $data, $flags = 0 ) {
        return json_encode( $data, $flags );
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
        if ( is_object( $args ) ) {
            $args = get_object_vars( $args );
        }
        if ( ! is_array( $args ) ) {
            wp_parse_str( (string) $args, $args );
        }
        return array_merge( (array) $defaults, (array) $args );
    }
}
if ( ! function_exists( 'wp_parse_str' ) ) {
    /**
     * 执行 wp_parse_str。
     *
     * @param mixed $string 参数说明.
     * @param mixed $array 参数说明.
     * @return mixed
     */
    function wp_parse_str( $string, &$array ) {
        parse_str( (string) $string, $out );
        $array = $out;
        return;
    }
}
if ( ! function_exists( 'get_user_by' ) ) {
    /**
     * 执行 get_user_by。
     *
     * @param mixed $field 参数说明.
     * @param mixed $value 参数说明.
     * @return mixed
     */
    function get_user_by( $field, $value ) {
        return false;
    }
}
if ( ! function_exists( 'user_can' ) ) {
    /**
     * 执行 user_can。
     *
     * @param mixed $user 参数说明.
     * @param mixed $capability 参数说明.
     * @return mixed
     */
    function user_can( $user, $capability ) {
        return true;
    }
}
if ( ! function_exists( 'wp_redirect' ) ) {
    /**
     * 执行 wp_redirect。
     *
     * @param mixed $location 参数说明.
     * @param mixed $status 参数说明.
     * @return mixed
     */
    function wp_redirect( $location, $status = 302 ) {
        return false;
    }
}

if ( ! function_exists( 'plugin_dir_url' ) ) {
    /**
     * 执行 plugin_dir_url。
     *
     * 返回固定测试前缀 + 传入目录路径，使「常量缺失时回退到 plugin_dir_url()」
     * 的分支可被单元测试覆盖。
     *
     * @param mixed $file 参数说明.
     * @return mixed
     */
    function plugin_dir_url( $file ) {
        $path = (string) $file;
        $path = rtrim( str_replace( '\\', '/', $path ), '/' );

        return 'https://example.test/wp-content/plugins/' . basename( $path ) . '/';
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
        return rtrim( str_replace( '\\', '/', (string) $file ), '/' ) . '/';
    }
}
