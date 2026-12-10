<?php
/**
 * WPCleanAdmin 文件说明。
 *
 * @package WPCleanAdmin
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
 * @package WPCleanAdmin
 * @version 1.9.19
 */

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\AJAX\Response;
use WPCleanAdmin\Modules\Utilities\Classes\WPAK_Errors;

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
        $GLOBALS['wpak_test_json'] = null;
    }

    /**
     * 执行 test_success_payload。
     *
     * @return void
     */
    public function test_success_payload(): void {
        Response::success( array( 'settings' => array( 'enabled' => true ) ), 'Saved' );

        $this->assertSame( true, $GLOBALS['wpak_test_json']['success'] );
        $this->assertSame( 'Saved', $GLOBALS['wpak_test_json']['message'] );
        $this->assertSame( array( 'enabled' => true ), $GLOBALS['wpak_test_json']['data']['settings'] );
        $this->assertArrayNotHasKey( 'error_code', $GLOBALS['wpak_test_json'] );
    }

    /**
     * 执行 test_error_payload_with_error_code。
     *
     * @return void
     */
    public function test_error_payload_with_error_code(): void {
        Response::error( WPAK_Errors::ERROR_PERMISSION, 'Denied' );

        $this->assertSame( false, $GLOBALS['wpak_test_json']['success'] );
        $this->assertSame( 1002, $GLOBALS['wpak_test_json']['error_code'] );
        $this->assertSame( 'Denied', $GLOBALS['wpak_test_json']['message'] );
        $this->assertSame( array(), $GLOBALS['wpak_test_json']['data'] );
    }
}
