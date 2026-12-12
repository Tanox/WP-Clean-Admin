<?php
/**
 * AdminKit Settings Validation Class
 *
 * 按 `Settings_Field_Definitions` 的声明校验并规范化设置值；
 * 未在声明中的既有键（菜单定制、权限、自定义角色等）原样保留，避免保存设置时被清空。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version  3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-settings-field-definitions.php';

/**
 * Settings_Validation 类。
 */
class Settings_Validation {

    /**
     * 成员说明。
     *
     * @var mixed
     */
    private static $instance = null;

    /**
     * 获取单例
     *
     * @return Settings_Validation
     */
    public static function getInstance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * 执行 __construct。
     *
     * @return void
     */
    private function __construct() {}

    /**
     * 校验设置输入
     *
     * @param array|mixed $input 表单提交的设置数据.
     * @return array
     */
    public function validate( $input ) {
        $existing  = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : \get_option( 'admin_kit_settings', array() );
        $validated = is_array( $existing ) ? $existing : array();

        if ( ! is_array( $input ) ) {
            return $validated;
        }

        foreach ( Settings_Field_Definitions::groups() as $group => $group_config ) {
            $fields = Settings_Field_Definitions::group_fields( $group );
            if ( empty( $fields ) ) {
                continue;
            }

            if ( ! isset( $validated[ $group ] ) || ! is_array( $validated[ $group ] ) ) {
                $validated[ $group ] = array();
            }

            foreach ( $fields as $field ) {
                $validated[ $group ][ $field['id'] ] = $this->sanitize_field( $field, $input, $group );
            }
        }

        return $validated;
    }

    /**
     * 按字段类型规范化单个值
     *
     * @param array  $field 字段声明.
     * @param array  $input 表单输入.
     * @param string $group 分组名.
     * @return mixed
     */
    private function sanitize_field( array $field, array $input, string $group ) {
        $raw = isset( $input[ $group ][ $field['id'] ] ) ? $input[ $group ][ $field['id'] ] : null;

        switch ( $field['type'] ) {
            case 'checkbox':
                // 未勾选的复选框不会出现在提交数据中，按关闭处理；
                // 数组/对象等异常输入不得触发 Array to string 警告。
                $checkbox_value = is_scalar( $raw ) ? (string) $raw : '';

                return ( '' !== $checkbox_value && '0' !== $checkbox_value ) ? 1 : 0;

            case 'number':
                // 非法输入回退到字段声明的默认值，再无条件按声明区间钳制。
                // 旧实现仅在 $value > 0 时钳制，导致 0 / 负数绕过 min（如 max_login_attempts=-5）。
                $default = isset( $field['value'] ) && is_numeric( $field['value'] ) ? (int) $field['value'] : 0;
                $value   = is_numeric( $raw ) ? (int) $raw : $default;

                if ( isset( $field['min'] ) && is_numeric( $field['min'] ) ) {
                    $value = max( $value, (int) $field['min'] );
                }
                if ( isset( $field['max'] ) && is_numeric( $field['max'] ) ) {
                    $value = min( $value, (int) $field['max'] );
                }

                return $value;

            case 'select':
                $options = isset( $field['options'] ) ? $field['options'] : array();
                if ( is_string( $raw ) && isset( $options[ $raw ] ) ) {
                    return $raw;
                }

                // 非法值回退到首个合法选项
                $keys = array_keys( $options );

                return empty( $keys ) ? '' : (string) $keys[0];

            case 'url':
                $value = is_string( $raw ) ? $raw : '';

                return function_exists( '\esc_url_raw' ) ? \esc_url_raw( $value ) : $value;

            case 'textarea':
                $value = is_string( $raw ) ? $raw : '';

                return function_exists( '\wp_kses_post' ) ? \wp_kses_post( $value ) : $value;

            default:
                $value = is_string( $raw ) ? $raw : '';

                return function_exists( '\sanitize_text_field' ) ? \sanitize_text_field( $value ) : $value;
        }
    }
}
