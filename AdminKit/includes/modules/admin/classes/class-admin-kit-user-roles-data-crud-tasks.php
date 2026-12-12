<?php
/**
 * AdminKit User Roles Data CRUD Tasks
 *
 * 角色 CRUD 操作方法，公开 API 不变。
 * 主类 `User_Roles_Data` 通过 `use UserRolesDataCrudTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * User roles data CRUD tasks
 */
trait UserRolesDataCrudTasks {

    /**
     * WordPress 内置角色不允许通过插件 API 删除或覆盖
     *
     * @param string $role_slug Role slug.
     * @return bool
     */
    private function is_builtin_role( string $role_slug ): bool {
        return in_array( $role_slug, array( 'administrator', 'editor', 'author', 'contributor', 'subscriber' ), true );
    }

    /**
     * 规范化角色 slug（小写、仅保留字母数字与下划线/连字符）
     *
     * @param string $role_slug 原始角色 slug.
     * @return string
     */
    private function normalize_role_slug( string $role_slug ): string {
        $role_slug = trim( $role_slug );

        return function_exists( '\sanitize_key' )
            ? \sanitize_key( $role_slug )
            : (string) preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $role_slug ) );
    }

    /**
     * Create new role
     *
     * @param string $role_slug 参数说明.
     * @param string $role_name 参数说明.
     * @param array  $capabilities 参数说明.
     * @return array Create result
     */
    public function create_role( string $role_slug, string $role_name, array $capabilities = array() ): array {
        $result = array(
            'success' => false,
            'message' => \__( 'Failed to create role', 'admin-kit' ),
        );

        $role_slug = $this->normalize_role_slug( $role_slug );

        if ( '' === $role_slug || $this->is_builtin_role( $role_slug ) ) {
            $result['message'] = \__( 'Invalid or built-in role name', 'admin-kit' );
            return $result;
        }

        // Check if role already exists
        if ( function_exists( 'get_role' ) && \get_role( $role_slug ) ) {
            $result['message'] = \__( 'Role already exists', 'admin-kit' );
            return $result;
        }

        // Create new role
        $role = ( function_exists( 'add_role' ) ? \add_role( $role_slug, $role_name, $capabilities ) : false );

        if ( $role ) {
            $result['success'] = true;
            $result['message'] = \__( 'Role created successfully', 'admin-kit' );
        }

        return $result;
    }

    /**
     * Delete role
     *
     * @param string $role_slug 参数说明.
     * @return array Delete result
     */
    public function delete_role( $role_slug ) {
        $result = array(
            'success' => false,
            'message' => \__( 'Failed to delete role', 'admin-kit' ),
        );

        $role_slug = $this->normalize_role_slug( (string) $role_slug );

        // Check if role exists
        if ( '' === $role_slug || ! ( function_exists( 'get_role' ) && \get_role( $role_slug ) ) ) {
            $result['message'] = \__( 'Role does not exist', 'admin-kit' );
            return $result;
        }

        if ( $this->is_builtin_role( (string) $role_slug ) ) {
            $result['message'] = \__( 'Built-in roles cannot be deleted', 'admin-kit' );
            return $result;
        }

        // Delete role
        if ( function_exists( '\remove_role' ) && \remove_role( $role_slug ) ) {
            $result['success'] = true;
            $result['message'] = \__( 'Role deleted successfully', 'admin-kit' );
        }

        return $result;
    }

    /**
     * Duplicate role
     *
     * @param string $role_slug 参数说明.
     * @param string $new_role_name 参数说明.
     * @param string $new_role_slug 参数说明.
     * @return array Duplicate result
     */
    public function duplicate_role( $role_slug, $new_role_name, $new_role_slug ) {
        $result = array(
            'success' => false,
            'message' => \__( 'Failed to duplicate role', 'admin-kit' ),
        );

        $role_slug     = $this->normalize_role_slug( (string) $role_slug );
        $new_role_slug = $this->normalize_role_slug( (string) $new_role_slug );

        // Check if source role exists
        $source_role = ( function_exists( 'get_role' ) ? \get_role( $role_slug ) : false );
        if ( ! $source_role ) {
            $result['message'] = \__( 'Source role does not exist', 'admin-kit' );
            return $result;
        }

        // Check if new role already exists
        if ( function_exists( 'get_role' ) && \get_role( $new_role_slug ) ) {
            $result['message'] = \__( 'New role already exists', 'admin-kit' );
            return $result;
        }

        if ( '' === $new_role_slug || $this->is_builtin_role( $new_role_slug ) ) {
            $result['message'] = \__( 'Invalid or built-in role name', 'admin-kit' );
            return $result;
        }

        // Create new role with same capabilities
        $new_role = ( function_exists( 'add_role' ) ? \add_role( $new_role_slug, $new_role_name, $source_role->capabilities ) : false );

        if ( $new_role ) {
            $result['success'] = true;
            $result['message'] = \__( 'Role duplicated successfully', 'admin-kit' );
        }

        return $result;
    }
}
