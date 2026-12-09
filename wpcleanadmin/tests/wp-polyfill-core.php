<?php
/**
 * Wp-polyfill-core.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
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
    /**
     * 执行 add_action。
     *
     * @param mixed $tag 参数说明.
     * @param mixed $cb 参数说明.
     * @param mixed $priority 参数说明.
     * @param mixed $accepted_args 参数说明.
     * @return mixed
     */
    function add_action( $tag, $cb = null, $priority = 10, $accepted_args = 1 ) {
        $GLOBALS['wpca_test_actions'][ $tag ][] = $cb;
        return true;
    }
}
if ( ! function_exists( 'add_filter' ) ) {
    /**
     * 执行 add_filter。
     *
     * @param mixed $tag 参数说明.
     * @param mixed $cb 参数说明.
     * @param mixed $priority 参数说明.
     * @param mixed $accepted_args 参数说明.
     * @return mixed
     */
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
    /**
     * 执行 remove_action。
     *
     * @param mixed $tag 参数说明.
     * @param mixed $cb 参数说明.
     * @param mixed $priority 参数说明.
     * @return mixed
     */
    function remove_action( $tag, $cb = null, $priority = 10 ) {
        return true;
    }
}
if ( ! function_exists( 'remove_filter' ) ) {
    /**
     * 执行 remove_filter。
     *
     * @param mixed $tag 参数说明.
     * @param mixed $cb 参数说明.
     * @param mixed $priority 参数说明.
     * @return mixed
     */
    function remove_filter( $tag, $cb = null, $priority = 10 ) {
        return true;
    }
}
if ( ! function_exists( 'remove_meta_box' ) ) {
    /**
     * 执行 remove_meta_box。
     *
     * @param mixed $id 参数说明.
     * @param mixed $screen 参数说明.
     * @param mixed $context 参数说明.
     * @return mixed
     */
    function remove_meta_box( $id, $screen, $context ) {
        return;
    }
}
if ( ! function_exists( 'get_transient' ) ) {
    /**
     * 执行 get_transient。
     *
     * 镜像 WordPress 语义：值存于选项 `_transient_<key>`，到期时间存于
     * `_transient_timeout_<key>`；已过期时删除并返回 false。
     * 生产代码中的「固定窗口」逻辑依赖读取 `_transient_timeout_<key>`，
     * 因此桩必须保持同样的选项布局。
     *
     * @param mixed $transient 参数说明.
     * @return mixed
     */
    function get_transient( $transient ) {
        $option_key = '_transient_' . $transient;
        $timeout    = (int) get_option( '_transient_timeout_' . $transient, 0 );

        if ( $timeout > 0 && $timeout <= time() ) {
            delete_option( $option_key );
            delete_option( '_transient_timeout_' . $transient );
            return false;
        }

        $value = get_option( $option_key, false );

        return ( false === $value ) ? false : $value;
    }
}
if ( ! function_exists( 'set_transient' ) ) {
    /**
     * 执行 set_transient。
     *
     * @param mixed $transient 参数说明.
     * @param mixed $value 参数说明.
     * @param mixed $expiration 参数说明.
     * @return mixed
     */
    function set_transient( $transient, $value, $expiration = 0 ) {
        update_option( '_transient_' . $transient, $value );

        if ( $expiration > 0 ) {
            update_option( '_transient_timeout_' . $transient, time() + (int) $expiration );
        } else {
            delete_option( '_transient_timeout_' . $transient );
        }

        return true;
    }
}
if ( ! function_exists( 'delete_transient' ) ) {
    /**
     * 执行 delete_transient。
     *
     * @param mixed $transient 参数说明.
     * @return mixed
     */
    function delete_transient( $transient ) {
        delete_option( '_transient_' . $transient );
        delete_option( '_transient_timeout_' . $transient );

        return true;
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
        unset( $GLOBALS['wpca_test_options'][ $option ] );
        return true;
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
        return htmlspecialchars( (string) $text, ENT_QUOTES );
    }
}
if ( ! function_exists( 'esc_textarea' ) ) {
    /**
     * 执行 esc_textarea。
     *
     * @param mixed $text 参数说明.
     * @return mixed
     */
    function esc_textarea( $text ) {
        return htmlspecialchars( (string) $text, ENT_QUOTES );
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
        $result = (string) $checked === (string) $current ? ' checked="checked"' : '';
        if ( $echo ) {
            echo $result; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 输出已按用途转义
        }
        return $result;
    }
}
if ( ! function_exists( 'selected' ) ) {
    /**
     * 执行 selected。
     *
     * @param mixed $selected 参数说明.
     * @param mixed $current 参数说明.
     * @param mixed $echo 参数说明.
     * @return mixed
     */
    function selected( $selected, $current = true, $echo = true ) {
        $result = (string) $selected === (string) $current ? ' selected="selected"' : '';
        if ( $echo ) {
            echo $result; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 输出已按用途转义
        }
        return $result;
    }
}
