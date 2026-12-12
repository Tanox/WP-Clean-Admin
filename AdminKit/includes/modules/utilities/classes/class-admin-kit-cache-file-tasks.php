<?php
/**
 * AdminKit Cache File Tasks
 *
 * 承载文件缓存后端的读写删清与路径解析逻辑，从 Cache 主类抽取。
 * 过期回收与临时文件清理由 CacheFileCleanupTasks 承担。
 *
 * @package AdminKit
 * @version  3.0.1
 * @author Tanox
 * @since 1.9.14
 */

namespace AdminKit\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 文件缓存后端任务（trait）。
 */
trait CacheFileTasks {

    /**
     * Get file cache
     *
     * @param string $key Cache key.
     * @param mixed  $default Default value if cache not found.
     * @return mixed
     */
    private function get_file_cache( string $key, $default = null ) {
        $cache_file = $this->get_cache_file_path( $key );

        if ( \file_exists( $cache_file ) ) {
            $cache_data = \file_get_contents( $cache_file );
            $cache      = \json_decode( $cache_data, true );

            // 旧格式（PHP 序列化）或非数组数据视为无效，安全丢弃
            if ( ! \is_array( $cache ) ) {
                \wp_delete_file( $cache_file );
                return $default;
            }

            // Check if cache has expired
            if ( ! isset( $cache['value'] ) || ( isset( $cache['expiration'] ) && $cache['expiration'] < \time() ) ) {
                \wp_delete_file( $cache_file );
                return $default;
            }

            return $cache['value'];
        }

        return $default;
    }

    /**
     * Set file cache
     *
     * @param string $key Cache key.
     * @param mixed  $value Cache value.
     * @param int    $expiration Expiration time in seconds.
     * @return bool
     */
    private function set_file_cache( string $key, $value, int $expiration ): bool {
        $cache_file = $this->get_cache_file_path( $key );
        $cache_dir  = \dirname( $cache_file );

        // Create cache directory if it doesn't exist
        if ( ! \is_dir( $cache_dir ) ) {
            \wp_mkdir_p( $cache_dir );
        }

        $cache = array(
            'value' => $value,
            'expiration' => \time() + $expiration,
            'created_at' => \time(),
        );

        $json = \wp_json_encode( $cache );
        if ( ! is_string( $json ) || '' === $json ) {
            return false;
        }

        // 原子写入：先写临时文件再重命名，避免并发读到半截内容
        $temp_file = $cache_file . '.' . \uniqid( 'tmp', true ) . '.part';

        if ( false === \file_put_contents( $temp_file, $json ) ) {
            \wp_delete_file( $temp_file );
            return false;
        }

        // WP_Filesystem::move() 需要初始化且非原子，这里保留 rename 以保证替换原子性
        if ( ! \rename( $temp_file, $cache_file ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
            // Windows / 部分网络文件系统上，目标文件被占用时 rename 会失败；
            // 删除旧缓存后再重试一次，避免缓存永久停留在首次写入的值。
            if ( \file_exists( $cache_file ) && \wp_delete_file( $cache_file ) && \rename( $temp_file, $cache_file ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
                return true;
            }

            \wp_delete_file( $temp_file );
            return false;
        }

        return true;
    }

    /**
     * Delete file cache
     *
     * @param string $key Cache key.
     * @return bool
     */
    private function delete_file_cache( string $key ): bool {
        $cache_file = $this->get_cache_file_path( $key );

        if ( \file_exists( $cache_file ) ) {
            return \wp_delete_file( $cache_file );
        }

        return false;
    }

    /**
     * Clear file cache
     *
     * @return bool
     */
    private function clear_file_cache(): bool {
        $cache_dir = $this->get_cache_directory();

        if ( \is_dir( $cache_dir ) ) {
            $files = \glob( $cache_dir . '/*' );
            if ( false === $files ) {
                return true;
            }

            foreach ( $files as $file ) {
                if ( ! \is_file( $file ) ) {
                    continue;
                }

                // 保留目录保护文件，避免清理后到下一次写入前目录可被直接访问。
                $basename = \basename( $file );
                if ( '.htaccess' === $basename || 'index.php' === $basename ) {
                    continue;
                }

                \wp_delete_file( $file );
            }
        }

        return true;
    }

    /**
     * Get cache file path
     *
     * @param string $key Cache key.
     * @return string
     */
    private function get_cache_file_path( string $key ): string {
        $cache_dir = $this->get_cache_directory();
        $key_hash  = \md5( $key . '|' . $this->get_cache_suffix() );

        return $cache_dir . '/' . $key_hash . '.cache';
    }

    /**
     * 缓存文件名盐值
     *
     * Nginx 不读取 .htaccess，若文件名仅由可预测的 key 派生，缓存内容可被直接下载。
     * 使用站点私密盐参与哈希，使文件名不可枚举。
     *
     * @return string
     */
    private function get_cache_suffix(): string {
        if ( function_exists( '\wp_hash' ) ) {
            return \wp_hash( 'admin-kit-cache' );
        }

        return md5( __FILE__ );
    }

    /**
     * Get cache directory
     *
     * @return string
     */
    private function get_cache_directory(): string {
        $cache_dir = '';

        // 优先使用 uploads 目录，避免插件目录需要写权限
        if ( function_exists( '\wp_upload_dir' ) ) {
            $upload_dir = \wp_upload_dir();

            if ( ! empty( $upload_dir['basedir'] ) ) {
                $cache_dir = \rtrim( $upload_dir['basedir'], '/\\' ) . '/admin-kit-cache';
            }
        }

        // 兜底：系统临时目录，不写入插件目录（升级会删除插件目录）
        if ( '' === $cache_dir ) {
            $cache_dir = \rtrim( \sys_get_temp_dir(), '/\\' ) . '/admin-kit-cache';
        }

        // Create cache directory if it doesn't exist
        if ( ! \is_dir( $cache_dir ) ) {
            \wp_mkdir_p( $cache_dir );
        }

        // 目录保护：即使目录已存在也补写保护文件，阻止目录列举与直接访问
        $index_file = $cache_dir . '/index.php';
        if ( ! \file_exists( $index_file ) ) {
            \file_put_contents( $index_file, "<?php\n// Silence is golden.\n" );
        }

        $htaccess_file = $cache_dir . '/.htaccess';
        if ( ! \file_exists( $htaccess_file ) ) {
            \file_put_contents(
                $htaccess_file,
                "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n"
                . "<IfModule !mod_authz_core.c>\nOrder deny,allow\nDeny from all\n</IfModule>\n"
            );
        }

        return $cache_dir;
    }
}
