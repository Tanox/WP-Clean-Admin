<?php
/**
 * AdminKit Resources Class
 *
 * @package AdminKit
 * @version 3.0.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-resources-optimization-tasks.php';
require_once __DIR__ . '/class-admin-kit-resources-stats-tasks.php';

/**
 * Resources class
 */
class Resources {

    use ResourcesOptimizationTasks;
    use ResourcesStatsTasks;

    /**
     * Singleton instance
     *
     * @var Resources
     */
    private static $instance = null;

    /**
     * Get singleton instance
     *
     * @return Resources
     */
    public static function getInstance() {
        if ( ! isset( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     *
     * @return void
     */
    private function __construct() {
        $this->init();
    }

    /**
     * Initialize the resources module
     *
     * @return void
     */
    public function init(): void {
        // Add resources hooks
        if ( function_exists( 'add_action' ) ) {
            \add_action( 'wp_enqueue_scripts', array( $this, 'optimize_frontend_resources' ), 1 );
            \add_action( 'admin_enqueue_scripts', array( $this, 'optimize_admin_resources' ), 1 );

            // 前台工具栏过滤必须在 wp / 模板加载前注册；admin_enqueue_scripts 仅后台触发，
            // 不能用于隐藏前台工具栏。
            $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();
            if ( ! empty( $settings['resources']['remove_admin_toolbar'] ) && function_exists( 'add_filter' ) && function_exists( 'is_admin' ) && ! \is_admin() ) {
                // 仅前台隐藏工具栏；后台工具栏必须保留，否则管理员会丢失快捷导航。
                \add_filter( 'show_admin_bar', '__return_false' );
            }

            // REST 限制必须在 rest_api_init 阶段注册，纯 /wp-json 请求不触发脚本入队
            \add_action( 'rest_api_init', array( $this, 'register_rest_restriction' ), 1 );
        }
    }
}
