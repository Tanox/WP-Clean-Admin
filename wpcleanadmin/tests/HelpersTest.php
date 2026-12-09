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
 * Helpers 类单元测试
 *
 * 覆盖与本次审计修复相关的核心逻辑：
 * - sanitize_array（设置清理，对应 settings-ajax 的 sanitize_settings）
 * - validate_ajax_nonce（nonce 校验，对应 AJAX 字段名统一修复）
 * - format_bytes（纯函数，无依赖）
 *
 * @package WPCleanAdmin
 * @version 1.9.19
 */

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\Modules\Utilities\Classes\Helpers;

/**
 * HelpersTest 类。
 */
class HelpersTest extends TestCase {

    /**
     * 说明。
     *
     * @var Helpers
     */
    private $helpers;

    /**
     * 执行 setUp。
     *
     * @return void
     */
    protected function setUp(): void {
        $this->helpers = Helpers::getInstance();
    }

    /**
     * 测试递归清理数组 —— 对应 P1 settings sanitize 修复
     *
     * @return void
     */
    public function test_sanitize_array_strips_tags() {
        $input = array(
            'title'   => '<script>alert(1)</script>Hello',
            'nested'  => array( 'name' => '  Trim me  ' ),
            'enabled' => true,
            'count'   => 42,
        );

        $result = $this->helpers->sanitize_array( $input );

        $this->assertEquals( 'Hello', $result['title'] );
        $this->assertEquals( 'Trim me', $result['nested']['name'] );
        $this->assertTrue( $result['enabled'] );
        $this->assertSame( 42, $result['count'] );
    }

    /**
     * 测试格式字节换算正确
     *
     * @return void
     */
    public function test_format_bytes() {
        $this->assertEquals( '0 B', $this->helpers->format_bytes( 0 ) );
        $this->assertEquals( '1 KB', $this->helpers->format_bytes( 1024 ) );
        $this->assertEquals( '1 MB', $this->helpers->format_bytes( 1024 * 1024 ) );
    }

    /**
     * 测试时间格式换算（由组合 trait HelpersFormatTimeTasks 提供）
     *
     * @return void
     */
    public function test_format_seconds() {
        $this->assertSame( '', $this->helpers->format_seconds( 0 ) );
        $this->assertSame( '1 day, 1 hour, 1 minute, 1 second', $this->helpers->format_seconds( 90061 ) );
    }

    /**
     * 测试 nonce 校验：无效 nonce 返回 false
     *
     * @return void
     */
    public function test_validate_ajax_nonce_rejects_invalid() {
        $this->assertFalse( $this->helpers->validate_ajax_nonce( 'invalid-nonce' ) );
    }
}
