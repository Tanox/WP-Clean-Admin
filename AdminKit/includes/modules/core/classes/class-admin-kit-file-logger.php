<?php
/**
 * AdminKit File Logger
 *
 * 负责将错误记录写入插件自定义日志文件，
 * 从 Error_Handler 中抽取，保持单一职责。
 *
 * @package AdminKit\Modules\Core\Classes
 * @version  3.0.1
 * @author Tanox
 * @since 1.8.0
 */

namespace AdminKit\Modules\Core\Classes;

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
     * 当前是否正在写日志（防止写日志失败触发错误处理器后再次写日志，形成递归）
     *
     * @var bool
     */
    private static $writing = false;

    /**
     * 写入错误到插件自定义日志文件
     *
     * @param array $error 错误数据（type/level/message/file/line/trace）.
     * @return void
     */
    public function log_to_file( array $error ): void {
        if ( self::$writing ) {
            return;
        }

        self::$writing = true;

        try {
            $this->write_log_entry( $error );
        } finally {
            self::$writing = false;
        }
    }

    /**
     * 执行实际日志写入
     *
     * @param array $error 错误数据.
     * @return void
     */
    private function write_log_entry( array $error ): void {
        // 日志只写入 uploads 目录：插件目录在升级时会被删除，WordPress.org 也不允许写入插件目录。
        $upload_dir = function_exists( '\wp_upload_dir' ) ? \wp_upload_dir() : array();

        if ( ! is_array( $upload_dir ) || empty( $upload_dir['basedir'] ) ) {
            return;
        }

        $log_dir = \rtrim( $upload_dir['basedir'], '/\\' ) . '/admin-kit-logs';

        // 创建日志目录（wp_mkdir_p 为 WordPress 提供的递归建目录实现）
        if ( ! \is_dir( $log_dir ) ) {
            \wp_mkdir_p( $log_dir );
        }

        // 日志目录禁止 Web 直接访问，并放置 index.php 防止目录列表。
        $this->protect_log_dir( $log_dir );

        $log_file = $log_dir . '/admin-kit-' . \gmdate( 'Y-m-d' ) . '-' . $this->get_log_suffix() . '.log';
        $message  = sprintf(
            "[%s] [%s] %s: %s in %s:%d\n",
            \gmdate( 'Y-m-d H:i:s' ),
            $this->sanitize_log_value( isset( $error['type'] ) ? $error['type'] : 'error' ),
            strtoupper( $this->sanitize_log_value( isset( $error['level'] ) ? $error['level'] : 'error' ) ),
            substr( $this->sanitize_log_value( isset( $error['message'] ) ? $error['message'] : '' ), 0, 2000 ),
            $this->sanitize_log_value( isset( $error['file'] ) ? $error['file'] : '' ),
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
     * 日志文件名后缀
     *
     * 使用站点私密盐派生，Nginx 等不读取 .htaccess 的环境下，
     * 即使日志位于 uploads 目录也无法通过可预测的日期文件名直接猜中并下载。
     *
     * @return string
     */
    private function get_log_suffix(): string {
        if ( function_exists( '\wp_hash' ) ) {
            return substr( \wp_hash( 'admin-kit-log' ), 0, 16 );
        }

        return substr( md5( __FILE__ ), 0, 16 );
    }

    /**
     * 清理日志字段中的换行与不可见控制字符，防止伪造日志行
     *
     * @param mixed $value 原始值.
     * @return string
     */
    private function sanitize_log_value( $value ): string {
        $value = is_scalar( $value ) ? (string) $value : '';

        return (string) preg_replace( '/[\r\n\t\0\x0B]+/', ' ', $value );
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
