<?php
/**
 * AdminKit Settings Field Definitions
 *
 * 设置字段的唯一声明源：id / 标题 / 类型 / 分组 / 所属 Tab。
 * 设置页渲染（`Settings_Fields`）与保存校验（`Settings_Validation`）均以此为准。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 引入拆分出的字段声明集合
require_once __DIR__ . '/class-admin-kit-settings-field-definitions-fields-tasks.php';

/**
 * 设置字段声明集合
 */
class Settings_Field_Definitions {

    use SettingsFieldDefinitionsFields;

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
     * 构造单条字段声明
     *
     * @param string $id 字段 id（对应 `admin_kit_settings[group][id]`）.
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
