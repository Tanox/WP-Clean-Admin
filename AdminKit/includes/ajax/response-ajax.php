<?php
/**
 * AdminKit AJAX Response
 *
 * 统一 AJAX JSON 响应契约：{success, message, data} / {success, error_code, message, data}
 *
 * @package AdminKit
 * @version 3.0.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.17
 */

namespace AdminKit\AJAX;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ADMIN_KIT_Errors 与 Helpers 定义在同一文件，确保错误码常量可用
require_once dirname( __DIR__ ) . '/modules/utilities/classes/class-admin-kit-helpers.php';

use AdminKit\Modules\Utilities\Classes\ADMIN_KIT_Errors;

/**
 * AJAX 响应工厂
 */
final class Response {

    /**
     * 输出成功响应
     *
     * @param array  $data 附加数据.
     * @param string $message 成功消息.
     * @return void
     */
    public static function success( $data = array(), $message = '' ): void {
        self::send(
            array(
                'success' => true,
                'message' => $message,
                'data'    => $data,
            )
        );
    }

    /**
     * 输出错误响应
     *
     * @param int    $error_code ADMIN_KIT_Errors 错误码.
     * @param string $message 错误消息.
     * @param array  $data 附加数据.
     * @return void
     */
    public static function error( $error_code = ADMIN_KIT_Errors::ERROR_UNKNOWN, $message = '', $data = array() ): void {
        self::send(
            array(
                'success'    => false,
                'error_code' => (int) $error_code,
                'message'    => $message,
                'data'       => $data,
            )
        );
    }

    /**
     * 发送 JSON 并终止请求
     *
     * 优先使用 WordPress 的 `wp_send_json()`；仅在 WordPress 运行时不可用时
     * （CLI / 单元测试等）走本地兜底路径，兜底路径同样保证输出为合法 JSON。
     *
     * @param array $dto 响应结构.
     * @return void
     */
    private static function send( array $dto ): void {
        if ( function_exists( '\wp_send_json' ) ) {
            \wp_send_json( $dto );
            return;
        }

        $json = function_exists( '\wp_json_encode' )
            ? \wp_json_encode( $dto )
            : json_encode( $dto ); // phpcs:ignore WordPress.WP.AlternativeFunctions.json_encode_json_encode -- wp_json_encode 不可用时的等价兜底

        if ( ! is_string( $json ) || '' === $json ) {
            // 编码失败（非法 UTF-8 等）时返回结构完整的降级响应，
            // 避免前端拿到空响应体后解析失败。
            $json = '{"success":false,"error_code":9999,"message":"Response encoding failed","data":{}}';
        }

        if ( ! headers_sent() ) {
            header( 'Content-Type: application/json; charset=UTF-8' );
        }

        echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON 响应体，非 HTML 上下文
        exit;
    }
}
