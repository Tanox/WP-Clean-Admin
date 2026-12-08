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
 * Core Functions Tests
 *
 * @package WPCleanAdmin
 */

use PHPUnit\Framework\TestCase;

/**
 * CoreFunctionsTest 类。
 */
class CoreFunctionsTest extends TestCase {

    /**
     * Test that core functions are available
     *
     * @return mixed
     */
    public function test_core_functions_exist() {
        $this->assertTrue( function_exists( 'wpca_get_settings' ) );
        $this->assertTrue( function_exists( 'wpca_get_version' ) );
        $this->assertTrue( function_exists( 'wpca_get_text_domain' ) );
    }

    /**
     * Test get version function
     *
     * @return mixed
     */
    public function test_get_version() {
        $version = wpca_get_version();
        $this->assertIsString( $version );
        $this->assertNotEmpty( $version );
    }

    /**
     * Test get text domain function
     *
     * @return mixed
     */
    public function test_get_text_domain() {
        $domain = wpca_get_text_domain();
        $this->assertEquals( 'wp-clean-admin', $domain );
    }

    /**
     * 执行 test_partial_update_preserves_other_groups。
     *
     * @return void
     */
    public function test_partial_update_preserves_other_groups(): void {
        $GLOBALS['wpca_test_options']['wpca_settings'] = array(
            'login'    => array( 'login_captcha' => 1 ),
            'security' => array( 'two_factor_auth' => 1 ),
        );
        wpca_flush_settings_cache();

        $this->assertTrue(
            wpca_update_settings( array( 'general' => array( 'clean_admin_bar' => 0 ) ) )
        );

        $settings = wpca_get_settings();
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
        $GLOBALS['wpca_test_options']['wpca_settings'] = wpca_get_settings();
        wpca_flush_settings_cache();

        $this->assertTrue( wpca_update_settings( wpca_get_settings() ) );
    }
}
