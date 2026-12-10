<?php
/**
 * Legacy prefix migration tests
 *
 * 验证 2.0.0 升级时旧 wpca_* 数据能迁移到 wpak_*，且新键已存在时旧键被清除。
 *
 * @package WPCleanAdmin
 * @version 2.0.0
 * @author Tanox
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/includes/wpak-migration.php';

/**
 * Minimal wpdb double used by the migration helpers.
 */
class LegacyMigrationFakeWpdb {
    /**
     * Last prepared statement arguments.
     *
     * @var array
     */
    public $last_args = array();

    /**
     * Options table name.
     *
     * @var string
     */
    public $options = 'wp_options';

    /**
     * User meta table name.
     *
     * @var string
     */
    public $usermeta = 'wp_usermeta';

    /**
     * Option rows.
     *
     * @var array
     */
    public $option_rows = array();

    /**
     * User meta rows.
     *
     * @var array
     */
    public $meta_rows = array();

    /**
     * Store prepared arguments; the fake executor reads them directly.
     *
     * @param string $query Query template.
     * @param mixed  ...$args Query arguments.
     * @return string
     */
    public function prepare( $query, ...$args ) {
        $this->last_args = $args;
        return $query;
    }

    /**
     * Escape LIKE wildcards.
     *
     * @param string $text Raw text.
     * @return string
     */
    public function esc_like( $text ) {
        return str_replace( array( '\\', '%', '_' ), array( '\\\\', '\\%', '\\_' ), $text );
    }

    /**
     * Return matching names from the last prepared statement.
     *
     * @param string $query Query template.
     * @return array
     */
    public function get_col( $query ) {
        $pattern = isset( $this->last_args[0] ) ? $this->to_regex( (string) $this->last_args[0] ) : '//';
        $is_meta = strpos( $query, $this->usermeta ) !== false;
        $column  = $is_meta ? 'meta_key' : 'option_name';
        $rows    = $is_meta ? $this->meta_rows : $this->option_rows;
        $names   = array();

        foreach ( $rows as $row ) {
            if ( preg_match( $pattern, (string) $row[ $column ] ) ) {
                $names[] = $row[ $column ];
            }
        }

        return $names;
    }

    /**
     * Return a count or row id for the last prepared statement.
     *
     * @param string $query Query template.
     * @return int
     */
    public function get_var( $query ) {
        $needle  = isset( $this->last_args[0] ) ? (string) $this->last_args[0] : '';
        $is_meta = strpos( $query, $this->usermeta ) !== false;
        $rows    = $is_meta ? $this->meta_rows : $this->option_rows;
        $key     = $is_meta ? 'meta_key' : 'option_name';

        if ( strpos( $query, 'COUNT(*)' ) !== false ) {
            $count = 0;
            foreach ( $rows as $row ) {
                if ( $needle === (string) $row[ $key ] ) {
                    ++$count;
                }
            }
            return $count;
        }

        foreach ( $rows as $row ) {
            if ( $needle === (string) $row[ $key ] ) {
                return $is_meta ? (int) $row['umeta_id'] : (int) $row['option_id'];
            }
        }

        return 0;
    }

    /**
     * Apply UPDATE or DELETE from the last prepared statement.
     *
     * @param string $query Query template.
     * @return int
     */
    public function query( $query ) {
        $is_meta = strpos( $query, $this->usermeta ) !== false;
        $rows    = &$this->option_rows;
        $name    = 'option_name';
        $id      = 'option_id';

        if ( $is_meta ) {
            $rows = &$this->meta_rows;
            $name = 'meta_key';
            $id   = 'umeta_id';
        }

        if ( strpos( $query, 'UPDATE' ) === 0 ) {
            $new_name    = (string) $this->last_args[0];
            $target      = (string) $this->last_args[1];
            $where_field = strpos( $query, 'option_id' ) !== false ? 'option_id' : $name;
            foreach ( $rows as &$row ) {
                if ( $target === (string) $row[ $where_field ] ) {
                    $row[ $name ] = $new_name;
                }
            }
            unset( $row );
            return 1;
        }

        if ( strpos( $query, 'DELETE' ) === 0 ) {
            $needle = (string) $this->last_args[0];
            $field  = strpos( $query, 'option_id' ) !== false ? 'option_id' : $name;
            foreach ( $rows as $index => $row ) {
                if ( $needle === (string) $row[ $field ] ) {
                    unset( $rows[ $index ] );
                }
            }
            $rows = array_values( $rows );
            return 1;
        }

        return 0;
    }

    /**
     * Convert a LIKE pattern to a regex.
     *
     * @param string $like LIKE pattern.
     * @return string
     */
    private function to_regex( $like ) {
        $like  = str_replace( array( '\\_', '\\%', '\\\\' ), array( '_', '%', '\\' ), $like );
        $parts = explode( '%', $like );
        $parts = array_map(
            function ( $part ) {
                return preg_quote( $part, '/' );
            },
            $parts
        );
        return '/^' . implode( '.*', $parts ) . '$/';
    }
}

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
     * Confirm option, transient and user meta keys are renamed.
     *
     * @return void
     */
    public function test_renames_legacy_keys_and_drops_duplicates(): void {
        $db              = new LegacyMigrationFakeWpdb();
        $db->option_rows = array(
            array(
		'option_id' => 1,
		'option_name' => 'wpca_settings',
		'option_value' => array( 'a' => 1 ),
		),
            array(
		'option_id' => 2,
		'option_name' => '_transient_wpca_health_report',
		'option_value' => 'cached',
		),
            array(
		'option_id' => 3,
		'option_name' => 'wpak_settings',
		'option_value' => array( 'b' => 2 ),
		),
        );
        $db->meta_rows   = array(
            array(
		'umeta_id' => 1,
		'meta_key' => 'wpca_two_factor_secret', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- 迁移测试数据
		'meta_value' => 'secret', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- 迁移测试数据
		),
        );
        $GLOBALS['wpdb'] = $db;

        $this->assertTrue( wpak_migrate_rename_options( $db ) );
        $this->assertTrue( wpak_migrate_rename_usermeta( $db ) );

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
        $this->assertSame( array( '_transient_wpak_health_report', 'wpak_settings' ), $option_names );
        $this->assertSame( array( 'wpak_two_factor_secret' ), $meta_keys );
    }
}
