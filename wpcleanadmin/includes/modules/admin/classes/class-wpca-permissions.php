<?php
/**
 * WPCleanAdmin Permissions Class
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */


namespace WPCleanAdmin\Modules\Admin\Classes;

require_once __DIR__ . '/class-wpca-permissions-checker.php';
require_once __DIR__ . '/class-wpca-permissions-restrict.php';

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
     * @return mixed
     */
    private function __construct() {
        $this->checker  = new Permissions_Checker();
        $this->restrict = new Permissions_Restrict();
        $this->init();
    }

    /**
     * Initialize the permissions module
     *
     * @return mixed
     */
    public function init() {
        // Add permissions hooks
        if ( function_exists( 'add_filter' ) ) {
            \add_filter( 'user_has_cap', array( $this, 'filter_user_capabilities' ), 10, 3 );
        }

        // 后台访问限制按设置开关注册（默认关闭，避免影响订阅者等角色的正常后台访问）
        $settings = function_exists( '\wpca_get_settings' ) ? \wpca_get_settings() : array();
        if ( ! empty( $settings['permissions']['restrict_admin_access'] ) && function_exists( 'add_action' ) ) {
            \add_action( 'admin_init', array( $this, 'restrict_admin_access' ) );
        }

        // 页面级限制按设置开关注册（默认关闭），未配置时不会产生任何钩子开销。
        if ( ! empty( $settings['permissions']['restrict_specific_pages'] ) && function_exists( 'add_action' ) ) {
            \add_action( 'admin_init', array( $this, 'restrict_specific_admin_pages' ) );
        }
    }

    /**
     * Filter user capabilities
     *
     * @param array $allcaps All capabilities assigned to the user.
     * @return array Modified capabilities
     * @uses wpca_get_settings() To retrieve plugin settings
     */
    public function filter_user_capabilities( $allcaps ) {
        // Load settings
        $settings = \wpca_get_settings();

        // Apply permission filters based on settings
        if ( isset( $settings['permissions'] ) ) {
            // Restrict access to certain features
            if ( isset( $settings['permissions']['restrict_features'] ) && $settings['permissions']['restrict_features'] ) {
                // Restrict access to specific capabilities
                $restricted_caps = array(
                    'manage_options',
                    'edit_theme_options',
                    'install_plugins',
                    'update_plugins',
                    'delete_plugins',
                    'install_themes',
                    'update_themes',
                    'delete_themes',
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
