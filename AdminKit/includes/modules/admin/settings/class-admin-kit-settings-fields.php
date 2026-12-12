<?php
/**
 * AdminKit Settings Fields
 *
 * 按 `Settings_Field_Definitions` 的声明，把字段注册到对应 Tab 的 settings page。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
require_once __DIR__ . '/class-admin-kit-settings-field-renderers.php';
require_once __DIR__ . '/class-admin-kit-settings-field-definitions.php';
require_once __DIR__ . '/class-admin-kit-settings-fields-render-tasks.php';
/**
 * Settings Fields class
 */
class Settings_Fields {
    use SettingsFieldsRenderTasks;

    /**
     * 单例实例
     *
     * @var Settings_Fields|null
     */
    private static $instance = null;
    /**
     * 字段渲染器
     *
     * @var Settings_Field_Renderers
     */
    private $renderers;
    /**
     * 获取单例
     *
     * @return Settings_Fields
     */
    public static function getInstance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    /**
     * Constructor
     *
     * @return void
     */
    public function __construct() {
        $this->renderers = new Settings_Field_Renderers();
    }
    /**
     * Register all settings fields
     *
     * 区段由 `Settings::register_settings()` 注册，这里只把字段挂到区段上，
     * 避免同一 Tab 出现两个同名区段。
     *
     * @return mixed
     */
    public function register_fields() {
        if ( ! function_exists( '\add_settings_field' ) ) {
            return;
        }
        foreach ( Settings_Field_Definitions::groups() as $group => $group_config ) {
            foreach ( Settings_Field_Definitions::group_fields( $group ) as $field ) {
                $tab              = isset( $field['tab'] ) ? $field['tab'] : $group_config['tab'];
                $section          = 'admin_kit_' . $tab . '_settings';
                $field['group']   = $group;
                $field['section'] = $section;
                \add_settings_field(
                    $field['id'],
                    $field['title'],
                    array( $this, 'render_field' ),
                    'admin-kit-' . $tab,
                    $section,
                    $field
                );
            }
        }
    }
    /**
     * Render a single field
     *
     * @param array $args Field declaration plus group/section.
     * @return mixed
     */
    public function render_field( $args ) {
        $callback = 'render_' . ( isset( $args['type'] ) ? $args['type'] : '' ) . '_field';
        if ( ! method_exists( $this->renderers, $callback ) ) {
            return;
        }
        $id       = isset( $args['id'] ) ? $args['id'] : '';
        $group    = isset( $args['group'] ) ? $args['group'] : 'general';
        $default  = isset( $args['value'] ) ? $args['value'] : '';
        $settings = function_exists( '\admin_kit_get_settings' )
            ? \admin_kit_get_settings()
            : \get_option( 'admin_kit_settings', array() );
        $nested   = ( is_array( $settings ) && isset( $settings[ $group ] )
            && is_array( $settings[ $group ] ) && array_key_exists( $id, $settings[ $group ] ) )
            ? $settings[ $group ][ $id ]
            : null;
        // 嵌套值优先；未保存时回退到独立 option 键，兼容旧版单独存储的设置。
        // array_key_exists 保证 0/false 正确回显。
        $args['value'] = null !== $nested ? $nested : \get_option( $id, $default );
        $args['name']  = 'admin_kit_settings[' . $group . '][' . $id . ']';
        $this->renderers->{$callback}( $args );
    }
}
