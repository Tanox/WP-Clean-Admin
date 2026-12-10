<?php
/**
 * WPCleanAdmin Settings Page
 *
 * 承载设置页面（Tab 布局 HTML）的渲染，从 Settings 主类抽取。
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version  1.11.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-wpak-settings-menu-tab.php';

/**
 * 设置页面渲染类
 */
class Settings_Page {

    /**
     * Render the full settings page (tab layout + submit + scripts).
     *
     * @return void
     */
    public function render(): void {
        ?>
        <div class="wrap wpak-settings-wrap" id="wpak-settings-wrap">
            <h1><?php echo \esc_html( ( function_exists( 'get_admin_page_title' ) ? \get_admin_page_title() : 'Admin Kit Chan' ) ); ?></h1>

            <form method="post" action="options.php" id="wpak-settings-form" class="wpak-settings-form">
                <?php
                if ( function_exists( 'settings_fields' ) ) {
                    \settings_fields( 'admin-kit-chan' );
                }
                ?>

                <!-- Settings Tabs -->
                <div class="wpak-settings-tabs" id="wpak-settings-tabs">
                    <div class="wpak-tabs-nav" id="wpak-tabs-nav" role="tablist">
                        <button type="button" class="wpak-tab-button active" id="wpak-tab-btn-general" role="tab" aria-selected="true" aria-controls="wpak-tab-general" data-tab="general">
                            <span class="dashicons dashicons-admin-generic"></span>
                            <?php echo \esc_html( \__( 'General', 'admin-kit-chan' ) ); ?>
                        </button>
                        <button type="button" class="wpak-tab-button" id="wpak-tab-btn-menu" role="tab" aria-selected="false" aria-controls="wpak-tab-menu" data-tab="menu">
                            <span class="dashicons dashicons-menu-alt"></span>
                            <?php echo \esc_html( \__( 'Menu', 'admin-kit-chan' ) ); ?>
                        </button>
                        <button type="button" class="wpak-tab-button" id="wpak-tab-btn-cleanup" role="tab" aria-selected="false" aria-controls="wpak-tab-cleanup" data-tab="cleanup">
                            <span class="dashicons dashicons-clipboard"></span>
                            <?php echo \esc_html( \__( 'Cleanup', 'admin-kit-chan' ) ); ?>
                        </button>
                        <button type="button" class="wpak-tab-button" id="wpak-tab-btn-performance" role="tab" aria-selected="false" aria-controls="wpak-tab-performance" data-tab="performance">
                            <span class="dashicons dashicons-chart-line"></span>
                            <?php echo \esc_html( \__( 'Performance', 'admin-kit-chan' ) ); ?>
                        </button>
                        <button type="button" class="wpak-tab-button" id="wpak-tab-btn-access" role="tab" aria-selected="false" aria-controls="wpak-tab-access" data-tab="access">
                            <span class="dashicons dashicons-groups"></span>
                            <?php echo \esc_html( \__( 'Access', 'admin-kit-chan' ) ); ?>
                        </button>
                        <button type="button" class="wpak-tab-button" id="wpak-tab-btn-security" role="tab" aria-selected="false" aria-controls="wpak-tab-security" data-tab="security">
                            <span class="dashicons dashicons-shield"></span>
                            <?php echo \esc_html( \__( 'Security', 'admin-kit-chan' ) ); ?>
                        </button>
                        <button type="button" class="wpak-tab-button" id="wpak-tab-btn-login" role="tab" aria-selected="false" aria-controls="wpak-tab-login" data-tab="login">
                            <span class="dashicons dashicons-admin-users"></span>
                            <?php echo \esc_html( \__( 'Login', 'admin-kit-chan' ) ); ?>
                        </button>
                        <button type="button" class="wpak-tab-button" id="wpak-tab-btn-diagnostics" role="tab" aria-selected="false" aria-controls="wpak-tab-diagnostics" data-tab="diagnostics">
                            <span class="dashicons dashicons-heart"></span>
                            <?php echo \esc_html( \__( 'Diagnostics', 'admin-kit-chan' ) ); ?>
                        </button>
                    </div>

                    <div class="wpak-tabs-content" id="wpak-tabs-content">
                        <!-- General Tab -->
                        <div class="wpak-tab-content active" id="wpak-tab-general" role="tabpanel" aria-labelledby="wpak-tab-btn-general">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-chan-general' );
                            }
                            ?>
                        </div>

                        <!-- Menu Tab -->
                        <div class="wpak-tab-content" id="wpak-tab-menu" role="tabpanel" aria-labelledby="wpak-tab-btn-menu">
                            <?php
                            $menu_tab = new Settings_Menu_Tab();
                            $menu_tab->render();
                            ?>
                        </div>

                        <!-- Cleanup Tab -->
                        <div class="wpak-tab-content" id="wpak-tab-cleanup" role="tabpanel" aria-labelledby="wpak-tab-btn-cleanup">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-chan-cleanup' );
                            }
                            ?>
                        </div>

                        <!-- Performance Tab -->
                        <div class="wpak-tab-content" id="wpak-tab-performance" role="tabpanel" aria-labelledby="wpak-tab-btn-performance">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-chan-performance' );
                            }
                            ?>
                        </div>

                        <!-- Access Tab -->
                        <div class="wpak-tab-content" id="wpak-tab-access" role="tabpanel" aria-labelledby="wpak-tab-btn-access">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-chan-access' );
                            }
                            ?>
                        </div>

                        <!-- Security Tab -->
                        <div class="wpak-tab-content" id="wpak-tab-security" role="tabpanel" aria-labelledby="wpak-tab-btn-security">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-chan-security' );
                            }
                            ?>
                        </div>

                        <!-- Login Tab -->
                        <div class="wpak-tab-content" id="wpak-tab-login" role="tabpanel" aria-labelledby="wpak-tab-btn-login">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-chan-login' );
                            }
                            ?>
                        </div>

                        <!-- Diagnostics Tab -->
                        <div class="wpak-tab-content" id="wpak-tab-diagnostics" role="tabpanel" aria-labelledby="wpak-tab-btn-diagnostics">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-chan-diagnostics' );
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="wpak-settings-submit" id="wpak-settings-submit">
                    <?php
                    if ( function_exists( 'submit_button' ) ) {
                        \submit_button( \__( 'Save Changes', 'admin-kit-chan' ), 'primary', 'submit', false, array( 'id' => 'wpak-save-button' ) );
                    }
                    ?>
                    <div class="wpak-save-message" id="wpak-save-message" role="status" aria-live="polite"></div>
                </div>
            </form>
        </div>

        <?php
        // Include scripts
        if ( file_exists( __DIR__ . '/class-wpak-settings-scripts.php' ) ) {
            require_once __DIR__ . '/class-wpak-settings-scripts.php';
        }

        // Render scripts using the scripts class
        if ( class_exists( 'WPCleanAdmin\Modules\Admin\Settings\Settings_Scripts' ) ) {
            $scripts = \WPCleanAdmin\Modules\Admin\Settings\Settings_Scripts::getInstance();
            $scripts->render_scripts();
        }
    }
}
