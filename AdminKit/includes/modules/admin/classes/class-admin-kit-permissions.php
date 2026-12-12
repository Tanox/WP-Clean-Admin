<?php
/**
 * AdminKit Permissions Class
 *
 * @package AdminKit
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

require_once __DIR__ . '/class-admin-kit-permissions-checker.php';
require_once __DIR__ . '/class-admin-kit-permissions-restrict.php';
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// Declare WordPress functions for IDE compatibility
/**
 * Permissions class
 */
class Permissions {
    /**
     * Singleton instance
     *
     * @var Permissions
     */
    private static $instance;
    /**
     * 功能/用户权限计算
     *
     * @var Permissions_Checker
     */
    private $checker;
    /**
     * 后台访问/页面限制
     *
     * @var Permissions_Restrict
     */
    private $restrict;
    /**
     * Get singleton instance
     *
     * @return Permissions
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
        $this->checker  = new Permissions_Checker();
        $this->restrict = new Permissions_Restrict();
        $this->init();
    }
    /**
     * Initialize the permissions module
     *
     * @return void
     */
    public function init() {
        // 权限过滤按设置开关注册（默认关闭），避免在每次能力检查时执行无谓的过滤。
        if ( $this->is_feature_restriction_enabled() && function_exists( 'add_filter' ) ) {
            \add_filter( 'user_has_cap', array( $this, 'filter_user_capabilities' ) );
        }
        // 后台访问限制按设置开关注册（默认关闭，避免影响订阅者等角色的正常后台访问）
        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();
        if ( ! empty( $settings['permissions']['restrict_admin_access'] ) && function_exists( 'add_action' ) ) {
            \add_action( 'admin_init', array( $this, 'restrict_admin_access' ) );
        }
        // 页面级限制按设置开关注册（默认关闭），未配置时不会产生任何钩子开销。
        if ( ! empty( $settings['permissions']['restrict_specific_pages'] ) && function_exists( 'add_action' ) ) {
            \add_action( 'admin_init', array( $this, 'restrict_specific_admin_pages' ) );
        }
    }
    /**
     * 判断是否启用了特权功能限制
     *
     * @return bool
     */
    private function is_feature_restriction_enabled(): bool {
        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();

        return ! empty( $settings['permissions']['restrict_features'] );
    }
    /**
     * Filter user capabilities
     *
     * 仅在 `permissions.restrict_features` 开启时生效：移除非管理员用户的
     * 插件、主题与导入导出能力。管理员以 `manage_options` 能力识别。
     *
     * @param array $allcaps All capabilities assigned to the user.
     * @return array Modified capabilities
     * @uses admin_kit_get_settings() To retrieve plugin settings
     */
    public function filter_user_capabilities( $allcaps ) {
        // Load settings
        $settings = \admin_kit_get_settings();
        // Apply permission filters based on settings
        if ( isset( $settings['permissions'] ) ) {
            // Restrict access to certain features
            if ( isset( $settings['permissions']['restrict_features'] ) && $settings['permissions']['restrict_features'] ) {
                // Restrict access to specific capabilities.
                // `manage_options` 不在列表内：它是管理员判定依据，缺失时本就无需再次移除。
                $restricted_caps = array(
                    'edit_theme_options',
                    'install_plugins',
                    'activate_plugins',
                    'update_plugins',
                    'delete_plugins',
                    'edit_plugins',
                    'install_themes',
                    'update_themes',
                    'delete_themes',
                    'edit_themes',
                    'update_core',
                    'install_languages',
                    'update_languages',
                    'import',
                    'export',
                );
                // Remove restricted capabilities for non-administrators.
                // WordPress 能力数组没有 `administrator` 这个 cap；管理员以 manage_options 识别。
                if ( empty( $allcaps['manage_options'] ) ) {
                    foreach ( $restricted_caps as $cap ) {
                        if ( isset( $allcaps[ $cap ] ) ) {
                            unset( $allcaps[ $cap ] );
                        }
                    }
                }
            }
        }
        return $allcaps;
    }
    /**
     * Check if user has permission to access a feature (delegated)
     *
     * @param string $feature 参数说明.
     * @param int    $user_id 参数说明.
     * @return bool
     */
    public function has_feature_permission( string $feature, ?int $user_id = null ): bool {
        return $this->checker->has_feature_permission( $feature, $user_id );
    }
    /**
     * Get user permissions (delegated)
     *
     * @param int $user_id 参数说明.
     * @return array
     */
    public function get_user_permissions( $user_id = null ) {
        return $this->checker->get_user_permissions( $user_id );
    }
    /**
     * Restrict access to admin pages (delegated)
     *
     * @return void
     */
    public function restrict_admin_access(): void {
        $this->restrict->restrict_admin_access();
    }
    /**
     * Restrict access to specific admin pages (delegated)
     *
     * @return void
     */
    public function restrict_specific_admin_pages(): void {
        $this->restrict->restrict_specific_admin_pages();
    }
}
