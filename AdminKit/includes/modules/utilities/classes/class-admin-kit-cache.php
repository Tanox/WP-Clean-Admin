<?php
/**
 * AdminKit Cache Manager
 *
 * @package AdminKit
 * @version  3.0.1
 * @author Tanox
 * @since 1.8.0
 */

namespace AdminKit\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 引入拆分出的 Cache trait
require_once __DIR__ . '/class-admin-kit-cache-api-tasks.php';
require_once __DIR__ . '/class-admin-kit-cache-memory-tasks.php';
require_once __DIR__ . '/class-admin-kit-cache-database-tasks.php';
require_once __DIR__ . '/class-admin-kit-cache-file-tasks.php';
require_once __DIR__ . '/class-admin-kit-cache-file-cleanup-tasks.php';

/**
 * Cache manager class
 */
class Cache {

    use CacheApiTasks;
    use CacheMemoryTasks;
    use CacheDatabaseTasks;
    use CacheFileTasks;
    use CacheFileCleanupTasks;

    /**
     * Singleton instance
     *
     * @var Cache
     */
    private static $instance = null;

    /**
     * Memory cache
     *
     * @var array
     */
    private $memory_cache = array();

    /**
     * Cache enabled status
     *
     * 默认关闭：与 performance.cache_enabled 的默认值保持一致，
     * 避免旧站点缺少该键时被意外启用文件缓存。
     *
     * @var bool
     */
    private $cache_enabled = false;

    /**
     * Cache expiration time (in seconds)
     *
     * @var int
     */
    private $cache_expiration = 3600;

    /**
     * Get singleton instance
     *
     * @return Cache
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
     * Initialize cache manager
     *
     * @return void
     */
    public function init() {
        // Load cache settings
        $this->load_cache_settings();

        // 过期清理由定时任务承担，避免每请求全目录扫描
        $this->register_cache_cleanup_cron();
    }

    /**
     * 注册缓存清理定时任务
     *
     * @return void
     */
    private function register_cache_cleanup_cron(): void {
        if ( ! $this->cache_enabled ) {
            // 关闭缓存后不再保留空转的定时任务。
            if ( function_exists( '\wp_next_scheduled' ) && function_exists( '\wp_clear_scheduled_hook' ) && \wp_next_scheduled( 'admin_kit_cache_cleanup' ) ) {
                \wp_clear_scheduled_hook( 'admin_kit_cache_cleanup' );
            }

            return;
        }

        if ( ! function_exists( '\add_action' ) || ! function_exists( '\wp_schedule_event' ) || ! function_exists( '\wp_next_scheduled' ) ) {
            return;
        }

        \add_action( 'admin_kit_cache_cleanup', array( $this, 'run_cache_cleanup' ) );

        if ( ! \wp_next_scheduled( 'admin_kit_cache_cleanup' ) ) {
            \wp_schedule_event( \time() + 3600, 'hourly', 'admin_kit_cache_cleanup' );
        }
    }

    /**
     * 执行缓存清理（定时任务入口）
     *
     * @return void
     */
    public function run_cache_cleanup(): void {
        $this->clean_expired_cache();
    }

    /**
     * Load cache settings
     *
     * @return void
     */
    private function load_cache_settings() {
        $settings = function_exists( '\admin_kit_get_settings' )
            ? \admin_kit_get_settings()
            : ( function_exists( 'get_option' ) ? \get_option( 'admin_kit_settings', array() ) : array() );

        if ( is_array( $settings ) && isset( $settings['performance'] ) && is_array( $settings['performance'] ) ) {
            if ( isset( $settings['performance']['cache_enabled'] ) ) {
                $this->cache_enabled = (bool) $settings['performance']['cache_enabled'];
            }

            if ( isset( $settings['performance']['cache_expiration'] ) ) {
                $this->cache_expiration = (int) $settings['performance']['cache_expiration'];
            }
        }

        // Set default expiration if not set
        if ( $this->cache_expiration <= 0 ) {
            $this->cache_expiration = 3600;
        }
    }

    /**
     * Set cache enabled status
     *
     * @param bool $enabled Enabled status.
     * @return void
     */
    public function set_cache_enabled( bool $enabled ) {
        $this->cache_enabled = $enabled;
    }

    /**
     * Get cache enabled status
     *
     * @return bool
     */
    public function get_cache_enabled(): bool {
        return $this->cache_enabled;
    }

    /**
     * Set cache expiration time
     *
     * @param int $expiration Expiration time in seconds.
     * @return void
     */
    public function set_cache_expiration( int $expiration ) {
        $this->cache_expiration = $expiration;
    }

    /**
     * Get cache expiration time
     *
     * @return int
     */
    public function get_cache_expiration(): int {
        return $this->cache_expiration;
    }
}
