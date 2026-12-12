<?php
/**
 * AdminKit Settings Menu Tab
 *
 * 设置页「菜单管理」Tab：展示后台顶级菜单与子菜单，支持拖拽排序、
 * 显示/隐藏与受保护菜单提示。数据读写统一走 Menu_Customizer。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.1.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.10.0
 */

namespace AdminKit\Modules\Admin\Settings;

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
        $customizer = '\AdminKit\Modules\Admin\Classes\Menu_Customizer';

        if ( ! class_exists( $customizer ) || ! method_exists( $customizer, 'getInstance' ) ) {
            echo '<p class="admin-kit-menu-empty">' . \esc_html__( 'Menu customizer is not available.', 'admin-kit' ) . '</p>';
            return;
        }

        $instance   = $customizer::getInstance();
        $settings   = $instance->get_settings();
        $structure  = $instance->get_admin_menu_structure();
        $menu_items = isset( $settings['menu_items'] ) && is_array( $settings['menu_items'] ) ? $settings['menu_items'] : array();
        $sub_items  = isset( $settings['submenu_items'] ) && is_array( $settings['submenu_items'] ) ? $settings['submenu_items'] : array();
        $protected  = $this->get_protected_slugs();
        ?>
        <div class="admin-kit-menu-manager" id="admin-kit-menu-manager">
            <div class="admin-kit-menu-manager-header">
                <div>
                    <h2><?php echo \esc_html__( 'Admin Menu Manager', 'admin-kit' ); ?></h2>
                    <p class="description">
                        <?php echo \esc_html__( 'Drag to reorder top-level menus, then uncheck items to hide them. Settings and this plugin page are protected from being hidden.', 'admin-kit' ); ?>
                    </p>
                </div>
                <div class="admin-kit-menu-manager-tools">
                    <button type="button" class="button" id="admin-kit-menu-expand-all"><?php echo \esc_html__( 'Expand all', 'admin-kit' ); ?></button>
                    <button type="button" class="button" id="admin-kit-menu-collapse-all"><?php echo \esc_html__( 'Collapse all', 'admin-kit' ); ?></button>
                </div>
            </div>

            <?php if ( empty( $structure ) ) : ?>
                <p class="admin-kit-menu-empty" id="admin-kit-menu-empty"><?php echo \esc_html__( 'No admin menu items were found. Open this page after the admin menu is initialized.', 'admin-kit' ); ?></p>
            <?php else : ?>
                <ul class="admin-kit-menu-list" id="admin-kit-menu-list">
                    <?php foreach ( $structure as $index => $item ) : ?>
                        <?php
                        if ( ! is_array( $item ) ) {
                            continue;
                        }

                        $slug          = isset( $item['slug'] ) && is_scalar( $item['slug'] ) ? (string) $item['slug'] : '';
                        $title         = isset( $item['title'] ) && is_scalar( $item['title'] ) ? (string) $item['title'] : $slug;
                        $children      = isset( $item['submenu'] ) && is_array( $item['submenu'] ) ? $item['submenu'] : array();
                        $is_protected  = in_array( $slug, $protected['menu'], true );
                        $is_hidden     = ! $is_protected && isset( $menu_items[ $slug ] ) && is_array( $menu_items[ $slug ] ) && ! empty( $menu_items[ $slug ]['hidden'] );
                        $item_id       = $this->dom_id( 'admin-kit-menu-item', $slug, $index );
                        $sub_id        = $item_id . '-submenu';
                        $display_title = \wp_strip_all_tags( $title );
                        /* translators: %s: admin menu item title. */
                        $show_label = sprintf( __( 'Show %s', 'admin-kit' ), $display_title );
                        /* translators: %d: number of submenu items. */
                        $submenu_label = sprintf( __( '%d submenus', 'admin-kit' ), count( $children ) );
                        ?>
                        <li class="admin-kit-menu-item<?php echo $is_hidden ? ' is-hidden' : ''; ?>"
                            id="<?php echo \esc_attr( $item_id ); ?>"
                            data-slug="<?php echo \esc_attr( $slug ); ?>"
                            draggable="true">
                            <div class="admin-kit-menu-item-main">
                                <span class="admin-kit-menu-drag" aria-hidden="true" title="<?php echo \esc_attr__( 'Drag to reorder', 'admin-kit' ); ?>">⋮⋮</span>
                                <?php if ( ! empty( $children ) ) : ?>
                                    <button type="button" class="admin-kit-menu-toggle-submenu" aria-expanded="false" aria-controls="<?php echo \esc_attr( $sub_id ); ?>" aria-label="<?php echo \esc_attr__( 'Toggle submenu', 'admin-kit' ); ?>">▸</button>
                                <?php else : ?>
                                    <span class="admin-kit-menu-toggle-placeholder" aria-hidden="true"></span>
                                <?php endif; ?>
                                <label class="admin-kit-menu-visibility">
                                    <input type="checkbox" class="admin-kit-menu-visible"
                                        <?php echo \checked( ! $is_hidden, true, false ); ?>
                                        <?php echo $is_protected ? \disabled( true, true, false ) : ''; ?>
                                        aria-label="<?php echo \esc_attr( $show_label ); ?>">
                                    <span><?php echo \esc_html__( 'Show', 'admin-kit' ); ?></span>
                                </label>
                                <span class="admin-kit-menu-title"><?php echo \esc_html( $display_title ); ?></span>
                                <code class="admin-kit-menu-slug"><?php echo \esc_html( $slug ); ?></code>
                                <?php if ( $is_protected ) : ?>
                                    <span class="admin-kit-menu-protected"><?php echo \esc_html__( 'Protected', 'admin-kit' ); ?></span>
                                <?php endif; ?>
                                <?php if ( ! empty( $children ) ) : ?>
                                    <span class="admin-kit-menu-count"><?php echo \esc_html( $submenu_label ); ?></span>
                                <?php endif; ?>
                                <span class="admin-kit-menu-move">
                                    <button type="button" class="button-link admin-kit-menu-move-up" aria-label="<?php echo \esc_attr__( 'Move up', 'admin-kit' ); ?>">↑</button>
                                    <button type="button" class="button-link admin-kit-menu-move-down" aria-label="<?php echo \esc_attr__( 'Move down', 'admin-kit' ); ?>">↓</button>
                                </span>
                            </div>

                            <?php if ( ! empty( $children ) ) : ?>
                                <ul class="admin-kit-menu-sublist" id="<?php echo \esc_attr( $sub_id ); ?>" hidden>
                                    <?php foreach ( $children as $child_index => $child ) : ?>
                                        <?php
                                        if ( ! is_array( $child ) ) {
                                            continue;
                                        }

                                        $child_slug      = isset( $child['slug'] ) && is_scalar( $child['slug'] ) ? (string) $child['slug'] : '';
                                        $child_title     = isset( $child['title'] ) && is_scalar( $child['title'] ) ? (string) $child['title'] : $child_slug;
                                        $child_protected = in_array( $child_slug, $protected['submenu'], true );
                                        $child_hidden    = ! $child_protected
                                            && isset( $sub_items[ $slug ][ $child_slug ] )
                                            && is_array( $sub_items[ $slug ][ $child_slug ] )
                                            && ! empty( $sub_items[ $slug ][ $child_slug ]['hidden'] );
                                        $child_id        = $this->dom_id( $item_id . '-sub', $child_slug, $child_index );
                                        $child_display   = \wp_strip_all_tags( $child_title );
                                        $is_parent_entry = ( $child_slug === $slug ); // 父项自身条目恒定置顶，不提供移动按钮。
                                        /* translators: %s: admin submenu item title. */
                                        $child_label = sprintf( __( 'Show %s', 'admin-kit' ), $child_display );
                                        ?>
                                        <li class="admin-kit-menu-subitem<?php echo $child_hidden ? ' is-hidden' : ''; ?>"
                                            id="<?php echo \esc_attr( $child_id ); ?>"
                                            data-parent="<?php echo \esc_attr( $slug ); ?>"
                                            data-slug="<?php echo \esc_attr( $child_slug ); ?>">
                                            <label class="admin-kit-menu-visibility">
                                                <input type="checkbox" class="admin-kit-menu-sub-visible"
                                                    <?php echo \checked( ! $child_hidden, true, false ); ?>
                                                    <?php echo $child_protected ? \disabled( true, true, false ) : ''; ?>
                                                    aria-label="<?php echo \esc_attr( $child_label ); ?>">
                                                <span><?php echo \esc_html__( 'Show', 'admin-kit' ); ?></span>
                                            </label>
                                            <span class="admin-kit-menu-title"><?php echo \esc_html( $child_display ); ?></span>
                                            <code class="admin-kit-menu-slug"><?php echo \esc_html( $child_slug ); ?></code>
                                            <?php if ( $child_protected ) : ?>
                                                <span class="admin-kit-menu-protected"><?php echo \esc_html__( 'Protected', 'admin-kit' ); ?></span>
                                            <?php endif; ?>
                                            <?php if ( ! $is_parent_entry ) : ?>
                                                <span class="admin-kit-menu-move">
                                                    <button type="button" class="button-link admin-kit-menu-sub-move-up" aria-label="<?php echo \esc_attr__( 'Move up', 'admin-kit' ); ?>">↑</button>
                                                    <button type="button" class="button-link admin-kit-menu-sub-move-down" aria-label="<?php echo \esc_attr__( 'Move down', 'admin-kit' ); ?>">↓</button>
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

            <div class="admin-kit-menu-manager-actions">
                <button type="button" class="button button-primary" id="admin-kit-menu-save"><?php echo \esc_html__( 'Save menu settings', 'admin-kit' ); ?></button>
                <button type="button" class="button" id="admin-kit-menu-reset"><?php echo \esc_html__( 'Reset menu settings', 'admin-kit' ); ?></button>
                <span class="admin-kit-menu-message" id="admin-kit-menu-message" role="status" aria-live="polite"></span>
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
        $tree = '\AdminKit\Modules\Admin\Classes\Menu_Customizer_Tree';

        return array(
            'menu'    => class_exists( $tree ) ? $tree::PROTECTED_MENU_SLUGS : array( 'options-general.php' ),
            'submenu' => class_exists( $tree ) ? $tree::PROTECTED_SUBMENU_SLUGS : array( 'admin-kit' ),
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
