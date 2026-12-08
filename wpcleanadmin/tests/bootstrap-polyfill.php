<?php
/**
 * PHPUnit bootstrap 最小函数填充
 *
 * 从 bootstrap.php 按职责拆分，仅提供测试所需 WP 函数兜底。
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'sanitize_text_field' ) ) {
    /**
     * 执行 sanitize_text_field。
     *
     * @param mixed $value 参数说明.
     * @return mixed
     */
    function sanitize_text_field( $value ) {
        if ( ! is_string( $value ) ) {
            return $value;
        }
        // 去除 script/style 标签及其内容（等价 WP 行为）
        $value = preg_replace( '@<(script|style)[^>]*?>.*?</\1>@si', '', $value );
        $value = strip_tags( $value );
        return trim( $value );
    }
}

if ( ! function_exists( 'get_option' ) ) {
    /**
     * 执行 get_option。
     *
     * @param mixed $key 参数说明.
     * @param mixed $default 参数说明.
     * @return mixed
     */
    function get_option( $key = '', $default = false ) {
        return array_key_exists( $key, $GLOBALS['wpca_test_options'] )
            ? $GLOBALS['wpca_test_options'][ $key ]
            : $default;
    }
}

if ( ! function_exists( 'update_option' ) ) {
    /**
     * 执行 update_option。
     *
     * @param mixed $key 参数说明.
     * @param mixed $value 参数说明.
     * @return mixed
     */
    function update_option( $key = '', $value = '' ) {
        if ( array_key_exists( $key, $GLOBALS['wpca_test_options'] ) && $GLOBALS['wpca_test_options'][ $key ] === $value ) {
            // 与 WordPress 行为一致：值未变化时返回 false，供“未变更也算成功”的回归测试使用。
            return false;
        }

        $GLOBALS['wpca_test_options'][ $key ] = $value;
        return true;
    }
}

if ( ! function_exists( 'delete_option' ) ) {
    /**
     * 执行 delete_option。
     *
     * @param mixed $key 参数说明.
     * @return mixed
     */
    function delete_option( $key = '' ) {
        if ( ! array_key_exists( $key, $GLOBALS['wpca_test_options'] ) ) {
            return false;
        }

        unset( $GLOBALS['wpca_test_options'][ $key ] );
        return true;
    }
}

if ( ! isset( $GLOBALS['wpca_test_options'] ) ) {
    $GLOBALS['wpca_test_options'] = array();
}

if ( ! function_exists( 'sanitize_key' ) ) {
    /**
     * 执行 sanitize_key。
     *
     * @param mixed $key 参数说明.
     * @return mixed
     */
    function sanitize_key( $key ) {
        return is_string( $key ) ? strtolower( preg_replace( '/[^a-z0-9_\-]/', '', $key ) ) : $key;
    }
}

if ( ! function_exists( 'wp_verify_nonce' ) ) {
    /**
     * 执行 wp_verify_nonce。
     *
     * @param mixed $nonce 参数说明.
     * @param mixed $action 参数说明.
     * @return mixed
     */
    function wp_verify_nonce( $nonce, $action = '' ) {
        return false;
    }
}

if ( ! function_exists( 'current_user_can' ) ) {
    /**
     * 执行 current_user_can。
     *
     * @param mixed $capability 参数说明.
     * @return mixed
     */
    function current_user_can( $capability ) {
        return true;
    }
}

if ( ! function_exists( 'apply_filters' ) ) {
    /**
     * 执行 apply_filters。
     *
     * @param mixed $hook_name 参数说明.
     * @param mixed $value 参数说明.
     * @return mixed
     */
    function apply_filters( $hook_name, $value ) {
        return $value;
    }
}

if ( ! function_exists( 'wp_unslash' ) ) {
    /**
     * 执行 wp_unslash。
     *
     * @param mixed $value 参数说明.
     * @return mixed
     */
    function wp_unslash( $value ) {
        return is_string( $value ) ? stripslashes( $value ) : $value;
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
        return $text;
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
    function __( $text, $domain = '' ) {
        return $text;
    }
}

if ( ! function_exists( 'esc_html__' ) ) {
    /**
     * 执行 esc_html__。
     *
     * @param mixed $text 参数说明.
     * @param mixed $domain 参数说明.
     * @return mixed
     */
    function esc_html__( $text, $domain = '' ) {
        return $text;
    }
}
