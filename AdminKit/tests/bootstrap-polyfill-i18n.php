<?php
/**
 * PHPUnit 翻译函数 polyfill
 *
 * 与 bootstrap-polyfill.php 分离，保持单文件不超过 200 行；
 * 由 tests/bootstrap.php 在 bootstrap-polyfill.php 之后加载。
 *
 * @package WPCleanAdmin
 * @version 1.11.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.11.0
 */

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
    function _n( $single, $plural, $number, $domain = '' ) {
        return ( 1 === (int) $number ) ? $single : $plural;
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
