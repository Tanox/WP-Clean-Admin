<?php
/**
 * WPCleanAdmin Security Hardening
 *
 * 承载版本号隐藏与 XML-RPC 关闭等「安全」分组开关的运行期实现。
 * 设置未开启时不注册任何钩子，保持 WordPress 默认行为。
 *
 * @package WPCleanAdmin\Modules\Core\Classes
 * @version 1.10.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

namespace WPCleanAdmin\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 安全加固类
 */
class Security_Hardening {

    /**
     * 按设置注册安全加固钩子
     *
     * @return void
     */
    public function register(): void {
        if ( ! function_exists( 'add_filter' ) ) {
            return;
        }

        $settings = function_exists( '\wpca_get_settings' ) ? \wpca_get_settings() : array();

        if ( ! empty( $settings['security']['hide_wp_version'] ) ) {
            // 移除 wp_head 中的 generator 标签，并清空 feed / 其它位置的生成器信息
            if ( function_exists( '\remove_action' ) ) {
                \remove_action( 'wp_head', 'wp_generator' );
            }
            \add_filter( 'the_generator', array( $this, 'filter_generator' ) );
        }

        if ( ! empty( $settings['security']['disable_xmlrpc'] ) ) {
            \add_filter( 'xmlrpc_enabled', '__return_false' );
            \add_filter( 'xmlrpc_methods', array( $this, 'filter_xmlrpc_methods' ) );
        }
    }

    /**
     * 过滤生成器字符串
     *
     * @param string $generator 生成器信息
     * @return string
     */
    public function filter_generator( $generator ): string {
        return '';
    }

    /**
     * 清空 XML-RPC 方法表，彻底关闭 XML-RPC 接口
     *
     * @param array $methods 已注册方法
     * @return array
     */
    public function filter_xmlrpc_methods( $methods ): array {
        return array();
    }
}
