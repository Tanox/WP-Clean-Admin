<?php
/**
 * WPCleanAdmin Settings Enqueue Tasks
 *
 * 设置页脚本/样式入队，公开 API 不变。
 * 主类 `Settings` 通过 `use SettingsEnqueueTasks;` 组合。
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version 1.11.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Settings enqueue tasks
 */
trait SettingsEnqueueTasks {

    /**
     * 执行 enqueue_scripts。
     *
     * @param string $hook 参数说明.
     * @return mixed
     */
    public function enqueue_scripts( string $hook ) {
        if ( \strpos( $hook, 'admin-kit-chan' ) === false ) {
            return;
        }

        $plugin_url     = function_exists( '\wpak_get_plugin_url' ) ? \wpak_get_plugin_url() : ( defined( 'WPAK_PLUGIN_URL' ) ? WPAK_PLUGIN_URL : '' );
        $plugin_version = function_exists( '\wpak_get_version' ) ? \wpak_get_version() : ( defined( 'WPAK_VERSION' ) ? WPAK_VERSION : '0.0.0' );

        if ( function_exists( 'wp_enqueue_style' ) ) {
            \wp_enqueue_style(
                'wpak-components',
                $plugin_url . 'assets/css/wpak-components.css',
                array(),
                $plugin_version
            );
            \wp_enqueue_style(
                'wpak-admin',
                $plugin_url . 'assets/css/wpak-admin.css',
                array( 'wpak-components' ),
                $plugin_version
            );
        }

        if ( function_exists( 'wp_enqueue_script' ) ) {
            \wp_enqueue_script(
                'wpak-main',
                $plugin_url . 'assets/js/wpak-main.js',
                array( 'jquery' ),
                $plugin_version,
                true
            );

            // Settings scripts（§4.5 拆分：保存提示 / 核心 Tab 交互）
            $settings_base = $plugin_url . 'includes/modules/admin/settings/assets/js/';
            \wp_enqueue_script(
                'wpak-settings-save',
                $settings_base . 'wpak-settings-save.js',
                array( 'jquery', 'wpak-main' ),
                $plugin_version,
                true
            );
            \wp_enqueue_script(
                'wpak-settings',
                $settings_base . 'wpak-settings.js',
                array( 'jquery', 'wpak-main', 'wpak-settings-save' ),
                $plugin_version,
                true
            );

            // Localize script for translations
            if ( function_exists( 'wp_localize_script' ) ) {
                \wp_localize_script(
                    'wpak-settings',
                    'wpakSettingsLocalize',
                    array(
                    'savingText' => \__( 'Saving...', 'admin-kit-chan' ),
                    'successText' => \__( 'Settings saved successfully.', 'admin-kit-chan' ),
                    'errorText' => \__( 'Error saving settings.', 'admin-kit-chan' ),
                    'ajax_error' => \__( 'An AJAX request failed. Please try again.', 'admin-kit-chan' ),
                    )
                );
            }

            // 菜单管理 Tab：拖拽排序 + 显示/隐藏，独立于设置表单走 AJAX
            $menu_js_path = ( defined( 'WPAK_PLUGIN_DIR' ) ? WPAK_PLUGIN_DIR : '' ) . 'assets/js/wpak-menu-manager.js';
            if ( defined( 'WPAK_PLUGIN_DIR' ) && file_exists( $menu_js_path ) ) {
                \wp_enqueue_style(
                    'wpak-menu-manager',
                    $plugin_url . 'assets/css/wpak-menu-manager.css',
                    array( 'wpak-components' ),
                    $plugin_version
                );
                \wp_enqueue_style(
                    'wpak-menu-manager-parts',
                    $plugin_url . 'assets/css/wpak-menu-manager-parts.css',
                    array( 'wpak-menu-manager' ),
                    $plugin_version
                );
                \wp_enqueue_script(
                    'wpak-menu-manager',
                    $plugin_url . 'assets/js/wpak-menu-manager.js',
                    array( 'jquery', 'wpak-main', 'wpak-settings' ),
                    $plugin_version,
                    true
                );
                \wp_enqueue_script(
                    'wpak-menu-manager-ui',
                    $plugin_url . 'assets/js/wpak-menu-manager-ui.js',
                    array( 'jquery', 'wpak-menu-manager' ),
                    $plugin_version,
                    true
                );

                if ( function_exists( 'wp_localize_script' ) ) {
                    $customizer_class = '\WPCleanAdmin\Modules\Admin\Classes\Menu_Customizer';
                    $menu_settings    = array();

                    if ( class_exists( $customizer_class ) ) {
                        $customizer    = $customizer_class::getInstance();
                        $menu_settings = $customizer->get_settings();
                    }

                    \wp_localize_script(
                        'wpak-menu-manager',
                        'wpakMenuManager',
                        array(
                            'settings' => $menu_settings,
                            'nonce'    => function_exists( 'wp_create_nonce' ) ? \wp_create_nonce( 'wpak_ajax_nonce' ) : '',
                            'ajaxUrl'  => function_exists( 'admin_url' ) ? \admin_url( 'admin-ajax.php' ) : '',
                            'messages' => array(
                                'saving'      => \__( 'Saving menu settings...', 'admin-kit-chan' ),
                                'saved'       => \__( 'Menu settings saved. Reloading...', 'admin-kit-chan' ),
                                'error'       => \__( 'Failed to save menu settings.', 'admin-kit-chan' ),
                                'confirmReset' => \__( 'Reset all menu customizations? This cannot be undone.', 'admin-kit-chan' ),
                                'resetting'   => \__( 'Resetting menu settings...', 'admin-kit-chan' ),
                                'reset'       => \__( 'Menu settings reset. Reloading...', 'admin-kit-chan' ),
                                'resetError'  => \__( 'Failed to reset menu settings.', 'admin-kit-chan' ),
                            ),
                        )
                    );
                }
            }
        }
    }
}
