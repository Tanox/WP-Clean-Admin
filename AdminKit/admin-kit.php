<?php
/**
 * Plugin Name: Admin Kit
 * Plugin URI: https://github.com/sutchan/Admin-Kit
 * Description: A comprehensive WordPress admin cleanup and optimization plugin
 * Version: 2.0.1
 * Author: Tanox
 * Author URI: https://github.com/Tanox
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: admin-kit
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'ADMIN_KIT_VERSION', '2.0.1' );
define( 'ADMIN_KIT_PLUGIN_DIR', ( \function_exists( '\plugin_dir_path' ) ? \plugin_dir_path( __FILE__ ) : __DIR__ . '/' ) );
define( 'ADMIN_KIT_PLUGIN_URL', ( \function_exists( '\plugin_dir_url' ) ? \plugin_dir_url( __FILE__ ) : '' ) );
define( 'ADMIN_KIT_TEXT_DOMAIN', 'admin-kit' );

/**
 * Log a bootstrap-stage error to the PHP error log.
 *
 * 引导阶段插件日志类尚未加载，只能直接写 error_log；此处集中一处，
 * 其余引导代码统一调用本函数，避免散落的 error_log 调用。
 *
 * @param string $message Error message.
 * @return void
 */
function admin_kit_log_error( $message ) {
    if ( \function_exists( '\error_log' ) ) {
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- 引导阶段兜底日志，插件日志器尚未可用
        \error_log( $message );
    }
}

// Load default settings definition (shared by activation hook and settings validation)
$admin_kit_defaults_path = ADMIN_KIT_PLUGIN_DIR . 'includes/admin-kit-default-settings.php';
if ( \file_exists( $admin_kit_defaults_path ) ) {
    require_once $admin_kit_defaults_path;
}

// Load autoloader
$admin_kit_autoloader_path = ADMIN_KIT_PLUGIN_DIR . 'includes/autoload.php';
if ( \file_exists( $admin_kit_autoloader_path ) ) {
    require_once $admin_kit_autoloader_path;
} else {
    admin_kit_log_error( 'Admin Kit Error: Autoloader file not found at ' . $admin_kit_autoloader_path );
}

// Load one-time legacy data migration before Core initializes.
$admin_kit_migration_path = ADMIN_KIT_PLUGIN_DIR . 'includes/admin-kit-migration.php';
if ( \file_exists( $admin_kit_migration_path ) ) {
    require_once $admin_kit_migration_path;
    if ( \function_exists( '\add_action' ) ) {
        \add_action( 'plugins_loaded', 'admin_kit_migrate_legacy_data', 0 );
    }
}

/**
 * Initialize the Admin Kit plugin
 *
 * This function loads the plugin text domain and initializes the core class.
 * It's hooked to the 'plugins_loaded' action.
 *
 * @since 1.7.15
 */
function admin_kit_init() {
    try {
        // Load text domain for translations
        if ( function_exists( '\load_plugin_textdomain' ) && function_exists( '\plugin_basename' ) ) {
            $plugin_basename = \plugin_basename( __FILE__ );
            if ( \is_string( $plugin_basename ) ) {
                // GitHub 分发的站点不会由 WP.org 平台自动加载翻译，需保留手动加载。
                // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound
                \load_plugin_textdomain( ADMIN_KIT_TEXT_DOMAIN, false, \dirname( $plugin_basename ) . '/languages/' );
            }
        }

        // Initialize the plugin using modular architecture
        $core_class = 'AdminKit\Modules\Core\Classes\Core';
        if ( \class_exists( $core_class ) ) {
            $core_class::getInstance();
        } else {
            admin_kit_log_error( 'Admin Kit Error: Core class not found - ' . $core_class );
        }
    } catch ( \Throwable $e ) {
        // Log any exceptions during initialization
        admin_kit_log_error( 'Admin Kit Error during initialization: ' . $e->getMessage() );
        admin_kit_log_error( 'Admin Kit Error trace: ' . $e->getTraceAsString() );
    }
}

// Hook into WordPress initialization
if ( \function_exists( '\add_action' ) ) {
    \add_action( 'plugins_loaded', 'admin_kit_init' );
}

// Register activation hook
if ( \function_exists( '\register_activation_hook' ) ) {
    \register_activation_hook(
        __FILE__,
        function () {
            try {
                // 默认设置来自 includes/admin-kit-default-settings.php（唯一来源）
                $default_settings = ( \function_exists( '\admin_kit_default_settings' ) ? \admin_kit_default_settings() : array() );

                // Update settings if they don't exist
                if ( \function_exists( '\get_option' ) && \function_exists( '\update_option' ) ) {
                    $current_settings = \get_option( 'admin_kit_settings', array() );
                    $current_settings = \is_array( $current_settings ) ? $current_settings : array();
                    $updated_settings = ( \function_exists( '\admin_kit_merge_settings' ) ? \admin_kit_merge_settings( $default_settings, $current_settings ) : $current_settings );
                    \update_option( 'admin_kit_settings', $updated_settings );
                }

                // Flush rewrite rules
                if ( \function_exists( '\flush_rewrite_rules' ) ) {
                    \flush_rewrite_rules();
                }
            } catch ( \Throwable $e ) {
                // Log error if activation fails
                admin_kit_log_error( 'Admin Kit Activation Error: ' . $e->getMessage() );
                admin_kit_log_error( 'Admin Kit Activation Error Trace: ' . $e->getTraceAsString() );
            }
        }
    );
}

// Register deactivation hook
if ( \function_exists( '\register_deactivation_hook' ) ) {
    \register_deactivation_hook(
        __FILE__,
        function () {
            try {
                // 停用后不再执行插件自己的定时清理任务，避免“已停用仍在跑”的隐性行为。
                if ( \function_exists( '\wp_clear_scheduled_hook' ) ) {
                    \wp_clear_scheduled_hook( 'admin_kit_cache_cleanup' );
                }

                // Flush rewrite rules
                if ( \function_exists( '\flush_rewrite_rules' ) ) {
                    \flush_rewrite_rules();
                }
            } catch ( \Throwable $e ) {
                // Log error if deactivation fails
                admin_kit_log_error( 'Admin Kit Deactivation Error: ' . $e->getMessage() );
                admin_kit_log_error( 'Admin Kit Deactivation Error Trace: ' . $e->getTraceAsString() );
            }
        }
    );
}

/**
 * Add settings link to plugin management page
 *
 * @param array $links Existing plugin action links.
 * @return array Modified plugin action links with settings link.
 * @since 1.8.0
 */
function admin_kit_add_plugin_action_links( $links ) {
    if ( \function_exists( '\admin_url' ) && \function_exists( '\esc_url' ) && \function_exists( '\esc_html' ) && \function_exists( '\__' ) ) {
        $settings_link = array(
            '<a id="admin-kit-plugin-settings-link" href="' . \esc_url( \admin_url( 'options-general.php?page=admin-kit' ) ) . '">' . \esc_html( \__( 'Settings', 'admin-kit' ) ) . '</a>',
        );
        return \array_merge( $settings_link, $links );
    }
    return $links;
}

// Hook into plugin action links
if ( \function_exists( '\add_filter' ) && \function_exists( '\plugin_basename' ) ) {
    $admin_kit_plugin_basename = \plugin_basename( __FILE__ );
    if ( \is_string( $admin_kit_plugin_basename ) ) {
        \add_filter( 'plugin_action_links_' . $admin_kit_plugin_basename, 'admin_kit_add_plugin_action_links' );
    }
}
