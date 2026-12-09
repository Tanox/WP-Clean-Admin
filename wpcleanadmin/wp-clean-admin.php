<?php
/**
 * Plugin Name: WP Clean Admin
 * Plugin URI: https://github.com/sutchan/WP-Clean-Admin
 * Description: A comprehensive WordPress admin cleanup and optimization plugin
 * Version: 1.11.0
 * Author: Tanox
 * Author URI: https://github.com/Tanox
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-clean-admin
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'WPCA_VERSION', '1.11.0' );
define( 'WPCA_PLUGIN_DIR', ( \function_exists( '\plugin_dir_path' ) ? \plugin_dir_path( __FILE__ ) : __DIR__ . '/' ) );
define( 'WPCA_PLUGIN_URL', ( \function_exists( '\plugin_dir_url' ) ? \plugin_dir_url( __FILE__ ) : '' ) );
define( 'WPCA_TEXT_DOMAIN', 'wp-clean-admin' );

/**
 * Log a bootstrap-stage error to the PHP error log.
 *
 * 引导阶段插件日志类尚未加载，只能直接写 error_log；此处集中一处，
 * 其余引导代码统一调用本函数，避免散落的 error_log 调用。
 *
 * @param string $message Error message.
 * @return void
 */
function wpca_log_error( $message ) {
    if ( \function_exists( '\error_log' ) ) {
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- 引导阶段兜底日志，插件日志器尚未可用
        \error_log( $message );
    }
}

// Load default settings definition (shared by activation hook and settings validation)
$wpca_defaults_path = WPCA_PLUGIN_DIR . 'includes/wpca-default-settings.php';
if ( \file_exists( $wpca_defaults_path ) ) {
    require_once $wpca_defaults_path;
}

// Load autoloader
$wpca_autoloader_path = WPCA_PLUGIN_DIR . 'includes/autoload.php';
if ( \file_exists( $wpca_autoloader_path ) ) {
    require_once $wpca_autoloader_path;
} else {
    wpca_log_error( 'WP Clean Admin Error: Autoloader file not found at ' . $wpca_autoloader_path );
}

/**
 * Initialize the WP Clean Admin plugin
 *
 * This function loads the plugin text domain and initializes the core class.
 * It's hooked to the 'plugins_loaded' action.
 *
 * @since 1.7.15
 */
function wpca_init() {
    try {
        // Load text domain for translations
        if ( function_exists( '\load_plugin_textdomain' ) && function_exists( '\plugin_basename' ) ) {
            $plugin_basename = \plugin_basename( __FILE__ );
            if ( \is_string( $plugin_basename ) ) {
                // GitHub 分发的站点不会由 WP.org 平台自动加载翻译，需保留手动加载。
                // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound
                \load_plugin_textdomain( WPCA_TEXT_DOMAIN, false, \dirname( $plugin_basename ) . '/languages/' );
            }
        }

        // Initialize the plugin using modular architecture
        $core_class = 'WPCleanAdmin\Modules\Core\Classes\Core';
        if ( \class_exists( $core_class ) ) {
            $core_class::getInstance();
        } else {
            wpca_log_error( 'WP Clean Admin Error: Core class not found - ' . $core_class );
        }
    } catch ( \Throwable $e ) {
        // Log any exceptions during initialization
        wpca_log_error( 'WP Clean Admin Error during initialization: ' . $e->getMessage() );
        wpca_log_error( 'WP Clean Admin Error trace: ' . $e->getTraceAsString() );
    }
}

// Hook into WordPress initialization
if ( \function_exists( '\add_action' ) ) {
    \add_action( 'plugins_loaded', 'wpca_init' );
}

// Register activation hook
if ( \function_exists( '\register_activation_hook' ) ) {
    \register_activation_hook(
        __FILE__,
        function () {
            try {
                // 默认设置来自 includes/wpca-default-settings.php（唯一来源）
                $default_settings = ( \function_exists( '\wpca_default_settings' ) ? \wpca_default_settings() : array() );

                // Update settings if they don't exist
                if ( \function_exists( '\get_option' ) && \function_exists( '\update_option' ) ) {
                    $current_settings = \get_option( 'wpca_settings', array() );
                    $current_settings = \is_array( $current_settings ) ? $current_settings : array();
                    $updated_settings = ( \function_exists( '\wpca_merge_settings' ) ? \wpca_merge_settings( $default_settings, $current_settings ) : $current_settings );
                    \update_option( 'wpca_settings', $updated_settings );
                }

                // Flush rewrite rules
                if ( \function_exists( '\flush_rewrite_rules' ) ) {
                    \flush_rewrite_rules();
                }
            } catch ( \Throwable $e ) {
                // Log error if activation fails
                wpca_log_error( 'WP Clean Admin Activation Error: ' . $e->getMessage() );
                wpca_log_error( 'WP Clean Admin Activation Error Trace: ' . $e->getTraceAsString() );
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
                    \wp_clear_scheduled_hook( 'wpca_cache_cleanup' );
                }

                // Flush rewrite rules
                if ( \function_exists( '\flush_rewrite_rules' ) ) {
                    \flush_rewrite_rules();
                }
            } catch ( \Throwable $e ) {
                // Log error if deactivation fails
                if ( \function_exists( '\error_log' ) ) {
                    \error_log( 'WP Clean Admin Deactivation Error: ' . $e->getMessage() );
                    \error_log( 'WP Clean Admin Deactivation Error Trace: ' . $e->getTraceAsString() );
                }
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
function wpca_add_plugin_action_links( $links ) {
    if ( \function_exists( '\admin_url' ) && \function_exists( '\esc_url' ) && \function_exists( '\esc_html' ) && \function_exists( '\__' ) ) {
        $settings_link = array(
            '<a id="wpca-plugin-settings-link" href="' . \esc_url( \admin_url( 'options-general.php?page=wp-clean-admin' ) ) . '">' . \esc_html( \__( 'Settings', WPCA_TEXT_DOMAIN ) ) . '</a>',
        );
        return \array_merge( $settings_link, $links );
    }
    return $links;
}

// Hook into plugin action links
if ( \function_exists( '\add_filter' ) && \function_exists( '\plugin_basename' ) ) {
    $plugin_basename = \plugin_basename( __FILE__ );
    if ( \is_string( $plugin_basename ) ) {
        \add_filter( 'plugin_action_links_' . $plugin_basename, 'wpca_add_plugin_action_links' );
    }
}
