<?php
/**
 * AdminKit Settings Render Tasks
 *
 * 设置区段说明与设置页渲染，公开 API 不变。
 * 主类 `Settings` 通过 `use SettingsRenderTasks;` 组合。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Settings render tasks
 */
trait SettingsRenderTasks {

    /**
     * 执行 render_general_settings_section。
     *
     * @return void
     */
    public function render_general_settings_section() {
        $this->render_section_description( \__( 'Configure general settings for Admin Kit plugin.', 'admin-kit' ) );
    }

    /**
     * 执行 render_cleanup_settings_section。
     *
     * @return void
     */
    public function render_cleanup_settings_section() {
        $this->render_section_description( \__( 'Configure cleanup settings for Admin Kit plugin.', 'admin-kit' ) );
    }

    /**
     * 执行 render_performance_settings_section。
     *
     * @return void
     */
    public function render_performance_settings_section() {
        $this->render_section_description( \__( 'Configure performance optimization settings for Admin Kit plugin.', 'admin-kit' ) );
    }

    /**
     * 执行 render_access_settings_section。
     *
     * @return void
     */
    public function render_access_settings_section() {
        $this->render_section_description( \__( 'Configure admin access and login attempt restrictions for Admin Kit plugin.', 'admin-kit' ) );
    }

    /**
     * 执行 render_security_settings_section。
     *
     * @return void
     */
    public function render_security_settings_section() {
        $this->render_section_description( \__( 'Configure security hardening settings for Admin Kit plugin.', 'admin-kit' ) );
    }

    /**
     * 执行 render_login_settings_section。
     *
     * @return void
     */
    public function render_login_settings_section() {
        $this->render_section_description( \__( 'Configure login page protection and appearance for Admin Kit plugin.', 'admin-kit' ) );
    }

    /**
     * 执行 render_diagnostics_settings_section。
     *
     * @return void
     */
    public function render_diagnostics_settings_section() {
        $this->render_section_description( \__( 'Configure built-in site health diagnostics.', 'admin-kit' ) );
    }

    /**
     * 输出区段说明（统一转义）
     *
     * @param string $description 说明文本.
     * @return void
     */
    private function render_section_description( $description ): void {
        if ( function_exists( '\esc_html' ) ) {
            echo '<p>' . \esc_html( $description ) . '</p>';
            return;
        }

        echo '<p>' . htmlspecialchars( $description, ENT_QUOTES, 'UTF-8' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 输出已按用途转义
    }

    /**
     * 执行 render_settings_page。
     *
     * @return void
     */
    public function render_settings_page() {
        // 菜单注册已带能力校验，这里再次显式校验，防止直接调用渲染入口时越权。
        if ( ! \current_user_can( 'manage_options' ) ) {
            \wp_die( \esc_html__( 'You do not have sufficient permissions to access this page.', 'admin-kit' ) );
        }

        $page = new Settings_Page();
        $page->render();
    }
}
