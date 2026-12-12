<?php
/**
 * AdminKit Core Class
 *
 * @package AdminKit\Modules\Core\Classes
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 注：原文件在此处的 require_once 已移除，统一由 Composer / Admin Kit 内部 autoloader 处理。

/**
 * Core class
 */
class Core {

    /**
     * Singleton instance
     *
     * @var Core
     */
    private static $instance = null;

    /**
     * 安全头发送器
     *
     * @var Security_Headers
     */
    private $security_headers;

    /**
     * 模块加载器
     *
     * @var Module_Loader
     */
    private $module_loader;

    /**
     * 安全加固器
     *
     * @var Security_Hardening
     */
    private $security_hardening;

    /**
     * 站点健康诊断
     *
     * @var Diagnostics_Health
     */
    private $diagnostics_health;

    /**
     * Get singleton instance
     *
     * @return Core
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
     * Initialize the plugin
     *
     * @return void
     */
    public function init() {
        // Load core functions
        if ( defined( 'ADMIN_KIT_PLUGIN_DIR' ) ) {
            require_once ADMIN_KIT_PLUGIN_DIR . 'includes/admin-kit-core-functions.php';
            require_once ADMIN_KIT_PLUGIN_DIR . 'includes/admin-kit-default-settings.php';
        } else {
            // Fallback if ADMIN_KIT_PLUGIN_DIR not defined（本文件位于 includes/modules/core/classes/）
            require_once dirname( __DIR__, 3 ) . '/admin-kit-core-functions.php';
            require_once dirname( __DIR__, 3 ) . '/admin-kit-default-settings.php';
        }

        $this->security_headers   = new Security_Headers();
        $this->module_loader      = new Module_Loader();
        $this->security_hardening = new Security_Hardening();
        $this->diagnostics_health = new Diagnostics_Health();

        // Add security headers
        $this->security_headers->register();

        // 安全加固（版本号隐藏 / XML-RPC 关闭），按设置开关生效
        $this->security_hardening->register();

        // 站点健康诊断（按 diagnostics.* 设置门控）
        $this->diagnostics_health->register();

        // Initialize modules
        $this->module_loader->load_modular_modules();
    }
}
