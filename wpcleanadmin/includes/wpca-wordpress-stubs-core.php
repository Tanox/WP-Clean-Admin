<?php
/**
 * wpca-wordpress-stubs-core.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.2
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

if ( ! function_exists( 'get_plugin_data' ) ) {
    /**
     * 执行 get_plugin_data。
     *
     * @param mixed $plugin_file 参数说明.
     * @return mixed
     */
    function get_plugin_data( $plugin_file ) {
        return array();
    }
}
if ( ! function_exists( 'wp_send_json' ) ) {
    /**
     * 执行 wp_send_json。
     *
     * @param mixed $response 参数说明.
     * @return mixed
     */
    function wp_send_json( $response ) {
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
    function wp_verify_nonce( $nonce, $action = -1 ) {
        return false;
    }
}
if ( ! function_exists( 'add_options_page' ) ) {
    /**
     * 执行 add_options_page。
     *
     * @param mixed $page_title 参数说明.
     * @param mixed $menu_title 参数说明.
     * @param mixed $capability 参数说明.
     * @param mixed $menu_slug 参数说明.
     * @param mixed $function 参数说明.
     * @param mixed $position 参数说明.
     * @return mixed
     */
    function add_options_page( $page_title, $menu_title, $capability, $menu_slug, $function = '', $position = null ) {
        return false;
    }
}
if ( ! function_exists( 'checked' ) ) {
    /**
     * 执行 checked。
     *
     * @param mixed $checked 参数说明.
     * @param mixed $current 参数说明.
     * @param mixed $echo 参数说明.
     * @return mixed
     */
    function checked( $checked, $current = true, $echo = true ) {
        return '';
    }
}
if ( ! function_exists( 'get_admin_page_title' ) ) {
    /**
     * 执行 get_admin_page_title。
     *
     * @return mixed
     */
    function get_admin_page_title() {
        return '';
    }
}
if ( ! function_exists( 'settings_fields' ) ) {
    /**
     * 执行 settings_fields。
     *
     * @param mixed $option_group 参数说明.
     * @return mixed
     */
    function settings_fields( $option_group ) {
    }
}
if ( ! function_exists( 'do_settings_sections' ) ) {
    /**
     * 执行 do_settings_sections。
     *
     * @param mixed $page 参数说明.
     * @return mixed
     */
    function do_settings_sections( $page ) {
    }
}
if ( ! function_exists( 'submit_button' ) ) {
    /**
     * 执行 submit_button。
     *
     * @param mixed $text 参数说明.
     * @param mixed $type 参数说明.
     * @param mixed $name 参数说明.
     * @param mixed $wrap 参数说明.
     * @param mixed $other_attributes 参数说明.
     * @return mixed
     */
    function submit_button( $text = null, $type = 'primary', $name = 'submit', $wrap = true, $other_attributes = array() ) {
        return '';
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
        return false;
    }
}
if ( ! function_exists( 'get_option' ) ) {
    /**
     * 执行 get_option。
     *
     * @param mixed $option 参数说明.
     * @param mixed $default 参数说明.
     * @return mixed
     */
    function get_option( $option, $default = false ) {
        return $default;
    }
}
if ( ! function_exists( 'update_option' ) ) {
    /**
     * 执行 update_option。
     *
     * @param mixed $option 参数说明.
     * @param mixed $value 参数说明.
     * @return mixed
     */
    function update_option( $option, $value ) {
        return false;
    }
}
if ( ! function_exists( 'delete_option' ) ) {
    /**
     * 执行 delete_option。
     *
     * @param mixed $option 参数说明.
     * @return mixed
     */
    function delete_option( $option ) {
        return false;
    }
}
