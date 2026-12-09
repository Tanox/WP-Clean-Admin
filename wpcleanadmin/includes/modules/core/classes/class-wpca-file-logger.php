<?php
/**
 * WPCleanAdmin File Logger
 *
 * 负责将错误记录写入插件自定义日志文件，
 * 从 Error_Handler 中抽取，保持单一职责。
 *
 * @package WPCleanAdmin\Modules\Core\Classes
 * @version  1.10.5
 * @author Tanox
 * @since 1.8.0
 */

namespace WPCleanAdmin\Modules\Core\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 文件日志记录器
 *
 * 处理日志目录创建与按日期滚动的日志写入。
 */
class File_Logger {

    /**
     * 写入错误到插件自定义日志文件
     *
     * @param array $error 错误数据（type/level/message/file/line/trace）.
     * @return void
     */
    public function log_to_file( array $error ): void {
        $plugin_dir = defined( 'WPCA_PLUGIN_DIR' ) ? WPCA_PLUGIN_DIR : dirname( __DIR__, 2 ) . '/';
        $log_dir    = $plugin_dir . 'logs';

        // 创建日志目录（优先使用 WordPress 辅助函数）
        if ( ! \is_dir( $log_dir ) ) {
            if ( function_exists( 'wp_mkdir_p' ) ) {
                \wp_mkdir_p( $log_dir );
            } else {
                \mkdir( $log_dir, 0755, true );
            }
        }

        // 日志目录禁止 Web 直接访问，并放置 index.php 防止目录列表。
        $this->protect_log_dir( $log_dir );

        $log_file = $log_dir . '/wpca-' . \gmdate( 'Y-m-d' ) . '.log';
        $message  = sprintf(
            "[%s] [%s] %s: %s in %s:%d\n",
            \gmdate( 'Y-m-d H:i:s' ),
            isset( $error['type'] ) ? $error['type'] : 'error',
            strtoupper( isset( $error['level'] ) ? $error['level'] : 'error' ),
            isset( $error['message'] ) ? substr( (string) $error['message'], 0, 2000 ) : '',
            isset( $error['file'] ) ? $error['file'] : '',
            isset( $error['line'] ) ? (int) $error['line'] : 0
        );

        // 追加异常堆栈信息（剔除 args，避免日志泄露请求参数/对象内容）
        if ( isset( $error['trace'] ) && is_array( $error['trace'] ) ) {
            $trace = array();
            foreach ( $error['trace'] as $frame ) {
                if ( ! is_array( $frame ) ) {
                    continue;
                }
                unset( $frame['args'] );
                $trace[] = $frame;
            }
            if ( $trace ) {
                $encoded = function_exists( 'wp_json_encode' )
                    ? \wp_json_encode( $trace, JSON_UNESCAPED_SLASHES )
                    : \json_encode( $trace, JSON_UNESCAPED_SLASHES );
                if ( false !== $encoded ) {
                    $message .= 'Trace: ' . $encoded . "\n";
                }
            }
        }

        \file_put_contents( $log_file, $message, FILE_APPEND | LOCK_EX );
    }

    /**
     * 为日志目录写入 Web 访问保护文件
     *
     * @param string $log_dir 日志目录.
     * @return void
     */
    private function protect_log_dir( string $log_dir ): void {
        if ( ! \is_dir( $log_dir ) ) {
            return;
        }

        $htaccess = $log_dir . '/.htaccess';
        if ( ! \file_exists( $htaccess ) ) {
            \file_put_contents(
                $htaccess,
                "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n"
                . "<IfModule !mod_authz_core.c>\nOrder deny,allow\nDeny from all\n</IfModule>\n"
            );
        }

        $index = $log_dir . '/index.php';
        if ( ! \file_exists( $index ) ) {
            \file_put_contents( $index, "<?php\n// Silence is golden.\n" );
        }
    }
}
