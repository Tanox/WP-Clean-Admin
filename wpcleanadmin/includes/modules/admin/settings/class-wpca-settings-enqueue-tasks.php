<?php
/**
 * WPCleanAdmin Settings Enqueue Tasks
 *
 * 设置页脚本/样式入队，公开 API 不变。
 * 主类 `Settings` 通过 `use SettingsEnqueueTasks;` 组合。
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version 1.10.6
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
        if ( \strpos( $hook, 'wp-clean-admin' ) === false ) {
            return;
        }

        $plugin_url     = function_exists( '\wpca_get_plugin_url' ) ? \wpca_get_plugin_url() : ( defined( 'WPCA_PLUGIN_URL' ) ? WPCA_PLUGIN_URL : '' );
        $plugin_version = function_exists( '\wpca_get_version' ) ? \wpca_get_version() : ( defined( 'WPCA_VERSION' ) ? WPCA_VERSION : '0.0.0' );

        if ( function_exists( 'wp_enqueue_style' ) ) {
            \wp_enqueue_style(
                'wpca-components',
                $plugin_url . 'assets/css/wpca-components.css',
                array(),
                $plugin_version
            );
            \wp_enqueue_style(
                'wpca-admin',
                $plugin_url . 'assets/css/wpca-admin.css',
                array( 'wpca-components' ),
                $plugin_version
            );
        }

        if ( function_exists( 'wp_enqueue_script' ) ) {
            \wp_enqueue_script(
                'wpca-main',
                $plugin_url . 'assets/js/wpca-main.js',
                array( 'jquery' ),
                $plugin_version,
                true
            );

            // Settings scripts（§4.5 拆分：保存提示 / 核心 Tab 交互）
            $settings_base = $plugin_url . 'includes/modules/admin/settings/assets/js/';
            \wp_enqueue_script(
                'wpca-settings-save',
                $settings_base . 'wpca-settings-save.js',
                array( 'jquery', 'wpca-main' ),
                $plugin_version,
                true
            );
            \wp_enqueue_script(
                'wpca-settings',
                $settings_base . 'wpca-settings.js',
                array( 'jquery', 'wpca-main', 'wpca-settings-save' ),
                $plugin_version,
                true
            );

            // Localize script for translations
            if ( function_exists( 'wp_localize_script' ) ) {
                $text_domain = defined( 'WPCA_TEXT_DOMAIN' ) ? WPCA_TEXT_DOMAIN : 'wp-clean-admin';
                \wp_localize_script(
                    'wpca-settings',
                    'wpcaSettingsLocalize',
                    array(
                    'savingText' => \__( 'Saving...', $text_domain ),
                    'successText' => \__( 'Settings saved successfully.', $text_domain ),
                    'errorText' => \__( 'Error saving settings.', $text_domain ),
                    'ajax_error' => \__( 'An AJAX request failed. Please try again.', $text_domain ),
                    )
                );
            }

            // 菜单管理 Tab：拖拽排序 + 显示/隐藏，独立于设置表单走 AJAX
            $menu_js_path = ( defined( 'WPCA_PLUGIN_DIR' ) ? WPCA_PLUGIN_DIR : '' ) . 'assets/js/wpca-menu-manager.js';
            if ( defined( 'WPCA_PLUGIN_DIR' ) && file_exists( $menu_js_path ) ) {
                \wp_enqueue_style(
                    'wpca-menu-manager',
                    $plugin_url . 'assets/css/wpca-menu-manager.css',
                    array( 'wpca-components' ),
                    $plugin_version
                );
                \wp_enqueue_style(
                    'wpca-menu-manager-parts',
                    $plugin_url . 'assets/css/wpca-menu-manager-parts.css',
                    array( 'wpca-menu-manager' ),
                    $plugin_version
                );
                \wp_enqueue_script(
                    'wpca-menu-manager',
                    $plugin_url . 'assets/js/wpca-menu-manager.js',
                    array( 'jquery', 'wpca-main', 'wpca-settings' ),
                    $plugin_version,
                    true
                );
                \wp_enqueue_script(
                    'wpca-menu-manager-ui',
                    $plugin_url . 'assets/js/wpca-menu-manager-ui.js',
                    array( 'jquery', 'wpca-menu-manager' ),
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
                        'wpca-menu-manager',
                        'wpcaMenuManager',
                        array(
                            'settings' => $menu_settings,
                            'nonce'    => function_exists( 'wp_create_nonce' ) ? \wp_create_nonce( 'wpca_ajax_nonce' ) : '',
                            'ajaxUrl'  => function_exists( 'admin_url' ) ? \admin_url( 'admin-ajax.php' ) : '',
                            'messages' => array(
                                'saving'      => \__( 'Saving menu settings...', $text_domain ),
                                'saved'       => \__( 'Menu settings saved. Reloading...', $text_domain ),
                                'error'       => \__( 'Failed to save menu settings.', $text_domain ),
                                'confirmReset' => \__( 'Reset all menu customizations? This cannot be undone.', $text_domain ),
                                'resetting'   => \__( 'Resetting menu settings...', $text_domain ),
                                'reset'       => \__( 'Menu settings reset. Reloading...', $text_domain ),
                                'resetError'  => \__( 'Failed to reset menu settings.', $text_domain ),
                            ),
                        )
                    );
                }
            }
        }
    }
}
