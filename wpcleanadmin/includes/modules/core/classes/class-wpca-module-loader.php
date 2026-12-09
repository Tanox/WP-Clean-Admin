<?php
/**
 * WPCleanAdmin Module Loader
 *
 * 承载各模块的加载顺序与实例化逻辑，从 Core 主类抽取。
 *
 * @package WPCleanAdmin\Modules\Core\Classes
 * @version  1.11.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 模块加载器
 */
class Module_Loader {

    /**
     * 安全实例化模块（捕获异常，避免单模块故障拖垮插件）
     *
     * @param string $class_name 完整类名.
     * @return void
     */
    private function safe_init( string $class_name ): void {
        try {
            if ( class_exists( $class_name ) && method_exists( $class_name, 'getInstance' ) ) {
                $class_name::getInstance();
            }
        } catch ( \Throwable $e ) {
            // 捕获 Throwable 而非 Exception，以同时处理 PHP 7+ 的 Error（如类型错误、未定义方法）
            if ( function_exists( 'error_log' ) ) {
                // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- 模块初始化失败必须留痕，此时插件日志器可能尚未就绪
                \error_log( 'WPCA Module Init Error (' . $class_name . '): ' . $e->getMessage() );
            }
        }
    }

    /**
     * Load modules from new modular structure
     *
     * @return void
     */
    public function load_modular_modules(): void {
        // Load admin settings module
        $this->safe_init( 'WPCleanAdmin\\Modules\\Admin\\Settings\\Settings' );

        // Load core modules
        $this->safe_init( 'WPCleanAdmin\\Modules\\Core\\Classes\\Error_Handler' );

        // Load admin modules
        $admin_modules = array(
            'Dashboard',
            'Menu_Manager',
            'Menu_Customizer',
            'Permissions',
            'User_Roles',
            'Login',
        );
        foreach ( $admin_modules as $module ) {
            $this->safe_init( 'WPCleanAdmin\\Modules\\Admin\\Classes\\' . $module );
        }

        // Load utility modules
        $utility_modules = array(
            'Cache',
            'Helpers',
            'i18n',
            'Resources',
        );
        foreach ( $utility_modules as $module ) {
            $this->safe_init( 'WPCleanAdmin\\Modules\\Utilities\\Classes\\' . $module );
        }
    }
}
