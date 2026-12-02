/**
 * WP Clean Admin Settings — 菜单定制树交互（规划中 UI，元素不存在时自动跳过）
 *
 * 原型见 prototype/index.html#wpca-menu-customization；数据源为
 * wpca_menu_customizer_settings（Menu_Customizer 模块）。
 *
 * @package WPCleanAdmin\Modules\Admin\Settings
 * @version 1.9.19
 * @author Tanox
 * @since 1.9.19
 */

(function ($) {
    'use strict';

    var Settings = window.WPCleanAdmin && window.WPCleanAdmin.Settings ? window.WPCleanAdmin.Settings : {};

    /**
     * Setup menu customization functionality
     */
    Settings.setupMenuCustomization = function () {
        var $tree = $('#wpca-menu-tree');
        if (!$tree.length) {
            return;
        }

        $('#wpca-select-all-menu-items').on('click', function () {
            $tree.find('input[type="checkbox"]').prop('checked', true);
        });

        $('#wpca-deselect-all-menu-items').on('click', function () {
            $tree.find('input[type="checkbox"]').prop('checked', false);
        });

        $tree.find('.wpca-menu-item-header').on('click', function (e) {
            if (!$(e.target).is('input[type="checkbox"]')) {
                $(this).next('.wpca-submenu-items').slideToggle(200);
                $(this).toggleClass('expanded');
            }
        });

        var $orderList = $('#wpca-menu-order-list');
        if ($orderList.length && $.fn.sortable) {
            $orderList.sortable({
                handle: '.wpca-menu-order-handle',
                update: function () {
                    $(this).find('.wpca-menu-order-item').each(function () {
                        $(this).find('input[type="hidden"]').val($(this).data('menu-slug'));
                    });
                }
            });
        }

        $('#wpca-reset-menu-order').on('click', function () {
            if (!$orderList.length) {
                return;
            }

            var items = [];
            $orderList.find('.wpca-menu-order-item').each(function () {
                items.push($(this));
            });

            $orderList.empty();
            $.each(items, function (index, item) {
                $orderList.append(item);
            });
        });
    };

    window.WPCleanAdmin = window.WPCleanAdmin || {};
    window.WPCleanAdmin.Settings = Settings;

})(jQuery);
