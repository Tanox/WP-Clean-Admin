<?php
/**
 * WPCleanAdmin I18n Class
 *
 * @package WPCleanAdmin
 * @version  1.11.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 *
 * @function get_available_languages(string $plugin_path) WordPress core function to get available languages
 * @function is_rtl() WordPress core function to check if current language is RTL
 */

namespace WPCleanAdmin\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * I18n class
 */
class i18n {

    /**
     * Singleton instance
     *
     * @var i18n
     */
    private static $instance = null;

    /**
     * Get singleton instance
     *
     * @return i18n
     */
    public static function getInstance() {
        if ( ! isset( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     *
     * @return void
     */
    private function __construct() {
        $this->init();
    }

    /**
     * Initialize the i18n module
     *
     * @return void
     */
    public function init(): void {
        // 本类实例化时 plugins_loaded 已经触发，挂 plugins_loaded 永远不会执行；
        // 改挂 init 0，确保后台/前台都能在输出前加载语言包。
        if ( function_exists( 'add_action' ) ) {
            \add_action( 'init', array( $this, 'load_textdomain' ), 0 );
        }
    }

    /**
     * Load plugin textdomain
     *
     * @return void
     */
    public function load_textdomain() {
        if ( function_exists( 'load_plugin_textdomain' ) ) {
            $plugin_dir = defined( 'WPCA_PLUGIN_DIR' ) ? \WPCA_PLUGIN_DIR : \dirname( __DIR__, 4 );
            // GitHub 分发的站点不会由 WP.org 平台自动加载翻译，需保留手动加载。
            // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound
            \load_plugin_textdomain(
                \WPCA_TEXT_DOMAIN,
                false,
                \basename( $plugin_dir ) . '/languages/'
            );
        }
    }

    /**
     * Get translated string
     *
     * @param string $string String to translate.
     * @param string $context Translation context.
     * @return string Translated string
     */
    public function translate( $string, $context = '' ) {
        if ( ! empty( $context ) ) {
            // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText, WordPress.WP.I18n.NonSingularStringLiteralContext -- 通用翻译包装，字符串与上下文由调用方以字面量传入
            return ( function_exists( '_x' ) ? \_x( $string, $context, 'admin-clean-kit' ) : $string );
        }
        // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText -- 通用翻译包装，字符串由调用方以字面量传入
        return ( function_exists( '__' ) ? \__( $string, 'admin-clean-kit' ) : $string );
    }

    /**
     * Get translated plural string
     *
     * @param string $single Singular string.
     * @param string $plural Plural string.
     * @param int    $number Number.
     * @return string Translated string
     */
    public function translate_plural( string $single, string $plural, int $number ): string {
        // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralSingle, WordPress.WP.I18n.NonSingularStringLiteralPlural -- 通用翻译包装，单复数由调用方以字面量传入
        return ( function_exists( '_n' ) ? \_n( $single, $plural, $number, 'admin-clean-kit' ) : ( $number === 1 ? $single : $plural ) );
    }

    /**
     * Get translated string with context and plural
     *
     * @param string $single Singular string.
     * @param string $plural Plural string.
     * @param int    $number Number.
     * @param string $context Translation context.
     * @return string Translated string
     */
    public function translate_plural_with_context( $single, $plural, $number, $context ) {
        // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralSingle, WordPress.WP.I18n.NonSingularStringLiteralPlural, WordPress.WP.I18n.NonSingularStringLiteralContext -- 通用翻译包装，参数由调用方以字面量传入
        return ( function_exists( '_nx' ) ? \_nx( $single, $plural, $number, $context, 'admin-clean-kit' ) : ( $number === 1 ? $single : $plural ) );
    }

    /**
     * Get current locale
     *
     * @return string Current locale
     */
    public function get_locale() {
        return ( function_exists( 'get_locale' ) ? \get_locale() : 'en_US' );
    }

    /**
     * Get available languages
     *
     * @return array Available languages
     * @noinspection PhpUndefinedFunctionInspection WordPress core function
     */
    public function get_available_languages() {
        $func = 'get_available_languages';
        return ( function_exists( $func ) ? $func( \WPCA_PLUGIN_DIR . 'languages/' ) : array() );
    }

    /**
     * Get current language
     *
     * @return string Current language
     */
    public function get_current_language(): string {
        $locale = ( function_exists( 'get_locale' ) ? \get_locale() : 'en_US' );
        return substr( $locale, 0, 2 );
    }

    /**
     * Check if current language is RTL
     *
     * @return bool Whether current language is RTL
     * @noinspection PhpUndefinedFunctionInspection WordPress core function
     */
    public function is_rtl() {
        $func = 'is_rtl';
        return ( function_exists( $func ) ? $func() : false );
    }
}
