<?php
/**
 * AdminKit Settings Page
 *
 * 承载设置页面（Tab 布局 HTML）的渲染，从 Settings 主类抽取。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version  3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-settings-menu-tab.php';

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
        <div class="wrap admin-kit-settings-wrap" id="admin-kit-settings-wrap">
            <h1><?php echo \esc_html( ( function_exists( 'get_admin_page_title' ) ? \get_admin_page_title() : 'Admin Kit' ) ); ?></h1>

            <form method="post" action="options.php" id="admin-kit-settings-form" class="admin-kit-settings-form">
                <?php
                if ( function_exists( 'settings_fields' ) ) {
                    \settings_fields( 'admin-kit' );
                }
                ?>

                <!-- Settings Tabs -->
                <div class="admin-kit-settings-tabs" id="admin-kit-settings-tabs">
                    <div class="admin-kit-tabs-nav" id="admin-kit-tabs-nav" role="tablist">
                        <button type="button" class="admin-kit-tab-button active" id="admin-kit-tab-btn-general" role="tab" aria-selected="true" aria-controls="admin-kit-tab-general" data-tab="general">
                            <span class="dashicons dashicons-admin-generic"></span>
                            <?php echo \esc_html( \__( 'General', 'admin-kit' ) ); ?>
                        </button>
                        <button type="button" class="admin-kit-tab-button" id="admin-kit-tab-btn-menu" role="tab" aria-selected="false" aria-controls="admin-kit-tab-menu" data-tab="menu">
                            <span class="dashicons dashicons-menu-alt"></span>
                            <?php echo \esc_html( \__( 'Menu', 'admin-kit' ) ); ?>
                        </button>
                        <button type="button" class="admin-kit-tab-button" id="admin-kit-tab-btn-cleanup" role="tab" aria-selected="false" aria-controls="admin-kit-tab-cleanup" data-tab="cleanup">
                            <span class="dashicons dashicons-clipboard"></span>
                            <?php echo \esc_html( \__( 'Cleanup', 'admin-kit' ) ); ?>
                        </button>
                        <button type="button" class="admin-kit-tab-button" id="admin-kit-tab-btn-performance" role="tab" aria-selected="false" aria-controls="admin-kit-tab-performance" data-tab="performance">
                            <span class="dashicons dashicons-chart-line"></span>
                            <?php echo \esc_html( \__( 'Performance', 'admin-kit' ) ); ?>
                        </button>
                        <button type="button" class="admin-kit-tab-button" id="admin-kit-tab-btn-access" role="tab" aria-selected="false" aria-controls="admin-kit-tab-access" data-tab="access">
                            <span class="dashicons dashicons-groups"></span>
                            <?php echo \esc_html( \__( 'Access', 'admin-kit' ) ); ?>
                        </button>
                        <button type="button" class="admin-kit-tab-button" id="admin-kit-tab-btn-security" role="tab" aria-selected="false" aria-controls="admin-kit-tab-security" data-tab="security">
                            <span class="dashicons dashicons-shield"></span>
                            <?php echo \esc_html( \__( 'Security', 'admin-kit' ) ); ?>
                        </button>
                        <button type="button" class="admin-kit-tab-button" id="admin-kit-tab-btn-login" role="tab" aria-selected="false" aria-controls="admin-kit-tab-login" data-tab="login">
                            <span class="dashicons dashicons-admin-users"></span>
                            <?php echo \esc_html( \__( 'Login', 'admin-kit' ) ); ?>
                        </button>
                        <button type="button" class="admin-kit-tab-button" id="admin-kit-tab-btn-diagnostics" role="tab" aria-selected="false" aria-controls="admin-kit-tab-diagnostics" data-tab="diagnostics">
                            <span class="dashicons dashicons-heart"></span>
                            <?php echo \esc_html( \__( 'Diagnostics', 'admin-kit' ) ); ?>
                        </button>
                    </div>

                    <div class="admin-kit-tabs-content" id="admin-kit-tabs-content">
                        <!-- General Tab -->
                        <div class="admin-kit-tab-content active" id="admin-kit-tab-general" role="tabpanel" aria-labelledby="admin-kit-tab-btn-general">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-general' );
                            }
                            ?>
                        </div>

                        <!-- Menu Tab -->
                        <div class="admin-kit-tab-content" id="admin-kit-tab-menu" role="tabpanel" aria-labelledby="admin-kit-tab-btn-menu">
                            <?php
                            $menu_tab = new Settings_Menu_Tab();
                            $menu_tab->render();
                            ?>
                        </div>

                        <!-- Cleanup Tab -->
                        <div class="admin-kit-tab-content" id="admin-kit-tab-cleanup" role="tabpanel" aria-labelledby="admin-kit-tab-btn-cleanup">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-cleanup' );
                            }
                            ?>
                        </div>

                        <!-- Performance Tab -->
                        <div class="admin-kit-tab-content" id="admin-kit-tab-performance" role="tabpanel" aria-labelledby="admin-kit-tab-btn-performance">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-performance' );
                            }
                            ?>
                        </div>

                        <!-- Access Tab -->
                        <div class="admin-kit-tab-content" id="admin-kit-tab-access" role="tabpanel" aria-labelledby="admin-kit-tab-btn-access">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-access' );
                            }
                            ?>
                        </div>

                        <!-- Security Tab -->
                        <div class="admin-kit-tab-content" id="admin-kit-tab-security" role="tabpanel" aria-labelledby="admin-kit-tab-btn-security">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-security' );
                            }
                            ?>
                        </div>

                        <!-- Login Tab -->
                        <div class="admin-kit-tab-content" id="admin-kit-tab-login" role="tabpanel" aria-labelledby="admin-kit-tab-btn-login">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-login' );
                            }
                            ?>
                        </div>

                        <!-- Diagnostics Tab -->
                        <div class="admin-kit-tab-content" id="admin-kit-tab-diagnostics" role="tabpanel" aria-labelledby="admin-kit-tab-btn-diagnostics">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'admin-kit-diagnostics' );
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="admin-kit-settings-submit" id="admin-kit-settings-submit">
                    <?php
                    if ( function_exists( 'submit_button' ) ) {
                        \submit_button( \__( 'Save Changes', 'admin-kit' ), 'primary', 'submit', false, array( 'id' => 'admin-kit-save-button' ) );
                    }
                    ?>
                    <div class="admin-kit-save-message" id="admin-kit-save-message" role="status" aria-live="polite"></div>
                </div>
            </form>
        </div>

        <?php
        // Include scripts
        if ( file_exists( __DIR__ . '/class-admin-kit-settings-scripts.php' ) ) {
            require_once __DIR__ . '/class-admin-kit-settings-scripts.php';
        }

        // Render scripts using the scripts class
        if ( class_exists( 'AdminKit\Modules\Admin\Settings\Settings_Scripts' ) ) {
            $scripts = \AdminKit\Modules\Admin\Settings\Settings_Scripts::getInstance();
            $scripts->render_scripts();
        }
    }
}
