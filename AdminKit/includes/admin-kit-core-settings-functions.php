<?php
/**
 * AdminKit Core Settings Functions
 *
 * 承载插件选项的读取、写入与递归消毒，从 admin-kit-core-functions.php 按职责抽取。
 *
 * @package AdminKit
 * @version 3.0.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.10
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get plugin settings
 *
 * @param string $key Specific setting key to get.
 * @param mixed  $default Default value if setting not found.
 * @return mixed Plugin settings or specific setting value
 */
function admin_kit_get_settings( $key = '', $default = false ) {
    // 请求级记忆化：避免同一请求内重复读取全量设置
    if ( ! array_key_exists( 'admin_kit_settings_cache', $GLOBALS ) ) {
        $settings                            = function_exists( 'get_option' ) ? \get_option( 'admin_kit_settings', array() ) : array();
        $settings                            = function_exists( 'admin_kit_default_settings' ) && function_exists( 'admin_kit_merge_settings' )
            ? \admin_kit_merge_settings( \admin_kit_default_settings(), is_array( $settings ) ? $settings : array() )
            : ( is_array( $settings ) ? $settings : array() );
        $GLOBALS['admin_kit_settings_cache'] = $settings;
    }

    $settings = $GLOBALS['admin_kit_settings_cache'];

    if ( empty( $key ) ) {
        return $settings;
    }

    return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
}

/**
 * 失效请求级设置缓存（写路径调用）
 *
 * @return void
 */
function admin_kit_flush_settings_cache() {
    unset( $GLOBALS['admin_kit_settings_cache'] );
}

/**
 * Update plugin settings
 *
 * @param array $settings Settings to update.
 * @return bool Update result
 */
function admin_kit_update_settings( $settings ) {
    // Validate input is an array
    if ( ! is_array( $settings ) ) {
        return false;
    }

    // Filter settings to ensure they are valid
    $validated_settings = array();

    foreach ( $settings as $key => $value ) {
        // Sanitize key
        $sanitized_key = function_exists( 'sanitize_key' ) ? \sanitize_key( $key ) : $key;

        // Validate and sanitize value based on type
        if ( is_array( $value ) ) {
            // Recursively validate nested arrays
            $sanitized_value = admin_kit_sanitize_nested_array( $value );
        } elseif ( is_string( $value ) ) {
            $sanitized_value = function_exists( 'sanitize_text_field' ) ? \sanitize_text_field( $value ) : $value;
        } elseif ( is_int( $value ) ) {
            $sanitized_value = $value;
        } elseif ( is_float( $value ) ) {
            $sanitized_value = $value;
        } elseif ( is_numeric( $value ) ) {
            $sanitized_value = (string) $value === (string) (int) $value ? (int) $value : (float) $value;
        } elseif ( is_bool( $value ) ) {
            $sanitized_value = $value;
        } else {
            // Skip invalid types
            continue;
        }

        $validated_settings[ $sanitized_key ] = $sanitized_value;
    }

    // Allow other plugins to modify settings before saving
    if ( function_exists( 'apply_filters' ) ) {
        $filtered = \apply_filters( 'admin_kit_update_settings', $validated_settings );
        if ( is_array( $filtered ) ) {
            $validated_settings = $filtered;
        }
    }

    // 合并现有设置：update API 允许只提交部分分组，不能因缺失分组而清空其它设置。
    // admin_kit_merge_settings( $defaults, $current ) 的语义是「$current 覆盖 $defaults」，
    // 因此新值必须放在第二参数，缺失分组才会保留既有值。
    $existing = function_exists( 'admin_kit_get_settings' )
        ? \admin_kit_get_settings()
        : ( function_exists( 'get_option' ) ? \get_option( 'admin_kit_settings', array() ) : array() );
    $merged   = ( function_exists( 'admin_kit_merge_settings' ) && is_array( $existing ) )
        ? \admin_kit_merge_settings( $existing, $validated_settings )
        : $validated_settings;

    $updated = function_exists( 'update_option' ) ? \update_option( 'admin_kit_settings', $merged ) : false;

    // 写路径后失效请求级缓存，保证同请求内读取到最新设置
    admin_kit_flush_settings_cache();

    if ( $updated ) {
        return true;
    }

    // WordPress 在值未变化时返回 false；写入后读回一致应视为成功。
    $stored = function_exists( 'get_option' ) ? \get_option( 'admin_kit_settings', array() ) : array();

    return is_array( $stored ) && $stored === $merged;
}

/**
 * Sanitize nested array recursively
 *
 * @param array $array Array to sanitize.
 * @return array Sanitized array
 */
function admin_kit_sanitize_nested_array( $array ) {
    $sanitized = array();

    foreach ( $array as $key => $value ) {
        $sanitized_key = function_exists( 'sanitize_key' ) ? \sanitize_key( $key ) : $key;

        if ( is_array( $value ) ) {
            $sanitized[ $sanitized_key ] = admin_kit_sanitize_nested_array( $value );
        } elseif ( is_string( $value ) ) {
            $sanitized[ $sanitized_key ] = function_exists( 'sanitize_text_field' ) ? \sanitize_text_field( $value ) : $value;
        } elseif ( is_int( $value ) ) {
            $sanitized[ $sanitized_key ] = $value;
        } elseif ( is_float( $value ) ) {
            $sanitized[ $sanitized_key ] = $value;
        } elseif ( is_numeric( $value ) ) {
            $sanitized[ $sanitized_key ] = (string) $value === (string) (int) $value ? (int) $value : (float) $value;
        } elseif ( is_bool( $value ) ) {
            $sanitized[ $sanitized_key ] = $value;
        }
    }

    return $sanitized;
}

/**
 * Get database settings
 *
 * @param string $key Specific setting key to get.
 * @param mixed  $default Default value if setting not found.
 * @return mixed Database settings or specific setting value
 */
function admin_kit_get_database_settings( $key = '', $default = false ) {
    $settings = function_exists( 'get_option' ) ? \get_option( 'admin_kit_database_settings', array() ) : array();

    if ( empty( $key ) ) {
        return $settings;
    }

    return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
}

/**
 * Get performance settings
 *
 * @param string $key Specific setting key to get.
 * @param mixed  $default Default value if setting not found.
 * @return mixed Performance settings or specific setting value
 */
function admin_kit_get_performance_settings( $key = '', $default = false ) {
    $settings = function_exists( 'get_option' ) ? \get_option( 'admin_kit_performance_settings', array() ) : array();

    if ( empty( $key ) ) {
        return $settings;
    }

    return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
}

require_once __DIR__ . '/admin-kit-core-settings-sanitize.php';
