<?php
/**
 * AdminKit Resources Optimization Tasks
 *
 * 资源优化相关任务（hook 驱动的表情符号/嵌入/REST/心跳禁用与 REST 拦截）。
 * 主类 `Resources` 通过 `use ResourcesOptimizationTasks;` 组合，公开 API 不变。
 *
 * @package AdminKit
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Utilities\Classes;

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
        $settings = \admin_kit_get_settings();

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

            // Disable heartbeat（含 WP 6.3+ 已取消入队钩子的情形）
            if ( isset( $settings['resources']['disable_heartbeat'] ) && $settings['resources']['disable_heartbeat'] ) {
                $this->deregister_heartbeat();
            }
        }
    }

    /**
     * Optimize admin resources
     *
     * @return void
     */
    public function optimize_admin_resources(): void {
        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();

        // 后台心跳：先移除旧版核心的入队回调，再注销脚本句柄（见 deregister_heartbeat()）
        if ( ! empty( $settings['resources']['disable_heartbeat'] ) ) {
            $this->deregister_heartbeat();
        }

        // 后台表情脚本/样式同样需要移除（前台钩子不会处理 admin_print_*）。
        if ( ! empty( $settings['resources']['disable_emojis'] ) && function_exists( 'remove_action' ) ) {
            \remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
            \remove_action( 'admin_print_styles', 'print_emoji_styles' );
        }
    }

    /**
     * 注销 Heartbeat 脚本（兼容新旧 WordPress）
     *
     * WP 6.3 起核心不再通过 `wp_enqueue_heartbeat` 钩子入队 Heartbeat，
     * 仅靠 remove_action 无法阻止按需入队（autosave / wp-auth-check 依赖）。
     * 这里同时注销脚本句柄，使后续 enqueue 无法再加载 heartbeat.js。
     *
     * @return void
     */
    private function deregister_heartbeat(): void {
        // 旧版核心（≤ 6.2）的入队回调。
        if ( function_exists( 'remove_action' ) ) {
            \remove_action( 'wp_enqueue_scripts', 'wp_enqueue_heartbeat' );
            \remove_action( 'admin_enqueue_scripts', 'wp_enqueue_heartbeat' );
        }

        // 新版核心：注销句柄，连带阻断依赖它的 autosave / wp-auth-check 脚本。
        if ( function_exists( 'wp_deregister_script' ) ) {
            \wp_deregister_script( 'heartbeat' );
            if ( function_exists( 'wp_dequeue_script' ) ) {
                \wp_dequeue_script( 'heartbeat' );
            }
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

        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();
        $enabled  = ! empty( $settings['security']['restrict_rest_api'] )
            || ! empty( $settings['resources']['disable_rest_api'] );

        if ( $enabled ) {
            // 放在较后优先级：先让 WordPress 核心的应用密码、OAuth 等认证方式
            // 完成身份识别，再决定匿名请求是否拦截，避免误伤 REST 应用密码。
            \add_filter( 'rest_authentication_errors', array( $this, 'disable_rest_api' ), 99, 1 );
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
            return new \WP_Error( 'rest_not_logged_in', \__( 'REST API is disabled for non-authenticated users', 'admin-kit' ), array( 'status' => 403 ) );
        }

        return $result;
    }
}
