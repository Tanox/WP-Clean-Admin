/**
 * Admin Clean Kit — 后台菜单管理界面交互
 *
 * 拖拽排序、上下移动、子菜单展开、显示状态与设置表单联动。
 *
 * @package WPCleanAdmin
 * @version 1.11.1
 * @author Tanox
 * @since 1.10.0
 */

(function ($) {
    'use strict';

    var Menu = window.WPCleanAdmin && window.WPCleanAdmin.Menu;
    var dragged = null;

    function clearDragState() {
        $('#wpca-menu-list .wpca-menu-item').removeClass('dragging drag-over-top drag-over-bottom');
        dragged = null;
    }

    function bindDragAndDrop() {
        var $list = $('#wpca-menu-list');

        $list.on('dragstart', '.wpca-menu-item', function (event) {
            dragged = this;

            if (event.originalEvent && event.originalEvent.dataTransfer) {
                event.originalEvent.dataTransfer.effectAllowed = 'move';
                event.originalEvent.dataTransfer.setData('text/plain', $(this).attr('data-slug'));
            }

            $(this).addClass('dragging');
        });

        $list.on('dragover', '.wpca-menu-item', function (event) {
            event.preventDefault();

            if (!dragged || dragged === this) {
                return;
            }

            var rect = this.getBoundingClientRect();
            var after = event.originalEvent.clientY > rect.top + rect.height / 2;

            $(this).toggleClass('drag-over-bottom', after)
                .toggleClass('drag-over-top', !after);
        });

        $list.on('dragleave', '.wpca-menu-item', function () {
            $(this).removeClass('drag-over-top drag-over-bottom');
        });

        $list.on('drop', '.wpca-menu-item', function (event) {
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

        $list.on('dragend', '.wpca-menu-item', clearDragState);
    }

    function bindControls() {
        $('#wpca-menu-save').on('click', Menu.save);
        $('#wpca-menu-reset').on('click', Menu.reset);

        $('#wpca-menu-list').on('click', '.wpca-menu-toggle-submenu', function () {
            var $button = $(this);
            var expanded = $button.attr('aria-expanded') === 'true';
            var $sub = $('#' + $button.attr('aria-controls'));

            $button.attr('aria-expanded', expanded ? 'false' : 'true');
            $sub.prop('hidden', expanded);
        });

        $('#wpca-menu-expand-all').on('click', function () {
            $('.wpca-menu-toggle-submenu').attr('aria-expanded', 'true');
            $('.wpca-menu-sublist').prop('hidden', false);
        });

        $('#wpca-menu-collapse-all').on('click', function () {
            $('.wpca-menu-toggle-submenu').attr('aria-expanded', 'false');
            $('.wpca-menu-sublist').prop('hidden', true);
        });

        $('#wpca-menu-list').on('click', '.wpca-menu-move-up, .wpca-menu-move-down', function () {
            var $item = $(this).closest('.wpca-menu-item');

            if ($(this).hasClass('wpca-menu-move-up')) {
                $item.prev('.wpca-menu-item').before($item);
            } else {
                $item.next('.wpca-menu-item').after($item);
            }
        });

        $('#wpca-menu-list').on('click', '.wpca-menu-sub-move-up, .wpca-menu-sub-move-down', function () {
            var $button = $(this);
            var $item = $button.closest('.wpca-menu-subitem');

            // 只在同一父菜单的子列表内移动，且不得越过父项自身条目（顶级菜单链接依赖它位于首位）。
            if ($button.hasClass('wpca-menu-sub-move-up')) {
                var $prev = $item.prev('.wpca-menu-subitem');

                if ($prev.length && String($prev.data('slug')) !== String($prev.data('parent'))) {
                    $prev.before($item);
                }
            } else {
                $item.next('.wpca-menu-subitem').after($item);
            }
        });

        $('#wpca-menu-list').on('change', '.wpca-menu-visible, .wpca-menu-sub-visible', function () {
            $(this).closest('li').toggleClass('is-hidden', !this.checked);
        });
    }

    function syncSubmitButton() {
        var isMenuTab = $('#wpca-tab-menu').hasClass('active');
        $('#wpca-settings-submit').toggle(!isMenuTab);
    }

    $(document).ready(function () {
        if (!$('#wpca-menu-manager').length || !Menu) {
            return;
        }

        bindDragAndDrop();
        bindControls();
        syncSubmitButton();

        $('.wpca-tab-button').on('click', function () {
            window.setTimeout(syncSubmitButton, 0);
        });

        $('#wpca-settings-form').on('submit', function (event) {
            if ($('#wpca-tab-menu').hasClass('active')) {
                event.preventDefault();
                window.setTimeout(Menu.save, 0);
            }
        });
    });
})(jQuery);
