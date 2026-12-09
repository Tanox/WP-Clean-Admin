<?php
/**
 * Wpca-wordpress-stubs-data.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 3 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.7
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'is_user_logged_in' ) ) {
    /**
     * 执行 is_user_logged_in。
     *
     * @return mixed
     */
    function is_user_logged_in() {
        return false;
    }
}
if ( ! function_exists( 'wp_next_scheduled' ) ) {
    /**
     * 执行 wp_next_scheduled。
     *
     * @param mixed $hook 参数说明.
     * @param mixed $args 参数说明.
     * @return mixed
     */
    function wp_next_scheduled( $hook, $args = array() ) {
        return false;
    }
}
