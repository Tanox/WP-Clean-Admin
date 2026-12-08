<?php
/**
 * wpca-wordpress-stubs-admin.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( '_x' ) ) {
    function _x( $text, $context, $domain = 'default' ) {
        return $text;
    }
}

if ( ! function_exists( '_n' ) ) {
    function _n( $single, $plural, $number, $domain = 'default' ) {
        return $number === 1 ? $single : $plural;
    }
}

if ( ! function_exists( '_nx' ) ) {
    function _nx( $single, $plural, $number, $context, $domain = 'default' ) {
        return $number === 1 ? $single : $plural;
    }
}

if ( ! function_exists( 'sanitize_text_field' ) ) {
    function sanitize_text_field( $str ) {
        return '';
    }
}

if ( ! function_exists( 'sanitize_email' ) ) {
    function sanitize_email( $email ) {
        return '';
    }
}

if ( ! function_exists( 'esc_url' ) ) {
    function esc_url( $url ) {
        return '';
    }
}

if ( ! function_exists( 'esc_html' ) ) {
    function esc_html( $text ) {
        return '';
    }
}

if ( ! function_exists( 'esc_attr' ) ) {
    function esc_attr( $text ) {
        return '';
    }
}

if ( ! function_exists( 'esc_js' ) ) {
    function esc_js( $text ) {
        return '';
    }
}

if ( ! function_exists( 'register_activation_hook' ) ) {
    function register_activation_hook( $file, $function ) {
    }
}

if ( ! function_exists( 'register_deactivation_hook' ) ) {
    function register_deactivation_hook( $file, $function ) {
    }
}

if ( ! function_exists( 'load_plugin_textdomain' ) ) {
    function load_plugin_textdomain( $domain, $abs_rel_path = false, $plugin_rel_path = false ) {
        return false;
    }
}

if ( ! function_exists( 'plugin_basename' ) ) {
    function plugin_basename( $file ) {
        return '';
    }
}

if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
    function is_plugin_active_for_network( $plugin ) {
        return false;
    }
}

if ( ! function_exists( 'is_plugin_active' ) ) {
    function is_plugin_active( $plugin ) {
        return false;
    }
}

if ( ! function_exists( 'wp_add_dashboard_widget' ) ) {
    function wp_add_dashboard_widget( $widget_id, $widget_name, $callback, $control_callback = null, $callback_args = null ) {
    }
}

if ( ! function_exists( 'remove_action' ) ) {
    function remove_action( $tag, $function_to_remove, $priority = 10 ) {
    }
}

if ( ! function_exists( 'remove_filter' ) ) {
    function remove_filter( $tag, $function_to_remove, $priority = 10 ) {
    }
}

if ( ! function_exists( 'remove_meta_box' ) ) {
    function remove_meta_box( $id, $screen, $context ) {
    }
}

if ( ! function_exists( 'wp_parse_args' ) ) {
    function wp_parse_args( $args, $defaults = array() ) {
        return array();
    }
}

if ( ! function_exists( 'wp_deregister_script' ) ) {
    function wp_deregister_script( $handle ) {
    }
}

if ( ! function_exists( 'wp_dequeue_script' ) ) {
    function wp_dequeue_script( $handle ) {
    }
}

if ( ! function_exists( 'wp_deregister_style' ) ) {
    function wp_deregister_style( $handle ) {
    }
}

if ( ! function_exists( 'wp_dequeue_style' ) ) {
    function wp_dequeue_style( $handle ) {
    }
}

if ( ! function_exists( 'wp_enqueue_style' ) ) {
    function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false, $media = 'all' ) {
    }
}

if ( ! function_exists( 'wp_mkdir_p' ) ) {
    function wp_mkdir_p( $path ) {
        return false;
    }
}

if ( ! function_exists( 'apply_filters' ) ) {
    function apply_filters( $tag, $value ) {
        return $value;
    }
}

if ( ! function_exists( 'do_action' ) ) {
    function do_action( $tag, ...$args ) {
    }
}

if ( ! function_exists( 'sanitize_key' ) ) {
    function sanitize_key( $key ) {
        return $key;
    }
}

if ( ! function_exists( 'current_time' ) ) {
    function current_time( $type = 'mysql', $gmt = false ) {
        return time();
    }
}

