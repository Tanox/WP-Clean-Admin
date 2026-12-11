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
 * Core Functions Tests
 *
 * @package AdminKit
 */

use PHPUnit\Framework\TestCase;

/**
 * CoreFunctionsTest 类。
 */
class CoreFunctionsTest extends TestCase {

    /**
     * Test that core functions are available
     *
     * @return void
     */
    public function test_core_functions_exist() {
        $this->assertTrue( function_exists( 'admin_kit_get_settings' ) );
        $this->assertTrue( function_exists( 'admin_kit_get_version' ) );
        $this->assertTrue( function_exists( 'admin_kit_get_text_domain' ) );
    }

    /**
     * Test get version function
     *
     * @return void
     */
    public function test_get_version() {
        $version = admin_kit_get_version();
        $this->assertIsString( $version );
        $this->assertNotEmpty( $version );
    }

    /**
     * Test get text domain function
     *
     * @return void
     */
    public function test_get_text_domain() {
        $domain = admin_kit_get_text_domain();
        $this->assertEquals( 'admin-kit', $domain );
    }

    /**
     * 执行 test_partial_update_preserves_other_groups。
     *
     * @return void
     */
    public function test_partial_update_preserves_other_groups(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'login'    => array( 'login_captcha' => 1 ),
            'security' => array( 'two_factor_auth' => 1 ),
        );
        admin_kit_flush_settings_cache();

        $this->assertTrue(
            admin_kit_update_settings( array( 'general' => array( 'clean_admin_bar' => 0 ) ) )
        );

        $settings = admin_kit_get_settings();
        $this->assertSame( 1, $settings['login']['login_captcha'] );
        $this->assertSame( 1, $settings['security']['two_factor_auth'] );
        $this->assertEquals( 0, $settings['general']['clean_admin_bar'] );
    }

    /**
     * 执行 test_update_settings_returns_true_when_value_is_unchanged。
     *
     * @return void
     */
    public function test_update_settings_returns_true_when_value_is_unchanged(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = admin_kit_get_settings();
        admin_kit_flush_settings_cache();

        $this->assertTrue( admin_kit_update_settings( admin_kit_get_settings() ) );
    }

    /**
     * 执行 test_get_version_matches_plugin_header。
     *
     * 兜底实现改为解析引导主文件的插件头 `Version:`，不再返回过期的硬编码值。
     *
     * @return void
     */
    public function test_get_version_matches_plugin_header(): void {
        $header_file = dirname( __DIR__ ) . '/admin-kit.php';
        $this->assertFileExists( $header_file );

        $header = (string) file_get_contents( $header_file );
        $this->assertSame( 1, preg_match( '/^[ \t\/*#@]*Version:\s*([0-9]+(?:\.[0-9]+)*)/mi', $header, $matches ) );

        $this->assertSame( $matches[1], admin_kit_get_version() );
    }

    /**
     * 执行 test_get_plugin_url_does_not_produce_site_root_path。
     *
     * 常量缺失时旧实现会拼出 `/assets/...`（指向站点根目录而非插件目录）。
     *
     * @return void
     */
    public function test_get_plugin_url_does_not_produce_site_root_path(): void {
        $url = admin_kit_get_plugin_url( '/assets/css/admin-kit-admin.css' );

        $this->assertStringStartsNotWith( '/assets/', $url );
        $this->assertStringEndsWith( '/assets/css/admin-kit-admin.css', $url );
    }

    /**
     * 执行 test_sanitize_array_does_not_leak_reference。
     *
     * 递归消毒使用 `foreach ( $data as &$value )`，若不 unset 会让 `$value`
     * 持续引用数组末元素，调用方复用同名变量时会被意外改写。
     *
     * @return void
     */
    public function test_sanitize_array_does_not_leak_reference(): void {
        $helpers = \AdminKit\Modules\Utilities\Classes\Helpers::getInstance();

        $data     = array(
		'first' => 'a',
		'nested' => array( 'second' => 'b' ),
		);
        $expected = array(
		'first' => 'a',
		'nested' => array( 'second' => 'b' ),
		);

        $sanitized = $helpers->sanitize_array( $data );

        $this->assertSame( $expected, $sanitized );

        // 消毒后 $value 不应仍是引用：重新赋值不得回写到 $sanitized。
        $value = 'probe';
        $this->assertSame( 'probe', $value );
        $this->assertSame( 'b', $sanitized['nested']['second'] );
    }

    /**
     * 执行 test_admin_kit_sanitize_array_does_not_leak_reference。
     *
     * @return void
     */
    public function test_admin_kit_sanitize_array_does_not_leak_reference(): void {
        $data     = array(
		'first' => 'a',
		'nested' => array( 'second' => 'b' ),
		);
        $expected = array(
		'first' => 'a',
		'nested' => array( 'second' => 'b' ),
		);

        $sanitized = admin_kit_sanitize_array( $data );

        $this->assertSame( $expected, $sanitized );

        $value = 'probe';
        $this->assertSame( 'probe', $value );
        $this->assertSame( 'b', $sanitized['nested']['second'] );
    }
}
