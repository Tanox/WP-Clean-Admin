<?php
/**
 * WPCleanAdmin Settings Field Definitions
 *
 * 设置字段的唯一声明源：id / 标题 / 类型 / 分组 / 所属 Tab。
 * 设置页渲染（`Settings_Fields`）与保存校验（`Settings_Validation`）均以此为准。
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version 2.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

namespace WPCleanAdmin\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 设置字段声明集合
 */
class Settings_Field_Definitions {

    /**
     * 分组与默认 Tab 的映射
     *
     * Tab 取值与 `Settings::register_settings()` 注册的页面一致
     * （general / cleanup / performance / access / security / login / diagnostics）；单字段可用 `tab` 覆盖。
     *
     * @return array
     */
    public static function groups(): array {
        return array(
            'general'     => array( 'tab' => 'general' ),
            'resources'   => array( 'tab' => 'performance' ),
            'performance' => array( 'tab' => 'performance' ),
            'permissions' => array( 'tab' => 'access' ),
            'security'    => array( 'tab' => 'security' ),
            'login'       => array( 'tab' => 'login' ),
            'diagnostics' => array( 'tab' => 'diagnostics' ),
        );
    }

    /**
     * 获取指定分组的字段声明
     *
     * @param string $group 分组名.
     * @return array
     */
    public static function group_fields( string $group ): array {
        $fields = self::fields();

        return isset( $fields[ $group ] ) ? $fields[ $group ] : array();
    }

