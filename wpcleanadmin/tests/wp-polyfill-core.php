<?php
/**
 * wp-polyfill-core.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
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

if ( ! function_exists( 'add_action' ) ) {
    function add_action( $tag, $cb = null, $priority = 10, $accepted_args = 1 ) {
        $GLOBALS['wpca_test_actions'][ $tag ][] = $cb;
        return true;
    }
}

if ( ! function_exists( 'add_filter' ) ) {
    function add_filter( $tag, $cb = null, $priority = 10, $accepted_args = 1 ) {
        $GLOBALS['wpca_test_filters'][ $tag ][] = $cb;
        return true;
    }
}

if ( ! isset( $GLOBALS['wpca_test_actions'] ) ) {
    $GLOBALS['wpca_test_actions'] = array();
}
if ( ! isset( $GLOBALS['wpca_test_filters'] ) ) {
    $GLOBALS['wpca_test_filters'] = array();
}

if ( ! function_exists( 'remove_action' ) ) {
    function remove_action( $tag, $cb = null, $priority = 10 ) {
        return true;
    }
}

if ( ! function_exists( 'remove_filter' ) ) {
    function remove_filter( $tag, $cb = null, $priority = 10 ) {
        return true;
    }
}

if ( ! function_exists( 'remove_meta_box' ) ) {
    function remove_meta_box( $id, $screen, $context ) {
        return;
    }
}

if ( ! function_exists( 'get_transient' ) ) {
    function get_transient( $transient ) {
        return false;
    }
}

if ( ! function_exists( 'set_transient' ) ) {
    function set_transient( $transient, $value, $expiration = 0 ) {
        return true;
    }
}

if ( ! function_exists( 'delete_transient' ) ) {
    function delete_transient( $transient ) {
        return true;
    }
}

if ( ! function_exists( 'delete_option' ) ) {
    function delete_option( $option ) {
        unset( $GLOBALS['wpca_test_options'][ $option ] );
        return true;
    }
}

if ( ! function_exists( 'esc_attr' ) ) {
    function esc_attr( $text ) {
        return htmlspecialchars( (string) $text, ENT_QUOTES );
    }
}

if ( ! function_exists( 'esc_textarea' ) ) {
    function esc_textarea( $text ) {
        return htmlspecialchars( (string) $text, ENT_QUOTES );
    }
}

if ( ! function_exists( 'checked' ) ) {
    function checked( $checked, $current = true, $echo = true ) {
        $result = (string) $checked === (string) $current ? ' checked="checked"' : '';
        if ( $echo ) {
            echo $result;
        }
        return $result;
    }
}

if ( ! function_exists( 'selected' ) ) {
    function selected( $selected, $current = true, $echo = true ) {
        $result = (string) $selected === (string) $current ? ' selected="selected"' : '';
        if ( $echo ) {
            echo $result;
        }
        return $result;
    }
}

if ( ! function_exists( 'sanitize_html_class' ) ) {
    function sanitize_html_class( $class, $fallback = '' ) {
        $sanitized = preg_replace( '/[^A-Za-z0-9\-_]/', '', (string) $class );
        return $sanitized !== '' ? $sanitized : $fallback;
    }
}

if ( ! function_exists( 'wp_kses_post' ) ) {
    function wp_kses_post( $data ) {
        return $data;
    }
}

if ( ! function_exists( 'wp_get_current_user' ) ) {
    function wp_get_current_user() {
        $user = new \stdClass();
        $user->ID = 0;
        $user->roles = array( 'administrator' );
        $user->display_name = 'Test User';
        return $user;
    }
}

if ( ! function_exists( 'wp_json_encode' ) ) {
    function wp_json_encode( $data, $flags = 0 ) {
        return json_encode( $data, $flags );
    }
}

if ( ! function_exists( 'wp_parse_args' ) ) {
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
    function wp_parse_str( $string, &$array ) {
        parse_str( (string) $string, $out );
        $array = $out;
        return;
    }
}

if ( ! function_exists( 'get_user_by' ) ) {
    function get_user_by( $field, $value ) {
        return false;
    }
}

if ( ! function_exists( 'user_can' ) ) {
    function user_can( $user, $capability ) {
        return true;
    }
}

if ( ! function_exists( 'wp_redirect' ) ) {
    function wp_redirect( $location, $status = 302 ) {
        return false;
    }
}

