<?php
/**
 * AdminKit Login Style Enqueue Tasks
 *
 * 登录页头部 URL/标题、页脚与 Body class 过滤器，公开 API 不变。
 * 主类 `Login_Style` 通过 `use LoginStyleEnqueueTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Login style enqueue tasks
 */
trait LoginStyleEnqueueTasks {

    /**
     * Filter login header URL
     *
     * @param string $url 参数说明.
     * @return string
     */
    public function filter_login_header_url( $url ) {
        // Load settings
        $settings = \admin_kit_get_settings();

        // Change login header URL if custom URL is set
        if ( isset( $settings['login'] ) && isset( $settings['login']['login_header_url'] ) && ! empty( $settings['login']['login_header_url'] ) ) {
            return ( function_exists( 'esc_url' ) ? \esc_url( $settings['login']['login_header_url'] ) : $settings['login']['login_header_url'] );
        }

        return is_string( $url ) ? $url : '';
    }

    /**
     * Filter login header title
     *
     * @param string $title 参数说明.
     * @return string
     */
    public function filter_login_header_title( $title ) {
        // Load settings
        $settings = \admin_kit_get_settings();

        // Change login header title if custom title is set
        if ( isset( $settings['login'] ) && isset( $settings['login']['login_header_title'] ) && ! empty( $settings['login']['login_header_title'] ) ) {
            // 核心会在 title 属性中再次 esc_attr，这里只做纯文本清理，避免二次编码。
            return ( function_exists( 'sanitize_text_field' ) ? \sanitize_text_field( $settings['login']['login_header_title'] ) : $settings['login']['login_header_title'] );
        }

        return is_string( $title ) ? $title : '';
    }

    /**
     * Add login footer content
     *
     * @return void
     */
    public function add_login_footer_content(): void {
        // Load settings
        $settings = \admin_kit_get_settings();

        // Add custom footer content if set
        if ( isset( $settings['login'] ) && isset( $settings['login']['login_footer_content'] ) && ! empty( $settings['login']['login_footer_content'] ) ) {
            echo ( function_exists( '\wp_kses_post' ) ? \wp_kses_post( $settings['login']['login_footer_content'] ) : $settings['login']['login_footer_content'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WP 环境由 wp_kses_post 过滤可信 HTML，CLI 回退不参与线上输出
        }
    }

    /**
     * Filter login body class
     *
     * @param array $classes 参数说明.
     * @return array
     */
    public function filter_login_body_class( $classes ): array {
        // Load settings
        $settings = \admin_kit_get_settings();

        // Add custom body class if set
        if ( isset( $settings['login'] ) && isset( $settings['login']['login_body_class'] ) && ! empty( $settings['login']['login_body_class'] ) ) {
            $classes[] = ( function_exists( '\sanitize_html_class' ) ? \sanitize_html_class( $settings['login']['login_body_class'] ) : $settings['login']['login_body_class'] );
        }

        return $classes;
    }
}
