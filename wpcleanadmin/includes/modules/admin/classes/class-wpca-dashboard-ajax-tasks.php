<?php
/**
 * WPCleanAdmin Dashboard AJAX Tasks
 *
 * 仪表盘统计数据的 AJAX 端点（骨架先行、异步填充），带 nonce + 能力校验。
 * 主类 `Dashboard` 通过 `use DashboardAjaxTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.19
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use WPCleanAdmin\AJAX\Response;
use WPCleanAdmin\Modules\Utilities\Classes\WPCA_Errors;

/**
 * DashboardAjaxTasks 类。
 */
trait DashboardAjaxTasks {

    /**
     * Verify the AJAX request (nonce + capability).
     *
     * @return bool True when the request is authorized.
     */
    private function verify_dashboard_ajax_request(): bool {
        $nonce = isset( $_POST['_wpnonce'] ) ? \sanitize_text_field( \wp_unslash( $_POST['_wpnonce'] ) ) : '';

        if ( ! function_exists( '\wp_verify_nonce' ) || '' === $nonce || ! \wp_verify_nonce( $nonce, 'wpca_ajax_nonce' ) ) {
            Response::error( WPCA_Errors::ERROR_AUTH, \__( 'Invalid nonce', \WPCA_TEXT_DOMAIN ) );
            return false;
        }

        if ( ! function_exists( '\current_user_can' ) || ! \current_user_can( 'manage_options' ) ) {
            Response::error( WPCA_Errors::ERROR_PERMISSION, \__( 'Insufficient permissions', \WPCA_TEXT_DOMAIN ) );
            return false;
        }

        return true;
    }

    /**
     * AJAX handler: return dashboard statistics for lazy skeleton filling.
     *
     * @return void
     */
    public function ajax_get_stats(): void {
        if ( ! $this->verify_dashboard_ajax_request() ) {
            return;
        }

        $stats = $this->get_dashboard_stats();
        if ( ! is_array( $stats ) ) {
            $stats = array();
        }

        Response::success( $stats );
    }
}
