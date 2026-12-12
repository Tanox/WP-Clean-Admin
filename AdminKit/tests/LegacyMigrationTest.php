<?php
/**
 * Legacy prefix migration tests
 *
 * 验证 3.0 升级时旧 wpak_*（2.x）与 wpca_*（1.x）数据能迁移到 admin_kit_*，
 * 且新键已存在时旧键被清除。
 *
 * @package AdminKit
 * @version 3.0.0
 * @author Tanox
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/includes/admin-kit-migration.php';

require_once __DIR__ . '/legacy-migration-fake-wpdb.php';

/**
 * Legacy migration helper tests.
 */
class LegacyMigrationTest extends TestCase {

    /**
     * Restore globals after each test.
     *
     * @return void
     */
    protected function tearDown(): void {
        unset( $GLOBALS['wpdb'] );
        parent::tearDown();
    }

    /**
     * Confirm 2.x option, transient and user meta keys are renamed.
     *
     * @return void
     */
    public function test_renames_2x_keys_and_drops_duplicates(): void {
        $db              = new LegacyMigrationFakeWpdb();
        $db->option_rows = array(
            array(
                'option_id' => 1,
                'option_name' => 'wpak_settings',
                'option_value' => array( 'a' => 1 ),
            ),
            array(
                'option_id' => 2,
                'option_name' => '_transient_wpak_health_report',
                'option_value' => 'cached',
            ),
            array(
                'option_id' => 3,
                'option_name' => 'admin_kit_settings',
                'option_value' => array( 'b' => 2 ),
            ),
        );
        $db->meta_rows   = array(
            array(
                'umeta_id' => 1,
                'user_id' => 1,
                'meta_key' => 'wpak_two_factor_secret', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- 迁移测试数据
                'meta_value' => 'secret', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- 迁移测试数据
            ),
        );
        $GLOBALS['wpdb'] = $db;

        $this->assertTrue( admin_kit_migrate_rename_options( $db ) );
        $this->assertTrue( admin_kit_migrate_rename_usermeta( $db ) );

        $option_names = array();
        foreach ( $db->option_rows as $row ) {
            $option_names[] = $row['option_name'];
        }
        $meta_keys = array();
        foreach ( $db->meta_rows as $row ) {
            $meta_keys[] = $row['meta_key'];
        }

        sort( $option_names );
        sort( $meta_keys );
        $this->assertSame( array( '_transient_admin_kit_health_report', 'admin_kit_settings' ), $option_names );
        $this->assertSame( array( 'admin_kit_two_factor_secret' ), $meta_keys );
    }

    /**
     * Confirm 1.x keys are renamed for users upgrading straight from 1.x.
     *
     * @return void
     */
    public function test_renames_1x_keys(): void {
        $db              = new LegacyMigrationFakeWpdb();
        $db->option_rows = array(
            array(
                'option_id' => 1,
                'option_name' => 'wpca_settings',
                'option_value' => array( 'a' => 1 ),
            ),
            array(
                'option_id' => 2,
                'option_name' => '_transient_timeout_wpca_health_report',
                'option_value' => '600',
            ),
        );
        $db->meta_rows   = array(
            array(
                'umeta_id' => 1,
                'user_id' => 1,
                'meta_key' => 'wpca_two_factor_secret', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- 迁移测试数据
                'meta_value' => 'secret', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- 迁移测试数据
            ),
        );
        $GLOBALS['wpdb'] = $db;

        $this->assertTrue( admin_kit_migrate_rename_options( $db ) );
        $this->assertTrue( admin_kit_migrate_rename_usermeta( $db ) );

        $option_names = array();
        foreach ( $db->option_rows as $row ) {
            $option_names[] = $row['option_name'];
        }
        $meta_keys = array();
        foreach ( $db->meta_rows as $row ) {
            $meta_keys[] = $row['meta_key'];
        }

        sort( $option_names );
        sort( $meta_keys );
        $this->assertSame( array( '_transient_timeout_admin_kit_health_report', 'admin_kit_settings' ), $option_names );
        $this->assertSame( array( 'admin_kit_two_factor_secret' ), $meta_keys );
    }
}
