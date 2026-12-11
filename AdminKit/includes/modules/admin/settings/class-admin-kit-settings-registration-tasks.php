<?php
/**
 * AdminKit Settings Registration Tasks
 *
 * 设置注册（菜单页、设置区段/字段、register_setting）与验证回调，公开 API 不变。
 * 主类 `Settings` 通过 `use SettingsRegistrationTasks;` 组合。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 2.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Settings registration tasks
 */
trait SettingsRegistrationTasks {

    /**
     * 执行 register_settings_page。
     *
     * @return void
     */
    public function register_settings_page() {
        if ( function_exists( 'add_options_page' ) ) {
            \add_options_page(
                \__( 'Admin Kit', 'admin-kit' ),
                \__( 'Clean Admin', 'admin-kit' ),
                'manage_options',
                'admin-kit',
                array( $this, 'render_settings_page' )
            );
        }
    }

    /**
     * 执行 register_settings。
     *
     * @return void
     */
    public function register_settings() {

        // Register settings sections（每个 Tab 使用独立页面标识，避免字段重复渲染）
        $sections = array(
            'general' => array(
                'id' => 'admin_kit_general_settings',
                'title' => \__( 'General Settings', 'admin-kit' ),
                'callback' => array( $this, 'render_general_settings_section' ),
            ),
            'cleanup' => array(
                'id' => 'admin_kit_cleanup_settings',
                'title' => \__( 'Cleanup Settings', 'admin-kit' ),
                'callback' => array( $this, 'render_cleanup_settings_section' ),
            ),
            'performance' => array(
                'id' => 'admin_kit_performance_settings',
                'title' => \__( 'Performance Settings', 'admin-kit' ),
                'callback' => array( $this, 'render_performance_settings_section' ),
            ),
            'access' => array(
                'id' => 'admin_kit_access_settings',
                'title' => \__( 'Access Settings', 'admin-kit' ),
                'callback' => array( $this, 'render_access_settings_section' ),
            ),
            'security' => array(
                'id' => 'admin_kit_security_settings',
                'title' => \__( 'Security Settings', 'admin-kit' ),
                'callback' => array( $this, 'render_security_settings_section' ),
            ),
            'login' => array(
                'id' => 'admin_kit_login_settings',
                'title' => \__( 'Login Settings', 'admin-kit' ),
                'callback' => array( $this, 'render_login_settings_section' ),
            ),
            'diagnostics' => array(
                'id' => 'admin_kit_diagnostics_settings',
                'title' => \__( 'Diagnostics Settings', 'admin-kit' ),
                'callback' => array( $this, 'render_diagnostics_settings_section' ),
            ),
        );

        foreach ( $sections as $tab => $section ) {
            if ( function_exists( 'add_settings_section' ) ) {
                \add_settings_section(
                    $section['id'],
                    $section['title'],
                    $section['callback'],
                    'admin-kit-' . $tab
                );
            }
        }

        // Register settings fields
        $this->register_settings_fields();

        // Register setting
        if ( function_exists( 'register_setting' ) ) {
            \register_setting( 'admin-kit', 'admin_kit_settings', array( $this, 'validate_settings' ) );
        }
    }

    /**
     * 执行 register_settings_fields。
     *
     * @return void
     */
    private function register_settings_fields() {
        // Include settings fields
        if ( file_exists( __DIR__ . '/class-admin-kit-settings-fields.php' ) ) {
            require_once __DIR__ . '/class-admin-kit-settings-fields.php';
        }

        // Register fields using the fields class
        if ( class_exists( 'AdminKit\Modules\Admin\Settings\Settings_Fields' ) ) {
            $fields = \AdminKit\Modules\Admin\Settings\Settings_Fields::getInstance();
            $fields->register_fields();
        }
    }

    /**
     * 验证设置
     *
     * @param array|mixed $input 输入的设置数据.
     * @return array|mixed 验证后的设置数据
     */
    public function validate_settings( $input ) {
        // Include validation
        if ( file_exists( __DIR__ . '/class-admin-kit-settings-validation.php' ) ) {
            require_once __DIR__ . '/class-admin-kit-settings-validation.php';
        }

        // Validate using the validation class
        if ( class_exists( 'AdminKit\Modules\Admin\Settings\Settings_Validation' ) ) {
            $validation = \AdminKit\Modules\Admin\Settings\Settings_Validation::getInstance();
            return $validation->validate( $input );
        }

        return $input;
    }
}
