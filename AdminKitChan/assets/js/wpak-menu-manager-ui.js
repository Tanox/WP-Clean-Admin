/**
 * Admin Kit Chan — 后台菜单管理界面交互
 *
 * 拖拽排序、上下移动、子菜单展开、显示状态与设置表单联动。
 *
 * @package WPCleanAdmin
 * @version 1.11.2
 * @author Tanox
 * @since 1.10.0
 */

(function ($) {
    'use strict';

    var Menu = window.WPCleanAdmin && window.WPCleanAdmin.Menu;
    var dragged = null;

    function clearDragState() {
        $('#wpak-menu-list .wpak-menu-item').removeClass('dragging drag-over-top drag-over-bottom');
        dragged = null;
    }

    function bindDragAndDrop() {
        var $list = $('#wpak-menu-list');

        $list.on('dragstart', '.wpak-menu-item', function (event) {
            dragged = this;

            if (event.originalEvent && event.originalEvent.dataTransfer) {
                event.originalEvent.dataTransfer.effectAllowed = 'move';
                event.originalEvent.dataTransfer.setData('text/plain', $(this).attr('data-slug'));
            }

            $(this).addClass('dragging');
        });

        $list.on('dragover', '.wpak-menu-item', function (event) {
            event.preventDefault();

            if (!dragged || dragged === this) {
                return;
            }

            var rect = this.getBoundingClientRect();
            var after = event.originalEvent.clientY > rect.top + rect.height / 2;

            $(this).toggleClass('drag-over-bottom', after)
                .toggleClass('drag-over-top', !after);
        });

        $list.on('dragleave', '.wpak-menu-item', function () {
            $(this).removeClass('drag-over-top drag-over-bottom');
        });

        $list.on('drop', '.wpak-menu-item', function (event) {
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

        $list.on('dragend', '.wpak-menu-item', clearDragState);
    }

    function bindControls() {
        $('#wpak-menu-save').on('click', Menu.save);
        $('#wpak-menu-reset').on('click', Menu.reset);

        $('#wpak-menu-list').on('click', '.wpak-menu-toggle-submenu', function () {
            var $button = $(this);
            var expanded = $button.attr('aria-expanded') === 'true';
            var $sub = $('#' + $button.attr('aria-controls'));

            $button.attr('aria-expanded', expanded ? 'false' : 'true');
            $sub.prop('hidden', expanded);
        });

        $('#wpak-menu-expand-all').on('click', function () {
            $('.wpak-menu-toggle-submenu').attr('aria-expanded', 'true');
            $('.wpak-menu-sublist').prop('hidden', false);
        });

        $('#wpak-menu-collapse-all').on('click', function () {
            $('.wpak-menu-toggle-submenu').attr('aria-expanded', 'false');
            $('.wpak-menu-sublist').prop('hidden', true);
        });

        $('#wpak-menu-list').on('click', '.wpak-menu-move-up, .wpak-menu-move-down', function () {
            var $item = $(this).closest('.wpak-menu-item');

            if ($(this).hasClass('wpak-menu-move-up')) {
                $item.prev('.wpak-menu-item').before($item);
            } else {
                $item.next('.wpak-menu-item').after($item);
            }
        });

        $('#wpak-menu-list').on('click', '.wpak-menu-sub-move-up, .wpak-menu-sub-move-down', function () {
            var $button = $(this);
            var $item = $button.closest('.wpak-menu-subitem');

            // 只在同一父菜单的子列表内移动，且不得越过父项自身条目（顶级菜单链接依赖它位于首位）。
            if ($button.hasClass('wpak-menu-sub-move-up')) {
                var $prev = $item.prev('.wpak-menu-subitem');

                if ($prev.length && String($prev.data('slug')) !== String($prev.data('parent'))) {
                    $prev.before($item);
                }
            } else {
                $item.next('.wpak-menu-subitem').after($item);
            }
        });

        $('#wpak-menu-list').on('change', '.wpak-menu-visible, .wpak-menu-sub-visible', function () {
            $(this).closest('li').toggleClass('is-hidden', !this.checked);
        });
    }

    function syncSubmitButton() {
        var isMenuTab = $('#wpak-tab-menu').hasClass('active');
        $('#wpak-settings-submit').toggle(!isMenuTab);
    }

    $(document).ready(function () {
        if (!$('#wpak-menu-manager').length || !Menu) {
            return;
        }

        bindDragAndDrop();
        bindControls();
        syncSubmitButton();

        $('.wpak-tab-button').on('click', function () {
            window.setTimeout(syncSubmitButton, 0);
        });

        $('#wpak-settings-form').on('submit', function (event) {
            if ($('#wpak-tab-menu').hasClass('active')) {
                event.preventDefault();
                window.setTimeout(Menu.save, 0);
            }
        });
    });
})(jQuery);
