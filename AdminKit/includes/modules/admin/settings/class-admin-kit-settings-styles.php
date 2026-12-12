<?php
/**
 * AdminKit Settings Styles
 *
 * 设置页面内联样式。CSS 源已抽离至 assets/css/admin-kit-settings.css（E-2 资产），
 * 此处内联包含该资产以保留渲染行为，主类文件不再内联超长 CSS（§4.5）。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.0.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 设置页面内联样式类
 */
class Settings_Styles {

    /**
     * 输出设置页内联样式。
     *
     * CSS 已抽离至 assets/css/admin-kit-settings.css（E-2），此处内联包含该资产，
     * 既保持渲染行为不变，又避免本文件内联超长 CSS（§4.5）。
     *
     * @return void
     */
    public function render(): void {
        $css_files = array(
            defined( 'ADMIN_KIT_PLUGIN_DIR' ) ? ADMIN_KIT_PLUGIN_DIR . 'assets/css/admin-kit-settings.css' : '',
            defined( 'ADMIN_KIT_PLUGIN_DIR' ) ? ADMIN_KIT_PLUGIN_DIR . 'assets/css/admin-kit-settings-responsive.css' : '',
        );

        ?>
        <style type="text/css">
        <?php
        foreach ( $css_files as $css_file ) {
            if ( '' === $css_file || ! \file_exists( $css_file ) ) {
                continue;
            }
            // 只读取 CSS 文本，不使用 include，避免资产文件被篡改后执行 PHP。
            $css = \file_get_contents( $css_file );
            if ( false !== $css ) {
                echo $css; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 本地静态样式文件
            }
        }
        ?>
        </style>
        <?php
    }
}
