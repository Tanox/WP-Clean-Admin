<?php
/**
 * WPCleanAdmin Settings Page
 *
 * 承载设置页面（Tab 布局 HTML）的渲染，从 Settings 主类抽取。
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version  1.11.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-wpca-settings-menu-tab.php';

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
        $text_domain = defined( 'WPCA_TEXT_DOMAIN' ) ? WPCA_TEXT_DOMAIN : 'wp-clean-admin';
        ?>
        <div class="wrap wpca-settings-wrap" id="wpca-settings-wrap">
            <h1><?php echo \esc_html( ( function_exists( 'get_admin_page_title' ) ? \get_admin_page_title() : 'WP Clean Admin' ) ); ?></h1>

            <form method="post" action="options.php" id="wpca-settings-form" class="wpca-settings-form">
                <?php
                if ( function_exists( 'settings_fields' ) ) {
                    \settings_fields( 'wp-clean-admin' );
                }
                ?>

                <!-- Settings Tabs -->
                <div class="wpca-settings-tabs" id="wpca-settings-tabs">
                    <div class="wpca-tabs-nav" id="wpca-tabs-nav" role="tablist">
                        <button type="button" class="wpca-tab-button active" id="wpca-tab-btn-general" role="tab" aria-selected="true" aria-controls="wpca-tab-general" data-tab="general">
                            <span class="dashicons dashicons-admin-generic"></span>
                            <?php echo \esc_html( \__( 'General', $text_domain ) ); ?>
                        </button>
                        <button type="button" class="wpca-tab-button" id="wpca-tab-btn-menu" role="tab" aria-selected="false" aria-controls="wpca-tab-menu" data-tab="menu">
                            <span class="dashicons dashicons-menu-alt"></span>
                            <?php echo \esc_html( \__( 'Menu', $text_domain ) ); ?>
                        </button>
                        <button type="button" class="wpca-tab-button" id="wpca-tab-btn-cleanup" role="tab" aria-selected="false" aria-controls="wpca-tab-cleanup" data-tab="cleanup">
                            <span class="dashicons dashicons-clipboard"></span>
                            <?php echo \esc_html( \__( 'Cleanup', $text_domain ) ); ?>
                        </button>
                        <button type="button" class="wpca-tab-button" id="wpca-tab-btn-performance" role="tab" aria-selected="false" aria-controls="wpca-tab-performance" data-tab="performance">
                            <span class="dashicons dashicons-chart-line"></span>
                            <?php echo \esc_html( \__( 'Performance', $text_domain ) ); ?>
                        </button>
                        <button type="button" class="wpca-tab-button" id="wpca-tab-btn-access" role="tab" aria-selected="false" aria-controls="wpca-tab-access" data-tab="access">
                            <span class="dashicons dashicons-groups"></span>
                            <?php echo \esc_html( \__( 'Access', $text_domain ) ); ?>
                        </button>
                        <button type="button" class="wpca-tab-button" id="wpca-tab-btn-security" role="tab" aria-selected="false" aria-controls="wpca-tab-security" data-tab="security">
                            <span class="dashicons dashicons-shield"></span>
                            <?php echo \esc_html( \__( 'Security', $text_domain ) ); ?>
                        </button>
                        <button type="button" class="wpca-tab-button" id="wpca-tab-btn-login" role="tab" aria-selected="false" aria-controls="wpca-tab-login" data-tab="login">
                            <span class="dashicons dashicons-admin-users"></span>
                            <?php echo \esc_html( \__( 'Login', $text_domain ) ); ?>
                        </button>
                        <button type="button" class="wpca-tab-button" id="wpca-tab-btn-diagnostics" role="tab" aria-selected="false" aria-controls="wpca-tab-diagnostics" data-tab="diagnostics">
                            <span class="dashicons dashicons-heart"></span>
                            <?php echo \esc_html( \__( 'Diagnostics', $text_domain ) ); ?>
                        </button>
                    </div>

                    <div class="wpca-tabs-content" id="wpca-tabs-content">
                        <!-- General Tab -->
                        <div class="wpca-tab-content active" id="wpca-tab-general" role="tabpanel" aria-labelledby="wpca-tab-btn-general">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'wp-clean-admin-general' );
                            }
                            ?>
                        </div>

                        <!-- Menu Tab -->
                        <div class="wpca-tab-content" id="wpca-tab-menu" role="tabpanel" aria-labelledby="wpca-tab-btn-menu">
                            <?php
                            $menu_tab = new Settings_Menu_Tab();
                            $menu_tab->render();
                            ?>
                        </div>

                        <!-- Cleanup Tab -->
                        <div class="wpca-tab-content" id="wpca-tab-cleanup" role="tabpanel" aria-labelledby="wpca-tab-btn-cleanup">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'wp-clean-admin-cleanup' );
                            }
                            ?>
                        </div>

                        <!-- Performance Tab -->
                        <div class="wpca-tab-content" id="wpca-tab-performance" role="tabpanel" aria-labelledby="wpca-tab-btn-performance">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'wp-clean-admin-performance' );
                            }
                            ?>
                        </div>

                        <!-- Access Tab -->
                        <div class="wpca-tab-content" id="wpca-tab-access" role="tabpanel" aria-labelledby="wpca-tab-btn-access">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'wp-clean-admin-access' );
                            }
                            ?>
                        </div>

                        <!-- Security Tab -->
                        <div class="wpca-tab-content" id="wpca-tab-security" role="tabpanel" aria-labelledby="wpca-tab-btn-security">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'wp-clean-admin-security' );
                            }
                            ?>
                        </div>

                        <!-- Login Tab -->
                        <div class="wpca-tab-content" id="wpca-tab-login" role="tabpanel" aria-labelledby="wpca-tab-btn-login">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'wp-clean-admin-login' );
                            }
                            ?>
                        </div>

                        <!-- Diagnostics Tab -->
                        <div class="wpca-tab-content" id="wpca-tab-diagnostics" role="tabpanel" aria-labelledby="wpca-tab-btn-diagnostics">
                            <?php
                            if ( function_exists( 'do_settings_sections' ) ) {
                                \do_settings_sections( 'wp-clean-admin-diagnostics' );
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="wpca-settings-submit" id="wpca-settings-submit">
                    <?php
                    if ( function_exists( 'submit_button' ) ) {
                        \submit_button( \__( 'Save Changes', $text_domain ), 'primary', 'submit', false, array( 'id' => 'wpca-save-button' ) );
                    }
                    ?>
                    <div class="wpca-save-message" id="wpca-save-message" role="status" aria-live="polite"></div>
                </div>
            </form>
        </div>

        <?php
        // Include scripts
        if ( file_exists( __DIR__ . '/class-wpca-settings-scripts.php' ) ) {
            require_once __DIR__ . '/class-wpca-settings-scripts.php';
        }

        // Render scripts using the scripts class
        if ( class_exists( 'WPCleanAdmin\Modules\Admin\Settings\Settings_Scripts' ) ) {
            $scripts = \WPCleanAdmin\Modules\Admin\Settings\Settings_Scripts::getInstance();
            $scripts->render_scripts();
        }
    }
}
