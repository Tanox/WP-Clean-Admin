<?php
/**
 * AdminKit 文件说明。
 *
 * @package AdminKit
 * @version 1.10.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.17
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 统一 AJAX 响应契约测试（OPT-002）
 *
 * @package AdminKit
 * @version 1.9.19
 */

use PHPUnit\Framework\TestCase;
use AdminKit\AJAX\Response;
use AdminKit\Modules\Utilities\Classes\ADMIN_KIT_Errors;

/**
 * ResponseTest 类。
 */
class ResponseTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_json'] = null;
    }

    /**
     * 执行 test_success_payload。
     *
     * @return void
     */
    public function test_success_payload(): void {
        Response::success( array( 'settings' => array( 'enabled' => true ) ), 'Saved' );

        $this->assertSame( true, $GLOBALS['admin_kit_test_json']['success'] );
        $this->assertSame( 'Saved', $GLOBALS['admin_kit_test_json']['message'] );
        $this->assertSame( array( 'enabled' => true ), $GLOBALS['admin_kit_test_json']['data']['settings'] );
        $this->assertArrayNotHasKey( 'error_code', $GLOBALS['admin_kit_test_json'] );
    }

    /**
     * 执行 test_error_payload_with_error_code。
     *
     * @return void
     */
    public function test_error_payload_with_error_code(): void {
        Response::error( ADMIN_KIT_Errors::ERROR_PERMISSION, 'Denied' );

        $this->assertSame( false, $GLOBALS['admin_kit_test_json']['success'] );
        $this->assertSame( 1002, $GLOBALS['admin_kit_test_json']['error_code'] );
        $this->assertSame( 'Denied', $GLOBALS['admin_kit_test_json']['message'] );
        $this->assertSame( array(), $GLOBALS['admin_kit_test_json']['data'] );
    }
}
