<?php
/**
 * WPCleanAdmin Resources Optimization Tasks
 *
 * 资源优化相关任务（hook 驱动的表情符号/嵌入/REST/心跳禁用与 REST 拦截）。
 * 主类 `Resources` 通过 `use ResourcesOptimizationTasks;` 组合，公开 API 不变。
 *
 * @package WPCleanAdmin
 * @version 1.10.5
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Resources optimization tasks
 */
trait ResourcesOptimizationTasks {

    /**
     * Optimize frontend resources
     *
     * @return void
     */
    public function optimize_frontend_resources(): void {
        // Load settings
        $settings = \wpca_get_settings();

        // Apply frontend resource optimizations based on settings
        if ( isset( $settings['resources'] ) ) {
            // Disable emojis
            if ( isset( $settings['resources']['disable_emojis'] ) && $settings['resources']['disable_emojis'] ) {
                if ( function_exists( 'remove_action' ) && function_exists( 'remove_filter' ) ) {
                    \remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
                    \remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
                    \remove_action( 'wp_print_styles', 'print_emoji_styles' );
                    \remove_action( 'admin_print_styles', 'print_emoji_styles' );
                    \remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
                    \remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
                    \remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
                }
            }

            // Disable WordPress embed
            if ( isset( $settings['resources']['disable_embed'] ) && $settings['resources']['disable_embed'] ) {
                if ( function_exists( 'remove_action' ) ) {
                    \remove_action( 'wp_head', 'wp_oembed_add_host_js' );
                    \remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
                }
            }

            // Disable heartbeat（在 core 默认优先级 10 入队之前移除）
            if ( isset( $settings['resources']['disable_heartbeat'] ) && $settings['resources']['disable_heartbeat'] ) {
                if ( function_exists( 'remove_action' ) ) {
                    \remove_action( 'wp_enqueue_scripts', 'wp_enqueue_heartbeat' );
                    \remove_action( 'admin_enqueue_scripts', 'wp_enqueue_heartbeat' );
                }
            }
        }
    }

    /**
     * Optimize admin resources
     *
     * @return void
     */
    public function optimize_admin_resources(): void {
        $settings = function_exists( '\wpca_get_settings' ) ? \wpca_get_settings() : array();

        // 后台心跳：在 core 挂载 wp_enqueue_heartbeat（默认优先级 10）之前移除，
        // 否则后台 Heartbeat 仍然会轮询。
        if ( ! empty( $settings['resources']['disable_heartbeat'] ) && function_exists( 'remove_action' ) ) {
            \remove_action( 'admin_enqueue_scripts', 'wp_enqueue_heartbeat' );
        }

        // 后台表情脚本/样式同样需要移除（前台钩子不会处理 admin_print_*）。
        if ( ! empty( $settings['resources']['disable_emojis'] ) && function_exists( 'remove_action' ) ) {
            \remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
            \remove_action( 'admin_print_styles', 'print_emoji_styles' );
        }
    }

    /**
     * 注册 REST 访问限制
     *
     * 在 rest_api_init 阶段注册，确保纯 /wp-json 请求同样生效。
     *
     * @return void
     */
    public function register_rest_restriction(): void {
        if ( ! function_exists( '\add_filter' ) ) {
            return;
        }

        $settings = function_exists( '\wpca_get_settings' ) ? \wpca_get_settings() : array();
        $enabled  = ! empty( $settings['security']['restrict_rest_api'] )
            || ! empty( $settings['resources']['disable_rest_api'] );

        if ( $enabled ) {
            \add_filter( 'rest_authentication_errors', array( $this, 'disable_rest_api' ), 10, 1 );
        }
    }

    /**
     * Disable REST API
     *
     * 匿名请求返回 403；已认证用户与既有错误保持原样。
     *
     * @param mixed $result Authentication result.
     * @return mixed Modified authentication result
     */
    public function disable_rest_api( $result ) {
        if ( function_exists( '\is_wp_error' ) && \is_wp_error( $result ) ) {
            return $result;
        }

        if ( function_exists( '\is_user_logged_in' ) && \is_user_logged_in() ) {
            return $result;
        }

        if ( class_exists( 'WP_Error' ) ) {
            return new \WP_Error( 'rest_not_logged_in', \__( 'REST API is disabled for non-authenticated users', \WPCA_TEXT_DOMAIN ), array( 'status' => 403 ) );
        }

        return $result;
    }
}
