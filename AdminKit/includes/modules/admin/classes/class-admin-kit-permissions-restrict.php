<?php
/**
 * AdminKit Permissions Restrict
 *
 * 承载后台访问与特定页面的限制/重定向逻辑，从 Permissions 主类抽取。
 *
 * @package AdminKit
 * @version  3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 权限限制类（后台访问/页面重定向）
 */
class Permissions_Restrict {

    /**
     * Restrict access to admin pages
     *
     * @return void
     */
    public function restrict_admin_access(): void {
        // AJAX / REST / Cron 请求不参与重定向，避免破坏后台异步请求
        if (
            ( defined( 'DOING_AJAX' ) && DOING_AJAX )
            || ( defined( 'DOING_CRON' ) && DOING_CRON )
            || ( defined( 'REST_REQUEST' ) && REST_REQUEST )
        ) {
            return;
        }

        // Load settings
        $settings = \admin_kit_get_settings();

        // Check if admin access restriction is enabled
        if ( isset( $settings['permissions']['restrict_admin_access'] ) && $settings['permissions']['restrict_admin_access'] ) {
            // Check if user has access to admin area
            if ( ! ( function_exists( 'current_user_can' ) && \current_user_can( 'manage_options' ) ) ) {
                // Redirect non-administrators to front-end
                if ( function_exists( 'wp_safe_redirect' ) && function_exists( 'home_url' ) ) {
                    \wp_safe_redirect( \home_url() );
                    exit;
                }
            }
        }
    }

    /**
     * Restrict access to specific admin pages
     *
     * @return void
     */
    public function restrict_specific_admin_pages(): void {
        // AJAX / REST / Cron 请求不参与页面重定向，避免破坏后台异步请求。
        if ( ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ( defined( 'DOING_CRON' ) && DOING_CRON ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
            return;
        }

        // Load settings
        $settings = \admin_kit_get_settings();

        // Check if specific admin page restriction is enabled
        if ( ! empty( $settings['permissions']['restrict_specific_pages'] ) ) {
            // Plugin pages use ?page=slug; core pages are exposed via $pagenow.
            $page_raw = ( isset( $_GET['page'] ) && is_string( $_GET['page'] ) ) ? \wp_unslash( $_GET['page'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
            if ( '' === $page_raw && isset( $GLOBALS['pagenow'] ) && is_string( $GLOBALS['pagenow'] ) ) {
                $page_raw = $GLOBALS['pagenow'];
            }
            $current_page = $this->normalize_page_slug( $page_raw );

            // Normalize the textarea value (one slug per line) into a clean slug list.
            $restricted_pages = $this->get_restricted_pages( $settings );
            if ( '' !== $current_page && in_array( $current_page, $restricted_pages, true ) ) {
                // Check if user has access to restricted page
                if ( ! ( function_exists( 'current_user_can' ) && \current_user_can( 'manage_options' ) ) ) {
                    // 仪表盘/后台入口本身被限制时不能重定向回 admin_url()，否则形成循环。
                    $dashboard_pages = array( 'index.php', 'admin.php' );
                    $redirect_url    = in_array( $current_page, $dashboard_pages, true )
                        ? ( function_exists( 'home_url' ) ? \home_url() : '' )
                        : ( function_exists( 'admin_url' ) ? \admin_url() : '' );

                    if ( '' !== $redirect_url && function_exists( 'wp_safe_redirect' ) ) {
                        \wp_safe_redirect( $redirect_url );
                        exit;
                    }
                }
            }
        }
    }

    /**
     * Parse the restricted-pages setting into a sanitized slug list.
     *
     * Accepts a newline/comma separated string (textarea) or a pre-built array
     * (legacy / imported settings) and returns unique sanitized slugs.
     *
     * @param array $settings Plugin settings.
     * @return array List of restricted page slugs.
     */
    private function get_restricted_pages( array $settings ): array {
        $raw = isset( $settings['permissions']['restricted_pages'] ) ? $settings['permissions']['restricted_pages'] : array();

        if ( is_string( $raw ) ) {
            $raw = preg_split( '/[\r\n,]+/', $raw );
        }

        if ( ! is_array( $raw ) ) {
            return array();
        }

        $pages = array();
        foreach ( $raw as $page ) {
            if ( ! is_string( $page ) || '' === trim( $page ) ) {
                continue;
            }

            $slug = $this->normalize_page_slug( $page );
            if ( '' !== $slug ) {
                $pages[ $slug ] = $slug;
            }
        }

        return array_values( $pages );
    }

    /**
     * Normalize an admin page identifier to a comparable slug.
     *
     * Keeps dots so core file names such as tools.php can be compared, while
     * still whitelisting characters to avoid injection via crafted input.
     *
     * @param mixed $value Raw page identifier.
     * @return string Normalized slug, or empty string when invalid.
     */
    private function normalize_page_slug( $value ): string {
        if ( ! is_string( $value ) ) {
            return '';
        }

        $slug = strtolower( trim( $value ) );

        return preg_replace( '/[^a-z0-9_.\-]/', '', $slug );
    }
}
