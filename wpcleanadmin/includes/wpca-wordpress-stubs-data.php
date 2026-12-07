<?php
/**
 * wpca-wordpress-stubs-data.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 3 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.0
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'add_submenu_page' ) ) {
    function add_submenu_page( $parent_slug, $page_title, $menu_title, $capability, $menu_slug, $function = '' ) {
        return $menu_slug;
    }
}

if ( ! function_exists( 'override_function' ) ) {
    function override_function( $function, $callback ) {
        return false;
    }
}

if ( ! function_exists( 'runkit_function_redefine' ) ) {
    function runkit_function_redefine( $function_name, $argument_list, $code ) {
        return false;
    }
}

if ( ! function_exists( 'wp_enqueue_script' ) ) {
    function wp_enqueue_script( $handle, $src = '', $deps = array(), $ver = false, $in_footer = false ) {
    }
}

if ( ! function_exists( 'wp_localize_script' ) ) {
    function wp_localize_script( $handle, $object_name, $l10n ) {
    }
}

if ( ! function_exists( 'wp_create_nonce' ) ) {
    function wp_create_nonce( $action = -1 ) {
        return '';
    }
}

if ( ! function_exists( 'size_format' ) ) {
    function size_format( $bytes, $decimals = 0 ) {
        return '';
    }
}

if ( ! function_exists( 'get_locale' ) ) {
    function get_locale() {
        return 'en_US';
    }
}

if ( ! function_exists( 'is_multisite' ) ) {
    function is_multisite() {
        return false;
    }
}

if ( ! function_exists( 'plugin_dir_path' ) ) {
    function plugin_dir_path( $file ) {
        return dirname( $file ) . '/';
    }
}

if ( ! function_exists( 'plugin_dir_url' ) ) {
    function plugin_dir_url( $file ) {
        return '';
    }
}

if ( ! function_exists( 'flush_rewrite_rules' ) ) {
    function flush_rewrite_rules( $hard = true ) {
    }
}

if ( ! function_exists( 'get_bloginfo' ) ) {
    function get_bloginfo( $show = '', $filter = 'raw' ) {
        return '';
    }
}

if ( ! function_exists( 'get_admin_bar' ) ) {
    function get_admin_bar() {
        return null;
    }
}

if ( ! class_exists( 'WP_Admin_Bar' ) ) {
    class WP_Admin_Bar {
        public function remove_node( $id ) {
        }

        public function get_node( $id ) {
            return null;
        }

        public function add_node( $node ) {
        }

        public function get_nodes() {
            return array();
        }
    }
}

if ( ! class_exists( 'WP_Error' ) ) {
    class WP_Error {
        public function __construct( $code = '', $message = '', $data = '' ) {
        }

        public function get_error_code() {
            return '';
        }

        public function get_error_message( $code = '' ) {
            return '';
        }

        public function get_error_messages( $code = '' ) {
            return array();
        }
    }
}

if ( ! class_exists( 'wpdb' ) ) {
    class wpdb {
        public $db_version;

        public function db_version() {
            return '';
        }

        public function query( $query ) {
            return false;
        }

        public function get_results( $query, $output = OBJECT ) {
            return array();
        }

        public function get_row( $query, $output = OBJECT, $y = 0 ) {
            return null;
        }

        public function get_col( $query, $x = 0 ) {
            return array();
        }

        public function get_var( $query, $x = 0, $y = 0 ) {
            return null;
        }

        public function prepare( $query, ...$args ) {
            return $query;
        }
    }
}

if ( ! function_exists( 'is_user_logged_in' ) ) {
    function is_user_logged_in() {
        return false;
    }
}

if ( ! function_exists( 'wp_next_scheduled' ) ) {
    function wp_next_scheduled( $hook, $args = array() ) {
        return false;
    }
}

