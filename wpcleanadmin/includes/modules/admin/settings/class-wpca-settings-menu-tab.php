<?php
/**
 * WPCleanAdmin Settings Menu Tab
 *
 * 设置页「菜单管理」Tab：展示后台顶级菜单与子菜单，支持拖拽排序、
 * 显示/隐藏与受保护菜单提示。数据读写统一走 Menu_Customizer。
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version 1.11.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.10.0
 */

namespace WPCleanAdmin\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 菜单管理 Tab 渲染类
 */
class Settings_Menu_Tab {

    /**
     * 渲染菜单管理 Tab。
     *
     * @return void
     */
    public function render(): void {
        $customizer = '\WPCleanAdmin\Modules\Admin\Classes\Menu_Customizer';

        if ( ! class_exists( $customizer ) || ! method_exists( $customizer, 'getInstance' ) ) {
            echo '<p class="wpca-menu-empty">' . \esc_html__( 'Menu customizer is not available.', 'wp-clean-admin' ) . '</p>';
            return;
        }

        $instance   = $customizer::getInstance();
        $settings   = $instance->get_settings();
        $structure  = $instance->get_admin_menu_structure();
        $menu_items = isset( $settings['menu_items'] ) && is_array( $settings['menu_items'] ) ? $settings['menu_items'] : array();
        $sub_items  = isset( $settings['submenu_items'] ) && is_array( $settings['submenu_items'] ) ? $settings['submenu_items'] : array();
        $protected  = $this->get_protected_slugs();
        ?>
        <div class="wpca-menu-manager" id="wpca-menu-manager">
            <div class="wpca-menu-manager-header">
                <div>
                    <h2><?php echo \esc_html__( 'Admin Menu Manager', 'wp-clean-admin' ); ?></h2>
                    <p class="description">
                        <?php echo \esc_html__( 'Drag to reorder top-level menus, then uncheck items to hide them. Settings and this plugin page are protected from being hidden.', 'wp-clean-admin' ); ?>
                    </p>
                </div>
                <div class="wpca-menu-manager-tools">
                    <button type="button" class="button" id="wpca-menu-expand-all"><?php echo \esc_html__( 'Expand all', 'wp-clean-admin' ); ?></button>
                    <button type="button" class="button" id="wpca-menu-collapse-all"><?php echo \esc_html__( 'Collapse all', 'wp-clean-admin' ); ?></button>
                </div>
            </div>

            <?php if ( empty( $structure ) ) : ?>
                <p class="wpca-menu-empty" id="wpca-menu-empty"><?php echo \esc_html__( 'No admin menu items were found. Open this page after the admin menu is initialized.', 'wp-clean-admin' ); ?></p>
            <?php else : ?>
                <ul class="wpca-menu-list" id="wpca-menu-list">
                    <?php foreach ( $structure as $index => $item ) : ?>
                        <?php
                        $slug          = isset( $item['slug'] ) ? (string) $item['slug'] : '';
                        $title         = isset( $item['title'] ) ? (string) $item['title'] : $slug;
                        $children      = isset( $item['submenu'] ) && is_array( $item['submenu'] ) ? $item['submenu'] : array();
                        $is_protected  = in_array( $slug, $protected['menu'], true );
                        $is_hidden     = ! $is_protected && ! empty( $menu_items[ $slug ]['hidden'] );
                        $item_id       = $this->dom_id( 'wpca-menu-item', $slug, $index );
                        $sub_id        = $item_id . '-submenu';
                        $display_title = \wp_strip_all_tags( $title );
                        /* translators: %s: admin menu item title. */
                        $show_label = sprintf( __( 'Show %s', 'wp-clean-admin' ), $display_title );
                        /* translators: %d: number of submenu items. */
                        $submenu_label = sprintf( __( '%d submenus', 'wp-clean-admin' ), count( $children ) );
                        ?>
                        <li class="wpca-menu-item<?php echo $is_hidden ? ' is-hidden' : ''; ?>"
                            id="<?php echo \esc_attr( $item_id ); ?>"
                            data-slug="<?php echo \esc_attr( $slug ); ?>"
                            draggable="true">
                            <div class="wpca-menu-item-main">
                                <span class="wpca-menu-drag" aria-hidden="true" title="<?php echo \esc_attr__( 'Drag to reorder', 'wp-clean-admin' ); ?>">⋮⋮</span>
                                <?php if ( ! empty( $children ) ) : ?>
                                    <button type="button" class="wpca-menu-toggle-submenu" aria-expanded="false" aria-controls="<?php echo \esc_attr( $sub_id ); ?>" aria-label="<?php echo \esc_attr__( 'Toggle submenu', 'wp-clean-admin' ); ?>">▸</button>
                                <?php else : ?>
                                    <span class="wpca-menu-toggle-placeholder" aria-hidden="true"></span>
                                <?php endif; ?>
                                <label class="wpca-menu-visibility">
                                    <input type="checkbox" class="wpca-menu-visible"
                                        <?php echo \checked( ! $is_hidden, true, false ); ?>
                                        <?php echo $is_protected ? \disabled( true, true, false ) : ''; ?>
                                        aria-label="<?php echo \esc_attr( $show_label ); ?>">
                                    <span><?php echo \esc_html__( 'Show', 'wp-clean-admin' ); ?></span>
                                </label>
                                <span class="wpca-menu-title"><?php echo \esc_html( $display_title ); ?></span>
                                <code class="wpca-menu-slug"><?php echo \esc_html( $slug ); ?></code>
                                <?php if ( $is_protected ) : ?>
                                    <span class="wpca-menu-protected"><?php echo \esc_html__( 'Protected', 'wp-clean-admin' ); ?></span>
                                <?php endif; ?>
                                <?php if ( ! empty( $children ) ) : ?>
                                    <span class="wpca-menu-count"><?php echo \esc_html( $submenu_label ); ?></span>
                                <?php endif; ?>
                                <span class="wpca-menu-move">
                                    <button type="button" class="button-link wpca-menu-move-up" aria-label="<?php echo \esc_attr__( 'Move up', 'wp-clean-admin' ); ?>">↑</button>
                                    <button type="button" class="button-link wpca-menu-move-down" aria-label="<?php echo \esc_attr__( 'Move down', 'wp-clean-admin' ); ?>">↓</button>
                                </span>
                            </div>

                            <?php if ( ! empty( $children ) ) : ?>
                                <ul class="wpca-menu-sublist" id="<?php echo \esc_attr( $sub_id ); ?>" hidden>
                                    <?php foreach ( $children as $child_index => $child ) : ?>
                                        <?php
                                        $child_slug      = isset( $child['slug'] ) ? (string) $child['slug'] : '';
                                        $child_title     = isset( $child['title'] ) ? (string) $child['title'] : $child_slug;
                                        $child_protected = in_array( $child_slug, $protected['submenu'], true );
                                        $child_hidden    = ! $child_protected && ! empty( $sub_items[ $slug ][ $child_slug ]['hidden'] );
                                        $child_id        = $this->dom_id( $item_id . '-sub', $child_slug, $child_index );
                                        $child_display   = \wp_strip_all_tags( $child_title );
                                        // 父项自身条目恒定置顶，不提供上下移动按钮，避免保存后位置被强制回退。
                                        $is_parent_entry = ( $child_slug === $slug );
                                        /* translators: %s: admin submenu item title. */
                                        $child_label = sprintf( __( 'Show %s', 'wp-clean-admin' ), $child_display );
                                        ?>
                                        <li class="wpca-menu-subitem<?php echo $child_hidden ? ' is-hidden' : ''; ?>"
                                            id="<?php echo \esc_attr( $child_id ); ?>"
                                            data-parent="<?php echo \esc_attr( $slug ); ?>"
                                            data-slug="<?php echo \esc_attr( $child_slug ); ?>">
                                            <label class="wpca-menu-visibility">
                                                <input type="checkbox" class="wpca-menu-sub-visible"
                                                    <?php echo \checked( ! $child_hidden, true, false ); ?>
                                                    <?php echo $child_protected ? \disabled( true, true, false ) : ''; ?>
                                                    aria-label="<?php echo \esc_attr( $child_label ); ?>">
                                                <span><?php echo \esc_html__( 'Show', 'wp-clean-admin' ); ?></span>
                                            </label>
                                            <span class="wpca-menu-title"><?php echo \esc_html( $child_display ); ?></span>
                                            <code class="wpca-menu-slug"><?php echo \esc_html( $child_slug ); ?></code>
                                            <?php if ( $child_protected ) : ?>
                                                <span class="wpca-menu-protected"><?php echo \esc_html__( 'Protected', 'wp-clean-admin' ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( ! $is_parent_entry ) : ?>
                                                <span class="wpca-menu-move">
                                                    <button type="button" class="button-link wpca-menu-sub-move-up" aria-label="<?php echo \esc_attr__( 'Move up', 'wp-clean-admin' ); ?>">↑</button>
                                                    <button type="button" class="button-link wpca-menu-sub-move-down" aria-label="<?php echo \esc_attr__( 'Move down', 'wp-clean-admin' ); ?>">↓</button>
                                                </span>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="wpca-menu-manager-actions">
                <button type="button" class="button button-primary" id="wpca-menu-save"><?php echo \esc_html__( 'Save menu settings', 'wp-clean-admin' ); ?></button>
                <button type="button" class="button" id="wpca-menu-reset"><?php echo \esc_html__( 'Reset menu settings', 'wp-clean-admin' ); ?></button>
                <span class="wpca-menu-message" id="wpca-menu-message" role="status" aria-live="polite"></span>
            </div>
        </div>
        <?php
    }

    /**
     * 受保护菜单 slug。
     *
     * @return array{menu:array,submenu:array}
     */
    private function get_protected_slugs(): array {
        $tree = '\WPCleanAdmin\Modules\Admin\Classes\Menu_Customizer_Tree';

        return array(
            'menu'    => class_exists( $tree ) ? $tree::PROTECTED_MENU_SLUGS : array( 'options-general.php' ),
            'submenu' => class_exists( $tree ) ? $tree::PROTECTED_SUBMENU_SLUGS : array( 'wp-clean-admin' ),
        );
    }

    /**
     * 生成稳定的语义化 DOM ID。
     *
     * @param string $prefix 前缀.
     * @param string $slug 菜单 slug.
     * @param int    $index 序号，避免重复 slug 冲突.
     * @return string
     */
    private function dom_id( string $prefix, string $slug, int $index ): string {
        // 菜单 slug 常包含点号（edit-comments.php），sanitize_html_class() 会直接删除点号，
        // 导致 ID 变成 edit-commentsphp 这类难读值；这里统一替换为连字符。
        $clean = \preg_replace( '/[^a-z0-9_-]+/i', '-', $slug );
        $clean = strtolower( trim( (string) $clean, '-' ) );

        if ( '' === $clean ) {
            $clean = 'item';
        }

        return $prefix . '-' . $clean . '-' . $index;
    }
}
