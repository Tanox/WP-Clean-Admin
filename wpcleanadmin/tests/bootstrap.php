<?php
/**
 * PHPUnit bootstrap file
 *
 * 在非 WordPress 运行时提供最小 WP 函数 polyfill，并加载插件过程式
 * 核心函数，使单元测试（无需完整 WP 环境）可独立运行并验证插件逻辑。
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

// 提前定义 ABSPATH：阻止 autoloader 加载空白 IDE stub，并确保核心函数文件不 exit
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

// 守卫化全局 polyfill：兜底插件代码在 CLI 测试环境可能调用的 WP 函数
require_once __DIR__ . '/wp-polyfill.php';

// 默认设置唯一来源（激活钩子与设置校验共用，测试同样需要）
require_once dirname( __DIR__ ) . '/includes/wpca-default-settings.php';

// 定义插件核心常量（主插件文件在测试环境中不加载，故在此补齐）
if ( ! defined( 'WPCA_TEXT_DOMAIN' ) ) {
    define( 'WPCA_TEXT_DOMAIN', 'wp-clean-admin' );
}

// 最小 WordPress 函数 polyfill（仅覆盖测试所需，行为等价于 WP 核心）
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

// 加载 PSR-4 autoloader（ABSPATH 已定义，不会加载空白 IDE stub）
require_once dirname( __DIR__ ) . '/includes/autoload.php';

// 加载过程式核心函数（定义 wpca_get_settings / wpca_get_version 等）
require_once dirname( __DIR__ ) . '/includes/wpca-core-functions.php';
