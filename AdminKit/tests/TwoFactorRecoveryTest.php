<?php
/**
 * Two-factor recovery code tests.
 *
 * Covers generation format, hashed storage, one-time consumption, remaining
 * count, one-time display buffer and reset cleanup.
 *
 * @package AdminKit
 * @version 3.0.1
 */

namespace AdminKit\Tests;

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Login_TwoFactor;

require_once __DIR__ . '/bootstrap.php';

/**
 * TwoFactorRecoveryTest class.
 */
class TwoFactorRecoveryTest extends TestCase {

    /**
     * Reset the in-memory user meta store.
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_user_meta'] = array();
        $GLOBALS['admin_kit_test_options']   = array();
    }

    /**
     * Reset state after each test.
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['admin_kit_test_user_meta'] = array();
        $GLOBALS['admin_kit_test_options']   = array();
    }

    /**
     * Recovery codes are formatted, unique and stored only as hashes.
     *
     * @return void
     */
    public function test_generate_recovery_codes_stores_hashes(): void {
        $two_factor = new Login_TwoFactor();
        $codes      = $two_factor->generate_recovery_codes( 7 );

        $this->assertCount( 8, $codes );
        $this->assertCount( 8, array_unique( $codes ) );

        foreach ( $codes as $code ) {
            $this->assertMatchesRegularExpression( '/^[A-Z2-9]{4}-[A-Z2-9]{4}$/', $code );
        }

        $hashes = get_user_meta( 7, 'admin_kit_two_factor_recovery_codes', true );
        $this->assertIsArray( $hashes );
        $this->assertCount( 8, $hashes );
        $this->assertNotContains( $codes[0], $hashes );
        $this->assertSame( 8, $two_factor->get_recovery_code_count( 7 ) );
    }

    /**
     * A recovery code works once and is removed after use.
     *
     * @return void
     */
    public function test_recovery_code_is_single_use(): void {
        $two_factor = new Login_TwoFactor();
        $codes      = $two_factor->generate_recovery_codes( 8 );
        $input      = strtolower( str_replace( '-', ' ', $codes[0] ) );

        $this->assertTrue( $two_factor->verify_recovery_code( 8, $input ) );
        $this->assertFalse( $two_factor->verify_recovery_code( 8, $input ) );
        $this->assertSame( 7, $two_factor->get_recovery_code_count( 8 ) );
    }

    /**
     * Invalid or malformed values never match.
     *
     * @return void
     */
    public function test_invalid_recovery_code_is_rejected(): void {
        $two_factor = new Login_TwoFactor();
        $two_factor->generate_recovery_codes( 9 );

        $this->assertFalse( $two_factor->verify_recovery_code( 9, '' ) );
        $this->assertFalse( $two_factor->verify_recovery_code( 9, '123456' ) );
        $this->assertFalse( $two_factor->verify_recovery_code( 9, 'AAAA-AAAA' ) );
        $this->assertSame( 8, $two_factor->get_recovery_code_count( 9 ) );
    }

    /**
     * Plain codes are returned once and then removed from the transient.
     *
     * @return void
     */
    public function test_plain_codes_are_displayed_once(): void {
        $two_factor = new Login_TwoFactor();
        $codes      = $two_factor->generate_recovery_codes( 10 );

        $this->assertSame( $codes, $two_factor->pull_recovery_codes_plain( 10 ) );
        $this->assertSame( array(), $two_factor->pull_recovery_codes_plain( 10 ) );
    }

    /**
     * Resetting two-factor authentication removes secret and recovery codes.
     *
     * @return void
     */
    public function test_reset_removes_secret_and_codes(): void {
        $two_factor = new Login_TwoFactor();
        $two_factor->generate_two_factor_secret( 11 );
        $two_factor->set_two_factor_enabled( 11, true );
        $two_factor->generate_recovery_codes( 11 );

        $two_factor->reset_two_factor( 11 );

        $this->assertSame( '', $two_factor->get_two_factor_secret( 11 ) );
        $this->assertSame( 0, $two_factor->get_recovery_code_count( 11 ) );
        $this->assertEmpty( get_user_meta( 11, 'admin_kit_two_factor_enabled', true ) );
    }
}
