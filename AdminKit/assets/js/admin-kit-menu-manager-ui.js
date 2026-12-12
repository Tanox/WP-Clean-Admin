/**
 * Admin Kit — 后台菜单管理界面交互
 *
 * 拖拽排序、上下移动、子菜单展开、显示状态与设置表单联动。
 *
 * @package AdminKit
 * @version 3.0.0
 * @author Tanox
 * @since 1.10.0
 */

(function ($) {
    'use strict';

    var Menu = window.AdminKit && window.AdminKit.Menu;
    var dragged = null;

    function clearDragState() {
        $('#admin-kit-menu-list .admin-kit-menu-item').removeClass('dragging drag-over-top drag-over-bottom');
        dragged = null;
    }

    function bindDragAndDrop() {
        var $list = $('#admin-kit-menu-list');

        $list.on('dragstart', '.admin-kit-menu-item', function (event) {
            dragged = this;

            if (event.originalEvent && event.originalEvent.dataTransfer) {
                event.originalEvent.dataTransfer.effectAllowed = 'move';
                event.originalEvent.dataTransfer.setData('text/plain', $(this).attr('data-slug'));
            }

            $(this).addClass('dragging');
        });

        $list.on('dragover', '.admin-kit-menu-item', function (event) {
            event.preventDefault();

            if (!dragged || dragged === this) {
                return;
            }

            var rect = this.getBoundingClientRect();
            var after = event.originalEvent.clientY > rect.top + rect.height / 2;

            $(this).toggleClass('drag-over-bottom', after)
                .toggleClass('drag-over-top', !after);
        });

        $list.on('dragleave', '.admin-kit-menu-item', function () {
            $(this).removeClass('drag-over-top drag-over-bottom');
        });

        $list.on('drop', '.admin-kit-menu-item', function (event) {
            event.preventDefault();

            if (!dragged || dragged === this) {
                clearDragState();
                return;
            }

            var $target = $(this);

            if ($target.hasClass('drag-over-bottom')) {
                $target.after(dragged);
            } else {
                $target.before(dragged);
            }

            clearDragState();
        });

        $list.on('dragend', '.admin-kit-menu-item', clearDragState);
    }

    function bindControls() {
        $('#admin-kit-menu-save').on('click', Menu.save);
        $('#admin-kit-menu-reset').on('click', Menu.reset);

        $('#admin-kit-menu-list').on('click', '.admin-kit-menu-toggle-submenu', function () {
            var $button = $(this);
            var expanded = $button.attr('aria-expanded') === 'true';
            var $sub = $('#' + $button.attr('aria-controls'));

            $button.attr('aria-expanded', expanded ? 'false' : 'true');
            $sub.prop('hidden', expanded);
        });

        $('#admin-kit-menu-expand-all').on('click', function () {
            $('.admin-kit-menu-toggle-submenu').attr('aria-expanded', 'true');
            $('.admin-kit-menu-sublist').prop('hidden', false);
        });

        $('#admin-kit-menu-collapse-all').on('click', function () {
            $('.admin-kit-menu-toggle-submenu').attr('aria-expanded', 'false');
            $('.admin-kit-menu-sublist').prop('hidden', true);
        });

        $('#admin-kit-menu-list').on('click', '.admin-kit-menu-move-up, .admin-kit-menu-move-down', function () {
            var $item = $(this).closest('.admin-kit-menu-item');

            if ($(this).hasClass('admin-kit-menu-move-up')) {
                $item.prev('.admin-kit-menu-item').before($item);
            } else {
                $item.next('.admin-kit-menu-item').after($item);
            }
        });

        $('#admin-kit-menu-list').on('click', '.admin-kit-menu-sub-move-up, .admin-kit-menu-sub-move-down', function () {
            var $button = $(this);
            var $item = $button.closest('.admin-kit-menu-subitem');

            // 只在同一父菜单的子列表内移动，且不得越过父项自身条目（顶级菜单链接依赖它位于首位）。
            if ($button.hasClass('admin-kit-menu-sub-move-up')) {
                var $prev = $item.prev('.admin-kit-menu-subitem');

                if ($prev.length && String($prev.data('slug')) !== String($prev.data('parent'))) {
                    $prev.before($item);
                }
            } else {
                $item.next('.admin-kit-menu-subitem').after($item);
            }
        });

        $('#admin-kit-menu-list').on('change', '.admin-kit-menu-visible, .admin-kit-menu-sub-visible', function () {
            $(this).closest('li').toggleClass('is-hidden', !this.checked);
        });
    }

    function syncSubmitButton() {
        var isMenuTab = $('#admin-kit-tab-menu').hasClass('active');
        $('#admin-kit-settings-submit').toggle(!isMenuTab);
    }

    $(document).ready(function () {
        if (!$('#admin-kit-menu-manager').length || !Menu) {
            return;
        }

        bindDragAndDrop();
        bindControls();
        syncSubmitButton();

        $('.admin-kit-tab-button').on('click', function () {
            window.setTimeout(syncSubmitButton, 0);
        });

        $('#admin-kit-settings-form').on('submit', function (event) {
            if ($('#admin-kit-tab-menu').hasClass('active')) {
                event.preventDefault();
                window.setTimeout(Menu.save, 0);
            }
        });
    });
})(jQuery);