    /**
     * 获取全部字段声明（按分组组织）
     *
     * @return array
     */
    public static function fields(): array {
        return array(
            'general'     => array(
                self::field( 'dashboard_widget', \__( 'Show Dashboard Widget', 'admin-kit-chan' ), 'checkbox', \__( 'Show the Admin Kit Chan overview widget on the dashboard. Uncheck it to remove the widget entirely.', 'admin-kit-chan' ) ),
                self::field(
                    'log_level',
                    \__( 'Log Level', 'admin-kit-chan' ),
                    'select',
                    \__( 'Minimum level written to the plugin log.', 'admin-kit-chan' ),
                    array(
                        'value'   => 'notice',
                        'options' => array(
                            'debug'    => \__( 'Debug', 'admin-kit-chan' ),
                            'info'     => \__( 'Info', 'admin-kit-chan' ),
                            'notice'   => \__( 'Notice', 'admin-kit-chan' ),
                            'warning'  => \__( 'Warning', 'admin-kit-chan' ),
                            'error'    => \__( 'Error', 'admin-kit-chan' ),
                            'critical' => \__( 'Critical', 'admin-kit-chan' ),
                        ),
                    )
                ),
                self::field( 'clean_admin_bar', \__( 'Clean Admin Bar', 'admin-kit-chan' ), 'checkbox', \__( 'Remove site name, comments, new content and similar nodes from the admin bar.', 'admin-kit-chan' ), array( 'tab' => 'cleanup' ) ),
                self::field( 'clean_dashboard', \__( 'Clean Dashboard', 'admin-kit-chan' ), 'checkbox', \__( 'Remove the default dashboard widgets and the welcome panel.', 'admin-kit-chan' ), array( 'tab' => 'cleanup' ) ),
                self::field( 'remove_wp_logo', \__( 'Remove WP Logo', 'admin-kit-chan' ), 'checkbox', \__( 'Hide the WordPress logo node in the admin bar.', 'admin-kit-chan' ), array( 'tab' => 'cleanup' ) ),
            ),
            'resources'   => array(
                self::field( 'disable_emojis', \__( 'Disable Emojis', 'admin-kit-chan' ), 'checkbox', \__( 'Remove the WordPress emoji detection script and styles.', 'admin-kit-chan' ) ),
                self::field( 'disable_embed', \__( 'Disable Embeds', 'admin-kit-chan' ), 'checkbox', \__( 'Remove oEmbed host scripts and discovery links from the front end.', 'admin-kit-chan' ) ),
                self::field( 'disable_heartbeat', \__( 'Disable Heartbeat', 'admin-kit-chan' ), 'checkbox', \__( 'Deregister the Heartbeat API polling script.', 'admin-kit-chan' ) ),
                self::field( 'remove_admin_toolbar', \__( 'Hide Admin Toolbar', 'admin-kit-chan' ), 'checkbox', \__( 'Hide the admin toolbar on the front end.', 'admin-kit-chan' ), array( 'tab' => 'cleanup' ) ),
            ),
            'performance' => array(
                self::field( 'cache_enabled', \__( 'Enable Cache', 'admin-kit-chan' ), 'checkbox', \__( 'Enable the built-in API and file cache layer.', 'admin-kit-chan' ), array( 'value' => 1 ) ),
                self::field(
                    'cache_expiration',
                    \__( 'Cache Expiration', 'admin-kit-chan' ),
                    'number',
                    \__( 'Cache lifetime in seconds (60 - 86400).', 'admin-kit-chan' ),
                    array(
                    'value' => 3600,
                    'min' => 60,
                    'max' => 86400,
                    'step' => 60,
                    )
                ),
            ),
            'permissions' => array(
                self::field( 'restrict_admin_access', \__( 'Restrict Admin Access', 'admin-kit-chan' ), 'checkbox', \__( 'Redirect users without the manage_options capability away from wp-admin.', 'admin-kit-chan' ) ),
                self::field( 'restrict_specific_pages', \__( 'Restrict Specific Pages', 'admin-kit-chan' ), 'checkbox', \__( 'Redirect non-administrators away from the admin pages listed below.', 'admin-kit-chan' ) ),
                self::field( 'restricted_pages', \__( 'Restricted Pages', 'admin-kit-chan' ), 'textarea', \__( 'One admin page slug per line (for example: tools.php, options-general.php).', 'admin-kit-chan' ) ),
                self::field( 'restrict_features', \__( 'Restrict Privileged Features', 'admin-kit-chan' ), 'checkbox', \__( 'Remove plugin, theme and import/export capabilities from users who cannot manage options.', 'admin-kit-chan' ) ),
            ),
            'security'    => array(
                self::field( 'hide_wp_version', \__( 'Hide WP Version', 'admin-kit-chan' ), 'checkbox', \__( 'Remove the generator meta tag from the front end.', 'admin-kit-chan' ) ),
                self::field( 'disable_xmlrpc', \__( 'Disable XML-RPC', 'admin-kit-chan' ), 'checkbox', \__( 'Reject XML-RPC authentication and drop the XML-RPC method table.', 'admin-kit-chan' ) ),
                self::field( 'restrict_rest_api', \__( 'Restrict REST API', 'admin-kit-chan' ), 'checkbox', \__( 'Return 403 for anonymous REST requests; authenticated users are unaffected.', 'admin-kit-chan' ) ),
                self::field( 'two_factor_auth', \__( 'Enable Two-Factor Auth', 'admin-kit-chan' ), 'checkbox', \__( 'Require a TOTP code at login for accounts with two-factor enabled in their profile.', 'admin-kit-chan' ) ),
            ),
            'login'       => array(
                self::field( 'login_captcha', \__( 'Login CAPTCHA', 'admin-kit-chan' ), 'checkbox', \__( 'Require an image CAPTCHA on the login form (requires the GD extension).', 'admin-kit-chan' ) ),
                self::field( 'restrict_login_attempts', \__( 'Limit Login Attempts', 'admin-kit-chan' ), 'checkbox', \__( 'Lock out an IP address after too many failed login attempts.', 'admin-kit-chan' ), array( 'tab' => 'access' ) ),
                self::field(
                    'max_login_attempts',
                    \__( 'Max Login Attempts', 'admin-kit-chan' ),
                    'number',
                    \__( 'Failed attempts allowed per IP before lock-out (1 - 20).', 'admin-kit-chan' ),
                    array(
                    'tab' => 'access',
                    'value' => 5,
                    'min' => 1,
                    'max' => 20,
                    'step' => 1,
                    )
                ),
                self::field(
                    'lockout_duration',
                    \__( 'Lockout Duration', 'admin-kit-chan' ),
                    'number',
                    \__( 'Lock-out window in seconds (60 - 86400).', 'admin-kit-chan' ),
                    array(
                    'tab' => 'access',
                    'value' => 300,
                    'min' => 60,
                    'max' => 86400,
                    'step' => 60,
                    )
                ),
                self::field( 'login_logo_url', \__( 'Login Logo URL', 'admin-kit-chan' ), 'url', \__( 'Replace the WordPress login logo. Leave empty to keep the default.', 'admin-kit-chan' ) ),
                self::field( 'login_background_url', \__( 'Login Background URL', 'admin-kit-chan' ), 'url', \__( 'Set a full background image for the login page. Leave empty to keep the default.', 'admin-kit-chan' ) ),
                self::field( 'login_header_url', \__( 'Login Header URL', 'admin-kit-chan' ), 'url', \__( 'Target URL of the login page logo link.', 'admin-kit-chan' ) ),
                self::field( 'login_header_title', \__( 'Login Header Title', 'admin-kit-chan' ), 'text', \__( 'Title attribute of the login page logo link.', 'admin-kit-chan' ) ),
                self::field( 'login_footer_content', \__( 'Login Footer Content', 'admin-kit-chan' ), 'textarea', \__( 'Optional text or basic HTML shown below the login form.', 'admin-kit-chan' ) ),
                self::field( 'login_body_class', \__( 'Login Body Class', 'admin-kit-chan' ), 'text', \__( 'Extra CSS class added to the login page body.', 'admin-kit-chan' ) ),
            ),
            'diagnostics' => array(
                self::field( 'enable_diagnostics', \__( 'Enable Diagnostics', 'admin-kit-chan' ), 'checkbox', \__( 'Run the built-in site health checks.', 'admin-kit-chan' ), array( 'value' => 1 ) ),
                self::field( 'auto_run_diagnostics', \__( 'Auto Run Diagnostics', 'admin-kit-chan' ), 'checkbox', \__( 'Refresh the health report automatically on dashboard load (cached for 12 hours).', 'admin-kit-chan' ) ),
                self::field( 'show_warnings', \__( 'Show Warnings', 'admin-kit-chan' ), 'checkbox', \__( 'Show an admin notice when the health check finds problems.', 'admin-kit-chan' ), array( 'value' => 1 ) ),
                self::field(
                    'severity_filter',
                    \__( 'Severity Filter', 'admin-kit-chan' ),
                    'select',
                    \__( 'Minimum severity shown in the admin notice.', 'admin-kit-chan' ),
                    array(
                        'value'   => 'all',
                        'options' => array(
                            'all'      => \__( 'All severities', 'admin-kit-chan' ),
                            'critical' => \__( 'Critical only', 'admin-kit-chan' ),
                            'high'     => \__( 'Critical and high', 'admin-kit-chan' ),
                            'medium'   => \__( 'Medium and above', 'admin-kit-chan' ),
                        ),
                    )
                ),
            ),
        );
    }

    /**
     * 构造单条字段声明
     *
     * @param string $id 字段 id（对应 `wpak_settings[group][id]`）.
     * @param string $title 字段标题.
     * @param string $type 字段类型（checkbox / select / number / text / textarea / url）.
     * @param string $description 字段说明.
     * @param array  $extra 额外属性（tab / options / min / max / step / value）.
     * @return array
     */
    private static function field( string $id, string $title, string $type, string $description, array $extra = array() ): array {
        return array_merge(
            array(
                'id'          => $id,
                'title'       => $title,
                'type'        => $type,
                'description' => $description,
            ),
            $extra
        );
    }
}
