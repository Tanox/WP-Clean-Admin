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
 * Settings AJAX sanitize 逻辑测试
 *
 * 通过反射调用 private static Settings::sanitize_settings，
 * 验证递归清理防止存储型 XSS（对应 P1 修复）。
 *
 * @package WPCleanAdmin
 */

use PHPUnit\Framework\TestCase;
use WPCleanAdmin\AJAX\Settings;

/**
 * SettingsAjaxTest 类。
 */
class SettingsAjaxTest extends TestCase {

    /**
     * 反射调用 Settings::sanitize_settings
     *
     * @param mixed $value 参数说明.
     * @return class
     */
    private function call_sanitize( $value ) {
        $ref = new ReflectionMethod( Settings::class, 'sanitize_settings' );
        $ref->setAccessible( true );
        return $ref->invoke( null, $value );
    }

    /**
     * 执行 test_sanitize_string_strips_tags。
     *
     * @return mixed
     */
    public function test_sanitize_string_strips_tags() {
        $this->assertEquals( 'safe', $this->call_sanitize( '<img src=x onerror=alert(1)>safe' ) );
    }

    /**
     * 执行 test_sanitize_array_recursive。
     *
     * @return mixed
     */
    public function test_sanitize_array_recursive() {
        $input = array(
            'a' => '<b>bold</b>',
            'b' => array( 'c' => '  spaced  ' ),
        );
        $out   = $this->call_sanitize( $input );
        $this->assertEquals( 'bold', $out['a'] );
        $this->assertEquals( 'spaced', $out['b']['c'] );
    }

    /**
     * 执行 test_sanitize_preserves_scalars。
     *
     * @return mixed
     */
    public function test_sanitize_preserves_scalars() {
        $this->assertSame( 10, $this->call_sanitize( 10 ) );
        $this->assertTrue( $this->call_sanitize( true ) );
    }
}
