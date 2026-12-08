<?php
/**
 * wpca-wordpress-stubs-part5.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package WPCleanAdmin
 * @version 1.10.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'wp_delete_attachment' ) ) {
    /**
     * 执行 wp_delete_attachment。
     *
     * @param mixed $post_id 参数说明.
     * @param mixed $force_delete 参数说明.
     * @return mixed
     */
    function wp_delete_attachment( $post_id, $force_delete = false ) {
        return false;
    }
}
if ( ! function_exists( 'wp_delete_post' ) ) {
    /**
     * 执行 wp_delete_post。
     *
     * @param mixed $post_id 参数说明.
     * @param mixed $force_delete 参数说明.
     * @return mixed
     */
    function wp_delete_post( $post_id, $force_delete = false ) {
        return false;
    }
}
if ( ! function_exists( 'wp_send_json_error' ) ) {
    /**
     * 执行 wp_send_json_error。
     *
     * @param mixed $response 参数说明.
     * @param mixed $status_code 参数说明.
     * @return mixed
     */
    function wp_send_json_error( $response = null, $status_code = null ) {
    }
}
if ( ! function_exists( 'wp_send_json_success' ) ) {
    /**
     * 执行 wp_send_json_success。
     *
     * @param mixed $response 参数说明.
     * @return mixed
     */
    function wp_send_json_success( $response = null ) {
    }
}
if ( ! function_exists( 'wp_count_posts' ) ) {
    /**
     * 执行 wp_count_posts。
     *
     * @param mixed $type 参数说明.
     * @param mixed $perm 参数说明.
     * @return mixed
     */
    function wp_count_posts( $type = 'post', $perm = '' ) {
        return (object) array();
    }
}
if ( ! function_exists( 'wp_count_comments' ) ) {
    /**
     * 执行 wp_count_comments。
     *
     * @return mixed
     */
    function wp_count_comments() {
        return (object) array();
    }
}
if ( ! function_exists( 'count_users' ) ) {
    /**
     * 执行 count_users。
     *
     * @param mixed $strategy 参数说明.
     * @return mixed
     */
    function count_users( $strategy = 'time' ) {
        return array();
    }
}
if ( ! function_exists( 'get_plugins' ) ) {
    /**
     * 执行 get_plugins。
     *
     * @param mixed $plugin_folder 参数说明.
     * @return mixed
     */
    function get_plugins( $plugin_folder = '' ) {
        return array();
    }
}
if ( ! function_exists( 'wp_get_themes' ) ) {
    /**
     * 执行 wp_get_themes。
     *
     * @param mixed $args 参数说明.
     * @return mixed
     */
    function wp_get_themes( $args = array() ) {
        return array();
    }
}
if ( ! function_exists( 'wp_get_theme' ) ) {
    /**
     * 执行 wp_get_theme。
     *
     * @param mixed $stylesheet 参数说明.
     * @param mixed $theme_root 参数说明.
     * @return mixed
     */
    function wp_get_theme( $stylesheet = null, $theme_root = null ) {
        return (object) array();
    }
}
if ( ! class_exists( 'WP_Roles' ) ) {
    /**
     * WP_Roles 类。
     */
    class WP_Roles {
        /**
         * 执行 get_role。
         *
         * @param mixed $role 参数说明.
         * @return mixed
         */
        public function get_role( $role ) {
            return false;
        }
    }
}
if ( ! class_exists( 'WP_Theme' ) ) {
    /**
     * WP_Theme 类。
     */
    class WP_Theme {
        /**
         * 执行 parent。
         *
         * @return mixed
         */
        public function parent() {
            return null;
        }

        /**
         * 执行 get。
         *
         * @param mixed $header 参数说明.
         * @return mixed
         */
        public function get( $header ) {
            return '';
        }
    }
}
