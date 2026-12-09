<?php
/**
 * WPCleanAdmin Menu Customizer AJAX Tasks
 *
 * 菜单定制器的 AJAX 处理与 nonce/权限校验，公开 API 不变。
 * 主类 `Menu_Customizer` 通过 `use MenuCustomizerAjaxTasks;` 组合。
 *
 * @package WPCleanAdmin
 * @version 1.10.6
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace WPCleanAdmin\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use WPCleanAdmin\AJAX\Response;
use WPCleanAdmin\Modules\Utilities\Classes\Helpers;
use WPCleanAdmin\Modules\Utilities\Classes\WPCA_Errors;

/**
 * Menu customizer AJAX tasks
 */
trait MenuCustomizerAjaxTasks {

    /**
     * Verify AJAX nonce and user capability.
     *
     * @return bool
     */
    private function verify_ajax_request(): bool {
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
     * AJAX handler: save menu customizer settings.
     *
     * @return void
     */
    public function ajax_save_settings(): void {
        if ( ! $this->verify_ajax_request() ) {
            return;
        }

        $settings = isset( $_POST['settings'] ) ? \wp_unslash( $_POST['settings'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
        if ( ! is_array( $settings ) ) {
            $settings = array();
        }
        $settings = Helpers::getInstance()->sanitize_settings( $settings );

        if ( $this->options->save_settings( $settings ) ) {
            Response::success( array(), \__( 'Menu customizer settings saved successfully', \WPCA_TEXT_DOMAIN ) );
            return;
        }

        Response::error( WPCA_Errors::ERROR_AJAX, \__( 'Failed to save menu customizer settings', \WPCA_TEXT_DOMAIN ) );
    }

    /**
     * AJAX handler: reset menu customizer settings.
     *
     * @return void
     */
    public function ajax_reset_settings(): void {
        if ( ! $this->verify_ajax_request() ) {
            return;
        }

        if ( $this->options->reset_settings() ) {
            Response::success( array(), \__( 'Menu customizer settings reset to default', \WPCA_TEXT_DOMAIN ) );
            return;
        }

        Response::error( WPCA_Errors::ERROR_AJAX, \__( 'Failed to reset menu customizer settings', \WPCA_TEXT_DOMAIN ) );
    }

    /**
     * AJAX handler: export menu customizer settings.
     *
     * @return void
     */
    public function ajax_export_settings(): void {
        if ( ! $this->verify_ajax_request() ) {
            return;
        }

        Response::success( $this->render->export_settings() );
    }

    /**
     * AJAX handler: import menu customizer settings.
     *
     * @return void
     */
    public function ajax_import_settings(): void {
        if ( ! $this->verify_ajax_request() ) {
            return;
        }

        $import_data = isset( $_POST['import_data'] ) ? \wp_unslash( $_POST['import_data'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
        if ( is_string( $import_data ) ) {
            $decoded     = function_exists( '\json_decode' ) ? \json_decode( $import_data, true ) : null;
            $import_data = is_array( $decoded ) ? $decoded : array();
        }
        if ( ! is_array( $import_data ) ) {
            $import_data = array();
        }
        $import_data = Helpers::getInstance()->sanitize_settings( $import_data );

        if ( $this->render->import_settings( $import_data ) ) {
            Response::success( array(), \__( 'Menu customizer settings imported successfully', \WPCA_TEXT_DOMAIN ) );
            return;
        }

        Response::error( WPCA_Errors::ERROR_AJAX, \__( 'Failed to import menu customizer settings', \WPCA_TEXT_DOMAIN ) );
    }
}
