<?php
/**
 * WordPress user meta and password polyfills for unit tests.
 *
 * Keeps two-factor recovery-code tests independent from a full WordPress
 * runtime while preserving the single-value meta semantics used by the plugin.
 *
 * @package AdminKit
 * @version 3.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! isset( $GLOBALS['admin_kit_test_user_meta'] ) ) {
    $GLOBALS['admin_kit_test_user_meta'] = array();
}

if ( ! function_exists( 'get_user_meta' ) ) {
    /**
     * Get user meta from the in-memory test store.
     *
     * @param int    $user_id User ID.
     * @param string $key Meta key.
     * @param bool   $single Whether to return a single value.
     * @return mixed
     */
    function get_user_meta( $user_id, $key = '', $single = false ) {
        $user_id = (int) $user_id;
        $meta    = isset( $GLOBALS['admin_kit_test_user_meta'][ $user_id ] )
            ? $GLOBALS['admin_kit_test_user_meta'][ $user_id ]
            : array();

        if ( '' === $key ) {
            return $meta;
        }

        $value = isset( $meta[ $key ] ) ? $meta[ $key ] : '';

        return $single ? $value : ( '' === $value ? array() : array( $value ) );
    }
}

if ( ! function_exists( 'update_user_meta' ) ) {
    /**
     * Update user meta in the in-memory test store.
     *
     * @param int    $user_id User ID.
     * @param string $key Meta key.
     * @param mixed  $value Meta value.
     * @return bool
     */
    function update_user_meta( $user_id, $key, $value ) {
        $user_id = (int) $user_id;

        if ( ! isset( $GLOBALS['admin_kit_test_user_meta'][ $user_id ] ) ) {
            $GLOBALS['admin_kit_test_user_meta'][ $user_id ] = array();
        }

        $GLOBALS['admin_kit_test_user_meta'][ $user_id ][ $key ] = $value;

        return true;
    }
}

if ( ! function_exists( 'delete_user_meta' ) ) {
    /**
     * Delete user meta from the in-memory test store.
     *
     * @param int    $user_id User ID.
     * @param string $key Meta key.
     * @return bool
     */
    function delete_user_meta( $user_id, $key ) {
        $user_id = (int) $user_id;

        unset( $GLOBALS['admin_kit_test_user_meta'][ $user_id ][ $key ] );

        return true;
    }
}

if ( ! function_exists( 'wp_hash_password' ) ) {
    /**
     * Hash a password with the PHP default algorithm.
     *
     * @param string $password Plain password.
     * @return string
     */
    function wp_hash_password( $password ) {
        return password_hash( (string) $password, PASSWORD_DEFAULT );
    }
}

if ( ! function_exists( 'wp_check_password' ) ) {
    /**
     * Verify a password hash.
     *
     * @param string $password Plain password.
     * @param string $hash Stored hash.
     * @param mixed  $user_id Unused user ID (WordPress signature).
     * @return bool
     */
    function wp_check_password( $password, $hash, $user_id = '' ) {
        return password_verify( (string) $password, (string) $hash );
    }
}
