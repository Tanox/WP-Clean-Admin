<?php
/**
 * wpca-wordpress-stubs-part5.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 5 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.0
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'wp_delete_attachment' ) ) {
    function wp_delete_attachment( $post_id, $force_delete = false ) {
        return false;
    }
}

if ( ! function_exists( 'wp_delete_post' ) ) {
    function wp_delete_post( $post_id, $force_delete = false ) {
        return false;
    }
}

if ( ! function_exists( 'wp_send_json_error' ) ) {
    function wp_send_json_error( $response = null, $status_code = null ) {
    }
}

if ( ! function_exists( 'wp_send_json_success' ) ) {
    function wp_send_json_success( $response = null ) {
    }
}

if ( ! function_exists( 'wp_count_posts' ) ) {
    function wp_count_posts( $type = 'post', $perm = '' ) {
        return (object) array();
    }
}

if ( ! function_exists( 'wp_count_comments' ) ) {
    function wp_count_comments() {
        return (object) array();
    }
}

if ( ! function_exists( 'count_users' ) ) {
    function count_users( $strategy = 'time' ) {
        return array();
    }
}

if ( ! function_exists( 'get_plugins' ) ) {
    function get_plugins( $plugin_folder = '' ) {
        return array();
    }
}

if ( ! function_exists( 'wp_get_themes' ) ) {
    function wp_get_themes( $args = array() ) {
        return array();
    }
}

if ( ! function_exists( 'wp_get_theme' ) ) {
    function wp_get_theme( $stylesheet = null, $theme_root = null ) {
        return (object) array();
    }
}

if ( ! class_exists( 'WP_Roles' ) ) {
    class WP_Roles {
        public function get_role( $role ) {
            return false;
        }
    }
}

if ( ! class_exists( 'WP_Theme' ) ) {
    class WP_Theme {
        public function parent() {
            return null;
        }

        public function get( $header ) {
            return '';
        }
    }
}

if ( ! class_exists( 'WPCA_Errors' ) ) {
    class WPCA_Errors {
        public function add( $code, $message ) {
        }

        public function get( $code = '' ) {
            return array();
        }

        public function has( $code = '' ) {
            return false;
        }

        public function get_error_messages( $code = '' ) {
            return array();
        }
    }
}