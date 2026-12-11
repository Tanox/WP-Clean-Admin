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
 * REST 访问限制回归测试（OPT-005）
 *
 * @package AdminKit
 * @version 1.9.19
 */

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Utilities\Classes\Resources;

/**
 * RestApiRestrictionTest 类。
 */
class RestApiRestrictionTest extends TestCase {

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']   = array();
        $GLOBALS['admin_kit_test_actions']   = array();
        $GLOBALS['admin_kit_test_filters']   = array();
        $GLOBALS['admin_kit_test_logged_in'] = false;

        // 设置读取带请求级记忆化（OPT-008），用例改写选项后必须失效缓存，
        // 否则会读到上一个用例遗留的快照。
        admin_kit_flush_settings_cache();
    }

    /**
     * 执行 test_filter_registered_on_rest_api_init_when_enabled。
     *
     * @return void
     */
    public function test_filter_registered_on_rest_api_init_when_enabled(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'security' => array( 'restrict_rest_api' => 1 ),
        );

        $resources = Resources::getInstance();
        $resources->register_rest_restriction();

        $this->assertArrayHasKey( 'rest_authentication_errors', $GLOBALS['admin_kit_test_filters'] );
    }

    /**
     * 执行 test_filter_not_registered_when_disabled。
     *
     * @return void
     */
    public function test_filter_not_registered_when_disabled(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'security' => array( 'restrict_rest_api' => 0 ),
        );

        $resources = Resources::getInstance();
        $resources->register_rest_restriction();

        $this->assertArrayNotHasKey( 'rest_authentication_errors', $GLOBALS['admin_kit_test_filters'] );
    }

    /**
     * 执行 test_anonymous_request_gets_403_error。
     *
     * @return void
     */
    public function test_anonymous_request_gets_403_error(): void {
        $GLOBALS['admin_kit_test_logged_in'] = false;

        $resources = Resources::getInstance();
        $result    = $resources->disable_rest_api( null );

        $this->assertInstanceOf( 'WP_Error', $result );
        $this->assertSame( 'rest_not_logged_in', $result->get_error_code() );
        $this->assertSame( 403, $result->get_error_data()['status'] );
    }

    /**
     * 执行 test_authenticated_request_passes_through。
     *
     * @return void
     */
    public function test_authenticated_request_passes_through(): void {
        $GLOBALS['admin_kit_test_logged_in'] = true;

        $resources = Resources::getInstance();
        $result    = $resources->disable_rest_api( null );

        $this->assertNull( $result );
    }

    /**
     * 执行 test_existing_error_is_preserved。
     *
     * @return void
     */
    public function test_existing_error_is_preserved(): void {
        $GLOBALS['admin_kit_test_logged_in'] = false;

        $existing  = new WP_Error( 'some_other_error', 'Existing', array( 'status' => 500 ) );
        $resources = Resources::getInstance();
        $result    = $resources->disable_rest_api( $existing );

        $this->assertSame( $existing, $result );
    }
}
