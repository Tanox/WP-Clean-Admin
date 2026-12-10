<?php
/**
 * Minimal wpdb double used by the legacy migration tests
 *
 * 仅提供迁移函数所需的 prepare / esc_like / get_col / get_var / query 行为。
 *
 * @package WPCleanAdmin
 * @version 2.0.0
 * @author Tanox
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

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
