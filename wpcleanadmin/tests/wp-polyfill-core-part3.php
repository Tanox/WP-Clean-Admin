<?php
/**
 * Wp-polyfill-core.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 3 部分：Transient）。
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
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
